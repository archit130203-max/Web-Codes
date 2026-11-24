
// Get student details from sessionStorage
const studentData = sessionStorage.getItem("loggedInStudent");

// Check whether student is logged in
if (studentData === null) {

    window.location.href = "login.html";

} else {

    // Convert JSON data into JavaScript object
    const student = JSON.parse(studentData);

    // Display student information
    document.getElementById("studentName").textContent = student.name;

    document.getElementById("studentRoll").textContent =
        "Roll No. " + student.roll;

    document.getElementById("welcomeMessage").textContent =
        "Welcome, " + student.name + "!";

    document.getElementById("displayRoll").textContent = student.roll;
    document.getElementById("displayBranch").textContent = student.branch;
    document.getElementById("displaySemester").textContent = student.semester;

    document.getElementById("displayName").textContent = student.name;
    document.getElementById("displayRoll2").textContent = student.roll;
    document.getElementById("displayBranch2").textContent = student.branch;
    document.getElementById("displaySemester2").textContent = student.semester;

}

// Logout function
function logoutStudent() {

    const confirmLogout = confirm("Are you sure you want to logout?");

    if (confirmLogout) {

        sessionStorage.removeItem("loggedInStudent");

        window.location.href = "login.html";

    }
}

// Logout button click
document.getElementById("logoutButton").addEventListener("click", logoutStudent);

document.getElementById("logoutBtn").addEventListener("click", function(event) {

    event.preventDefault();

    logoutStudent();

});
