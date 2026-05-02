<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "db.php";
$title="Students";
include "layout.php";
?>

<h2>Students</h2>

<!-- SEARCH -->
<input type="text" id="search" class="form-control mb-3" placeholder="Search student by name or email...">

<div class="card-box">

<table class="table">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Room</th>
</tr>
</thead>

<tbody id="result">

<?php
$res = mysqli_query($conn,"
SELECT students.*, rooms.room_no 
FROM students 
LEFT JOIN rooms ON students.room_id = rooms.id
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

</tbody>
</table>

</div>

<!-- AJAX SEARCH -->
<script>
document.getElementById("search").addEventListener("keyup", function(){

    let value = this.value;

    let xhr = new XMLHttpRequest();
    xhr.open("GET","search.php?q=" + value, true);

    xhr.onload = function(){
        document.getElementById("result").innerHTML = this.responseText;
    }

    xhr.send();
});
</script>

<?php include "footer.php"; ?>