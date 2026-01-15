 <div class="modal fade" id="aplicantEmployerModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <!-- <h3 class="modal-title">LOGIN</h3> -->
        
    <ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href="#applicantTab">Applicant</a></li>
    <li><a data-toggle="tab" href="#EmployerTab">Employeer</a></li>
    </ul>
        </div>

              
<!--    TEST-->

    <div class="modal-body">
        <div class="tab-content">

           <!-- APPLICANT TAB -->
            <div id="applicantTab" class="tab-pane fade in active">
              <h2>Signup</h2>
                <br /> <br />
                <form class="form-horizontal" role="form" name="applicantSignUpForm" method="post" action="./includes/applicantSignUp.php">
                  <div class="form-group">
                      <div class="col-sm-12">
                        <input type="email" class="form-control" id="untxt" name="untxt"  placeholder="Email" required/>
                      </div>
                 </div>


                <div class="form-group">
                      <div class="col-sm-12">
                        <input type="password" class="form-control" id="pwtxt" name="pwtxt" placeholder="Password" required/>
                      </div>
                 </div>

                 <div class="form-group">
                      <div class="col-sm-12">
                        <input type="password" class="form-control" id="retypepass" placeholder="Retype Password" onkeyup="checkPass(); return true;"  required/>
                              <span id="confirmMessage" class="confirmMessage"></span>


                             <script type="text/javascript">
                                    function checkPass(){
                                        var txtpass = document.getElementById('pwtxt');
                                         var retypepass = document.getElementById('retypepass');
                                          var errorMsg = document.getElementById('confirmMessage');

                                            if(txtpass.value == retypepass.value){
                                                retypepass.style.backgroundColor = "#FFFFFF";
                                                errorMsg.style.color = "#000000";
                                                errorMsg.innerHTML = "Password Match!"
                                              }else{
                                                     retypepass.style.backgroundColor = "#ff6666";
                                                      errorMsg.style.color = "#000000";
                                                      errorMsg.innerHTML = "Password did not Match!"
                                              }
                                                }
                            </script>
                      </div>
                 </div>


            <div class="form-group">
                <div class="col-sm-12"><br />
                      <div id="RecaptchaField1"></div>
                      <script src="//www.google.com/recaptcha/api.js?onload=CaptchaCallback&render=explicit" async defer></script>
            </div>
                </div>             


            <div class="modal-footer">
            <br />
            <div class="container-fluid">
                <div class="row">
                            <div class="col-md-6">
                             <a id="newMemberTxt" class="pull-left" data-toggle="modal" data-target="#applicantModal" data-dismiss="modal">Already Registered.Login Here. </a>
                            </div>

                            <div class="col-md-6">
                                  <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                                  <button type="submit" class="btn btn-success" onclick="signUpForm()" >Sign Up</button>  

            
                            </div>  
                </div>
            </div>
        </div>


             </form>
            </div>








                <!-- EMPLOYER TAB -->
            <div id="EmployerTab" class="tab-pane fade">
              <h3>Signup</h3>
            <br />
             <form role="form" class="form-horizontal" role="form" name="applicantSignUpForm" method="post" action="./includes/employeer_signup.php"> 

     <div class="form-group">
                      <div class="col-sm-12">
                        <input type="email" class="form-control" id="username" name="Epmployeeusername" placeholder="Company Email" required>
                      </div>
                 </div>


                <div class="form-group">
                      <div class="col-sm-12">
                        <input type="text" class="form-control" id="companyNmae" name="EpmployeecompanyName" placeholder="Company Name" required>
                      </div>
                 </div>


                   <div class="form-group">
                      <div class="col-sm-12">
                        <input type="password" class="form-control" id="pwtxt0" name="Epmployeepwtxt" placeholder="Password" required>
                      </div>
                 </div>


      <div class="form-group">
                      <div class="col-sm-12">
                        <input type="password" class="form-control" id="retypepass0" name="retypepass0" placeholder="Retype Password" onkeyup="checkPassOther(); return false;"  required/>
                              <span id="confirmMessage0" class="confirmMessage0"></span>


                             <script type="text/javascript">
                                    function checkPassOther(){
                                        var txtpass = document.getElementById('pwtxt0');
                                         var retypepass = document.getElementById('retypepass0');
                                          var errorMsg = document.getElementById('confirmMessage0');

                                            if(txtpass.value == retypepass.value){
                                                retypepass.style.backgroundColor = "#FFFFFF";
                                                errorMsg.style.color = "#000000";
                                                errorMsg.innerHTML = "Password Match!"
                                              }else{
                                                     retypepass.style.backgroundColor = "#ff6666";
                                                      errorMsg.style.color = "#000000";
                                                      errorMsg.innerHTML = "Password did not Match!"
                                              }
                                                }
                                    </script>
                      </div>
                 </div>





                  <div class="form-group">
                      <div class="col-sm-12">
                      <br />
                            <div id="RecaptchaField2"></div>
                            <script src="//www.google.com/recaptcha/api.js?onload=CaptchaCallback&render=explicit" async defer></script>
                  </div>
                      </div>   




   <div class="modal-footer">
   <a id="newMemberTxt" class="pull-left" data-toggle="modal" data-target="#applicantModal" data-dismiss="modal">Already Member ? Login Here. </a>
                         

              
                                  <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                                  <button type="submit" class="btn btn-success" onclick="signUpForm()" >Sign Up</button>  

            
        
        </div>



                </form>
            </div>


 </div>
    </div>
        </div>
           </div>
                </div>













