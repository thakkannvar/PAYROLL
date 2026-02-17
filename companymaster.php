<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
?>
<!DOCTYPE html>
<?
	if((isset($_SESSION["username"])) && $_SESSION["username"]!="")
{   ?>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Company Master</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
       <?include("menubar.php");?>

<body data-spy="scroll" data-target=".bs-docs-sidebar">

<div class="container">

<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Company Master</h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
<style>
    .aclear {
        clear: both;
    }
     .popup
        {
          	position:absolute;
           	/*background-color: #ffffff;  */
            border: 1px solid #ccc;
           /* border: 1px solid rgba(0, 0, 0, 0.2);   */
            background-color:#F0F0F0;
          	padding:2px;
          	color:#0568A1;
          	text-decoration:none;
          	font-size:10px;
          	width: 200px;
          	overflow: auto;
          	text-align:center;
        }


</style>
 <input type="hidden" name="modflag" id="modflag" value="0"/>
 <input type="hidden" name="flag" id="flag" value="0"/>


<div class="marketing">
<div class="hero-unit">
<div class="well">
   <input type="hidden" id="modifyclkbit" value='0'>
 <input type="hidden" id="deleteclkbit" value='0'>
<div class="aclear"></div>
<div class="row-fluid">
    <div class="span12">
        <div class="span6">
            <div class="control-group">
                <div class="span5"><label>Category</label></div>
                <div class="span5">
                       <select size="12"  id="selectcompanyname" onchange="setfield(this.value);">
                        <?
                             $row=mysql_query("select * from db_companymaster where companyname like '$company_name%'");
                             while($row1=mysql_fetch_array($row)){
                         ?>
                       <option value="<? echo $row1['companyname'] ?>"><? echo $row1['companyname'] ?></option>
                         <? } ?>
                       </select>

                </div>
                <div class="aclear"></div>
            </div>
        </div>
        <div class="span6 ">
                   <div class="control-group">
                    <div class="span3"><label>Company Name</label></div>
                    <div class="span5">
                    <input type="text" name='compname' id='compname' onclick="activate();" style="width: 250px;" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>
                    <div class="control-group">
                    <div class="span3"><label>Occupier</label></div>
                    <div class="span5">
                    <input type="text" name='occupier' id='occupier' onclick="activate();" style="width: 250px;" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>
                    <div class="control-group">
                    <div class="span3"><label>Manager</label></div>
                    <div class="span5">
                    <input type="text" name='manager' id='manager' onclick="activate();" style="width: 250px;" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span3"><label>Address</label></div>
                    <div class="span5">
                     <input type="text" name='address' id='address' onclick="activate();" style="width: 250px;" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span3"><label>Short Name</label></div>
                    <div class="span5">
                    <input type="text" name='shortname' id='shortname' onclick="activate();" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span3"><label>City</label></div>
                    <div class="span5">
                    <input type="text" name='city' id='city' onclick="activate();" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span3"><label>State</label></div>
                    <div class="span5">
                     <input id="state" type="text" disabled="disabled" onclick="load('state','companymaster_ajax.php?oper=dropdown','grpid')" autocomplete="off">
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span3"><label>Phone No.</label></div>
                    <div class="span5">
                    <input type="text" name='phoneno' id='phoneno' onclick="activate();" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span3"><label>KST No.</label></div>
                    <div class="span5">
                    <input type="text" name='kstno' id='kstno' onclick="activate();" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span3"><label>CST</label></div>
                    <div class="span5">
                    <input type="text" name='cst' id='cst' onclick="activate();" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span3"><label>PF No.</label></div>
                    <div class="span5">
                    <input type="text" name='pfno' id='pfno' onclick="activate();" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span3"><label>ESI No.</label></div>
                    <div class="span5">
                    <input type="text" name='esino' id='esino' onclick="activate();" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span3"><label>Prof Tax No.</label></div>
                    <div class="span5">
                    <input type="text" name='proftaxno' id='proftaxno' onclick="activate();" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span3"><label>Password</label></div>
                    <div class="span5">
                    <input type="password" name='password' id='password' onclick="activate();" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>
        </div>
    </div>
</div>
<div class="aclear"></div>

</div>
                <div class="btn-toolbar">
               <input type="button" id="addnew" name="addnew" class="btn btn-primary" onClick="addnew();" value="New"/>
               <input type="button" id="save" name="save" class="btn" onClick="savedetails();" value="Save" disabled="disabled"/>
               <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editdetails();" value="Edit"/>
               <input type="button" id="cancel" name="cancel" class="btn" onClick="window.location.href='companymaster.php';" value="Cancel" disabled="disabled"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
               </div>   <div class="aclear"></div>

</div>
</div>

  <?include("footer.php");?>
</div>


<!-- Analytics
================================================== -->
    <script type="text/javascript" src="js/companymaster.js"></script>
</body>
</html> <?
}
else
{   ?>
      <script> window.location.href='index.php';    </script>

      <?
}
  ?>

