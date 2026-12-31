# Pixel Topup (PHP + MySQL) সেটআপ
1. cPanel > MySQL Databases: ডাটাবেস ও ইউজার তৈরি করে ALL PRIVILEGES দিন।
2. phpMyAdmin > ঐ ডাটাবেস > Import > database.sql
3. ZIP ফাইলটি public_html-এ আপলোড করে Extract করুন।
4. config/config.php এ DB_NAME, DB_USER, DB_PASS, ADMIN_EMAIL, ADMIN_PASSWORD (৮+ অক্ষর) বসান।
5. PHP ভার্সন 8.1+ দিন (pdo_mysql, curl, mbstring চালু)।
6. yourdomain.com/admin/login.php এ লগইন করুন, তারপর config.php-তে ADMIN_PASSWORD খালি করে দিন।
7. Settings-এ bKash/Nagad/Rocket নাম্বার, WhatsApp, Telegram, API URL দিন। API URL-এ {uid}, {like}, {server} ব্যবহার করা যায়।

## Google Login
Google Cloud Console > Credentials > OAuth client ID (Web application)।
Authorized redirect URI: https://yourdomain.com/google-callback.php
(সাবফোল্ডারে থাকলে: https://yourdomain.com/folder/google-callback.php)
config.php-তে GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, SITE_URL বসান (SITE_URL-এ ফোল্ডারের নাম দেবেন না)।

SSL (https) চালু রাখুন।
