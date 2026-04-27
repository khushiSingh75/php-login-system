<?php
session_start();

// 🔒 Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($name); ?> 🎉</h2>

<p>You are successfully logged in.</p>

<hr>

<!-- 🔹 Navigation -->
<a href="profile.php">My Profile</a><br><br>
<a href="logout.php">Logout</a>

</body>
</html>