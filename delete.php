<?php
include 'db.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    $slmt = $conn->prepare('DELETE FROM students WHERE id = ?');
    $slmt->bind_param("i", $id);
    
    if($slmt->execute()){
        $slmt->close();
        $conn->close();
        header("Location: view.php");
        exit();
    } else {
        echo "Error deleting student: " . $slmt->error;
    }
} else {
    echo "Invalid request";
}

$conn->close();
?>
