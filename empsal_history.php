<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        $status = $_SESSION["status"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Employee Salary History</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/empsal_history.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">

<div class="container">
<div class="well well-small"><h5>Employee Salary History</h5><h5 style="float:right;"><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">
        <div class="aclear"></div>
            <div class="row-fluid">

               <div class="col-md-6">
                <div class="span5" style="margin-left: -100px;"><p style="">Select Employee :</p></div>
                <div class="span5" style="margin-left: -100px;">
                 <input type="text" id='locateid1' name='locateid1' onfocus="getsubcode('locateid1','empsal_history_ajax.php?oper=getsubcode','selectemp');" onkeydown="focustolocate(event);" style="width:280px;" />
                    <div class="control-group" id='locatesearchid' name='locatesearchid' onkeypress="focustopreview(event);">
                      <select size="6"  id="selectemp" name="selectemp" style="width:300px;">
                        <?
                             $row=mysql_query("select * from db_employeemaster where CompanyName='$company_name' and Status='$status' order by Name asc");
                             while($row1=mysql_fetch_array($row)){
                         ?>
                       <option value="<? echo $row1['id'] ?>" ><? echo $row1['Name'] ?>--<? echo $row1['id'] ?></option>
                         <? } ?>
                       </select>

                </div>
                <div class="aclear"></div>

                </div>
            </div>
            <div class="col-md-6">
            <p style="float: left;">All :&nbsp;&nbsp; </p><input type="checkbox" style="margin-top: 5px;" id="allemp" name="allemp"  />
            </div>

        <div class="aclear"></div>
        </div>
          <br />
         <div class="btn-toolbar" style="text-align: center;width: 170px;">
           <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewhistory();"  value="View"/>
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
