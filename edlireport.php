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
    <title>EDLI Report</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/edlireport.js"></script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>EDLI Report</h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
        tr:hover
           {
                    background-color:#C4E1FF;
           }
 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">
            <div class="row-fluid">
              <div class="span12">
                            <div class="span4">
                                    <label>
                                         <input  class="span1" type="radio" id="all" name="allselect" checked="true">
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
                        <input  type="text" id="branch"  onfocus="loadbranch('branch','edlireport_dropdown.php?oper=branchdropdown','branchname');">
                            <input type="hidden" id="branchname" value=""/>
                            </div>
                            <div>
                            <i class="icon-search"></i>
                            </div>
                        </div>

                </div>    <div class="aclear"></div>
                <div class="clear">&nbsp;&nbsp;</div>
                <div class="container">  
                    <div class="table-responsive" style="overflow-y:auto; height: 500px;" >  
                         <table id="employee_data" class="table table-striped table-bordered">  
                              <thead>  
                                   <tr>
                                      <th style='text-align: center;font-size: 14px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;border-left: 1px solid;'>SI No.</th>
                                      <th style='text-align: center;font-size: 14px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>EDLI.Gratuity Policy No.</th>
                                      <th style='text-align: center;font-size: 14px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>lic_id.</th>
                                      <th style='text-align: center;font-size: 14px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Name of Employee Address</th>
                                      <th style='text-align: center;font-size: 14px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Present Salary</th>
                                      <th style='text-align: center;font-size: 14px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Emp Id</th>
                                      <th style='text-align: center;font-size: 14px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Date of Birth</th>
                                      <th style='text-align: center;font-size: 14px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Date of Join</th>
                                      <th style='text-align: center;font-size: 14px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Date of Retirement</th>
                                      <th style='text-align: center;font-size: 14px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Remarks</th>
                                   </tr>  
                              </thead> 
                              <tbody id="employeedetails">
                                <?php

                                ?>
                              </tbody>
                         </table>  
                    </div>  
               </div>
            </div>

            <div class="btn-toolbar" style="text-align: center;width:500px;">
                <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewreport();" value="View"/>
                <input type="button" id="griddetails" name="griddetails" class="btn btn-primary" onClick="loaddiv();" value="Load Details"/>
                <input type="button" id="save" name="save" class="btn btn-primary" onClick="savedivdetails(1);" value="Save Details"/>
                <input type="button" id="cancel" name="cancel" class="btn btn-primary" onClick="window.location.href='edlireport.php';" value="Cancel"/>
                <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
            </div>     
            <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
