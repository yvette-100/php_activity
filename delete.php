<?php
// delete.php

// Step 1: Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "customer_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 2: Check if ID is provided
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Step 3: Prepare DELETE statement
    $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
    $stmt->bind_param("i", $id);

    // Step 4: Execute and check
    if ($stmt->execute()) {
        // Redirect back to index.php after deletion
        header("Location: index.php");
        exit;
    } else {
        echo "Error deleting customer: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid customer ID.";
}

$conn->close();
?>
