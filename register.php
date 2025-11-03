<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$fullName = $_POST['fullname'];
$username = $_POST['username'];
$department = $_POST['department'];
$password = $_POST['password'];

echo $fullName;
} else {
header('location: register.html');
}

$sql = "INSERT INTO employee (fullname, username, Department, password) VALUES ('$fullName', '$username', '$department', '$password')";

//checking the deatils
if ($conn->query($sql) === TRUE){
    echo "New record created successfully";
}else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
?>