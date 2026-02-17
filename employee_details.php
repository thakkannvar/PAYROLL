<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        $user = $_SESSION["status"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Employee Details</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/employee_details.js"></script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Employee Details Report</h5></div>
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
                            <div class="span4">
                                    <label>
                                         <input  class="span1" type="radio" id="all" name="allselect">
                                         All
                                    </label>
                                   </div>
                                   <div class="span2">
                                    <label>
                                         <input  class="span1" type="radio" id="branchwise" name="allselect">
                                         Branch
                                    </label>
                                   </div>
                                   <div class="span2"><div>
                        <input  type="text" id="branch"  onfocus="loadbranch('branch','employee_details_repajax.php?oper=branchdropdown','branchname');">
 <input type="hidden" id="branchname" value=0/>
                            </div>
                            <div>
                            <i class="icon-search" style="margin-left: 1px;"></i>
                            </div>
                        </div>

            </div>    <div class="aclear"></div>
        </div>

        </div>

                <div class="btn-toolbar" style="text-align: center;width:150px;">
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
