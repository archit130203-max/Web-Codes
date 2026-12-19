
<?php
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name == "" || $email == "" || $phone == "" ||
        $subject == "" || $message == "") {

        die("Error: Please fill all fields.");

    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Invalid email address.");
    }

    if (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        die("Error: Enter a valid phone number (10-15 digits).");
    }

    $sql = "INSERT INTO contact_messages
            (name, email, phone, subject, message)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
        $email,
        $phone,
        htmlspecialchars($subject, ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
    ]);

    echo "Your message has been submitted successfully!";

} else {

    echo "Invalid request.";

}
?>
