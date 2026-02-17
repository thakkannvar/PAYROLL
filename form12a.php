<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Form 12A</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/proftaxreport.js"></script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Form 12A</h5></div>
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
                   <div class="control-group">
                       <div class="span5"><label>Remitance Date</label></div>
                       <div class="span2">
                        <input  type="text" id=remitance>
                        <a href="javascript:NewCal('remitance','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a>
                       </div>
                       <div class="aclear"></div>
                    </div>
                    <div class="aclear"></div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width:135px;">
                <input type="button" id="view" name="view" class="btn btn-primary" onClick='window.open("form12a_ajax.php");' value="View"/>
                <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
