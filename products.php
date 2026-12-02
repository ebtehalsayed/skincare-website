<?php include "server1.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Products | Glow & Care</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include('header.php'); ?>

    <div class="container">
        <h2>Product Management</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Scent</th>
                <th>Price</th>
                <th>Image</th>
                <th colspan="2">Actions</th>
            </tr>
            <?php
            $records = mysqli_query($db, "SELECT * FROM products"); 
            while($data = mysqli_fetch_array($records)) {
            ?>
            <tr>
                <td><?php echo $data['id']; ?></td>
                <td><?php echo $data['productname']; ?></td>
                <td><?php echo $data['scent']; ?></td>
                <td><?php echo $data['price']; ?> EGP</td>
                <td><img src="images/<?php echo $data['image']; ?>" class="product-img"></td>
                <td><a href="edit.php?id=<?php echo $data['id']; ?>" class="action-btn edit-btn">Edit</a></td>
                <td><a href="delete.php?id=<?php echo $data['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Delete this product?')">Delete</a></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>