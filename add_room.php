<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<?php include "db.php"; ?>
<?php $title="Add Room"; include "layout.php"; ?>

<h2>Add Room</h2>

<div class="card-box mt-3">

<form method="post">
    <input class="form-control mb-3" name="room_no" placeholder="Room Number" required>
    <input class="form-control mb-3" name="capacity" placeholder="Capacity" required>

    <button name="submit" class="btn btn-main">Add Room</button>
</form>

</div>

<?php
if(isset($_POST['submit'])){
    mysqli_query($conn,"INSERT INTO rooms(room_no,capacity)
    VALUES('$_POST[room_no]','$_POST[capacity]')");
}
?>

<?php include "footer.php"; ?>