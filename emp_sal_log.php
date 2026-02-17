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
    <title>Employee Salary Log</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/emp_sal_log.js"></script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Employee Salary Log</h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
 </style>
        <form id="form1" method="post">
        <div class="marketing">
        <div class="hero-unit">
        <div class="well">
            <div class="row-fluid">
            <span style="font-size: 12px;"><input  class="span1" type="radio" id="oldsalary" name="salary" value="oldsalary">OLD SALARY<span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <span style="font-size: 12px;"><input  class="span1" type="radio" id="newsalary" name="salary" value="newsalary" checked>NEW SALARY<span>
            </div>
            <div class="row-fluid">

              <div class="span12">
                            <div class="span4">
                              <!--<label>
                                    <input  class="span1" type="radio" id="allbranch" name="branchname">
                                     All
                              </label>-->
                            </div>
                            <div class="span2" style="">
                             <label>
                                     <!--<input  class="span1" type="radio" id="branch_r" name="branchname">   -->
                                     Branch Name
                               </label>
                            </div>
                           <div class="span2" style=""><div>
                                     <input  type="text" id="branch" name="branch"  onfocus="load('branch','employee_salrepajax.php?oper=branchname','branch');">
                            </div>
                            <div>
                            <i class="icon-search" style="margin-left: 1px;"></i>
                            </div>
                           </div>

            </div>    <div class="aclear"></div>
        </div>
        <div class="row-fluid">

              <div class="span12">
                            <div class="span4">
                              <label>
                                    <input  class="span1" type="radio" id="alldesg" name="designation">
                                     All
                              </label>
                            </div>
                            <div class="span2">
                               <label>
                                     <input  class="span1" type="radio" id="design" name="designation">
                                     Designation
                               </label>
                            </div>
                           <div class="span2"><div>
                                  <input  type="text" id="designationname" name="designationname"  onfocus="load('designationname','employee_salrepajax.php?oper=designation','designationname');">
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
        </form>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
