<?php
     include('dbconnection.php');
     $oper=$_REQUEST['oper'];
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
     if($oper=="loadlocate")
     {
     $locateid=$_REQUEST['locateid'];

     $sql2=mysql_query("select * from db_employeemaster where id='$locateid' and Status='$user'");
     $num2=mysql_num_rows($sql2);
     $row2=mysql_fetch_array($sql2);
     $EnjoyedCL=$row2['EnjoyedCL'];
     $EnjoyedPL=$row2['EnjoyedPL'];
     $EnjoyedML=$row2['EnjoyedML'];

     $CreditCL=$row2['CreditCL'];
     $CreditPL=$row2['CreditPL'];
     $CreditML=$row2['CreditML'];

     $OpeningCL=$row2['OpeningCL'];
     $OpeningPL=$row2['OpeningPL'];
     $OpeningML=$row2['OpeningML'];

     $BranchName=$row2['BranchName'];
     $Name=$row2['Name'];
     $Status=$row2['Status'];

     //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE

     $cl=$CreditCL+$OpeningCL-$EnjoyedCL;
     $pl=$CreditPL+$OpeningPL-$EnjoyedPL;
     $ml=$CreditML+$OpeningML-$EnjoyedML;

     $str1=$cl."---".$pl."---".$ml."---".$locateid."---".$BranchName."---".$Name;


/*       $sql1=mysql_query("select e.EnjoyedCL,e.EnjoyedPL,e.EnjoyedML,m.date1,m.status,m.OT,m.LT_Double,m.LT_Single,m.Other_Status,m.Company,m.BranchName,m.Month,m.ID,m.name,m.OT_Data,m.LTDouble_Data,m.LTSingle_Data from  db_employeemaster e,db_monthlyattendance m where e.id=m.ID and m.Month='$monthsql' ORDER BY m.date1"); */
       //echo "select * from db_monthlyattendance where ID='$locateid' and Month='$monthsql' ORDER BY date1";
       $sql1=mysql_query("select * from db_monthlyattendance where ID='$locateid' and Month='$monthsql' ORDER BY date1");
       $num1=mysql_num_rows($sql1);
       while($row1=mysql_fetch_array($sql1))
       {
       $status=$row1['status'];
       $statusstr .='---'.$status;
       $OT=$row1['OT'];
       $otstr .='---'.$OT;
       $LT_Double=$row1['LT_Double'];
       $LT_Doublestr .='---'.$LT_Double;
       $LT_Single=$row1['LT_Single'];
       $LT_Singlestr .= '---'.$LT_Single;
       $Other_Status=$row1['Other_Status'];
       $Other_Statusstr .= '---'.$Other_Status;
       }
       $numstr='---'.$num2.'---'.$Status.'---'.$num1;
        $str2=$numstr.$statusstr.$otstr.$LT_Doublestr.$LT_Singlestr.$Other_Statusstr;

        $str=$str1.$str2;
        echo $str;
     }

     if($oper=="toprecord")
     {
              $numofdays=$_REQUEST['numofdays'];
              $branch=$_REQUEST['branch'];
              $sql2=mysql_query("select * from db_employeemaster where Attendence_Type='MONTHLY' and EmpLeft='0' and BranchName='$branch' and CompanyName='$company_name' and Status='$user' order by id");
              $row2=mysql_fetch_array($sql2);
              $EnjoyedCL=$row2['EnjoyedCL'];
              $EnjoyedPL=$row2['EnjoyedPL'];
              $EnjoyedML=$row2['EnjoyedML'];

              $CreditCL=$row2['CreditCL'];
              $CreditPL=$row2['CreditPL'];
              $CreditML=$row2['CreditML'];

              $OpeningCL=$row2['OpeningCL'];
              $OpeningPL=$row2['OpeningPL'];
              $OpeningML=$row2['OpeningML'];

              $BranchName=$row2['BranchName'];
              $Name=$row2['Name'];
              $id=$row2['id'];
              $Status=$row2['Status'];

              //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE
              $cl=$CreditCL+$OpeningCL-$EnjoyedCL;
              $pl=$CreditPL+$OpeningPL-$EnjoyedPL;
              $ml=$CreditML+$OpeningML-$EnjoyedML;


                //echo "select * from db_monthlyattendance where Month='$monthsql' ORDER BY ID,date1 limit 0,$numofdays";
                $sql3=mysql_query("select * from db_monthlyattendance where Month='$monthsql' and ID='$id' ORDER BY ID,date1 limit 0,$numofdays");
                $num1=mysql_num_rows($sql3);
                while($row1=mysql_fetch_array($sql3))
                {
                $ID=$row1['ID'];
                $status=$row1['status'];
                $statusstr .='<###>'.$status;
                $OT=$row1['OT'];
                $otstr .='<###>'.$OT;
                $LT_Double=$row1['LT_Double'];
                $LT_Doublestr .='<###>'.$LT_Double;
                $LT_Single=$row1['LT_Single'];
                $LT_Singlestr .= '<###>'.$LT_Single;
                $Other_Status=$row1['Other_Status'];
                $Other_Statusstr .= '<###>'.$Other_Status;
                }



              $str1=$cl."<###>".$pl."<###>".$ml."<###>".$id."<###>".$BranchName."<###>".$Name;

                $numstr='<###>'.$num1."<###>".$Status;
                 $str2=$numstr.$statusstr.$otstr.$LT_Doublestr.$LT_Singlestr.$Other_Statusstr;
                 $str=$str1.$str2;
                 echo $str;
     }
     if($oper=="nextrecord")
     {
       $empid=$_REQUEST['empid'];
       $numofdays=$_REQUEST['numofdays'];
       $branch=$_REQUEST['branch'];
       $action=$_REQUEST['action'];
       $branchflag=0;

    if($action == "next")
    {
         if($branch == "-1")
          {      $branchflag=1;
                 $sqlrun=mysql_query("select * from db_employeemaster where id >'$empid' and Attendence_Type='MONTHLY' and CompanyName='$company_name' and EmpLeft='0' and Status='$user' order by id");
                  $numsqlrun=mysql_num_rows($sqlrun);
          }
          else
          {
                 $sqlrun=mysql_query("select * from db_employeemaster where id >'$empid' and BranchName='$branch' and Attendence_Type='MONTHLY' and CompanyName='$company_name' and EmpLeft='0' and Status='$user' order by id");    $numsqlrun=mysql_num_rows($sqlrun);
          }
    }

    if($action == "top")
    {
         if($branch == "-1")
          {      $branchflag=1;
                 $sqlrun=mysql_query("select * from db_employeemaster where Attendence_Type='MONTHLY' and EmpLeft='0'  and CompanyName='$company_name' and Status='$user' order by id");
                   $numsqlrun=mysql_num_rows($sqlrun);
          }
          else
          {
                 $sqlrun=mysql_query("select * from db_employeemaster where Attendence_Type='MONTHLY' and EmpLeft='0' and BranchName='$branch' and CompanyName='$company_name' and Status='$user' order by id");
                  $numsqlrun=mysql_num_rows($sqlrun);
          }
    }
    if($action == "previous")
    {
         if($branch == "-1")
          {      $branchflag=1;
          //echo "select * from db_employeemaster where id < '$empid' and Attendence_Type='MONTHLY' and CompanyName='$company_name' and EmpLeft='0' order by id desc limit 1";
                 $sqlrun=mysql_query("select * from db_employeemaster where id < '$empid' and Attendence_Type='MONTHLY' and CompanyName='$company_name' and EmpLeft='0' and Status='$user' order by id desc limit 1");             $numsqlrun=mysql_num_rows($sqlrun);
          }
          else
          {
                 $sqlrun=mysql_query("select * from db_employeemaster where id < '$empid' and BranchName='$branch' and Attendence_Type='MONTHLY' and CompanyName='$company_name' and EmpLeft='0' and Status='$user' order by id desc limit 1");
                $numsqlrun=mysql_num_rows($sqlrun);
          }
    }
    if($action == "bottom")
    {
         if($branch == "-1")
          {      $branchflag=1;
                 $sqlrun=mysql_query("select * from db_employeemaster where CompanyName='$company_name' and Attendence_Type='MONTHLY' and EmpLeft='0' and Status='$user' order by id DESC");
                  $numsqlrun=mysql_num_rows($sqlrun);
          }
          else
          {
                 $sqlrun=mysql_query("select * from db_employeemaster where CompanyName='$company_name' and BranchName='$branch' and Attendence_Type='MONTHLY' and EmpLeft='0' and Status='$user' order by id DESC");
                 $numsqlrun=mysql_num_rows($sqlrun);
          }
    }
    if($action == "chgbranch")
    {
         if($branch == "-1")
          {      $branchflag=1;
                 $sqlrun=mysql_query("select * from db_employeemaster where  CompanyName='$company_name' and Attendence_Type='MONTHLY' and EmpLeft='0' and Status='$user' order by id");
                  $numsqlrun=mysql_num_rows($sqlrun);
          }
          else
          {      // echo "select * from db_employeemaster where BranchName='$branch' and CompanyName='$company_name' and Attendence_Type='MONTHLY' and EmpLeft='0' order by id";
                 $sqlrun=mysql_query("select * from db_employeemaster where BranchName='$branch' and CompanyName='$company_name' and Attendence_Type='MONTHLY' and EmpLeft='0' and Status='$user' order by id");
                  $numsqlrun=mysql_num_rows($sqlrun);
          }
    }
       $runrow=mysql_fetch_array($sqlrun);
       $id=$runrow['id'];
       $BranchName=$runrow['BranchName'];
       $Name=$runrow['Name'];
       $Status=$runrow['Status'];
       $WeeklyOff=$runrow['WeeklyOff'];
       $State=$runrow['State'];

              $EnjoyedCL=$runrow['EnjoyedCL'];
              $EnjoyedPL=$runrow['EnjoyedPL'];
              $EnjoyedML=$runrow['EnjoyedML'];

              $CreditCL=$runrow['CreditCL'];
              $CreditPL=$runrow['CreditPL'];
              $CreditML=$runrow['CreditML'];

              $OpeningCL=$runrow['OpeningCL'];
              $OpeningPL=$runrow['OpeningPL'];
              $OpeningML=$runrow['OpeningML'];

              $BalanceCL=$runrow['BalanceCL'];
             /* $BalancePL=$runrow['BalancePL']; */
              $BalanceML=$runrow['BalanceML'];


       //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE

       $BalancePL=$OpeningPL + $CreditPL -$EnjoyedPL;

         $sql21=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedCL=$row21['EnjoyedCL'];
       //CODE FOR LEAVE

       $BalanceCL=$OpeningCL + $CreditCL -$EnjoyedCL;

              $cl=$BalanceCL;
              $pl=$BalancePL;
              $ml=$BalanceML;

      //////monthlyatten data//////////////////////////////////////////
      //echo "select * from db_monthlyattendance where Month='$monthsql' and ID ='$id' ORDER BY date1,ID limit 0,$numofdays";
             $sql3=mysql_query("select * from db_monthlyattendance where Month='$monthsql' and ID ='$id' ORDER BY date1,ID limit 0,$numofdays");
       $num1=mysql_num_rows($sql3);
       if($num1 > 0)
       {        $i=1;
            ?>
                <div style="overflow: scroll;width: 434px;height: 440px;">
                <table border="1px;" style="width: 434px;background-color: #ffffff;" scrollbars="yes">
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
                            </div>
<?
                }

        /////end of monthlyattn data/////////////////////////////////////
      else
      {
?>
    <div style="overflow: scroll;width: 434px;height: 440px;">
  <table border="1px;" style="width: 434px;background-color: #ffffff;" scrollbars="yes">
<?
        for($i=1;$i<=$numofdays;$i++)
       {
         $str="";
                $ilength=strlen($i);
                if($ilength == "1")
                {
                    $iextended="0".$i;
                }
                else
                {
                    $iextended=$i;
                }

             $sql0=mysql_query("select * from db_holidaymaster where Companyname='$company_name' and Holiday='$year-$month_in_num-$iextended' and Statename='$State'");
             $row0=mysql_num_rows($sql0);
             if ($row0>0)
             {
              $str="Hol.";
             }

            $jd=cal_to_jd(CAL_GREGORIAN,$month_in_num,$i,$year);
            $dayofweek=(jddayofweek($jd,1));
                  if($dayofweek=="Sunday" && $WeeklyOff=="SUNDAY")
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
           }//end of else
                            ?></table>
                            </div>

                <?
                if($branchflag == 1)
                {
                  $BranchName="";
                }

        //to take data from monthly child attend
        //echo "select * from monthlychildattend where ID='$id' and CompanyName='$company_name' and Month='$monthsql'";
        $sqlchld=mysql_query("select * from monthlychildattend where ID='$id' and CompanyName='$company_name' and Month='$monthsql'");
        $numchld=mysql_num_rows($sqlchld);
        $rowchld=mysql_fetch_array($sqlchld);
        if($numchld > 0)
        {
                $Working=$rowchld['Working'];
                $Holiday=$rowchld['Holiday'];
                $Leave1=$rowchld['Leave1'];
                $WeeklyOff=$rowchld['WeeklyOff'];
                $Absent=$rowchld['Absent'];
                $Total=$rowchld['Total'];
        }
        else
        {
             $Working ="";
             $Holiday ="";
             $Leave1 ="";
             $WeeklyOff ="";
             $Absent ="";
             $Total ="";
        }
              echo "<######>".$cl."<###>".$pl."<###>".$ml."<###>".$id."<###>".$BranchName."<###>".$Name."<###>".$Status."<###>".$Working."<###>".$Absent."<###>".$Leave1."<###>".$Holiday."<###>".$WeeklyOff."<###>".$Total."<###>".$numsqlrun;

     }
     if($oper=="bottomrecord")
     {
       $numofdays=$_REQUEST['numofdays'];
            $branch=$_REQUEST['branch'];
                //echo "select * from db_employeemaster where id='$ID'";
              $sql2=mysql_query("select * from db_employeemaster where CompanyName='$company_name' and BranchName='$branch' and Attendence_Type='MONTHLY' and EmpLeft='0' and Status='$user' order by id DESC");
              $row2=mysql_fetch_array($sql2);
              $EnjoyedCL=$row2['EnjoyedCL'];
              $EnjoyedPL=$row2['EnjoyedPL'];
              $EnjoyedML=$row2['EnjoyedML'];

              $CreditCL=$row2['CreditCL'];
              $CreditPL=$row2['CreditPL'];
              $CreditML=$row2['CreditML'];

              $OpeningCL=$row2['OpeningCL'];
              $OpeningPL=$row2['OpeningPL'];
              $OpeningML=$row2['OpeningML'];

              $BranchName=$row2['BranchName'];
              $Name=$row2['Name'];
              $ID=$row2['id'];
              $Status=$row2['Status'];

              //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE

              $cl=$CreditCL+$OpeningCL-$EnjoyedCL;
              $pl=$CreditPL+$OpeningPL-$EnjoyedPL;
              $ml=$CreditML+$OpeningML-$EnjoyedML;

      //echo "select * from db_monthlyattendance where Month='$monthsql' order ID DESC, date1 ASC LIMIT  0,$numofdays";
       $sql3=mysql_query("select * from db_monthlyattendance where Month='$monthsql' and ID='$ID', date1 ASC LIMIT  0,$numofdays");
       $num1=mysql_num_rows($sql3);

                while($row1=mysql_fetch_array($sql3))
                {

                $status=$row1['status'];
                $statusstr .='---'.$status;
                $OT=$row1['OT'];
                $otstr .='---'.$OT;
                $LT_Double=$row1['LT_Double'];
                $LT_Doublestr .='---'.$LT_Double;
                $LT_Single=$row1['LT_Single'];
                $LT_Singlestr .= '---'.$LT_Single;
                $Other_Status=$row1['Other_Status'];
                $Other_Statusstr .= '---'.$Other_Status;
                }


              $str1=$cl."---".$pl."---".$ml."---".$ID."---".$BranchName."---".$Name;

                $numstr='---'.$num1."---".$Status;
                 $str2=$numstr.$statusstr.$otstr.$LT_Doublestr.$LT_Singlestr.$Other_Statusstr;

                 $str=$str1.$str2;
                 echo $str;
     }

     if($oper=="previousrecord")
     {
       $empid=$_REQUEST['empid'];
       $numofdays=$_REQUEST['numofdays'];
       $branch=$_REQUEST['branch'];
       //echo "select * from db_employeemaster where id < '$empid' and BranchName='$branch' and Attendence_Type='MONTHLY' and CompanyName='$company_name' and EmpLeft='0' order by id desc limit 1";
              $sql2=mysql_query("select * from db_employeemaster where id < '$empid' and BranchName='$branch' and Attendence_Type='MONTHLY' and CompanyName='$company_name' and EmpLeft='0' and Status='$user' order by id desc limit 1");
              $num2=mysql_num_rows($sql2);
              $row2=mysql_fetch_array($sql2);
              $EnjoyedCL=$row2['EnjoyedCL'];
              $EnjoyedPL=$row2['EnjoyedPL'];
              $EnjoyedML=$row2['EnjoyedML'];

              $CreditCL=$row2['CreditCL'];
              $CreditPL=$row2['CreditPL'];
              $CreditML=$row2['CreditML'];

              $OpeningCL=$row2['OpeningCL'];
              $OpeningPL=$row2['OpeningPL'];
              $OpeningML=$row2['OpeningML'];

              $BranchName=$row2['BranchName'];
              $Name=$row2['Name'];
              $Status=$row2['Status'];
              $id=$row2['id'];

              //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE
              $cl=$CreditCL+$OpeningCL-$EnjoyedCL;
              $pl=$CreditPL+$OpeningPL-$EnjoyedPL;
              $ml=$CreditML+$OpeningML-$EnjoyedML;
    //echo "select * from db_monthlyattendance where Month='$monthsql' and ID =(select max(ID) from db_employeemaster where ID < '$empid') ORDER BY date1,ID limit 0,$numofdays";
       $sql3=mysql_query("select * from db_monthlyattendance where Month='$monthsql' and ID ='$id' ORDER BY date1,ID limit 0,$numofdays");
       $num1=mysql_num_rows($sql3);
       if($num1 > 0)
       {
                while($row1=mysql_fetch_array($sql3))
                {
                $ID=$row1['ID'];
                $status=$row1['status'];
                $statusstr .='---'.$status;
                $OT=$row1['OT'];
                $otstr .='---'.$OT;
                $LT_Double=$row1['LT_Double'];
                $LT_Doublestr .='---'.$LT_Double;
                $LT_Single=$row1['LT_Single'];
                $LT_Singlestr .= '---'.$LT_Single;
                $Other_Status=$row1['Other_Status'];
                $Other_Statusstr .= '---'.$Other_Status;
                }
        }

              $str1=$cl."---".$pl."---".$ml."---".$id."---".$BranchName."---".$Name;

                $numstr='---'.$num2.'---'.$Status.'---'.$num1;
                 $str2=$numstr.$statusstr.$otstr.$LT_Doublestr.$LT_Singlestr.$Other_Statusstr;

                 $str=$str1.$str2;
                 echo $str;

     }
     if($oper=="changebranch")
     {
            $branch=$_REQUEST['branch'];
            $numofdays=$_REQUEST['numofdays'];
              $sql2=mysql_query("select * from db_employeemaster where BranchName='$branch' and CompanyName='$company_name' and Attendence_Type='MONTHLY' and Status='$user' order by id");
              $row2=mysql_fetch_array($sql2);
              $EnjoyedCL=$row2['EnjoyedCL'];
              $EnjoyedPL=$row2['EnjoyedPL'];
              $EnjoyedML=$row2['EnjoyedML'];

              $CreditCL=$row2['CreditCL'];
              $CreditPL=$row2['CreditPL'];
              $CreditML=$row2['CreditML'];

              $OpeningCL=$row2['OpeningCL'];
              $OpeningPL=$row2['OpeningPL'];
              $OpeningML=$row2['OpeningML'];

              $BranchName=$row2['BranchName'];
              $Name=$row2['Name'];
                $ID=$row2['id'];

                //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE

              $cl=$CreditCL+$OpeningCL-$EnjoyedCL;
              $pl=$CreditPL+$OpeningPL-$EnjoyedPL;
              $ml=$CreditML+$OpeningML-$EnjoyedML;
            //echo "select * from db_monthlyattendance where Month='$monthsql' and BranchName='$branch' ORDER BY ID,date1 limit 0,$numofdays";
                $sql3=mysql_query("select * from db_monthlyattendance where Month='$monthsql' and BranchName='$branch' and ID='$ID' ORDER BY ID,date1 limit 0,$numofdays");
                $num1=mysql_num_rows($sql3);
                while($row1=mysql_fetch_array($sql3))
                {

                $status=$row1['status'];
                $statusstr .='---'.$status;
                $OT=$row1['OT'];
                $otstr .='---'.$OT;
                $LT_Double=$row1['LT_Double'];
                $LT_Doublestr .='---'.$LT_Double;
                $LT_Single=$row1['LT_Single'];
                $LT_Singlestr .= '---'.$LT_Single;
                $Other_Status=$row1['Other_Status'];
                $Other_Statusstr .= '---'.$Other_Status;
                }



              $str1=$cl."---".$pl."---".$ml."---".$ID."---".$BranchName."---".$Name;

                $numstr='---'.$num1;
                 $str2=$numstr.$statusstr.$otstr.$LT_Doublestr.$LT_Singlestr.$Other_Statusstr;

                 $str=$str1.$str2;
                 echo $str;
     }
     if($oper=="loadnew")
     {
            $empid=$_REQUEST['empid'];
            $branch=$_REQUEST['branch'];
            //echo "select * from db_monthlyattendance where Month='$monthsql' and BranchName='$branch' and ID='$empid'";
            $sql7=mysql_query("select * from db_monthlyattendance where Month='$monthsql' and BranchName='$branch' and ID='$empid' order by date1");
            $num7=mysql_num_rows($sql7);
            if($num7 > 0)
            {
                $row7=mysql_fetch_array($sql7);
                $status=$row7['status'];
                $OT=$row7['OT'];
                $LT_Double=$row7['LT_Double'];
                $LT_Single=$row7['LT_Single'];
                $Other_Status=$row7['Other_Status'];

                echo "1"."<###>".$OT."<###>".$LT_Double."<###>".$LT_Single."<###>".$Other_Status;
            }
            else
            {

            }

     }
     if($oper=="checkstaffwork")
     {
            $empid=$_REQUEST['empid'];
            $i=$_REQUEST['i'];
                 $sqlstaffwork=mysql_query("select * from db_employeemaster where CompanyName='$company_name' and id='$empid' and Status='$user'");
                $runstafwork=mysql_fetch_array($sqlstaffwork);
                $Staff_Worker=$runstafwork['Staff_Worker'];
                echo $Staff_Worker."<###>".$i;
     }

     if($oper=='getsubcode')
     {
        $term = strip_tags(substr($_GET['searchit'],0, 100));
        $term = mysql_escape_string($term);
       /*$q = strtolower($_GET["q"]);
        if($q==" ")
        {
            $q="";
        }
        $q=trim($q);
        //echo "Select dwgno from db_mdrawingmaster where (upper(dwgno) Like '$q%' or lower(dwgno) like '$q%') order by dwgno";*/
        $result3=mysql_query("select * from  db_employeemaster where Attendence_Type='MONTHLY' and EmpLeft='0' and CompanyName='$company_name' and Name like '$term%' and Status='$user' order by id");
        $n=mysql_num_rows($result3);
        $str="<select size='10' class='select-list' id='locateid' name='locateid'  onkeydown='loadlocate(event);' onchange='setfield(this.value);' style='width:420px;'>";
        if($n>0)
        {
            while($rs=mysql_fetch_array($result3))
            {
                    $id=$rs['id'];
                    $name=$rs['Name'];
                    //echo "$name\n";
                    $str.="<option value='$id'>$name--$id</option>";
            }
        }
        else
        {
            //echo "No Records Found.";
            $str.="<option value='-1'>No Records Found.</option>";
        }
        $str.="</select>";
        echo "$str";
    }
    else if($oper=='pendingleave')
    {
        $empid=$_REQUEST['empid'];
        $dayofmonth=$_REQUEST['dayofmonth'];

       // $sqladjwork=mysql_query("select * from db_adjustmentwork where id='$empid' and (AdjL is NULL or AdjL='0000-00-00') and day(Adjwork) in (select date1 from db_monthlyattendance where id='$empid' and status='AdjW.')");
       //echo ("select * from db_adjustmentwork where id='$empid' and (AdjL is NULL or AdjL='0000-00-00')");
       $sqladjwork=mysql_query("select * from db_adjustmentwork where id='$empid' and (AdjL is NULL or AdjL='0000-00-00')");
        $sqlnumadjwork=mysql_num_rows($sqladjwork);
        if($sqlnumadjwork > 0)
        {
            ?>
            <div style="text-align: right;height: 15px;"><img src="img/close.png" style="margin-bottom: 7px;" onclick="closediv(<?php echo $dayofmonth; ?>)" width="15px" height="15px" /></div>
            <table style="background-color: #fff;width: 350px; border: 1 px solid;">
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
                                <td><input type="text" id="adjdatetextbox" onkeypress="adjleaveclick(event,'<?php echo $AdjWork; ?>','<?php echo $dayofmonth; ?>');" style="width: 40px;"></td>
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
            //echo 0;
            echo "0###".$dayofmonth;
        }
    }
    elseif($oper=="adjleaveclick")
    {
        $empid=$_REQUEST['empid'];
        $d=$_REQUEST['d'];
        $todaydate=$d.'-'.$month.'-'.$year;
        $month1=date('F',strtotime($month));
        $month1=date('m',strtotime($month1));
        $monthyear=$month1."/".$year;

        $adjwork=$_REQUEST['adjwork'];
        $todaydate=date('Y-m-d',strtotime($todaydate));
        $adjwork=date('Y-m-d',strtotime($adjwork));

        $sqlinsertadjl=mysql_query("update db_adjustmentwork set AdjL='$todaydate' where id='$empid' and (AdjL is NULL or  AdjL='0000-00-00') and AdjWork='$adjwork' order by id");
        // echo ("select * from db_monthlyattendance where ID='$empid' and Month='$monthyear' and date1='$d'");
        $checkajdw=mysql_query("select * from db_monthlyattendance where ID='$empid' and Month='$monthyear' and date1='$d'");
        $checknumrows=mysql_num_rows($checkajdw);
        //echo "\n".$checknumrows;
        if($checknumrows>0)
        {
            $sql1=mysql_query("update db_monthlyattendance set status='AdjLeave' where ID='$empid' and Month='$monthyear' and date1='$d'");
        }
        echo $todaydate;
    }
    elseif($oper=="adjwork1")
    {
        $empid=$_REQUEST['empid'];
        $d=$_REQUEST['d'];
        $todaydate=$d.'-'.$month.'-'.$year;
        $month1=date('F',strtotime($month));
        $month1=date('m',strtotime($month1));
        $monthyear=$month1."/".$year;


                      $todaydate=$d.'-'.$month.'-'.$year;

                      $todaydate=date('Y-m-d',strtotime($todaydate));
                    $checkajdw=mysql_query("select AdjWork from db_adjustmentwork where id='$empid' and AdjWork='$todaydate'");
                    $checknumrows=mysql_num_rows($checkajdw);
                    if($checknumrows==0)
                    {
                      $sql11=mysql_query("select max(sno) as maxsno from db_adjustmentwork");
                      $row=mysql_fetch_array($sql11);
                      $maxsno=$row['maxsno']+1;
                      //echo ("insert into db_adjustmentwork(sno,id,AdjWork) values ('$maxsno','$empid','$todaydate')");
                      $sql12=mysql_query("insert into db_adjustmentwork(sno,id,AdjWork) values ('$maxsno','$empid','$todaydate')");
                    }

    }

?>