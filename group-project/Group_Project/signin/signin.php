<?php

session_start();
if (isset($_SESSION['UserID'])) {
    header("Location: logout.php"); // Redirect to logout if already logged in
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('../SQL/sql_conn.php'); // Database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $Email = trim($_POST['Email'] ?? '');
    $Password = trim($_POST['Password'] ?? '');

    if ($Email && $Password) {
        // Updated query to include Admin column
        $query = "SELECT UserID, Password, Admin FROM users WHERE Email = ?";
        $stmt = mysqli_prepare($dbc, $query);
        mysqli_stmt_bind_param($stmt, 's', $Email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        
        if (mysqli_stmt_num_rows($stmt) === 1) {
            // Bind additional Admin column
            mysqli_stmt_bind_result($stmt, $userID, $hashedPassword, $isAdmin);
            mysqli_stmt_fetch($stmt);

            // Verify the password
            if (password_verify($Password, $hashedPassword)) {
                // Store the UserID in session to keep the user logged in
                $_SESSION['UserID'] = $userID;
                $_SESSION['Admin'] = $isAdmin;
                
                // Check if user is an admin and route accordingly
                if ($isAdmin == 1) {
                    // Redirect to admin dashboard
                    header("Location: ./dashboard.php");
                } else {
                    // Redirect to regular user dashboard
                    header("Location: ../home/home.html");
                }
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $error = "Please fill in all required fields.";
    }
    mysqli_close($dbc);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="../css/template.css">
    <link rel="icon" type="image/x-icon" href="../images/ECH.png">
    <script src="../js/php_navigator.js" defer></script>
    <link rel="stylesheet" href="../css/signin.css">
</head>
<body>
    <div class="page">
        <!-- Header -->
        <div class="header">
            <div class="options">
                <button id="Buy_button" class="headerButton">Buy</button>
                <button id="Rent_button" class="headerButton">Rent</button>
                <button id="Sell_button" class="headerButton">Sell</button>
            </div>
            <a href="../home/Home.html" class="logo-button">
                <img src="../Images/ECH.png" alt="Logo" class="logo-image">
            </a>
            <div class="options">
                <button id="Calculator_button" class="headerButton">Calculators</button>
                <button id="Saved_Properties_button" class="headerButton">Saved Properties</button>
                <button id="Agents_button" class="headerButton">Agents</button>
                <button id="Sign_In_button" class="headerButton" style="display: none;">Sign In</button>
                <button id="log-out-btn" onclick="phplogout()" style="display: none;" class="headerButton">Log Out</button>
                <span id="user-name"></span>
            </div>
        </div>

        <!-- Sign-In Form -->
        <div class="Content">
            <div class="container">
                <h1>Sign In</h1>
                <?php if (!empty($error)): ?>
                    <p style="color: red; text-align: center;"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
                <form action="" method="POST">
                    <label for="Email">Email</label>
                    <input type="email" id="Email" name="Email" required>

                    <label for="Password">Password</label>
                    <input type="password" id="Password" name="Password" required>

                    <button type="submit">Sign In</button>
                </form>
                <p>Don't have an account? <a href="register.php">Register here</a></p>
            </div>
        </div>

        <!-- Footer - Same as original -->
        <div class="Footer">
            <div class="Footer_links">
                <ul class="Footer_list">
                    <li class="list-format"><a href="../buypage/gridbuy.php">Buy</a></li>
                    <li class="list-format"><a href="../rent/rent.php">Rent</a></li>
                    <li class="list-format"><a href="../sellpage/sellpage.php">Sell</a></li>
                    <li class="list-format"><a href="../aboutus/aboutus.html">About us</a></li>
                    <li class="list-format"><a href="../contactus/contactus.html">Contact Us</a></li>
                    <li class="list-format"><a href="../agents/agentlist.php">Our Agents</a></li>
                    <li class="list-format"><a href="../calculators/calculators.html">Calculators</a></li>
                    <li class="list-format"><a href="../savedprops/savedprops.html">Saved Properties</a></li>
                    <!--In actual implementation these will link to the specific socials pages e.g. x.com/EAC-->
                    <li class="list-format"><a href="https://x.com" target="_blank">X</a></li>
                    <li class="list-format"><a href="https://facebook.com" target="_blank">Facebook</a></li>
                    <li class="list-format"><a href="../faq/faqpage.html">FAQ</a></li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>