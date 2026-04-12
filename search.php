<?php
include "db.php";

if(isset($_POST['submit']))
    {
        $search=$_POST['search'];
        $sql="SELECT * FROM students WHERE name LIKE '%$search%'";
    }
    else{
        $sql="SELECT * FROM students";
    }
    $result= mysqli_query($conn, $sql);
    ?>
    <table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['Email']; ?></td>
    <td><?php echo $row['Course']; ?></td>
</tr>
<?php } ?>
</table>
