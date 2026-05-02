<?php include "db.php"; ?>
<?php $title="Feedback"; include "layout.php"; ?>

<h2>Give Feedback</h2>

<div class="card-box">

<form method="post">

<input type="hidden" name="student" value="<?php echo $_SESSION['user']; ?>">

<textarea name="feedback" class="form-control mb-3" placeholder="Enter feedback"></textarea>

<select name="rating" class="form-control mb-3">
<option>5 Star</option>
<option>4 Star</option>
<option>3 Star</option>
</select>

<button name="submit" class="btn btn-primary">Submit</button>

</form>
</div>

<?php
if(isset($_POST['submit'])){

$student_id = $_POST['student_id'];
$message = $_POST['message'];
$rating = $_POST['rating'];

$q = mysqli_query($conn,"
INSERT INTO feedback(student_id,message,rating,date)
VALUES('$student_id','$message','$rating',CURDATE())
");

if(!$q){
    die("Error: " . mysqli_error($conn));
} else {
    echo "<script>alert('Feedback Submitted');</script>";
}
}
?>

<?php include "footer.php"; ?>