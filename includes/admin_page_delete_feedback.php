<?php

include("server_config.php");


$uid = $_GET['uid'];

echo $uid;

 $sql_query="DELETE FROM samerFeedback WHERE uid=".$_GET['feedbackUid'];
 $query = mysqli_query($MysqlCon,$sql_query);


header("Location:admin_page.php?uid=$uid#applicantsTableFeedback")


?>