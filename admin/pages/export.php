<?php
$connection = mysqli_connect("192.168.100.20", "root", "pass", "quizapp");
$sql="select * from tbl_student";
$res=mysqli_query($connection,$sql);
$html='<table><tr><td>S.N.</td><td>First Name</td><td>Last Name</td><td>Batch</td><td>Shift</td><td>Subject</td><td>Is Active?</td></tr>';
while($row=mysqli_fetch_assoc($res)){
	$html.='<tr><td>'.$row['student_id'].'</td><td>'.$row['first_name'].'</td><td>'.$row['last_name'].'</td><td>'.$row['email'].'</td><td>'.$row['contact'].'</td><td>'.$row['faculty'].'</td><td>'.$row['is_active'].'</td></tr>';
}
$html.='</table>';

echo $html;
?>