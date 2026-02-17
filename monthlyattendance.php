<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        //echo $_SESSION["username"];
        include('dbconnection.php');
?>
<!DOCTYPE html>
<?
function getDays($year){
        $month=$_SESSION['MONTH'];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

    return $num_of_days;
}
$num_of_days = getDays($year);
//print_r($num_of_days);




if((isset($_SESSION["username"])) && $_SESSION["username"]!="")
{

?>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Monthly Attendance</title>

    <?include("menubar.php");?>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar" onload="nextrecord('top');">



<div class="container">

<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Monthly Attendance</h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
 <style>
        .aclear
        {
           clear:both;
        }
.textcombosmall {
    margin-right: 3px;
    width: 30px;
}
        .bor1
        {
               /* border-width: 1px;  */
              width: 220px;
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

              margin-left:80px;
              margin-top:-40px;
              height: auto;
        }
        .locateclass
        {
               /* border-width: 1px;  */
              width: 350px;
              border-top-left-radius: 5px;
              border-top-right-radius: 5px;
              border-bottom-left-radius: 5px;
              border-bottom-right-radius: 5px;
                    /*  border:1px ;    */

                     /* border-style: groove; */

              padding: 10px;
              padding-top: 0px;
                     /* margin-bottom: 6px;    */
             /* opacity: 0.9; */
              color: #000;
              background-color: #E8E8E8;
              position: absolute;
                    /* background-color:  #E5E5E5;   */
                  /*  border-color:#808080;    */
              border: 2px solid #006666;
              margin-left:520px;
              margin-top:-10px;
              height: auto;

        }
.selectcombosmall {
    padding-right: 0;
    width: 65px;
}
 </style>
 <form method="get" action='monthlyattendance_save.php' id="formid">
<div class="marketing">
<div class="hero-unit">
<div class="well">

     <input type="hidden" id="month" value="<?echo $month; ?>">
     <input type="hidden" id="year" value="<?echo $year; ?>">
     <input type="hidden" id="numofdays" name="numofdays" value="<?echo $num_of_days; ?>">
     <input type="hidden" id="modifybit" name="modifybit" value="0">
     <input type="hidden" id="emphiddenid" value="<?php echo $row2['id'] ?>" >
 <?php
function isWednesday($day, $month, $year)
{
    if (date('w', $date = mktime(0,0,0,$month,$day,$year)) == 0) {
        return $date;
    }
    return false;
}
function getWednesdays($month, $year)
{
    for ($day=1; $day<=7; $day++) {
        if ($date = isWednesday($day, $month, $year)) {
            break;
        }
    }
    $wednesdays = array();

    while (date('m',$date) == $month) {
        $wednesdays[] = $date;
        $day += 7;
        $date = isWednesday($day, $month, $year);
    }
    return $wednesdays;
}
         $month=$_SESSION['MONTH'];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);


        //$dayfull= date('l',$date2);
        //echo $dayfull;

foreach (getWednesdays($month_in_num, $year) as $date) {
    //echo date("d\n", $date);
}
$sund=getWednesdays($month_in_num, $year);


//to fetch first record on load of page
        $date21 = strtotime ($month);
        $month_in_num=$date21;
        $month_in_num=date("m", $month_in_num);
        $monthsql=$month_in_num."/".$year;


//take parameters from monthlyattnsave page
              $savebit=0;
              $idsave=$_REQUEST['idsave'];
              $monthsqlsave=$_REQUEST['monthsqlsave'];
              $savebit=$_REQUEST['savebit'];
?>
 <div class="locateclass" id='adjustleave' style='display:none;margin-top: 10px;' onkeypress="adjustleave_close();"></div>
<div class="row-fluid">
               <div class="span12">
                <div  class="span6">
                     <div class="control-group">
                        <div class="span3"><label></label></div>
                        <div class="span9">
                        <table border="1px;" style="width: 434px;background-color: #ffffff;">
                         <tr>
                             <th width="15%;">Days</th> <th width="20%;">Status</th> <th width="15%;">OT</th> <th width="15%;">LT(D)</th> <th width="15%;">LT(S)</th> <th width="20%;">O.S</th> </tr>
                        </table>
             <div  id="abc" style="width: 434px;height: 440px;overflow: hidden; ">

         <table border="1px;" style="width: 434px;background-color: #ffffff;" scrollbars="yes">


                            <?
       if($savebit == 0) //for normal load
       {
         //echo "select * from db_employeemaster where Attendence_Type='MONTHLY' and CompanyName='$company_name' and Status='$user' order by id";
       $sqlrun=mysql_query("select * from db_employeemaster where Attendence_Type='MONTHLY' and CompanyName='$company_name' and Status='$user' order by id");
       $runrow=mysql_fetch_array($sqlrun);
       $id=$runrow['id'];
       //$BranchName=$runrow['BranchName'];
       $Name=$runrow['Name'];
       $Status=$runrow['Status'];
       $WeeklyOff=$runrow['WeeklyOff'];
       $BalanceCL=$runrow['BalanceCL'];
       /*$BalancePL=$runrow['BalancePL']; */
       $BalanceML=$runrow['BalanceML'];


       $OpeningPL=$runrow['OpeningPL'];
       $OpeningCL=$runrow['OpeningCL'];
       $CreditPL=$runrow['CreditPL'];
       $CreditCL=$runrow['CreditCL'];
       $EnjoyedPL=$runrow['EnjoyedPL'];

       //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE

       $BalancePL=$OpeningPL + $CreditPL -$EnjoyedPL;

       $sql212=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  payroll$year.monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row212=mysql_fetch_array($sql212);
       $EnjoyedCL=$row212['EnjoyedCL'];
        $BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;
       }
       else //from save page
       {
       $sqlrun=mysql_query("select * from db_employeemaster where Attendence_Type='MONTHLY' and CompanyName='$company_name' and id='$idsave' and Status='$user'");
       $runrow=mysql_fetch_array($sqlrun);
       $id=$runrow['id'];
       $BranchName=$runrow['BranchName'];
       $Name=$runrow['Name'];
       $Status=$runrow['Status'];
       $WeeklyOff=$runrow['WeeklyOff'];
       $BalanceCL=$runrow['BalanceCL'];
       $BalancePL=$runrow['BalancePL'];
       $BalanceML=$runrow['BalanceML'];

       $OpeningPL=$runrow['OpeningPL'];
       $CreditPL=$runrow['CreditPL'];
       $EnjoyedPL=$runrow['EnjoyedPL'];
       $OpeningCL=$runrow['OpeningCL'];
       $CreditCL=$runrow['CreditCL'];

       //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE
       $BalancePL=$OpeningPL + $CreditPL -$EnjoyedPL;

       $sql212=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  payroll$year.monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row212=mysql_fetch_array($sql212);
       $EnjoyedCL=$row212['EnjoyedCL'];
        $BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;
       }



  //////monthlyatten data if already present//////////////////////////////////////////
      //echo "select * from db_monthlyattendance where Month='$monthsql' and ID ='$id' ORDER BY date1,ID limit 0,$numofdays";
             $sql3=mysql_query("select * from db_monthlyattendance where Month='$monthsql' and ID ='$id' ORDER BY date1,ID");
       $num1=mysql_num_rows($sql3);
       if($num1 > 0)
       {        $i=1;
            ?>

            <?php
                while($row1=mysql_fetch_array($sql3))
                {
                $status=$row1['status'];
                $OT=$row1['OT'];
                $LT_Double=$row1['LT_Double'];
                $LT_Single=$row1['LT_Single'];
                $Other_Status=$row1['Other_Status'];

?>

                  <tr>
                            <td width="15%;" id="day_<? echo $i;?>"><? echo $i;?></td>


            <td width="20%;">
                            <div id="statustext<? echo $i;?>">
                                 <input  type="text" name="status_<? echo $i;?>" id="status_<? echo $i;?>" class="textcombo-medium" value="<?echo $status; ?>" readonly="readonly" onkeypress="changetextbox(<? echo $i;?>,event);" onkeydown="enterdata(<? echo $i;?>,event)" autocomplete="off">
                            </div>
                                    <div style='display:none' id="statusselectnew<? echo $i;?>">
<select class="selectcombosmall" id="statusnew_<? echo $i;?>"  name="statusnew_<? echo $i;?>" onkeypress="assigntextnew(<? echo $i;?>,event);">
                                               <option value="-1">Select</option>
                                               <option value="Present">Present</option>
                                               <option value="Absent">Absent</option>
                                               <option value="UPL">UPL</option>
                                               <option value="PL">PL</option>
                                               <option value="TOUR">TOUR</option>
                                               <option value="Half-Day">Half-Day</option>
                                               <option value="AdjWork">AdjWork</option>
                                               <option value="AdjLeave">AdjLeave</option>
                                               <option value="Holiday">Holiday</option>
                                               <option value="CL">CL</option>
                                               <option value="ML">ML</option>
                                               <option value="W.O.">W.O.</option>
                                           </select>
                                   </div>
            <div  style='display:none' id="statusselect<? echo $i;?>">
            <select class="selectcombosmall" id="statust_<? echo $i;?>"  name="statust_<? echo $i;?>" onkeypress="assigntext(<? echo $i;?>,event)">
            <option value="-1">Select</option>
            <option value="AdjWork">AdjWork</option>
            <option value="Present">Present</option>
            <option value="W.O.">W.O.</option>
            <option value="Absent">Absent</option>
              <option value="PL">PL</option>
            </select>
            </div>

            <div  style='display:none' id="statusholiday<? echo $i;?>">
            <select class="selectcombosmall" id="statushol_<? echo $i;?>"  name="statushol_<? echo $i;?>" onkeypress="assigntextholiday(<? echo $i;?>,event)">
            <option value="-1">Select</option>
            <option value="hol">Hol.</option>
            <option value="Absent">Absent</option>
            </select>
            </div>
            </td>


<td width="15%;"><input type="text" id="ot_<? echo $i;?>" value="<?echo $OT; ?>" name="ot_<? echo $i;?>" onkeypress="moveonot(<? echo $i;?>,event);" class="textcombo-medium" readonly="readonly"  autocomplete="off"/></td>


<td width="15%;"><input type="text" id="ltd_<? echo $i;?>" name="ltd_<? echo $i;?>" value="<?echo $LT_Double; ?>" onkeypress="moveonltd(<? echo $i;?>,event);" class="textcombo-medium" readonly="readonly" autocomplete="off"/></td>


<td width="15%;"><input type="text" id="lts_<? echo $i;?>" name="lts_<? echo $i;?>" value="<?echo $LT_Single; ?>" onkeypress="moveonlts(<? echo $i;?>,event);" class="textcombo-medium" readonly="readonly" autocomplete="off"/></td>

<td width="20%;">
      <div id="otherstatustext<? echo $i;?>">
      <input  type="text" id="oswo_<? echo $i;?>" name="oswo_<? echo $i;?>" class="textcombo-medium" readonly="readonly" value="<?echo $Other_Status; ?>" onkeypress="changetextother(<? echo $i;?>,event);" autocomplete="off">
      </div>

      <div  style='display:none' id="otherstatusselect<? echo $i;?>">
       <select class="selectcombosmall" id="otherstatus_<? echo $i;?>"  name="otherstatus_<? echo $i;?>" onkeypress="assignothertext(<? echo $i;?>,event)">
       <option value="-1">Select</option>
       <option value="AdjWork">AdjWork</option>
       <option value="Present">Present</option>
       <option value="W.O.">W.O.</option>
       <option value="Absent">Absent</option>
     <option value="PL">PL</option>
       </select>
       </div>

      <div  style='display:none' id="otherstatushalfday<? echo $i;?>">
       <select class="selectcombosmall" id="otherstatushalf_<? echo $i;?>"  name="otherstatushalf_<? echo $i;?>" onkeypress="assignothertexthalfday(<? echo $i;?>,event)">
       <option value="-1">Select</option>
       <option value="H-UPL">H-UPL</option>
       <option value="H-PL">H-PL</option>
       <option value="H-CL">H-CL</option>
       <option value="H-ML">H-ML</option>
       </select>
       </div>
</td>
                </tr>       <?
                                $i++;
                             }

                            ?></table>
                           <!-- </div>   -->
<?
        }/////end of monthlyattn data/////////////////////////////////////
       else   //for first time display of record
       {
         ?>

         <?
       for($i=1;$i<=$num_of_days;$i++)
       {
                $ilength=strlen($i);
                if($ilength == "1")
                {
                    $iextended="0".$i;
                }
                else
                {
                    $iextended=$i;
                }

             $sql0=mysql_query("select * from db_holidaymaster where Companyname='$company_name' and Holiday='$year.-.$month_in_num.-.$iextended'");
             $row0=mysql_num_rows($sql0);
             if ($row0>0)
             {
              //$str="HOL.";
              $str="Holiday";
             }

            $jd=cal_to_jd(CAL_GREGORIAN,$month_in_num,$i,$year);
            $dayofweek=(jddayofweek($jd,1));
                  if($str=='')
                  {

                  }

                  else if($dayofweek=="Sunday" && $WeeklyOff=="SUNDAY")
                  {
                    $str="W.O.";
                  }
                  else if($dayofweek=="Monday" && $WeeklyOff=="MONDAY")
                  {
                    $str='W.O.';
                  }
                  else if($dayofweek=="Tuesday" && $WeeklyOff=="TUESDAY")
                  {
                    $str='W.O.';
                  }
                  else if($dayofweek=="Wednesday" && $WeeklyOff=="WEDNESDAY")
                  {
                    $str='W.O.';
                  }
                  else if($dayofweek=="Thursday" && $WeeklyOff=="THURSDAY")
                  {
                    $str='W.O.';
                  }
                  else if($dayofweek=="Friday" && $WeeklyOff=="FRIDAY")
                  {
                    $str='W.O.';
                  }
                  else if($dayofweek=="Saturday" && $WeeklyOff=="SATURDAY")
                  {
                    $str='W.O.';
                  }

                   ?>
                  <tr>
                            <td width="15%;" id="day_<? echo $i;?>"><? echo $i;?></td>


            <td width="20%;">
                            <div id="statustext<? echo $i;?>">
                                 <input  type="text" name="status_<? echo $i;?>" id="status_<? echo $i;?>" class="textcombo-medium" value="<?echo $str; ?>" readonly="readonly" onkeypress="changetextbox(<? echo $i;?>,event);" onkeydown="enterdata(<? echo $i;?>,event)" autocomplete="off">
                            </div>
                                    <div style='display:none' id="statusselectnew<? echo $i;?>">
<select class="selectcombosmall" id="statusnew_<? echo $i;?>"  name="statusnew_<? echo $i;?>"  onkeypress="assigntextnew(<? echo $i;?>,event);">
                                               <option value="-1">Select</option>
                                               <option value="Present">Present</option>
                                               <option value="Absent">Absent</option>
                                               <option value="UPL">UPL</option>
                                               <option value="PL">PL</option>
                                               <option value="TOUR">TOUR</option>
                                               <option value="Half-Day">Half-Day</option>
                                               <option value="AdjWork">AdjWork</option>
                                               <option value="AdjLeave">AdjLeave</option>
                                               <option value="Holiday">Holiday</option>
                                               <option value="CL">CL</option>
                                               <option value="ML">ML</option>
                                               <option value="W.O.">W.O.</option>
                                           </select>
                                   </div>
            <div  style='display:none' id="statusselect<? echo $i;?>">
            <select class="selectcombosmall" id="statust_<? echo $i;?>"  name="statust_<? echo $i;?>" onkeypress="assigntext(<? echo $i;?>,event)">
            <option value="-1">Select</option>
            <option value="AdjWork">AdjWork</option>
            <option value="Present">Present</option>
            <option value="W.O.">W.O.</option>
            <option value="Absent">Absent</option>
              <option value="PL">PL</option>
            </select>
            </div>

            <div  style='display:none' id="statusholiday<? echo $i;?>">
            <select class="selectcombosmall" id="statushol_<? echo $i;?>"  name="statushol_<? echo $i;?>" onkeypress="assigntextholiday(<? echo $i;?>,event)">
            <option value="-1">Select</option>
            <option value="hol">Hol.</option>
            <option value="Absent">Absent</option>
            </select>
            </div>
            </td>


<td width="15%;"><input type="text" id="ot_<? echo $i;?>" name="ot_<? echo $i;?>" onkeypress="moveonot(<? echo $i;?>,event);" class="textcombo-medium" readonly="readonly"  autocomplete="off"/></td>


<td width="15%;"><input type="text" id="ltd_<? echo $i;?>" name="ltd_<? echo $i;?>" onkeypress="moveonltd(<? echo $i;?>,event);" class="textcombo-medium" readonly="readonly" autocomplete="off"/></td>


<td width="15%;"><input type="text" id="lts_<? echo $i;?>" name="lts_<? echo $i;?>" onkeypress="moveonlts(<? echo $i;?>,event);" class="textcombo-medium" readonly="readonly" autocomplete="off"/></td>

<td width="20%;">
      <div id="otherstatustext<? echo $i;?>">
      <input  type="text" id="oswo_<? echo $i;?>" name="oswo_<? echo $i;?>" class="textcombo-medium" readonly="readonly" value="<?echo $str; ?>" onkeypress="changetextother(<? echo $i;?>,event);" autocomplete="off">
      </div>

      <div  style='display:none' id="otherstatusselect<? echo $i;?>">
       <select class="selectcombosmall" id="otherstatus_<? echo $i;?>"  name="otherstatus_<? echo $i;?>" onkeypress="assignothertext(<? echo $i;?>,event)">
       <option value="-1">Select</option>
       <option value="AdjWork">AdjWork</option>
       <option value="Present">Present</option>
       <option value="W.O.">W.O.</option>
       <option value="Absent">Absent</option>
  <option value="PL">PL</option>
       </select>
       </div>

      <div  style='display:none' id="otherstatushalfday<? echo $i;?>">
       <select class="selectcombosmall" id="otherstatushalf_<? echo $i;?>"  name="otherstatushalf_<? echo $i;?>" onkeypress="assignothertexthalfday(<? echo $i;?>,event)">
       <option value="-1">Select</option>
       <option value="H-UPL">H-UPL</option>
       <option value="H-PL">H-PL</option>
       <option value="H-CL">H-CL</option>
       <option value="H-ML">H-ML</option>
       </select>
       </div>
</td>

                </tr>       <?
                                $str="";
                             }
                             $i++;
                           }//end of else part
                            ?></table>
                            </div>
                        </div>
                        <div class="aclear"></div>
                    </div>
                </div> <!--div of span12 -->



          <!-- locate pop up div  -->
           <div  class="locateclass" id='locatediv' style='display:none'>
           <input type="text" id='locateid1' name='locateid1' onfocus="getsubcode('locateid1','monthlyattendance_ajax.php?oper=getsubcode','locateid');" onkeydown="focustolocate(event);" style="width:400px;" />
                       <div class="control-group" id='locatesearchid' name='locatesearchid'>
                        <select size="10" class="select-list" id="locateid" name="locateid" style="width:420px;" onkeydown="loadlocate(event);" onchange="setfield(this.value);">
                    <?
                          $sql2=mysql_query("select * from  db_employeemaster where Attendence_Type='MONTHLY' and EmpLeft='0' and CompanyName='$company_name' and Status='$user' order by id");
                           while($row2=mysql_fetch_array($sql2)){
                    ?>
                        <option value="<? echo $row2['id'] ?>"><? echo $row2['Name'] ?>--<? echo $row2['id'] ?></option>

                <? }
                   ?>
                      </select>
                   <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                  <!--<div id="loadlocateid" class="btn btn-primary" onClick="loadlocate();">Ok</div> -->
                   <div class="aclear"></div>
                   </div>
           </div>


               <div  class="span6">
                   <div class="control-group">
                       <div class="span3"><label>Branch</label></div>
                       <div class="span3">
                     <select class="selectcombo" id="branch" name="branch" onchange="nextrecord('chgbranch');" style="width: 130px;">
                     <option value="-1"></option>        <!--<?echo $BranchName;?>-->
                        <?
                              $sql2=mysql_query("select * from  db_branchmaster where CompanyName='$company_name'");
                               while($row2=mysql_fetch_array($sql2)){
                                if($BranchName == $row2['Name'])
                                {
                                 ?><option value="<? echo $row2['Name'] ?>" selected><? echo $row2['Name'] ?></option> <?
                                }
                                else
                                {
                        ?>
                            <option value="<? echo $row2['Name'] ?>"><? echo $row2['Name'] ?></option>

                        <? }
                           }
                        ?>
                    </select>
                       </div>
                       <div id=pmtmp class="span3"><?echo $Status;?>
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span3"><label>Employee ID</label></div>
                       <div class="span5">
                         <input  type="text" id="empid" name="empid" class="textcombo" value="<?echo $id;?>" readonly="readonly">
                       </div>
                       <div class="aclear"></div>
                </div>
                   <div class="control-group">
                       <div class="span3"><label>Name</label></div>
                       <div class="span5">
                           <input  type="text" id="name" name="name" value="<?echo $Name;?>" readonly="readonly" style="width: 225px;">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span2"><label></label></div>
                       <div class="span1">
                           <label>CL</label>
                       </div>
                       <div class="span2">
                           <label>PL</label>
                       </div>
                       <div class="span2">
                           <label>ML</label>
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span2"><label></label></div>
                       <div class="span2">
                           <input  type="text" id="cl" class="textcombo-medium" value="<?echo $BalanceCL; ?>" readonly="readonly">
                       </div>
                       <div class="span2">
                           <input  type="text" id="pl" class="textcombo-medium" value="<?echo $BalancePL; ?>" readonly="readonly">
                       </div>
                       <div class="span2">
                           <input  type="text" id="ml" class="textcombo-medium" value="<?echo $BalanceML; ?>" readonly="readonly">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span1"><label></label></div>
                       <div class="span3">
                           <label>Present</label>
                       </div>
                       <div class="span2">
                           <label>Absent</label>
                       </div>
                       <div class="span2">
                           <label>Leave</label>
                       </div>
                       <div class="span2">
                           <label>Holiday</label>
                       </div>
                       <div class="span1">
                           <label>W.O</label>
                       </div>
                       <div class="aclear"></div>
                   </div>

                   <?
                   //echo "select * from monthlychildattend where id='$id' and Month='$monthsql'";
             $sqlchild=mysql_query("select * from monthlychildattend where id='$id' and Month='$monthsql'");
             $rowchild=mysql_fetch_array($sqlchild);
             $Working=$rowchild['Working'];
             $Holiday=$rowchild['Holiday'];
             $Leave1=$rowchild['Leave1'];
             $WeeklyOff=$rowchild['WeeklyOff'];
             $Absent=$rowchild['Absent'];
             $Total=$rowchild['Total'];
                   ?>
                   <div class="control-group">
                       <div class="span2"><label></label></div>
                       <div class="span2">
                           <input  type="text" id="present" class="textcombosmall" value="<?echo $Working; ?>" readonly="readonly">
                       </div>
                       <div class="span2">
                           <input  type="text" id="absent" class="textcombosmall" value="<?echo $Absent; ?>" readonly="readonly">
                       </div>
                       <div class="span2">
                           <input  type="text" id="leave" class="textcombosmall" value="<?echo $Leave1; ?>" readonly="readonly">
                       </div>
                       <div class="span2">
                           <input  type="text" id="holiday" class="textcombosmall" value="<?echo $Holiday; ?>" readonly="readonly">
                       </div>
                       <div class="span2">
                           <input  type="text" id="wo" class="textcombosmall" value="<?echo $WeeklyOff; ?>" readonly="readonly">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span7"><label>Total Days</label></div>
                   </div>  <div class="aclear"></div>
                   <div class="control-group">
                   <div class="span5"></div>
                       <div class="span2">
                           <input  type="text" id="totaldays" class="textcombo-medium" value="<?echo $Total; ?>" readonly="readonly">
                       </div>
                   </div>  <div class="aclear"></div>
               </div>
           </div>
           </div>
<div class="aclear">
    <hr>
</div>




  <div class="aclear"></div>
                              <!--  style="width: 840px;"-->
</div>
                <div id="btn1" class="btn-toolbar" style="width: 634px;">
               <input type="button" id="top" name="top" class="btn btn-primary" onClick="nextrecord('top');" value="Top"/>
               <input type="button" id="next" name="next" class="btn btn-primary" onClick="nextrecord('next');" value="Next"/>
               <input type="button" id="previous" name="previous" class="btn btn-primary" onClick="nextrecord('previous');" value="Previous"/>
               <input type="button" id="bottom" name="bottom" class="btn btn-primary" onClick="nextrecord('bottom');" value="Bottom"/>
               <input type="button" id="save" name="save" class="btn btn-primary" onclick="formSubmit();" value="Save"/>
               <input type="button" id="edit" name="edit" class="btn btn-primary" accesskey="e" onClick="editdetails();" value="Edit"/>
               <input type="button" id="locate" name="locate" class="btn btn-primary" onClick="locate_div();" value="Locate"/>
               <input type="button" id="branchbutton" name="branchbutton" class="btn btn-primary" onClick="focusbranch();" value="Branch"/>
               <input type="button" id="return" name="return" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
               </div>
               <div class="aclear"></div>

</div>
</div>
<?include("footer.php");?>
</form>

</div>
      <script src="js/monthlyattendance.js"></script>

</body>
</html>
<?
}
else
{   ?>
      <script> window.location.href='index.php';    </script>

      <?
}
  ?>

