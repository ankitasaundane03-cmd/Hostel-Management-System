<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "db.php";
$title="Dashboard";
include "layout.php";

// DATA

// Students & Rooms
$s = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM students"));
$r = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM rooms"));

// Fees
$fees = mysqli_query($conn,"SELECT status, COUNT(*) as total FROM fees GROUP BY status");
$paid = 0; $pending = 0;

while($row = mysqli_fetch_assoc($fees)){
    if($row['status']=="Paid") $paid = $row['total'];
    if($row['status']=="Pending") $pending = $row['total'];
}

// Attendance
$att = mysqli_query($conn,"SELECT status, COUNT(*) as total FROM attendance GROUP BY status");
$present = 0; $absent = 0;

while($row = mysqli_fetch_assoc($att)){
    if($row['status']=="Present") $present = $row['total'];
    if($row['status']=="Absent") $absent = $row['total'];
}

// Rooms
$occupied = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(DISTINCT room_id) as total FROM students"));
$available = $r['total'] - $occupied['total'];
?>

<h2>Dashboard</h2>

<!-- CARDS -->
<div class="row g-4 mt-2">

<div class="col-md-3">
<div class="card-box text-center">
<h6>Total Students</h6>
<h2><?php echo $s['total']; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card-box text-center">
<h6>Total Rooms</h6>
<h2><?php echo $r['total']; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card-box text-center">
<h6>Available Rooms</h6>
<h2><?php echo $available; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card-box text-center">
<h6>Pending Fees</h6>
<h2><?php echo $pending; ?></h2>
</div>
</div>

</div>

<!-- CHARTS -->
<div class="row mt-4 g-4">

<!-- FEES -->
<div class="col-md-4">
<div class="card-box">
<h6 class="text-center">Fees</h6>
<canvas id="feeChart"></canvas>
</div>
</div>

<!-- ATTENDANCE -->
<div class="col-md-4">
<div class="card-box">
<h6 class="text-center">Attendance</h6>
<canvas id="attChart"></canvas>
</div>
</div>

<!-- ROOMS -->
<div class="col-md-4">
<div class="card-box">
<h6 class="text-center">Rooms</h6>
<canvas id="roomChart"></canvas>
</div>
</div>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// FEES
new Chart(document.getElementById("feeChart"), {
    type: 'pie',
    data: {
        labels: ['Paid', 'Pending'],
        datasets: [{
            data: [<?php echo $paid; ?>, <?php echo $pending; ?>],
            backgroundColor: ['#4CAF50', '#FF5252']
        }]
    }
});

// ATTENDANCE
new Chart(document.getElementById("attChart"), {
    type: 'doughnut',
    data: {
        labels: ['Present', 'Absent'],
        datasets: [{
            data: [<?php echo $present; ?>, <?php echo $absent; ?>],
            backgroundColor: ['#2196F3', '#FFC107']
        }]
    }
});

// ROOMS
new Chart(document.getElementById("roomChart"), {
    type: 'bar',
    data: {
        labels: ['Occupied', 'Available'],
        datasets: [{
            data: [<?php echo $occupied['total']; ?>, <?php echo $available; ?>],
            backgroundColor: ['#6c63ff', '#00c9a7']
        }]
    }
});
</script>

<?php include "footer.php"; ?>