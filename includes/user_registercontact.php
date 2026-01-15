<?php

require_once("./server_config.php");

//CONNECTION CHECKER 
if(mysqli_connect_errno($MysqlCon)){
	echo "Failed to Connect in MYSQL SERVER" . mysqli_connect_errno();
}


//SHOW ALL ERROR REPORTS 
ini_set("error_reporting","true");
error_reporting(E_ALL|E_STRICT);




$applicantName = $_POST['applicantName'];
$applicantEmail = $_POST['applicantEmail'];
$applicantContact = $_POST['applicantContact'];
$applicantAddress = $_POST['applicantAddress'];
$uid = $_POST['uid'];

echo $uid;
echo $applicantName;
echo $applicantEmail;
echo $applicantContact;
echo $applicantAddress;



$update_qry ="UPDATE samerUser SET applicantName='$applicantName',applicantEmail='$applicantEmail',applicantContact='$applicantContact',applicantAddress	='$applicantAddress' WHERE uid='$uid'";
$query=mysqli_query($MysqlCon,$update_qry);


 echo "<script>
window.location.href='user_page.php?uid=$uid';
</script>";



mysqli_close($MysqlCon);
?>



