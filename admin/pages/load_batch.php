<?php
include('constants.php');
$tbl_name="SELECT distinct(email) FROM tbl_student";
$query=$obj->select_data($tbl_name);
$sn=1;
$res=$obj->execute_query($conn,$query);
$count_rows=$obj->num_rows($res);
if($count_rows>0){
$result= mysqli_fetch_all($res,MYSQLI_ASSOC);

echo json_encode($res);
}
else{
    echo "NO record Found.";
}
?>