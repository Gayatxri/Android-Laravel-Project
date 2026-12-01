package com.college.usagemonitor;

import android.content.Context;
import android.content.SharedPreferences;

public final class PrefsHelper {

    private static final String PREFS_NAME = "student_usage_monitor_prefs";
    private static final String KEY_REGISTER_NUMBER = "register_number";
    private static final String KEY_CONSENT_ACCEPTED = "consent_accepted";
    private static final String KEY_LAST_SYNC_MS = "last_sync_timestamp_ms";
    private static final String KEY_LAST_SYNC_STATUS = "last_sync_status";

    private final SharedPreferences prefs;

    public PrefsHelper(Context context) {
        this.prefs = context.getApplicationContext()
                .getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
    }

    public String getRegisterNumber() {
        return prefs.getString(KEY_REGISTER_NUMBER, "");
    }

    public void setRegisterNumber(String registerNumber) {
        prefs.edit().putString(KEY_REGISTER_NUMBER, registerNumber).apply();
    }

    public boolean isConsentAccepted() {
        return prefs.getBoolean(KEY_CONSENT_ACCEPTED, false);
    }

    public void setConsentAccepted(boolean accepted) {
        prefs.edit().putBoolean(KEY_CONSENT_ACCEPTED, accepted).apply();
    }

    public long getLastSyncTimestampMs() {
        return prefs.getLong(KEY_LAST_SYNC_MS, 0L);
    }

    public void setLastSyncTimestampMs(long timestampMs) {
        prefs.edit().putLong(KEY_LAST_SYNC_MS, timestampMs).apply();
    }

    public String getLastSyncStatus() {
        return prefs.getString(KEY_LAST_SYNC_STATUS, "");
    }

    public void setLastSyncStatus(String status) {
        prefs.edit().putString(KEY_LAST_SYNC_STATUS, status).apply();
    }
}
