<?php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['UserID']) || $_SESSION['Admin'] != 1) {
    header("Location: ../signin/signin.php"); // Redirect to sign-in page if not logged in or not an admin
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
require_once('../SQL/sql_conn.php');

// Deleting a property
if (isset($_GET['delete'])) {
    $listingID = $_GET['delete'];
    $query = "DELETE FROM housesforsale WHERE ListingID = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, 'i', $listingID);
    if (mysqli_stmt_execute($stmt)) {
        echo "<p style='color: green; text-align: center;'>Property deleted successfully!</p>";
    } else {
        echo "<p style='color: red; text-align: center;'>Error deleting property: " . mysqli_error($dbc) . "</p>";
    }
    mysqli_stmt_close($stmt);
}

// Deleting an agent
if (isset($_GET['delete_agent'])) {
    $id = $_GET['delete_agent'];
    $query = "DELETE FROM agents WHERE id = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    if (mysqli_stmt_execute($stmt)) {
        echo "<p style='color: green; text-align: center;'>Agent deleted successfully!</p>";
    } else {
        echo "<p style='color: red; text-align: center;'>Error deleting agent: " . mysqli_error($dbc) . "</p>";
    }
    mysqli_stmt_close($stmt);
}

// Adding an agent
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_agent'])) {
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
        // Ensure file upload is successful and the file is not empty
        $photo = file_get_contents($_FILES['photo']['tmp_name']);
    } else {
        echo "<p style='color: red; text-align: center;'>Error: Photo file not uploaded.</p>";
        $photo = null;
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
}

// Search functionality
$searchQuery = "";
if (isset($_POST['search'])) {
    $searchTerm = htmlspecialchars(trim($_POST['searchTerm']));
    if ($searchTerm) {
        $searchQuery = "WHERE PropertyAddress LIKE ? OR PropertyType LIKE ? OR AskingPrice LIKE ?";
    }
}

// Fetch properties
$query = "SELECT * FROM housesforsale $searchQuery ORDER BY DateListed DESC";
$stmt = mysqli_prepare($dbc, $query);

if ($searchQuery) {
    $searchTerm = "%" . $searchTerm . "%";
    mysqli_stmt_bind_param($stmt, 'sss', $searchTerm, $searchTerm, $searchTerm);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Fetch agents
$agentQuery = "SELECT * FROM agents ORDER BY name";
$agentResult = mysqli_query($dbc, $agentQuery);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Properties</title>
    <link rel="icon" type="image/x-icon" href="../images/ECH.png">
    <link rel="stylesheet" href="../css/availableproperties.css">
    <link rel="stylesheet" href="../css/template.css">
    <script src="../js/php_navigator.js" defer></script>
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
                <h1>Available Properties</h1>

                <!-- Search Form -->
                <form method="POST" enctype="multipart/form-data">

                    <label for="searchTerm">Search Properties</label>
                    <input type="text" id="searchTerm" name="searchTerm" placeholder="Search by address, type, or price" value="<?php echo $searchTerm ?? ''; ?>">
                    <button type="submit" name="search">Search</button>
                </form>

                <!-- Properties Table -->
                <table>
                    <tr>
                        <th>Property Address</th>
                        <th>Price</th>
                        <th>Type</th>
                        <th>Bedrooms</th>
                        <th>Bathrooms</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['PropertyAddress']) . "</td>";
                        echo "<td>" . '$' . htmlspecialchars($row['AskingPrice']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['PropertyType']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Bedrooms']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Bathrooms']) . "</td>";
                        echo "<td><a href='?delete=" . $row['ListingID'] . "' onclick='return confirm(\"Are you sure you want to delete this property?\")'>Delete</a></td>";
                        echo "</tr>";
                    }
                    ?>
                </table>

                <!-- Manage Agents Section -->
                <div class="manage-agents">
                    <h1>Manage Agents</h1>
                    <h3>Add New Agent</h3>
                    <form method="POST" enctype="multipart/form-data">
                        <label for="name">Name:</label>
                        <input class="agent-label" type="text" id="name" name="name" required ><br><br>

                        <label for="title">Title:</label>
                        <input class="agent-label" type="text" id="title" name="title" required><br><br>

                        <label for="license_number">License #:</label>
                        <input class="agent-label" type="text" id="license_number" name="license_number" required><br><br>

                        <label for="town">Town:</label>
                        <input class="agent-label" type="text" id="town" name="town" required><br><br>

                        <label for="about_me">About Me:</label>
                        <textarea class="agent-label" id="about_me" name="about_me" required></textarea><br><br>

                        <label for="photo">Agent Photo:</label>
                        <input class="agent-label" type="file" id="photo" name="photo" accept="image/*" required><br><br>

                        <button type="submit" name="add_agent">Add Agent</button>
                    </form>

                    <h3>Current Agents</h3>
                    <table>
                        <tr>
                            <th>Name</th>
                            <th>Title</th>
                            <th>License #</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        while ($agent = mysqli_fetch_assoc($agentResult)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($agent['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($agent['title']) . "</td>";
                            echo "<td>" . htmlspecialchars($agent['license_number']) . "</td>";
                            echo "<td><a href='?delete_agent=" . $agent['id'] . "' onclick='return confirm(\"Are you sure you want to delete this agent?\")'>Delete</a></td>";
                            echo "</tr>";
                        }
                        ?>
                    </table>
                </div>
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

<?php
mysqli_stmt_close($stmt);
mysqli_close($dbc);
?>
