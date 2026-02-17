<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
?>

<html>
<head>
    <title>Employee Settlement Report</title>
    <?include("menubar.php");?>
<script type="text/javascript" src="js/emp_set_repo.js"></script>

</head>

<body >
<div class="container">
<div class="well well-small"><h5>Employee Settlement Report</h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">
            <div class="row-fluid">
              <div class="span12">
               <div class='span12'>
                   <div class="control-group">
                   <div class="span4"><label>Select Employee</label></div>
                     <div class="span2">
                     <input  type="text" id="emp"  onfocus="load('emp','emp_set_repo_ajax.php?flag=empdropdown','emphideid');">
                     <input type="hidden" id="emphideid" value=0 >
                      </div>

                    </div>
                     <div class="control-group">
                   <div class="span2"><label>Remarks</label></div>
                     <div class="span2">
                     <input  type="text" id="remark"  >
                  </div>

                    </div>
                    <div class="aclear"></div>
              </div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width: 220px;">
               <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewreport1();" value="View"/>
               <input type="button" id="save" name="save" class="btn btn-primary" onClick="saveremark();" value="Save"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
