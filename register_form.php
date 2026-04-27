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
  <title>Register</title>
</head>
<body>
  <h2>Register</h2>
  <form id="registerForm">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="email" name="email"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button type="submit">Register</button>
  </form>

  <p id="result" style="color:green;"></p>
  <!-- JQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script>
    $("#registerForm").submit(function(e){
      e.preventDefault();
      $.ajax({
        url: "register.php",
        type: "POST",
        data: $(this).serialize(),

        success: function(response){
          if(response.trim() == "success"){
            $("#result").css("color", "green");
            $("#result").html("Registered successfully!");

            $("#registerForm")[0].reset();
          }else{
            $("#result").css("color", "red");
            $("#result").html(response);
          }
        }
      })
    });
   </script>
</body>
</html>