I need help debugging and fixing two issues on my application's Reports page:

Issue 1: Low Stock Report "Failed to Load Data"
Problem: Even when low stock items exist in the database, the Low Stock Report section fails to display them and throws a "Failed to Load Data" error message.

Goal: Identify whether this is an API/backend fetching issue, an authorization/permission error, an unhandled data format mismatch (e.g., null values, incorrect JSON structure), or a state management failure, and fix it so low stock items render properly.

Issue 2: Low Stock Report Section Disappears on Navigation
Problem: If I navigate away from the "Low Stock Report" section (or switch tabs/views within the Reports page) and then return, the entire section disappears completely.
