<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>My Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">📝 My Blog</h2>

    <div class="text-end mb-3">
        <a href="create.php" class="btn btn-primary">➕ Create New Blog</a>
    </div>

    <?php
    $result = $conn->query("SELECT * FROM blogs ORDER BY id DESC");

    while ($row = $result->fetch_assoc()) {
    ?>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h4 class="card-title"><?php echo $row['title']; ?></h4>
                <p class="card-text"><?php echo $row['content']; ?></p>

                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
            </div>
        </div>
    <?php } ?>
</div>

</body>
</html>