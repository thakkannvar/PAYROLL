<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payroll Manager</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/dailyentryprev.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Payroll Manager</h5></td>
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

            <div class="row-fluid" id="screen1">
              <div class="span9 offset2">
               <div class='span4'><label>DATE </label></div>

               <div class='span1'>
                      <div class="control-group">
                      <div class='span2'></div>
                        <div class="span2">
                            <div>
                           <!-- <input id="datemonth" name="datemonth"  type="text">     -->
                        <input  type="date" id="datemonth"  value="<?php echo date('Y-m-d')?>">
                       
                            </div>
                        </div>
                    </div>
                     <div class="aclear"></div>
              </div>
            </div>
        </div>
        <div class="aclear"></div>


            <div class="row-fluid" id="screen2" style="display: none">
              <div class="span9 offset2">
               <div class='span5'><label>Daily Attendance Update</label></div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width: 160px;" id="btn1">
               <input type="button" id="setdate" name="setdate" class="btn btn-primary" onClick="showReport()"  value="Ok"/>
               <!-- onClick=`` -->
               <input type="button" id="cancel" name="cancel" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Cancel"/>
                </div>
                <div class="btn-toolbar" id="btn2" style="display: none">
                      <div id="new" class="btn btn-primary" onclick="updatetable();">Update</div>
                      <div id="close" class="btn btn-primary" onclick="window.location.href='leavedetailsstscr.php';">Close</div>
                </div>             <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        <script type="text/javascript">
          function showReport(){
            var d1=document.getElementById('datemonth').value; 
            window.location.href='leavedetailsreport.php?seldt='+d1;
          }
        </script>
        </html>
