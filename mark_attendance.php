<?php
session_start();
include "db.php";

$title = "Mark Attendance";
include "layout.php";

if(isset($_POST['submit'])){

    $student_id = $_POST['student_id'];
    $status = $_POST['status'];
    $date = date("Y-m-d");

    // prevent duplicate
    $check = mysqli_query($conn,"SELECT * FROM attendance 
    WHERE student_id='$student_id' AND date='$date'");

    if(mysqli_num_rows($check) > 0){
        echo "<div class='alert alert-warning'>Attendance already marked for today</div>";
    } else {
        mysqli_query($conn,"INSERT INTO attendance (student_id,status,date)
        VALUES ('$student_id','$status','$date')");

        echo "<div class='alert alert-success'>Attendance marked successfully</div>";
    }
}
?>

<h2 class="mb-4">Mark Attendance</h2>

<div class="card-box">

<form method="post">

<div class="row">

    <!-- STUDENT -->
    <div class="col-md-6 mb-3">
        <label>Select Student</label>
        <select name="student_id" class="form-control" required>
            <option value="">-- Select Student --</option>

            <?php
            $res = mysqli_query($conn,"SELECT * FROM students");
            while($row = mysqli_fetch_assoc($res)){
                echo "<option value='{$row['id']}'>{$row['name']}</option>";
            }
            ?>
        </select>
    </div>

    <!-- STATUS -->
    <div class="col-md-6 mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
            <option value="">-- Select Status --</option>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
        </select>
    </div>

</div>

<!-- INFO -->
<div class="alert alert-info">
<i class="bi bi-info-circle"></i> Attendance will be marked for today's date.
</div>

<!-- BUTTON -->
<button name="submit" class="btn btn-primary">
<i class="bi bi-check-circle"></i> Mark Attendance
</button>

</form>

</div>

<!-- TODAY RECORDS -->
<div class="card-box">

<h5>Today's Attendance Records</h5>

<table class="table">
<thead>
<tr>
<th>#</th>
<th>Student Name</th>
<th>Status</th>
<th>Date</th>
</tr>
</thead>

<tbody>

<?php
$today = date("Y-m-d");

$res = mysqli_query($conn,"
SELECT attendance.*, students.name 
FROM attendance 
JOIN students ON attendance.student_id = students.id
WHERE date='$today'
");

$i = 1;
if(mysqli_num_rows($res) > 0){
while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$i}</td>
<td>{$row['name']}</td>
<td>{$row['status']}</td>
<td>{$row['date']}</td>
</tr>";
$i++;
}
} else {
echo "<tr><td colspan='4' class='text-center'>No attendance marked today</td></tr>";
}
?>

</tbody>
</table>

</div>

<?php include "footer.php"; ?>