<?php include "db.php"; ?>
<?php $title="Fees Summary"; include "layout.php"; ?>

<h2>Fees Summary</h2>

<div class="card-box">

<table class="table">
<tr>
<th>Student</th>
<th>Total Paid</th>
<th>Pending</th>
</tr>

<?php

$res = mysqli_query($conn,"
SELECT students.name,
SUM(CASE WHEN fees.status='Paid' THEN fees.amount ELSE 0 END) as paid,
SUM(CASE WHEN fees.status='Pending' THEN fees.amount ELSE 0 END) as pending
FROM students
LEFT JOIN fees ON students.id = fees.student_id
GROUP BY students.id
");

while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['name']}</td>
<td>{$row['paid']}</td>
<td>{$row['pending']}</td>
</tr>";
}
?>

</table>

</div>

<?php include "footer.php"; ?>