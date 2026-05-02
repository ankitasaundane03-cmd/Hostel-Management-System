<!DOCTYPE html>
<html>
<head>
<title>Hostel ERP</title>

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
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* HERO */
.hero {
    height: 90vh;
    background:
    linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url('https://images.unsplash.com/photo-1505842465776-3bfd188eca5e');

    background-size: cover;
    background-position: center;

    display:flex;
    align-items:center;
    justify-content:center;

    color:white;
    text-align:center;
}

.hero h1 {
    font-size:50px;
    font-weight:bold;
}

/* SECTIONS */
.section {
    padding:70px 20px;
}

/* CARDS */
.card {
    border:none;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover {
    transform: translateY(-10px);
}

/* FOOTER */
.footer {
    background:#111;
    color:white;
    text-align:center;
    padding:20px;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
<div class="container">
<a class="navbar-brand fw-bold">🏠 Hostel ERP</a>

<div>
<a class="me-3 text-dark" href="#">Home</a>
<a class="me-3 text-dark" href="#about">About</a>
<a class="me-3 text-dark" href="#features">Features</a>
<a class="me-3 text-dark" href="#contact">Contact</a>
<a href="login.php" class="btn btn-primary">Login</a>
</div>
</div>
</nav>

<!-- HERO -->
<div class="hero">
<div>
<h1>Smart Hostel Management System</h1>
<p class="lead">Manage students, rooms, fees & attendance easily</p>
<a href="login.php" class="btn btn-light btn-lg mt-3">Get Started</a>
</div>
</div>

<!-- ABOUT -->
<div class="section text-center" id="about">
<h2>About Us</h2>
<p class="mt-3">Our system helps manage hostel operations efficiently with automation and ease.</p>
</div>

<!-- FEATURES -->
<div class="section bg-light text-center" id="features">
<div class="container">
<h2 class="mb-5">Features</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="card p-4">
<h5>Student Management</h5>
<p>Add and manage student records easily</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-4">
<h5>Room Allocation</h5>
<p>Efficiently manage room assignments</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-4">
<h5>Fee Tracking</h5>
<p>Track paid and pending fees</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-4">
<h5>Attendance</h5>
<p>Monitor student attendance daily</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-4">
<h5>Complaints</h5>
<p>Manage student complaints easily</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-4">
<h5>Feedback</h5>
<p>Collect feedback for improvements</p>
</div>
</div>

</div>
</div>
</div>

<!-- CONTACT -->
<div class="section text-center" id="contact">
<h2>Contact Us</h2>
<p class="mt-3">📧 hostel@gmail.com</p>
<p>📞 +91 9876543210</p>
</div>

<!-- FOOTER -->
<div class="footer">
© 2026 Hostel Management System
</div>

</body>
</html>