<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "college";
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM students";
$result = $conn->query($sql);
echo "<h2 align='center'>Student Records</h2>";

if ($result->num_rows > 0) {

    echo "<table border='1' align='center' cellpadding='10' cellspacing='0'>
            <tr style='background-color:#f2f2f2'>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Marks</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['course']}</td>
                <td>{$row['marks']}</td>
              </tr>";
    }

    echo "</table>";

} else {
    echo "<p align='center' style='color:red;'>No student records found.</p>";
}

$conn->close();
?>
