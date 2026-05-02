<?php
$id = $_GET["sid"];

$server1 = "localhost";
$uname = "root";
$pass = "";
$db = "test";

$conn = mysqli_connect($server1, $uname, $pass, $db);

if($conn)
{
    echo "Connection done successfully";
}
else{
    die("Error");
}

$q = "Delete from student where id='$id'";

$result = mysqli_query($conn, $q);

if($result)
{
    echo "Delete is successful";
}
else{
    echo "Error";
}

echo "<a href='home.html'>click here for home.html</a>";
?>