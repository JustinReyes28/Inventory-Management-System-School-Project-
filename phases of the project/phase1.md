Phase 1: Foundation, Configuration & Database Connection
Objective: Establish the database connection, error handling, and core configuration. Ensure the PHP environment can talk to MySQL.
Files to Create/Modify:
[NEW] config/db.php
Detailed Instructions for AI:
Create config/db.php using PHP PDO.
Define constants or a class for database credentials (Host: 127.0.0.1, DB: inventory_system, User: root, Pass: ``).
Implement a singleton pattern or a simple function getDBConnection() that returns a PDO instance.
Set PDO error mode to PDO::ERRMODE_EXCEPTION and default fetch mode to PDO::FETCH_ASSOC.
Set charset to utf8mb4.
Wrap the connection in a try-catch block. If it fails, die with a secure, generic error message (do not leak credentials).
Verification Milestone:
Create a temporary test_db.php that includes config/db.php and runs a simple SELECT 1. If it outputs successfully, the DB connection is solid. Delete the test file.
