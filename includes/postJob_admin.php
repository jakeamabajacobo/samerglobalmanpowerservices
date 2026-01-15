<?php
require("manifest.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="jakejacobo" content="">


    <link rel="icon" type="image/png" href="../img/samers_icon.ico">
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


<!-- JS / JQry  scripts -->
<?php
require("includes_js.php");
?>



<!-- ==============================================   HEADER  OPEN =================================================== -->
   <!--  <nav class="navbar navbar-default navbar-fixed-top">
    <div class="row">
        <div class="container-fluid">


            <div class="navbar-header page-scroll">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" id="menu-drop">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
               <h5> <a class="navbar-brand" href="#page-top" id="main-title"><?php echo $sitename;  ?> </a></h5>
            </div>
   

      
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                
                <ul class="nav navbar-nav navbar-left" id="menus">
            

           <li class="active"><a href="index.php"><?php echo $home;?></a></li>
             



                </ul>
            </div>
           

               </div>
       </div>
    </nav> -->


  <!-- Navigation -->



<nav class="navbar navbar-default navbar-fixed-top">
     <div class="container-fluid">
       
                  <div class="navbar-header page-scroll">                 
                             <a class="navbar-brand" href="../index.php">
                             <span class="FName"><?php echo $sitename; ?></span><br /></a>
                            <button type="button" class="navbar-toggle pull-right" data-toggle="collapse" data-target="#MyNavBar">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            </button>    
                  </div>

                    <div class="collapse navbar-collapse" id="MyNavBar">
                        <ul class="nav navbar-nav navbar-right">
                    
                    <li class="page-scroll">
                        <a href="../index.php"><?php echo $link0;  ?></a>
                    </li>
                    
                      <li class="dropdown page-scroll">
                      <a class="dropdown-toggle" data-toggle="dropdown"><?php echo $job; ?>  <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                          <li><a href="#home"><!-- <?php echo $job_sub1;  ?> --> Post a Job</a></li>
                          <li><a href="#portfolio"> Applicants </a></li>
                        </ul>
                      </li>


                

                      <li class="dropdown page-scroll">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                       <!--       <?php
                              require("employeer_signup.php");
                              echo $DBusername;
                             ?> -->
                                    ADMIN
                         <span class="caret"></span></a>
                        <ul class="dropdown-menu">

                          <li><a href="#"><!-- <?php echo $Resume;  ?> --> My Company </a></li>    
                          <li><a href="#"><!-- <?php echo $Logout;  ?>  --> Support</a></li>
                        </ul>
                      </li>




                  
                   </ul>
          </div>
    </div>
</nav>




<!-- ==============================================   HEADER  CLOSE =================================================== -->

<!-- ==============================================   BODY   OPEN =================================================== -->

      







<!-- ==============================================   BODY  CLOSE =================================================== -->


  

</body>

</html>
