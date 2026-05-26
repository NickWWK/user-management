
<?php require_once('conn/conn.php') ; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel = "stylesheet" href = "style.css"/>

  <title>Add New User</title>
</head>
<body>
  <div class = "app-container">
  <h2>Add New User</h2>
<form method="POST">
  Name: <input type="text" name="name"><br>
  Email: <input type="text" name="email"><br>
  <button type="submit">Save</button>
</form>

<?php
if($_POST){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $conn->query("insert into users (name,email) values ('$name','$email')");
    header("location: index.php");
}
?>
</div>
</body>
</html>