<?php
require_once("./server_config.php");
   

   session_start();
   


   if($_SERVER["REQUEST_METHOD"] == "POST") {
      $myusername = mysqli_real_escape_string($MysqlCon,$_POST['username']);
      $mypassword = mysqli_real_escape_string($MysqlCon,$_POST['password']); 
      $MD5pass = md5($mypassword);
      $captchaTryKey = $_POST['g-recaptcha-response'];
       

       
       $_SESSION['username']= $myusername;
       $_SESSION['password']= $mypassword;
       

       
if(!($captchaTryKey == NULL)){
      $sql = "SELECT * FROM samerUser WHERE username = '$myusername' and password = '$MD5pass'";
      $result = mysqli_query($MysqlCon,$sql);
      $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
     $count = mysqli_num_rows($result);
                 

      echo "Employeer Count:  ".$count . "<br />";  
    
      if($count == 1){
          
                       $slctAccountType =  "SELECT  * FROM samerUser WHERE username = '$myusername' and password = '$MD5pass'";
                       $slctResult=mysqli_query($MysqlCon,$slctAccountType);
                       $result_set=mysqli_query($MysqlCon,$slctAccountType);
                        while($row = mysqli_fetch_array($result_set,MYSQLI_BOTH)){
                                                            $uid=$row['uid'];
 
                              $_SESSION['uid']= $uid;
                            
                            
                                if($uid != null){
                                  header("Location:user_page.php?uid=$uid"); 
                                }else{
                                echo '<script type="text/javascript">
                                alert("Invalid Password or Username");
                                location.href = "../index.php"
                                </script>';
                                    }
                                }

                          
                                
    }else if($count==0){
      $sqlAdmin = "SELECT * FROM samerAdmin WHERE username = '$myusername' and password = '$MD5pass'";
      $resultAdmin = mysqli_query($MysqlCon,$sqlAdmin);
      $rowAdmin = mysqli_fetch_array($resultAdmin,MYSQLI_ASSOC);
      $countAdmin = mysqli_num_rows($resultAdmin);
                  
              echo  "Admin Count: ". $countAdmin."<br />";
                                  
        if($countAdmin == 1){ 
             $selectAdminAccount =  "SELECT  * FROM samerAdmin WHERE username = '$myusername' and password = '$MD5pass'";
             $slctResultAdmin = mysqli_query($MysqlCon,$selectAdminAccount);                  
                             while($rowAdmin = mysqli_fetch_array($slctResultAdmin,MYSQLI_BOTH)){
                                                                  $accontType = $row['accounttype'];
                                                                  $adminUid=$rowAdmin['uid'];
                              
                                 
                                           $_SESSION['uid']= $adminUid;
                                 
                                 
                                 
                                 echo  "Admin Uid:"  . $adminUid;
                                    if($adminUid != null){
                                        header("Location:admin_page.php?uid=$adminUid");  
                                    }else{
                                    echo '<script type="text/javascript">
                                    alert("Invalid Password or Username");
                                    location.href = "../index.php"
                                    </script>';
                                     
                                    }
                            }   
                    }else{
                            echo '<script type="text/javascript">
                                                    alert("Invalid Password or Username");
                                                    location.href = "../index.php"
                                                    </script>';
                     
                    }
      }
    }else{
            echo "<script>
            alert('Google Captcha Required!,Try Again');
            window.location.href='../index.php';
            $('#aplicantEmployerModal').modal('show');
            </script>";
    }



   }
?>