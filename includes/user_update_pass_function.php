<?php

require_once("./server_config.php");

//CONNECTION CHECKER 
if(mysqli_connect_errno($MysqlCon)){
	echo "Failed to Connect in MYSQL SERVER" . mysqli_connect_errno();
}


//SHOW ALL ERROR REPORTS 
ini_set("error_reporting","true");
error_reporting(E_ALL|E_STRICT);




$oldpassword = $_POST['oldpassword'];
$newpassword = $_POST['newpassword'];
$MD5Pass = md5($newpassword);
$uid = $_POST['uid'];





$update_qry ="UPDATE samerUser SET password='$MD5Pass'  WHERE uid='$uid'";
$query=mysqli_query($MysqlCon,$update_qry);


 echo "<script>
alert('Your Password is Updated!');
window.location.href='user_page.php?uid=$uid';
</script>";



mysqli_close($MysqlCon);
?>



