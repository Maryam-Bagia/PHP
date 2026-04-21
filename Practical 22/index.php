<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>To-Do App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>📝 To-Do List</h2>

    <form action="add.php" method="POST">
        <input type="text" name="task" placeholder="Enter task..." required>
        <button type="submit">Add</button>
    </form>

    <ul>
        <?php
        $result = $conn->query("SELECT * FROM tasks");

        while ($row = $result->fetch_assoc()) {
            echo "<li>" . $row['task'] . 
                 " <a href='delete.php?id=" . $row['id'] . "'>❌</a></li>";
        }
        ?>
    </ul>
</div>

</body>
</html>