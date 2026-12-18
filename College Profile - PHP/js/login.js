
// Student Records
const students = [
    {
        roll: "22CSE101",
        password: "12345",
        name: "Archit Gupta",
        branch: "CSE",
        semester: "3rd"
    },
    {
        roll: "22CSE102",
        password: "23456",
        name: "Rahul Sharma",
        branch: "CSE",
        semester: "3rd"
    },
    {
        roll: "22CSE103",
        password: "34567",
        name: "Priya Gupta",
        branch: "CSE",
        semester: "3rd"
    }
];

// Login Button
document.getElementById("loginBtn").addEventListener("click", function() {

    const username = document.getElementById("roll").value.trim();
    const password = document.getElementById("pwd").value;

    const message = document.getElementById("loginMessage");

    // Check empty fields
    if (username === "" || password === "") {
        message.style.color = "red";
        message.textContent = "Please enter both fields.";
        return;
    }

    // Check student details
    const student = students.find(function(s) {
        return s.roll === username && s.password === password;
    });

    if (student) {

        // Save student details
        sessionStorage.setItem(
            "loggedInStudent",
            JSON.stringify(student)
        );

        // Open student portal
        window.location.href = "student-portal.html";

    } else {

        message.style.color = "red";
        message.textContent = "Invalid Roll Number or Password.";

    }

});
