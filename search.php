<?php
include "db.php";

$q = $_GET['q'];

$res = mysqli_query($conn,"
SELECT students.*, rooms.room_no 
FROM students 
LEFT JOIN rooms ON students.room_id = rooms.id
WHERE students.name LIKE '%$q%' OR students.email LIKE '%$q%'
");

while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['email']}</td>
<td>{$row['room_no']}</td>
</tr>";
}
?>