

<!DOCTYPE html>
<html lang="en">

<?php
require("manifest.php");
?>

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="SAMERGLOBALMANPOWER" content="">
    <meta name="SAMER GLOBALMANPOWER" content="">


    <link rel="icon" type="image/png" href="../img/samers.png">
    <title>
        <?php echo $sitename; ?>
    </title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../css/freelancer.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="http://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css">
    <link href="http://fonts.googleapis.com/css?family=Lato:400,700,400italic,700italic" rel="stylesheet" type="text/css">


</head>
<body>

    

               <div class="container"> 

                   <br /><br />
    <div class="panel panel-success">
          <div class="panel-heading"><h2>Search Result</h2></div>
        
     <div class="panel-body">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                
                     <div class="table-responsive">          
                        <table class="table table-bordered table-condensed table-striped">
                           <thead align="center">
                                  <tr>
                                    <th class="tbleApplicant hidden"><h5>#</h5></th>
                                      <th class="tbleApplicant"><h5>COMPANY NAME</h5></th>
                                      <th class="tbleApplicant"><h5>POSITION</h5></th>
                                      <th class="tbleApplicant"><h5>CONTACT</h5></th>
                                      <th class="tblLeftApplicant"><h5></h5></th>
                                      
                                  </tr>
                            </thead>
                            <tbody>
                                
                                 <?php
                       
                                           require("server_config_li.php");
                                            $searchTXT = $_POST['searchTXT'];

$search_query="SELECT * FROM samerAdminJobPost WHERE employeerJobPostPosition LIKE '%".$searchTXT."%' OR employeerJobPostCompanyName  LIKE '%".$searchTXT."%'";
                                            $search_result=mysql_query($search_query);
                                            while($dataRow = mysql_fetch_array($search_result)){  
                                  
                                          
                                                
                                         
                                    ?>
                                

                                        <tr class="tableBody">
                                        <td class="hidden"></td>
                                        <td><?php echo $dataRow['employeerJobPostCompanyName'];?>
                                        </td>
                                        <td>
                                        <?php echo $dataRow['employeerJobPostPosition'];
                                        ?>
                                        </td>
                                        <td>
                                         <?php echo $dataRow['employeerJobPostContact'];
                                        ?>
                                        </td>
                                  
                                        <td>
                                        <a href="specificJobPost.php?uid=<?php echo $dataRow['uid'];?>&uidUser=<?php echo $_GET['uidUser'];   ?>" class="btn btn-sm btn-success" data-toggle="modal">DETAILS</a>
                                        </td>
                                    </tr>
                                      <?php } ?>

                                  


                            </tbody>
                            </table>
                     </div>
                    
    
                </div>
            </div>
    </div>
            
          <div class="panel-footer">
                    
                 <a href="../index.php"><button type="submit" class="btn btn-danger" data-dismiss="modal">Cancel</button></a>
         </div>
        
         
    </div>
    
    
    </div>
    
    

<!-- JS / JQry  scripts -->
<?php
require("jscripts.php");
?>  

</body>
</html>

    
    
    