<?php
include "server1.php"; 
$id = $_GET['id'];
$query = "DELETE FROM products WHERE id = '$id'"; 
if(mysqli_query($db, $query)) {
    header("location:products.php");
    exit();
} else {
    echo "Error deleting record";
}
?>