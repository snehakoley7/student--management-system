<?php
session_start();
include "db.php";
$msg="";
if (isset($_POST['submit'])) {
   $id =$_POST['id'];
   $name=$_POST['name'];
   $Email=$_POST['Email'];
   $Course=$_POST['Course'];
  
   $sql= "INSERT  INTO students (id,name,Email,Course) VALUES ('$id','$name','$Email','$Course')";
   
   if(mysqli_query($conn,$sql)){

   $msg= "student added successfully!";
   }
   else{
    echo "Error: ". mysli_error($conn);
   }
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student </title>
    <style>
        body{
             font-family: arial;
             text-align: center;
        }
        input{
            padding: 8px;
            margin: 5px;
        }
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2> Add Student</h2>

    <form  method="post">
        ID : <input type="number" name="id">
        <br><br>
        Name: <input type="text" name="name">
        <br><br>
        Email: <input type="text" name="Email">
        <br><br>
        Course: <input type="text" name="Course">
        <br><br>
        <button type ="submit" name="submit" >Add</button>
    </from>
    <br><br>
<a href="view_student.php">View Students</a> |<br><br> 
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>