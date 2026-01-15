

  <div class="modal fade" id="employerLoginModal" role="dialog">
    <br /><br /><br /><br /><br />
      <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
          <h3 class="modal-title">Employeer Login</h3>
        </div>
                <form class="form-horizontal" role="form" name="loginUserForm" method="post" action="./includes/loginUser.php">
              <div class="modal-body">
 
  
       
                             <div class="form-group">
                                 <div class="col-sm-12">
                                  <input type="text" class="form-control" id="username" name="username" placeholder="Email / Username" required>
                                </div>
                            </div>


                                    <br />
                            <div class="form-group">
                                 <div class="col-sm-12">
                                  <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                </div>
                            </div>


                      <div class="form-group">
                        <div class="col-sm-12">
                        <br />
                            <div id="RecaptchaField4" required></div>
                            <script src="//www.google.com/recaptcha/api.js?onload=CaptchaCallback&render=explicit" async defer></script>
                        </div>
                      </div>   





        </div>

        <div class="modal-footer">

       <a id="newMemberTxt" class="pull-left" data-toggle="modal" data-target="#aplicantEmployerModal" data-dismiss="modal">New Employeer ? Signup Here. </a>
                    
            <a href="#admin_page"><button type="submit" class="btn btn-danger" data-dismiss="modal">Cancel</button></a>&nbsp;
            <button type="submit" class="btn btn-success">Login</button>  
        </div>
         </form>
                 </div>
                     </div>
                         </div>