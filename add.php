<?php
include 'db_connect.php'; // include database connection

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($name) || empty($email)) {
        $error = "Name and Email are required.";
    } else {
        // Insert customer
        $stmt = $conn->prepare("INSERT INTO customers (name, email, phone, address) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $address);

        if ($stmt->execute()) {
            // Redirect to index.php after successful insert
            header("Location: index.php");
            exit;
        } else {
            $error = "Error adding customer: " . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
</head>
<body>
    <h2>Add New Customer</h2>
    <a href="index.php">Back to List</a><br><br>

    <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Phone: <input type="text" name="phone"><br><br>
        Address: <input type="text" name="address"><br><br>
        <input type="submit" value="Add Customer">
    </form>
</body>
</html>

