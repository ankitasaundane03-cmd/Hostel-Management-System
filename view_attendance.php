<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "db.php";   // VERY IMPORTANT

$title = "Attendance";
include "layout.php";
?>

<h2>Attendance</h2>

<div class="card-box">

<table class="table">
<thead>
<tr>
<th>ID</th>
<th>Student ID</th>
<th>Status</th>
<th>Date</th>
</tr>
</thead>

<tbody>

<?php

// ROLE BASED QUERY
if($_SESSION['role']=='student'){
    $user = $_SESSION['user'];

    $stu_res = mysqli_query($conn,"SELECT id FROM students WHERE name='$user'");

    if($stu_res && mysqli_num_rows($stu_res)>0){
        $stu = mysqli_fetch_assoc($stu_res);
        $sid = $stu['id'];

        $res = mysqli_query($conn,"SELECT * FROM attendance WHERE student_id='$sid'");
    } else {
        echo "<tr><td colspan='4'>No student record found</td></tr>";
        $res = false;
    }

} else {
    $res = mysqli_query($conn,"SELECT * FROM attendance");
}

// DISPLAY DATA
if($res){
    while($row = mysqli_fetch_assoc($res)){
        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['student_id']}</td>
        <td>{$row['status']}</td>
        <td>{$row['date']}</td>
        </tr>";
    }
}

?>

</tbody>
</table>

</div>

<?php include "footer.php"; ?>