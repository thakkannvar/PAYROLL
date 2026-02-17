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
    <title>Pay Slip</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/payslip.js"></script>
               <script>
               function selectfun()
               {
                document.getElementById('emp').disabled=false;
               }
               function allfun()
               {
                 document.getElementById('emp').disabled=true;
               }


               </script>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Pay Slip</h5></div>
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
                                    <div class="span4">
                                    <label>
                                         <input  class="span1" type="radio" checked="checked" id="all" name="allselect" onclick="allfun();">
                                         All
                                    </label>
                                   </div>
                                   <div class="span2">
                                    <label>
                                         <input  class="span1" type="radio" id="selected" name="allselect" onclick="selectfun();">
                                         Selected
                                    </label>
                                   </div>
               <div class="span2">
               <input  type="text" id="emp" disabled="disabled" onclick="load('emp','payslip_ajax_dropdown.php?oper=empdropdown','emphideid');">
               <input type="hidden" id="emphideid" value=0/>
                            <div>
                            <i class="icon-search"></i>
                            </div>
                </div>

                    </div>
                    <div class="aclear"></div>
              </div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width: 220px;">
               <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewreport1();" value="View Old"/>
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
