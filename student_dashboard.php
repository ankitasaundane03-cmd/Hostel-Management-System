<?php
session_start();

if(!isset($_SESSION['user']) || $_SESSION['role']!='student'){
    header("Location: login.php");
    exit();
}

$title="Student Dashboard";
include "layout.php";
?>

<h2>Student Dashboard</h2>

<div class="card-box">
<p>Welcome Student: <?php echo $_SESSION['user']; ?></p>
</div>

<?php include "footer.php"; ?>