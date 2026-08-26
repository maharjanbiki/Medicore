MEDICARE HMS - FRONTEND DESIGN

This version changes only the frontend presentation.

PHP/MySQL backend files are retained.
The CSS file is:
assets/css/style.css

IMPORTANT:
1. Extract the complete hms folder into XAMPP/htdocs/.
2. Do not open home.php directly with File Explorer.
3. Start Apache in XAMPP.
4. Open:
   http://localhost/hms/
5. If your folder has another name, use:
   http://localhost/YOUR_FOLDER_NAME/

The home page loads CSS with a relative path:
./assets/css/style.css?v=20260825

If the page still appears as plain text, the browser is not receiving the CSS file. Check that this URL opens in the browser:
http://localhost/hms/assets/css/style.css?v=20260825

Do not delete or move the assets folder.
