<?php
include "server1.php"; 
$id = $_GET['id'];
$qry1 = mysqli_query($db, "SELECT * FROM products WHERE id='$id'"); 
$data = mysqli_fetch_array($qry1);

if(isset($_POST['update'])) {
    $pname = $_POST['productname'];
    $scent = $_POST['scent'];
    $price = $_POST['price'];
    $sql = "UPDATE products SET productname='$pname', scent='$scent', price='$price' WHERE id='$id'";
    if(mysqli_query($db, $sql)) { header("location:products.php"); exit(); }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include('header.php'); ?>
    <div class="container" style="max-width: 500px;">
        <h3>Edit Product</h3>
        <form method="POST">
            <input type="text" name="productname" value="<?php echo $data['productname']; ?>" required>
            <input type="text" name="scent" value="<?php echo $data['scent']; ?>" required>
            <input type="text" name="price" value="<?php echo $data['price']; ?>" required>
            <br><br>
            <button type="submit" name="update" class="btn">Save Changes</button>
        </form>
    </div>
</body>
</html>