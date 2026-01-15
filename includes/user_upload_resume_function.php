<?php

require_once("./server_config_li.php");

 if(isset($_POST['btn-upload'])){    
     
 $uid = $_POST['uid'];     
 $file = rand(1000,100000)."-".$_FILES['file']['name'];
 $file_loc = $_FILES['file']['tmp_name'];
 $file_size = $_FILES['file']['size'];
 $file_type = $_FILES['file']['type'];
 $folder="uploads/";
 
 
     if($file_size ==NULL){
           echo "<script>";
                echo "alert('NO RESUME SELECTED!');";
                echo  "window.location.href='user_page.php?uid=$uid'";
                echo "</script>";
 
     }
     
     
 move_uploaded_file($file_loc,$folder.$file);
 $sql="INSERT INTO resumeDocs(file,type,size) VALUES('$file','$file_type','$file_size')";
 mysql_query($sql); 

 
                echo "<script>";
                echo "alert('You have been Successfully Upload your Resume');";
                echo  "window.location.href='user_page.php?uid=$uid'";
                echo "</script>";

 }



?>