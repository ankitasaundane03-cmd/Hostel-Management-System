<?php include "db.php"; ?>
<?php $title="Add Complaint"; include "layout.php"; ?>

<h2>Submit Complaint</h2>

<div class="card-box">

<form method="post">

<input type="hidden" name="student" value="<?php echo $_SESSION['user']; ?>">

<textarea name="complaint" class="form-control mb-3" placeholder="Enter complaint"></textarea>

<button name="submit" class="btn btn-primary">Submit</button>

</form>

</div>

<?php
if(isset($_POST['submit'])){
mysqli_query($conn,"
INSERT INTO complaints(student_id,message,status,date)
VALUES('$_POST[student_id]','$_POST[message]','Pending',CURDATE())
");

echo "<script>alert('Complaint Submitted');</script>";
}
?>

<?php include "footer.php"; ?>