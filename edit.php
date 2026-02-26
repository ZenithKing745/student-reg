<html>
<head>
    <title>Edit Student</title> 
</head>
<body>

<h2>Edit Student Information</h2>
<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
    <input type="text" name="fullname" value="<?php echo $_GET['fullname']; ?>" required><br><br>
    <input type="text" name="course" value="<?php echo $_GET['course']; ?>" required><br><br>
    <input type="text" name="year_level" value="<?php echo $_GET['year_level']; ?>" required><br><br>
    <button type="submit">Update</button>
</form>  
<?php

?>
</body>
</html>