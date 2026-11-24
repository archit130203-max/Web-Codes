
// Select the admission form
const form = document.getElementById("admissionForm");

// When Submit button is clicked
form.addEventListener("submit", function(event) {

    event.preventDefault();

    // Get form values
    const name = document.getElementById("fullname").value.trim();
    const dob = document.getElementById("dob").value;
    const email = document.getElementById("email").value.trim();
    const course = document.getElementById("course").value;
    const mobile = document.getElementById("mobile").value.trim();
    const address = document.getElementById("address").value.trim();

    const gender = document.querySelector(
        'input[name="gender"]:checked'
    );

    const message = document.getElementById("formMessage");

    // Check empty fields
    if (name === "" || dob === "" || email === "" ||
        course === "" || mobile === "" || address === "" ||
        gender === null) {

        message.style.color = "red";
        message.textContent = "Please fill all the required fields.";
        return;
    }

    // Check email format
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        message.style.color = "red";
        message.textContent = "Please enter a valid email address.";
        return;
    }

    // Check mobile number
    const mobilePattern = /^[0-9]{10}$/;

    if (!mobilePattern.test(mobile)) {
        message.style.color = "red";
        message.textContent = "Mobile number must contain 10 digits.";
        return;
    }

    // Display success message
    message.style.color = "green";
    message.textContent = "Admission form submitted successfully!";

});

// Reset button
form.addEventListener("reset", function() {

    const message = document.getElementById("formMessage");

    message.textContent = "";

});
