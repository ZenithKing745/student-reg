<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Registration</title>
</head>
<body>

    <h2>Student Registration Form</h2>

<form action="save.php" method="POST">
    Full Name<br>
    <input type="text" id="fullname" name="fullname" required><br></br>
    
    Course<br>
    <input type="text" id="course" name="course" required><br></br>
    
    Year Level<br>
    <input type="text" id="year_level" name="year_level" required><br></br>

    <button type="submit">Register</button>
</form></br>
<a href="view.php">View Students</a>
</body>
</html>

