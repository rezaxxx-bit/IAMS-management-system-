<?php

return [

    'backup' => [
        /*
         * Nama aplikasi ini. Anda dapat menggunakan nama ini untuk
         * memonitor backup.
         */
        'name' => env('APP_NAME', 'IAMS') . '-backup',

        'source' => [
            'files' => [
                /*
                 * Daftar direktori dan file yang akan disertakan dalam backup.
                 */
                'include' => [
                    base_path(),
                ],

                /*
                 * Direktori dan file ini akan dikecualikan dari backup.
                 *
                 * Direktori yang digunakan oleh proses backup akan otomatis dikecualikan.
                 */
                'exclude' => [
                    // Vendor dan node_modules tidak perlu dibackup
                    base_path('vendor'),
                    base_path('node_modules'),
                    
                    // Storage untuk file besar (bisa di-exclude untuk hemat space)
                    storage_path('app/public/exports'),
                    storage_path('app/public/qrcodes'),
                    storage_path('app/public/backups'),
                    
                    // Log files
                    storage_path('logs'),
                    
                    // Cache files
                    storage_path('framework/cache'),
                    storage_path('framework/sessions'),
                    storage_path('framework/testing'),
                    storage_path('framework/views'),
                ],

                /*
                 * Menentukan apakah symlinks harus diikuti.
                 */
                'follow_links' => false,

                /*
                 * Menentukan apakah harus menghindari folder yang tidak dapat dibaca.
                 */
                'ignore_unreadable_directories' => true,

                /*
                 * Path ini digunakan untuk membuat direktori dalam file zip yang dihasilkan menjadi relatif
                 * Atur ke `null` untuk menyertakan path absolut lengkap
                 */
                'relative_path' => base_path(),
            ],

            /*
             * Nama koneksi database yang harus dibackup
             * MySQL, PostgreSQL, SQLite dan MongoDB didukung.
             */
            'databases' => [
                env('DB_CONNECTION', 'mysql'),
            ],
        ],

        /*
         * Database dump dapat dikompresi untuk mengurangi penggunaan ruang disk.
         * Menggunakan Gzip untuk kompresi database.
         */
        'database_dump_compressor' => Spatie\DbDumper\Compressors\GzipCompressor::class,

        /*
         * Jika ditentukan, nama file database dump akan mengandung timestamp.
         */
        'database_dump_file_timestamp_format' => 'Y-m-d-H-i-s',

        /*
         * Base dari nama file dump, bisa 'database' atau 'connection'
         */
        'database_dump_filename_base' => 'database',

        /*
         * Ekstensi file yang digunakan untuk file database dump.
         */
        'database_dump_file_extension' => 'sql',

        'destination' => [
            /*
             * Algoritma kompresi yang digunakan untuk membuat arsip zip.
             * Menggunakan DEFLATE untuk kompresi optimal.
             */
            'compression_method' => defined('ZipArchive::CM_DEFLATE') ? ZipArchive::CM_DEFLATE : 8,

            /*
             * Level kompresi: 1 (paling cepat) hingga 9 (paling kuat)
             * Level 6 memberikan keseimbangan antara kecepatan dan ukuran.
             */
            'compression_level' => 6,

            /*
             * Prefix nama file untuk file backup zip.
             */
            'filename_prefix' => 'iams-backup-',

            /*
             * Nama disk tempat backup akan disimpan.
             * Untuk production, tambahkan 's3' atau cloud storage lainnya.
             */
            'disks' => [
                'local',
                // 's3', // Uncomment untuk production
            ],
        ],

        /*
         * Direktori tempat file temporary akan disimpan.
         */
        'temporary_directory' => storage_path('app/backup-temp'),

        /*
         * Password untuk enkripsi arsip.
         * Atur ke `null` untuk menonaktifkan enkripsi.
         */
        'password' => env('BACKUP_ARCHIVE_PASSWORD', null),

        /*
         * Algoritma enkripsi untuk enkripsi arsip.
         * Untuk keamanan tambahan, atur ke AES-256.
         */
        'encryption' => defined('ZipArchive::EM_AES_256') ? ZipArchive::EM_AES_256 : false,

        /*
         * Jumlah percobaan jika command backup mengalami exception.
         */
        'tries' => 3,

        /*
         * Jumlah detik untuk menunggu sebelum mencoba backup baru jika percobaan sebelumnya gagal.
         */
        'retry_delay' => 60,
    ],

    /*
     * Notifikasi ketika event tertentu terjadi.
     */
    'notifications' => [
        'notifications' => [
            \Spatie\Backup\Notifications\Notifications\BackupHasFailedNotification::class => ['mail'],
            \Spatie\Backup\Notifications\Notifications\UnhealthyBackupWasFoundNotification::class => ['mail'],
            \Spatie\Backup\Notifications\Notifications\CleanupHasFailedNotification::class => ['mail'],
            \Spatie\Backup\Notifications\Notifications\BackupWasSuccessfulNotification::class => ['mail'],
            \Spatie\Backup\Notifications\Notifications\HealthyBackupWasFoundNotification::class => ['mail'],
            \Spatie\Backup\Notifications\Notifications\CleanupWasSuccessfulNotification::class => ['mail'],
        ],

        /*
         * Notifiable yang akan menerima notifikasi.
         */
        'notifiable' => \Spatie\Backup\Notifications\Notifiable::class,

        'mail' => [
            'to' => env('BACKUP_NOTIFICATION_EMAIL', env('MAIL_FROM_ADDRESS', 'admin@iams.com')),

            'from' => [
                'address' => env('MAIL_FROM_ADDRESS', 'noreply@iams.com'),
                'name' => env('MAIL_FROM_NAME', 'IAMS Backup System'),
            ],
        ],

        'slack' => [
            'webhook_url' => env('BACKUP_SLACK_WEBHOOK_URL', ''),

            /*
             * Jika ini diatur ke null, channel default dari webhook akan digunakan.
             */
            'channel' => env('BACKUP_SLACK_CHANNEL', null),

            'username' => env('BACKUP_SLACK_USERNAME', 'IAMS Backup Bot'),

            'icon' => env('BACKUP_SLACK_ICON', ':floppy_disk:'),
        ],

        'discord' => [
            'webhook_url' => env('BACKUP_DISCORD_WEBHOOK_URL', ''),

            'username' => env('BACKUP_DISCORD_USERNAME', 'IAMS Backup'),

            'avatar_url' => env('BACKUP_DISCORD_AVATAR_URL', ''),
        ],
    ],

    /*
     * Spesifikasi backup yang harus dimonitor.
     */
    'monitor_backups' => [
        [
            'name' => env('APP_NAME', 'IAMS'),
            'disks' => ['local'],
            'health_checks' => [
                // Backup harus dibuat maksimal 1 hari yang lalu
                \Spatie\Backup\Tasks\Monitor\HealthChecks\MaximumAgeInDays::class => 1,
                
                // Total storage backup tidak boleh melebihi 5GB
                \Spatie\Backup\Tasks\Monitor\HealthChecks\MaximumStorageInMegabytes::class => 5000,
                
                // Backup minimal 1 yang harus ada
                \Spatie\Backup\Tasks\Monitor\HealthChecks\MinimumAvailabilityInDays::class => 1,
            ],
        ],
    ],

    'cleanup' => [
        /*
         * Strategi untuk membersihkan backup lama.
         * Default strategy akan menjaga backup untuk periode tertentu.
         */
        'strategy' => \Spatie\Backup\Tasks\Cleanup\Strategies\DefaultStrategy::class,

        'default_strategy' => [
            /*
             * Jumlah hari untuk menjaga semua backup.
             */
            'keep_all_backups_for_days' => env('BACKUP_KEEP_ALL_DAYS', 7),

            /*
             * Setelah periode "keep_all_backups_for_days" berakhir, backup terbaru
             * dari hari itu akan disimpan.
             */
            'keep_daily_backups_for_days' => env('BACKUP_KEEP_DAILY_DAYS', 16),

            /*
             * Setelah periode "keep_daily_backups_for_days" berakhir, backup terbaru
             * dari minggu itu akan disimpan.
             */
            'keep_weekly_backups_for_weeks' => env('BACKUP_KEEP_WEEKLY_WEEKS', 8),

            /*
             * Setelah periode "keep_weekly_backups_for_weeks" berakhir, backup terbaru
             * dari bulan itu akan disimpan.
             */
            'keep_monthly_backups_for_months' => env('BACKUP_KEEP_MONTHLY_MONTHS', 4),

            /*
             * Setelah periode "keep_monthly_backups_for_months" berakhir, backup terbaru
             * dari tahun itu akan disimpan.
             */
            'keep_yearly_backups_for_years' => env('BACKUP_KEEP_YEARLY_YEARS', 2),

            /*
             * Setelah membersihkan backup, hapus backup tertua sampai
             * jumlah megabyte ini tercapai.
             * Atur null untuk ukuran tidak terbatas.
             */
            'delete_oldest_backups_when_using_more_megabytes_than' => env('BACKUP_MAX_STORAGE_MB', 5000),
        ],

        /*
         * Jumlah percobaan jika command cleanup mengalami exception.
         */
        'tries' => 3,

        /*
         * Jumlah detik untuk menunggu sebelum mencoba cleanup baru jika percobaan sebelumnya gagal.
         */
        'retry_delay' => 30,
    ],

];