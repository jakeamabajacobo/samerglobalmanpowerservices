<?php

   session_start();



   unset($_SESSION['username']);
   unset($_SESSION['passsword']);
   unset($_SESSION['uid']);
   



header("Refresh:0; url=../index.php ")
?>