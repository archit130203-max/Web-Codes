
const form = document.getElementById("admissionForm");

form.addEventListener("submit", function(event) {

    const name = document.getElementById("fullname").value.trim();
    const roll = document.getElementById("roll_number").value.trim();
    const dob = document.getElementById("dob").value;
    const email = document.getElementById("email").value.trim();
    const course = document.getElementById("course").value;
    const mobile = document.getElementById("mobile").value.trim();
    const address = document.getElementById("address").value.trim();

    const gender = document.querySelector(
        'input[name="gender"]:checked'
    );

    const message = document.getElementById("formMessage");

    // Check required fields
    if (
        name === "" || roll === "" || dob === "" ||
        email === "" || course === "" || mobile === "" ||
        address === "" || gender === null
    ) {
        event.preventDefault();
        message.style.color = "red";
        message.textContent = "Please fill all the required fields.";
        return;
    }

    // Validate email
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        event.preventDefault();
        message.style.color = "red";
        message.textContent = "Please enter a valid email address.";
        return;
    }

    // Validate mobile
    const mobilePattern = /^[0-9]{10}$/;

    if (!mobilePattern.test(mobile)) {
        event.preventDefault();
        message.style.color = "red";
        message.textContent = "Mobile number must contain 10 digits.";
        return;
    }

    // Valid form: allow submission to process_admission.php
});

form.addEventListener("reset", function() {
    document.getElementById("formMessage").textContent = "";
});
