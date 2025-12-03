var facc = document.getElementsByClassName("question_first");
var acc = document.getElementsByClassName("question");
var lacc = document.getElementsByClassName("question_last");
var i;

// Function to toggle the panel, border-radius, and border
function togglePanelAndBorder(element, panel) {
  element.classList.toggle("active");

  // Check if the panel is open or closed
  if (panel.style.maxHeight) {
    // Panel is open, close it
    panel.style.maxHeight = null;

    // If it's the last question, set the border-radius to "0 0 5pt 5pt"
    if (element.classList.contains("question_last")) {
      element.style.borderRadius = "0 0 5pt 5pt"; // Apply border-radius when closed
    }

    // Remove the border when the panel is closed
    panel.style.border = "none"; // Remove border when the panel is closed
  } else {
    // Panel is closed, open it
    panel.style.maxHeight = panel.scrollHeight + "px";

    // If it's the last question, set the border-radius to "0"
    if (element.classList.contains("question_last")) {
      element.style.borderRadius = "0"; // Remove border-radius when opened
    }

    // Add a border when the panel is opened
    panel.style.border = "2px solid #000"; // Add border when the panel is open
  }
}

// Add event listeners to all question elements
for (i = 0; i < acc.length; i++) {
  acc[i].addEventListener("click", function() {
    var panel = this.nextElementSibling;
    togglePanelAndBorder(this, panel);
  });
}

for (i = 0; i < facc.length; i++) {
  facc[i].addEventListener("click", function() {
    var panel = this.nextElementSibling;
    togglePanelAndBorder(this, panel);
  });
}

for (i = 0; i < lacc.length; i++) {
  lacc[i].addEventListener("click", function() {
    var panel = this.nextElementSibling;
    togglePanelAndBorder(this, panel);
  });
}
