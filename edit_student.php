<?php
include "db.php";

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $result = mysqli_query($conn, "SELECT * FROM students WHERE id='$id'");
    $row = mysqli_fetch_assoc($result);
} else {
    echo "No ID received";
    exit();
}
?>

<!DOCTYPE html>
<html>
  <head>
     <link rel="stylesheet" href="style.css">
  </head>
<body>

<h2>Edit Student</h2>

<form method="post" action="update_student.php">

    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    Name:
    <input type="text" name="name" value="<?php echo $row['name']; ?>">

    <br><br>

    Email:
    <input type="text" name="Email" value="<?php echo $row['Email']; ?>">

     <br><br>

    Course:
    <input type="text" name="Course" value="<?php echo $row['Course']; ?>">

       <br><br>


    <button type="submit" name="update">Update</button>

</form>

</body>
</html>