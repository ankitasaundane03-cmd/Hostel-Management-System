<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $title; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>
body {
    font-family:'Poppins', sans-serif;
    background:#f5f7fb;
}

/* NAVBAR */
.navbar {
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* SIDEBAR (LIGHT NOW) */
.sidebar {
    width:230px;
    height:100vh;
    position:fixed;
    top:60px;
    background:white;
    border-right:1px solid #eee;
    padding:20px;
}

.sidebar a {
    display:block;
    color:#333;
    padding:10px;
    border-radius:8px;
    text-decoration:none;
    margin-bottom:5px;
}

.sidebar a:hover {
    background:#f0f4ff;
    color:#6c63ff;
}

/* ACTIVE LOOK */
.sidebar a.active {
    background:#6c63ff;
    color:white;
}

/* CONTENT */
.content {
    margin-left:250px;
    margin-top:80px;
    padding:20px;
}

/* CARD */
.card-box {
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

/* FOOTER */
.footer {
    background:#111;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:30px;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar fixed-top">
    
<div class="container-fluid px-4">
<h5><?php echo $title; ?></h5>
<div>👤 <?php echo $_SESSION['user']; ?></div>
</div>
</nav>

<!-- SIDEBAR -->
<div class="sidebar">

<?php if($_SESSION['role']=='admin'){ ?>
<a href="dashboard.php">Dashboard</a>
<a href="add_student.php">Add Student</a>
<a href="view_students.php">View Students</a>
<a href="add_room.php">Add Room</a>
<a href="view_rooms.php">View Rooms</a>
<a href="add_fees.php">Add Fees</a>
<a href="view_fees.php">View Fees</a>
<a href="mark_attendance.php">Mark Attendance</a>
<a href="view_complaints.php">Complaints</a>
<a href="view_feedback.php">Feedback</a>
<?php } ?>

<?php if($_SESSION['role']=='student'){ ?>
<a href="student_dashboard.php">Dashboard</a>
<a href="view_attendance.php">My Attendance</a>
<a href="view_fees.php">My Fees</a>
<a href="add_complaint.php">Complaint</a>
<a href="add_feedback.php">Feedback</a>
<?php } ?>

<a href="logout.php">Logout</a>

</div>

<!-- CONTENT -->
<div class="content">