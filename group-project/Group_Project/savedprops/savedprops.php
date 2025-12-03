<?php
// Database connection
require_once('../SQL/sql_conn.php');

session_start();

// Check if the user is logged in
if (!isset($_SESSION['UserID'])) {
    // If not logged in, redirect to sign-in page
    header("Location: ../signin/signin.php");
    exit;
}

$userID = $_SESSION['UserID']; // Get the UserID from the session

// Check if the delete form was submitted
if (isset($_POST['deleteProperty'])) {
  // Get the listingID from the form
  $listingID = $_POST['listingID'];

  // Make sure you're connected to the database
  require_once('../SQL/sql_conn.php');

  // Prepare and execute the delete query
  $query = "DELETE FROM saved_properties WHERE listingID = '$listingID'";
  
  if (mysqli_query($dbc, $query)) {
      // If successful, redirect to the saved properties page or display a success message
      header("Location: savedprops.php");  // Redirect to refresh and remove the deleted property
      exit();
  } else {
      // Handle any errors during deletion
      echo "Error: " . mysqli_error($dbc);
  }
}

// Query to fetch saved properties for the logged-in user
$query = "SELECT sp.*, hf.* 
          FROM saved_properties sp
          JOIN housesforsale hf ON sp.listingID = hf.ListingID
          WHERE sp.userID = '$userID'";

$result = mysqli_query($dbc, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($dbc));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Properties</title>
    <link rel="stylesheet" href="../css/savedprops.css">
    <link rel="stylesheet" href="../css/template.css">
    <script src="../js/logout.js" defer></script>
    <script src="../js/username.js" defer></script>

</head>
<body>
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
      <div class= "main">
        <div class= "cardContainer">
          <div class="Saved_Properties_cards">
              <ul class="card_list">
                  <?php
                  // Check if any properties were found
                  if (mysqli_num_rows($result) > 0) {
                    while ($property = mysqli_fetch_assoc($result)) {
                        $listingID = $property['listingID']; // Unique identifier for each property
                        echo '<li id="property-' . $listingID . '">
                            <div class="card">
                                <img src="' . ($property['Photos'] ? 'data:image/jpeg;base64,' . base64_encode($property['Photos']) : '../images/default_image.jpg') . '" alt="Picture of house at ' . htmlspecialchars($property["PropertyAddress"]) . '" style="width:100%">
                                <div class="container">
                                    <h3>' . '$' . number_format($property["AskingPrice"]) . '</h3>
                                    <ul class="card-description">
                                        <li>' . $property["Bedrooms"] . ' Beds</li>
                                        <li>' . $property["Bathrooms"] . ' Baths</li>
                                        <li>' . $property["SquareFootage"] . ' Sq Ft</li>
                                    </ul>
                                    <p><strong>Property Address:</strong> ' . htmlspecialchars($property["PropertyAddress"]) . '</p>
                                    <p>' . nl2br(htmlspecialchars($property["PropertyDescription"])) . '</p>
                                    <!-- Delete button form -->
                                    <form action="" method="POST">
                                      <input type="hidden" name="listingID" value="' . $property["ListingID"] . '">
                                      <button type="submit" name="deleteProperty" class="delete-btn">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </li>';
                    }
                } else {
                    echo "<p>You have no saved properties.</p>";
                }
                  ?>
              </ul>
          </div>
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
</body>
</html>

<?php
// Close the database connection
mysqli_close($dbc);
?>