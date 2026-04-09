<?php
include "db.php";

if (isset($_POST['id']) && isset($_POST['name'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $Email=$_POST['Email'];
    $Course=$_POST['Course'];

    $sql = "UPDATE students SET name='$name',Email= '$Email',
                                Course='$Course'
                                                  WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
        alert('Updated successfully');
        window.location='view_student.php';
        </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

} else {
    echo "Form data not received";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Management System</title>
   <link rel="stylesheet" href="style.css">
</head>
</html>