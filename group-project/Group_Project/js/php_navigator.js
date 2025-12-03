function navigateToPage(buttonId, url) {
    const button = document.getElementById(buttonId);
    if (button) {
        button.addEventListener('click', () => {
            window.location.href = url;
        });
    } else {
        console.warn(`Button with ID "${buttonId}" not found.`);
    }
}

function setupNavigation() {
    // Define navigation mappings
    const navigationMap = {
        Buy_button: '../buypage/gridbuy.php', // Update with correct PHP file path
        Rent_button: '../rent/rent.php', // Update with correct PHP file path
        Sell_button: '../sellpage/sellpage.php', // Update with correct PHP file path
        Calculator_button: '../calculators/calculators.html',
        Saved_Properties_button: '../savedprops/savedprops.php', // Update with correct PHP file path
        Agents_button: '../agents/agentlist.php',
        Sign_In_button: '../signin/signin.php'
    };

    // Set up event listeners for all buttons
    for (const [buttonId, url] of Object.entries(navigationMap)) {
        navigateToPage(buttonId, url);
    }
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../signin/getuser.php", true); // PHP script to get the logged-in user's name
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            var username = xhr.responseText.trim(); // Get the username from the response
            console.log("Fetched Username: ", username); // Debugging line to check the response

            // If the username is not empty, display it next to the "Log Out" button
            if (username) {
                document.getElementById("user-name").textContent = username;
                document.getElementById("Sign_In_button").style.display = "none"; // Hide Sign In button
                document.getElementById("log-out-btn").style.display = "inline-block"; // Show Log Out button
            } else {
                // If no username is returned, hide the Log Out button or show Sign In option
                document.getElementById("user-name").textContent = ""; // Clear the username span
                document.getElementById("Sign_In_button").style.display = "inline-block"; // Show Sign In button
                document.getElementById("log-out-btn").style.display = "none"; // Hide Log Out button
            }
        } else if (xhr.readyState == 4) {
            console.error("Failed to fetch user data. Status: " + xhr.status); // Error handling
        }
    };
    xhr.send();
}
function phplogout() {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../signin/logout.php", true); // Specify the PHP script
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    // Data to send to the server (action = logout)
    var data = "action=logout";

    // Handle the response
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            // Process the response
            console.log(xhr.responseText);  // Display the response message

            // After successful logout, clear the contents of the span with the id "user-name"
            document.getElementById("user-name").textContent = "";  // Clear the span content

            // Re-run the displayUsername function to reflect the logged-out state
            setupNavigation();
            window.location.href = "../home/home.html";
        }
    };

    // Send the request to the PHP script
    xhr.send(data);
}

// Call setupNavigation on page load
window.onload = setupNavigation;