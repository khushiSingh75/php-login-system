<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include "db.php";

$db = new Database();
$conn = $db->getConnection();

if($_SERVER['REQUEST_METHOD']=="POST"){

  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  // 🔹 Validation
  if(empty($email) || empty($password)){
    echo "All fields are required!";
    exit();
  }

  // 🔹 Check user
  $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();

  $result = $stmt->get_result();

  if($result->num_rows === 1){
    $user = $result->fetch_assoc();

    if(password_verify($password, $user['password'])){
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['name'];

      echo "success"; // ✅ important
      exit();

    } else {
      echo "Invalid email or password";
      exit();
    }

  } else {
    echo "Invalid email or password";
    exit();
  }
}
?>