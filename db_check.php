<?php
$conn = new mysqli("localhost", "root", "", "smartschool");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SELECT * FROM profil LIMIT 5");
if ($result) {
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
