Water User Dashboard Package
============================

Files included:
- dashboard.php              (main dashboard; will include dashboard_original.php if present)
- dashboard_original.php     (your uploaded dashboard.php, if uploaded)
- config.php                 (edit DB credentials)
- save_settings.php          (updates rate_per_m3)
- db_init.sql                (creates database schema only; no sample inserts)

Setup:
1. Place these files in your web server directory.
2. Edit config.php to match your DB credentials.
3. Import db_init.sql into MySQL to create schema:
   mysql -u root -p < db_init.sql
4. Insert initial settings manually, e.g.:
   INSERT INTO settings (setting_key, setting_value) VALUES ('rate_per_m3', '50.00'), ('currency', '₱');
5. Create users and readings using your existing admin tools or import data.
6. Open: http://your-server/dashboard.php?user_id=1

Notes:
- No login included (per request). Switch users via ?user_id= parameter.
- dashboard.php will prefer your uploaded dashboard_original.php (so your file is preserved).
