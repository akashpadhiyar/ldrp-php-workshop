<?php 
$connection = mysqli_connect("localhost","root","","ldrpdb");
if($_POST){
	$name = $_POST['txt1'];
	$mobile = $_POST['txt2'];

 
	$q = mysqli_query($connection,"insert into tbl_student(st_name,st_mobile)values('{$name}','{$mobile}')");

	if($q){
		echo "<script>alert('Record Added');</script>";
	}
}
?>
<html>
<body>

<form method="post">
	Name : <input type='text' name='txt1'/>
	Mobile : <input type='text' name='txt2'/>
	<input type='submit'/>
</form>

</body>

</html>