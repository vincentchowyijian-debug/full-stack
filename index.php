<?php
$conn = new mysqli("localhost", "root", "", "mywebsite");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT name FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Page</title>
</head>
<body>
    <h1>Welcome to My Page</h1>

    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<h2>My Name is " . htmlspecialchars($row['name']) . "</h2>";
        }
    } else {
        echo "<p>No user found.</p>";
    }

    $conn->close();
    ?>

    <p>This is my personal website.</p>
</body>
</html>