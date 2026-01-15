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

    
   session_start();

  if($_SESSION["uid"] == null){
             echo '<script type="text/javascript">
                                alert("User need to Login!");
                                location.href = "../index.php"
                                </script>';
    }else{


            $userUid=$_POST['userUid'];
            $selectAdminAccount =  "SELECT  * FROM samerUser WHERE uid = '$userUid'";
                                $slctResultAdmin = mysqli_query($MysqlCon,$selectAdminAccount);                  
                                while($rowUser = mysqli_fetch_array($slctResultAdmin,MYSQLI_BOTH)){

            $applicantDetail = mysqli_real_escape_string($MysqlCon, $_POST['applicantDetail']);
            $applicantJobTitle = mysqli_real_escape_string($MysqlCon, $_POST['applicantJobTitle']);
            $applicantJobUid = mysqli_real_escape_string($MysqlCon, $_POST['applicantJobUid']);
            $applicantEmail = mysqli_real_escape_string($MysqlCon,$rowUser['username']);
            $applicantName = mysqli_real_escape_string($MysqlCon,$rowUser['applicantName']);
            $applicantUid = mysqli_real_escape_string($MysqlCon,$rowUser['uid']);
            $applicantDateApply = mysqli_real_escape_string($MysqlCon,date("m/d/Y"));
            
            }



            mysqli_query($MysqlCon,"INSERT INTO samerApplicants(applicantDetail,applicantJobTitle,applicantJobUid,applicantEmail,applicantName,applicantUid,applicantDateApply)
            VALUES('".$applicantDetail."','".$applicantJobTitle."','".$applicantJobUid."','".$applicantEmail."','".$applicantName."','".$applicantUid."','".$applicantDateApply."')");              

        
echo "<script> alert('Thank you for sending your Application!'); window.location.href='user_index.php?uidUser=$userUid'</script>";

}




    

?>