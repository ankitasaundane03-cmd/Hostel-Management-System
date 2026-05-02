<?php
$name=$_GET["fname"];
$marks=$_GET["marks1"];
$server1="localhost";
$uname="root";
$pass="";
$db="test";

$conn=mysqli_connect($server1,$uname,$pass,$db);
if($conn)
    {
        echo"Connection done succesfully";

    }
    else{
        die("Error");
    }
    $q="insert into student(name,mark) values('$name','$marks')";
    $result=mysqli_query($conn,$q);
    if($result)
        {
            echo "Insert is successful";
        }
        else{
            echo"Error";
        }echo"<a href='home.html'>click here for home.html</a>";
?>