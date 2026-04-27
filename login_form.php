<?php
session_start();

if(isset($_SESSION['user_id'])){
  header("Location: dashboard.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>
<body>
  <h2>Login</h2>
  <form id="loginForm">
    Email: <input type="email" name="email"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button type="submit" id="loginBtn">Login</button>
  </form>
  <p id="result" style="color:red;"></p>

<!-- JQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$('#loginForm').submit(function(e){
  e.preventDefault();
  $('#loginBtn').prop("disabled", true).text("Logging in...");
  $("#result").html("");
  $.ajax({
    url: "login.php",
    type: "POST",
    data: $(this).serialize(),

    success: function(response){
      console.log("RESPONSE:", response);// 🔥 DEBUG

      if(response.trim() === "success"){
        window.location.href = "dashboard.php";
      } else {
        $("#result").html(response);
        $("#loginBtn").prop("disabled", false).text("Login");
      }
    },

    error: function(){
        $("#result").html("Something went wrong!");

        // 🔁 Enable button again
        $("#loginBtn").prop("disabled", false).text("Login");
      }
  });
});
</script>
</body>
</html>