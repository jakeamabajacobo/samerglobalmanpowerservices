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





$DBusername = $_POST['untxt'];
$DBpassword =   $_POST['pwtxt'];
$MD5Pass = md5($DBpassword);
$securitycode = md5(uniqid(rand()));
$captchaTryKey = $_POST['g-recaptcha-response'];
$accountType = 1;





if($captchaTryKey == NULL){
    
echo "<script>
alert('Google Captcha Required!,Try Again');
window.location.href='../index.php';
$('#aplicantEmployerModal').modal('show');
</script>";
    

    
}else{
        
    $checkQry = "SELECT * FROM samerUser WHERE username = '$DBusername' and password = '$MD5Pass'";
    $checkResult = mysqli_query($MysqlCon,$checkQry);
    $checkRow = mysqli_fetch_array($checkResult,MYSQLI_ASSOC);
    $checkCount = mysqli_num_rows($checkResult);
                 
    
    if($checkCount ==0){
        mysqli_query($MysqlCon,"INSERT INTO samerUser(username,password,securitycode,accounttype)VALUES('".$DBusername."','".$MD5Pass."','".$securitycode."','".$accountType."')");
    
      

                                    $sql_query="SELECT * FROM samerUser WHERE securitycode='".$securitycode."'";
                                    $result_set=mysqli_query($MysqlCon,$sql_query);
                                    while($row = mysqli_fetch_assoc($result_set)){    
                                    
                                        $uid=$row['uid'];
    
                                        
                                         session_start();
                                        $_SESSION['username']= $DBusername;
                                        $_SESSION['password']= $MD5Pass;
                                        $_SESSION['uid']=$uid;
                                        
                                      
                                        echo "NOT EXIST";
                                 echo "<script>
                                window.location.href='user_page.php?uid=$uid';
                   
                                </script>";

                            }
        }else{
        
                echo "<script>";
                echo "alert('Username Already Exist,Try Again!');";
                echo  "window.location.href='../index.php'";
                echo "</script>";
    
            
    }
    
}






mysqli_close($MysqlCon);

?>


