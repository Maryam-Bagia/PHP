<?php include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM blogs WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3>Edit Blog</h3>

        <form method="POST">
            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" value="<?php echo $row['title']; ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Content</label>
                <textarea name="content" class="form-control"><?php echo $row['content']; ?></textarea>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>

</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $conn->query("UPDATE blogs SET title='$title', content='$content' WHERE id=$id");
    header("Location: index.php");
}
?>