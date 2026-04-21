<?php
include 'config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])) {
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("UPDATE products SET name=?, quantity=?, price=? WHERE id=?");
    $stmt->bind_param("sidi", $name, $quantity, $price, $id);
    $stmt->execute();

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="mb-3">✏️ Edit Product</h3>

        <form method="post">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Quantity</label>
                <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Price</label>
                <input type="text" name="price" value="<?php echo $row['price']; ?>" class="form-control">
            </div>

            <button type="submit" name="update" class="btn btn-warning">Update</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>

</body>
</html>