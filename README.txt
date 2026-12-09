NEIGHBOURNEST - ADMIN DASHBOARD + MYSQL (NO AJAX)

This package updates the admin overview only. Preserve your existing
shorme.css, login.php, index.html, memberships/moderation/content pages,
and other project files. Back up existing files before replacing them.

1. Start Apache and MySQL in XAMPP.
2. Open http://localhost/phpmyadmin and import database.sql.
3. Optional: import sample_data.sql ONCE into the empty database.
4. Copy admin.php, admin.html, admin.js and config.php into the existing
   NeighbourNest project folder under htdocs. If your project already has
   a shared config.php, merge the connection settings rather than replacing
   unrelated configuration. This package uses neighbournest_db, not simple_db.
5. Sign in through your existing login.php. The login must set these
   session variables: user_id (positive integer), username, role ('admin').
6. Open http://localhost/YOUR-PROJECT-FOLDER/admin.php.
7. In phpMyAdmin, edit the status of a record and refresh the dashboard.

Expected counts with optional sample data:
Pending memberships: 2
Flagged posts: 1
Unresolved issues: 2
Published events: 2
Active services: 2

Notes:
- The five tables are a proposed minimal schema based on the uploaded admin.js.
- The supplied login/session validation is retained, not a new login system.
- Other linked pages are unchanged; their changes will not automatically
  update MySQL until their backend is also connected to these tables.
- Published events are counted by status only, matching the original JS;
  no event date filter was present in the provided source.
- The default root/empty password is for a local XAMPP setup only.
- The PHP syntax was checked; a live MySQL server is not available here.
