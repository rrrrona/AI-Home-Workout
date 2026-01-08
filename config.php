<?php

// Konfigurasi Aplikasi
define('APP_NAME', 'AI Home Workout');
define('APP_VERSION', '1.0.0');

// Path Konfigurasi
define('BASE_PATH', __DIR__);
define('DB_PATH', BASE_PATH . '/database/database.sqlite');

// OpenRouter API Configuration
// NOTE: Pada implementasi nyata, sebaiknya gunakan Environment Variable atau input aman.
// Untuk keperluan Tugas Akhir, kita bisa set di sini atau biarkan kosong untuk diinput user.
define('OPENROUTER_API_KEY', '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'); // User akan diminta input jika kosong
define('OPENROUTER_BASE_URL', 'https://openrouter.ai/api/v1');

// Error Reporting (Aktifkan untuk development)
error_reporting(E_ALL);
ini_set('display_errors', 1);
