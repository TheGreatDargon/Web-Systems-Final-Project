<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
require_once('../SQL/sql_conn.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fields = [
        'FullName', 'EmailAddress', 'PhoneNumber',
        'PropertyAddress', 'AskingPrice', 'Bedrooms', 'Bathrooms',
        'SquareFootage', 'YearBuilt', 'PropertyType', 'PropertyDescription',
        'SpecialFeatures', 'ListingType'
    ];    
    $input = [];
    foreach ($fields as $field) {
        $input[$field] = htmlspecialchars(trim($_POST[$field] ?? ''), ENT_QUOTES);
    }

    // Automatically set DateListed to the current date
    $DateListed = date("Y-m-d"); // Current date in 'YYYY-MM-DD' format

    // Handle file upload for Photos
    $Photos = null;
    if (!empty($_FILES['Photos']['tmp_name'])) {
        $Photos = file_get_contents($_FILES['Photos']['tmp_name']);
    }

    // Check if any required fields are empty
    if (in_array('', $input, true)) {
        echo "<p style='color: red; text-align: center;'>Please fill in all required fields.</p>";
    } else {
        // Insert query without ListingID
        $query = "INSERT INTO housesforsale 
            (FullName, EmailAddress, PhoneNumber, PropertyAddress, AskingPrice, Bedrooms, Bathrooms, 
            SquareFootage, YearBuilt, PropertyType, PropertyDescription, SpecialFeatures, Photos, DateListed, ListingType) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($dbc, $query);
        mysqli_stmt_bind_param($stmt, 'ssssiisssssssss',
            $input['FullName'], $input['EmailAddress'], $input['PhoneNumber'],
            $input['PropertyAddress'], $input['AskingPrice'], $input['Bedrooms'], $input['Bathrooms'],
            $input['SquareFootage'], $input['YearBuilt'], $input['PropertyType'], $input['PropertyDescription'],
            $input['SpecialFeatures'], $Photos, $DateListed, $input['ListingType']
        );

        if (mysqli_stmt_execute($stmt)) {
            echo "<p style='color: green; text-align: center;'>Your house has been successfully listed!</p>";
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
    <title>Sell Property</title>
    <link rel="icon" type="image/x-icon" href="../images/ECH.png">
    <link rel="stylesheet" href="../css/sellpage.css">
    <link rel="stylesheet" href="../css/template.css">
    <script src="../js/php_navigator.js" defer></script>
    <script>
        // Function to update the Asking Price label based on Listing Type
        function updateAskingPriceLabel() {
            const listingType = document.getElementById("ListingType").value;
            const askingPriceLabel = document.getElementById("AskingPriceLabel");

            if (listingType === "rental") {
                askingPriceLabel.textContent = "Rent (Per Month)";
            } else {
                askingPriceLabel.textContent = "Asking Price";
            }
        }

        // Run the function on page load to ensure the label is correct based on the initial value
        window.onload = function() {
            updateAskingPriceLabel();
        };
    </script>
</head>
<body>
    <div class="page">
        <!-- Header Section -->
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

        <!-- Main Content Section -->
        <div class="Content">
            <div class="container">
                <h1>List Your Property</h1>
                <form action="" method="POST" enctype="multipart/form-data">
                    <label for="FullName">Full Name</label>
                    <input type="text" id="FullName" name="FullName" required>

                    <label for="EmailAddress">Email Address</label>
                    <input type="email" id="EmailAddress" name="EmailAddress" required>

                    <label for="PhoneNumber">Phone Number</label>
                    <input type="text" id="PhoneNumber" name="PhoneNumber" required>

                    <label for="PropertyAddress">Property Address</label>
                    <input type="text" id="PropertyAddress" name="PropertyAddress" required>

                    <label for="Bedrooms">Bedrooms</label>
                    <input type="number" id="Bedrooms" name="Bedrooms" required>

                    <label for="Bathrooms">Bathrooms</label>
                    <input type="number" id="Bathrooms" name="Bathrooms" required>

                    <label for="SquareFootage">Square Footage</label>
                    <input type="number" id="SquareFootage" name="SquareFootage" required>

                    <label for="YearBuilt">Year Built</label>
                    <input type="number" id="YearBuilt" name="YearBuilt" required>

                    <label for="PropertyType">Property Type</label>
                    <select id="PropertyType" name="PropertyType" required>
                        <option value="house">House</option>
                        <option value="condo">Condo</option>
                        <option value="townhouse">Townhouse</option>
                        <option value="apartment">Apartment</option>
                        <option value="land">Land</option>
                    </select>

                    <label for="ListingType">Listing Type</label>
                    <select id="ListingType" name="ListingType" required onchange="updateAskingPriceLabel()">
                        <option value="sale">For Sale</option>
                        <option value="rental">For Rent</option>
                    </select>

                    <label id="AskingPriceLabel" for="AskingPrice">Asking Price</label>
                    <input type="number" id="AskingPrice" name="AskingPrice" required>

                    <label for="PropertyDescription">Property Description</label>
                    <textarea id="PropertyDescription" name="PropertyDescription" required></textarea>

                    <label for="SpecialFeatures">Special Features</label>
                    <input type="text" id="SpecialFeatures" name="SpecialFeatures">

                    <label for="Photos">Photos</label>
                    <input type="file" id="Photos" name="Photos" accept="image/*">

                    <button type="submit">Submit</button>
                </form>
            </div>
        </div>

        <!-- Footer Section -->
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
                    <li class="list-format"><a href="https://x.com" target="_blank">X</a></li>
                    <li class="list-format"><a href="https://facebook.com" target="_blank">Facebook</a></li>
                    <li class="list-format"><a href="../faq/faqpage.html">FAQ</a></li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
