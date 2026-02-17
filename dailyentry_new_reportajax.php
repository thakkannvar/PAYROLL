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

    $date2 = strtotime ($month);
    $month_in_num=$date2;
    $month_in_num=date("m", $month_in_num);

    $monthsql=$month_in_num."/".$year;

    $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

    include('dbconnection.php');
    ?>
    <script type="text/javascript">
      function savedetails(d1,d2,v1)
      {
       // alert(d1);
        window.location.href="dailyentry_new_report.php?&oper=savedetails&todaydate="+d1+"&month="+d2+"&timesheet="+v1;
      }
    </script>
    <?
    $oper=$_REQUEST['oper'];
    if($oper=='changetimesheet')
    {
       $company_name=$_SESSION['COMPANY_NAME'];
        $timesheet=$_REQUEST['timesheet'];
        $todaydatehidden=$_REQUEST['todaydate2'];
        $todaydate=date('Y-m-d',strtotime($_REQUEST['todaydate2']));
        $str="";
        $todaydatehidden=date('Y-m-d',strtotime($todaydatehidden));
        $todaydate1=date('d',strtotime($todaydatehidden));
        $todaymonth=date('m',strtotime($todaydatehidden));
        $todayyear=date('Y',strtotime($todaydatehidden));
        $month=$todaymonth."/".$todayyear;
    ?>
    <style type="text/css">
      td{
        border-left: 1px solid;
        border-bottom:  1px solid;
      }
    </style>
    <input style="margin-left:20px;width: 80px;" type="button" id="savesheet" name="approve"  onclick="savedetails('<? echo $todaydate1?>','<? echo $month?>','<? echo $timesheet?>');" class="btn btn-primary" value="Approve"/>
     <table width="960;" style="margin: 0 auto;" cellpadding="6px" cellspacing="0">
   <!--  <table width="100%" align="center" id='attdntab'> -->
    <tr align="center" ><td  style="border:none;" colspan='17'><b>Attendance of <? echo $timesheet?> employees on date <? echo date('d-m-Y',strtotime($todaydatehidden))?></b></td> </tr>
                                            <tr>
                                               <td style="border-top: 1px solid;">Employee Name</td>
                                              <td style="margin-left: -2px;border-top: 1px solid;">Time-IN 1</td>
                                              <td style="border-top: 1px solid;">Time-OUT 1</td>
                                              <td style="border-top: 1px solid;">Time-IN 2</td>
                                              <td style="border-top: 1px solid;">Time-OUT 2</td>
                                              <td style="border-top: 1px solid;">Time-IN 3</td>
                                              <td style="border-top: 1px solid;">Time-OUT 3</td>
                                               <td style="border-top: 1px solid;">Time-IN 4</td>
                                              <td style="border-top: 1px solid;">Time-OUT 4</td>
                                              <td style="border-top: 1px solid;">CL</td>
                                              <td style="border-top: 1px solid;">PL</td>
                                              <td style="border-top: 1px solid;">ML</td>
                                              <td style="border-top: 1px solid;">Total</td>
                                              <td style="border-top: 1px solid;">OT</td>
                                              <td style="border-top: 1px solid;">LT</td>
                                              <td style="border-top: 1px solid;">Status</td>
                                              <!-- <td></td> -->
                                              <td style="border-right: 1px solid;border-top: 1px solid;">Remark</td>
                                              <!-- <td>S/D</td> -->

                                          </tr>
                                          
                                          
        <?
       

  //       $chquery=mysql_query("select * from db_lockattandance where Today_Date='$todaydate1' and Month='$month'");
  //       $num=mysql_num_rows($chquery);
  //       if($num==0)
  //       {

  //       $maxq=mysql_query("select max(Sno) as Sno from db_lockattandance");
  //       if($maxq)
  //       {
  //         $r=mysql_fetch_array($maxq);
  //         $maxid=$r['Sno'];
  //         $sno=$maxid+1;
  //       }
  //       $approve_bit=1;
  //       $insquery=mysql_query("insert into db_lockattandance(Sno,Today_Date,Month,approve_bit) values('$sno','$todaydate1','$month','1')");
  //       }
  //       else
  //       {
  //         $row=mysql_fetch_array($chquery);
  //         $approve_bit=$row['approve_bit'];
  //       }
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



       
        $sql21=mysql_query("select * from db_employeemaster where CompanyName='$company_name' and TimeSheet='$timesheet' and EmpLeft='0' and Attendence_Type='DAILY' order by id");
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
        $Other_Status=$row11['Other_Status'];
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
       // if($approve_bit==2)
       // {
            ?>
        
   <tr>
                                       


  <td><? echo $Name; ?></td>
         <td><? echo $In1; ?></td>
        <td><? echo $Out1; ?></td>


 <td><? echo $In2; ?></td>
 <td><? echo $Out2; ?></td>
         <td><? echo $In3; ?></td>
        <td><? echo $Out3; ?></td>
        <td><? echo $In4; ?></td>
        <td><? echo $Out4; ?></td>
        <td><? echo $BalanceCL;?></td>
        <td><? echo $BalancePL;?></td>
        <td><? echo $BalanceML;?></td>
         <td><? echo $TotalWorking; ?></td>
          <td><? echo $OT; ?></td>
          <td><? echo $LT_Single; ?></td>
          <? if($Today_Status=='halfday')
          {
            ?>
          <td> <? echo $Today_Status." ".$Other_Status?></td>
            <?
          }
          else
          {
            ?>
          <td> <? echo $Today_Status?></td>

            <?
          }
          ?>
                            <!--   <td>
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

                              </td> -->
                               <td style="border-right: 1px solid;"><? echo $remarks; ?> </td> <!-- <td>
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
          </td> -->
                                        </tr>   


                                          
            <?
            $srno++;
          
        }

      ?>
      

        </table>


<!-- 
         <div id="btn1" class="btn-toolbar" style="width: 250px;" align="center">
   
   
   
  
   </div> -->
      <?
    }