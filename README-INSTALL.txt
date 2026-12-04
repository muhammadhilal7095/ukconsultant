MUHAMMAD HILAL GLOBAL CONSULTANCY: WEBSITE (PHP + MySQL)
=======================================================

Works on normal Hostinger web hosting. Node.js is not needed.
Needs PHP 8.1 or newer (Hostinger default is fine) and one MySQL database.


STEP 1: CREATE THE DATABASE
---------------------------
1. hPanel > Databases > MySQL Databases.
2. Create a new database and user. Write down:
   - Database name   (looks like u451485872_website)
   - Username        (looks like u451485872_admin)
   - Password
   You can also use the database you already made.


STEP 2: IMPORT database.sql
---------------------------
1. hPanel > Databases > phpMyAdmin > Enter phpMyAdmin.
2. Click your database name on the left.
3. Open the "Import" tab > Choose file > select database.sql > click "Import" (bottom of page).
4. You should see "Import has been successfully finished".
   It creates the tables and adds the 3 blog posts, page SEO, settings and the admin login.

   Note: importing again later deletes and recreates all tables (posts, enquiries etc.).
   Only import once, unless you want to start fresh.


STEP 3: UPLOAD THE WEBSITE FILES
--------------------------------
1. hPanel > Files > File Manager > open public_html.
2. Delete Hostinger's placeholder files there (default.php / index.html), if any.
3. Upload the website zip into public_html and Extract it there.
   After extracting, public_html must directly contain: index.php, .htaccess, config.php,
   app, assets, admin-assets, uploads ...
   (If they ended up inside a sub-folder, move them up into public_html.)
4. Delete the zip file afterwards.

   .htaccess starts with a dot, so File Manager may hide it. It must be there:
   File Manager > Settings > "Show hidden files".


STEP 4: CONNECT THE DATABASE (config.php)
-----------------------------------------
1. In File Manager, right-click config.php > Edit.
2. Fill in the values from Step 1:
     define('DB_NAME', 'u451485872_website');
     define('DB_USER', 'u451485872_admin');
     define('DB_PASS', 'your password');
   Keep DB_HOST as 'localhost'.
3. Set your address:  define('SITE_URL', 'https://www.yourdomain.co.uk');
4. Save.


STEP 5: OPEN THE WEBSITE
------------------------
- Website: https://yourdomain
- Admin:   https://yourdomain/admin
  Email:    support@platinumpathwayservices.co.uk
  Password: the same temporary password as before

Change the password straight away: Admin > Account & users > Change password.


AFTER IT'S LIVE
---------------
1. Admin > Site settings: check the website address, add the Google Search Console tag.
2. Admin > Site settings > Advanced SEO: tick "Always use the main website address".
3. Google Search Console > Sitemaps: submit https://yourdomain/sitemap.xml
4. Send a test message through the contact form; it appears in Admin > Enquiries.
5. hPanel > Security > SSL: make sure SSL (https) is active for the domain.


EMAIL ALERTS FOR NEW ENQUIRIES
------------------------------
Alerts go to the address in Admin > Site settings > Enquiry notifications.
By default the hosting's own mail is used. If alerts don't arrive (check spam), use SMTP:
in config.php set
  SMTP_HOST = 'smtp.hostinger.com', SMTP_PORT = 465, SMTP_SECURE = 'ssl',
  SMTP_USER = 'support@platinumpathwayservices.co.uk', SMTP_PASS = that mailbox's password,
  SMTP_FROM = 'Website <support@platinumpathwayservices.co.uk>'
Enquiries are always saved in the admin, whether email works or not.


BACKUPS
-------
- Database: phpMyAdmin > your database > Export > Go  (saves a .sql file)
- Images you upload in the admin: the "uploads" folder
Hostinger also makes automatic backups (hPanel > Files > Backups).


PROBLEMS?
---------
- "The website can't connect to its database": check DB_NAME, DB_USER, DB_PASS in config.php,
  and that database.sql was imported.
- Every page except the home page shows "404 Not Found" (Hostinger's page, not ours):
  the .htaccess file is missing. Upload it again (show hidden files).
- A blank page or "Something went wrong": in config.php set DEBUG to true, reload the page,
  and send a screenshot of the error. Set it back to false afterwards.
- PHP version: hPanel > Advanced > PHP Configuration > choose PHP 8.2 or 8.3.
