<!DOCTYPE html>
<html>
<head>
<title>Home</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.hero {
    height: 80vh;
    background: linear-gradient(#6c63ff,#4e4ac7);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}
</style>

</head>

<body>

<?php include "navbar.php"; ?>

<div class="hero text-center">
<h1>Hostel Management System</h1>
<p>Manage students, rooms, fees and attendance easily</p>
<a href="login.php" class="btn btn-light mt-3">Login</a>
</div>

<div class="container text-center mt-5">
<h2>Features</h2>

<div class="row mt-4">

<div class="col-md-4">
<div class="card p-3">Student Management</div>
</div>

<div class="col-md-4">
<div class="card p-3">Room Allocation</div>
</div>

<div class="col-md-4">
<div class="card p-3">Fees Tracking</div>
</div>

</div>

</div>

<?php include "footer.php"; ?>

</body>
</html>