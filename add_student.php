<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<?php include "db.php"; ?>
<?php $title="Add Student"; include "layout.php"; ?>

<h2>Add Student</h2>

<div class="card-box">

<form method="post" onsubmit="return validateForm()">

<input type="text" id="name" name="name" class="form-control mb-3" placeholder="Enter Name">

<input type="text" id="email" name="email" class="form-control mb-3" placeholder="Enter Email">

<select name="room_id" class="form-control mb-3" required>
<option value="">Select Room</option>

<?php
$res = mysqli_query($conn,"SELECT * FROM rooms");
while($row = mysqli_fetch_assoc($res)){
echo "<option value='{$row['id']}'>Room {$row['room_no']}</option>";
}
?>
</select>

<button name="submit" class="btn btn-main">Add Student</button>

</form>

</div>

<?php
if(isset($_POST['submit'])){

$name = $_POST['name'];
$email = $_POST['email'];
$room_id = $_POST['room_id'];

// ROOM CAPACITY CHECK
$check = mysqli_query($conn,"
SELECT capacity,
(SELECT COUNT(*) FROM students WHERE room_id=$room_id) as occupied
FROM rooms WHERE id=$room_id
");

$data = mysqli_fetch_assoc($check);

if($data['occupied'] >= $data['capacity']){
echo "<script>alert('Room Full!');</script>";
} else {
mysqli_query($conn,"INSERT INTO students(name,email,room_id)
VALUES('$name','$email','$room_id')");

echo "<script>alert('Student Added');</script>";
}
}
?>

<!-- VALIDATION SCRIPT -->
<script>
function validateForm(){

let name = document.getElementById("name").value;
let email = document.getElementById("email").value;

// NAME CHECK
if(name.trim() == ""){
alert("Name is required");
return false;
}

// EMAIL CHECK
if(email.trim() == ""){
alert("Email is required");
return false;
}

// EMAIL FORMAT
let pattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

if(!email.match(pattern)){
alert("Enter valid email");
return false;
}

return true;
}
</script>

<?php include "footer.php"; ?>