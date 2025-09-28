<?php
$conn=new mysqli("localhost","root","dheeksha19","project");

if ($conn->connect_error){
   die("Connection Failed: ".$conn->connect_errr);
}

$result = $conn->query("SELECT * FROM students2");
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>
<style>
   body{
      display:flex;
   justify-content:center;
   flex-direction:column;
   align-items:center;
   }
table{
   width:80%;
   margin:10px;
   border:1px solid black;
}
th{
   padding:20px;
   text-align:center;
   border:1px solid black;
}
tr{
   padding:20px;
   text-align:center;
   border:1px solid black;
   
}
table,tr{
   border-collapse:collapse;
}
#head1{
text-align:center;
font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
}
td{
   border:1px solid black;
      padding:20px;
}

</style>
<body>
   <h1 id="head1">STUDENT LIST</h1>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Marks</th>
<th>Standard</th>
<th>Action</th>
 </tr>

<?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['age'] ?></td>
            <td><?= $row['marks'] ?></td>
            <td><?= $row['std'] ?></td>
            <td>
                <a class="delete-btn" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <p style="text-align:center;"><a href="index.html">Add New Student</a></p>
</body>
</html>

