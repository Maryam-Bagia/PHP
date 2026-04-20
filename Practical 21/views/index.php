<!DOCTYPE html>
<html>
<head>
    <title>Contacts</title>
</head>
<body>

<h2>Contact Manager</h2>

<form method="GET" action="../controllers/ContactController.php">
    <input type="hidden" name="action" value="search">
    <input type="text" name="keyword" placeholder="Search name">
    <button>Search</button>
</form>

<a href="../controllers/ContactController.php?action=add">Add Contact</a>

<table border="1">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td>
        <a href="../controllers/ContactController.php?action=edit&id=<?php echo $row['id']; ?>">Edit</a>
        <a href="../controllers/ContactController.php?action=delete&id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>