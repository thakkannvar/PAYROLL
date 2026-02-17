<?php
if(!isset($_SESSION))
{
session_start();
}
$company_name=$_SESSION['COMPANY_NAME'];
include('dbconnection.php');

$user = $_SESSION["status"];

$month1 =  $_SESSION['MONTH'];
$year=$_SESSION['YEAR'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Daily Entry Multiple Attendence</title>

<?include("menubar.php");?>
<script type="text/javascript" src="js/dailyentrynew.js"></script>

</head>
<?
$date = date('d-m-Y');
$todayfirst=date('d-m-Y',strtotime($date));

$todaymonth=date('m',strtotime($date));
$todayyear=date('Y',strtotime($date));
$month=$todaymonth."/".$todayyear;


?>
<body data-spy="scroll" data-target=".bs-docs-sidebar">
<form id='formid' method='POST'>
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Daily Entry Multiple Attendence</h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
<style>
.aclear
{
clear:both;
}
.myclass
{
background-color: #FFFFFF;
margin: 5px;

}
.textcombosmall {
margin-right: 3px;
width: 20px;
}
.textcombosmallnew {
width: 200px;
}

.locateclass
{
/* border-width: 1px;  */
width: 320px;
border-top-left-radius: 5px;
border-top-right-radius: 5px;
border-bottom-left-radius: 5px;
border-bottom-right-radius: 5px;
/*  border:1px ;    */

/* border-style: groove; */

padding: 10px;
/* margin-bottom: 6px;    */
/* opacity: 0.9; */
color: #000;
background-color: #cccccc;
position: absolute;
/* background-color:  #E5E5E5;   */
/*  border-color:#808080;    */
border: 2px solid #006666;

margin-left:350px;
margin-top:-20px;
height: auto;
}
</style>

<div class="marketing">
<div class="hero-unit">
<div class="well">


<input type="hidden" id="todaydatehidden" value='<? echo $todayfirst;?>'>
<input type="hidden" id="modifybit" value='0'>
<input type="hidden" id="todaystatusbitfortimein1" value='0'>
<input type="hidden" id="hiddentimesheet" value='0'>

<div class="row-fluid">
<div class="span12">
<div class='span4'>
<div class="control-group">


</div>
<div class="aclear"></div>

<div class="aclear"></div>

<div class="aclear"></div>
<div class="control-group">



<div class="span4"><label></label></div>
<div class="span2" style="display:none">
<select class="selectcombo" id="timesheet"  onchange="settimesheetvalue();">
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


<style>
input[type="radio"] {
transform: scale(1.5);   /* 1.5 = 150% bigger */
margin-right: 5px;       /* space between button and label */
cursor: pointer;
}
</style>




<div class='span5'>
    

<tr>
<div class="control-group">
<div class="span5">
<div class="row-fluid">




<label>
<input  type="radio" 
value="1" name="active_inactivebit" id="female"
>
Holiday
</label>


<label>


<input  type="radio" value="0" name="active_inactivebit" id="male" onclick='abc()'>
Regular
&nbsp;&nbsp;&nbsp;

</label>
&nbsp;&nbsp;&nbsp;

</div>
</div>
</div>
</tr>
<div class="control-group">
<div class="span3"><label>Today's Date</label></div>
<div class="span2">
<input  type="date" id=todaydate name="todaydate" value="<?php echo date('Y-m-d')?>" onchange='changetimesheet()' disabled='disabled'>
<!-- <a href="javascript:NewCal('todaydate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a> -->
</div>
<div class="control-group">


</div>
</div>







</div>










</div>


</div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</tr>
<tr >
<div id="processBar"></div>

<div style="margin-left: 500px;">
<input type="button" id="sheet" name="sheet"  onclick="setdate();" class="btn btn-primary"  value="Load" style="display:none" />
<input style="margin-left:4px;" type="button" id="scansheet" name="scansheet"  onclick="scandetails();" class="btn btn-primary"  value="Process" disabled />
<input style="margin-left:4px;" type="button" id="savesheet" name="savesheet"  onclick="savedetails();" class="btn btn-primary"  value="Save" disabled/>
<input style="margin-left:4px;" type="button" id="editsheet" name="editsheet" class="btn btn-primary" onclick="window.location.href='dailyentrynew.php';" value="Close"/>


</div>
</tr>

<div class="aclear"></div> <hr />
<div class="row-fluid">
<div class="span12">
<div class="control-group">
<table width="100%" align="center" id='attdntab'  >

</table>

</div>
<div class="aclear"></div>
<div class="aclear"></div>
<!-- 
<div id="btn1" class="btn-toolbar" style="width: 250px;" align="center">

<input type="button" id="save" name="save" class="btn btn-primary" onkeypress="savedetails(event);" value="Save"/>
<input type="button" id="cancel" name="cancel" class="btn btn-primary" onClick="cancel();" value="Cancel"/>

<input type="button" id="return" name="return" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Return"/>
</div> -->

<div class="aclear"></div>
</div>
</div>
<div class="aclear"></div>   <hr />



<input type="hidden" name="rowid" id="rowid" value="">
<input type="hidden" name="wo" id="wo" >

</div>


<div class="aclear"></div>
</div>

</div>
<?include("footer.php");?>
</form>
</body>
</html>
