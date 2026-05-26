<?php require_once('conn/conn.php') ;

$id = $_GET['id'];
$result = $conn->query("select * from users where id=$id");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <link rel = "stylesheet" href = "style.css"/>

</head>
<body>
    <div class = "app-container">
    <h2>Edit User</h2>
   <form method="POST">
  Name: <input type="text" name="name" value="<?php echo $user['name']; ?>"><br>
  Email: <input type="text" name="email" value="<?php echo $user['email']; ?>"><br>
  <button type="submit">Update</button>
</form>

<?php
if($_POST){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $conn->query("update users set name='$name', email='$email' where id=$id");
    header("location: index.php");
}
?>
</div> 
</body>
</html>