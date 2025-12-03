<?php

session_start();
if (isset($_SESSION['UserID'])) {
    header("Location: ../home/home.html"); // Redirect to dashboard if already logged in
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('../SQL/sql_conn.php'); // Database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $FullName = trim($_POST['FullName'] ?? '');
    $Email = trim($_POST['Email'] ?? '');
    $Password = trim($_POST['Password'] ?? '');
    $ConfirmPassword = trim($_POST['ConfirmPassword'] ?? '');
    $PhoneNumber = trim($_POST['PhoneNumber'] ?? '');

    if ($FullName && $Email && $Password && $ConfirmPassword) {
        if ($Password === $ConfirmPassword) {
            // Hash the password
            $hashedPassword = password_hash($Password, PASSWORD_DEFAULT);

            // Insert query
            $query = "INSERT INTO users (FullName, Email, Password, PhoneNumber) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($dbc, $query);
            mysqli_stmt_bind_param($stmt, 'ssss', $FullName, $Email, $hashedPassword, $PhoneNumber);

            if (mysqli_stmt_execute($stmt)) {
                // Get the UserID of the newly registered user
                $userID = mysqli_insert_id($dbc);
                // Store the UserID in session to keep the user logged in
                $_SESSION['UserID'] = $userID;

                // Redirect to dashboard
                header("Location: ../home/home.html");
                exit();
            } else {
                $error = "Error: " . mysqli_error($dbc);
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Passwords do not match.";
        }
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
    <title>Register</title>
    <link rel="stylesheet" href="../css/template.css">
    <script src="../js/php_navigator.js" defer></script>
    <link rel="icon" type="image/x-icon" href="../images/ECH.png">
    <link rel="stylesheet" href="../css/register.css">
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

        <!-- Register Form -->
        <div class="Content">
            <div class="container">
                <h1>Register</h1>
                <?php if (!empty($error)): ?>
                    <p style="color: red; text-align: center;"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
                <form action="" method="POST">
                    <label for="FullName">Full Name</label>
                    <input type="text" id="FullName" name="FullName" required>

                    <label for="Email">Email</label>
                    <input type="email" id="Email" name="Email" required>

                    <label for="Password">Password</label>
                    <input type="password" id="Password" name="Password" required>

                    <label for="ConfirmPassword">Confirm Password</label>
                    <input type="password" id="ConfirmPassword" name="ConfirmPassword" required>

                    <label for="PhoneNumber">Phone Number (Optional)</label>
                    <input type="text" id="PhoneNumber" name="PhoneNumber">

                    <button type="submit">Register</button>
                </form>
                <p>Already have an account? <a href="signin.php">Sign in here</a></p>
            </div>
        </div>

        <!-- Footer -->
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
                    <li class="list-format"><a href="../savedprops/savedprops.php">Saved Properties</a></li>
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
