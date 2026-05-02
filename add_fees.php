<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<?php include "db.php"; ?>
<?php $title="Add Fees"; include "layout.php"; ?>

<h2>Add Fees</h2>

<div class="card-box">

<form method="post">

<select class="form-control mb-3" name="student_id" required>
<option value="">Select Student</option>

<?php
$res = mysqli_query($conn,"SELECT * FROM students");
while($row = mysqli_fetch_assoc($res)){
echo "<option value='{$row['id']}'>{$row['name']}</option>";
}
?>
</select>

<input class="form-control mb-3" name="amount" placeholder="Amount" required>

<select class="form-control mb-3" name="status">
<option value="Paid">Paid</option>
<option value="Pending">Pending</option>
</select>

<button name="submit" class="btn btn-main">Add</button>

</form>

</div>

<?php
if(isset($_POST['submit'])){
mysqli_query($conn,"INSERT INTO fees(student_id,amount,status,date)
VALUES('$_POST[student_id]','$_POST[amount]','$_POST[status]',CURDATE())");
}
?>

<?php include "footer.php"; ?>