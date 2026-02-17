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
    <title>Form 6A</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/form6a.js"></script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Form 6A</h5></div>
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
                       <div class="span5"><label>As On Date</label></div>
                       <div class="span2">
                        <input  type="text" id=asondate value="<? echo date('d-M-Y');?>">
                        <a href="javascript:NewCal('asondate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a>
                       </div>
                       <div class="aclear"></div>
                    </div>
                    <div class="aclear"></div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width:180px;">
               <input type="button" id="preview" name="preview" class="btn btn-primary" onClick="viewreport();" value="Preview"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
