<?php
include 'db.php';

$search="";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $slmt=$conn->prepare('SELECT * FROM students WHERE fullname LIKE ?');
    $searchTerm = "%".$search."%";
    $slmt->bind_param("s",$searchTerm);
    $slmt->execute();
    $result = $slmt->get_result();
}else{
    $result = $conn->query('SELECT * FROM students');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
</head>
<body>
<h2>Registered Students</h2>
<form method="GET">
    Search Name:
    <input type="text" name="search">
    <button type="submit">Search</button>
</form>
<br>
<table border='1'>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Course</th>
        <th>Year Level</th>
        <th>Actions</th>
    </tr>
<?php while($row=$result->fetch_assoc()){
    ?>
    <tr>
        <td><?php echo $row['id'];?></td>
        <td><?php echo $row['fullname'];?></td>
        <td><?php echo $row['course'];?></td>
        <td><?php echo $row['year_level'];?></td>
        <td><a href="edit.php?id=<?php echo $row['id'];?>">Edit</a></td>
        <td><a href="delete.php?id=<?php echo $row['id'];?>" onclick="return confirm('Are you sure?')">Delete</a></td>
    </tr>
    <?php } ?>
</table>
<br>
<a href="index.php">Add New Student</a>
</body>
</html>
<?php
$conn->close();
?>
