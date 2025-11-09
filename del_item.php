<?php
include('config.php');

if(isset($_GET['token'])){
    $id = intval($_GET['token']);

    $sql = "DELETE FROM pageone WHERE pds_id=$id";
    if($conn->query($sql)){
        header("Location: Assignment_01.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>
