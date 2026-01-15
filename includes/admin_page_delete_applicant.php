<?php

include("server_config.php");


$uid = $_GET['uid'];

echo $uid;

 $sql_query="DELETE FROM samerApplicants WHERE uid=".$_GET['applicantUid'];
 $query = mysqli_query($MysqlCon,$sql_query);


header("Location:admin_page.php?uid=$uid#applicantsTable")


?>