
<?php

require_once __DIR__ . "/config/database.php";

// Accept only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

// Get student ID
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid admission ID.");
}

// Check whether record exists
$stmt = $conn->prepare("SELECT id FROM admissions WHERE id = ?");
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    die("Admission record not found.");
}

// Delete the record
$stmt = $conn->prepare("DELETE FROM admissions WHERE id = ?");
$stmt->execute([$id]);

// Return to admin page
header("Location: admin_admissions.php");
exit;

?>
