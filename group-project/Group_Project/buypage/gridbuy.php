<?php
// Database connection
require_once('../SQL/sql_conn.php');

// Start the session to access UserID
session_start();

// Check if the form was submitted
if (isset($_POST['save'])) {
    // Check if the UserID is set in the session
    if (!isset($_SESSION['UserID'])) {
        // Redirect to the sign-in page if the user is not logged in
        header("Location: ../signin/signin.php"); // Change this to your sign-in page URL
        exit;
    }

    $userID = $_SESSION['UserID']; // Get the UserID from the session

    // Get the ListingID from the form
    $listingID = $_POST['listingID'];
    
    // Insert the saved property into the database with both ListingID and UserID
    $query = "INSERT INTO saved_properties (listingID, userID) VALUES ('$listingID', '$userID')";
    
    // Execute the query
    if (mysqli_query($dbc, $query)) {
        echo "Property saved successfully!";
    } else {
        echo "Error saving property: " . mysqli_error($dbc);
    }
}

// Fetch property data from the database
$query = "SELECT * FROM housesforsale WHERE ListingType = 'sale'";
$result = mysqli_query($dbc, $query);

// Check if the query returns any rows
if (!$result) {
    echo "Error fetching data: " . mysqli_error($dbc);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/gridbuy.css">
    <link rel="stylesheet" href="../css/gridbuycardlist.css">
    <link rel="icon" type="image/x-icon" href="../images/ECH.png">
    <title>Buy Page</title>
    <script src="../js/php_navigator.js" defer></script>
    <script src="../js/logout.js" defer></script>
    <script>
        let map;
        let currentEnlargedMarker = null; // Tracks the currently enlarged marker

        function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 44.798316, lng: -91.498625 },
                zoom: 10
            });

            const properties = <?php
                $property_data = [];
                while ($property = mysqli_fetch_assoc($result)) {
                    $property_data[] = [
                        'address' => $property["PropertyAddress"],
                        'price' => $property["AskingPrice"],
                        'listingID' => $property["ListingID"]
                    ];
                }
                mysqli_data_seek($result, 0);
                echo json_encode($property_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
            ?>;

            console.log(properties);

            properties.forEach(function(property) {
                geocodeAddress(property.address, property);
            });
        }

        function geocodeAddress(address, property) {
            const geocoder = new google.maps.Geocoder();

            geocoder.geocode({ 'address': address }, function(results, status) {
                if (status === 'OK') {
                    const location = results[0].geometry.location;

                    const marker = new google.maps.Marker({
                        map: map,
                        position: location,
                        title: property.address,
                        icon: {
                            url: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png', // Default icon
                            scaledSize: new google.maps.Size(30, 30) // Default size
                        }
                    });

                    marker.addListener('click', function() {
                        document.getElementById("Search-textbox").value = property.address;

                        gradualPanTo(location);

                        map.setZoom(20);

                        searchAndScroll();

                        // Reset the previous enlarged marker if it exists
                        if (currentEnlargedMarker && currentEnlargedMarker !== marker) {
                            currentEnlargedMarker.setIcon({
                                url: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png', // Default icon
                                scaledSize: new google.maps.Size(30, 30) // Default size
                            });
                        }

                        // Enlarge the current marker
                        marker.setIcon({
                            url: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png', // Default icon
                            scaledSize: new google.maps.Size(50, 50) // Enlarged size
                        });

                        currentEnlargedMarker = marker; // Update the current enlarged marker
                    });
                } else {
                    console.error('Geocode failed for address: ' + address + ' due to ' + status);
                }
            });
        }

        function gradualPanTo(targetLocation) {
            const currentCenter = map.getCenter();
            const totalSteps = 100;
            const stepDelay = 10;

            let currentStep = 0;

            const interval = setInterval(function() {
                if (currentStep >= totalSteps) {
                    clearInterval(interval);
                } else {
                    const latDiff = (targetLocation.lat() - currentCenter.lat()) / totalSteps;
                    const lngDiff = (targetLocation.lng() - currentCenter.lng()) / totalSteps;

                    const newCenter = new google.maps.LatLng(
                        currentCenter.lat() + latDiff * currentStep,
                        currentCenter.lng() + lngDiff * currentStep
                    );

                    map.panTo(newCenter);
                    currentStep++;
                }
            }, stepDelay);
        }
    </script>


    <!-- Include Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA0YuRPIyHRBNiJq64scYjc40cWnZGEY6Q&callback=initMap&v=<?php echo time(); ?>" async defer></script>

</head>
<body>
    <div class="page">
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

        <div class="left-content">
            <section class="left-section">
                <div class="Saved_Properties_cards">
                    <ul class="card_list" style="list-style-type: none;">
                        <div class="search-container">
                            <input onkeydown="handleEnter(event)" id="Search-textbox" type="text" class="search-box" placeholder="Search...">
                        </div>   

                        <script>
                            function handleEnter(event) {
                                if (event.key === "Enter") {
                                    event.preventDefault();
                                    searchAndScroll();
                                }
                            }

                            // This function is called when the user types in the search box or presses enter
                            function searchAndScroll() {
                                const searchQuery = document.getElementById("Search-textbox").value.toLowerCase();
                                const propertyCards = document.querySelectorAll(".card");

                                let foundMatch = false;
                                propertyCards.forEach(card => {
                                    const cardText = card.textContent.toLowerCase(); // Get all text of the card
                                    if (cardText.includes(searchQuery)) {
                                        // Show the card if it matches the search
                                        card.style.display = "block";
                                        if (!foundMatch) {
                                            // Scroll to the first matching card
                                            card.scrollIntoView({behavior: "smooth", block: "center"});
                                            foundMatch = true;
                                        }
                                    } else {
                                        // Hide the card if it doesn't match
                                        card.style.display = "none";
                                    }
                                });
                            }

                            // Call the function when the user starts typing
                            document.getElementById("Search-textbox").addEventListener("input", searchAndScroll);
                        </script>

                        <?php
                        // Loop through the query results and generate property cards
                        while ($property = mysqli_fetch_assoc($result)) {
                            echo '<li>
                                <div class="card">
                                    <img src="' . ($property['Photos'] ? 'data:image/jpeg;base64,' . base64_encode($property['Photos']) : '../images/default_image.jpg') . '" alt="Picture of house at ' . htmlspecialchars($property["PropertyAddress"]) . '" style="width:100%">
                                    <div class="container">
                                        <ul>
                                            <h3>' . '$' . number_format($property["AskingPrice"]) . '</h3>
                                            <ul class="card-description">
                                                <li>' . $property["Bedrooms"] . ' Beds</li>
                                                <li>' . $property["Bathrooms"] . ' Baths</li>
                                                <li>' . $property["SquareFootage"] . ' Sq Ft</li>
                                            </ul>

                                            <!-- Displaying Property Address and Description in the same style -->
                                            <p><strong>Year Built:</strong> ' . $property["YearBuilt"] . '</p>
                                            <p><strong>Property Type:</strong> ' . ucfirst($property["PropertyType"]) . '</p>
                                            <p><strong>Property Address:</strong> ' . htmlspecialchars($property["PropertyAddress"]) . '</p>
                                            <p><strong>Description:</strong> ' . ($property["PropertyDescription"] ? $property["PropertyDescription"] : 'No description available.') . '</p>

                                            <!-- Displaying other fields -->
                                            <p><strong>Special Features:</strong> ' . ($property["SpecialFeatures"] ? $property["SpecialFeatures"] : 'No special features listed.') . '</p>
                                            <p><strong>Date Listed:</strong> ' . $property["DateListed"] . '</p>

                                            <form method="POST" action="">
                                                <input type="hidden" name="listingID" value="' . $property["ListingID"] . '">
                                                <button type="submit" name="save" class="save-btn">Save</button>
                                            </form>
                                        </ul>
                                    </div>
                                </div>
                            </li>';
                        }

                        // Free the result after all rows have been processed
                        mysqli_free_result($result);
                        mysqli_close($dbc);
                        ?>
                    </ul>
                </div>
            </section>
        </div>

        <div class="right-content">
            <section class="right-section">
                <div class="map-container" id="map" ></div>
            </section>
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
                    <li class="list-format"><a href="../savedprops/savedprops.html">Saved Properties</a></li>
                    <!--In actual implementation these will link to the specific socials pages e.g. x.com/EAC-->
                    <li class="list-format"><a href="https://x.com" target="_blank">X</a></li>
                    <li class="list-format"><a href="https://facebook.com" target="_blank">Facebook</a></li>
                    <li class="list-format"><a href="../faq/faqpage.html">FAQ</a></li>
                </ul>
            </div>
        </div>
</body>
</html>
