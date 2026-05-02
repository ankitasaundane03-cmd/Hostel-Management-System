<?php
include "db.php";
session_start();

if(isset($_POST['login'])){

    $u = $_POST['username'];
    $p = $_POST['password'];

    $res = mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");

    if(mysqli_num_rows($res)>0){

        $row = mysqli_fetch_assoc($res);

        $_SESSION['user']=$u;
        $_SESSION['role']=$row['role'];

        if($row['role']=="admin"){
            header("Location: dashboard.php");
        } else {
            header("Location: student_dashboard.php");
        }
        exit();

    } else {
        $error="Invalid Login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
}

/* NAVBAR */
.navbar {
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
}

/* HERO BACKGROUND */
.login-section {
    height: 90vh;
    background:
    linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url('https://images.unsplash.com/photo-1505842465776-3bfd188eca5e');

    background-size: cover;
    background-position: center;

    display:flex;
    justify-content:center;
    align-items:center;
}

/* LOGIN CARD */
.login-box {
    width:350px;
    padding:30px;
    border-radius:15px;
    background: rgba(255,255,255,0.95);
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

input {
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
}

button {
    width:100%;
    padding:10px;
    border:none;
    border-radius:20px;
    background:#6c63ff;
    color:white;
    font-weight:bold;
}

.error {
    color:red;
    margin-bottom:10px;
    text-align:center;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
<div class="container">
<a class="navbar-brand fw-bold">🏠 Hostel ERP</a>

<div>
<a class="me-3 text-dark" href="home.php">Home</a>
<a class="me-3 text-dark" href="home.php#about">About</a>
<a class="me-3 text-dark" href="home.php#contact">Contact</a>
</div>
</div>
</nav>

<!-- LOGIN SECTION -->
<div class="login-section">

<div class="login-box">

<h4 class="text-center mb-3">Login</h4>

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

<form method="post">
<input name="username" placeholder="Username" required>
<input name="password" type="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

</div>

</div>

</body>
</html>