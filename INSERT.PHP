<?php
$conn= new mysqli("localhost","root","dheeksha19","project");

if($conn->connect_error){
    die ("Connection Failed:".$conn->connect_error);
}

$name  = $_POST['name'] ?? '';
$age   = $_POST['age'] ?? 0;
$mark  = $_POST['mark'] ?? 0;
$grade = $_POST['grade'] ?? 0;

$sql = "INSERT INTO students2 (name, age, marks, std) 
        VALUES ('$name', '$age', '$mark', '$grade')";
if($conn->query($sql)===TRUE){
echo "STUDENT ADDED SUCCESSFULLY! <a href='VIEW.PHP'>View Students</a>";
}
else {
    echo "Error: . $conn->error";
}
$conn->close();
?>