<!DOCTYPE html>
<html>
<head>
    <title>Edit Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="mb-3">✏️ Edit Contact</h3>

        <form method="POST">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" value="<?php echo $data['name']; ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $data['email']; ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo $data['phone']; ?>" class="form-control">
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="__DIR__ . /../index.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>

</body>
</html>