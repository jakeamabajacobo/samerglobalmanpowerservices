<!DOCTYPE html>
<html>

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
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    
    
    
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
  <script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
</head>
    <body>

  
                        

<div class="container"><br /><br />
          <div class="panel panel-success">
                <div class="panel-heading">
                      <h3>Company Terms and Conditions</h3>
                </div>
                <div class="panel-body">  
             
                       <div class="row">
                <div class="col-md-12">


                    <div class="center-block terms"><pre><?php echo $terms; ?></pre></div>
                <p></p>
                </div>
                    </div>
    
                    
                    
                    
                    
                    
                 </div>
                <div class="panel-footer">
                    <div class="pull-right">
                        <button type="button" class="btn btn-success btn-md" data-toggle="modal" value="Apply" data-target="#applyModal">
                           I Agree with the terms and conditions 
                        </button>
                        <a href="../index.php#portfolio" class="btn btn-md btn-danger">Cancel</a>
                    </div>
                    <br /><br />
                </div>
          </div>
</div>




 </body>
</html>