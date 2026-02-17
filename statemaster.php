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
    <title>State Master</title>

    <?include("menubar.php");?>
     <?php include('dbconnection.php'); ?>
<script type="text/javascript" src="js/statemaster.js"></script>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>State Master</h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
 <style>
        .aclear
        {
           clear:both;
        }
 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">

             <input type="hidden" id="modifybit" value='0'>

            <div class="row-fluid" id="login1">
              <div class="span10 offset3">
               <div class='span2'>
               <div class="control-group">
                       <select size="10"  id="selectstate" onchange="setfield(this.value);">
                        <?
                             $row=mysql_query("select * from payroll$year.db_statemaster");
                             while($row1=mysql_fetch_array($row)){
                         ?>
                       <option value="<? echo $row1['statename'] ?>"><? echo $row1['statename'] ?></option>
                         <? } ?>
                       </select>
              </div>
              </div>

               <div class='span6'>
                   <div class="control-group">
                        <div class="span8"><label>State ID</label></div>
                        <div class="span2">
                            <div>
                            <input id="stateid" name="stateid"  type="text" disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>
                      <div class="control-group">
                        <div class="span8"><label>State Name</label></div>
                        <div class="span2">
                            <div>
                            <input id="statename" name="statename"  type="text" disabled="disabled">
                            </div>
                        </div>
                    </div>
              </div>
            </div>
        </div>
          <div class="aclear"></div>
        </div>

                <div class="btn-toolbar">
               <input type="button" id="new" name="new" class="btn btn-primary" onClick="adddetails();" value="Add New"/>
               <input type="button" id="save" name="save" class="btn" onClick="savedetails();" value="Save" disabled="disabled"/>
               <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editdetails();" value="Edit"/>
               <input type="button" id="cancel" name="cancel" class="btn" onClick="window.location.href='statemaster.php';" value="Cancel" disabled="disabled"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>          <div class="aclear"></div>
        </div>


        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
