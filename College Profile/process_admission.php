
<?php

require_once __DIR__ . "/config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admission.php");
    exit;
}

// Receive form data
$name = trim($_POST["fullname"] ?? "");
$roll = trim($_POST["roll_number"] ?? "");
$dob = trim($_POST["dob"] ?? "");
$email = trim($_POST["email"] ?? "");
$course = trim($_POST["course"] ?? "");
$mobile = trim($_POST["mobile"] ?? "");
$address = trim($_POST["address"] ?? "");
$gender = trim($_POST["gender"] ?? "");

$errors = [];

// Server-side validation
if ($name === "") {
    $errors[] = "Full name is required.";
}

if ($roll === "") {
    $errors[] = "Roll number is required.";
}

if ($dob === "") {
    $errors[] = "Date of birth is required.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if (!preg_match("/^[0-9]{10}$/", $mobile)) {
    $errors[] = "Mobile number must contain exactly 10 digits.";
}

if ($address === "") {
    $errors[] = "Address is required.";
}

$allowedCourses = ["CSE", "ECE", "EE", "ME", "CE"];

if (!in_array($course, $allowedCourses, true)) {
    $errors[] = "Please select a valid course.";
}

$allowedGenders = ["male", "female", "other"];

if (!in_array($gender, $allowedGenders, true)) {
    $errors[] = "Please select a valid gender.";
}

// Display errors
if (!empty($errors)) {
    echo "<h2>Admission Form Errors</h2>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "</p>";
    }

    echo '<a href="admission.php">Go Back</a>';
    exit;
}

// Save valid data using a prepared statement
try {

    $sql = "INSERT INTO admissions
            (student_name, roll_number, email, mobile, course, gender)
            VALUES
            (:name, :roll, :email, :mobile, :course, :gender)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":name" => $name,
        ":roll" => $roll,
        ":email" => $email,
        ":mobile" => $mobile,
        ":course" => $course,
        ":gender" => $gender
    ]);

    echo "<h2>Admission Submitted Successfully!</h2>";

    echo "<h3>Student Details</h3>";
    echo "<p>Name: " . htmlspecialchars($name, ENT_QUOTES, "UTF-8") . "</p>";
    echo "<p>Roll Number: " . htmlspecialchars($roll, ENT_QUOTES, "UTF-8") . "</p>";
    echo "<p>Email: " . htmlspecialchars($email, ENT_QUOTES, "UTF-8") . "</p>";
    echo "<p>Mobile: " . htmlspecialchars($mobile, ENT_QUOTES, "UTF-8") . "</p>";
    echo "<p>Course: " . htmlspecialchars($course, ENT_QUOTES, "UTF-8") . "</p>";
    echo "<p>Gender: " . htmlspecialchars($gender, ENT_QUOTES, "UTF-8") . "</p>";

    echo '<a href="admission.php">Back to Admission Form</a>';

} catch (PDOException $e) {

    echo "<h2>Unable to submit admission form.</h2>";
    echo "<p>Please try again later.</p>";

}

?>
