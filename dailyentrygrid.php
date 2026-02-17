<?php
if(!isset($_SESSION))
{
    session_start();
}
$company_name=$_SESSION['COMPANY_NAME'];
include('dbconnection.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Daily Entry (Table Format)</title>

    <script type="text/javascript" src="js/dailyentrygrid.js"></script>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
    <table width="100%">
        <tr>
            <td align="left" width="80%"><h5>Daily Entry (Table Format)</h5></td>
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
<?include("menubar.php");?>
<div class="marketing">
<div class="hero-unit">
<div class="well">
    <input type="hidden" id="todaydatehidden" value='<? echo $todaydate;?>'>
    <input type="hidden" id="modifybit" value='0'>
    <input type="hidden" id="todaystatusbitfortimein1" value='0'>
    <input type="hidden" id="hiddentimesheet" value='0'>
    <input type="hidden" id="rowid" value='0'>


    <div class="row-fluid">
        <div class="span12">
            <div class='span4'>
                <div class="control-group">
                    <div class="span4"><label>Branch Name</label></div>
                    <div class="span2">
                        <div>
                            <input id="branch" name="branch"  type="text" value="<?echo $BranchName; ?>" disabled="disabled">
                        </div>
                    </div>

                </div>
                <div class="aclear"></div>

                <div class="aclear"></div>
                <div class="control-group">
                    <div class="span4"><label>Time Sheet</label></div>
                    <div class="span2">
                        <select class="selectcombo" id="timesheet" onchange="changetimesheet();" onclick="settimesheetorder();">
                            <option id="timesheetoption" value="<?echo $TimeSheet;?>"><?echo $TimeSheet;?></option>
                            <?
                            $query = mysql_query("select * from db_timesheet WHERE CompanyName='$company_name' and TimeSheetName !='$TimeSheet' order by TimeSheetName");

                            while($row2=mysql_fetch_array($query)){   ?>

                                <!--<option value="-1">select</option>    -->
                                <option value="<? echo $row2['TimeSheetName'] ?>"><? echo $row2['TimeSheetName'] ?></option>
                            <? } ?>

                        </select>
                    </div>
                    <div class="aclear"></div>
                </div>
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
            <div class="locateclass" id='adjustleave' style='display:none'>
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
                                            <td><input type="text" id="adjdatetextbox" onkeypress="adjleaveclick(event,<?echo $i;?>);" style="width: 40px;"></td>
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
        </div>

    </div>
</div>
<hr/>

<div class="aclear"></div>
<div class="row-fluid" style="width:100%;overflow:auto;">
    <div class="row-fluid" style="width: 200%;overflow: auto;">
        <div class="span12">
        <div class="control-group">
        <div class="span12" style="margin-left: 0px;">
        <table border="1px;">
            <tr>
                <th width="80px;">Emp ID</th>
                <th width="500px;">Emp Name</th>
                <th width="80px;">Emp Type</th>
                <th width="60px;">Status</th>
                <th width="160px;">Today's Status</th>
                <th width="80px;">Day Type</th>
                <th width="100px;">Prefix</th>
                <th width="100px;">Suffix</th>
                <th width="160px;">Time In 1</th>
                <th width="160px;">Time Out 1</th>
                <th width="160px;">Time In 2</th>
                <th width="160px;">Time Out 2</th>
                <th width="160px;">Time In 3</th>
                <th width="160px;">Time Out 3</th>
                <th width="160px;">Time In 4</th>
                <th width="160px;">Time Out 4</th>
                <th width="160px;">Total Working</th>
                <th width="160px;">Over Time</th>
                <th width="160px;">Late Hours</th>
                <th width="100px;">Single</th>
                <th width="100px;">Double</th>
                <th width="120px;">CL</th>
                <th width="120px;">PL</th>
                <th width="120px;">ML</th>
                <th width="400px;">Remarks</th>
                <th width="160px;">Action</th>
            </tr>
        </table>

        <div class="scroll-table" style="height:300px;overflow-y:auto; display: block;">
        <table id="target" border="1px;" style="width: 200%;">
        <?
        $date = $_REQUEST["date"];
        $todayfirst=date('d-m-Y',strtotime($date));
        $todaydate=date('Y-m-d',strtotime($date));
        $todaydate1=date('d',strtotime($date));
        $todaydate2=date('w',strtotime($date));
        $todaymonth=date('m',strtotime($date));
        $todayyear=date('Y',strtotime($date));
        $month=$todaymonth."/".$todayyear;

        $sql1=mysql_query("select * from db_employeemaster where CompanyName='$company_name' and TimeSheet='STAFF' and EmpLeft='0' order by id");
        //$row1=mysql_fetch_array($sql1);//working code disabled by DJKing
        $i=1;
        while($row1=mysql_fetch_array($sql1))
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
            $OpeningPL=$row1['OpeningPL'];
            $CreditPL=$row1['CreditPL'];
            $EnjoyedPL=$row1['EnjoyedPL'];
            /*$BalancePL=$OpeningPL + $CreditPL -$EnjoyedPL;*/
            //code to show todays status
            $todaywoflag="0";
            $flagtodaystatus="0";
            $todayadjwflag="0";
            $todaypresentflag="0";
            $sql0=mysql_query("select * from db_holidaymaster where holiday='$todaydate'");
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
            if($str=="W.O.")
            {
                $todaywoflag=1;
            }
            //end of code to show todays status
            $sql3=mysql_query("select * from db_dailyattendance where ID='$id' and Today_Date='$todaydate1' and Month='$month'");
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
            <script>document.getElementById("branch").value = "<?php echo $BranchName;?>"</script>
            <script>document.getElementById("timesheet").value ="<?echo $TimeSheet;?>"</script>
            <script>document.getElementById("todaydate").value ="<?echo $todayfirst;?>"</script>


            <tr id="rowid<? echo $i;?>">

                <td style="width: 50px;">
                    <input type="hidden" id="empid[]" name="empid[]" class="textcombo70px" value="<? echo $id;?>" readonly>
                    <input type="text" id="textempid_<?echo $i;?>" name="textempid_<?echo $i;?>" style="width: 34px;" value="<? echo $id;?>" readonly> <!--style="width: 30px;"-->
                </td>

                <td style="width: 235px;">
                    <input type="hidden" id="name[]" name="name[]" style="width: 250px;" value="<? echo $Name;?>" readonly>
                    <input type="text" id="textname_<?echo $i;?>" name="textname_<?echo $i;?>" style="width: 219px;" value="<? echo $Name;?>" readonly> <!--style="width: 82px;"-->
                </td>

                <td style="width: 53px;">
                    <input type="hidden" id="staffworker[]" name="staffworker[]" style="width: 30px;" class="textcombo70px" value="<? echo $Staff_Worker;?>" autocomplete="off" readonly>
                    <input type="text" id="textstaffworker_<?echo $i;?>" name="textstaffworker_<?echo $i;?>" value="<? echo $Staff_Worker;?>" style="width: 37px;" class="textcombo70px" autocomplete="off" readonly/>
                </td>

                <td style="width: 49px;">
                    <input type="hidden" id="status[]" name="status[]" class="textcombo70px"  value="<? echo $Status;?>" autocomplete="off" readonly>
                    <input type="text" id="textstatus_<?echo $i;?>" name="textstatus_<?echo $i;?>" value="<? echo $Status;?>" style="width: 33px;" class="textcombo70px" autocomplete="off" readonly>
                </td>

                <td style="width: 98px;">
                    <?
                    if($todaywoflag == 1)
                    {
                        ?>
                        <select class="selectcombo" id="todaystatus_<?echo $i;?>" style="width: 96px;" onchange="substatus(<?echo $i;?>);" onkeypress="focustoremark(event);">
                            <option value="-1"></option>
                            <option value="Present">Present</option>
                            <option value="AdjW">AdjW.</option>
                            <option value="wo" selected="selected">W.O.</option>
                        </select>
                    <?
                    }
                    else if($flagtodaystatus=="0")
                    {
                        ?>
                        <select class="selectcombo" id="todaystatus_<?echo $i;?>" style="width: 96px;" onchange="substatus(<?echo $i;?>);" onkeypress="focustoremark(event);">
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
                                ?><option value="Absent" selected="selected">Absent</option><?
                            }
                            else
                            {
                                ?><option value="Absent">Absent</option><?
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
                                ?><option value="PL" selected="selected">PL</option><?
                            }
                            else
                            {
                                ?><option value="PL">PL</option><?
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
                            if($Today_Status == "CL")
                            {
                                ?><option value="CL" selected="selected">CL</option><?
                            }
                            else
                            {
                                ?><option value="CL">CL</option><?
                            }
                            if($Today_Status == "ML")
                            {
                                ?><option value="ML" selected="selected">ML</option><?
                            }
                            else
                            {
                                ?><option value="ML">ML</option><?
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
                    <?
                    }
                    else
                    {
                        ?>
                        <select class="selectcombo" id="todaystatus_<?echo $i;?>" style="width: 96px;" onchange="substatus(<?echo $i;?>);" onkeypress="focustoremark(event);">
                            <!--<option id="todaystatusoption" value="<?echo $Today_Status;?>"><?echo $Today_Status;?></option>  -->
                            <option value="-1"></option>
                            <option value="Present">Present</option>
                            <option value="UPL">UPL</option>
                            <option value="hol">HOL</option>
                            <option value="AdjW">AdjW</option>
                        </select>
                    <?
                    }
                    ?>
                </td>

                <td style="width: 52px;">
                    <input type="hidden" id="daytype[]" name="daytype[]" class="textcombo70px"  value="<? echo $str;?>" autocomplete="off" readonly>
                    <input type="text" id="textdaytype_<?echo $i;?>" name="textdaytype_<?echo $i;?>" value="<? echo $str;?>" style="width: 36px;" class="textcombo70px" autocomplete="off" readonly>

                    <div class="control-group">
                        <div class="span4"><label></label></div>
                        <div class="span2" id="halfdaydiv_<?echo $i;?>" style="display: none">
                            <select class="selectcombo" id="substatus_<?echo $i;?>" onkeypress="halfdayfocustime1(event);" style="display: none;">

                            </select>
                        </div>
                        <div class="span5" id="idstr_<?echo $i;?>" style="display: none">
                            <div>
                                <div id="str_<?echo $i;?>"><?echo $str; ?></div>
                            </div>
                        </div>
                        <!--<div class="aclear"></div>-->
                    </div>

                </td>

                <td style="width: 66px;">
                    <input type="hidden" id="prefix[]" name="prefix[]" class="textcombo70px">
                    <input  class="span1" type="radio" id="prefix_<?echo $i;?>" name="rr_<?echo $i;?>" onkeypress="prefixclick(event,<?echo $i;?>);">
                </td>

                <td style="width: 65px;">
                    <input type="hidden" id="suffix[]" name="suffix[]" class="textcombo70px">
                    <input  class="span1" type="radio" id="suffix_<?echo $i;?>" name="rr_<?echo $i;?>">
                </td>

                <td style="width: 86px;">
                    <input type="hidden" id="timein1[]" name="timein1[]" class="textcombo70px" value="<? echo $In1; ?>">
                    <input type="text" id="timein1_<?echo $i;?>" class="textcombo-medium" style="width: 32px;" onkeyup="intime1(event,<?echo $i;?>)" value="<? echo $In1; ?>"><input type="text" id="ampmin1_<?echo $i;?>" class="textcombosmall">
                </td>

                <td style="width: 87px;">
                    <input type="hidden" id="timeout1[]" name="timeout1[]" class="textcombo70px" value="<? echo $Out1; ?>">
                    <input type="text" id="timeout1_<?echo $i;?>" class="textcombo-medium" style="width: 33px;" onkeyup="outtime1(event,<?echo $i;?>)" value="<? echo $Out1; ?>"><input type="text" id="ampmout1_<?echo $i;?>" class="textcombosmall">
                </td>

                <td style="width: 86px;">
                    <input type="hidden" id="timein2[]" name="timein2[]" class="textcombo70px" value="<? echo $In2; ?>">
                    <input type="text" id="timein2_<?echo $i;?>" class="textcombo-medium" style="width: 32px;" onkeyup="intime2(event,<?echo $i;?>)" value="<? echo $In2; ?>"><input type="text" id="ampmin2_<?echo $i;?>" class="textcombosmall">
                </td>

                <td style="width: 87px;">
                    <input type="hidden" id="timeout2[]" name="timeout2[]" class="textcombo70px" value="<? echo $Out2; ?>">
                    <input type="text" id="timeout2_<?echo $i;?>" class="textcombo-medium" style="width: 33px;" onkeyup="outtime2(event,<?echo $i;?>)" value="<? echo $Out2; ?>"><input type="text" id="ampmout2_<?echo $i;?>" class="textcombosmall">
                </td>

                <td style="width: 86px;">
                    <input type="hidden" id="timein3[]" name="timein3[]" class="textcombo70px" value="<? echo $In3; ?>">
                    <input type="text" id="timein3_<?echo $i;?>" class="textcombo-medium" style="width: 32px;" onkeyup="intime3(event,<?echo $i;?>)" value="<? echo $In2; ?>"><input type="text" id="ampmin3_<?echo $i;?>" class="textcombosmall">
                </td>

                <td style="width: 87px;">
                    <input type="hidden" id="timeout1[]" name="timeout3[]" class="textcombo70px" value="<? echo $Out3; ?>">
                    <input type="text" id="timeout3_<?echo $i;?>" class="textcombo-medium" style="width: 33px;" onkeyup="outtime3(event,<?echo $i;?>)" value="<? echo $Out3; ?>"><input type="text" id="ampmout3_<?echo $i;?>" class="textcombosmall">
                </td>

                <td style="width: 86px;">
                    <input type="hidden" id="timein4[]" name="timein4[]" class="textcombo70px" value="<? echo $In4; ?>">
                    <input type="text" id="timein4_<?echo $i;?>" class="textcombo-medium" style="width: 32px;" onkeyup="intime4(event,<?echo $i;?>)" value="<? echo $In4; ?>"><input type="text" id="ampmin4_<?echo $i;?>" class="textcombosmall">
                </td>

                <td style="width: 87px;">
                    <input type="hidden" id="timeout4[]" name="timeout4[]" class="textcombo70px" value="<? echo $Out4; ?>">
                    <input type="text" id="timeout4_<?echo $i;?>" class="textcombo-medium" style="width: 33px;" onkeyup="outtime4(event,<?echo $i;?>)" value="<? echo $Out4; ?>"><input type="text" id="ampmout4_<?echo $i;?>" class="textcombosmall">
                </td>

                <td style="width: 101px;">
                    <input type="hidden" id="totworking[]" name="totworking[]" class="textcombo70px" readonly>
                    <input type="text" id="texttotworking_<?echo $i;?>" name="texttotworking_<?echo $i;?>" style="width: 80px;" readonly>
                </td>

                <td style="width: 87px;">
                    <input type="hidden" id="overtime[]" name="overtime[]" class="textcombo70px" readonly>
                    <input type="text" id="textovertime_<?echo $i;?>" name="textovertime_<?echo $i;?>" style="width: 70px;" readonly>
                </td>

                <td style="width: 90px;">
                    <input type="hidden" id="latehrs[]" name="latehrs[]" class="textcombo70px" readonly>
                    <input type="text" id="textlatehrs_<?echo $i;?>" name="textlatehrs_<?echo $i;?>" style="width: 74px;" readonly>
                </td>

                <td style="width: 67px;">
                    <input type="hidden" id="single[]" name="single[]" class="textcombo70px">
                    <input  class="span1" type="radio" id="single_<?echo $i;?>" name="singledouble_<?echo $i;?>" >
                </td>

                <td style="width: 69px;">
                    <input type="hidden" id="double[]" name="double[]" class="textcombo70px">
                    <input  class="span1" type="radio" id="double_<?echo $i;?>" checked="checked" name="singledouble_<?echo $i;?>">
                </td>

                <td style="width: 60px;">
                    <input type="hidden" id="balancecl[]" name="balancecl[]" class="textcombo70px" value="<? echo $BalanceCL;?>">
                    <input type="text" id="balancecl_<?echo $i;?>" name="textbalancecl_<?echo $i;?>" style="width: 40px;" value="<? echo $BalanceCL;?>" disabled="disabled" class="textcombo-medium">
                </td>

                <td style="width: 61px;">
                    <input type="hidden" id="balancepl[]" name="balancepl[]" class="textcombo70px" value="<? echo $BalancePL;?>">
                    <input type="text" id="balancepl_<?echo $i;?>" name="textbalancepl_<?echo $i;?>" style="width: 40px;" value="<? echo $BalancePL;?>" disabled="disabled" class="textcombo-medium">
                </td>

                <td style="width: 62px;">
                    <input type="hidden" id="balanceml[]" name="balanceml[]" class="textcombo70px" value="<? echo $BalanceML;?>">
                    <input type="text" id="balanceml_<?echo $i;?>" name="textbalanceml_<?echo $i;?>" style="width: 40px;" value="<? echo $BalanceML;?>" disabled="disabled" class="textcombo-medium">
                </td>

                <td style="width: 204px;">
                    <input type="hidden" id="remarks[]" name="remarks[]" class="textcombo70px" value="<? echo $Remarks; ?>">
                    <input id="remarks_<?echo $i;?>" name="textremarks_<?echo $i;?>" type="text" style="width: 188px;" onkeypress="funremarks(event,<?echo $i;?>)" value="<? echo $Remarks; ?>">
                </td>

                <td style="width: auto;">
                    <!--<input type="button" id="update_<?/* echo $i; */?>" name="btnupdate_<?/* echo $i; */?>" class="btn btn-primary" style="width: 75px;" onClick="savedetails(<?/* echo $i; */?>);" onkeypress="savedetails(event,<?/* echo $i; */?>);" value="Update"/>-->
                    <input type="button" id="update_<? echo $i; ?>" name="btnupdate_<? echo $i; ?>" class="btn btn-primary" style="width: 75px;" onkeypress="savedailygrid(event,<? echo $i; ?>);" value="Update"/>
                </td>
            </tr>
            <?php
            $i++;

         //vaibhav 14/8/2014 log enteries
  //    echo "$empid','$name','$branch','$company_name','$status','$timesheet','$todaystatus','$timein1','$timeout1','$timein2','$timeout2','$timein3','$timeout3','$timein4','$timeout4','$totalwork','$todaydate1','$month','$BalancePL','$latehours','$latehrs','$overtime','$overtime_data','$wohol';
       $sql_log=mysql_query("insert into log_db_dailyattendance values('$id','$Name','$BranchName','$company_name','$Status','$TimeSheet','$Today_Status','$In1','$Out1','$In2','$Out2','$In3','$Out3','$In4','$Out4','$TotalWorking','$OT','','$LT_Single','','','','$BalancePL','$BalanceCL','$BalanceML','$todayfirst','','','$Remarks','')");

  /* ('ID', 'Name', 'BranchName', 'CompanyName', 'Status', 'TimeSheet', 'Today_Status', 'In1', 'Out1', 'In2', 'Out2', 'In3', 'Out3', 'In4', 'Out4',
	'TotalWorking', 'OT', 'OT_Data', 'LT_Double', 'LTDouble_Data', 'LT_Single', 'LTSingle_Data', 'BalancePL', 'BalanceCL', 'BalanceML','Today_Date', 'Other_Status', 'Month', 'Remarks', 'Suffix_Prefix'
	);*/



        }
        ?>
        </table>
        </div>
        </div>

        </div>
        </div>

    </div>


</div>

</div>

<div id="btn1" class="btn-toolbar"  style="text-align: center;width:250px;"> <!-- style="width: 874px;"-->
    <input type="button" id="sheet" name="sheet" class="btn btn-primary" onClick="sheetfocus();" value="Sheet"/>
    <input type="button" id="return" name="return" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Return"/>
</div>

<div class="aclear"></div>
</div>

</div>
<?include("footer.php");?>
</body>
</html>
