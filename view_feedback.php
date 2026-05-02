<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<?php include "db.php"; ?>
<?php $title="Feedback"; include "layout.php"; ?>

<h2>Student Feedback</h2>

<div class="card-box">

<table class="table">
<tr>
<th>Student</th>
<th>Feedback</th>
<th>Rating</th>
<th>Date</th>
</tr>

<?php
$res = mysqli_query($conn,"
SELECT feedback.*, students.name 
FROM feedback
LEFT JOIN students ON feedback.student_id = students.id
ORDER BY feedback.id DESC
");

while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['name']}</td>
<td>{$row['message']}</td>
<td>{$row['rating']} ⭐</td>
<td>{$row['date']}</td>
</tr>";
}
?>

</table>

</div>

<?php include "footer.php"; ?>