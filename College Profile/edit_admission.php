
<?php

require_once __DIR__ . "/config/database.php";

// Get student ID from URL
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid admission ID.");
}

// Fetch existing student record
$stmt = $conn->prepare("SELECT * FROM admissions WHERE id = ?");
$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Admission record not found.");
}

$errors = [];

// Process updated form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["student_name"] ?? "");
    $roll = trim($_POST["roll_number"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $gender = trim($_POST["gender"] ?? "");

    // Validation
    if ($name === "") {
        $errors[] = "Student name is required.";
    }

    if ($roll === "") {
        $errors[] = "Roll number is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $errors[] = "Mobile number must contain 10 digits.";
    }

    if (!in_array($course, ["CSE", "ECE", "EE", "ME", "CE"], true)) {
        $errors[] = "Select a valid course.";
    }

    if (!in_array($gender, ["male", "female", "other"], true)) {
        $errors[] = "Select a valid gender.";
    }

    if (empty($errors)) {

        $sql = "UPDATE admissions SET
                student_name = ?,
                roll_number = ?,
                email = ?,
                mobile = ?,
                course = ?,
                gender = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $name,
            $roll,
            $email,
            $mobile,
            $course,
            $gender,
            $id
        ]);

        header("Location: admin_admissions.php");
        exit;
    }

    // Preserve entered values if validation fails
    $student["student_name"] = $name;
    $student["roll_number"] = $roll;
    $student["email"] = $email;
    $student["mobile"] = $mobile;
    $student["course"] = $course;
    $student["gender"] = $gender;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Admission - GCET Jammu</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo-container">
        <img src="images/GCET logo.png" alt="GCET Logo"
             style="height: 48px; width: auto;">

        <div class="title-text">
            <h1>Govt. College of Engineering and Technology, Jammu</h1>
            <p>(Autonomous College)</p>
        </div>
    </div>
</header>

<main class="main-content">

    <div class="card-panel">

        <h2 style="color: var(--primary-red); text-align: center;">
            Edit Student Admission
        </h2>

        <?php foreach ($errors as $error): ?>
            <p style="color: red;">
                <?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?>
            </p>
        <?php endforeach; ?>

        <form method="POST">

            <div class="form-group">
                <label>Student Name</label>
                <input type="text" name="student_name"
                       value="<?php echo htmlspecialchars($student["student_name"], ENT_QUOTES, "UTF-8"); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Roll Number</label>
                <input type="text" name="roll_number"
                       value="<?php echo htmlspecialchars($student["roll_number"], ENT_QUOTES, "UTF-8"); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       value="<?php echo htmlspecialchars($student["email"], ENT_QUOTES, "UTF-8"); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Mobile</label>
                <input type="text" name="mobile"
                       value="<?php echo htmlspecialchars($student["mobile"], ENT_QUOTES, "UTF-8"); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Course</label>
                <select name="course" required>
                    <?php
                    $courses = [
                        "CSE" => "B.Tech - Computer Science & Engineering",
                        "ECE" => "B.Tech - Electronics & Communication",
                        "EE" => "B.Tech - Electrical Engineering",
                        "ME" => "B.Tech - Mechanical Engineering",
                        "CE" => "B.Tech - Civil Engineering"
                    ];

                    foreach ($courses as $value => $label):
                    ?>
                        <option value="<?php echo $value; ?>"
                            <?php echo ($student["course"] === $value) ? "selected" : ""; ?>>
                            <?php echo htmlspecialchars($label, ENT_QUOTES, "UTF-8"); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Gender</label>

                <select name="gender" required>
                    <option value="male"
                        <?php echo ($student["gender"] === "male") ? "selected" : ""; ?>>
                        Male
                    </option>

                    <option value="female"
                        <?php echo ($student["gender"] === "female") ? "selected" : ""; ?>>
                        Female
                    </option>

                    <option value="other"
                        <?php echo ($student["gender"] === "other") ? "selected" : ""; ?>>
                        Other
                    </option>
                </select>
            </div>

            <div class="btn-row">
                <button type="submit" class="btn-btn">
                    Update Record
                </button>

                <a href="admin_admissions.php">Cancel</a>
            </div>

        </form>

    </div>

</main>

<footer>
    <p>&copy; 2026 GCET Jammu. All Rights Reserved.</p>
</footer>

</body>
</html>
