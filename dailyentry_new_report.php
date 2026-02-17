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
    <title>Attendance Approve</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/dailyentry_new_report.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Attendance Approve</h5></td>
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
              <div class="span12">
               <div class='span4'>
                   <div class="control-group">
                       

                    </div>
                    <div class="aclear"></div>
                
                    <div class="aclear"></div>
                  
                    <div class="aclear"></div>
                   <div class="control-group">



                                  <div class="span4"><label>Time Sheet</label></div>
                                  <div class="span2">
                                        <select class="selectcombo" id="timesheet" >
                                        <option id="timesheetoption" value="<?echo $TimeSheet;?>"><?echo $TimeSheet;?></option> 
                                      <?
                   $query = mysql_query("select * from payroll$year.db_timesheet WHERE CompanyName='$company_name' and TimeSheetName !='$TimeSheet' order by TimeSheetName");

                                                while($row2=mysql_fetch_array($query)){   ?>

                                        <option value="<? echo $row2['TimeSheetName'] ?>"><? echo $row2['TimeSheetName'] ?></option>
                                        <? } ?>

                                        </select>
                                  </div>




                                  <div class="aclear"></div>
         
            </div> 
    
                 
    
              </div>


        


               <div class='span5'>
                   <div class="control-group">
                        <div class="span3"><label>Today's Date</label></div>
                       <div class="span2">
                        <input  type="date" id=todaydate name="todaydate" value="<?php echo date('Y-m-d')?>">
                        <!-- <a href="javascript:NewCal('todaydate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a> -->
                       </div>
                         <div class="control-group">

            
           </div>
                    </div>

                 
                   
                   
                 
                
                    
              </div>
        <div class="aclear"></div>


           
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width: 160px;" id="btn1">
               <input type="button" id="setdate" name="setdate" class="btn btn-primary" onClick="setdate();" value="Display"/>
               <input type="button" id="cancel" name="cancel" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Cancel"/>
                </div>
                           <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
<?
$oper=$_REQUEST['oper'];
    if($oper=='savedetails')
    {
      $todaydate=$_REQUEST['todaydate'];
      $month=$_REQUEST['month'];
      $timesheet=$_REQUEST['timesheet'];
       $upquery=mysql_query("update db_lockattandance set approve_bit='2' where Today_Date='$todaydate' and Month='$month' and TimeSheet='$timesheet'");
       if($upquery)
       {
        ?>
        <script type="text/javascript">
          alert("Updated Successfully...!");
          window.close();
        </script>
        <?
       }
       else
       {
        {
        ?>
        <script type="text/javascript">
          alert("Not Updated...!");
          window.close();
        </script>
        <?
       }
       }
    }

?>