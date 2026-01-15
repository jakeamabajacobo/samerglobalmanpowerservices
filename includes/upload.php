<?php

require_once("./server_config_li.php");

 if(isset($_POST['btn-upload']))
{    
     
 $file = rand(1000,100000)."-".$_FILES['file']['name'];
$file_loc = $_FILES['file']['tmp_name'];
 $file_size = $_FILES['file']['size'];
 $file_type = $_FILES['file']['type'];
 $folder="uploads/";
 
 move_uploaded_file($file_loc,$folder.$file);
 $sql="INSERT INTO resumeDocs(file,type,size) VALUES('$file','$file_type','$file_size')";
 mysql_query($sql); 
}


//        $target_dir = "uploads/";
//        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
//        $uploadOk = 1;
//        $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
//
//
//        if (file_exists($target_file)) 
//            {
//                echo "Sorry, file already exists.";
//                $uploadOk = 0;
//            }
//        if ($_FILES["fileToUpload"]["size"] > 1000000)
//            {
//                echo "Sorry, your file is too large.";
//                $uploadOk = 0;
//            }
//        if($imageFileType != "doc" && $imageFileType != "docx" && $imageFileType != "pdf" ) 
//            {
//                echo "Sorry, only doc, docx, pdf";
//                $uploadOk = 0;
//            }
//        if ($uploadOk == 0) 
//            {
//                echo "Sorry, your file was not uploaded.";
//            } 
//        else 
//            {
//                if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) 
//                    {
//                        echo "The file ". basename( $_FILES["fileToUpload"]["name"]). " has been uploaded.";
//                    } 
//                else 
//                    {
//                        echo "Sorry, there was an error uploading your file.";
//                    }
//            }
    
?>