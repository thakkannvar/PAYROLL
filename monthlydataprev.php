<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payroll Manager</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/monthlydataprev.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Payroll Manager</h5></div>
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
              <div class="span9 offset2">
               <div class='span5'><label>Select Permanent (P) or Temporary (T) - </label></div>

               <div class='span1'>
                      <div class="control-group">
                      <div class='span2'></div>
                        <div class="span2">
                            <div>
                            <input id="pertemp" name="pertemp"  type="text" class="textcombo-medium">
                            </div>
                        </div>
                    </div>
                     <div class="aclear"></div>
              </div>
            </div>
        </div>
        <div class="aclear"></div>

        </div>
                <div class="btn-toolbar" style="text-align: center;width: 160px;">
               <input type="button" id="setmonthdata" name="setmonthdata" class="btn btn-primary" onClick="setmonthdata();" value="Ok"/>
               <input type="button" id="cancel" name="cancel" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Cancel"/>
                </div>
                <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
