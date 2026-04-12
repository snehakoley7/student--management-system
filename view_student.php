<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Management System</title>
   <link rel="stylesheet" href="style.css">
</head>
  <body>
  <form method="POST" action="search.php">
    <input type="text" name="search">
   <button type="submit" name ="submit">Search</button>
</form>
</body>
</html>
<?php
session_start();
include "db.php";

$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);
?>

<h2>All Students</h2>
<table border="1">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Action</th>
    </tr>
<?php
while ($row = mysqli_fetch_assoc($result)) {
    ?><tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['Email']; ?></td>
            <td><?php echo $row['Course']; ?></td>
            <td>
              <form method="post" >
                <input type="hidden" name="id" value="<?php echo $row['id']; ?> ">
                <button type="submit" name="delete">Delete</button>
              </form>
            <td>  <form method="post" action="edit_student.php" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?> ">
                <button type="submit" name="edit">Edit</button>
              </form>
            </td>
               
        </tr>
<?php }
?>

</table>

<a href="dashboard.php">Back to Dashboard</a>
<br><br>
<?php
if(isset($_POST['delete'])){
    $id= $_POST['id'];
 
 $sql="DELETE FROM students WHERE id='$id'";

 if(mysqli_query($conn,$sql))
    {
        echo "<script> 
        alter ('Deleted successfully');
        window.location='view_student.php';
        </script>";
        
        echo" deleted succusfully";
    }
    else{
         echo "Error: " . mysqli_error($conn);
    }
 }
 //ob_flush();
 ?>
