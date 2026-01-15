                                    <?php
                                            $selectResumeQry="SELECT * FROM samerUserResume WHERE uid='".$_GET['uid']."'";
                                            $result=mysql_query($selectResumeQry);
                                            while($rowResume = mysql_fetch_array($result)){ 
                                                
                                                
                                           
?>
<br /><br /><br />

<div class="container resumemain">
<div class="row">

    <div class="col-md-12 text-center   resumeHeader">
            <br /><br /><br />
        
        <h1><?php echo $rowResume['applicantResumePersonalName']; ?></h1>
                <p class="small contactEmail">
<?php echo $rowResume['applicantResumePersonalContact']; ?> /<?php echo $rowResume['applicantResumePersonalEmail']; ?> <br />
                <?php echo $rowResume['applicantResumePersonalAddress']; ?>
                    
        </p><br />
    </div>
  </div>
    
 <div class="row">  
<div class="col-md-12 text-left   reseumeBodyExprience"><br />
    <h4><span class="glyphicon glyphicon-briefcase"></span> Experience</h4>
        <h6><?php echo $rowResume['applicantResumeWorkPosition']; ?></h6>
<p class="exprience"> 
        <?php echo $rowResume['applicantResumeWorkCompanyName'];?> | <?php echo $rowResume['applicantResumeWorkCountry'];?> | <?php echo $rowResume['applicantResumeWorkState'];?>
<br />
    <?php  echo $rowResume['applicantResumeWorkRole'];?>
    </p>
    
<p class="center-block txtwrkdescription">
    <?php   echo $rowResume['applicantResumeWorkDate']; ?>   -  <?php   echo $rowResume['applicantResumeWorkDate']; ?><br /> 
    <?php  echo $rowResume['applicantResumeWorkExprienceDescription'];  ?>
</p>
</div>
    </div>
    
    
    
<div class="row">     
<div class="col-md-12 text-left   resumeBodyEducation"><br />
        <h4><span class="glyphicon glyphicon-education"></span> EDUCATION</h4>
        <h6><?php echo $rowResume['applicantResumeEducationSchoolname']; ?></h6>
    <br />

    <p class="center-block txtwrkdescription">
 <?php  echo $rowResume['applicantResumeEducationFieldStudy'];?>  | 
 <?php  echo $rowResume['applicantResumeEducationQualification'];?><br />
 <?php   echo $rowResume['applicantResumeEducationGradDate']; ?> <br /> 
 <?php  echo $rowResume['applicantResumeEducationAdditionalinformation'];  ?>
</p>
    </div>
</div>
    
    <div class="row resumeHeader"> 
    

    
    <div class="col-md-12 text-left resumeBodyAbout">    
            <h4>  <span class="glyphicon glyphicon-tasks"></span>  ADDITIONAL INFO</h4>
    <p class="center-block txtwrkdescription">
    <?php  echo $rowResume['applicantResumeAdditionalInfo'];?>
    </p>
        <br/><br/>
    <br /> 
    </div>
</div>
    
    
    
    
<div class="row"> 
        <h4>&nbsp;&nbsp;&nbsp;<span class="glyphicon glyphicon-user"></span>  ABOUT ME</h4>
    <div class="col-md-3 text-left   resumeBodyAbout"><br />   
        <h7>Date of Birth</h7> <br /><br />
        <h7>Age</h7> <br /><br />
        <h7>Nationality</h7><br /> 
            <br />  
    </div>
    
    
<div class="col-md-6 text-left resumeBodyAbout"><br />              
        <?php  echo $rowResume['applicantResumePersonalBirthDate'];?><br/><br/>
        <?php  echo $rowResume['applicantResumePersonalAge'];?><br/><br/>
        <?php  echo $rowResume['applicantResumePersonalNationality'];?>
    
    <br /> 
    </div>
</div>
    </div>

    
    <?php } ?>
    
