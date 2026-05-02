<?php
$id=$_GET["sid"];
$marks=$_GET["marks2"];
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
    $q="update student set mark = '$marks' where id='$id'";
    $result=mysqli_query($conn,$q);
    if($result)
        {
            echo "update is successful";
        }
        else{
            echo"Error";
        }echo"<a href='home.html'>click here for home.html</a>";
?>