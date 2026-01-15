    <nav class="navbar navbar-default navbar-fixed-top" id="navHead">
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
                            
                       
                            
                            
                            
         <li><a href="user_index.php?uidUser=<?php echo $_SESSION['uid'];?>#home"><?php echo $job_sub1;  ?></a></li>
                            <li><a href="user_index.php?uidUser=<?php echo $_SESSION['uid'];?>#portfolio"> <?php echo $job_sub2 ?></a></li>
                            
                       
                        </ul>
                    </li>


                      <li class="dropdown page-scroll active">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                             <?php
                              //require("loginUser.php");
                              //echo $_SESSION['username'];
                             ?>
                            USER
                         <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                          <li><a href="user_page.php?uid=<?php echo $_SESSION['uid'];?>#resumeSection"><?php echo $Resume;?> </a></li>    
                          <li><a href="user_page.php?uid=<?php echo $_SESSION['uid'];?>#contactSection"><?php echo $MyAccount;?> </a></li>
                          <li><a href="logout.php"><?php echo $Logout;  ?> </a></li>
                        </ul>
                      </li>
                   </ul>
          </div>
    </div>
</nav>