<?php



require_once("./server_config.php");

//CONNECTION CHECKER 
$MysqlCon = mysqli_connect($hostname,$username,$password,$databasename);
if(mysqli_connect_errno($MysqlCon)){
	echo "Failed to Connect in MYSQL SERVER" . mysqli_connect_errno();
}


//SHOW ALL ERROR REPORTS 
ini_set("error_reporting","true");
error_reporting(E_ALL|E_STRICT);

//TIMEZONE SETTING:
date_default_timezone_set($timezone);


$name = $_POST['Fullname'];
$email = $_POST['Email'];
$phonenumber = $_POST['phonenumber'];
$message = $_POST['Comment'];

 
 mysqli_query($MysqlCon,"INSERT INTO samerFeedback(name,email,phonenumber,message)VALUES('".$name."','".$email."','".$phonenumber."','".$message."')");



 echo "<script>
alert('Thanks for sending a feedback ! ');
window.location.href='../index.php';
</script>";


mysqli_close($MysqlCon);


?>