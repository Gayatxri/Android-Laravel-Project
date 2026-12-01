<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Monitor API Key
    |--------------------------------------------------------------------------
    |
    | Shared secret sent by the Android app in the X-API-KEY header.
    | Override MONITOR_API_KEY in .env for production deployments.
    |
    */
    'api_key' => env('MONITOR_API_KEY', 'dev-monitor-api-key-2026'),

    /*
    |--------------------------------------------------------------------------
    | Package Name to Friendly App Name Map
    |--------------------------------------------------------------------------
    */
    'package_map' => [
        'com.whatsapp' => 'WhatsApp',
        'com.whatsapp.w4b' => 'WhatsApp Business',
        'com.instagram.android' => 'Instagram',
        'com.google.android.youtube' => 'YouTube',
        'com.snapchat.android' => 'Snapchat',
        'com.zhiliaoapp.musically' => 'TikTok',
        'com.ss.android.ugc.trill' => 'TikTok',
        'com.facebook.katana' => 'Facebook',
        'com.facebook.orca' => 'Messenger',
        'com.twitter.android' => 'X (Twitter)',
        'org.telegram.messenger' => 'Telegram',
        'com.discord' => 'Discord',
        'com.reddit.frontpage' => 'Reddit',
        'com.spotify.music' => 'Spotify',
        'com.netflix.mediaclient' => 'Netflix',
        'com.amazon.avod.thirdpartyclient' => 'Prime Video',
        'in.startv.hotstar' => 'Disney+ Hotstar',
        'com.pubg.imobile' => 'BGMI',
        'com.tencent.ig' => 'PUBG Mobile',
        'com.dts.freefireth' => 'Free Fire',
        'com.dts.freefiremax' => 'Free Fire MAX',
        'com.android.chrome' => 'Google Chrome',
        'org.mozilla.firefox' => 'Firefox',
        'com.openai.chatgpt' => 'ChatGPT',
        'com.google.android.apps.bard' => 'Gemini',
        'com.linkedin.android' => 'LinkedIn',
        'com.google.android.gm' => 'Gmail',
    ],

    /*
    |--------------------------------------------------------------------------
    | Ignored System & Launcher Packages
    |--------------------------------------------------------------------------
    |
    | Events from these packages are excluded from "Apps Captured" and do not
    | trigger "Phone Active" status in admin reports.
    |
    */
    'ignored_packages' => [
        'com.college.usagemonitor',
        'com.android.launcher',
        'com.android.launcher3',
        'com.google.android.apps.nexuslauncher',
        'com.sec.android.app.launcher',
        'com.miui.home',
        'com.mi.android.globallauncher',
        'com.oppo.launcher',
        'com.coloros.launcher',
        'com.vivo.launcher',
        'com.bbk.launcher2',
        'com.oneplus.launcher',
        'com.realme.launcher',
        'com.huawei.android.launcher',
        'com.android.systemui',
        'com.android.settings',
        'com.android.packageinstaller',
        'com.google.android.packageinstaller',
        'com.google.android.permissioncontroller',
        'com.android.permissioncontroller',
        'android',
    ],
];
