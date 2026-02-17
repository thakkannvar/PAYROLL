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
    <title>OT Statement</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/otstatement.js"></script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>OT Statement</h5></div>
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
                                    <!--<div class="span5">
                                    <label>
                                         <input  class="span1" type="radio" id="pmt" name="allselect">
                                         PMT
                                    </label>
                                   </div>
                                   <div class="span2">
                                    <label>
                                         <input  class="span1" type="radio" id="tmp" name="allselect">
                                         TMP
                                    </label>
                                   </div>-->
                    </div>
                    <div class="aclear"></div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width:180px;">
               <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewreport();" value="View"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
