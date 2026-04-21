<!DOCTYPE html>
<html>
<head>
    <title>Contact Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center mb-4">📇 Contact Manager</h2>

    <!-- Search + Add -->
    <div class="d-flex justify-content-between mb-3">
        <form class="d-flex" method="GET" action="controllers/ContactController.php">
            <input type="hidden" name="action" value="search">
            <input class="form-control me-2" type="text" name="keyword" placeholder="Search by name">
            <button class="btn btn-outline-primary">Search</button>
        </form>

        <a href="__DIR__ . /../controllers/ContactController.php?action=add" class="btn btn-success">
            ➕ Add Contact
        </a>
    </div>

    <!-- Table -->
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td>
                            <a href="__DIR__ . /../controllers/ContactController.php?action=edit&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="__DIR__ . /../controllers/ContactController.php?action=delete&id=<?php echo $row['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this contact?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>