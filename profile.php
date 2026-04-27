<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    echo "unauthorized";
    exit();
}

$db = new Database();
$conn = $db->getConnection();

$id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $name = trim($_POST['name']);
    $password = $_POST['password'];

    if(empty($name)){
        echo "Name cannot be empty";
        exit();
    }

    if(!empty($password)){
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET name=?, password=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $hashedPassword, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=? WHERE id=?");
        $stmt->bind_param("si", $name, $id);
    }

    if($stmt->execute()){
        $_SESSION['user_name'] = $name;
        echo "success";
    } else {
        echo "Error updating profile";
    }
    exit();
}
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>

<h2>My Profile</h2>

<p id="result"></p>

<form id="profileForm">

    Name: 
    <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>">
    <br><br>

    Email (readonly): 
    <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
    <br><br>

    New Password (optional): 
    <input type="password" name="password" placeholder="Leave blank to keep old password">
    <br><br>

    <button type="submit" id="updateBtn">Update Profile</button>
</form>

<br>

<a href="dashboard.php">Back to Dashboard</a><br>
<a href="logout.php">Logout</a>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

  $('#profileForm').submit(function(e){
    e.preventDefault();

    $("#updateBtn").prop("disabled", true).text("Updating...");
    $("#result").html("");

    $.ajax({
      url: "profile.php",
      type: "POST",
      data: $(this).serialize(),

      success: function(response){
        console.log("RESPONSE:", response);

        if(response.trim() === "success"){
          $("#result").css("color", "green")
                      .html("Profile updated successfully!");

          $('input[name="password"]').val('');

        } else if(response.trim() === "unauthorized"){
          window.location.href = "login_form.php";
        } else {
          $("#result").css("color", "red").html(response);
        }

        $("#updateBtn").prop("disabled", false).text("Update Profile");
      },

      error: function(){
        $("#result").css("color", "red").html("Something went wrong!");

        $("#updateBtn").prop("disabled", false).text("Update Profile");
      }
    });

  });

});
</script>

</body>
</html>