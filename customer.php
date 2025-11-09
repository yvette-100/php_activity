<!DOCTYPE html>
<html>
<head>
    <title>Customer Management</title>
</head>
<body>
    
    <h2>Customer List</h2>
    
    <br><br>

    <?php
    
    $servername = "localhost";
    $username = "root"; // change if different
    $password = "";     // change if different
    $dbname = "customer_db"; // replace with your actual database name

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $result = $conn->query("SELECT * FROM customers");
    ?>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
             <th>action</th>
            
        </tr>

        <?php
        
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['address']}</td>
                        <td>{$row['address']}</td>
                        <td>
                            <a href='edit.php?id={$row['id']}'>Edit</a> 
                            <a href='delete.php?id={$row['id']}'>Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No customers found.</td></tr>";
        }

       
        $conn->close();
        ?>
    </table>
</body>
</html>



