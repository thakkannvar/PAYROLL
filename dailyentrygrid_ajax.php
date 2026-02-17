<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];

        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);

        $monthsql=$month_in_num."/".$year;

        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

     include('dbconnection.php');
     $oper=$_REQUEST['oper'];
     //1.8.14
     if($oper=='adddata')
     {
         ?>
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

        $seltimesheet = $_REQUEST["seltimesheet"];

        $sql1=mysql_query("select * from db_employeemaster where CompanyName='$company_name' and TimeSheet='$seltimesheet' and EmpLeft='0' order by id");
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
                        <!--<option value="wo" selected="selected">W.O.</option>-->
                        <option value="wo">W.O.</option>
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
        }
        ?>
        </table>
  <?   }
     //1.8.14
else if($oper=='changetimesheet')
{
    //echo "hello";
       $company_name=$_SESSION['COMPANY_NAME'];
       $timesheet=$_REQUEST['timesheet'];
        //echo "aaaa:".$timesheet."aaaa";
       $todaydatehidden=$_REQUEST['todaydatehidden'];
       $str="";
      $todaydatehidden=date('Y-m-d',strtotime($todaydatehidden));
       $todaydate=date('d',strtotime($todaydatehidden));
       $todaymonth=date('m',strtotime($todaydatehidden));
       $todayyear=date('Y',strtotime($todaydatehidden));
       $month=$todaymonth."/".$todayyear;

       //echo "select * from db_employeemaster where CompanyName='$company_name' and TimeSheet='$timesheet' order by id";
   $sql21=mysql_query("select * from db_employeemaster where CompanyName='$company_name' and TimeSheet='$timesheet' and EmpLeft='0' and Attendence_Type='DAILY' order by id");
       $row21=mysql_fetch_array($sql21);
       $BranchName=$row21['BranchName'];
       $id=$row21['id'];
       $Name=$row21['Name'];
       $Status=$row21['Status'];

       $BalanceCL=$row21['BalanceCL'];
       $OpeningPL=$row21['OpeningPL'];
       $CreditPL=$row21['CreditPL'];
      $EnjoyedPL=$row21['EnjoyedPL'];
       /*$BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;*/
       $BalancePL=$row21['BalancePL'];
       $BalanceML=$row21['BalanceML'];
       $Staff_Worker=$row21['Staff_Worker'];
       $weeklyoff=$row21['WeeklyOff'];

       //code to show todays status
       $sql0=mysql_query("select * from db_holidaymaster where holiday='$todaydatehidden'");
       $row0=mysql_num_rows($sql0);
       if ($row0>0)
       {
        $str="HOL.";
       }

           $jd=cal_to_jd(CAL_GREGORIAN,date('m',strtotime($todaydatehidden)),date('d',strtotime($todaydatehidden)),date('Y',strtotime($todaydatehidden)));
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

       //end of code to show todays status

       //echo "SELECT * from db_dailyattendance WHERE Today_Date='$todaydate' and Month='$month' and ID='$id'";
       $sql11=mysql_query("SELECT * from db_dailyattendance WHERE Today_Date='$todaydate' and Month='$month' and ID='$id'");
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
       $Remarks=$row11['Remarks'];
        $Today_Status=$row11['Today_Status'];
        if($Today_Status == "W.O.")
        {
          $Today_Status="wo";
        }
        if($Today_Status == "HOL.")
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

       //echo $BranchName."<###>".$id."<###>".$Name."<###>".$Status."<###>".$Today_Status."<###>".$BalanceCL."<###>".$BalancePL."<###>".$BalanceML."<###>".$In1."<###>".$Out1."<###>".$In2."<###>".$Out2."<###>".$In3."<###>".$Out3."<###>".$In4."<###>".$Out4."<###>".$TotalWorking."<###>".$OT."<###>".$LT_Single."<###>".$Remarks."<###>".$Staff_Worker."<###>".$str."<###>".$num11."<###>".$timesheet;
}
     elseif($oper=="prefixclick")
     {
         $di=$_REQUEST['di'];
         $empid=$_REQUEST['textempid_'.$di];
     }
     elseif($oper=="adjleaveclick")
     {
       $empid=$_REQUEST['empid'];
       $todaydate=$_REQUEST['todaydate'];
      $todaydate=date('Y-m-d',strtotime($todaydate));
       $sqlinsertadjl=mysql_query("update db_adjustmentwork set AdjL='$todaydate' where id='$empid' and AdjL='0000-00-00' order by id");
     }
     elseif($oper=="adjworkfunction")
     {
      $empid=$_REQUEST['empid'];

              $sqladjwork=mysql_query("select * from db_adjustmentwork where id='$empid'");
              $sqlnumadjwork=mysql_num_rows($sqladjwork);
              if($sqlnumadjwork > 0)
              {
                       ?>
                    <table style="background-color: #fff;width: 350px; border: 1px solid;">
                    <tr style="border: solid 1px;">
                    <td>Sno</td><td>Id</td><td>Adj Work</td><td>AdjL</td>
                    </tr>
                    <?
                    while($rowadjwork=mysql_fetch_array($sqladjwork))
                    {
                    $sno=$rowadjwork['sno'];
                    $id=$rowadjwork['id'];
                    $AdjWork=$rowadjwork['AdjWork'];
                    $AdjL=$rowadjwork['AdjL'];
                    $AdjWork=date('d-m-Y',strtotime($AdjWork));
                    $AdjL=date('d-m-Y',strtotime($AdjL));
                    ?>

                    <tr style="border: solid 1px;">
                    <td><?echo $sno;?></td><td><?echo $id;?></td> <td><?echo $AdjWork;?></td>
                    <?
                    if($AdjL == "00-00-0000" || $AdjL == "01-01-1970")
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
                    <?
              }
              else
              {
                echo 0;
              }
     }
     elseif($oper=="settimesheetorder")
     {
        ?><select class="selectcombo" id="timesheet">
        <?
        $query = mysql_query("select * from db_timesheet WHERE CompanyName='$company_name'  order by TimeSheetName");
       ?> <option value="-1"></option> <?
        while($row2=mysql_fetch_array($query)){   ?>
        <option onclick="settimesheetvalue('<? echo $row2['TimeSheetName'] ?>');" value="<? echo $row2['TimeSheetName'] ?>"><? echo $row2['TimeSheetName'] ?></option>
        <? } ?>

        </select>
        <?
     }
     elseif($oper=="ajaxsavedailygrid")
     {
       $flagupdatedaily=0;
       $todaydate=$_REQUEST['todaydate'];
       $modifybit=$_REQUEST['modifybit'];

      $todaydate=date('Y-m-d',strtotime($todaydate));
       $todaydate1=date('d',strtotime($todaydate));
       $todaymonth=date('m',strtotime($todaydate));
       $todayyear=date('Y',strtotime($todaydate));
       $month=$todaymonth."/".$todayyear;

       $di=$_REQUEST['di']; // row id

       $timesheet=$_REQUEST['timesheet'];
       $todaystatus=$_REQUEST['todaystatus'];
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
       $substatus=$_REQUEST['substatus'];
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
       $presuffix=$_REQUEST['presuffix'];
       $timein1=$_REQUEST['timein1'];
       $timeout1=$_REQUEST['timeout1'];
       $timein2=$_REQUEST['timein2'];
       $timeout2=$_REQUEST['timeout2'];
       $timein3=$_REQUEST['timein3'];
       $timeout3=$_REQUEST['timeout3'];
       $timein4=$_REQUEST['timein4'];
       $timeout4=$_REQUEST['timeout4'];
       $totalwork=$_REQUEST['totalwork'];
       $totalwork=str_replace(":",".",$totalwork);
       $overtime=$_REQUEST['overtime'];
       $overtime=str_replace(":",".",$overtime);
       $latehours=$_REQUEST['latehours'];
       $latehours=str_replace(":",".",$latehours);
       $remarks=$_REQUEST['remarks'];
       $singledouble=$_REQUEST['singledouble'];
       $empid=$_REQUEST['empid'];
       $name=$_REQUEST['name'];
       $branch=$_REQUEST['branch'];
       $status=$_REQUEST['status'];
       $BalancePL=$_REQUEST['BalancePL'];
       $balanceml=$_REQUEST['balanceml'];
       $balancecl=$_REQUEST['balancecl'];
       $wohol=$_REQUEST['wohol'];

       if($wohol == "")
       {
        $wohol="--Nill--";
            if($substatus != "")
            {
               $wohol=$substatus;
            }
       }
       if(($modifybit == 0 && $substatus == "H-PL")||($modifybit == 0 && $todaystatus == "Half-Day"))
       {
         $halfday=mysql_query("select * from db_employeemaster where id='$empid'");
         $halfrow=mysql_fetch_array($halfday);
         $BalancePL=$halfrow['BalancePL'];
         $BalancePL=$BalancePL-0.5;
         $updatehalf=mysql_query("update db_employeemaster set BalancePL='$BalancePL' where id='$empid'");
       }
       if($todaystatus == "PL")
       {
         $halfday=mysql_query("select * from db_employeemaster where id='$empid'");
         $halfrow=mysql_fetch_array($halfday);
         $BalancePL=$halfrow['BalancePL'];
         $BalancePL=$BalancePL-1.0;
         $updatepl=mysql_query("update db_employeemaster set BalancePL='$BalancePL' where id='$empid'");
       }
       if($modifybit=="1")
       {
             if($todaystatus == "Present")
             {
               //echo "select * from db_dailyattendance where ID='$empid' and Today_Date='$todaydate1' and Month='$month' and Today_Status='Half-Day'";
               $chechdailyattn=mysql_query("select * from db_dailyattendance where ID='$empid' and Today_Date='$todaydate1' and Month='$month' and Today_Status='halfday'");
               $numchechdailyattn=mysql_num_rows($chechdailyattn);
               if($numchechdailyattn > 0)
               {
               $rowcheck=mysql_fetch_array($chechdailyattn);
               $BalancePL=$rowcheck['BalancePL'];
               $BalancePL=$BalancePL + 0.5;
                $updatepresent=mysql_query("update db_employeemaster set BalancePL='$BalancePL' where id='$empid'");
                $updatepresentdaily=mysql_query("update db_dailyattendance set BalancePL='$BalancePL' where ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
                $flagupdatedaily=1;
               }
             }
             if($todaystatus == "Present")
             {
               //echo "select * from db_dailyattendance where ID='$empid' and Today_Date='$todaydate1' and Month='$month' and Today_Status='Half-Day'";
               $chechdailyattn=mysql_query("select * from db_dailyattendance where ID='$empid' and Today_Date='$todaydate1' and Month='$month' and Today_Status='PL'");
               $numchechdailyattn=mysql_num_rows($chechdailyattn);
               if($numchechdailyattn > 0)
               {
               $rowcheck=mysql_fetch_array($chechdailyattn);
               $BalancePL=$rowcheck['BalancePL'];
               $BalancePL=$BalancePL + 1.0;
                $updatepresent=mysql_query("update db_employeemaster set BalancePL='$BalancePL' where id='$empid'");
                $updatepresentdaily=mysql_query("update db_dailyattendance set BalancePL='$BalancePL' where ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
                $flagupdatedaily=1;
               }
             }
       //code for converting 60 percentile to 100%
             $intlatehours=(int)$latehours/1;
             $modlatehours=$latehours-$intlatehours;
            $lthrs= ($modlatehours*100)/60;
            $latehrs=(float)$intlatehours+$lthrs;

       //code for converting 60 percentile to 100%
             $intothours=(int)$overtime/1;
             $modothours=$overtime-$intothours;
            $othrs= ($modothours*100)/60;
            $overtime_data=(float)$intothours+$othrs;
            if($singledouble == "double")
            {
              $sql10=mysql_query("update db_dailyattendance set TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',LT_Double='$latehours',LTDouble_Data='$latehrs',OT='$overtime',OT_Data='$overtime_data',Other_Status='$wohol' where ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
            }
            else
            {
              $sql10=mysql_query("update db_dailyattendance set TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',LT_Single='$latehours',LTSingle_Data='$latehrs',OT='$overtime',OT_Data='$overtime_data',Other_Status='$wohol' where ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
            }

       }
       else
       {
       //code for converting 60 percentile to 100%
             $intlatehours=(int)$latehours/1;
             $modlatehours=$latehours-$intlatehours;
            $lthrs= ($modlatehours*100)/60;
            $latehrs=(float)$intlatehours+$lthrs;

       //code for converting 60 percentile to 100%
             $intothours=(int)$overtime/1;
             $modothours=$overtime-$intothours;
            $othrs= ($modothours*100)/60;
            $overtime_data=(float)$intothours+$othrs;

         if($singledouble == "double")
         {
                $sqlcheckdaily=mysql_query("select * from db_dailyattendance where ID='$empid' and CompanyName='$company_name' and Month='$month' and Today_Date='$todaydate1'");
                $sqlnumcheck=mysql_num_rows($sqlcheckdaily);
                if($sqlnumcheck > 0)
                {
                $sql10up=mysql_query("update db_dailyattendance set Name='$name',BranchName='$branch',Status='$status',TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',Month='$month',BalancePL='$BalancePL',LT_Double='$latehours',LTDouble_Data='$latehrs',OT='$overtime',OT_Data='$overtime_data',Other_Status='$wohol' where ID='$empid' and CompanyName='$company_name' and Today_Date='$todaydate1'  and Month='$month'");
                }
                else
                {
                 // echo "hi";
      $sql10=mysql_query("insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,Today_Date,Month,BalancePL,LT_Double,LTDouble_Data,OT,OT_Data,Other_Status) values
          ('$empid','$name','$branch','$company_name','$status','$timesheet','$todaystatus','$timein1','$timeout1','$timein2','$timeout2','$timein3','$timeout3','$timein4','$timeout4','$totalwork','$todaydate1','$month','$BalancePL','$latehours','$latehrs','$overtime','$overtime_data','$wohol')");
                }
         }
         else
         {
                $sqlcheckdaily=mysql_query("select * from db_dailyattendance where ID='$empid' and CompanyName='$company_name' and Month='$month' and Today_Date='$todaydate1'");
                $sqlnumcheck=mysql_num_rows($sqlcheckdaily);
                if($sqlnumcheck > 0)
                {
                $sql10up=mysql_query("update db_dailyattendance set Name='$name',BranchName='$branch',Status='$status',TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',Month='$month',BalancePL='$BalancePL',LT_Single='$latehours',LTSingle_Data='$latehrs',OT='$overtime',OT_Data='$overtime_data',Other_Status='$wohol' where ID='$empid' and CompanyName='$company_name' and Today_Date='$todaydate1'  and Month='$month'");
                }
                else
                {
                 // echo "hi1";
                $sql10=mysql_query("insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,Today_Date,Month,BalancePL,LT_Single,LTSingle_Data,OT,OT_Data,Other_Status) values
                    ('$empid','$name','$branch','$company_name','$status','$timesheet','$todaystatus','$timein1','$timeout1','$timein2','$timeout2','$timein3','$timeout3','$timein4','$timeout4','$totalwork','$todaydate1','$month','$BalancePL','$latehours','$latehrs','$overtime','$overtime_data','$wohol')");
                }

         }
       }
       $a=0;
    //echo "select * from db_dailyattendance where ID='$empid' and CompanyName='$company_name' and Month='$month' order by ID";
    $sqldaily=mysql_query("select * from db_dailyattendance where ID='$empid' and CompanyName='$company_name' and Month='$month' order by ID");
    $sqlnum=mysql_num_rows($sqldaily);
    if($sqlnum > 0)
    {
     while($sqlrow=mysql_fetch_array($sqldaily))
     {
        $Today_Date=$sqlrow['Today_Date'];
        $Today_Status=$sqlrow['Today_Status'];
        $Other_Status=$sqlrow['Other_Status'];
         if($Today_Date == "1")
         {
              if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
              {
               $D1=$Other_Status;
              }
              else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D2="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D2="A";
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D31=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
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
         if($Today_Status == "Present" && $Other_Status == "--Nill--")
         {
          $a=$a+1;
           //echo "Present".$a;
         }
         if($Today_Status == "Present" && $Other_Status == "Hol.")
         {
          $b=$b+1;
         }
         if($Today_Status == "AdjW." && $Other_Status == "W.O.")
         {
          $d=$d+1;
         }
         if($Today_Status == "Hol." && $Other_Status == "Hol.")
         {
          $b=$b+1;
         }
         if($Today_Status == "Absent" && $Other_Status == "UPL")
         {
          $e=$e+1;
         }
         if($Today_Status == "PL" || $Today_Status == "CL" || $Today_Status == "ML")
         {
          $c=$c + 1;
         }
         if($Today_Status == "Half-Day")
         {
            if($Other_Status == "H-PL")
            {
              //$a=$a+0.5;
              $c=$c+0.5;
            }
            if($Other_Status == "H-UPL")
            {
              //$a=$a+0.5;
              $e=$e+0.5;
            }
            if($Other_Status == "H-CL")
            {
              //$a=$a+0.5;
              $c=$c+0.5;
            }
            if($Other_Status == "H-UCL")
            {
              //$a=$a+0.5;
              $e=$e+0.5;
            }
            if($Other_Status == "H-ML")
            {
              //$a=$a+0.5;
              $c=$c+0.5;
            }
            if($Other_Status == "H-UML")
            {
              //$a=$a+0.5;
              $e=$e+0.5;
            }
         }
         if($Today_Status == "TOUR")
         {
          $a=$a + 1;
          //echo "tour".$a;
         }
         if($Today_Status == "AdjL.")
         {
          $a=$a + 1;
          //echo "AdjL".$a;
         }
     }
    }
    $f=$a + $b + $c + $d + $e;
   /* $f=$a + $b + $c + $e;  */

    $sqldel=mysql_query("delete from monthlychildattend where CompanyName='$company_name' and ID='$empid' and Month='$month'");
    if($empid == 3200)
    {
        //echo "insert into monthlychildattend (ID,Name,BranchName,CompanyName,Month,D1,D2,D3,D4,D5,D6,D7,D8,D9,D10,D11,D12,D13,D14,D15,D16,D17,D18,D19,D20,D21,D22,D23,D24,D25,D26,D27,D28,D29,D30,D31,Working,Holiday,Leave1,WeeklyOff,Absent,Total) values('$empid','$name','$branch','$company_name','$month','$D1','$D2','$D3','$D4','$D5','$D6','$D7','$D8','$D9','$D10','$D11','$D12','$D13','$D14','$D15','$D16','$D17','$D18','$D19','$D20','$D21','$D22','$D23','$D24','$D25','$D26','$D27','$D28','$D29','$D30','$D31','$a','$b','$c','$d','$e','$f')";
    }
    $sqlinsert=mysql_query("insert into monthlychildattend (ID,Name,BranchName,CompanyName,Month,D1,D2,D3,D4,D5,D6,D7,D8,D9,D10,D11,D12,D13,D14,D15,D16,D17,D18,D19,D20,D21,D22,D23,D24,D25,D26,D27,D28,D29,D30,D31,Working,Holiday,Leave1,WeeklyOff,Absent,Total) values('$empid','$name','$branch','$company_name','$month','$D1','$D2','$D3','$D4','$D5','$D6','$D7','$D8','$D9','$D10','$D11','$D12','$D13','$D14','$D15','$D16','$D17','$D18','$D19','$D20','$D21','$D22','$D23','$D24','$D25','$D26','$D27','$D28','$D29','$D30','$D31','$a','$b','$c','$d','$e','$f')");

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
    // echo"select sum(OT_Data) as otwork,sum(LTDouble_Data) as ltwork,sum(LTSingle_Data) as ltsingle from db_DailyAttendance where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'";
     $sqldaily=mysql_query("select sum(OT_Data) as otwork,sum(LTDouble_Data) as ltwork,sum(LTSingle_Data) as ltsingle from db_DailyAttendance where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'");
    $rowdaily=mysql_fetch_array($sqldaily);
    $OTHoursWorked =$rowdaily['otwork'];
    $LTDoubleHours =$rowdaily['ltwork'];
    $LTSingleHours =$rowdaily['ltsingle'];

    $sqlmonthlychild=mysql_query("select Working,Absent,Leave,WeeklyOff,holiday from MonthlyChildAttend where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and  Month='$month'");
    $rowmonthlychild=mysql_fetch_array($sqlmonthlychild);
    $Weekly = $rowmonthlychild['WeeklyOff'];
    $leave  = $rowmonthlychild['Leave'];
    $Absent  = $rowmonthlychild['Absent'];
    $Present  = $rowmonthlychild['Working'];
    $holy  = $rowmonthlychild['holiday'];
   // echo"update DB_MonthlyWage set Name='$name',BranchName='$branch',CompanyName='$company_name',month='$month',DaysInMonth='$num_of_days',Staff_Worker='$Staff_Worker',Basic='$basic',DA='$da',AdvOpeningBalance='0',Ded_Advance='0',Ded_Other='0',Ded_LIC='0',pf='0',esi='0',Ded_RDAmount='0',Ded_TDS='0',ProfTax='0',TotalAdditions='0',TotalDeductions='0',OTWorkedHrs='$OTHoursWorked',OTAmount='0',LTDoubleHrs='$LTDoubleHours',LTDoubleAmt='0',LTSingleHrs='$LTSingleHours',LTSingleAmt='0',GrossAmt='0',NetPayment='0',Balance_PL='$BalancePL',Balance_CL='$balancecl',Balance_ML='$balanceml',Present='$Present',Absent='$Absent',leave1='$leave',WeeklyOFF='$Weekly',Holiday='$holy' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'";
    $sqlmonthup = mysql_query("update DB_MonthlyWage set Name1='$name',BranchName='$branch',CompanyName='$company_name',month='$month',DaysInMonth='$num_of_days',Staff_Worker='$Staff_Worker',Basic='$basic',DA='$da',AdvOpeningBalance='0',Ded_Advance='0',Ded_Other='0',Ded_LIC='0',pf='0',esi='0',Ded_RDAmount='0',Ded_TDS='0',ProfTax='0',TotalAdditions='0',TotalDeductions='0',OTWorkedHrs='$OTHoursWorked',OTAmount='0',LTDoubleHrs='$LTDoubleHours',LTDoubleAmt='0',LTSingleHrs='$LTSingleHours',LTSingleAmt='0',GrossAmt='0',NetPayment='0',Balance_PL='$BalancePL',Balance_CL='$balancecl',Balance_ML='$balanceml',Present='$Present',Absent='$Absent',leave1='$leave',WeeklyOFF='$Weekly',Holiday='$holy' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'");
     }
     else if($res == 2)
     {
      $sqlemp=mysql_query("select basic,da,Staff_Worker from db_employeeMaster where id='$empid' and BranchName='$branch' and CompanyName='$company_name'");
      $rowsqlemp=mysql_fetch_array($sqlemp);
      $basic = 0;
      $da = 0;
      //echo"Inside delete";
     // echo"select sum(OT_Data) as otdata,sum(LTDouble_Data) as ltdata,sum(LTSingle_Data) as ltsingle from db_DailyAttendance where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'";
      $sqldaily=mysql_query("select sum(OT_Data) as otdata,sum(LTDouble_Data) as ltdata,sum(LTSingle_Data) as ltsingle from db_DailyAttendance where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'");
    $rowdaily=mysql_fetch_array($sqldaily);
    $OTHoursWorked =$rowdaily['otdata'];
    $LTDoubleHours =$rowdaily['ltdata'];
    $LTSingleHours =$rowdaily['ltsingle'];
    //echo"select Working,Absent,Leave1,WeeklyOff,holiday from MonthlyChildAttend where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'";
    $sqlchild=mysql_query("select Working,Absent,Leave1,WeeklyOff,holiday from MonthlyChildAttend where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'");
    $rowchild=mysql_fetch_array($sqlchild);
    $Weekly = $rowchild['WeeklyOff'];
    $leave  = $rowchild['Leave'];
    $Absent  = $rowchild['Absent'];
    $Present  = $rowchild['Working'];
    $holy  = $rowchild['holiday'];

    //$sqlmonthdelete=mysql_query("delete from DB_MonthlyWage  where id ='$empid' and CompanyName='$company_name' and month1='$month'");

    //echo"update DB_MonthlyWage set Name='$name',BranchName='$branch',CompanyName='$company_name',month='$month',DaysInMonth='$num_of_days',Staff_Worker='$Staff_Worker',Basic='$basic',DA='$da',AdvOpeningBalance='0',Ded_Advance='0',Ded_Other='0',Ded_LIC='0',pf='0',esi='0',Ded_RDAmount='0',Ded_TDS='0',ProfTax='0',TotalAdditions='0',TotalDeductions='0',OTWorkedHrs='$OTHoursWorked',OTAmount='0',LTDoubleHrs='$LTDoubleHours',LTDoubleAmt='0',LTSingleHrs='$LTSingleHours',LTSingleAmt='0',GrossAmt='0',NetPayment='0',Balance_PL='$BalancePL',Balance_CL='$balancecl',Balance_ML='$balanceml',Present='$Present',Absent='$Absent',leave1='$leave',WeeklyOFF='$Weekly',Holiday='$holy' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'";
    $sqlup=mysql_query("update DB_MonthlyWage set Name1='$name',BranchName='$branch',CompanyName='$company_name',month1='$month',DaysInMonth='$num_of_days',Staff_Worker='$Staff_Worker'
                        ,Basic='$basic',da='$da',AdvOpeningBalance='0',Ded_Advance='0',Ded_Other='0',Ded_LIC='0',pf='0',esi='0',Ded_RDAmount='0',Ded_TDS='0',ProfTax='0',TotalAdditions='0'
                        ,TotalDeductions='0',OTWorkedHrs='$OTHoursWorked',OTAmount='0',LTDoubleHrs='$LTDoubleHours',LTDoubleAmt='0',LTSingleHrs='$LTSingleHours',LTSingleAmt='0'
                        ,GrossAmt='0',NetPayment='0',Balance_PL='$BalancePL',Balance_CL='$balancecl',Balance_ML='$balanceml',Present='$Present',Absent='$Absent',leave1='$leave'
                        ,WeeklyOFF='$Weekly',Holiday='$holy' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'");

     }

     $sqlupdate=mysql_query("update db_monthlywage set Add_Arrears='$add_arrears',Ded_Other='$ded_other',Ded_LIC='$ded_lic',Ded_RDAmount='$ded_rdamount',Ded_TDS='$ded_tds',Ded_Advance='$ded_advance' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'");

//end of saving in monthlywage
/*    if($singledouble=="double")
    {
       //code for converting 60 percentile to 100%
             $intlatehours=(int)$latehours/1;
             $modlatehours=$latehours-$intlatehours;
            $lthrs= ($modlatehours*100)/60;
            $latehrs=(float)$intlatehours+$lthrs;

       $sql13=mysql_query("update db_dailyattendance set LT_Double='$latehours',LTDouble_Data='$latehrs' where TimeSheet='$timesheet' and ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
    }*/


/*       $sql10=mysql_query("update db_dailyattendance set TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',OT='$overtime',Remarks='$remarks',Other_Status='$substatus',Suffix_Prefix='$presuffix' where TimeSheet='$timesheet' and ID='$empid' and Today_Date='$todaydate1' and Month='$month'");   */
  //insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,OT,OT_Data,LT_Double,LTDouble_Data,LT_Single,LTSingle_Data,BalancePL,BalanceCL,BalanceML,Today_Date,Other_Status,Month,Remarks,Suffix_Prefix) values
     /*  if($flagupdatedaily == 1)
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

    $sql12=mysql_query("insert into db_adjustmentwork(sno,id,AdjWork,AdjL) values ('$maxsno','$empid','$todaydate','1')");
    }
    //echo $todaydate."<###>".$BalancePL;

     /*echo "calling adddata";*/

     }
   elseif($oper=="scandetails")
     {
             $empid=$_REQUEST['empid'];
             $todaydate=$_REQUEST['todaydate'];
             $todaydateacess=date('m/d/Y',strtotime($todaydate));
             $NextDateacess = date('m/d/Y', strtotime($todaydate . " +1 days"));
             $PreviousDateacess = date('m/d/Y', strtotime($todaydate . " -1 days"));
             $todaydate=date('Y-m-d',strtotime($todaydate));

                    $conn=odbc_connect('otp','','RamaChandra');
                    if (!$conn)
                      {exit("Connection Failed: " . $conn);}
                      //echo "SELECT srno,logtime,logdate,logid FROM log where logid = '$empid' order by srno";
                    $sql="SELECT srno,logtime,logdate,logid FROM log where logid = '$empid'  order by srno";
                    $rs=odbc_exec($conn,$sql);
                    if (!$rs)
                      {exit("Error in SQL");}
                      $saig=0;
                    if ($rs)
                    {
                         while(odbc_fetch_row($rs))
                         {
                           if($saig=="1")
                           {
                            $saig=0;
                            continue;
                           }
                           $SrNo=odbc_result($rs,"SrNo");
                           $LogID=odbc_result($rs,"LogID");
                           $LogDate=odbc_result($rs,"LogDate");
                           $Logtime=odbc_result($rs,"logtime");
                           $LogDate=substr($LogDate,0,10);

                           if(strtotime($LogDate) <= strtotime($todaydate))
                           {
                                if ($IN1=="")
                                {
                                    if(strtotime($LogDate) == strtotime($todaydate))
                                    {
                                    //echo "saeesh1";
                                    $IN1=$Logtime;
                                    $IN1=substr($IN1,11,8);
                                    $DTTimeIN1=$IN1;
                                    continue;
                                   }
                                   $saig=1;
                                   continue;
                                }
                           }
                                do
                                {
                                 IF (strtotime($LogDate) < strtotime($todaydate))
                                 {
                                  continue;
                                 }
                                 else
                                 {

                                   $OUT1=$Logtime;
                                   $OUT1=substr($OUT1,11,8);
                                   $DTTimeOUT2=$OUT1;
                                    //echo "Saeesh".$OUT1;
                                   break;
                                 }
                                }  while(1);
                               IF($OUT1!="")
                               {
                                   break;
                               }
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
                         $w=15;
                         $RTime=$r.":".$w;
                        }
                        else if($w >= 21 && $w <= 35)
                        {
                         $w=30;
                         $RTime=$r.":".$w;
                        }
                        else if($w >= 36 && $w <= 50)
                        {
                         $w=45;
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
                      echo $w."<###>".$ap1."<###>"."1";//first box display and am or pm  and presentbit == 1

                      }
                      else
                      {
                       echo "1"."<###>"."1"."<###>"."1";
                      }

                      if($OUT1!="")
                      {

                        //Start of timecon function
                        $w=substr($OUT1,3,2);   //minute
                        $r=substr($OUT1,0,2);   //hour

                        if($w > 10 && $w <= 20)
                        {
                         $w=15;
                         $RTime=$r.":".$w;
                        }
                        else if($w >= 21 && $w <= 35)
                        {
                         $w=30;
                         $RTime=$r.":".$w;
                        }
                        else if($w >= 36 && $w <= 50)
                        {
                         $w=45;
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

                      echo "<###>".$w."<###>".$ap2."<###>";//timeout2 second box display and am or pm  and presentbit == 1

                  if($DTTimeIN1 < "16:15" && $DTTimeIN1 >= "07:45")        //if($DTTimeIN1 < "16:15" && $DTTimeIN1 >= "07:45")
                    {
                        if($DTTimeIN1 >= "07:45" && $DTTimeIN1 <= "08:00")
                        {
                         //$DTTimeIN1="08:00";
                         echo "1"."<###>"."08:00"."<###>".$ap1."<###>";   //in1
                        }
                        if($DTTimeIN1 >= "13:00")     //if($DTTimeIN1 >= "13:00")
                        {
                         echo "2"."<###>"."00:00"."<###>".$ap1."<###>"."00:00"."<###>".$ap1; //out1 in2
                        }
                         else if($DTTimeOUT2 <= "17:00" && $DTTimeOUT2 >= "13:30")  // else if($DTTimeOUT2 <= "17:00" && $DTTimeOUT2 >= "13:30")
                        {
                          echo "3"."<###>"."13:00"."<###>".$ap2."<###>"."13:30"."<###>".$ap2;   //out1  in2
                        }
                        else if($DTTimeOUT2 < "13:30" && (strtotime($LogDate) == strtotime($todaydate)))  // else if($DTTimeOUT2 < "13:30" && (strtotime($LogDate) == strtotime($todaydate)))
                        {
                         echo "4"."<###>".$w."<###>".$ap2;  //out1
                        }
                        else if($DTTimeOUT2 > "13:30" && $DTTimeOUT2 <= "21:00")       // else if($DTTimeOUT2 > "13:30" && $DTTimeOUT2 <= "21:00")
                        {
                         echo "5"."<###>"."13:00"."<###>".$ap2."<###>"."13:30"."<###>".$ap2;     //out1  in2
                        }
                        else if($DTTimeOUT2 > "21:00" || (strtotime($LogDate) != strtotime($todaydate)))     //else if($DTTimeOUT2 > "21:00" || (strtotime($LogDate) != strtotime($todaydate)))
                        {
                         echo "6"."<###>"."13:00"."<###>".$ap2."<###>"."13:30"."<###>".$ap2."<###>"."20:30"."<###>".$ap2."<###>"."21:00"."<###>".$ap2;    //out1 in2
                        }
                    } //enf of if in1 4:15
                    else if($DTTimeIN1 >= "16:15" && $DTTimeIN1 < "19:45")         // else if($DTTimeIN1 >= "16:15" && $DTTimeIN1 < "19:45")
                    {
                            if($DTTimeIN1 >= "16:15" && $DTTimeIN1 <= "16:30" && $DTTimeOUT2 <= "01:30" && (strtotime($LogDate) != strtotime($todaydate)))     // if($DTTimeIN1 >= "16:15" && $DTTimeIN1 <= "16:30")
                            {
                             echo "7"."<###>"."16:30"."<###>".$ap2."<###>"."20:30"."<###>".$ap2."<###>"."21:00"."<###>".$ap2;  //in1 out1 in2
                            }
                          /*  if($DTTimeOUT2 <= "01:30" && (strtotime($LogDate) != strtotime($todaydate))) // if($DTTimeOUT2 <= "01:30" && (strtotime($LogDate) != strtotime($todaydate)))
                            {
                             echo "8"."<###>"."20:30"."<###>".$ap."<###>"."21:00"."<###>".$ap;   //out1 in2
                            }*/
                            else if($DTTimeOUT2 <= "21:00" && (strtotime($LogDate) == strtotime($todaydate)))  // else if($DTTimeOUT2 <= "21:00" && (strtotime($LogDate) == strtotime($todaydate)))
                           {
                            echo "9"."<###>".$w."<###>".$ap2;  //out1
                           }
                          else if($DTTimeOUT2 < "08:30" && $DTTimeOUT2 >= "05:00" && (strtotime($LogDate) != strtotime($todaydate)))
                           {
                            echo "10"."<###>"."20:30"."<###>".$ap2."<###>"."21:00"."<###>".$ap2."<###>"."04:00"."<###>".$ap2."<###>"."05:00"."<###>".$ap2."<###>".$w."<###>".$ap2;   //out1 in2  out2 in3 out3
                           }
                          else if($DTTimeOUT2 <= "05:00" && (strtotime($LogDate) != strtotime($todaydate)))
                          {
                           echo "11"."<###>"."20:30"."<###>".$ap2."<###>"."21:00"."<###>".$ap2;    //out1 in2
                          }
                          else if($DTTimeOUT2 <= "23:50" && (strtotime($LogDate) == strtotime($todaydate)))  //else if($DTTimeOUT2 <= "23:50" && (strtotime($LogDate) == strtotime($todaydate)))
                          {
                           echo "12"."<###>"."20:30"."<###>".$ap2."<###>"."21:00"."<###>".$ap2;    //out1 in2
                          }
                  }
                  else if ($DTTimeIN1 >= "19:45")         // else if ($DTTimeIN1 >= "19:45")
                  {
                         if($DTTimeIN1 >= "19:45" && $DTTimeIN1 <= "20:00")
                         {
                           echo "13"."<###>"."20:00"."<###>".$ap1."<###>"; //in1
                         }
                         if($DTTimeOUT2 >= "01:30" && (strtotime($LogDate) != strtotime($todaydate)))
                         {
                          echo "14"."<###>"."01:00"."<###>".$ap2."<###>"."01:30"."<###>".$ap2;   //out1 in2
                         }
                         else if($DTTimeOUT2 < "01:30" && (strtotime($LogDate) != strtotime($todaydate)))
                         {
                          echo "15"."<###>".$w."<###>".$ap2;             //out1
                         }
                        else if($DTTimeOUT2  < "23:45" && (strtotime($LogDate) == strtotime($todaydate)))  //else if($DTTimeOUT2  < "23:45" && (strtotime($LogDate) == strtotime($todaydate)))
                        {
                         echo "16"."<###>".$w."<###>".$ap2;             //out1
                        }
                }
                else if($DTTimeIN1 <= "00:30")
                {
                     echo "17"."<###>".$w."<###>".$ap1;             //out1
                }
                else if($DTTimeIN1 >= "01:00" && $DTTimeIN1 <= "07:30")
                {
                         if($DTTimeOUT2 > "13:30")        //if($DTTimeOUT2 > "13:30")
                         {
                          echo "18"."<###>"."13:00"."<###>".$ap2."<###>"."13:30"."<###>".$ap2;   //out1   in2
                         }
                        else if($DTTimeOUT2 <= "13:30")          // else if($DTTimeOUT2 <= "13:30")
                        {
                          echo "19"."<###>".$w."<###>".$ap2;  //out1
                        }
                }

               }

             }

             else
             {

             }
     }
?>