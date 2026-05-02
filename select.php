<?php
$server1 = "localhost";
$uname = "root";
$pass = "";
$db = "test";

$conn = mysqli_connect($server1, $uname, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$q = "SELECT * FROM student";
$result = mysqli_query($conn, $q);

echo "<h2>Student Records</h2>";

echo "<table border='1'>
<tr>
<th>ID</th>
<th>Name</th>
<th>Marks</th>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['mark']}</td>
    </tr>";
}

echo "</table>";

echo "<br><a href='home.html'>Click here for home page</a>";

mysqli_close($conn);
?>