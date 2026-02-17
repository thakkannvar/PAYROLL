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
    <title>ESI Detail - Individually</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/proftaxreport.js"></script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>ESI Detail - Individually</h5></div>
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
                       <select size="6"  id="selectcompanyname" onchange="setfield(this.value);">
                        <?
                             $row=mysql_query("select * from db_employeemaster where Status='$user'");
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

                <div class="btn-toolbar" style="text-align: center;width:160px;">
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
