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
    <title>Wage For 15 Days</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/bankmaster.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Wage For 15 Days For - <?echo $month;?> / <?echo $year;?></h5></div>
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
              <div class="span8">
               <div class="span6"><label>Select Option</label></div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center">
               <input type="button" id="permanent" name="permanent" class="btn btn-primary" onClick="adddetails();" value="View"/>
               <!--<input type="button" id="permanent" name="permanent" class="btn btn-primary" onClick="adddetails();" value="Permanent"/>
               <input type="button" id="temporary" name="temporary" class="btn btn-primary" onClick="editdetails();" value="Temporary"/>-->
               <input type="button" id="branch" name="branch" class="btn btn-primary" onClick="window.location.href='bankmaster.php';" value="Branch"/>
               <input type="button" id="return" name="return" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Return"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
