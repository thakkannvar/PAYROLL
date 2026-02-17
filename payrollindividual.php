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
    <title>Individual Income Tax Report</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/payrollindividual.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Individual Income Tax Report</h5></div>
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
                <div class="span5"><label>Select Employee</label></div>
                <div class="span5">
                       <select size="6"  id="selectcompanyname">
                        <?
                             $row=mysql_query("select * from db_employeemaster where CompanyName='$company_name' and Status='$user' order by Name");
                             while($row1=mysql_fetch_array($row)){
                         ?>
                       <option value="<? echo $row1['id'] ?>"><? echo $row1['Name'] ?>--<? echo $row1['id'] ?></option>
                         <? } ?>
                       </select>

                </div>
                <div class="aclear"></div>

                </div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width: 170px;">
               <input type="button" id="preview" name="preview" class="btn btn-primary" onClick="editdetails();" value="Preview"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
