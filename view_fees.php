<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<?php include "db.php"; ?>
<?php $title="Fees"; include "layout.php"; ?>

<h2>Fees</h2>

<div class="card-box">

<table class="table">
<tr>
<th>Student</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php
$res = mysqli_query($conn,"
SELECT fees.*, students.name 
FROM fees
LEFT JOIN students ON fees.student_id = students.id
");

while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['name']}</td>
<td>{$row['amount']}</td>
<td>{$row['status']}</td>
<td>{$row['date']}</td>
</tr>";
}
?>

</table>

</div>

<?php include "footer.php"; ?>