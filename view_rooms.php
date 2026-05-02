<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<?php include "db.php"; ?>
<?php $title="Rooms"; include "layout.php"; ?>

<h2>Rooms</h2>

<div class="card-box">

<table class="table">
<tr>
<th>Room No</th>
<th>Capacity</th>
<th>Occupied</th>
<th>Available</th>
</tr>

<?php
$res = mysqli_query($conn,"
SELECT rooms.*, COUNT(students.id) as occupied
FROM rooms
LEFT JOIN students ON rooms.id = students.room_id
GROUP BY rooms.id
");

while($row = mysqli_fetch_assoc($res)){

$available = $row['capacity'] - $row['occupied'];

echo "<tr>
<td>{$row['room_no']}</td>
<td>{$row['capacity']}</td>
<td>{$row['occupied']}</td>
<td>$available</td>
</tr>";
}
?>

</table>

</div>

<?php include "footer.php"; ?>