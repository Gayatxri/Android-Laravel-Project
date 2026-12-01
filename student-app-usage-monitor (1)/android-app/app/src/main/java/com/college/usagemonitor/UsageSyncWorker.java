package com.college.usagemonitor;

import android.app.usage.UsageEvents;
import android.app.usage.UsageStatsManager;
import android.content.Context;
import android.text.TextUtils;
import android.util.Log;

import androidx.annotation.NonNull;
import androidx.work.Worker;
import androidx.work.WorkerParameters;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.io.BufferedReader;
import java.io.IOException;
import java.io.InputStream;
import java.io.InputStreamReader;
import java.io.OutputStream;
import java.net.HttpURLConnection;
import java.net.URL;
import java.nio.charset.StandardCharsets;
import java.text.SimpleDateFormat;
import java.util.Date;
import java.util.HashSet;
import java.util.Locale;
import java.util.Set;
import java.util.concurrent.TimeUnit;

public class UsageSyncWorker extends Worker {

    private static final String TAG = "UsageSyncWorker";
    private static final int CONNECT_TIMEOUT_MS = 15000;
    private static final int READ_TIMEOUT_MS = 15000;
    private static final int MAX_BATCH_SIZE = 500;

    public UsageSyncWorker(@NonNull Context context, @NonNull WorkerParameters workerParams) {
        super(context, workerParams);
    }

    @NonNull
    @Override
    public Result doWork() {
        Context context = getApplicationContext();
        PrefsHelper prefsHelper = new PrefsHelper(context);

        String registerNumber = prefsHelper.getRegisterNumber();
        if (!prefsHelper.isConsentAccepted() || TextUtils.isEmpty(registerNumber)) {
            return Result.success();
        }

        if (!MainActivity.hasUsageAccessPermission(context)) {
            prefsHelper.setLastSyncStatus("Paused: Usage Access not granted");
            return Result.success();
        }

        UsageStatsManager usageStatsManager =
                (UsageStatsManager) context.getSystemService(Context.USAGE_STATS_SERVICE);
        if (usageStatsManager == null) {
            return Result.failure();
        }

        long endTimeMs = System.currentTimeMillis();
        long lastSyncMs = prefsHelper.getLastSyncTimestampMs();
        long startTimeMs = (lastSyncMs > 0L && lastSyncMs < endTimeMs)
                ? lastSyncMs
                : (endTimeMs - TimeUnit.MINUTES.toMillis(15));

        JSONArray logsArray = collectCollapsedEvents(
                usageStatsManager,
                context.getPackageName(),
                startTimeMs,
                endTimeMs
        );

        if (logsArray.length() == 0) {
            prefsHelper.setLastSyncTimestampMs(endTimeMs);
            prefsHelper.setLastSyncStatus("Last Sync: " + formatTimestamp(endTimeMs) + " (0 events)");
            return Result.success();
        }

        try {
            JSONObject payload = new JSONObject();
            payload.put("register_number", registerNumber);
            payload.put("logs", logsArray);

            int statusCode = postJson(
                    BuildConfig.API_BASE_URL + "/api/logs/store",
                    BuildConfig.API_KEY,
                    payload.toString()
            );

            if (statusCode >= 200 && statusCode < 300) {
                prefsHelper.setLastSyncTimestampMs(endTimeMs);
                prefsHelper.setLastSyncStatus(
                        "Last Sync: " + formatTimestamp(endTimeMs) + " (" + logsArray.length() + " events)"
                );
                return Result.success();
            } else if (statusCode >= 400 && statusCode < 500 && statusCode != 429) {
                Log.e(TAG, "Server rejected payload with HTTP " + statusCode);
                prefsHelper.setLastSyncStatus("Sync error (HTTP " + statusCode + ")");
                return Result.failure();
            } else {
                Log.w(TAG, "Transient server error HTTP " + statusCode + ", retrying");
                return Result.retry();
            }
        } catch (JSONException e) {
            Log.e(TAG, "Failed to build JSON payload", e);
            return Result.failure();
        } catch (IOException e) {
            Log.w(TAG, "Network error during sync, retrying", e);
            return Result.retry();
        }
    }

    private JSONArray collectCollapsedEvents(
            UsageStatsManager usageStatsManager,
            String selfPackageName,
            long startTimeMs,
            long endTimeMs
    ) {
        JSONArray logsArray = new JSONArray();
        UsageEvents usageEvents = usageStatsManager.queryEvents(startTimeMs, endTimeMs);
        if (usageEvents == null) {
            return logsArray;
        }

        UsageEvents.Event event = new UsageEvents.Event();
        String lastPackageName = null;
        Set<String> seenKeys = new HashSet<>();

        while (usageEvents.hasNextEvent()) {
            usageEvents.getNextEvent(event);
            if (event.getEventType() != UsageEvents.Event.ACTIVITY_RESUMED) {
                continue;
            }

            String packageName = event.getPackageName();
            long timestampMs = event.getTimeStamp();

            if (TextUtils.isEmpty(packageName) || packageName.equals(selfPackageName)) {
                continue;
            }

            // Collapse consecutive duplicate foreground events for the same app
            if (packageName.equals(lastPackageName)) {
                continue;
            }

            String uniqueKey = packageName + "#" + timestampMs;
            if (!seenKeys.add(uniqueKey)) {
                continue;
            }

            try {
                JSONObject item = new JSONObject();
                item.put("package_name", packageName);
                item.put("timestamp", formatTimestamp(timestampMs));
                item.put("timestamp_ms", timestampMs);
                logsArray.put(item);
                lastPackageName = packageName;

                if (logsArray.length() >= MAX_BATCH_SIZE) {
                    break;
                }
            } catch (JSONException e) {
                Log.w(TAG, "Skipping malformed event", e);
            }
        }

        return logsArray;
    }

    private int postJson(String endpointUrl, String apiKey, String jsonBody) throws IOException {
        HttpURLConnection connection = null;
        try {
            URL url = new URL(endpointUrl);
            connection = (HttpURLConnection) url.openConnection();
            connection.setRequestMethod("POST");
            connection.setConnectTimeout(CONNECT_TIMEOUT_MS);
            connection.setReadTimeout(READ_TIMEOUT_MS);
            connection.setDoOutput(true);
            connection.setRequestProperty("Content-Type", "application/json; charset=UTF-8");
            connection.setRequestProperty("Accept", "application/json");
            connection.setRequestProperty("X-API-KEY", apiKey);

            byte[] input = jsonBody.getBytes(StandardCharsets.UTF_8);
            try (OutputStream os = connection.getOutputStream()) {
                os.write(input);
                os.flush();
            }

            int responseCode = connection.getResponseCode();
            InputStream stream = responseCode >= 400
                    ? connection.getErrorStream()
                    : connection.getInputStream();
            if (stream != null) {
                try (BufferedReader reader = new BufferedReader(
                        new InputStreamReader(stream, StandardCharsets.UTF_8))) {
                    while (reader.readLine() != null) {
                        // Drain stream cleanly
                    }
                }
            }
            return responseCode;
        } finally {
            if (connection != null) {
                connection.disconnect();
            }
        }
    }

    private String formatTimestamp(long timestampMs) {
        SimpleDateFormat sdf = new SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.US);
        return sdf.format(new Date(timestampMs));
    }
}
