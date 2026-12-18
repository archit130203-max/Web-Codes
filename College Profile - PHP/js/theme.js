
document.addEventListener("DOMContentLoaded", function () {
    const themeButton = document.getElementById("themeBtn");

    // Restore the saved theme
    const savedTheme = localStorage.getItem("theme");

    if (savedTheme === "dark") {
        document.body.classList.add("dark-mode");
    } else {
        document.body.classList.remove("dark-mode");
    }

    // Update button text
    function updateButtonText() {
        if (themeButton) {
            themeButton.textContent =
                document.body.classList.contains("dark-mode")
                    ? "Light Mode"
                    : "Dark Mode";
        }
    }

    updateButtonText();

    // Change and save theme
    if (themeButton) {
        themeButton.addEventListener("click", function () {
            document.body.classList.toggle("dark-mode");

            localStorage.setItem(
                "theme",
                document.body.classList.contains("dark-mode")
                    ? "dark"
                    : "light"
            );

            updateButtonText();
        });
    }
});
