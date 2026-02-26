<?php
include 'db.php';

$slmt = $conn->prepare('INSERT INTO students (fullname, course, year_level) VALUES (?, ?, ?)');
$slmt->bind_param("ssi",$fullname,$course,$year_level);

$fullname = $_POST['fullname'];
$course = $_POST['course'];
$year_level = $_POST['year_level'];

if($slmt->execute()){
    echo "Student Registered Successfully!<br>";
    echo "<a href='index.php'>Back</a>";
} else {
    echo "Error: " . $slmt->error;
}
$slmt->close();
$conn->close();
?>