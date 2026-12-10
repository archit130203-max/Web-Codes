
<?php

require_once __DIR__ . "/config/database.php";

// Fetch all admission records
try {

    $sql = "SELECT * FROM admissions ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $admissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Unable to fetch admission records.");

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Admission Records | GCET Jammu</title>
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
            Admin - Student Admission Records
        </h2>

        <p>Total Admissions: <?php echo count($admissions); ?></p>

        <div style="overflow-x: auto;">

            <table border="1" cellpadding="10"
                   cellspacing="0" width="100%">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Roll Number</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Course</th>
                        <th>Gender</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($admissions) > 0): ?>

                        <?php foreach ($admissions as $row): ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars((string)$row["id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["student_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["roll_number"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["email"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["mobile"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["course"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["gender"]); ?>
                                </td>

                                <td>
                                    <a href="edit_admission.php?id=<?php echo (int)$row["id"]; ?>">
                                        Edit
                                    </a>

                                    |

                                    <form action="delete_admission.php" method="POST"
      onsubmit="return confirm('Are you sure you want to delete this admission record?');"
      style="display: inline;">

    <input type="hidden" name="id"
           value="<?php echo (int)$row["id"]; ?>">

    <button type="submit">Delete</button>

</form>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" style="text-align: center;">
                                No admission records found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <br>

        <a href="admission.php">Back to Admission Form</a>

    </div>

</main>

<footer>
    <p>&copy; 2026 GCET Jammu. All Rights Reserved.</p>
</footer>

</body>
</html>
