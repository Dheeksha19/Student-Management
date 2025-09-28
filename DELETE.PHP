<?php

$conn = new mysqli("localhost", "root", "dheeksha19", "project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$sql = "DELETE FROM students2 WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: VIEW.php");
    exit();
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>