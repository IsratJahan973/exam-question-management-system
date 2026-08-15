<?php
require "db.php";
//include "includes/header.php";
?>
<h1>Exam & Question Bank Management System</h1>
<?php
if($conn){
    echo"<p>Database connected successfully</p>";
}
$sql="select * from department";
$result=mysqli_query($conn,$sql);
?>
<table border ="1">
<tr>
<th>Department ID</th>
<th>Department Name</th>
</tr>
<?php
while($row=mysqli_fetch_assoc($result)){
echo"<tr>";
echo "<td>".$row["dept_id"]."</td>";
echo "<td>".$row["dept_name"]."</td>";
echo"</tr>";
}
?>
</table>
<?php
include "includes/footer.php";
?>

