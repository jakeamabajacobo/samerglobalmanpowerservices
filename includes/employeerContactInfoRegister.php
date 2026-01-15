<?php

require_once("./server_config.php");

//CONNECTION CHECKER 
if(mysqli_connect_errno($MysqlCon)){
	echo "Failed to Connect in MYSQL SERVER" . mysqli_connect_errno();
}


//SHOW ALL ERROR REPORTS 
ini_set("error_reporting","true");
error_reporting(E_ALL|E_STRICT);

//TIMEZONE SETTING:
date_default_timezone_set($timezone);


$uid =$_POST['uid'];
$employeerCompanyAddress = $_POST['employeerCompanyAddress'];
$employeerCompanyContact = $_POST['employeerCompanyContact'];
$employeerCompanyDetailinformation = $_POST['employeerCompanyDetailinformation'];


$update_qry ="UPDATE samerAdmin SET employeerCompanyAddress='$employeerCompanyAddress',employeerCompanyContact='$employeerCompanyContact',employeerCompanyDetailinformation='$employeerCompanyDetailinformation' WHERE uid='$uid'";
$query=mysqli_query($MysqlCon,$update_qry);




header("Location:admin_page.php?uid=$uid")


?>