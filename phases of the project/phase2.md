Phase 2: Authentication, Session Management & Login UI
Objective: Secure the application, handle user sessions, create CSRF protection, and build the standalone login page.
Files to Create/Modify:
[NEW] config/session.php
[NEW] classes/User.php (Partial: Login only)
[NEW] views/login.php
[NEW] views/header.php (Standalone <head> for login)
[NEW] views/footer.php (Standalone scripts for login)
[MODIFY] index.php (Basic router for login/logout only)
Detailed Instructions for AI:
config/session.php: Start session securely (session_set_cookie_params). Create helper functions: requireLogin() (redirects to ?page=login if $_SESSION['user_id'] is missing), requireAdmin() (checks $_SESSION['role'] == 'admin'), generateCsrfToken(), and validateCsrfToken($token).
classes/User.php: Create the User class. Implement login($username, $password). It should query the users table by username, verify the password using password_verify(), and return the user array (excluding password hash) or false.
views/login.php: Build a centered, clean Bootstrap 5 login card. Include username/password inputs, a hidden CSRF token field, and a submit button. Display error flash messages if login fails.
index.php: Set up a basic front controller. If ?page=login, show login. If ?action=logout, destroy session and redirect. If no session, force redirect to login.
Verification Milestone:
Seed a test user in the database (using password_hash()). Access the app, get redirected to login, enter credentials, and successfully log in (session should be set).
