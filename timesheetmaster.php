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
    <title>Time Sheet Master</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/timesheetmaster.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Time Sheet Master</h5></td>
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

            <div class="row-fluid">
              <div class="span10 offset3">
               <div class='span2'>
               <div class="control-group">
                       <select size="10"  id="selecttimesheet" onchange="setfield(this.value);">
                        <?
                             $row=mysql_query("select * from db_timesheet where CompanyName='$company_name'");
                             while($row1=mysql_fetch_array($row)){
                         ?>
                       <option value="<? echo $row1['TimeSheetName'] ?>"><? echo $row1['TimeSheetName'] ?></option>
                         <? } ?>
                       </select>
              </div>
              </div>

               <div class='span6'>
                   <div class="control-group">
                        <div class="span9"><label>Serial No.</label></div>
                        <div class="span2">
                            <div>
                            <input id="timesheetid" name="timesheetid"  type="text" disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>
                      <div class="control-group">
                        <div class="span9"><label>Time Sheet Name</label></div>
                        <div class="span2">
                            <div>
                            <input id="timesheetname" name="timesheetname"  type="text" disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <script>
function formatTime(input) {
    let value = input.value.replace(/\D/g, ''); // Remove non-numeric characters
    if (value.length > 2) {
        input.value = value.slice(0, 2) + ':' + value.slice(2, 4); // Add colon after two digits
    } else {
        input.value = value; 
    }
}
</script>
                      <div class="control-group">
                        <div class="span9"><label>Time From</label></div>
                        <div class="span2">
                            <div>
                          <input id="timefrom" name="timefrom" type="text" maxlength="5" oninput="formatTime(this)" placeholder="HHMM">



                            </div>
                        </div>
                    </div>
                      <div class="control-group">
                        <div class="span9"><label>Time To</label></div>
                        <div class="span2">
                            <div>
                            <input id="timeto" name="timeto"  type="text" maxlength="5" oninput="formatTime(this)" placeholder="HHMM">
                            </div>
                        </div>
                    </div>

                     <div class="control-group">
                        <div class="span9"><label>Saturday Time From</label></div>
                        <div class="span2">
                            <div>
                          <input id="sattimefrom" name="sattimefrom" type="text" maxlength="5" oninput="formatTime(this)" placeholder="HHMM">



                            </div>
                        </div>
                    </div>
                      <div class="control-group">
                        <div class="span9"><label>Saturday Time To</label></div>
                        <div class="span2">
                            <div>
                            <input id="sattimeto" name="sattimeto"  type="text" maxlength="5" oninput="formatTime(this)" placeholder="HHMM">
                            </div>
                        </div>
                    </div>
                     <div class="aclear"></div>
              </div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center">
               <input type="button" id="new" name="new" class="btn btn-primary" onClick="adddetails();" value="Add New"/>
               <input type="button" id="save" name="save" class="btn" onClick="savedetails();" value="Save" disabled="disabled"/>
               <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editdetails();" value="Edit"/>
               <input type="button" id="cancel" name="cancel" class="btn" onClick="window.location.href='timesheetmaster.php';" value="Cancel" disabled="disabled"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
