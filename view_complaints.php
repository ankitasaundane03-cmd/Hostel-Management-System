<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<?php include "db.php"; ?>
<?php $title="Complaints"; include "layout.php"; ?>

<h2>Complaints</h2>

<div class="card-box">

<table class="table">
<tr>
<th>Student</th>
<th>Complaint</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php
$res = mysqli_query($conn,"
SELECT complaints.*, students.name 
FROM complaints
LEFT JOIN students ON complaints.student_id = students.id
ORDER BY complaints.id DESC
");

while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['name']}</td>
<td>{$row['message']}</td>
<td>{$row['status']}</td>
<td>{$row['date']}</td>
<td>
<a href='resolve.php?id={$row['id']}' class='btn btn-success btn-sm'>Resolve</a>
</td>
</tr>";
}
?>

</table>

</div>

<?php include "footer.php"; ?>