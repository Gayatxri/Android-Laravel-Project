package com.college.usagemonitor;

import android.app.AppOpsManager;
import android.content.ActivityNotFoundException;
import android.content.Context;
import android.content.Intent;
import android.graphics.Color;
import android.net.Uri;
import android.os.Build;
import android.os.Bundle;
import android.os.Process;
import android.provider.Settings;
import android.text.TextUtils;
import android.view.View;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.work.Constraints;
import androidx.work.ExistingPeriodicWorkPolicy;
import androidx.work.NetworkType;
import androidx.work.PeriodicWorkRequest;
import androidx.work.WorkManager;

import com.google.android.material.button.MaterialButton;
import com.google.android.material.textfield.TextInputEditText;
import com.google.android.material.textfield.TextInputLayout;

import java.util.Locale;
import java.util.concurrent.TimeUnit;

public class MainActivity extends AppCompatActivity {

    private static final String WORK_NAME = "usage_sync_periodic";

    private PrefsHelper prefsHelper;
    private TextInputLayout tilRegisterNumber;
    private TextInputEditText etRegisterNumber;
    private TextView tvUsageAccessStatus;
    private TextView tvSyncStatus;
    private MaterialButton btnOpenUsageSettings;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);

        prefsHelper = new PrefsHelper(this);

        tilRegisterNumber = findViewById(R.id.tilRegisterNumber);
        etRegisterNumber = findViewById(R.id.etRegisterNumber);
        tvUsageAccessStatus = findViewById(R.id.tvUsageAccessStatus);
        tvSyncStatus = findViewById(R.id.tvSyncStatus);
        btnOpenUsageSettings = findViewById(R.id.btnOpenUsageSettings);
        MaterialButton btnAgreeSave = findViewById(R.id.btnAgreeSave);

        String savedReg = prefsHelper.getRegisterNumber();
        if (!TextUtils.isEmpty(savedReg)) {
            etRegisterNumber.setText(savedReg);
        }

        btnAgreeSave.setOnClickListener(v -> onAgreeAndSaveClicked());
        btnOpenUsageSettings.setOnClickListener(v -> openUsageAccessSettings());
    }

    @Override
    protected void onResume() {
        super.onResume();
        refreshStatusUi();
        if (prefsHelper.isConsentAccepted()
                && !TextUtils.isEmpty(prefsHelper.getRegisterNumber())
                && hasUsageAccessPermission(this)) {
            scheduleUsageSyncWorker();
        }
    }

    private void onAgreeAndSaveClicked() {
        String rawInput = etRegisterNumber.getText() != null
                ? etRegisterNumber.getText().toString().trim()
                : "";
        String registerNumber = rawInput.toUpperCase(Locale.US);

        if (TextUtils.isEmpty(registerNumber)) {
            tilRegisterNumber.setError(getString(R.string.error_register_empty));
            return;
        }
        tilRegisterNumber.setError(null);
        etRegisterNumber.setText(registerNumber);

        prefsHelper.setRegisterNumber(registerNumber);
        prefsHelper.setConsentAccepted(true);

        if (!hasUsageAccessPermission(this)) {
            Toast.makeText(this, R.string.msg_saved_grant_permission, Toast.LENGTH_LONG).show();
            openUsageAccessSettings();
        } else {
            scheduleUsageSyncWorker();
            Toast.makeText(this, R.string.msg_saved_and_scheduled, Toast.LENGTH_LONG).show();
        }
        refreshStatusUi();
    }

    private void refreshStatusUi() {
        boolean granted = hasUsageAccessPermission(this);
        if (granted) {
            tvUsageAccessStatus.setText(R.string.usage_access_granted);
            tvUsageAccessStatus.setTextColor(Color.parseColor("#2E7D32"));
            btnOpenUsageSettings.setVisibility(View.GONE);
        } else {
            tvUsageAccessStatus.setText(R.string.usage_access_denied);
            tvUsageAccessStatus.setTextColor(Color.parseColor("#C62828"));
            btnOpenUsageSettings.setVisibility(View.VISIBLE);
        }

        String syncStatus = prefsHelper.getLastSyncStatus();
        if (!TextUtils.isEmpty(syncStatus)) {
            tvSyncStatus.setText(syncStatus);
        } else {
            tvSyncStatus.setText(R.string.sync_status_none);
        }
    }

    public static boolean hasUsageAccessPermission(Context context) {
        AppOpsManager appOps = (AppOpsManager) context.getSystemService(Context.APP_OPS_SERVICE);
        if (appOps == null) {
            return false;
        }
        int mode;
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.Q) {
            mode = appOps.unsafeCheckOpNoThrow(
                    AppOpsManager.OPSTR_GET_USAGE_STATS,
                    Process.myUid(),
                    context.getPackageName()
            );
        } else {
            mode = appOps.checkOpNoThrow(
                    AppOpsManager.OPSTR_GET_USAGE_STATS,
                    Process.myUid(),
                    context.getPackageName()
            );
        }
        return mode == AppOpsManager.MODE_ALLOWED;
    }

    private void openUsageAccessSettings() {
        try {
            Intent intent = new Intent(Settings.ACTION_USAGE_ACCESS_SETTINGS);
            intent.setData(Uri.fromParts("package", getPackageName(), null));
            startActivity(intent);
        } catch (ActivityNotFoundException e) {
            startActivity(new Intent(Settings.ACTION_USAGE_ACCESS_SETTINGS));
        }
    }

    private void scheduleUsageSyncWorker() {
        Constraints constraints = new Constraints.Builder()
                .setRequiredNetworkType(NetworkType.CONNECTED)
                .build();

        PeriodicWorkRequest syncWorkRequest = new PeriodicWorkRequest.Builder(
                UsageSyncWorker.class,
                15,
                TimeUnit.MINUTES
        )
                .setConstraints(constraints)
                .build();

        WorkManager.getInstance(getApplicationContext()).enqueueUniquePeriodicWork(
                WORK_NAME,
                ExistingPeriodicWorkPolicy.UPDATE,
                syncWorkRequest
        );
    }
}
