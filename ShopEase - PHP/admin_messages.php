
<?php

require_once 'db_connect.php';

$sql = "SELECT * FROM contact_messages ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>ShopEase - Contact Messages</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Customer Contact Messages</h1>

<a href="index.html">Back to Home</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Subject</th>
        <th>Message</th>
    </tr>

    <?php foreach ($messages as $message) { ?>

    <tr>
        <td><?php echo $message['id']; ?></td>
        <td><?php echo htmlspecialchars($message['name']); ?></td>
        <td><?php echo htmlspecialchars($message['email']); ?></td>
        <td><?php echo htmlspecialchars($message['phone']); ?></td>
        <td><?php echo htmlspecialchars($message['subject']); ?></td>
        <td><?php echo htmlspecialchars($message['message']); ?></td>
    </tr>

    <?php } ?>

</table>

</body>
</html>
