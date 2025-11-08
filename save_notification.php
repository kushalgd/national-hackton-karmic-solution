<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "can1"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (isset($_POST['message'])) {
    $msg = $conn->real_escape_string($_POST['message']);
    $sql = "INSERT INTO notifications (message) VALUES ('$msg')";
    if ($conn->query($sql) === TRUE) {
        echo "Notification saved";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "No message received";
}

$conn->close();
?>
