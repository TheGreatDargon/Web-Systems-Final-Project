<?php
require_once('../SQL/sql_conn.php');

// Query to get all agents from the database
$query = "SELECT * FROM agents";
$result = mysqli_query($dbc, $query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agents List</title>
    <link rel="stylesheet" href="../css/agentscss.css">
    <link rel="stylesheet" href="../css/template.css">
    <script src="../js/logout.js" defer></script>
    <script src="../js/username.js" defer></script>
</head>
<body>
    <div class="page">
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
          <div class="cardContainer">
              <?php
              if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                      // Get the agent's photo and encode it
                      $photo = base64_encode($row['photo']);
                      echo "<div class='agentCard'>";
                        echo "<div class='topSection'>";
                          echo "<div class='agentPic'>";
                      echo "<img src='data:image/jpeg;base64, $photo' alt='Image of " . htmlspecialchars($row['name']) . "'>";
                      echo "</div>";
                      echo "<div class='agentInfo'>";
                      echo "<h2>" . htmlspecialchars($row['name']) . "</h2>";
                      echo "<p>" . htmlspecialchars($row['title']) . "</p>";
                      echo "<p>License # " . htmlspecialchars($row['license_number']) . "</p>";
                      echo "<p>" . htmlspecialchars($row['town']) . "</p>";
                      echo "</div>";
                      echo "</div>";
                      echo "<div class='bottomSection'>";
                      echo "<div class='agentDetails'>";
                      echo "<p>About Me: " . htmlspecialchars($row['about_me']) . "</p>";
                      echo "</div>";
                      echo "</div>";
                      echo "</div>";
                  }
              } else {
                  echo "<p>No agents found.</p>";
              }

              mysqli_close($dbc);
              ?>
          </div>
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