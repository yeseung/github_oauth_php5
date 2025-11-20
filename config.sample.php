<?php
// Copy this file to config.php and fill in your values.

// === GitHub OAuth ===
define('GITHUB_CLIENT_ID',     'YOUR_GITHUB_CLIENT_ID');
define('GITHUB_CLIENT_SECRET', 'YOUR_GITHUB_CLIENT_SECRET');

// e.g. 'https://kimtaja.com' (NO trailing slash)
define('BASE_URL', 'https://example.com');

// === Database (MySQL) ===
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_pass');
define('DB_NAME', 'your_db_name');

// Optional: force HTTPS redirect on index (recommended in prod)
define('FORCE_HTTPS', false);
