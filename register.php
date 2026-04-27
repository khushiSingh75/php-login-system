<?php
include "db.php";
$db = new Database();
$conn = $db->getConnection();
if($_SERVER['REQUEST_METHOD']=="POST"){
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $password =$_POST['password'];

  if(empty($name) || empty($email) || empty($password)){
    echo "All fields are required";
    exit();
  }
  $check = $conn->prepare("select id from users where email = ?");
  $check->bind_param("s", $email);
  $check->execute();
  $result = $check->get_result();

  if($result->num_rows > 0){
    echo "Email already exists!";
    exit();
  }
  $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

  $stmt = $conn->prepare("insert into users (name,email,password) values(?,?,?)");
  $stmt->bind_param("sss", $name, $email, $hashedPassword);

  if($stmt->execute()){
    echo "Registered successfully";
  }else{
    echo "Error: ". $stmt->error;
  }
}
?>


<form method="POST">
  Name: <input type="text" name="name"><br><br>
  Email: <input type="email" name="email"><br><br>
  Password: <input type="password" name="password"><br><br>
  <button type="submit">Register</button>
</form>