<?php
	if(!isset($_SESSION))
    {
        session_start();
        //ob_start();
    }
    $company_name=$_SESSION['COMPANY_NAME'];
    $year=$_SESSION['YEAR'];
    $user = $_SESSION["status"];

    $month=$_SESSION['MONTH'];

    $date2 = strtotime ($month);
    $month_in_num=$date2;
    $month_in_num=date("m", $month_in_num);

    $monthsql=$month_in_num."/".$year;

    $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

    include('dbconnection.php');
    $oper=$_REQUEST['oper'];
?>
 <?

     if($oper=='changetimesheet')
    {
      set_time_limit(0);

    ?>

    <table width="100%" align="center" id='attdntab' height='10%'>
                                            
                                          <style type="text/css">
                                               .textcombosmallnew1 {
                                               width: 30px;
                                                    }
                                                    .textcombosmallnew2 {
                                               width: 25px;
                                                    }
                                                     .textcombosmallnew {
                                               width: 160px;
                                                    }
                                          </style>
                                          
        <?
        $company_name=$_SESSION['COMPANY_NAME'];
        $active_inactivebit=$_REQUEST['active_inactivebit'];
       // echo $active_inactivebit."<$$>";
$timesheet=$_REQUEST['timesheet'];
        $todaydatehidden=$_REQUEST['todaydate2'];
        $todaydate=date('Y-m-d',strtotime($_REQUEST['todaydate2']));
        $str="";
        $todaydatehidden=date('Y-m-d',strtotime($todaydatehidden));
        $todaydate1=date('d',strtotime($todaydatehidden));
        $todaymonth=date('m',strtotime($todaydatehidden));
        $todayyear=date('Y',strtotime($todaydatehidden));
        $month=$todaymonth."/".$todayyear;

        $chquery=mysql_query("select * from db_lockattandance where Today_Date='$todaydate1' and Month='$month' and TimeSheet='$timesheet'");
        $num=mysql_num_rows($chquery);
        if($num==0)
        {

        $maxq=mysql_query("select max(Sno) as Sno from db_lockattandance");
        if($maxq)
        {
          $r=mysql_fetch_array($maxq);
          $maxid=$r['Sno'];
          $sno=$maxid+1;
        }
        $approve_bit=1;
        $insquery=mysql_query("insert into db_lockattandance(Sno,Today_Date,Month,approve_bit,TimeSheet) values('$sno','$todaydate1','$month','1','$timesheet')");
        }
        else
        {
          $row=mysql_fetch_array($chquery);
          $approve_bit=$row['approve_bit'];
        }
 // echo $approve_bit."<>";

        $BranchName='0';
        $id='0';
        $Name='0';
        $Status='0';
        $BalanceCL='0';
        $OpeningPL='0';
        $CreditPL='0';
        $EnjoyedPL='0';
        $statename='0';
        $Staff_Worker='0';
        $weeklyoff='0';
        $num11=0;
        //CODE FOR LEAVE

        $EnjoyedPL='0';
        //CODE FOR LEAVE

        $BalancePL='0';
        $BalanceML='0';
        $BalancePL='0';



       
        $sql21=mysql_query("select * from db_employeemaster where CompanyName='$company_name' and EmpLeft='0' and Attendence_Type='DAILY' order by id");
       // echo("select * from db_employeemaster where CompanyName='$company_name' and TimeSheet='$timesheet' and EmpLeft='0' and Attendence_Type='DAILY' order by id");

       
        $srno=0;
        while($row21=mysql_fetch_array($sql21)) {
        if($row21)
        {

        $BranchName=$row21['BranchName'];
        $eid=$row21['id'];
        //echo $eid."<br>##";
        $Name=$row21['Name'];
        $Status=$row21['Status'];
        $BalanceCL=$row21['BalanceCL'];
        $BalancePL=$row21['BalancePL'];
        $BalanceML=$row21['BalanceML'];
        $OpeningPL=$row21['OpeningPL'];
        $OpeningCL=$row21['OpeningCL'];
        $CreditPL=$row21['CreditPL'];
        $CreditCL=$row21['CreditCL'];
        $EnjoyedPL=$row21['EnjoyedPL'];
        $statename=$row21['State'];
        $Staff_Worker=$row21['Staff_Worker'];
        $weeklyoff=$row21['WeeklyOff'];

                 $sql212=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  payroll$year.monthlychildattend WHERE id ='$eid' and companyname='$company_name'");
                 //echo("SELECT SUM(CL_leave) as EnjoyedCL FROM  payroll$year.monthlychildattend WHERE id ='$eid' and companyname='$company_name'");
       $row212=mysql_fetch_array($sql212);
       $EnjoyedCL=$row212['EnjoyedCL'];
        $BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;

         $sql212=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  payroll$year.monthlychildattend WHERE id ='$eid' and companyname='$company_name'");
          $row212=mysql_fetch_array($sql212);
       $EnjoyedPL=$row212['EnjoyedPL'];
        $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

        //code to show todays status
        //echo "select * from db_holidaymaster where Holiday='$todaydate' and Statename='$statename'";
        $sql0=mysql_query("select * from db_holidaymaster where Holiday='$todaydate' and Statename='$statename'");
        $row0=mysql_num_rows($sql0);
        if ($row0>0)
        {
            $str="Hol.";
        }

        $jd=cal_to_jd(CAL_GREGORIAN,date('m',strtotime($todaydate)),date('d',strtotime($todaydate)),date('Y',strtotime($todaydate)));
        $dayofweek=(jddayofweek($jd,1));
            // echo $dayofweek."<$$>".$weeklyoff;
        if($dayofweek=="Sunday" && $weeklyoff=="SUNDAY")
        {
         $str="W.O.";
        }
        if($dayofweek=="Monday" && $weeklyoff=="MONDAY")
        {
         $str='W.O.';
        }
        if($dayofweek=="Tuesday" && $weeklyoff=="TUESDAY")
        {
         $str='W.O.';
        }
        if($dayofweek=="Wednesday" && $weeklyoff=="WEDNESDAY")
        {
         $str='W.O.';
        }
        if($dayofweek=="Thursday" && $weeklyoff=="THURSDAY")
        {
         $str='W.O.';
        }
        if($dayofweek=="Friday" && $weeklyoff=="FRIDAY")
        {
         $str='W.O.';
        }
        if($dayofweek=="Saturday" && $weeklyoff=="SATURDAY")
        {
         $str='W.O.';
        }
        //end of code to show todays status
           //  echo $str."<$$>";

        //echo $eid."<>";
       
        $sql11=mysql_query("SELECT * from db_dailyattendance WHERE Today_Date='$todaydate1' and Month='$month' and ID='$eid'");
        //echo("SELECT * from db_dailyattendance WHERE Today_Date='$todaydate1' and Month='$month' and ID='$eid'");
      
       
        $num11=mysql_num_rows($sql11);
        $row11=mysql_fetch_array($sql11);
        $In1=$row11['In1'];
        $In1=substr($In1,0,-3);
        $Out1=$row11['Out1'];
        $Out1=substr($Out1,0,-3);
        $In2=$row11['In2'];
        $In2=substr($In2,0,-3);
        $Out2=$row11['Out2'];
        $Out2=substr($Out2,0,-3);
        $In3=$row11['In3'];
        $In3=substr($In3,0,-3);
        $Out3=$row11['Out3'];
        $Out3=substr($Out3,0,-3);
        $In4=$row11['In4'];
        $In4=substr($In4,0,-3);
        $Out4=$row11['Out4'];
        $Out4=substr($Out4,0,-3);
        $TotalWorking=$row11['TotalWorking'];
        $OT=$row11['OT'];
        $LT_Single=$row11['LT_Double'];
        if($LT_Single == "")
        {
            $LT_Single=$row11['LT_Single'];
        }
        $remarks=$row11['Remarks'];
        $Today_Status=$row11['Today_Status'];
        if($Today_Status == "W.O.")
        {
            $Today_Status="wo";
        }
        if($Today_Status == "Hol.")
        {
            $Today_Status="hol";
        }
        if($Today_Status == "TOUR")
        {
            $Today_Status="Tour";
        }
        if($Today_Status == "Half-Day")
        {
            $Today_Status="halfday";
        }
        if($Today_Status == "AdjW.")
        {
            $Today_Status="AdjW";
        }
        if($Today_Status == "AdjL.")
        {
            $Today_Status="AdjL";
        }
       }
       if($approve_bit==1)
       {
            ?>
        
   <tr style="display: none;">


  <td><input  type="hidden"  id="name1_<? echo $srno?>" name="name1_<? echo $srno?>"  class="textcombosmallnew" onkeyup="" value="<? echo $Name; ?>">
   <input type="hidden" id="staffwrk_<? echo $srno?>" name="staffwrk_<? echo $srno?>" value='<?echo $Staff_Worker; ?>' >&nbsp;&nbsp;<input type="hidden" id="str_<? echo $srno?>" name="str_<? echo $srno?>">
    <input type="hidden" name="str" id='str' value='<?echo $str?>'>
                            <input  type="hidden"  id="empid_<? echo $srno?>" name="empid_<? echo $srno?>"  class="textcombosmallnew" value="<? echo $eid; ?>">
    <input  type="hidden"  id="branch_<? echo $srno?>" name="branch_<? echo $srno?>"  class="textcombosmallnew" value="<? echo $BranchName; ?>">
    <input  type="hidden"  id="status_<? echo $srno?>" name="status_<? echo $srno?>"  class="textcombosmallnew" value="<? echo $Status; ?>">
  </td>


         <td><input  type="hidden"  id="timein1_<? echo $srno?>" name="timein1_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="intime1(event,'<? echo $srno;?>')" value="<? echo $In1; ?>"><input  type="hidden"  id="ampmin1_<? echo $srno?>"  class="textcombosmall">
           <input type="hidden" id="todaystatusbitfortimein1_<? echo $srno;?>" value='0'></td>


        <td><input  type="hidden"  id="timeout1_<? echo $srno?>" name="timeout1_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="outtime1(event,'<? echo $srno;?>')" value="<? echo $Out1; ?>"><input  type="hidden"  id="ampmout1_<? echo $srno?>"  class="textcombosmall"></td>


 <td><input  type="hidden"  id="timein2_<? echo $srno?>" name="timein2_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="intime2(event,'<? echo $srno?>')" value="<? echo $In2; ?>"><input  type="hidden"  id="ampmin2_<? echo $srno?>"  class="textcombosmall"></td>
 <td><input  type="hidden"  id="timeout2_<? echo $srno?>" name="timeout2_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="outtime2(event,'<? echo $srno?>')" value="<? echo $Out2; ?>"><input  type="hidden"  id="ampmout2_<? echo $srno?>"  class="textcombosmall"></td>
         <td><input  type="hidden"  id="timein3_<? echo $srno?>" name="timein3_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="intime3(event,'<? echo $srno?>')" value="<? echo $In3; ?>"><input  type="hidden"  id="ampmin3_<? echo $srno?>"  class="textcombosmall"></td>
        <td><input  type="hidden"  id="timeout3_<? echo $srno?>" name="timeout3_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="outtime3(event,'<? echo $srno?>')" value="<? echo $Out3; ?>"><input  type="hidden"  id="ampmout3_<? echo $srno?>"  class="textcombosmall"></td>
        <td><input  type="hidden"  id="timein4_<? echo $srno?>" name="timein4_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="intime4(event,'<? echo $srno?>')" value="<? echo $In4; ?>"><input  type="hidden"  id="ampmin4_<? echo $srno?>"  class="textcombosmall"></td>
        <td><input  type="hidden"  id="timeout4_<? echo $srno?>" name="timeout4_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="outtime4(event,'<? echo $srno?>')" value="<? echo $Out4; ?>"><input  type="hidden"  id="ampmout4_<? echo $srno?>"  class="textcombosmall"></td>
        <td><input  type="hidden"  class="textcombosmall" id="balancecl_<? echo $srno?>" name="balancecl_<? echo $srno?>" value="<? echo $BalanceCL;?>"  class="textcombo-medium"></td>
        <td><input  type="hidden"  class="textcombosmall" id="balancepl_<? echo $srno?>" name="balancepl_<? echo $srno?>" value="<? echo $BalancePL;?>"  class="textcombo-medium"></td>
        <td><input  type="hidden"  class="textcombosmall" id="balanceml_<? echo $srno?>" name="balanceml_<? echo $srno?>" value="<? echo $BalanceML;?>"  class="textcombo-medium"></td>
         <td><input id="totalwork_<? echo $srno?>" name="totalwork_<? echo $srno?>"  type="hidden" class="textcombosmallnew2" value="<? echo $TotalWorking; ?>"></td>
          <td><input id="overtime_<? echo $srno?>" name="overtime_<? echo $srno?>"  type="hidden" class="textcombosmallnew2" value="<? echo $OT; ?>"></td>
          <td>
                <input id="latehours_<? echo $srno?>" name="latehours_<? echo $srno?>"  type="hidden" class="textcombosmallnew2" value="<? echo $LT_Single; ?>">
          </td>
          <?php
$wo_selected = false;
$ho_selected = false;

if ($str=='W.O.')
 {
    
            $wo_selected = true;
     
}

if($active_inactivebit==1)
{
            $ho_selected = true;

}
?>

<td>
  <select class="selectcombo" id="todaystatus_<? echo $srno?>" name="todaystatus_<? echo $srno?>" onchange="substatus('<?echo $srno;?>');" style='width: 50px' onkeypress="focustoremark(event,'<?echo $srno;?>');">
    <option value="-1"></option>

    <? if($Today_Status == "Present") { ?>
      <option value="Present" selected="selected">Present</option>
    <? } else { ?>
      <option value="Present">Present</option>
    <? } ?>

    <? if($Today_Status == "Absent") { ?>
      <option value="Absent" selected="selected">Absent</option>
    <? } else { ?>
      <option value="Absent">Absent</option>
    <? } ?>

    <? if($Today_Status == "UPL") { ?>
      <option value="UPL" selected="selected">UPL</option>
    <? } else { ?>
      <option value="UPL">UPL</option>
    <? } ?>

    <? if($Today_Status == "PL") { ?>
      <option value="PL" selected="selected">PL</option>
    <? } else { ?>
      <option value="PL">PL</option>
    <? } ?>

    <? if($Today_Status == "hol"|| $ho_selected) { ?>
      <option value="hol" selected="selected">Hol.</option>
    <? } else { ?>
      <option value="hol">Hol.</option>
    <? } ?>

    <? if($Today_Status == "wo" || $wo_selected) { ?>
      <option value="wo" selected="selected">W.O.</option>
    <? } else { ?>
      <option value="wo">W.O.</option>
    <? } ?>

    <? if($Today_Status == "Tour") { ?>
      <option value="Tour" selected="selected">TOUR</option>
    <? } else { ?>
      <option value="Tour">TOUR</option>
    <? } ?>

    <? if($Today_Status == "CL") { ?>
      <option value="CL" selected="selected">CL</option>
    <? } else { ?>
      <option value="CL">CL</option>
    <? } ?>

    <? if($Today_Status == "ML") { ?>
      <option value="ML" selected="selected">ML</option>
    <? } else { ?>
      <option value="ML">ML</option>
    <? } ?>

    <? if($Today_Status == "halfday") { ?>
      <option value="halfday" selected="selected">Half-Day</option>
    <? } else { ?>
      <option value="halfday">Half-Day</option>
    <? } ?>

    <? if($Today_Status == "AdjW.") { ?>
      <option value="AdjW" selected="selected">AdjW.</option>
    <? } else { ?>
      <option value="AdjW">AdjW.</option>
    <? } ?>

    <? if($Today_Status == "AdjL.") { ?>
      <option value="AdjL" selected="selected">AdjL.</option>
    <? } else { ?>
      <option value="AdjL">AdjL.</option>
    <? } ?>

  </select>
</td>
                    <td>
                                <div class="span2" id="halfdaydiv_<? echo $srno?>">
                                 <select class="selectcombo" id="substatus_<? echo $srno?>" name="substatus_<? echo $srno?>" onkeypress="halfdayfocustime1(event);" style="display: none;width: 26px;margin-top: 4px;">

                                </select>
                              </div>
                                <div class="span6"  id="prefixsuffix_<? echo $srno?>" style="display: none;width: 18px;">
                                         <div class="span6">
                                    <label>
                                         <input type="hidden" class="span1" type="radio" id="prefix_<? echo $srno?>" name="rr_<? echo $srno?>" onkeypress="prefixclick(event);">
                                         
                                    </label>
                                   </div>

                                    <div class="span6">
                                    <label>
                                         <input type="hidden" class="span1" type="radio" id="suffix_<? echo $srno?>" name="rr_<? echo $srno?>">
                                         
                                    </label>
                                   </div>
                                   </div>

                              </td>
                               <td>
                <input id="remarks_<? echo $srno;?>" name="remarks_<? echo $srno;?>"  type="hidden" class="textcombosmallnew2" value="<? echo $remarks; ?>">
          </td> 
          <td>
               <div class="span6">
                                    <label>
                                         <input type="hidden" class="span1" type="radio" id="single_<? echo$srno?>" name="singledouble_<? echo $srno?>" >
                                         
                                    </label>
                                   </div>

                                    <div class="span6">
                                    <label>
                                         <input type="hidden" class="span1" type="radio" id="double_<? echo$srno?>" checked="checked" name="singledouble_<? echo $srno?>">
                                         
                                    </label>
                                   </div>
          </td>
                                        </tr>   


                                          
            <?
            $srno++;
          }
          else if($approve_bit==2)
          {
             ?>
        
   <tr>
                                        <td></td>


  <td><input  type="text"  id="name1_<? echo $srno?>" name="name1_<? echo $srno?>"  class="textcombosmallnew" onkeyup="" value="<? echo $Name; ?>" readonly><div id="staffwrk_<? echo $srno?>" name="staffwrk_<? echo $srno?>"><?echo $Staff_Worker; ?>&nbsp;&nbsp;<div id="str_<? echo $srno?>" name="str_<? echo $srno?>"><?echo $str?></div>
                            </div></div>
    <input  type="hidden"  id="empid_<? echo $srno?>" name="empid_<? echo $srno?>"  class="textcombosmallnew" value="<? echo $eid; ?>">
    <input  type="hidden"  id="branch_<? echo $srno?>" name="branch_<? echo $srno?>"  class="textcombosmallnew" value="<? echo $BranchName; ?>">
    <input  type="hidden"  id="status_<? echo $srno?>" name="status_<? echo $srno?>"  class="textcombosmallnew" value="<? echo $Status; ?>">
  </td>


         <td><input  type="text"  id="timein1_<? echo $srno?>" name="timein1_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="intime1(event,'<? echo $srno;?>')" value="<? echo $In1; ?>" readonly><input  type="text"  id="ampmin1_<? echo $srno?>"  class="textcombosmall">
           <input type="hidden" id="todaystatusbitfortimein1_<? echo $srno;?>" value='0'></td>


        <td><input  type="text"  id="timeout1_<? echo $srno?>" name="timeout1_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="outtime1(event,'<? echo $srno;?>')" value="<? echo $Out1; ?>" readonly><input  type="text"  id="ampmout1_<? echo $srno?>"  class="textcombosmall"></td>


 <td><input  type="text"  id="timein2_<? echo $srno?>" name="timein2_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="intime2(event,'<? echo $srno?>')" value="<? echo $In2; ?>" readonly><input  type="text"  id="ampmin2_<? echo $srno?>"  class="textcombosmall"></td>
 <td><input  type="text"  id="timeout2_<? echo $srno?>" name="timeout2_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="outtime2(event,'<? echo $srno?>')" value="<? echo $Out2; ?>" readonly><input  type="text"  id="ampmout2_<? echo $srno?>"  class="textcombosmall"></td>
         <td><input  type="text"  id="timein3_<? echo $srno?>" name="timein3_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="intime3(event,'<? echo $srno?>')" value="<? echo $In3; ?>" readonly><input  type="text"  id="ampmin3_<? echo $srno?>"  class="textcombosmall"></td>
        <td><input  type="text"  id="timeout3_<? echo $srno?>" name="timeout3_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="outtime3(event,'<? echo $srno?>')" value="<? echo $Out3; ?>" readonly><input  type="text"  id="ampmout3_<? echo $srno?>"  class="textcombosmall"></td>
        <td><input  type="text"  id="timein4_<? echo $srno?>" name="timein4_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="intime4(event,'<? echo $srno?>')" value="<? echo $In4; ?>" readonly><input  type="text"  id="ampmin4_<? echo $srno?>"  class="textcombosmall"></td>
        <td><input  type="text"  id="timeout4_<? echo $srno?>" name="timeout4_<? echo $srno?>"  class="textcombosmallnew1" onkeyup="outtime4(event,'<? echo $srno?>')" value="<? echo $Out4; ?>" readonly><input  type="text"  id="ampmout4_<? echo $srno?>"  class="textcombosmall"></td>
        <td><input  type="text"  class="textcombosmall" id="balancecl_<? echo $srno?>" name="balancecl_<? echo $srno?>" value="<? echo $BalanceCL;?>"  class="textcombo-medium" readonly></td>
        <td><input  type="text"  class="textcombosmall" id="balancepl_<? echo $srno?>" name="balancepl_<? echo $srno?>" value="<? echo $BalancePL;?>"  class="textcombo-medium" readonly></td>
        <td><input  type="text"  class="textcombosmall" id="balanceml_<? echo $srno?>" name="balanceml_<? echo $srno?>" value="<? echo $BalanceML;?>"  class="textcombo-medium" readonly></td>
         <td><input id="totalwork_<? echo $srno?>" name="totalwork_<? echo $srno?>"  type="text" class="textcombosmallnew2" value="<? echo $TotalWorking; ?>" readonly></td>
          <td><input id="overtime_<? echo $srno?>" name="overtime_<? echo $srno?>"  type="text" class="textcombosmallnew2" value="<? echo $OT; ?>" readonly></td>
          <td>
                <input id="latehours_<? echo $srno?>" name="latehours_<? echo $srno?>"  type="text" class="textcombosmallnew2" value="<? echo $LT_Single; ?>" readonly>
          </td>
          <?php
$wo_selected = false;
if ($str!='')
 {
            $wo_selected = true;
     
}
?>

<td>
  <select class="selectcombo" id="todaystatus_<? echo $srno?>" name="todaystatus_<? echo $srno?>" onchange="substatus('<?echo $srno;?>');" style='width: 50px' onkeypress="focustoremark(event,'<?echo $srno;?>');">
    <option value="-1"></option>

    <? if($Today_Status == "Present") { ?>
      <option value="Present" selected="selected">Present</option>
    <? } else { ?>
      <option value="Present">Present</option>
    <? } ?>

    <? if($Today_Status == "Absent") { ?>
      <option value="Absent" selected="selected">Absent</option>
    <? } else { ?>
      <option value="Absent">Absent</option>
    <? } ?>

    <? if($Today_Status == "UPL") { ?>
      <option value="UPL" selected="selected">UPL</option>
    <? } else { ?>
      <option value="UPL">UPL</option>
    <? } ?>

    <? if($Today_Status == "PL") { ?>
      <option value="PL" selected="selected">PL</option>
    <? } else { ?>
      <option value="PL">PL</option>
    <? } ?>

    <? if($Today_Status == "hol") { ?>
      <option value="hol" selected="selected">Hol.</option>
    <? } else { ?>
      <option value="hol">Hol.</option>
    <? } ?>

    <? if($Today_Status == "wo" || $wo_selected) { ?>
      <option value="wo" selected="selected">W.O.</option>
    <? } else { ?>
      <option value="wo">W.O.</option>
    <? } ?>

    <? if($Today_Status == "Tour") { ?>
      <option value="Tour" selected="selected">TOUR</option>
    <? } else { ?>
      <option value="Tour">TOUR</option>
    <? } ?>

    <? if($Today_Status == "CL") { ?>
      <option value="CL" selected="selected">CL</option>
    <? } else { ?>
      <option value="CL">CL</option>
    <? } ?>

    <? if($Today_Status == "ML") { ?>
      <option value="ML" selected="selected">ML</option>
    <? } else { ?>
      <option value="ML">ML</option>
    <? } ?>

    <? if($Today_Status == "halfday") { ?>
      <option value="halfday" selected="selected">Half-Day</option>
    <? } else { ?>
      <option value="halfday">Half-Day</option>
    <? } ?>

    <? if($Today_Status == "AdjW.") { ?>
      <option value="AdjW" selected="selected">AdjW.</option>
    <? } else { ?>
      <option value="AdjW">AdjW.</option>
    <? } ?>

    <? if($Today_Status == "AdjL.") { ?>
      <option value="AdjL" selected="selected">AdjL.</option>
    <? } else { ?>
      <option value="AdjL">AdjL.</option>
    <? } ?>

  </select>
</td>                     <td>
                                <div class="span2" id="halfdaydiv_<? echo $srno?>">
                                 <select class="selectcombo" id="substatus_<? echo $srno?>" name="substatus_<? echo $srno?>" onkeypress="halfdayfocustime1(event);" style="display: none;width: 26px;margin-top: 4px;">

                                </select>
                              </div>
                                <div class="span6"  id="prefixsuffix_<? echo $srno?>" style="display: none;width: 18px;">
                                         <div class="span6">
                                    <label>P
                                         <input  class="span1" type="radio" id="prefix_<? echo $srno?>" name="rr_<? echo $srno?>" onkeypress="prefixclick(event);">
                                         
                                    </label>
                                   </div>

                                    <div class="span6">
                                    <label>S
                                         <input  class="span1" type="radio" id="suffix_<? echo $srno?>" name="rr_<? echo $srno?>">
                                         
                                    </label>
                                   </div>
                                   </div>

                              </td>
                               <td>
                <input id="remarks_<? echo $srno;?>" name="remarks_<? echo $srno;?>"  type="text" class="textcombosmallnew2" value="<? echo $remarks; ?>">
          </td> <td>
               <div class="span6">
                                    <label>
                                         <input  class="span1" type="radio" id="single_<? echo$srno?>" name="singledouble_<? echo $srno?>" >
                                         S
                                    </label>
                                   </div>

                                    <div class="span6">
                                    <label>
                                         <input  class="span1" type="radio" id="double_<? echo$srno?>" checked="checked" name="singledouble_<? echo $srno?>">
                                         D
                                    </label>
                                   </div>
          </td>
                                        </tr>   


                                          
            <?
            $srno++;
          }

        }

      ?>
      

        </table>


<!-- 
         <div id="btn1" class="btn-toolbar" style="width: 250px;" align="center">
   
   
   
  
   </div> -->
      <?
    }
 if($oper=="settimesheetorder")
    {
        ?>
        <select class="selectcombo" id="timesheet">
        <?
            $query = mysql_query("select * from db_timesheet WHERE CompanyName='$company_name'  order by TimeSheetName");
        ?>
            <option value="-1"></option>
        <?
        while($row2=mysql_fetch_array($query))
        {
        ?>
            <option onclick="settimesheetvalue('<? echo $row2['TimeSheetName'] ?>');" value="<? echo $row2['TimeSheetName'] ?>"><? echo $row2['TimeSheetName'] ?></option>
        <?
        }
        ?>
        </select>
        <?
    }
    if($oper=="savedetails")
    {   
              set_time_limit(0);

        $user = $_SESSION["status"];
        $flagupdatedaily=0;
        $rowcount=$_REQUEST['rowcount'];

        $timesheet=$_REQUEST['timesheet'];
        $todaydate=$_REQUEST['todaydate'];
        $presuffix=$_REQUEST['presuffix'];
        $singledouble=$_REQUEST['singledouble'];
        $presuffix1=explode(',',$presuffix);
        $singledouble1=explode(',',$singledouble);
        $modifybit=0;

        $todaydate=date('Y-m-d',strtotime($todaydate));
        $todaydate1=date('d',strtotime($todaydate));
        $todaymonth=date('m',strtotime($todaydate));
        $todayyear=date('Y',strtotime($todaydate));

        $month=$todaymonth."/".$todayyear;
        for($j=0;$j<$rowcount;$j++)
       {
        $todaystatus=$_REQUEST['todaystatus_'.$j];
      //  echo $todaystatus."<$$$>";
        if($todaystatus!="-1")
        {
        if($todaystatus=="wo")
        {
            $todaystatus = "W.O.";
        }
        if($todaystatus=="Tour")
        {
            $todaystatus = "TOUR";
        }
        if($todaystatus=="AdjW")
        {
            $todaystatus = "AdjW.";
        }
        if($todaystatus=="AdjL")
        {
            $todaystatus = "AdjL.";
        }
        if($todaystatus=="hol")
        {
            $todaystatus = "Hol.";
        }
        if($todaystatus=="halfday")
        {
            $todaystatus = "Half-Day";
        }
/**/    if($todaystatus=="PL")
        {
            $todaystatus = "PL";
        }
        

        $substatus=$_REQUEST['substatus_'.$j];
        if($substatus == "hupl")
        {
            $substatus="H-UPL";
        }
        if($substatus == "hpl")
        {
            $substatus="H-PL";
        }
        if($substatus == "hcl")
        {
            $substatus="H-CL";
        }
        if($substatus == "hml")
        {
            $substatus="H-ML";
        }

        $presuffix=$presuffix1[$j];
        $singledouble=$singledouble1[$j];
        $timein1=$_REQUEST['timein1_'.$j];
        $timeout1=$_REQUEST['timeout1_'.$j];
        $timein2=$_REQUEST['timein2_'.$j];
        $timeout2=$_REQUEST['timeout2_'.$j];
        $timein3=$_REQUEST['timein3_'.$j];
        $timeout3=$_REQUEST['timeout3_'.$j];
        $timein4=$_REQUEST['timein4_'.$j];
        $timeout4=$_REQUEST['timeout4_'.$j];
        $totalwork=$_REQUEST['totalwork_'.$j];
        $totalwork=str_replace(":",".",$totalwork);
        $overtime=$_REQUEST['overtime_'.$j];
        $overtime=str_replace(":",".",$overtime);
        $latehours=$_REQUEST['latehours_'.$j];
        $latehours=str_replace(":",".",$latehours);
        $remarks=$_REQUEST['remarks_'.$j];
        $empid=$_REQUEST['empid_'.$j];
        $name=$_REQUEST['name1_'.$j];
        $branch=$_REQUEST['branch_'.$j];
        $status=$_REQUEST['status_'.$j];
        $balancecl=$_REQUEST['balancecl_'.$j];
        $BalancePL=$_REQUEST['balancepl_'.$j];
        $balanceml=$_REQUEST['balanceml_'.$j];
        $wohol=$_REQUEST['wohol_'.$j];
        if($wohol == "")
        {
            $wohol="--Nill--";
            if($substatus != "")
            {
              $wohol=$substatus;
            }
        }
              if($substatus != "")
            {
              $wohol=$substatus;
            }
        
        if(($modifybit == 0 && $substatus == "H-PL")||($modifybit == 0 && $todaystatus == "Half-Day"))
        {
            $halfday=mysql_query("select * from db_employeemaster where id='$empid' and Status='$user'");
            $halfrow=mysql_fetch_array($halfday);
            $BalancePL=$halfrow['BalancePL'];
            $BalancePL=$halfrow['BalancePL'];
            $BalancePL=$BalancePL-0.5;
            $updatehalf=mysql_query("update db_employeemaster set BalancePL='$BalancePL' where id='$empid'");
        }
    /*    if($todaystatus == "PL")
        {*/
            $halfday=mysql_query("select * from db_employeemaster where id='$empid' and Status='$user'");
            $halfrow=mysql_fetch_array($halfday);
            $TimeSheet=$halfrow['TimeSheet'];
    /*        $BalancePL=$halfrow['BalancePL'];
            $BalancePL=$BalancePL-1.0;
            $updatepl=mysql_query("update db_employeemaster set BalancePL='$BalancePL' where id='$empid'");
        }*/
            $intlatehours=(int)$latehours/1;
            $modlatehours=$latehours-$intlatehours;
            $lthrs= ($modlatehours*100)/60;
            $latehrs=(float)$intlatehours+$lthrs;
            if($latehrs=="")
            {
              $latehrs="0.00";
            }
            //code for converting 60 percentile to 100%
            $intothours=(int)$overtime/1;
            $modothours=$overtime-$intothours;
            $othrs= ($modothours*100)/60;
            $overtime_data=(float)$intothours+$othrs;


            mysql_query("delete from db_dailyattendance where id='$empid' and CompanyName='$company_name' and Month='$month' and Today_Date='$todaydate1' and BranchName='$branch'");

            if($singledouble == "double")
            {
                $sqlcheckdaily=mysql_query("select * from db_dailyattendance where ID='$empid' and CompanyName='$company_name' and Month='$month' and Today_Date='$todaydate1' and BranchName='$branch'");
                $sqlnumcheck=mysql_num_rows($sqlcheckdaily);
                //echo $sqlnumcheck;
                if($sqlnumcheck > 0)
                {
                    $sql10up=mysql_query("update db_dailyattendance set Name='$name',BranchName='$branch',Status='$status',TimeSheet='$TimeSheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',Month='$month',BalancePL='$BalancePL',LT_Double='$latehours',LTDouble_Data='$latehrs',OT='$overtime',OT_Data='$overtime_data',Other_Status='$wohol',Remarks='$remarks',approve_bit='1' where ID='$empid' and CompanyName='$company_name' and Today_Date='$todaydate1' and BranchName='$branch'");
                }
                else
                {
                    $sql10=mysql_query("insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,Today_Date,Month,BalancePL,LT_Double,LTDouble_Data,OT,OT_Data,Other_Status,Remarks,approve_bit)values
                    ('$empid','$name','$branch','$company_name','$status','$TimeSheet','$todaystatus','$timein1','$timeout1','$timein2','$timeout2','$timein3','$timeout3','$timein4','$timeout4','$totalwork','$todaydate1','$month','$BalancePL','$latehours','$latehrs','$overtime','$overtime_data','$wohol','$remarks','1')");

                }
            }
            else
            {
                $sqlcheckdaily=mysql_query("select * from db_dailyattendance where ID='$empid' and CompanyName='$company_name' and Month='$month' and Today_Date='$todaydate1' and BranchName='$branch' ");
                $sqlnumcheck=mysql_num_rows($sqlcheckdaily);
                if($sqlnumcheck > 0)
                {
                    $sql10up=mysql_query("update db_dailyattendance set Name='$name',BranchName='$branch',Status='$status',TimeSheet='$TimeSheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',Month='$month',BalancePL='$BalancePL',LT_Single='$latehours',LTSingle_Data='$latehrs',OT='$overtime',OT_Data='$overtime_data',Other_Status='$wohol',Remarks='$remarks',approve_bit='1' where ID='$empid' and CompanyName='$company_name' and Today_Date='$todaydate1' and BranchName='$branch'");
                }
                else
                {
                    $sql10=mysql_query("insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,Today_Date,Month,BalancePL,LT_Single,LTSingle_Data,OT,OT_Data,Other_Status,Remarks) values
                    ('$empid','$name','$branch','$company_name','$status','$TimeSheet','$todaystatus','$timein1','$timeout1','$timein2','$timeout2','$timein3','$timeout3','$timein4','$timeout4','$totalwork','$todaydate1','$month','$BalancePL','$latehours','$latehrs','$overtime','$overtime_data','$wohol','$remarks')");


                }
            }
        //}
        $a=0;
        //echo "select * from db_dailyattendance where ID='$empid' and CompanyName='$company_name' and Month='$month' order by ID";
        $sqldaily=mysql_query("select * from db_dailyattendance where ID='$empid' and CompanyName='$company_name' and Month='$month' 
          and BranchName='$branch' order by Today_Date");
        $sqlnum=mysql_num_rows($sqldaily);
        if($sqlnum > 0)
        {
            while($sqlrow=mysql_fetch_array($sqldaily))
            {
                $Today_Date=$sqlrow['Today_Date'];
                $Today_Status=$sqlrow['Today_Status'];
                $Other_Status=$sqlrow['Other_Status'];

                //echo $Today_Date.$Other_Status;
                if($Today_Date == "1")
                {
                    if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                    {
                        $D1=$Other_Status;
                    }
                    else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                    {
                        $D1="P";
                    }
                    else if($Today_Status == "Absent")
                    {
                        $D1="A";
                    }
                    else if($Today_Status == "AdjL.")
                    {
                        $D1="P";
                    }
                    else if($Today_Status == "AdjW.")
                    {
                        $D1=$Other_Status;
                    }
                    else if($Today_Status == "W.O.")
                    {
                        $D1="W.O.";
                    }
                    else if($Today_Status == "Hol.")
                    {
                        $D1="Hol.";
                    }
                    else if($Today_Status == "PL")
                    {
                        $D1="PL";
                    }
                    else if($Today_Status == "ML")
                    {
                        $D1="ML";
                    }
                    else if($Today_Status == "CL")
                    {
                        $D1="CL";
                    }
                    else if($Today_Status == "Half-Day")
                    {
                        if($Other_Status == "H-UPL")
                        {
                            $D1="P/2";
                        }
                        else if($Other_Status == "H-PL")
                        {
                            $D1="PL/2";
                        }
                        else if($Other_Status == "H-CL")
                        {
                            $D1="CL/2";
                        }
                        else if($Other_Status == "H-ML")
                        {
                            $D1="ML/2";
                        }
                        else
                        {
                            $D1="PL/2";
                        }
                    }
                    else if($Today_Status == "TOUR")
                    {
                        $D1="T";
                    }
                    else if($Today_Status == "UPL")
                    {
                        $D1=$Today_Status;
                    }
                }
                if($Today_Date == "2")
                {
                    if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                    {
                        $D2=$Other_Status;
                    }
                    else if($Today_Status == "Present" && ($Other_Status == "--Nill--"|| $Other_Status == "select"))
                    {
                        $D2="P";
                    }
                    else if($Today_Status == "Absent")
                    {
                        $D2="A";
                    }
                    else if($Today_Status == "Present")
                    {
                        $D2="P";
                    }
                    else if($Today_Status == "AdjL.")
                    {
                        $D2="P";
                    }
                    else if($Today_Status == "AdjW.")
                    {
                        $D2=$Other_Status;
                    }
                    else if($Today_Status == "W.O.")
                    {
                        $D2="W.O.";
                    }
                    else if($Today_Status == "Hol.")
                    {
                        $D2="Hol.";
                    }
                    else if($Today_Status == "PL")
                    {
                        $D2="PL";
                    }
                    else if($Today_Status == "ML")
                    {
                        $D2="ML";
                    }
                    else if($Today_Status == "CL")
                    {
                        $D2="CL";
                    }
                    else if($Today_Status == "Half-Day")
                    {
                        if($Other_Status == "H-UPL")
                        {
                            $D2="P/2";
                        }
                        else if($Other_Status == "H-PL")
                        {
                            $D2="PL/2";
                        }
                        else if($Other_Status == "H-CL")
                        {
                            $D2="CL/2";
                        }
                        else if($Other_Status == "H-ML")
                        {
                            $D2="ML/2";
                        }
                    }
                    else if($Today_Status == "TOUR")
                    {
                        $D2="T";
                    }
                    else if($Today_Status == "UPL")
                    {
                        $D2=$Today_Status;
                    }
                }
                if($Today_Date == "3")
                {
                    if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                    {
                        $D3=$Other_Status;
                    }
                    else if($Today_Status == "Present" && ($Other_Status == "--Nill--"|| $Other_Status == "select"))
                    {
                        $D3="P";
                    }
                    else if($Today_Status == "Absent")
                    {
                        $D3="A";
                    }
                    else if($Today_Status == "AdjL.")
                    {
                        $D3="P";
                    }
                    else if($Today_Status == "AdjW.")
                    {
                        $D3=$Other_Status;
                    }
                    else if($Today_Status == "W.O.")
                    {
                        $D3="W.O.";
                    }
                    else if($Today_Status == "Hol.")
                    {
                        $D3="Hol.";
                    }
                    else if($Today_Status == "PL")
                    {
                        $D3="PL";
                    }
                    else if($Today_Status == "ML")
                    {
                        $D3="ML";
                    }
                    else if($Today_Status == "CL")
                    {
                        $D3="CL";
                    }
                    else if($Today_Status == "Half-Day")
                    {
                        if($Other_Status == "H-UPL")
                        {
                            $D3="P/2";
                        }
                        else if($Other_Status == "H-PL")
                        {
                            $D3="PL/2";
                        }
                        else if($Other_Status == "H-CL")
                        {
                            $D3="CL/2";
                        }
                        else if($Other_Status == "H-ML")
                        {
                            $D3="ML/2";
                        }
                    }
                    else if($Today_Status == "TOUR")
                    {
                        $D3="T";
                    }
                    else if($Today_Status == "UPL")
                    {
                        $D3=$Today_Status;
                    }
                }
                if($Today_Date == "4")
                {
                    if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                    {
                        $D4=$Other_Status;
                    }
                    else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                    {
                        $D4="P";
                    }
                    else if($Today_Status == "Absent")
                    {
                        $D4="A";
                    }
                    else if($Today_Status == "AdjL.")
                    {
                        $D4="P";
                    }
                    else if($Today_Status == "AdjW.")
                    {
                        $D4=$Other_Status;
                    }
                    else if($Today_Status == "W.O.")
                    {
                        $D4="W.O.";
                    }
                    else if($Today_Status == "Hol.")
                    {
                        $D4="Hol.";
                    }
                    else if($Today_Status == "PL")
                    {
                        $D4="PL";
                    }
                    else if($Today_Status == "ML")
                    {
                        $D4="ML";
                    }
                    else if($Today_Status == "CL")
                    {
                        $D4="CL";
                    }
                    else if($Today_Status == "Half-Day")
                    {
                        if($Other_Status == "H-UPL")
                        {
                            $D4="P/2";
                        }
                        else if($Other_Status == "H-PL")
                        {
                            $D4="PL/2";
                        }
                        else if($Other_Status == "H-CL")
                        {
                            $D4="CL/2";
                        }
                        else if($Other_Status == "H-ML")
                        {
                            $D4="ML/2";
                        }
                    }
                    else if($Today_Status == "TOUR")
                    {
                        $D4="T";
                    }
                    else if($Today_Status == "UPL")
                    {
                        $D4=$Today_Status;
                    }
                }
                if($Today_Date == "5")
                {
                    if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                    {
                        $D5=$Other_Status;
                    }
                    else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                    {
                        $D5="P";
                    }
                    else if($Today_Status == "Absent")
                    {
                        $D5="A";
                    }
                    else if($Today_Status == "AdjL.")
                    {
                        $D5="P";
                    }
                    else if($Today_Status == "AdjW.")
                    {
                        $D5=$Other_Status;
                    }
                    else if($Today_Status == "W.O.")
                    {
                        $D5="W.O.";
                    }
                    else if($Today_Status == "Hol.")
                    {
                        $D5="Hol.";
                    }
                    else if($Today_Status == "PL")
                    {
                        $D5="PL";
                    }
                    else if($Today_Status == "ML")
                    {
                        $D5="ML";
                    }
                    else if($Today_Status == "CL")
                    {
                        $D5="CL";
                    }
                    else if($Today_Status == "Half-Day")
                    {
                        if($Other_Status == "H-UPL")
                        {
                            $D5="P/2";
                        }
                        else if($Other_Status == "H-PL")
                        {
                            $D5="PL/2";
                        }
                        else if($Other_Status == "H-CL")
                        {
                            $D5="CL/2";
                        }
                        else if($Other_Status == "H-ML")
                        {
                            $D5="ML/2";
                        }
                    }
                    else if($Today_Status == "TOUR")
                    {
                        $D5="T";
                    }
                    else if($Today_Status == "UPL")
                    {
                        $D5=$Today_Status;
                    }
                }
                if($Today_Date == "6")
                {
                    if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                    {
                        $D6=$Other_Status;
                    }
                    else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                    {
                        $D6="P";
                    }
                    else if($Today_Status == "Absent")
                    {
                        $D6="A";
                    }
                    else if($Today_Status == "AdjL.")
                    {
                        $D6="P";
                    }
                    else if($Today_Status == "AdjW.")
                    {
                        $D6=$Other_Status;
                    }
                    else if($Today_Status == "W.O.")
                    {
                        $D6="W.O.";
                    }
                    else if($Today_Status == "Hol.")
                    {
                        $D6="Hol.";
                    }
                    else if($Today_Status == "PL")
                    {
                    $D6="PL";
                    }
                    else if($Today_Status == "ML")
                    {
                        $D6="ML";
                    }
                    else if($Today_Status == "CL")
                    {
                        $D6="CL";
                    }
                    else if($Today_Status == "Half-Day")
                    {
                        if($Other_Status == "H-UPL")
                        {
                            $D6="P/2";
                        }
                        else if($Other_Status == "H-PL")
                        {
                            $D6="PL/2";
                        }
                        else if($Other_Status == "H-CL")
                        {
                            $D6="CL/2";
                        }
                        else if($Other_Status == "H-ML")
                        {
                            $D6="ML/2";
                        }
                    }
                    else if($Today_Status == "TOUR")
                    {
                        $D6="T";
                    }
                    else if($Today_Status == "UPL")
                    {
                        $D6=$Today_Status;
                    }
                }
                if($Today_Date == "7")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D7=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D7="P";
                }
                else if($Today_Status == "Absent")
                {
                $D7="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D7="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D7=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D7="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D7="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D7="PL";
                }
                else if($Today_Status == "ML")
                {
                $D7="ML";
                }
                else if($Today_Status == "CL")
                {
                $D7="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D7="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D7="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D7="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D7="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D7="T";
                }
                else if($Today_Status == "UPL")
                {
                $D7=$Today_Status;
                }
                }
                if($Today_Date == "8")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D8=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D8="P";
                }
                else if($Today_Status == "Absent")
                {
                $D8="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D8="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D8=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D8="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D8="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D8="PL";
                }
                else if($Today_Status == "ML")
                {
                $D8="ML";
                }
                else if($Today_Status == "CL")
                {
                $D8="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D8="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D8="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D8="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D8="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D8="T";
                }
                else if($Today_Status == "UPL")
                {
                $D8=$Today_Status;
                }
                }
                if($Today_Date == "9")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D9=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D9="P";
                }
                else if($Today_Status == "Absent")
                {
                $D9="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D9="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D9=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D9="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D9="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D9="PL";
                }
                else if($Today_Status == "ML")
                {
                $D9="ML";
                }
                else if($Today_Status == "CL")
                {
                $D9="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D9="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D9="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D9="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D9="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D9="T";
                }
                else if($Today_Status == "UPL")
                {
                $D9=$Today_Status;
                }
                }
                if($Today_Date == "10")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D10=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D10="P";
                }
                else if($Today_Status == "Absent")
                {
                $D10="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D10="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D10=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D10="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D10="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D10="PL";
                }
                else if($Today_Status == "ML")
                {
                $D10="ML";
                }
                else if($Today_Status == "CL")
                {
                $D10="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D10="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D10="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D10="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D10="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D10="T";
                }
                else if($Today_Status == "UPL")
                {
                $D10=$Today_Status;
                }
                }
                if($Today_Date == "11")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D11=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D11="P";
                }
                else if($Today_Status == "Absent")
                {
                $D11="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D11="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D11=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D11="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D11="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D11="PL";
                }
                else if($Today_Status == "ML")
                {
                $D11="ML";
                }
                else if($Today_Status == "CL")
                {
                $D11="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D11="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D11="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D11="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D11="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D11="T";
                }
                else if($Today_Status == "UPL")
                {
                $D11=$Today_Status;
                }
                }
                if($Today_Date == "12")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D12=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D12="P";
                }
                else if($Today_Status == "Absent")
                {
                $D12="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D12="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D12=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D12="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D12="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D12="PL";
                }
                else if($Today_Status == "ML")
                {
                $D12="ML";
                }
                else if($Today_Status == "CL")
                {
                $D12="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D12="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D12="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D12="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D12="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D12="T";
                }
                else if($Today_Status == "UPL")
                {
                $D12=$Today_Status;
                }
                }
                if($Today_Date == "13")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D13=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D13="P";
                }
                else if($Today_Status == "Absent")
                {
                $D13="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D13="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D13=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D13="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D13="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D13="PL";
                }
                else if($Today_Status == "ML")
                {
                $D13="ML";
                }
                else if($Today_Status == "CL")
                {
                $D13="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D13="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D13="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D13="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D13="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D13="T";
                }
                else if($Today_Status == "UPL")
                {
                $D13=$Today_Status;
                }
                }
                if($Today_Date == "14")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D14=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D14="P";
                }
                else if($Today_Status == "Absent")
                {
                $D14="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D14="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D14=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D14="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D14="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D14="PL";
                }
                else if($Today_Status == "ML")
                {
                $D14="ML";
                }
                else if($Today_Status == "CL")
                {
                $D14="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D14="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D14="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D14="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D14="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D14="T";
                }
                else if($Today_Status == "UPL")
                {
                $D14=$Today_Status;
                }
                }
                if($Today_Date == "15")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D15=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D15="P";
                }
                else if($Today_Status == "Absent")
                {
                $D15="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D15="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D15=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D15="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D15="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D15="PL";
                }
                else if($Today_Status == "ML")
                {
                $D15="ML";
                }
                else if($Today_Status == "CL")
                {
                $D15="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D15="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D15="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D15="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D15="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D15="T";
                }
                else if($Today_Status == "UPL")
                {
                $D15=$Today_Status;
                }
                }
                if($Today_Date == "16")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D16=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D16="P";
                }
                else if($Today_Status == "Absent")
                {
                $D16="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D16="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D16=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D16="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D16="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D16="PL";
                }
                else if($Today_Status == "ML")
                {
                $D16="ML";
                }
                else if($Today_Status == "CL")
                {
                $D16="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D16="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D16="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D16="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D16="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D16="T";
                }
                else if($Today_Status == "UPL")
                {
                $D16=$Today_Status;
                }
                }
                if($Today_Date == "17")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D17=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D17="P";
                }
                else if($Today_Status == "Absent")
                {
                $D17="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D17="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D17=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D17="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D17="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D17="PL";
                }
                else if($Today_Status == "ML")
                {
                $D17="ML";
                }
                else if($Today_Status == "CL")
                {
                $D17="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D17="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D17="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D17="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D17="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D17="T";
                }
                else if($Today_Status == "UPL")
                {
                $D17=$Today_Status;
                }
                }
                if($Today_Date == "18")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D18=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D18="P";
                }
                else if($Today_Status == "Absent")
                {
                $D18="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D18="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D18=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D18="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D18="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D18="PL";
                }
                else if($Today_Status == "ML")
                {
                $D18="ML";
                }
                else if($Today_Status == "CL")
                {
                $D18="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D18="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D18="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D18="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D18="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D18="T";
                }
                else if($Today_Status == "UPL")
                {
                $D18=$Today_Status;
                }
                }
                if($Today_Date == "19")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D19=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D19="P";
                }
                else if($Today_Status == "Absent")
                {
                $D19="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D19="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D19=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D19="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D19="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D19="PL";
                }
                else if($Today_Status == "ML")
                {
                $D19="ML";
                }
                else if($Today_Status == "CL")
                {
                $D19="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D19="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D19="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D19="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D19="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D19="T";
                }
                else if($Today_Status == "UPL")
                {
                $D19=$Today_Status;
                }
                }
                if($Today_Date == "20")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D20=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D20="P";
                }
                else if($Today_Status == "Absent")
                {
                $D20="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D20="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D20=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D20="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D20="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D20="PL";
                }
                else if($Today_Status == "ML")
                {
                $D20="ML";
                }
                else if($Today_Status == "CL")
                {
                $D20="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D20="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D20="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D20="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D20="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D20="T";
                }
                else if($Today_Status == "UPL")
                {
                $D20=$Today_Status;
                }
                }
                if($Today_Date == "21")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D21=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D21="P";
                }
                else if($Today_Status == "Absent")
                {
                $D21="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D21="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D21=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D21="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D21="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D21="PL";
                }
                else if($Today_Status == "ML")
                {
                $D21="ML";
                }
                else if($Today_Status == "CL")
                {
                $D21="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D21="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D21="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D21="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D21="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D21="T";
                }
                else if($Today_Status == "UPL")
                {
                $D21=$Today_Status;
                }
                }
                if($Today_Date == "22")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D22=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D22="P";
                }
                else if($Today_Status == "Absent")
                {
                $D22="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D22="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D22=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D22="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D22="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D22="PL";
                }
                else if($Today_Status == "ML")
                {
                $D22="ML";
                }
                else if($Today_Status == "CL")
                {
                $D22="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D22="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D22="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D22="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D22="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D22="T";
                }
                else if($Today_Status == "UPL")
                {
                $D22=$Today_Status;
                }
                }
                if($Today_Date == "23")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D23=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D23="P";
                }
                else if($Today_Status == "Absent")
                {
                $D23="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D23="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D23=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D23="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D23="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D23="PL";
                }
                else if($Today_Status == "ML")
                {
                $D23="ML";
                }
                else if($Today_Status == "CL")
                {
                $D23="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D23="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D23="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D23="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D23="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D23="T";
                }
                else if($Today_Status == "UPL")
                {
                $D23=$Today_Status;
                }
                }
                if($Today_Date == "24")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D24=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D24="P";
                }
                else if($Today_Status == "Absent")
                {
                $D24="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D24="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D24=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D24="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D24="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D24="PL";
                }
                else if($Today_Status == "ML")
                {
                $D24="ML";
                }
                else if($Today_Status == "CL")
                {
                $D24="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D24="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D24="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D24="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D24="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D24="T";
                }
                else if($Today_Status == "UPL")
                {
                $D24=$Today_Status;
                }
                }
                if($Today_Date == "25")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D25=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D25="P";
                }
                else if($Today_Status == "Absent")
                {
                $D25="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D25="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D25=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D25="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D25="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D25="PL";
                }
                else if($Today_Status == "ML")
                {
                $D25="ML";
                }
                else if($Today_Status == "CL")
                {
                $D25="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D25="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D25="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D25="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D25="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D25="T";
                }
                else if($Today_Status == "UPL")
                {
                $D25=$Today_Status;
                }
                }
                if($Today_Date == "26")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D26=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D26="P";
                }
                else if($Today_Status == "Absent")
                {
                $D26="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D26="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D26=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D26="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D26="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D26="PL";
                }
                else if($Today_Status == "ML")
                {
                $D26="ML";
                }
                else if($Today_Status == "CL")
                {
                $D26="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D26="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D26="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D26="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D26="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D26="T";
                }
                else if($Today_Status == "UPL")
                {
                $D26=$Today_Status;
                }
                }
                if($Today_Date == "27")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D27=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D27="P";
                }
                else if($Today_Status == "Absent")
                {
                $D27="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D27="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D27=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D27="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D27="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D27="PL";
                }
                else if($Today_Status == "ML")
                {
                $D27="ML";
                }
                else if($Today_Status == "CL")
                {
                $D27="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D27="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D27="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D27="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D27="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D27="T";
                }
                else if($Today_Status == "UPL")
                {
                $D27=$Today_Status;
                }
                }
                if($Today_Date == "28")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D28=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D28="P";
                }
                else if($Today_Status == "Absent")
                {
                $D28="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D28="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D28=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D28="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D28="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D28="PL";
                }
                else if($Today_Status == "ML")
                {
                $D28="ML";
                }
                else if($Today_Status == "CL")
                {
                $D28="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D28="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D28="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D28="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D28="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D28="T";
                }
                else if($Today_Status == "UPL")
                {
                $D28=$Today_Status;
                }
                }
                if($Today_Date == "29")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D29=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D29="P";
                }
                else if($Today_Status == "Absent")
                {
                $D29="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D29="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D29=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D29="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D29="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D29="PL";
                }
                else if($Today_Status == "ML")
                {
                $D29="ML";
                }
                else if($Today_Status == "CL")
                {
                $D29="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D29="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D29="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D29="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D29="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D29="T";
                }
                else if($Today_Status == "UPL")
                {
                $D29=$Today_Status;
                }
                }
                if($Today_Date == "30")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                {
                $D30=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D30="P";
                }
                else if($Today_Status == "Absent")
                {
                $D30="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D30="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D30=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D30="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D30="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D30="PL";
                }
                else if($Today_Status == "ML")
                {
                $D30="ML";
                }
                else if($Today_Status == "CL")
                {
                $D30="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D30="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D30="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D30="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D30="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D30="T";
                }
                else if($Today_Status == "UPL")
                {
                $D30=$Today_Status;
                }
                }
                if($Today_Date == "31")
                {
                if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol." ))
                {
                $D31=$Other_Status;
                }
                else if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
                {
                $D31="P";
                }
                else if($Today_Status == "Absent")
                {
                $D31="A";
                }
                else if($Today_Status == "AdjL.")
                {
                $D31="P";
                }
                else if($Today_Status == "AdjW.")
                {
                $D31=$Other_Status;
                }
                else if($Today_Status == "W.O.")
                {
                $D31="W.O.";
                }
                else if($Today_Status == "Hol.")
                {
                $D31="Hol.";
                }
                else if($Today_Status == "PL")
                {
                $D31="PL";
                }
                else if($Today_Status == "ML")
                {
                $D31="ML";
                }
                else if($Today_Status == "CL")
                {
                $D31="CL";
                }
                else if($Today_Status == "Half-Day")
                {
                if($Other_Status == "H-UPL")
                {
                $D31="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                $D31="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                $D31="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                $D31="ML/2";
                }
                }
                else if($Today_Status == "TOUR")
                {
                $D31="T";
                }
                else if($Today_Status == "UPL")
                {
                $D31=$Today_Status;
                }
                }

               if($Today_Status == "Present" && $Other_Status == "W.O.")
               {
                    $d=$d + 1;
               }

               if($Today_Status == "Present" && ($Other_Status == "--Nill--" || $Other_Status == "select"|| $Other_status="H-PL"))
               {

                    $a=$a+1;
               }
               else if($Today_Status == "TOUR")
               {
                    $a=$a + 1;
               }
               else if($Today_Status == "W.O.")
               {
                    $d=$d + 1;
               }
               else if($Today_Status == "AdjL.")
               {
                    $a=$a + 1;
               }
               else if($Today_Status == "UPL")
               {
                    $e=$e + 1;
               }
               else if($Today_Status == "Absent")
               {
                    $e=$e + 1;
                                     // echo $e;

               }
//echo $Today_Status."<@@>";
               if($Today_Status == "Present" && $Other_Status == "Hol.")
               {
                    $b=$b+1;

               }
               if($Today_Status == "AdjW." && $Other_Status == "W.O.")
               {
                    $d=$d+1;
               }
               if($Today_Status == "AdjW." && $Other_Status == "Hol.")
               {
                    $b=$b+1;
               }
         //      echo $Other_Status."<@@>";

               if($Today_Status == "Hol.")
               {
                    $b=$b+1;
                                              //  echo $b."<@@>";

               }
               if($Today_Status == "Absent" && $Other_Status == "UPL")
               {
                    $e=$e+1;
               }
               if($Today_Status == "PL" || $Today_Status == "CL" || $Today_Status == "ML")
               {
                    $e=$e + 1;
               }
               if($Today_Status == "PL")
               {
                $g=$g+1;
               }
               if($Today_Status == "CL")
               {
                $h=$h+1;
               }
               if($Today_Status == "Half-Day")
               {
                  if($Other_Status == "H-PL")
                  {
                      $a=$a+0.5;
                      $c=$c+0.5;
                      $g=$g+0.5;
                  }
                  if($Other_Status == "H-UPL")
                  {
                      $a=$a+0.5;
                      $e=$e+0.5;
                      $g=$g+0.5;
                  }
                  if($Other_Status == "H-CL")
                  {
                      $a=$a+0.5;
                      $c=$c+0.5;
                      $h=$h+0.5;
                  }
                  if($Other_Status == "H-UCL")
                  {
                      $a=$a+0.5;
                      $e=$e+0.5;
                      $h=$h+0.5;
                  }
                  if($Other_Status == "H-ML")
                  {
                      $a=$a+0.5;
                      $c=$c+0.5;
                  }
                  if($Other_Status == "H-UML")
                  {
                      $a=$a+0.5;
                      $e=$e+0.5;
                  }
                  if($Other_Status == "--Nill--")
                  {
                      $a=$a+0.5;
                      $c=$c+0.5;
                  }
               }
            }
        }
        $f=$a + $b + $c + $d + $e;
        $a=0;

        if($D1=='P' || $D1=='p' || $D1=='T'){ $a=$a+1.00; }  if($D1=='PL/2' || $D1=='P/2'){ $a=$a+0.50;}
        if($D2=='P' || $D2=='p' || $D2=='T'){ $a=$a+1.00; }  if($D2=='PL/2' || $D2=='P/2'){ $a=$a+0.50;}
        if($D3=='P' || $D3=='p' || $D3=='T'){ $a=$a+1.00; }  if($D3=='PL/2' || $D3=='P/2'){ $a=$a+0.50;}
        if($D4=='P' || $D4=='p' || $D4=='T'){ $a=$a+1.00; }  if($D4=='PL/2' || $D4=='P/2'){ $a=$a+0.50;}
        if($D5=='P' || $D5=='p' || $D5=='T'){ $a=$a+1.00; }  if($D5=='PL/2' || $D5=='P/2'){ $a=$a+0.50;}
        if($D6=='P' || $D6=='p' || $D6=='T'){ $a=$a+1.00; }  if($D6=='PL/2' || $D6=='P/2'){ $a=$a+0.50;}
        if($D7=='P' || $D7=='p' || $D7=='T'){ $a=$a+1.00; }  if($D7=='PL/2' || $D7=='P/2'){ $a=$a+0.50;}
        if($D8=='P' || $D8=='p' || $D8=='T'){ $a=$a+1.00; }  if($D8=='PL/2' || $D8=='P/2'){ $a=$a+0.50;}
        if($D9=='P' || $D9=='p' || $D9=='T'){ $a=$a+1.00; }  if($D9=='PL/2' || $D9=='P/2'){ $a=$a+0.50;}
        if($D10=='P' || $D10=='p' || $D10=='T'){ $a=$a+1.00; }  if($D10=='PL/2' || $D10=='P/2'){ $a=$a+0.50;}
        if($D11=='P' || $D11=='p' || $D11=='T'){ $a=$a+1.00; }  if($D11=='PL/2' || $D11=='P/2'){ $a=$a+0.50;}
        if($D12=='P' || $D12=='p' || $D12=='T'){ $a=$a+1.00; }  if($D12=='PL/2' || $D12=='P/2'){ $a=$a+0.50;}
        if($D13=='P' || $D13=='p' || $D13=='T'){ $a=$a+1.00; }  if($D13=='PL/2' || $D13=='P/2'){ $a=$a+0.50;}
        if($D14=='P' || $D14=='p' || $D14=='T'){ $a=$a+1.00; }  if($D14=='PL/2' || $D14=='P/2'){ $a=$a+0.50;}
        if($D15=='P' || $D15=='p' || $D15=='T'){ $a=$a+1.00; }  if($D15=='PL/2' || $D15=='P/2'){ $a=$a+0.50;}
        if($D16=='P' || $D16=='p' || $D16=='T'){ $a=$a+1.00; }  if($D16=='PL/2' || $D16=='P/2'){ $a=$a+0.50;}
        if($D17=='P' || $D17=='p' || $D17=='T'){ $a=$a+1.00; }  if($D17=='PL/2' || $D17=='P/2'){ $a=$a+0.50;}
        if($D18=='P' || $D18=='p' || $D18=='T'){ $a=$a+1.00; }  if($D18=='PL/2' || $D18=='P/2'){ $a=$a+0.50;}
        if($D19=='P' || $D19=='p' || $D19=='T'){ $a=$a+1.00; }  if($D19=='PL/2' || $D19=='P/2'){ $a=$a+0.50;}
        if($D20=='P' || $D20=='p' || $D20=='T'){ $a=$a+1.00; }  if($D20=='PL/2' || $D20=='P/2'){ $a=$a+0.50;}
        if($D21=='P' || $D21=='p' || $D21=='T'){ $a=$a+1.00; }  if($D21=='PL/2' || $D21=='P/2'){ $a=$a+0.50;}
        if($D22=='P' || $D22=='p' || $D22=='T'){ $a=$a+1.00; }  if($D22=='PL/2' || $D22=='P/2'){ $a=$a+0.50;}
        if($D23=='P' || $D23=='p' || $D23=='T'){ $a=$a+1.00; }  if($D23=='PL/2' || $D23=='P/2'){ $a=$a+0.50;}
        if($D24=='P' || $D24=='p' || $D24=='T'){ $a=$a+1.00; }  if($D24=='PL/2' || $D24=='P/2'){ $a=$a+0.50;}
        if($D25=='P' || $D25=='p' || $D25=='T'){ $a=$a+1.00; }  if($D25=='PL/2' || $D25=='P/2'){ $a=$a+0.50;}
        if($D26=='P' || $D26=='p' || $D26=='T'){ $a=$a+1.00; }  if($D26=='PL/2' || $D26=='P/2'){ $a=$a+0.50;}
        if($D27=='P' || $D27=='p' || $D27=='T'){ $a=$a+1.00; }  if($D27=='PL/2' || $D27=='P/2'){ $a=$a+0.50;}
        if($D28=='P' || $D28=='p' || $D28=='T'){ $a=$a+1.00; }  if($D28=='PL/2' || $D28=='P/2'){ $a=$a+0.50;}
        if($D29=='P' || $D29=='p' || $D29=='T'){ $a=$a+1.00; }  if($D29=='PL/2' || $D29=='P/2'){ $a=$a+0.50;}
        if($D30=='P' || $D30=='p' || $D30=='T'){ $a=$a+1.00; }  if($D30=='PL/2' || $D30=='P/2'){ $a=$a+0.50;}
        if($D31=='P' || $D31=='p' || $D31=='T'){ $a=$a+1.00; }  if($D31=='PL/2' || $D31=='P/2'){ $a=$a+0.50;}

        /* $f=$a + $b + $c + $e;  */
        if($a=='')
        {
          $a=0.00;  
        }
        if($b=='')
        {
          $b=0.00;  
        }
        if($c=='')
        {
          $c=0.00;  
        }
        if($d=='')
        {
          $d=0.00;  
        }
        if($e=='')
        {
          $e=0.00;  
        }
        if($f=='')
        {
          $f=0.00;  
        }
        if($g=='')
        {
          $g=0.00;  
        }
        if($h=='')
        {
          $h=0.00;  
        }

        $sqldel=mysql_query("delete from monthlychildattend where CompanyName='$company_name' and ID='$empid' and Month='$month' and BranchName='$branch'");

        $sqlinsert=mysql_query("insert into monthlychildattend (ID,Name,BranchName,CompanyName,Month,D1,D2,D3,D4,D5,D6,D7,D8,D9,D10,D11,D12,D13,D14,D15,D16,D17,D18,D19,D20,D21,D22,D23,D24,D25,D26,D27,D28,D29,D30,D31,Working,Holiday,Leave1,WeeklyOff,Absent,Total,PL_leave,CL_leave) values('$empid','$name','$branch','$company_name','$month','$D1','$D2','$D3','$D4','$D5','$D6','$D7','$D8','$D9','$D10','$D11','$D12','$D13','$D14','$D15','$D16','$D17','$D18','$D19','$D20','$D21','$D22','$D23','$D24','$D25','$D26','$D27','$D28','$D29','$D30','$D31','$a','$b','$c','$d','$e','$f','$g','$h')");







       

        //for saving in monthlywage
        $OTHoursWorked = 0;
        $LTDoubleHours = 0;
        $LTSingleHours = 0;

        $basic = 0;
        $da = 0;
        $sqlmonth=mysql_query("select add_arrears,ded_other,ded_lic,ded_rdamount,ded_tds,ded_advance from db_monthlywage where id ='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'");
        $rowwage=mysql_fetch_array($sqlmonth);
        $add_arrears=$rowwage['add_arrears'];
        $ded_other=$rowwage['ded_other'];
        $ded_lic=$rowwage['ded_lic'];
        $ded_rdamount=$rowwage['ded_rdamount'];
        $ded_tds=$rowwage['ded_tds'];
        $ded_advance=$rowwage['ded_advance'];
        // echo "select ID from db_dailyattendance where CompanyName='$company_name',Today_Date='$todaydate1',Month='$month'";
        $sqlcheck=mysql_query("select ID from db_dailyattendance where CompanyName='$company_name' and Today_Date='$todaydate1' and Month='$month'");
        $numcheck=mysql_num_rows($sqlcheck);
        if($numcheck < 0)
        {
            $res=1;
        }
        else
        {
            $res=2;
        }

        if($res == 1)
        {
            $sqlemp=mysql_query("select basic,da,Staff_Worker from db_employeeMaster where id='$empid' and BranchName='$branch' and CompanyName='$company_name'");
            $rowemp=mysql_fetch_array($sqlemp);
            $basic = 0;
            $da= 0;
            $Staff_Worker=$rowemp['Staff_Worker'];
            $basic=$rowemp['basic'];
            $da=$rowemp['da'];
            // echo"select sum(OT_Data) as otwork,sum(LTDouble_Data) as ltwork,sum(LTSingle_Data) as ltsingle from db_dailyattendance where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'";
            $sqldaily=mysql_query("select sum(OT_Data) as otwork,sum(LTDouble_Data) as ltwork,sum(LTSingle_Data) as ltsingle from db_dailyattendance where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'");
            $rowdaily=mysql_fetch_array($sqldaily);
            $OTHoursWorked =$rowdaily['otwork'];
            $LTDoubleHours =$rowdaily['ltwork'];
            $LTSingleHours =$rowdaily['ltsingle'];

            $sqlmonthlychild=mysql_query("select Working,Absent,Leave1,WeeklyOff,holiday from monthlychildattend where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and  Month='$month'");
      
            $rowmonthlychild=mysql_fetch_array($sqlmonthlychild);
            $Weekly = $rowmonthlychild['WeeklyOff'];
            $leave  = $rowmonthlychild['Leave1'];
            $Absent  = $rowmonthlychild['Absent'];
            $Present  = $rowmonthlychild['Working'];
            $holy  = $rowmonthlychild['holiday'];
            // echo"update db_monthlywage set Name='$name',BranchName='$branch',CompanyName='$company_name',month='$month',DaysInMonth='$num_of_days',Staff_Worker='$Staff_Worker',Basic='$basic',DA='$da',AdvOpeningBalance='0',Ded_Advance='0',Ded_Other='0',Ded_LIC='0',pf='0',esi='0',Ded_RDAmount='0',Ded_TDS='0',ProfTax='0',TotalAdditions='0',TotalDeductions='0',OTWorkedHrs='$OTHoursWorked',OTAmount='0',LTDoubleHrs='$LTDoubleHours',LTDoubleAmt='0',LTSingleHrs='$LTSingleHours',LTSingleAmt='0',GrossAmt='0',NetPayment='0',Balance_PL='$BalancePL',Balance_CL='$balancecl',Balance_ML='$balanceml',Present='$Present',Absent='$Absent',leave1='$leave',WeeklyOFF='$Weekly',Holiday='$holy' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'";
            $sqlmonthup = mysql_query("update db_monthlywage set Name1='$name',BranchName='$branch',CompanyName='$company_name',month='$month',DaysInMonth='$num_of_days',Staff_Worker='$Staff_Worker',Basic='$basic',DA='$da',AdvOpeningBalance='0',Ded_Advance='0',Ded_Other='0',Ded_LIC='0',pf='0',esi='0',Ded_RDAmount='0',Ded_TDS='0',ProfTax='0',TotalAdditions='0',TotalDeductions='0',OTWorkedHrs='$OTHoursWorked',OTAmount='0',LTDoubleHrs='$LTDoubleHours',LTDoubleAmt='0',LTSingleHrs='$LTSingleHours',LTSingleAmt='0',GrossAmt='0',NetPayment='0',Balance_PL='$BalancePL',Balance_CL='$balancecl',Balance_ML='$balanceml',Present='$Present',Absent='$Absent',leave1='$leave',WeeklyOFF='$Weekly',Holiday='$holy' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'");

        }
        else if($res == 2)
        {
            $sqlemp=mysql_query("select basic,da,Staff_Worker from db_employeeMaster where id='$empid' and BranchName='$branch' and CompanyName='$company_name' ");
            $rowsqlemp=mysql_fetch_array($sqlemp);
            $basic = 0;
            $da = 0;
            //echo"Inside delete";
            // echo"select sum(OT_Data) as otdata,sum(LTDouble_Data) as ltdata,sum(LTSingle_Data) as ltsingle from db_dailyattendance where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'";
            $sqldaily=mysql_query("select sum(OT_Data) as otdata,sum(LTDouble_Data) as ltdata,sum(LTSingle_Data) as ltsingle from db_dailyattendance where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'");
            $rowdaily=mysql_fetch_array($sqldaily);
            $OTHoursWorked =$rowdaily['otdata'];
            $LTDoubleHours =$rowdaily['ltdata'];
            $LTSingleHours =$rowdaily['ltsingle'];
            //echo"select Working,Absent,Leave1,WeeklyOff,holiday from monthlychildattend where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'";
            $sqlchild=mysql_query("select Working,Absent,Leave1,WeeklyOff,holiday from monthlychildattend where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'");
              $rowchild=mysql_fetch_array($sqlchild);
            $Weekly = $rowchild['WeeklyOff'];
            $leave  = $rowchild['Leave1'];
            $Absent  = $rowchild['Absent'];
            $Present  = $rowchild['Working'];
            $holy  = $rowchild['holiday'];

            //$sqlmonthdelete=mysql_query("delete from db_monthlywage  where id ='$empid' and CompanyName='$company_name' and month1='$month'");

            //echo"update db_monthlywage set Name='$name',BranchName='$branch',CompanyName='$company_name',month='$month',DaysInMonth='$num_of_days',Staff_Worker='$Staff_Worker',Basic='$basic',DA='$da',AdvOpeningBalance='0',Ded_Advance='0',Ded_Other='0',Ded_LIC='0',pf='0',esi='0',Ded_RDAmount='0',Ded_TDS='0',ProfTax='0',TotalAdditions='0',TotalDeductions='0',OTWorkedHrs='$OTHoursWorked',OTAmount='0',LTDoubleHrs='$LTDoubleHours',LTDoubleAmt='0',LTSingleHrs='$LTSingleHours',LTSingleAmt='0',GrossAmt='0',NetPayment='0',Balance_PL='$BalancePL',Balance_CL='$balancecl',Balance_ML='$balanceml',Present='$Present',Absent='$Absent',leave1='$leave',WeeklyOFF='$Weekly',Holiday='$holy' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'";
            $sqlup=mysql_query("update db_monthlywage set Name1='$name',BranchName='$branch',CompanyName='$company_name',month1='$month',DaysInMonth='$num_of_days',Staff_Worker='$Staff_Worker'
                          ,Basic='$basic',da='$da',AdvOpeningBalance='0',Ded_Advance='0',Ded_Other='0',Ded_LIC='0',pf='0',esi='0',Ded_RDAmount='0',Ded_TDS='0',ProfTax='0',TotalAdditions='0'
                          ,TotalDeductions='0',OTWorkedHrs='$OTHoursWorked',OTAmount='0',LTDoubleHrs='$LTDoubleHours',LTDoubleAmt='0',LTSingleHrs='$LTSingleHours',LTSingleAmt='0'
                          ,GrossAmt='0',NetPayment='0',Balance_PL='$BalancePL',Balance_CL='$balancecl',Balance_ML='$balanceml',Present='$Present',Absent='$Absent',leave1='$leave'
                          ,WeeklyOFF='$Weekly',Holiday='$holy' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'");


        }

        $sqlupdate=mysql_query("update db_monthlywage set Add_Arrears='$add_arrears',Ded_Other='$ded_other',Ded_LIC='$ded_lic',Ded_RDAmount='$ded_rdamount',Ded_TDS='$ded_tds',Ded_Advance='$ded_advance' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'");

        //end of saving in monthlywage
        /*if($singledouble=="double")
        {
            //code for converting 60 percentile to 100%
            $intlatehours=(int)$latehours/1;
            $modlatehours=$latehours-$intlatehours;
            $lthrs= ($modlatehours*100)/60;
            $latehrs=(float)$intlatehours+$lthrs;

            $sql13=mysql_query("update db_dailyattendance set LT_Double='$latehours',LTDouble_Data='$latehrs' where TimeSheet='$timesheet' and ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
        }*/


        /*$sql10=mysql_query("update db_dailyattendance set TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',OT='$overtime',Remarks='$remarks',Other_Status='$substatus',Suffix_Prefix='$presuffix' where TimeSheet='$timesheet' and ID='$empid' and Today_Date='$todaydate1' and Month='$month'");   */
        //insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,OT,OT_Data,LT_Double,LTDouble_Data,LT_Single,LTSingle_Data,BalancePL,BalanceCL,BalanceML,Today_Date,Other_Status,Month,Remarks,Suffix_Prefix) values
        /*if($flagupdatedaily == 1)
        {
            $sql10=mysql_query("update db_dailyattendance set TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',OT='$overtime',BalancePL='$BalancePL' where ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
        }
        else
        {
            $sql10=mysql_query("insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,Today_Date,Month,BalancePL) values
            ('$empid','$name','$branch','$company_name','$status','$timesheet','$todaystatus','$timein1','$timeout1','$timein2','$timeout2','$timein3','$timeout3','$timein4','$timeout4','$totalwork','$todaydate1','$month','$BalancePL')");
        }*/

        if($presuffix == "suffix")
        {
            $sql11=mysql_query("select max(sno) as maxsno from db_adjustmentwork");
            $row=mysql_fetch_array($sql11);
            $maxsno=$row['maxsno']+1;

            $sql12=mysql_query("insert into db_adjustmentwork(sno,id,AdjWork) values ('$maxsno','$empid','$todaydate')");
        }

        $sqlbrowse=mysql_query("select * from db_employeemaster where id='$empid' and Status='$user'");
        $rowbrowse=mysql_fetch_array($sqlbrowse);
        $id=$rowbrowse['id'];
        $Name=$rowbrowse['Name'];

        $OpeningPL=$rowbrowse['OpeningPL'];
        $CreditPL=$rowbrowse['CreditPL'];
        $OpeningCL=$rowbrowse['OpeningCL'];
        $CreditCL=$rowbrowse['CreditCL'];

        //CODE FOR LEAVE
        $sql21=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'
          and BranchName='$branch'");
        $row21=mysql_fetch_array($sql21);
        $EnjoyedPL=$row21['EnjoyedPL'];
        //CODE FOR LEAVE

        /*$BalancePL=$OpeningPL + $CreditPL -$EnjoyedPL;*/
        $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;
       // echo $todaydate."<###>".$BalancePL;

        $sql212=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  monthlychildattend WHERE id =$id and companyname='$company_name' and BranchName='$branch'");
        $row212=mysql_fetch_array($sql212);
        $EnjoyedCL=$row212['EnjoyedCL'];
        $BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;


        $Today_Status="";
        $Other_Status="";
        $a=0;$b='';$c='';$d='';$e='';
      }
    }
    if(($sql10up || $sql10)  && ($sqlmonthup || $sqlup) && $sqlupdate && $sqlinsert )
    {
      ?>
      <script type="text/javascript">
       alert("Records Saved Successfully...!");
window.location.href="dailyentrynew.php";
      </script>
      <?
    }
    else
    {
      ?>
      <script type="text/javascript">
        alert("Records Not Saved...!");
       window.location.href="dailyentrynew.php";
      </script>
      <?
    }
    }
if($oper=="scandetails")
    {
        $rowcount=$_REQUEST['rowcount'];
        $empiarr=$_REQUEST['empiarr'];
        $empiarr1=explode(',',$empiarr);
        //echo"hi";
        
      $today = $_REQUEST['todaydate']; 

      // e.g. '2025-06-02'
//$formatted = date('d/m/Y', strtotime($today)); // Now formatted as '06/02/2025'

        $NextDateacess = date('m/d/Y', strtotime($today . " +1 days"));
        $PreviousDateacess = date('m/d/Y', strtotime($today . " -1 days"));
        $todaydate=date('Y-m-d',strtotime($today));
       // $mainarr[][]="";
      for($j=0;$j<$rowcount-1;$j++)
       {
        $empid=$empiarr1[$j];
                $empid=str_pad($empid, 8, '0', STR_PAD_LEFT);

        //$conn=odbc_connect('otp','','RamaChandra');
        //$conn=odbc_connect('payroll1','','');
  $conn=odbc_connect('payroll','','attendance@123');
        if (!$conn)
        {
            exit("Connection Failed: " . $conn);
        }
        /*$sql="SELECT DeviceLogid as srno,logdate as logtime,LogDate,userid as LogID FROM Devicelogs_4_2024 where userid = '$empid' and LogDate='' order by DeviceLogid"
*/

  $formatted = date('m/d/Y', strtotime($today)); // '07/01/2025'

$sql = "SELECT CardNo, PunchDateTime, Tran_MachineRawPunchid
        FROM Tran_MachineRawPunch
        WHERE CardNo = '$empid'
          AND DateValue(PunchDateTime) = #$formatted#
        ORDER BY CardNo, PunchDateTime";




  

        $rs=odbc_exec($conn,$sql);
        if (!$rs)
        {
            exit("Error in SQL");
        }
        $saig=0;
                $IN1=$IN2=$IN3=$IN4=$IN5=$IN6="";

        if ($rs)
        {
                     $jk=1;

            while(odbc_fetch_row($rs))
            {
                if($saig=="1")
                {
                    $saig=0;
                    continue;
                }
                $SrNo=odbc_result($rs,"Tran_MachineRawPunchid");
                $LogID=odbc_result($rs,"CardNo");
          

                  $Logtime1=odbc_result($rs,"PunchDateTime");

                $Logtime12=explode(' ',$Logtime1);

                
                $Logtime=$Logtime12[1];
                $LogDate=$Logtime12[0];


$sqlgov=mysql_query("insert into log_attn values ('$SrNo','$Logtime','$LogDate','$LogID')");



               if($jk==1){ $IN1=$Logtime; }
               if($jk==2){ $IN2=$Logtime; }
               if($jk==3){ $IN3=$Logtime; }
               if($jk==4){ $IN4=$Logtime; }
               if($jk==5){ $IN5=$Logtime; }
               if($jk==6){ $IN6=$Logtime; }
                    

               $jk++; 
        }
            //////////////////////////////
            //echo $IN1;
            //echo "in".$IN1;
            //echo "out".$OUT1;

            if($IN1!="")
            {
                //Start of timecon function
                $w=substr($IN1,3,2);   //minute
                $r=substr($IN1,0,2);   //hour

                if($w > 10 && $w <= 20)
                {
                  //$w=15;
                  $RTime=$r.":".$w;
                }
                else if($w >= 21 && $w <= 35)
                {
                  //$w=30;
                  $RTime=$r.":".$w;
                }
                else if($w >= 36 && $w <= 50)
                {
                  //$w=45;
                  $RTime=$r.":".$w;
                }
                else if($w >= 51 && $w <= 59)
                {
                  $r=$r+1;
                  //$w="00";
                  $RTime=$r.":".$w;
                }
                else
                {
                  //$w="00";
                  $RTime=$r.":".$w;
                }
                //end of timecon function

                $AMPM=$r-12;
                if($AMPM > 0)
                {
                  $ap1="PM";
                  $RTime=$r.":".$w;
                }
                else
                {
                    $ap1="AM";
                }
                if($ap1=="PM")
                {
                    $q=substr($RTime,0,2); //hour
                    $r=substr($RTime,3,2);   //minute
                    $q=str_replace(":","",$q);
                    $r=str_replace(":","",$r);
                    if (strlen($q)==1)
                    {
                        $q="0".$q;
                    }
                    if (strlen($r)==1)
                    {
                        $r="0".$r;
                    }
                    $w=$q.":".$r;
                }
                else
                {
                    $q=substr($RTime,0,2); //hour
                    $r=substr($RTime,3,2);   //minute
                    $q=str_replace(":","",$q);
                    $r=str_replace(":","",$r);
                    if (strlen($q)==1)
                    {
                        $q="0".$q;
                    }
                    if (strlen($r)==1)
                    {
                        $r="0".$r;
                    }
                    $w=$q.":".$r;
                    if($w=="00:00")
                    {
                        $w="00:15";
                    }
                }
                   $mainarr[$j][]= $w."<###>".$ap1."<###>"."1<###>";//first box display and am or pm  and presentbit == 1
            }
            else
            {
                   $mainarr[$j][]= "1"."<###>"."1"."<###>"."1";
            }
            ///////////////////////////////////


            $w=$r=$ap1='';
            if($IN2!="")
            {
                //Start of timecon function
                $w=substr($IN2,3,2);   //minute
                $r=substr($IN2,0,2);   //hour

                if($w > 10 && $w <= 20)
                {
                  //$w=15;
                  $RTime=$r.":".$w;
                }
                else if($w >= 21 && $w <= 35)
                {
                  //$w=30;
                  $RTime=$r.":".$w;
                }
                else if($w >= 36 && $w <= 50)
                {
                  //$w=45;
                  $RTime=$r.":".$w;
                }
                else if($w >= 51 && $w <= 59)
                {
                  $r=$r+1;
                  //$w="00";
                  $RTime=$r.":".$w;
                }
                else
                {
                  //$w="00";
                  $RTime=$r.":".$w;
                }
                //end of timecon function

                $AMPM=$r-12;
                if($AMPM > 0)
                {
                  $ap1="PM";
                  $RTime=$r.":".$w;
                }
                else
                {
                    $ap1="AM";
                }
                if($ap1=="PM")
                {
                    $q=substr($RTime,0,2); //hour
                    $r=substr($RTime,3,2);   //minute
                    $q=str_replace(":","",$q);
                    $r=str_replace(":","",$r);
                    if (strlen($q)==1)
                    {
                        $q="0".$q;
                    }
                    if (strlen($r)==1)
                    {
                        $r="0".$r;
                    }
                    $w=$q.":".$r;
                }
                else
                {
                    $q=substr($RTime,0,2); //hour
                    $r=substr($RTime,3,2);   //minute
                    $q=str_replace(":","",$q);
                    $r=str_replace(":","",$r);
                    if (strlen($q)==1)
                    {
                        $q="0".$q;
                    }
                    if (strlen($r)==1)
                    {
                        $r="0".$r;
                    }
                    $w=$q.":".$r;
                    if($w=="00:00")
                    {
                        $w="00:15";
                    }
                }
                   $mainarr[$j][]= $w."<###>".$ap1."<###>";//first box display and am or pm  and presentbit == 1
            }

              $w=$r=$ap1='';
            if($IN3!="")
            {
                //Start of timecon function
                $w=substr($IN3,3,2);   //minute
                $r=substr($IN3,0,2);   //hour

                if($w > 10 && $w <= 20)
                {
                  //$w=15;
                  $RTime=$r.":".$w;
                }
                else if($w >= 21 && $w <= 35)
                {
                  //$w=30;
                  $RTime=$r.":".$w;
                }
                else if($w >= 36 && $w <= 50)
                {
                  //$w=45;
                  $RTime=$r.":".$w;
                }
                else if($w >= 51 && $w <= 59)
                {
                  $r=$r+1;
                  //$w="00";
                  $RTime=$r.":".$w;
                }
                else
                {
                  //$w="00";
                  $RTime=$r.":".$w;
                }
                //end of timecon function

                $AMPM=$r-12;
                if($AMPM > 0)
                {
                  $ap1="PM";
                  $RTime=$r.":".$w;
                }
                else
                {
                    $ap1="AM";
                }
                if($ap1=="PM")
                {
                    $q=substr($RTime,0,2); //hour
                    $r=substr($RTime,3,2);   //minute
                    $q=str_replace(":","",$q);
                    $r=str_replace(":","",$r);
                    if (strlen($q)==1)
                    {
                        $q="0".$q;
                    }
                    if (strlen($r)==1)
                    {
                        $r="0".$r;
                    }
                    $w=$q.":".$r;
                }
                else
                {
                    $q=substr($RTime,0,2); //hour
                    $r=substr($RTime,3,2);   //minute
                    $q=str_replace(":","",$q);
                    $r=str_replace(":","",$r);
                    if (strlen($q)==1)
                    {
                        $q="0".$q;
                    }
                    if (strlen($r)==1)
                    {
                        $r="0".$r;
                    }
                    $w=$q.":".$r;
                    if($w=="00:00")
                    {
                        $w="00:15";
                    }
                }
                   $mainarr[$j][]= $w."<###>".$ap1."<###>";//first box display and am or pm  and presentbit == 1
            }


             $w=$r=$ap1='';
            if($IN4!="")
            {
                //Start of timecon function
                $w=substr($IN4,3,2);   //minute
                $r=substr($IN4,0,2);   //hour

                if($w > 10 && $w <= 20)
                {
                  //$w=15;
                  $RTime=$r.":".$w;
                }
                else if($w >= 21 && $w <= 35)
                {
                  //$w=30;
                  $RTime=$r.":".$w;
                }
                else if($w >= 36 && $w <= 50)
                {
                  //$w=45;
                  $RTime=$r.":".$w;
                }
                else if($w >= 51 && $w <= 59)
                {
                  $r=$r+1;
                  //$w="00";
                  $RTime=$r.":".$w;
                }
                else
                {
                  //$w="00";
                  $RTime=$r.":".$w;
                }
                //end of timecon function

                $AMPM=$r-12;
                if($AMPM > 0)
                {
                  $ap1="PM";
                  $RTime=$r.":".$w;
                }
                else
                {
                    $ap1="AM";
                }
                if($ap1=="PM")
                {
                    $q=substr($RTime,0,2); //hour
                    $r=substr($RTime,3,2);   //minute
                    $q=str_replace(":","",$q);
                    $r=str_replace(":","",$r);
                    if (strlen($q)==1)
                    {
                        $q="0".$q;
                    }
                    if (strlen($r)==1)
                    {
                        $r="0".$r;
                    }
                    $w=$q.":".$r;
                }
                else
                {
                    $q=substr($RTime,0,2); //hour
                    $r=substr($RTime,3,2);   //minute
                    $q=str_replace(":","",$q);
                    $r=str_replace(":","",$r);
                    if (strlen($q)==1)
                    {
                        $q="0".$q;
                    }
                    if (strlen($r)==1)
                    {
                        $r="0".$r;
                    }
                    $w=$q.":".$r;
                    if($w=="00:00")
                    {
                        $w="00:15";
                    }
                }
                   $mainarr[$j][]= $w."<###>".$ap1."<###>";//first box display and am or pm  and presentbit == 1
            }

             $w=$r=$ap1='';
            if($IN5!="")
            {
                //Start of timecon function
                $w=substr($IN5,3,2);   //minute
                $r=substr($IN5,0,2);   //hour

                if($w > 10 && $w <= 20)
                {
                  //$w=15;
                  $RTime=$r.":".$w;
                }
                else if($w >= 21 && $w <= 35)
                {
                  //$w=30;
                  $RTime=$r.":".$w;
                }
                else if($w >= 36 && $w <= 50)
                {
                  //$w=45;
                  $RTime=$r.":".$w;
                }
                else if($w >= 51 && $w <= 59)
                {
                  $r=$r+1;
                  $w="00";
                  $RTime=$r.":".$w;
                }
                else
                {
                  $w="00";
                  $RTime=$r.":".$w;
                }
                //end of timecon function

                $AMPM=$r-12;
                if($AMPM > 0)
                {
                  $ap1="PM";
                  $RTime=$r.":".$w;
                }
                else
                {
                    $ap1="AM";
                }
                if($ap1=="PM")
                {
                    $q=substr($RTime,0,2); //hour
                    $r=substr($RTime,3,2);   //minute
                    $q=str_replace(":","",$q);
                    $r=str_replace(":","",$r);
                    if (strlen($q)==1)
                    {
                        $q="0".$q;
                    }
                    if (strlen($r)==1)
                    {
                        $r="0".$r;
                    }
                    $w=$q.":".$r;
                }
                else
                {
                    $q=substr($RTime,0,2); //hour
                    $r=substr($RTime,3,2);   //minute
                    $q=str_replace(":","",$q);
                    $r=str_replace(":","",$r);
                    if (strlen($q)==1)
                    {
                        $q="0".$q;
                    }
                    if (strlen($r)==1)
                    {
                        $r="0".$r;
                    }
                    $w=$q.":".$r;
                    if($w=="00:00")
                    {
                        $w="00:15";
                    }
                }
                   $mainarr[$j][]= $w."<###>".$ap1."<###>";//first box display and am or pm  and presentbit == 1
            }



            /////////////////////////////////////////
            if($IN6!="")
            {
                //Start of timecon function
                $w=substr($IN6,3,2);   //minute
                $r=substr($IN6,0,2);   //hour

                if($w > 10 && $w <= 20)
                {
                   // $w=15;
                    $RTime=$r.":".$w;
                }
                else if($w >= 21 && $w <= 35)
                { 
                   // $w=30;
                    $RTime=$r.":".$w;
                }
                else if($w >= 36 && $w <= 50)
                {
                   // $w=45;
                    $RTime=$r.":".$w;
                }
                else if($w >= 51 && $w <= 59)
                {
                    $r=$r+1;
                    $w="00";
                    $RTime=$r.":".$w;
                }
                else
                {
                    $w="00";
                    $RTime=$r.":".$w;
                }
                //end of timecon function
                /*$AMPM=$r-12; */

                $AMPM=$r-12;
                if($AMPM > 0)
                {
                    $ap2="PM";
                    $RTime=$r.":".$w;
                }
                else
                {
                    $ap2="AM";
                }

                if($ap2=="PM")
                {
                    $q=substr($RTime,0,2); //hour
                    $r=substr($RTime,3,2);   //minute
                    $q=str_replace(":","",$q);
                    $r=str_replace(":","",$r);
                    if (strlen($q)==1)
                    {
                        $q="0".$q;
                    }
                    if (strlen($r)==1)
                    {
                        $r="0".$r;
                    }
                    $w=$q.":".$r;
                }
                else
                {
                    $q=substr($RTime,0,2); //hour
                    $r=substr($RTime,3,2);   //minute
                    $q=str_replace(":","",$q);
                    $r=str_replace(":","",$r);
                    if (strlen($q)==1)
                    {
                        $q="0".$q;
                    }
                    if (strlen($r)==1)
                    {
                        $r="0".$r;
                    }
                    $w=$q.":".$r;
                    if($w=="00:00")
                    {
                        $w="00:15";
                    }
                }

                   $mainarr[$j][]= "<###>".$w."<###>".$ap2."<###>";//timeout2 second box display and am or pm  and presentbit == 1

                if($DTTimeIN1 < "16:15" && $DTTimeIN1 >= "07:45")        //if($DTTimeIN1 < "16:15" && $DTTimeIN1 >= "07:45")
                {
                    if($DTTimeIN1 >= "07:45" && $DTTimeIN1 <= "08:00")
                    {
                        //$DTTimeIN1="08:00";
                           $mainarr[$j][]= "1"."<###>"."08:00"."<###>".$ap1."<###>";   //in1
                    }
                    if($DTTimeIN1 >= "13:00")     //if($DTTimeIN1 >= "13:00")
                    {
                           $mainarr[$j][]= "2"."<###>"."00:00"."<###>".$ap1."<###>"."00:00"."<###>".$ap1; //out1 in2
                    }
                    else if($DTTimeOUT2 <= "17:00" && $DTTimeOUT2 >= "13:30")  // else if($DTTimeOUT2 <= "17:00" && $DTTimeOUT2 >= "13:30")
                    {
                           $mainarr[$j][]= "3"."<###>"."13:00"."<###>".$ap2."<###>"."13:30"."<###>".$ap2;   //out1  in2
                    }
                    else if($DTTimeOUT2 < "13:30" && (strtotime($LogDate) == strtotime($todaydate)))  // else if($DTTimeOUT2 < "13:30" && (strtotime($LogDate) == strtotime($todaydate)))
                    {
                           $mainarr[$j][]= "4"."<###>".$w."<###>".$ap2;  //out1
                    }
                    else if($DTTimeOUT2 > "13:30" && $DTTimeOUT2 <= "21:00")       // else if($DTTimeOUT2 > "13:30" && $DTTimeOUT2 <= "21:00")
                    {
                           $mainarr[$j][]= "5"."<###>"."13:00"."<###>".$ap2."<###>"."13:30"."<###>".$ap2;     //out1  in2
                    }
                    else if($DTTimeOUT2 > "21:00" || (strtotime($LogDate) != strtotime($todaydate)))     //else if($DTTimeOUT2 > "21:00" || (strtotime($LogDate) != strtotime($todaydate)))
                    {
                           $mainarr[$j][]= "6"."<###>"."13:00"."<###>".$ap2."<###>"."13:30"."<###>".$ap2."<###>"."20:30"."<###>".$ap2."<###>"."21:00"."<###>".$ap2;    //out1 in2
                    }
                } //enf of if in1 4:15
                else if($DTTimeIN1 >= "16:15" && $DTTimeIN1 < "19:45")         // else if($DTTimeIN1 >= "16:15" && $DTTimeIN1 < "19:45")
                {
                    if($DTTimeIN1 >= "16:15" && $DTTimeIN1 <= "16:30" && $DTTimeOUT2 <= "01:30" && (strtotime($LogDate) != strtotime($todaydate)))     // if($DTTimeIN1 >= "16:15" && $DTTimeIN1 <= "16:30")
                    {
                           $mainarr[$j][]= "7"."<###>"."16:30"."<###>".$ap2."<###>"."20:30"."<###>".$ap2."<###>"."21:00"."<###>".$ap2;  //in1 out1 in2
                    }
                    /*  if($DTTimeOUT2 <= "01:30" && (strtotime($LogDate) != strtotime($todaydate))) // if($DTTimeOUT2 <= "01:30" && (strtotime($LogDate) != strtotime($todaydate)))
                    {
                    echo "8"."<###>"."20:30"."<###>".$ap."<###>"."21:00"."<###>".$ap;   //out1 in2
                    }*/
                    else if($DTTimeOUT2 <= "21:00" && (strtotime($LogDate) == strtotime($todaydate)))  // else if($DTTimeOUT2 <= "21:00" && (strtotime($LogDate) == strtotime($todaydate)))
                    {
                           $mainarr[$j][]= "9"."<###>".$w."<###>".$ap2;  //out1
                    }
                    else if($DTTimeOUT2 < "08:30" && $DTTimeOUT2 >= "05:00" && (strtotime($LogDate) != strtotime($todaydate)))
                    {
                           $mainarr[$j][]= "10"."<###>"."20:30"."<###>".$ap2."<###>"."21:00"."<###>".$ap2."<###>"."04:00"."<###>".$ap2."<###>"."05:00"."<###>".$ap2."<###>".$w."<###>".$ap2;   //out1 in2  out2 in3 out3
                    }
                    else if($DTTimeOUT2 <= "05:00" && (strtotime($LogDate) != strtotime($todaydate)))
                    {
                           $mainarr[$j][]= "11"."<###>"."20:30"."<###>".$ap2."<###>"."21:00"."<###>".$ap2;    //out1 in2
                    }
                    else if($DTTimeOUT2 <= "23:50" && (strtotime($LogDate) == strtotime($todaydate)))  //else if($DTTimeOUT2 <= "23:50" && (strtotime($LogDate) == strtotime($todaydate)))
                    {
                           $mainarr[$j][]= "12"."<###>"."20:30"."<###>".$ap2."<###>"."21:00"."<###>".$ap2;    //out1 in2
                    }
                }
                else if ($DTTimeIN1 >= "19:45")         // else if ($DTTimeIN1 >= "19:45")
                {
                    if($DTTimeIN1 >= "19:45" && $DTTimeIN1 <= "20:00")
                    {
                           $mainarr[$j][]= "13"."<###>"."20:00"."<###>".$ap1."<###>"; //in1
                    }
                    if($DTTimeOUT2 >= "01:30" && (strtotime($LogDate) != strtotime($todaydate)))
                    {
                           $mainarr[$j][]= "14"."<###>"."01:00"."<###>".$ap2."<###>"."01:30"."<###>".$ap2;   //out1 in2
                    }
                    else if($DTTimeOUT2 < "01:30" && (strtotime($LogDate) != strtotime($todaydate)))
                    {
                           $mainarr[$j][]= "15"."<###>".$w."<###>".$ap2;             //out1
                    }
                    else if($DTTimeOUT2  < "23:45" && (strtotime($LogDate) == strtotime($todaydate)))  //else if($DTTimeOUT2  < "23:45" && (strtotime($LogDate) == strtotime($todaydate)))
                    {
                           $mainarr[$j][]= "16"."<###>".$w."<###>".$ap2;             //out1
                    }
                }
                else if($DTTimeIN1 <= "00:30")
                {
                       $mainarr[$j][]= "17"."<###>".$w."<###>".$ap1;             //out1
                }
                else if($DTTimeIN1 >= "01:00" && $DTTimeIN1 <= "07:30")
                {
                    if($DTTimeOUT2 > "13:30")        //if($DTTimeOUT2 > "13:30")
                    {
                           $mainarr[$j][]= "18"."<###>"."13:00"."<###>".$ap2."<###>"."13:30"."<###>".$ap2;   //out1   in2
                    }
                    else if($DTTimeOUT2 <= "13:30")          // else if($DTTimeOUT2 <= "13:30")
                    {
                           $mainarr[$j][]= "19"."<###>".$w."<###>".$ap2;  //out1
                    }
                }
            }
         
    }
        //////////////////////////////////////////
        /////////////////////////
        else
        {

        }
    }
    //echo $mainarr;
    echo json_encode($mainarr);

    /////////////////////////////
    }
?>