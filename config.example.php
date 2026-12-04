<?php
// ============================================================
//  Website settings. Fill in the 4 database values below.
//  hPanel → Databases → MySQL Databases shows them.
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', '');
define('DB_USER', '');   // check: hPanel > Databases > click the database > Username
define('DB_PASS', '');

// Your live address, no slash at the end. Can also be set in Admin → Settings.
define('SITE_URL', '');

// Optional: email alerts for new enquiries through SMTP.
// Leave SMTP_HOST empty to use the hosting's built-in mail() instead.
define('SMTP_HOST', '');                  // Hostinger: smtp.hostinger.com
define('SMTP_PORT', 465);
define('SMTP_SECURE', 'ssl');             // 'ssl' for 465, 'tls' for 587
define('SMTP_USER', '');                  // e.g. support@platinumpathwayservices.co.uk
define('SMTP_PASS', '');
define('SMTP_FROM', '');                  // e.g. Website <support@platinumpathwayservices.co.uk>

// Show PHP errors on screen (only turn on while fixing a problem)
define('DEBUG', false);
