# DEV TAMIM TOPUP — Railway Deployment

এই প্যাকেজটি তোমার NextTopup PHP + MySQL ওয়েবসাইটকে Railway-এ চালানোর জন্য প্রস্তুত করা হয়েছে।

## ১) Railway-এ প্রজেক্ট তৈরি
1. Railway খুলে **New Project → Deploy from GitHub Repo** নির্বাচন করো।
2. এই ZIP extract করে ফাইলগুলো একটি নতুন GitHub repository-তে upload করো; `Dockerfile` অবশ্যই project root-এ থাকবে।
3. Railway-তে সেই repository deploy করো। Railway স্বয়ংক্রিয়ভাবে Dockerfile ব্যবহার করবে।

## ২) MySQL database যোগ করা
1. Railway project-এ **New → Database → MySQL** যোগ করো।
2. MySQL service-এর Variables/Connect তথ্য থেকে নিচের মানগুলো নাও:
   - `MYSQLHOST` → ওয়েব সার্ভিসের `DB_HOST`
   - `MYSQLPORT` → `DB_PORT`
   - `MYSQLDATABASE` → `DB_NAME`
   - `MYSQLUSER` → `DB_USER`
   - `MYSQLPASSWORD` → `DB_PASS`
3. এগুলো PHP ওয়েব সার্ভিসের Variables-এ বসাও। MySQL service-এর নিজস্ব variable reference ব্যবহার করতে পারলে সেটাই ভালো।
4. `NextTopup.sql` ফাইলের কনটেন্ট Railway MySQL-এর Query/Database client দিয়ে import করো।

## ৩) প্রয়োজনীয় ওয়েব সার্ভিস Variables
- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASS`
- `ADMIN_EMAIL` — তোমার নিজের admin email
- `ADMIN_PASSWORD` — শক্তিশালী অস্থায়ী পাসওয়ার্ড (কমপক্ষে ৮ অক্ষর)
- `SITE_URL` — deploy হওয়ার পর পাওয়া `https://...` URL
- `GOOGLE_CLIENT_ID` এবং `GOOGLE_CLIENT_SECRET` — Google Login ব্যবহার করলে; না হলে ফাঁকা রাখো

**নিরাপত্তা:** কোনো password/API secret GitHub বা ZIP-এর PHP ফাইলে লিখবে না। Railway Variables-এ রাখবে। প্রথম admin login সফল হওয়ার পর `ADMIN_PASSWORD` variable খালি করে redeploy করো।

## ৪) Deploy ও যাচাই
1. Deploy logs-এ build এবং start সফল হয়েছে কি না দেখো।
2. Railway থেকে public domain generate করো।
3. সাইটের URL খুলে homepage এবং `/admin/login.php` পরীক্ষা করো।
4. Uploads-এ ছবি সংরক্ষণের জন্য Railway volume ব্যবহার করো এবং সেটি `/var/www/html/uploads`-এ mount করো। Container filesystem স্থায়ী storage নয়।

## গুরুত্বপূর্ণ
- এটি PHP 8.2 + Apache + PDO MySQL দিয়ে তৈরি deploy wrapper।
- Railway hosting package নিজে থেকে MySQL database তৈরি বা SQL import করে না; database service যোগ করে SQL import করতে হবে।
- Payment gateway/Google OAuth-এর live credentials আলাদাভাবে configure ও test করতে হবে।
