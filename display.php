<?php 
$connection = mysqli_connect("localhost","root","","ldrpdb");

if(isset($_GET['id'])){
   $id = $_GET['id'];
   mysqli_query($connection,"delete from tbl_student where st_id='{$id}'");
}

$q = mysqli_query($connection,"select * from tbl_student");

echo "<table border='1'>";
echo "<tr>";
echo "<th>ID</th>";
echo "<th>Name</th>";
echo "<th>Mobile</th>";
echo "<th>Action</th>";
echo "<tr>";
$i=0;
while($row = mysqli_fetch_array($q)){
    $i++;
echo "<tr>";
echo "<td>$i</td>";
echo "<td>{$row['st_name']}</td>";
echo "<td>{$row['st_mobile']}</td>";
echo "<td><a href='display.php?id={$row['st_id']}'>Delete</a></td>";

echo "</tr>";
}
echo "<table>";