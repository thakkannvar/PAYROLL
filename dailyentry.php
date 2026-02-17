<?php
    if(!isset($_SESSION))
    {
        session_start();
        //ob_start();
    }
    //echo $_SESSION["username"];
    $company_name=$_SESSION['COMPANY_NAME'];
    include('dbconnection.php');
    $year=$_SESSION['YEAR'];
    $user = $_SESSION["status"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Daily Entry</title>

    <?include("menubar.php");?>
    <script type="text/javascript" src="js/dailyentry.js"></script>

</head>
<?
    $date = $_REQUEST["date"];
    $todayfirst=date('d-m-Y',strtotime($date));

    $todaydate=date('Y-m-d',strtotime($date));
    $todaydate1=date('d',strtotime($date));
    $todaydate2=date('w',strtotime($date));

    $todaymonth=date('m',strtotime($date));
    $todayyear=date('Y',strtotime($date));
    $month=$todaymonth."/".$todayyear;

  


    $sql1 = mysql_query("
    SELECT * 
    FROM db_employeemaster 
    WHERE CompanyName='$company_name'
      AND TimeSheet='$timesheet'
      AND EmpLeft='0'
      AND Attendence_Type='DAILY'
      AND Status='$user'
    ORDER BY id
");

while ($row1 = mysql_fetch_array($sql1))
 {
    $Status=$row1['Status'];
    $id=$row1['id'];
    $Name=$row1['Name'];
    $BranchName=$row1['BranchName'];
    $TimeSheet=$row1['TimeSheet'];
    $Staff_Worker=$row1['Staff_Worker'];
    $weeklyoff=$row1['WeeklyOff'];
    $BalanceCL=$row1['BalanceCL'];
    $BalancePL=$row1['BalancePL'];
    $BalanceML=$row1['BalanceML'];
    // echo $BalanceML;
    $OpeningPL=$row1['OpeningPL'];
    $OpeningCL=$row1['OpeningCL'];
    $CreditPL=$row1['CreditPL'];
    $CreditCL=$row1['CreditCL'];
    $EnjoyedPL=$row1['EnjoyedPL'];

     $OpeningML=$row1['OpeningML'];
         $CreditML=$row1['CreditML'];


        //CODE FOR LEAVE
       //echo "SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'";
       $sql21=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  payroll$year.monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];

       //CODE FOR LEAVE
       //echo " $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;  <br/>";
        $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

         $sql212=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  payroll$year.monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row212=mysql_fetch_array($sql212);
       $EnjoyedCL=$row212['EnjoyedCL'];
        $BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;

         $sql2121=mysql_query("SELECT SUM(VL_leave) as EnjoyedVL FROM  payroll$year.monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row2121=mysql_fetch_array($sql2121);
       $EnjoyedVL=$row2121['EnjoyedVL'];
        $BalanceVL=$OpeningML + $CreditML - $EnjoyedVL;

         
       $todaywoflag="0";
       $flagtodaystatus="0";
       $todayadjwflag="0";
       $todaypresentflag="0";
       $sql0=mysql_query("select * from payroll$year.db_holidaymaster where holiday='$todaydate'");
       $row0=mysql_num_rows($sql0);
       if ($row0>0)
       {
        $str="HOL.";
        $flagtodaystatus="1";
       }

           $jd=cal_to_jd(CAL_GREGORIAN,date('m',strtotime($todaydate)),date('d',strtotime($todaydate)),date('Y',strtotime($todaydate)));
           $dayofweek=(jddayofweek($jd,1));

                  if($dayofweek=="Sunday" && $weeklyoff=="SUNDAY")
                  {
                    $str="W.O.";
                  }
                  else if($dayofweek=="Monday" && $weeklyoff=="MONDAY")
                  {
                    $str='W.O.';
                  }
                  else if($dayofweek=="Tuesday" && $weeklyoff=="TUESDAY")
                  {
                    $str='W.O.';
                  }
                  else if($dayofweek=="Wednesday" && $weeklyoff=="WEDNESDAY")
                  {
                    $str='W.O.';
                  }
                  else if($dayofweek=="Thursday" && $weeklyoff=="THURSDAY")
                  {
                    $str='W.O.';
                  }
                  else if($dayofweek=="Friday" && $weeklyoff=="FRIDAY")
                  {
                    $str='W.O.';
                  }
                  else if($dayofweek=="Saturday" && $weeklyoff=="SATURDAY")
                  {
                    $str='W.O.';
                  }
              }

       if($str=="W.O.")
       {
        $todaywoflag=1;
       }
       //end of code to show todays status
    //echo "select * from db_dailyattendance where ID='$id' and Today_Date='$todaydate1' and Month='$month'";
    $sql3=mysql_query("select * from payroll$year.db_dailyattendance where ID='$id' and Today_Date='$todaydate1' and Month='$month'");
       $row3=mysql_fetch_array($sql3);
       $In1=$row3['In1'];
       $In1=substr($In1,0,-3);
       $Out1=$row3['Out1'];
       $Out1=substr($Out1,0,-3);
       $In2=$row3['In2'];
       $In2=substr($In2,0,-3);
       $Out2=$row3['Out2'];
       $Out2=substr($Out2,0,-3);
       $In3=$row3['In3'];
       $In3=substr($In3,0,-3);
       $Out3=$row3['Out3'];
       $Out3=substr($Out3,0,-3);
       $In4=$row3['In4'];
       $In4=substr($In4,0,-3);
       $Out4=$row3['Out4'];
       $Out4=substr($Out4,0,-3);
       $Remarks=$row3['Remarks'];
       $TotalWorking=$row3['TotalWorking'];
       $Today_Status=$row3['Today_Status'];
       $OT=$row3['OT'];
       $LT_Single=$row3['LT_Double'];
       if($LT_Single == "")
       {
        $LT_Single=$row3['LT_Single'];
       }


?>
<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Daily Entry</h5></td>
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

             <input type="hidden" id="todaydatehidden" value='<? echo $todaydate;?>'>
               <input type="hidden" id="modifybit" value='0'>
               <input type="hidden" id="todaystatusbitfortimein1" value='0'>
               <input type="hidden" id="hiddentimesheet" value='0'>

            <div class="row-fluid">
              <div class="span12">
               <div class='span4'>
                   <div class="control-group">
                        <div class="span4"><label>Branch Name</label></div>
                        <div class="span2">
                            <div>
                            <input id="branch" name="branch"  type="text" value="<?echo $BranchName; ?>" >
                            </div>
                        </div>

                    </div>
                    <div class="aclear"></div>
                   <div class="control-group">
                        <div class="span4"><label>Employee ID</label></div>
                        <div class="span2">
                            <div>
                            <input id="empid" name="empid"  type="text" value="<?echo $id; ?>" disabled="disabled">
                            </div>
                        </div>

                    </div>
                    <div class="aclear"></div>
                   <div class="control-group">
                        <div class="span4"><label>Status</label></div>
                        <div class="span2">
                            <div>
                            <input id="status" name="status"  type="text" value="<?echo $Status; ?>" disabled="disabled">
                            </div>
                        </div>

                    </div>
                    <div class="aclear"></div>
                   <div class="control-group">
                                  <div class="span4"><label>Time Sheet</label></div>
                                  <div class="span2">
                                        <select class="selectcombo" id="timesheet" onchange="changetimesheet();" onclick="settimesheetorder();">
                                          <option id="timesheetoption" value="<?echo $TimeSheet;?>"><?echo $TimeSheet;?></option>
                                      <?
                   $query = mysql_query("select * from payroll$year.db_timesheet WHERE CompanyName='$company_name' and TimeSheetName !='$TimeSheet' order by TimeSheetName");

                                                while($row2=mysql_fetch_array($query)){   ?>

                        <!--<option value="-1">select</option>    -->
                                        <option value="<? echo $row2['TimeSheetName'] ?>"><? echo $row2['TimeSheetName'] ?></option>
                                        <? } ?>

                                        </select>
                                  </div>
                                  <div class="aclear"></div>
                  </div>  <label>Time In - Time Out Entries</label>
              </div>



                                   <!-- locate pop up div  -->
                                  <div  class="locateclass" id='locatediv' style='display:none'>
                                            <div class="myclass" id='locatefrom'>

                                            <div class="aclear"></div>
                                            </div>
                                            <div class="control-group">
                                            <div id="loadlocate" class="btn btn-primary" onClick="loadlocate();">Ok</div>
                                            <div class="aclear"></div>
                                            </div>
                                    </div>

                                   <!-- Browse pop up div  -->
                                    <div  class="locateclass" id='browse' style='display:none'>
                                            <div class="control-group">

                                            <div class="aclear"></div>
                                            </div>
                                            <div class="control-group">
                                           <div id="browselocate" class="btn btn-primary" onClick="browselocate();">Ok</div>
                                            <div class="aclear"></div>
                                            </div>
                                    </div>

                                   <!-- adjustment leave pop up -->
                                    <div class="locateclass" id='adjustleave' style='display:none' onkeypress="adjustleave_close();">
                                          <!--  <div class="control-group">
                                            <table style="background-color: #fff;width: 350px; border: 1 px solid;">
                                          <tr style="border: solid 1px;">
                                          <td>Sno</td><td>Id</td><td>Adj Work</td><td>AdjL</td>
                                          </tr>
                                            <?
                                          $sqladjwork=mysql_query("select * from db_adjustmentwork where id='$id'");
                                          while($rowadjwork=mysql_fetch_array($sqladjwork))
                                          {
                                            $sno=$rowadjwork['sno'];
                                            $id=$rowadjwork['id'];
                                            $AdjWork=$rowadjwork['AdjWork'];
                                            $AdjL=$rowadjwork['AdjL'];
                                          ?>

                                          <tr style="border: solid 1px;">
                                          <td><?echo $sno;?></td><td><?echo $id;?></td> <td><?echo $AdjWork;?></td>
                                          <?
                                          if($AdjL == "0000-00-00" || $AdjL == "1970-01-01")
                                          {
                                          ?>
                                          <td><input type="text" id="adjdatetextbox" onkeypress="adjleaveclick(event);" style="width: 40px;"></td>
                                          </tr>
                                          <?
                                          }
                                          else
                                          {
                                          ?>
                                          <td><?echo $AdjL;?></td>
                                          </tr>
                                          <?
                                          }
                                          }
                                           ?>
                                           </table>
                                            <div class="aclear"></div>
                                            </div>-->
                                         <!--   <div class="control-group">
                                           <div id="browselocate" class="btn btn-primary" onClick="browselocate();">Ok</div>
                                            <div class="aclear"></div>
                                            </div>-->
                                    </div>



               <div class='span5'>
                   <div class="control-group">
                        <div class="span3"><label>Today's Date</label></div>
                       <div class="span2">
                        <input  type="text" id=todaydate disabled="disabled" value="<?echo $todayfirst; ?>">
                        <a href="javascript:NewCal('todaydate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a>
                       </div>
                    </div>
                    <div class="aclear"></div>
                   <div class="control-group">
                        <div class="span3"><label>Name</label></div>
                        <div class="span8">
                            <div>
                            <input id="name" name="name"  type="text" disabled="disabled" value="<?echo $Name; ?>" style="width: 205px;"/><div id="staffwrk"><?echo $Staff_Worker; ?></div>
                            </div>
                        </div>

                    </div>
                    <div class="aclear"></div>
                     <div class="control-group">
                                      <div class="span4"><label>Today's Status</label></div>
                                      <?
                                      if($todaywoflag == 1)
                                      {
                                      ?>
                                <div class="span3">
                                <select class="selectcombo" id="todaystatus" onchange="substatus();" onkeypress="focustoremark(event);">
                                <option value="-1"></option>
                                <option value="Present">Present</option>
                                <option value="AdjW">AdjW.</option>
                                <option value="wo" selected="selected">W.O.</option>
                                <option value="Absent">LWP</option>
                                <option value="PL">CL</option>
                                </select>
                                </div>
                                <?
                                      }
                                    else if($flagtodaystatus=="0")
                                    {
                                      ?>
                                <div class="span3">
                                <select class="selectcombo" id="todaystatus" onchange="substatus();" onkeypress="focustoremark(event);">
                                       <!-- <option id="todaystatusoption" value="<?echo $Today_Status;?>"><?echo $Today_Status;?></option> -->
                                        <option value="-1"></option>
                                        <?
                                        if($Today_Status == "Present")
                                        {
                                          ?><option value="Present" selected="selected">Present</option> <?
                                        }
                                        else
                                        {
                                           ?><option value="Present">Present</option> <?
                                        }
                                        if($Today_Status == "Absent")
                                        {
                                          ?><option value="Absent" selected="selected">LWP</option><?
                                        }
                                        else
                                        {
                                          ?><option value="Absent">LWP</option><?
                                        }
                                        if($Today_Status == "UPL")
                                        {
                                          ?><option value="UPL" selected="selected">UPL</option><?
                                        }
                                        else
                                        {
                                          ?><option value="UPL">UPL</option><?
                                        }
                                        if($Today_Status == "PL")
                                        {
                                          ?><option value="PL" selected="selected">CL</option><?
                                        }
                                        else
                                        {
                                          ?><option value="PL">CL</option><?
                                        }
                                        if($Today_Status == "Hol.")
                                        {
                                          ?><option value="hol" selected="selected">Hol.</option><?
                                        }
                                        else
                                        {
                                          ?><option value="hol">Hol.</option><?
                                        }
                                        if($Today_Status == "W.O.")
                                        {
                                          ?><option value="wo" selected="selected">W.O.</option><?
                                        }
                                        else
                                        {
                                          ?><option value="wo">W.O.</option><?
                                        }
                                        if($Today_Status == "TOUR")
                                        {
                                          ?><option value="Tour" selected="selected">TOUR</option><?
                                        }
                                        else
                                        {
                                          ?><option value="Tour">TOUR</option><?
                                        }

                                        

                                        if($Today_Status == "VL")
                                        {
                                          ?><option value="VL" selected="selected">VL</option><?
                                        }
                                        else
                                        {
                                          ?><option value="VL">VL</option><?
                                        }
                                        if($Today_Status == "Half-Day")
                                        {
                                          ?><option value="halfday" selected="selected">Half-Day</option><?
                                        }
                                        else
                                        {
                                          ?><option value="halfday">Half-Day</option><?
                                        }
                                        if($Today_Status == "AdjW.")
                                        {
                                          ?><option value="AdjW" selected="selected">AdjW.</option><?
                                        }
                                        else
                                        {
                                          ?><option value="AdjW">AdjW.</option><?
                                        }
                                        if($Today_Status == "AdjL.")
                                        {
                                          ?><option value="AdjL" selected="selected">AdjL.</option><?
                                        }
                                        else
                                        {
                                          ?><option value="AdjL">AdjL.</option><?
                                        }
                                        ?>
                                </select>
                                </div>
                                <?
                                }
                                else
                                {
                                ?>
                                <div class="span2">
                                <select class="selectcombo" id="todaystatus" onchange="substatus();" onkeypress="focustoremark(event);">
                                        <!--<option id="todaystatusoption" value="<?echo $Today_Status;?>"><?echo $Today_Status;?></option>  -->
                                        <option value="-1"></option>
                                        <option value="Present">Present</option>
                                        <option value="UPL">UPL</option>
                                        <option value="hol">HOL</option>
                                         <option value="AdjW">AdjW</option>
                                         <option value="Absent">LWP</option>
                                </select>
                                </div>
                                <?
                                }
                                ?>
                                <div class="span6" id="prefixsuffix" style="display: none;">
                                         <div class="span6">
                                    <label>
                                         <input  class="span1" type="radio" id="prefix" name="rr" onkeypress="prefixclick(event);">
                                         Prefix
                                    </label>
                                   </div>

                                    <div class="span6">
                                    <label>
                                         <input  class="span1" type="radio" id="suffix" name="rr">
                                         Suffix
                                    </label>
                                   </div>
                                   </div>
                                    <div class="aclear"></div>
                    </div>
                    <div class="aclear"></div>

                     <div class="control-group">
                                      <div class="span4"><label></label></div>
                                <div class="span2" id="halfdaydiv">
                                <select class="selectcombo" id="substatus" onkeypress="halfdayfocustime1(event);" style="display: none;">

                                </select>
                                </div>
                        <div class="span5">
                            <div>
                           <div id="str"><?echo $str; ?></div>
                            </div>
                        </div>
                                    <div class="aclear"></div>

                    </div>
              </div>



               <div class='span3' style="border:solid 1px;padding:5px;">
                   <div class="control-group">
                        <div class="span2"><label>PL</label></div>
                        <div class="span4"><label>CL</label></div>
                        <div class="span4"><label>VL</label></div>
                    </div>
                      <div class="aclear"></div>
                   <div class="control-group">
                        <div class="span4"><input  type="text"  id="balancecl" value="<? echo $BalanceCL;?>" disabled="disabled" class="textcombo-medium"></div>
                        <div class="span4"><input  type="text"  id="balancepl" value="<? echo $BalancePL;?>" disabled="disabled" class="textcombo-medium"></div>
                        <div class="span3"><input  type="text"  id="balanceml" value="<? echo $BalanceML;?>" disabled="disabled" class="textcombo-medium"></div>
                    </div>
                    <div class="aclear"></div>
              </div>

            <!--                       <div class="control-group">
                                   <div class="span4" id="prefixsuffix" style="display: none;">
                                         <div class="span3">
                                    <label>
                                         <input  class="span1" type="radio" id="prefix" name="rr" >
                                         Prefix
                                    </label>
                                   </div>

                                    <div class="span3">
                                    <label>
                                         <input  class="span1" type="radio" id="suffix" name="rr">
                                         Suffix
                                    </label>
                                   </div>
                                   </div>
                                    </div>-->
            </div>
        </div>
         <div class="aclear"></div> <hr />
            <div class="row-fluid">
              <div class="span12">
                   <div class="control-group">
                                        <table align="center">
                                              <th>
                                              <td style="margin-left: -2px;">Time-IN 1</td>
                                              <td>Time-OUT 1</td>
                                              <td>Time-IN 2</td>
                                              <td>Time-OUT 2</td>
                                              <td>Time-IN 3</td>
                                              <td>Time-OUT 3</td>
                                               <td>Time-IN 4</td>
                                              <td>Time-OUT 4</td>
                                              </th>
                                        <tr>
                                        <td></td>
         <td><input  type="text"  id="timein1"  class="textcombo-medium" onkeyup="intime1(event)" value="<? echo $In1; ?>"><input  type="text"  id="ampmin1"  class="textcombosmall"></td>
        <td><input  type="text"  id="timeout1"  class="textcombo-medium" onkeyup="outtime1(event)" value="<? echo $Out1; ?>"><input  type="text"  id="ampmout1"  class="textcombosmall"></td>
 <td><input  type="text"  id="timein2"  class="textcombo-medium" onkeyup="intime2(event)" value="<? echo $In2; ?>"><input  type="text"  id="ampmin2"  class="textcombosmall"></td>
 <td><input  type="text"  id="timeout2"  class="textcombo-medium" onkeyup="outtime2(event)" value="<? echo $Out2; ?>"><input  type="text"  id="ampmout2"  class="textcombosmall"></td>
         <td><input  type="text"  id="timein3"  class="textcombo-medium" onkeyup="intime3(event)" value="<? echo $In3; ?>"><input  type="text"  id="ampmin3"  class="textcombosmall"></td>
        <td><input  type="text"  id="timeout3"  class="textcombo-medium" onkeyup="outtime3(event)" value="<? echo $Out3; ?>"><input  type="text"  id="ampmout3"  class="textcombosmall"></td>
        <td><input  type="text"  id="timein4"  class="textcombo-medium" onkeyup="intime4(event)" value="<? echo $In4; ?>"><input  type="text"  id="ampmin4"  class="textcombosmall"></td>
        <td><input  type="text"  id="timeout4"  class="textcombo-medium" onkeyup="outtime4(event)" value="<? echo $Out4; ?>"><input  type="text"  id="ampmout4"  class="textcombosmall"></td>
                                        </tr>
                                       </table>

                    </div>
                    <div class="aclear"></div>
              </div>
              </div>
                 <div class="aclear"></div>   <hr />


            <div class="row-fluid">
              <div class="span12">
              <div class="span5">
                   <div class="control-group">
                        <div class="span4"><label>Total Working</label></div>
                        <div class="span2">
                            <div>
                            <input id="totalwork" name="totalwork"  type="text" class="textcombo-medium" value="<? echo $TotalWorking; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>
              </div>
              <div class="span4">
                   <div class="control-group">
                        <div class="span4"><label>Over Time</label></div>
                        <div class="span2">
                            <div>
                            <input id="overtime" name="overtime"  type="text" class="textcombo-medium" value="<? echo $OT; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>
              </div>
              <div class="span3">
                   <div class="control-group">
                        <div class="span5"><label>Late Hours</label></div>
                        <div class="span2">
                            <div>
                            <input id="latehours" name="latehours"  type="text" class="textcombo-medium" value="<? echo $LT_Single; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>
              </div>

              </div>
                 <div class="aclear"></div>
        </div>
            <div class="row-fluid">
              <div class="span9">
                                    <div class="span2"><label>&nbsp;Remarks</label></div>
                                    <div class="span3">
                                       <div>
                                             <input id="remarks" name="remarks"  type="text" onkeypress="funremarks(event)" value="<? echo $Remarks; ?>">
                                       </div>
                                    </div>

                                    <div class="span2">
                                    <label>
                                         <input  class="span1" type="radio" id="single" name="singledouble" >
                                         Single
                                    </label>
                                   </div>

                                    <div class="span2">
                                    <label>
                                         <input  class="span1" type="radio" id="double" checked="checked" name="singledouble">
                                         Double
                                    </label>
                                   </div>
              </div>       <div class="aclear"></div>
              </div>

      </div>
    <div id="btn1" class="btn-toolbar" style="width: 874px;">
   <input type="button" id="sheet" name="sheet" class="btn btn-primary" onClick="sheetfocus();" value="Sheet"/>
   <input type="button" id="top" name="top" class="btn btn-primary" onClick="toprecord();" value="Top"/>
   <input type="button" id="bottom" name="bottom" class="btn btn-primary" onClick="bottomrecord();" value="Bottom"/>
   <input type="button" id="previous" name="previous" class="btn btn-primary" onClick="previousrecord();" value="Previous"/>
   <input type="button" id="next" name="next" class="btn btn-primary" onClick="nextrecord();" value="Next"/>
   <input type="button" id="scan" name="scan" class="btn btn-primary" onClick="scandetails();" value="Scan"/>
   <!--<input type="button" id="save" name="save" class="btn btn-primary" onClick="savedetails();" onkeypress="savedetails(event);" value="Save"/> -->
   <input type="button" id="save" name="save" class="btn btn-primary" onkeypress="savedetails(event);" value="Save"/>
   <input type="button" id="cancel" name="cancel" class="btn btn-primary" onClick="cancel();" value="Cancel"/>
   <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editdetails();" value="Edit"/>
   <input type="button" id="locate" name="locate" class="btn btn-primary" onClick="locate();" value="Locate"/>
   <input type="button" id="browse" name="browse" class="btn btn-primary" onClick="browse();" value="Browse"/>
   <input type="button" id="return" name="return" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Return"/>
   </div>

             <div class="aclear"></div>
        </div>

         </div>
           <?include("footer.php");?>
        </body>
        </html>
