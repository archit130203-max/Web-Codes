// Get Theme Button
const themeButton = document.getElementById("themeBtn");

// Check Saved Theme
const savedTheme = localStorage.getItem("theme");

// Apply Saved Theme
if (savedTheme === "dark") {
    document.body.classList.add("dark-mode");
    themeButton.textContent = "Light Mode";
}

// Change Theme on Button Click
themeButton.addEventListener("click", function() {

    document.body.classList.toggle("dark-mode");

    if (document.body.classList.contains("dark-mode")) {

        localStorage.setItem("theme", "dark");
        themeButton.textContent = "Light Mode";

    } else {

        localStorage.setItem("theme", "light");
        themeButton.textContent = "Dark Mode";

    }

});