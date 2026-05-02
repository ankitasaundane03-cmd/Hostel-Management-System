<?php
include "db.php";

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE complaints 
SET status='Resolved', remark='Issue fixed'
WHERE id=$id
");

header("Location: view_complaints.php");
?>