<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include "db.php";

$res = mysqli_query($conn,"
SELECT students.*, rooms.room_no 
FROM students 
LEFT JOIN rooms ON students.room_id = rooms.id
");

$data = [];

while($row = mysqli_fetch_assoc($res)){
    $data[] = $row;
}

echo json_encode($data);
exit();
?>