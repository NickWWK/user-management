<?php require_once('conn/conn.php') ; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href = "style.css"/>
    <title>User Management</title>
</head>
<body>
    <div class="app-container">
    <h2>User List</h2>
<a href="add.php">Add New User</a>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr>
<?php
$result = $conn->query("select * from users");
while($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>
              <a href='update.php?id={$row['id']}'>Edit</a> |
              <a href='delete.php?id={$row['id']}'>Delete</a>
            </td>
          </tr>";
}
?>
</table>
</div>
</body>
</html>