<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
require_once('../SQL/sql_conn.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Define the input fields for the agent information
    $fields = [
        'name', 'title', 'license_number', 'town', 'about_me'
    ];    

    $input = [];
    foreach ($fields as $field) {
        $input[$field] = trim($_POST[$field] ?? '');
    }

    // Handle file upload for agent's photo
    $photo = null;
    if (!empty($_FILES['photo']['tmp_name'])) {
        $photo = file_get_contents($_FILES['photo']['tmp_name']);
    }

    // Check if any required fields are empty
    if (in_array('', $input, true)) {
        echo "<p style='color: red; text-align: center;'>Please fill in all required fields.</p>";
    } else {
        // Insert query for adding the agent into the agents table
        $query = "INSERT INTO agents (name, title, license_number, town, about_me, photo) 
                  VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($dbc, $query);
        mysqli_stmt_bind_param($stmt, 'ssssss',
            $input['name'], $input['title'], $input['license_number'], 
            $input['town'], $input['about_me'], $photo
        );

        if (mysqli_stmt_execute($stmt)) {
            echo "<p style='color: green; text-align: center;'>Agent has been successfully added!</p>";
        } else {
            echo "<p style='color: red; text-align: center;'>Error: " . mysqli_error($dbc) . "</p>";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($dbc);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Agent</title>
    <link rel="stylesheet" href="../css/agentscss.css">
    <link rel="stylesheet" href="../css/template.css">
    <script src="../js/logout.js" defer></script>
    <script src="../js/username.js" defer></script>
</head>
<body>
    <div class="page">
        <div class="ageSParent">
            <h2>Add New Agent</h2>
        </div>
        <div class="header">
        <div class="options">
          <a href="../buypage/gridbuy.php" style="text-decoration: none;">
            <div class="headerButton">
              <span class="buttonContent">Buy</span>
            </div>
          </a>
          <a href="../rent/rent.php" style="text-decoration: none;">
            <div class="headerButton">
              <span class="buttonContent">Rent</span>
            </div>
          </a>
          <a href="../sellpage/sellpage.php" style="text-decoration: none;">
            <div class="headerButton">
              <span class="buttonContent">Sell</span>
            </div>
          </a>
        </div>
        <a href="../home/home.html" class="logo-button">
          <img src="../Images/ECH.png" alt="Logo" class="logo-image">
        </a>
        <div class="options">
          <a href="../calculators/calculators.html" style="text-decoration: none;">
            <div class="headerButton">
              <span class="buttonContent">Calculators</span>
            </div>
          </a>
          <a href="../savedprops/savedprops.php" style="text-decoration: none;">
            <div class="headerButton">
              <span class="buttonContent">Saved Properties</span>
            </div>
          </a>
          <a href="../agents/agentlist.php" style="text-decoration: none;">
            <div class="headerButton">
              <span class="buttonContent">Agents</span>
            </div>
          </a>
          <div class="signout">
            <!-- Sign In button -->
            <a href="../signin/signin.php" id="sign-in-btn" style="display: none;">
                <div class="headerButton">
                    <span class="buttonContent">Sign In</span>
                </div>
            </a>
            <!-- Log Out button -->
            <button id="log-out-btn" onclick="logout()" style="display: none;" class="headerButton">Log Out</button>
          </div>
          <span id="user-name"></span>
        </div>
      </div>
        <div class="main">
            <form action="addagent.php" method="POST" enctype="multipart/form-data">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required><br><br>

                <label for="title">Title:</label>
                <input type="text" id="title" name="title" required><br><br>

                <label for="license_number">License #:</label>
                <input type="text" id="license_number" name="license_number" required><br><br>

                <label for="town">Town:</label>
                <input type="text" id="town" name="town" required><br><br>

                <label for="about_me">About Me:</label>
                <textarea id="about_me" name="about_me" required></textarea><br><br>

                <label for="photo">Agent Photo:</label>
                <input type="file" id="photo" name="photo" accept="image/*" required><br><br>

                <button type="submit">Add Agent</button>
            </form>
        </div>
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