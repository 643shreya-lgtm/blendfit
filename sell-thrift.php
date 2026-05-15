<?php
include 'db.php';

if(isset($_POST['submit'])){

    $name = $_POST['product_name'];
    $description = $_POST['description'];
    $condition = $_POST['condition'];
    $price = $_POST['price'];

    // IMAGE
    $imageName = $_FILES['image']['name'];
    $tempName = $_FILES['image']['tmp_name'];

    // SAVE IMAGE
    $folder = "uploads/" . $imageName;

    move_uploaded_file($tempName, $folder);

    // INSERT DATA
    $sql = "INSERT INTO thrift_products
    (product_name, product_description, product_condition, product_price, product_image)

    VALUES

    ('$name','$description','$condition','$price','$folder')";

    mysqli_query($conn, $sql);

    echo "<script>alert('Product Listed Successfully!')</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Sell Product</title>

<style>

body{
    body{
    font-family:Arial;

    background-image:url('assets/images/sell-bg.jpg');

    background-size:cover;

    background-position:center;

    background-repeat:no-repeat;

    min-height:100vh;
}
}

.container{
    width:500px;
    margin:50px auto;
    background:white;
    padding:30px;
}

input, textarea, select{
    width:100%;
    padding:12px;
    margin-bottom:20px;
}

button{
    width:100%;
    padding:15px;
    background:black;
    color:white;
    border:none;
}

</style>

</head>
<body>

<div class="container">

<h1>Sell Your Product</h1>

<form method="POST" enctype="multipart/form-data">

<input
type="text"
name="product_name"
placeholder="Product Name"
required
>

<textarea
name="description"
placeholder="Description"
></textarea>

<select name="condition">

<option>New</option>

<option>Like New</option>

<option>Good</option>

<option>Used</option>

</select>

 <input
type="text"
name="price"
placeholder="Enter Price"
required
>
>

<input
type="file"
name="image"
required
>

<button
type="submit"
name="submit"
>

List Product

</button>

</form>

</div>

</body>
</html>