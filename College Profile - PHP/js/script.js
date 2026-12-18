
// Display Current Date and Time

function showDateTime() {

    const today = new Date();

    document.getElementById("dateTime").textContent =
        today.toLocaleString();

}

// Call the function
showDateTime();

// Update date and time every second
setInterval(showDateTime, 1000);


// Show and Hide College Information

document.getElementById("infoBtn").addEventListener("click", function() {

    const info = document.getElementById("collegeInfo");

    const button = document.getElementById("infoBtn");

    if (info.style.display === "none") {

        info.style.display = "block";

        button.textContent = "Hide Information";

    } else {

        info.style.display = "none";

        button.textContent = "Show More Information";

    }

});
