function logout() {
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
            displayUsername();
            window.location.href = "../home/home.html";
        }
    };

    // Send the request to the PHP script
    xhr.send(data);
}