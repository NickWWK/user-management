<?php require_once('conn/conn.php') ; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User</title>
    <link rel = "stylesheet" href = "style.css"/>

</head>
<body>
    <div class="app-container">
   <h2>Delete User</h2>
<?php
$id = $_GET['id'];
$conn->query("delete from users where id=$id");
header("location: index.php");
?>
</div>
</body>
</html>