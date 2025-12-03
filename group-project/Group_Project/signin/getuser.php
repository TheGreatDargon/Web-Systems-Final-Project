<?php
session_start();
require_once('../SQL/sql_conn.php'); // Database connection
// Check if user is logged in
if (isset($_SESSION['UserID'])) {
    $user_id = $_SESSION['UserID'];

    // Prepare the SQL query to get the username
    $query = "SELECT FullName FROM users WHERE UserID = ?";

    if ($stmt = $dbc->prepare($query)) {
        // Bind the parameter
        $stmt->bind_param("i", $user_id);

        // Execute the statement
        $stmt->execute();

        // Bind the result
        $stmt->bind_result($username);

        // Fetch the result
        if ($stmt->fetch()) {
            // Successfully retrieved the username
            echo $username;
        } else {
            // If no result is returned
            echo '';
        }

        $stmt->close();
    } else {
        // If query preparation fails
        error_log("SQL Error: " . $dbc->error); // Log SQL error
        echo "Error: " . $dbc->error;
    }
} else {
    // If no user ID is in the session, return an empty string
    echo '';
}

$dbc->close();
?>