<?php

return [
    'connection' => env('DB_CONNECTION', 'pgsql'),
    'pg_dump' => env('PG_DUMP_PATH', 'pg_dump'),
    'pg_restore' => env('PG_RESTORE_PATH', 'pg_restore'),
    'timeout' => (int) env('DB_BACKUP_TIMEOUT', 600),
    'max_upload_kilobytes' => (int) env('DB_BACKUP_MAX_UPLOAD_KB', 512000),
    'required_tables' => [
        'cihaz',
        'departman',
        'demirbas_turu',
        'isletim_sistemi',
        'kisiler',
        'office_surum',
    ],
];
