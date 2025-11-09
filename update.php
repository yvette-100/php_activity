<?php
// Include database connection
include 'db_connect.php';

$error = "";

// Get customer ID from URL
if (!isset($_GET['id'])) {
    die("Customer name not provided.");
}

$id = intval($_GET['id']);

// Fetch existing customer data
$stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Customer not found.");
}

$customer = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($name) || empty($email)) {
        $error = "Name and Email are required.";
    } else {
        $stmt = $conn->prepare("UPDATE customers SET name=?, email=?, phone=?, address=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $email, $phone, $address, $id);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Error updating customer: " . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
</head>
<body>
    <h2>Edit Customer</h2>
    <a href="index.php">Back to List</a>
    <br><br>

    <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        Name: <input type="text" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required><br><br>
        Email: <input type="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required><br><br>
        Phone: <input type="text" name="phone" value="<?php echo htmlspecialchars($customer['phone']); ?>"><br><br>
        Address: <input type="text" name="address" value="<?php echo htmlspecialchars($customer['address']); ?>"><br><br>
        <input type="submit" value="Update Customer">
    </form>
</body>
</html>
