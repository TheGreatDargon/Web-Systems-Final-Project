// Function to check if the user is logged in and display the username
function displayUsername() {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../signin/getuser.php", true); // PHP script to get the logged-in user's name
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            var username = xhr.responseText.trim(); // Get the username from the response
            console.log("Fetched Username: ", username); // Debugging line to check the response

            // If the username is not empty, display it next to the "Log Out" button
            if (username) {
                document.getElementById("user-name").textContent = username;
                document.getElementById("sign-in-btn").style.display = "none"; // Hide Sign In button
                document.getElementById("log-out-btn").style.display = "inline-block"; // Show Log Out button
            } else {
                // If no username is returned, hide the Log Out button or show Sign In option
                document.getElementById("user-name").textContent = ""; // Clear the username span
                document.getElementById("sign-in-btn").style.display = "inline-block"; // Show Sign In button
                document.getElementById("log-out-btn").style.display = "none"; // Hide Log Out button
            }
        } else if (xhr.readyState == 4) {
            console.error("Failed to fetch user data. Status: " + xhr.status); // Error handling
        }
    };
    xhr.send();
}

// Wait for the document to be fully loaded before running the displayUsername function
window.onload = displayUsername;