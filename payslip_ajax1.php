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
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

        $lastdayofmonth=$num_of_days."/".$month_in_num."/".$year;
        $month1=date('m',strtotime($month));
         $uyear=$year."/".$month1."/01";
        $monthsql=$month_in_num."/".$year;
        include('dbconnection.php');
        include('paging.php');
     ?>

     <?
     $flag=$_REQUEST['flag'];
     $empid=$_REQUEST['empid'];
     $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
     $row2=mysql_fetch_array($sql2);
     $address = $row2['address'];
     $JoinDate = $row2['JoinDate'];
     ?>

     <?

     if($flag == 1)
     {
      
     $sql3=mysql_query("select m.Basic,m.DA,m.Present,m.Leave1,m.Holiday,m.weeklyoff,e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS,e.branchname,e.uan,e.Attendance_Allowance,e.Production_Allowance,e.Conv_Allowance,e.Special_Allowance,e.Tea_Allowance,e.Medical_Allowance,e.Other_Allowance,m.ded_dec from db_employeemaster e,db_monthlywage m where e.id=m.id and e.CompanyName=m.CompanyName and e.CompanyName='$company_name' and m.month1='$monthsql' AND (MONTH(e.LeftDate)>='$month' and (YEAR(e.LeftDate)>='$year') OR e.EmpLeft=0) and e.Status='$user' order by e.id");



     $num3=mysql_num_rows($sql3);
     if($num3 > 0)
     {     $i=1;
     while($row3=mysql_fetch_array($sql3))
     {

     $branchname=$row3['branchname'];

     $sql2_1=mysql_query("select esi,pf from db_companystandards where branch='$branchname' and companyname='$company_name' and fdate <= '$uyear' and tdate >= '$uyear' ");
     $row2_1=mysql_fetch_array($sql2_1);
     $esiname = $row2_1['esi'];
     $pf_per = $row2_1['pf'];
    // $pf_per = 10;


     $JoinDate=$row3['JoinDate'];
     $JoinDate=date('d-m-Y',strtotime($JoinDate));
     $Employee_PFno=$row3['Employee_PFno'];
     $Employee_ESIno=$row3['Employee_ESIno'];
     $OpeningPL=$row3['OpeningPL'];
     $CreditPL=$row3['CreditPL'];
     //$EnjoyedPL=$row3['EnjoyedPL'];
     $Basic=$row3['Basic'];
     $DA=$row3['DA'];
     $Name=$row3['Name'];
     $id=$row3['id'];
     $uan=$row3['uan'];
     $ded_dec=$row3['ded_dec'];

    /* if ($id=='3405')
     {
       echo"select e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS from db_employeemaster e,db_monthlywage m where e.id=m.id and e.CompanyName=m.CompanyName and e.CompanyName='$company_name' and m.month1='$monthsql' and e.EmpLeft='0' and e.Status='PMT' order by e.id";
     }*/
       $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
     $Absent=$row3['Absent'];
     $Present=$row3['Present']+$row3['Leave1']+$row3['Holiday'];

     $MonthlyWage=$row3['MonthlyWage'];
     $pf=$row3['pf'];
     $Add_Arrears=$row3['Add_Arrears'];
     $esi=$row3['esi'];
     $LTSingleHrs=$row3['LTSingleHrs'];
     $LTDoubleHrs=$row3['LTDoubleHrs'];
     $OTWorkedHrs=$row3['OTWorkedHrs'];
     $OTAmount=$row3['OTAmount'];
     $LTDoubleAmt=$row3['LTDoubleAmt'];
     $LTSingleAmt=$row3['LTSingleAmt'];
     $AdvOpeningBalance=$row3['AdvOpeningBalance'];
     $Ded_Advance1=$row3['Ded_Advance'];
     $Ded_Advance=$Ded_Advance1+$ded_dec;
      if($AdvOpeningBalance==0)
     {
       $q1=mysql_query("select OpeningBalance,Deduction from db_advanceregister WHERE id='$id' and companyname='$company_name'");
       $r1=mysql_fetch_array($q1);
       $AdvOpeningBalance=$r1['OpeningBalance'];
      // $Ded_Advance=$r1['Deduction'];

     }
     $Add_AttenAllowance=$row3['Add_AttenAllowance'];
     $Add_ProdAllowance=$row3['Add_ProdAllowance'];
     $Add_ConvAllowance=$row3['Add_ConvAllowance'];
     $Add_SpAllowance=$row3['Add_SpAllowance'];
     $Add_TeaAllowance=$row3['Add_TeaAllowance'];
     $Add_MedAllowance=$row3['Add_MedAllowance'];
     $Add_OtherAllowance=$row3['Add_OtherAllowance'];
     $ProfTax=$row3['ProfTax'];
     $Ded_LIC=$row3['Ded_LIC'];
     $Ded_TDS=$row3['Ded_TDS'];
     $paymentadjust=$row3['paymentadjust'];
     $Ded_Other=$row3['Ded_Other'];
     $total= $OpeningPL + $CreditPL - $EnjoyedPL;
     $TotalAllowances=$Add_AttenAllowance+$Add_ProdAllowance+$Add_ConvAllowance+$Add_SpAllowance+$Add_TeaAllowance+$Add_MedAllowance+$Add_OtherAllowance;
     $sql33=mysql_query("SELECT Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance FROM db_empsalary_log WHERE emp_id='$id' and CompanyName='$company_name' order by modifydate desc limit 1");
     $row33=mysql_fetch_array($sql33);

     $Attendance_Allowance=$row33['Attendance_Allowance'];
     $Production_Allowance=$row33['Production_Allowance'];
     $Conv_Allowance=$row33['Conv_Allowance'];
     $Special_Allowance=$row33['Special_Allowance'];
     $Tea_Allowance=$row33['Tea_Allowance'];
     $Medical_Allowance=$row33['Medical_Allowance'];
     $Other_Allowance=$row33['Other_Allowance'];
     $actTotalAllowances=$Attendance_Allowance+$Production_Allowance+$Conv_Allowance+$Special_Allowance+$Tea_Allowance+$Medical_Allowance+$Other_Allowance;
     if($user=='PMT')
     {

     ?>

     <div class="single_record">
     <table width="960;" style="margin: 0 auto;" cellpadding="0" cellspacing="0" border="0">
     <thead>
     <tr><th colspan="7" align="center"><? echo $company_name;?></th></tr>
     <tr><th colspan="7" align="center"><? echo $address;?></th></tr>
     <tr><th colspan="7" align="center">PAY-SLIP FOR THE MONTH/YEAR : <?echo $monthsql;?></th></tr>
     <tr><td align="left">Joining Date : <?echo $JoinDate;?></td><td colspan=2 align='center'>PF No: <?echo $Employee_PFno;?></td><td align='center'>ESI No: <?echo $Employee_ESIno;?></td>
     <td colspan=2 align='center'>UAN No:<?echo $uan;?></td></tr>
     <tr><td colspan="7" style="border-bottom: 1px dashed;"></td></tr>
     </thead>
     <tbody>
     <tr style="margin-top: 1px solid;">
     <td style="" colspan="2">Name:<b><? echo $Name;?></b></b></td><td align="left" colspan="2"><i>Salary for No. of Days : <?php echo $Present; ?></i></td><td></td><td colspan="2">Code No. &nbsp;&nbsp;&nbsp;&nbsp;: <? echo $id;?></td>
     </tr>
     <tr>
     <!--<td>Additions = Basic + D.A</td><td><?php echo $Absent;?></td><td>Days</td><td><?echo $MonthlyWage;?></td><td>Deductions</td><td>PF 12.00%</td><td><?echo $pf;?></td>-->
     <td>Additions = Basic + D.A</td><td><?php echo $Basic."+".$DA;?></td><td align="center"><?php echo "&nbsp;";?></td><td><?echo $MonthlyWage;?></td><td>Deductions</td><td style='width:90px'  >PF <? echo number_format($pf_per,2,".",""); ?>%</td><td><?echo $pf;?></td>
     </tr>
     <tr>

      <td>Arrears</td><td>&nbsp;</td><td>&nbsp;</td><td><?php echo $Add_Arrears;?></td><td>&nbsp;</td><td><? echo "ESI ".$esiname."%";?></td><td><?echo $esi;?></td>
     </tr>
     <tr>
     <?

      //$LateHrs=$LTDoubleHrs + ($LTSingleHrs/2);
      $LateHrs=$LTDoubleHrs + ($LTSingleHrs);
            //echo "$LateHrs=$LTDoubleHrs + ($LTSingleHrs)<br/>";

      if($OTWorkedHrs > $LateHrs)
      {
       $otHrs=$OTWorkedHrs - $LateHrs;
      }
      else
      {
        $otHrs=0;
      }
      if($OTWorkedHrs > $LateHrs)
       {
         $OTHRS = $OTWorkedHrs - $LateHrs;
       }
       else
       {
          $OTHRS=0;
       }
       if($OTHRS > 0)
       {
         $otAmt = $OTAmount - $LTDoubleAmt - $LTSingleAmt;
       }
       else
       {
         $otAmt = 0;
       }
     ?>
     <td></td><td></td><td>&nbsp;</td><td></td><td>Advance Op:</td><td><?echo $AdvOpeningBalance;?></td><td><?echo $Ded_Advance;?></td>
     </tr>
     <?

      if($LateHrs > $OTWorkedHrs)
      {
         $latehrs=$LateHrs - $OTWorkedHrs;

      }
      if($LateHrs > $OTWorkedHrs)
      {
         $LTHRS = $LateHrs - $OTWorkedHrs;

      }
      if($LateHrs=='0')
      {
          $LTHRS=0;
          $latehrs=0;

      }

      if($LTHRS > 0)
      {
        $LateAmt = $LTDoubleAmt + $LTSingleAmt - $OTAmount;

      }
      else
      {
        $LateAmt =0;
        //echo "latehrs=$latehrs";
      }

     ?>
     <tr>
     <td>Other Allowances</td><td><?php echo number_format($actTotalAllowances,2);?></td><td>&nbsp;</td><td><?echo number_format($TotalAllowances,2);?></td>
     <td>Late Hrs</td><td><?echo $latehrs;?></td><td><?echo $LateAmt;?></td>
     </tr>

      <tr>
      <td style=""><b></b></td><td style=""><b></b></td><td>&nbsp;</td><td style="text-align: left;"></td>
      <td>Prof. Tax</td><td>&nbsp;</td><td><?echo $ProfTax;?></td>
     </tr>

     <tr>
      <td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>LIC Ded.</td><td>&nbsp;</td><td><?echo $Ded_LIC;?></td>
     </tr>
     <tr>
      <td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>TDS Deduction</td><td>&nbsp;</td><td><?echo $Ded_TDS;?></td>
     </tr>
     <?
       if($paymentadjust=="")
       {
        $paymentadjust=0;
       }
       else
       {
        $paymentadjust=$paymentadjust;
       }
     ?>
     <tr>
      <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td style="text-align: right;"></td><td style="text-align: left;">Payment Adjustment </td><td></td><td><?echo $paymentadjust;?></td>
      </tr>
      <tr>
      <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td style="text-align: right;"></td><td style="text-align: left;">Other Deduction </td><td></td><td><?echo $Ded_Other;?></td>
     </tr>
<?
   $Addition = $MonthlyWage + $Add_Arrears + $otAmt + $TotalAllowances;
   $Deduction = $Ded_TDS + $LateAmt + $pf + $esi + $Ded_LIC + $ProfTax + $Ded_Advance +  $Ded_Other + $paymentadjust;
   $NETPAY=$Addition - $Deduction;
   $ClosingBalance=$AdvOpeningBalance - $Ded_Advance;
   if($ClosingBalance < 0)
   {
    $ClosingBalance=$ClosingBalance*(-1);
   }

   $new_total=$Basic+$DA+$actTotalAllowances;
?>
    <tr>
     <td>***TOTALS***</td><td style="border-bottom: 1px dashed;border-top: 1px dashed; text-align: left;"><?php echo  number_format($new_total,2);?></td><td><div ></div></td><td style="border-bottom: 1px dashed;border-top: 1px dashed; text-align: left;"> <?echo number_format($Addition,2);?>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td><div style="border-bottom: 1px dashed;border-top: 1px dashed;"><?echo number_format($Deduction,2);?></div></td>
     </tr>
     <tr>
     <td></td>
     </tr>
     <?
     $Totaldeduction=$Ded_TDS + $LateAmt + $pf + $esi + $Ded_LIC + $ProfTax +  $Ded_Advance + $Ded_Other + $paymentadjust;
     ?>
     <tr>
     <td>Total Deductions</td><td>&nbsp;&nbsp;&nbsp;&nbsp;</td><td></td> <td style="text-align: left;"><?echo number_format($Totaldeduction,2);?></td>
     </tr>
     <tr>
     <td>***NET PAYABLE***</td><td>&nbsp;</td><td style="text-align: right;"></td><td><?echo number_format($NETPAY,2);?></td><td></td> <td style="text-align: left;">
     </td>
     </tr>
     <tr>
     <td>Employee's Signature</td><td colspan="4" style="padding-left:75px;">This is Computer Generated Signature Not Required</td>
     </tr>
          <tr>
     <td>&nbsp;</td>
     </tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
     </tbody>
     </table>
      <?

      $j=$i%4;

      $i++;


    if($j==0)
    {      ?>
     </div>

     <div class="single_record"></div>
    <?
    }

      $LTHRS=0;
      $latehrs=0;
    }
    else
    {
         ?>

     <div class="single_record">
     <table width="960;" style="margin: 0 auto;" cellpadding="0" cellspacing="0" border="0">
     <thead>
      <?php
      if($company_name=="ELEGANT OFFSET PRINTERS PVT.LTD.")
      {
        $company_name1="EOPPL";
      }
      else
      {
        $company_name1="I";
      }
      ?>
   <!--  <tr><th colspan="7" align="center"><? echo $company_name1;?></th></tr>
     <tr><th colspan="7" align="center">WAGES FOR THE MONTH/YEAR : <?echo $monthsql;?></th></tr>
     <tr><td align="left">Joining Date : <?echo $JoinDate;?></td><td align="left"></td><td align="center"></td><td></td>
     <td align="center">Leave Bal as on:<?echo $lastdayofmonth;?></td><td align="center"><?echo $total;?></td></tr>
     <tr><td colspan="7" style="border-bottom: 1px dashed;"></td></tr> -->
      <tr><th colspan="7" align="center"><? echo $company_name1;?> - WAGES FOR THE MONTH/YEAR : <?echo $monthsql;?></th></tr>
     <tr>
      <td style="" colspan="2">Name:<b><? echo $Name;?></b></td>
      <td colspan="2" align="left"><i>Wages for No. of Days: <?php echo $Present; ?></i></td>
      
      <td align="center"><?echo $total;?></td>
      <td align="right">No. : <? echo $id;?></td>
   </tr>
     </thead>
     <tbody>
     <!-- <tr style="margin-top: 1px solid;">
     <td style="" colspan="2">Name:<b><? echo $Name;?></b></b></td><td align="left" colspan="2"><i>Wages for No. of Days : <?php echo $Present; ?></i></td><td></td><td colspan="2">Code No. &nbsp;&nbsp;&nbsp;&nbsp;: <? echo $id;?></td>
     </tr> -->
     <tr style="margin-top: 1px solid;">
     <!--  <td colspan="2" >Code No. : <? echo $id;?></td> -->
      <td colspan="2" align="left">Joining Date : <?echo $JoinDate;?></td>
       <td colspan=2 align='left'>Leave Bal as on:<?echo $lastdayofmonth;?></td>
     <!-- <td align="center"><?echo $total;?></td> -->
     <!-- <td style="" colspan="2">Name:<b><? echo $Name;?></b></b></td><td align="left" colspan="2"><i>Wages for No. of Days: <?php echo $Present; ?></i></td><td></td><td>Code No. : <? echo $id;?></td> -->
     </tr>
      <tr><td colspan="7" style="border-bottom: 1px dashed;"></td></tr>
     <tr>

     <tr>
     <!--<td>Additions = Basic + D.A</td><td><?php echo $Absent;?></td><td>Days</td><td><?echo $MonthlyWage;?></td><td>Deductions</td><td>PF 12.00%</td><td><?echo $pf;?></td>-->
     <td>Additions = Basic + D.A</td><td><?php echo $Basic."+".$DA;?></td><td align="center"><?php echo "&nbsp;";?></td><td><?echo $MonthlyWage;?></td><td>Advance Op:</td><td><?echo $AdvOpeningBalance;?></td><td><?echo $Ded_Advance;?></td>
     </tr>
      <?
       if($paymentadjust=="")
       {
        $paymentadjust=0;
       }
       else
       {
        $paymentadjust=$paymentadjust;
       }
     ?>
     <tr>

      <td>Arrears</td><td>&nbsp;</td><td>&nbsp;</td><td><?php echo $Add_Arrears;?></td><td>Payment Adjustment</td><td>&nbsp;</td><td><?echo $paymentadjust;?></td>
     <tr>
     <?

      //$LateHrs=$LTDoubleHrs + ($LTSingleHrs/2);
      $LateHrs=$LTDoubleHrs + ($LTSingleHrs);
            //echo "$LateHrs=$LTDoubleHrs + ($LTSingleHrs)<br/>";

      if($OTWorkedHrs > $LateHrs)
      {
       $otHrs=$OTWorkedHrs - $LateHrs;
      }
      else
      {
        $otHrs=0;
      }
      if($OTWorkedHrs > $LateHrs)
       {
         $OTHRS = $OTWorkedHrs - $LateHrs;
       }
       else
       {
          $OTHRS=0;
       }
       if($OTHRS > 0)
       {
         $otAmt = $OTAmount - $LTDoubleAmt - $LTSingleAmt;
       }
       else
       {
         $otAmt = 0;
       }
     ?>
     <td></td><td></td><td>&nbsp;</td><td></td><td>Other Deduction</td><td>&nbsp;</td><td><?echo $Ded_Other;?></td>
     </tr>
     <?

      if($LateHrs > $OTWorkedHrs)
      {
         $latehrs=$LateHrs - $OTWorkedHrs;

      }
      if($LateHrs > $OTWorkedHrs)
      {
         $LTHRS = $LateHrs - $OTWorkedHrs;

      }
      if($LateHrs=='0')
      {
          $LTHRS=0;
          $latehrs=0;

      }

      if($LTHRS > 0)
      {
        $LateAmt = $LTDoubleAmt + $LTSingleAmt - $OTAmount;

      }
      else
      {
        $LateAmt =0;
        //echo "latehrs=$latehrs";
      }

     ?>
     <tr>
     <td>Other Allowances</td><td><?php echo number_format($actTotalAllowances,2);?></td><td>&nbsp;</td><td><?echo number_format($TotalAllowances,2);?></td>
     <td>Late Hrs</td><td><?echo $latehrs;?></td><td><?echo $LateAmt;?></td>
     </tr>

  <!--     <tr>
      <td style="border-bottom: 1px solid;border-top: 1px solid;"><b>UAN No.</b></td><td style="border-bottom: 1px solid;border-top: 1px solid;"><b><?php echo  $uan;?></b></td><td>&nbsp;</td><td style="text-align: left;"></td>
     <td>LIC Ded.</td><td>&nbsp;</td><td><?echo $Ded_LIC;?></td>
     </tr> 

      <tr>
      <td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>LIC Ded.</td><td>&nbsp;</td><td><?echo $Ded_LIC;?></td>
     </tr>-->
     </tr>
     <!--  <?
       if($paymentadjust=="")
       {
        $paymentadjust=0;
       }
       else
       {
        $paymentadjust=$paymentadjust;
       }
     ?>
     <tr>
      <td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>Payment Adjustment</td><td>&nbsp;</td><td><?echo $paymentadjust;?></td>
     </tr>
     <tr>
      <td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>Other Deduction</td><td>&nbsp;</td><td><?echo $Ded_Other;?></td>
     </tr> -->
   
     <!-- <tr>
      <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td style="text-align: right;"></td><td style="text-align: left;">Payment Adjustment </td><td></td><td><?echo $paymentadjust;?></td>
      </tr> -->
     <!--  <tr>
      <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td style="text-align: right;"></td><td style="text-align: left;">Other Deduction </td><td></td><td><?echo $Ded_Other;?></td>
     </tr> -->
<?
   $Addition = $MonthlyWage + $Add_Arrears + $otAmt + $TotalAllowances;
   $Deduction = $LateAmt + $Ded_LIC + $Ded_Advance +  $Ded_Other + $paymentadjust;
   $NETPAY=$Addition - $Deduction;
   $ClosingBalance=$AdvOpeningBalance - $Ded_Advance;
   if($ClosingBalance < 0)
   {
    $ClosingBalance=$ClosingBalance*(-1);
   }

   $new_total=$Basic+$DA+$actTotalAllowances;
?>
    <tr>
     <td><b>TOTALS</b></td><td style="border-bottom: 1px dashed;border-top: 1px dashed; text-align: left;"><?php echo  number_format($new_total,2);?></td><td><div ></div></td><td style="border-bottom: 1px dashed;border-top: 1px dashed; text-align: left;"> <?echo number_format($Addition,2);?>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td><div style="border-bottom: 1px dashed;border-top: 1px dashed;"><?echo number_format($Deduction,2);?></div></td>
     </tr>
     <tr>
     <td></td>
     </tr>
     <?
     $Totaldeduction=$LateAmt  + $Ded_LIC  +  $Ded_Advance + $Ded_Other + $paymentadjust;
     ?>
     <tr>
     <td>Total Deductions</td><td>&nbsp;&nbsp;&nbsp;&nbsp;</td><td></td> <td style="text-align: left;"><?echo number_format($Totaldeduction,2);?></td>
     </tr>
     <tr>
     <td><b>NET PAYABLE</b></td><td>&nbsp;</td><td style="text-align: right;"></td><td><?echo number_format($NETPAY,2);?></td><td></td> <td style="text-align: left;">
         </tr>
    <!--  <tr>
     <td>Employee's Signature</td><td colspan="3" style="padding-left:75px;">Authorised Signature</td>
     </tr> -->
          <tr>
     <td>&nbsp;</td>
     </tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
     </tbody>
     </table>
      <?

      $j=$i%6;

      $i++;


    if($j==0)
    {      ?>
     </div>

     <div class="single_record"></div>
    <?
    }

      $LTHRS=0;
      $latehrs=0;
    }
         //echo "LTHRS= $LTHRS <br/>";
       }
       }
       else
       {
        echo "No records found";
       }

     }
     else if($flag == 0)
     {

      //echo "<br/>SELECT e.Basic,e.DA,m.Present,m.Leave1,m.Holiday,m.weeklyoff,e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS,e.Attendance_Allowance,e.Production_Allowance,e.Conv_Allowance,e.Special_Allowance,e.Tea_Allowance,e.Medical_Allowance,e.Other_Allowance FROM db_employeemaster e,db_monthlywage m WHERE e.id=m.id AND e.CompanyName=m.CompanyName AND e.CompanyName='$company_name' AND m.month1='$monthsql' AND e.EmpLeft='0' AND e.Status='$user' AND e.id='$empid' ORDER BY e.id";
     $sql3=mysql_query("SELECT m.Basic,m.DA,m.Present,m.Leave1,m.Holiday,m.weeklyoff,e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,e.branchname,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS,e.Attendance_Allowance,e.Production_Allowance,e.Conv_Allowance,e.Special_Allowance,e.Tea_Allowance,e.Medical_Allowance,e.Other_Allowance,e.uan,m.ded_dec FROM db_employeemaster e,db_monthlywage m WHERE e.id=m.id AND e.CompanyName=m.CompanyName AND e.CompanyName='$company_name' AND m.month1='$monthsql' AND (MONTH(e.LeftDate)>='$month' and (YEAR(e.LeftDate)>='$year') OR e.EmpLeft=0) AND e.Status='$user' AND e.id='$empid' ORDER BY e.id");



     $num3=mysql_num_rows($sql3);
     if($num3 > 0)
     {     $i=1;
     while($row3=mysql_fetch_array($sql3))
     {

     $branchname=$row3['branchname'];

     $sql2_1=mysql_query("select esi,pf from db_companystandards where branch='$branchname' and companyname='$company_name' and fdate <= '$uyear' and tdate >= '$uyear'");
     //echo "select esi from db_companystandards where branch='$branchname' and companyname='$company_name' and fdate <= '$uyear' and tdate >= '$uyear'";
     $row2_1=mysql_fetch_array($sql2_1);
     $esiname = $row2_1['esi'];
     $pf_per = $row2_1['pf'];

     $JoinDate=$row3['JoinDate'];
     $JoinDate=date('d-m-Y',strtotime($JoinDate));
     $Employee_PFno=$row3['Employee_PFno'];
     $Employee_ESIno=$row3['Employee_ESIno'];
     $OpeningPL=$row3['OpeningPL'];
     $CreditPL=$row3['CreditPL'];
     //$EnjoyedPL=$row3['EnjoyedPL'];
     $Basic=$row3['Basic'];
     $DA=$row3['DA'];
     $uan=$row3['uan'];


     $Name=$row3['Name'];
     $id=$row3['id'];

     $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];

     $Absent=$row3['Absent'];
          $Present=$row3['Present']+$row3['Leave1']+$row3['Holiday'];

     $MonthlyWage=$row3['MonthlyWage'];
     $pf=$row3['pf'];
     $Add_Arrears=$row3['Add_Arrears'];
     $esi=$row3['esi'];
     $LTSingleHrs=$row3['LTSingleHrs'];
     $LTDoubleHrs=$row3['LTDoubleHrs'];
     $OTWorkedHrs=$row3['OTWorkedHrs'];
     $OTAmount=$row3['OTAmount'];
     $LTDoubleAmt=$row3['LTDoubleAmt'];
     $LTSingleAmt=$row3['LTSingleAmt'];
     $AdvOpeningBalance=$row3['AdvOpeningBalance'];


     if($AdvOpeningBalance==0)
     {
       $q1=mysql_query("select OpeningBalance,Deduction from db_advanceregister WHERE id='$id' and companyname='$company_name'");
       $r1=mysql_fetch_array($q1);
       $AdvOpeningBalance=$r1['OpeningBalance'];

     }

     $ded_dec=$row3['ded_dec'];
     $Ded_Advance1=$row3['Ded_Advance'];
     $Ded_Advance=$ded_dec+$Ded_Advance1;
     $Add_AttenAllowance=$row3['Add_AttenAllowance'];
     $Add_ProdAllowance=$row3['Add_ProdAllowance'];
     $Add_ConvAllowance=$row3['Add_ConvAllowance'];
     $Add_SpAllowance=$row3['Add_SpAllowance'];
     $Add_TeaAllowance=$row3['Add_TeaAllowance'];
     $Add_MedAllowance=$row3['Add_MedAllowance'];
     $Add_OtherAllowance=$row3['Add_OtherAllowance'];
     $ProfTax=$row3['ProfTax'];
     $Ded_LIC=$row3['Ded_LIC'];
     $Ded_TDS=$row3['Ded_TDS'];
     $paymentadjust=$row3['paymentadjust'];
     $Ded_Other=$row3['Ded_Other'];

     $total= $OpeningPL + $CreditPL - $EnjoyedPL;

     $TotalAllowances=$Add_AttenAllowance+$Add_ProdAllowance+$Add_ConvAllowance+$Add_SpAllowance+$Add_TeaAllowance+$Add_MedAllowance+$Add_OtherAllowance;
      $sql33=mysql_query("SELECT Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance FROM db_empsalary_log WHERE emp_id='$id' and CompanyName='$company_name' order by modifydate desc limit 1");
     $row33=mysql_fetch_array($sql33);


     $Attendance_Allowance=$row33['Attendance_Allowance'];
     $Production_Allowance=$row33['Production_Allowance'];
     $Conv_Allowance=$row33['Conv_Allowance'];
     $Special_Allowance=$row33['Special_Allowance'];
     $Tea_Allowance=$row33['Tea_Allowance'];
     $Medical_Allowance=$row33['Medical_Allowance'];
     $Other_Allowance=$row33['Other_Allowance'];

     $actTotalAllowances=$Attendance_Allowance+$Production_Allowance+$Conv_Allowance+$Special_Allowance+$Tea_Allowance+$Medical_Allowance+$Other_Allowance;
    // echo $user;
     if($user=='PMT')
     {
      
     ?>
     <div class="single_record">
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0" border="0">
     <thead>
     <tr><th colspan="7" align="center"><? echo $company_name;?></th></tr>
     <tr><th colspan="7" align="center"><? echo $address;?></th></tr>
     <tr><th colspan="7" align="center">PAY-SLIP FOR THE MONTH/YEAR : <?echo $monthsql;?></th></tr>
     <tr><td align="left">Joining Date : <?echo $JoinDate;?></td><td colspan=2 align='center'>PF No: <?echo $Employee_PFno;?></td><td align='center'>ESI No: <?echo $Employee_ESIno;?></td>
     <td colspan=2 align='center'>UAN No:<?echo $lastdayofmonth;?></td><td ><?echo $total;?></td></tr>
<tr><td colspan="7" style="border-bottom: 1px dashed;"></td></tr>
     </thead>
     <tbody>
     <tr style="margin-top: 1px solid;">
     <td style="" colspan="2">Name:<b><? echo $Name;?></b></td><td align="left" colspan="2"><i>Salary for No. of Days : <?php echo $Present; ?></i></td><td></td><td colspan="2">Code No. &nbsp;&nbsp;&nbsp;&nbsp;:<? echo $id;?></td>
     </tr>
     <tr>
     <td>Additions = Basic + D.A</td><td><?php echo $Basic."+".$DA;?></td><td align="center"><?php echo "&nbsp;";?></td><td><?echo $MonthlyWage;?></td><td>Deductions</td><td style='width:90px' >PF <? echo number_format($pf_per,2,".",""); ?>%</td><td><?echo $pf;?></td>
     </tr>
     <tr>
      <td>Arrears</td><td>&nbsp;</td><td>&nbsp;</td><td><?echo $Add_Arrears;?></td><td>&nbsp;</td><td><? echo "ESI ".$esiname."%";?></td><td style="text-align: right;"><?echo $esi;?></td>
     </tr>
     <tr>
     <?
      //$LateHrs=$LTDoubleHrs + ($LTSingleHrs/2);

      $LateHrs=$LTDoubleHrs + ($LTSingleHrs);
       //echo "$LateHrs=$LTDoubleHrs + ($LTSingleHrs)<br/>";
      if($OTWorkedHrs > $LateHrs)
      {
       $otHrs=$OTWorkedHrs - $LateHrs;

      }
      else
      {
        $otHrs=0;
      }
      if($OTWorkedHrs > $LateHrs)
       {
           $OTHRS = $OTWorkedHrs - $LateHrs;


       }
       else
       {
          $OTHRS=0;
       }
       if($OTHRS > 0)
       {
         $otAmt = $OTAmount - $LTDoubleAmt - $LTSingleAmt;
       }
       else
       {
         $otAmt = 0;
       }
     ?>
     <td></td><td style="text-align: left;"></td style="text-align: right;"><td>&nbsp;</td><td style="text-align: left;"></td><td>Advance Op:</td><td style="text-decoration: right";><?echo $AdvOpeningBalance;?></td><td style="text-align: right;"><?echo $Ded_Advance;?></td>
     </tr>
     <?


      if($LateHrs > $OTWorkedHrs)
      {
         $latehrs=$LateHrs - $OTWorkedHrs;

      }
      if($LateHrs > $OTWorkedHrs)
      {
         $LTHRS = $LateHrs - $OTWorkedHrs;

      }
       if($LateHrs=='0')
      {
          $LTHRS=0;

      }
      if($LTHRS > 0)
      {
        $LateAmt = $LTDoubleAmt + $LTSingleAmt - $OTAmount;

      }
      else
      {
        $LateAmt =0;
        //echo "latehrs=$latehrs";
      }
       //echo "$Employee_PFno = latehrs $latehrs=$LateHrs - $OTWorkedHrs";
     ?>
     <tr>
     <td>Other Allowances</td><td><?php echo number_format($actTotalAllowances,2);?></td><td>&nbsp;</td><td style="text-align: left;"><?echo number_format($TotalAllowances,2);?></td>
     <td>Late Hrs</td><td style="text-align: right;"><?echo $latehrs;?></td><td style="text-align: right;"><?echo $LateAmt;?></td>
     </tr>



     <tr>
     <td ><b></b></td><td ><b></b></td><td>&nbsp;</td><td style="text-align: left;"></td>
      <td>Prof. Tax</td><td></td><td style="text-align: right;"><?echo $ProfTax;?></td>
     </tr>

     <tr>
      <td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>LIC Ded.</td><td></td><td style="text-align: right;"><?echo $Ded_LIC;?></td>
     </tr>

     <tr>
      <td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>TDS Deduction</td><td></td><td style="text-align: right;"><?echo $Ded_TDS;?></td>
     </tr>
     <?
       if($paymentadjust=="")
       {
        $paymentadjust=0;
       }
       else
       {
        $paymentadjust=$paymentadjust;
       }
     ?>
     <tr>
      <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td style=""></td><td style="text-align: left;">Payment Adjust</td><td style="text-align: right;"></td><td style="text-align: right;"><?echo $paymentadjust;?></td>
      </tr>
      <tr>
      <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td style=""></td><td style="text-align: left;">Other Deduction</td><td style="text-align: right;"></td><td style="text-align: right;"><?echo $Ded_Other;?></td>
     </tr>

<?
   $Addition = $MonthlyWage + $Add_Arrears + $otAmt + $TotalAllowances;
   $Deduction = $Ded_TDS + $LateAmt + $pf + $esi + $Ded_LIC + $ProfTax + $Ded_Advance +  $Ded_Other + $paymentadjust;
   $NETPAY=$Addition - $Deduction;
   $ClosingBalance=$AdvOpeningBalance - $Ded_Advance;
   if($ClosingBalance < 0)
   {
    $ClosingBalance=$ClosingBalance*(-1);
   }
   $new_total=$Basic+$DA+$actTotalAllowances;
?>
    <tr>
     <td>**TOTALS**</td><td style="border-bottom: 1px dashed;border-top: 1px dashed; text-align: left;"><?php echo  number_format($new_total,2);?></td><td style="text-align:end;"><div></div></td><td  style="border-bottom: 1px dashed;border-top: 1px dashed;"><?echo number_format($Addition,2);?></td><td></td><td>&nbsp;</td><td><div style="border-bottom: 1px dashed;border-top: 1px dashed;text-align: right;"><?echo number_format($Deduction,2);?></div></td>
     </tr>
     <tr>
     <td></td>
     </tr>
     <?
     $Totaldeduction=$Ded_TDS + $LateAmt + $pf + $esi + $Ded_LIC + $ProfTax +  $Ded_Advance + $Ded_Other + $paymentadjust;
     ?>
     <tr>
     <td>Total Deductions</td><td>&nbsp;</td><td></td><td style="text-align: left;"><?echo number_format($Totaldeduction,2);?></td>
     </tr>
     <tr>
     <td>NET PAYABLE :-</td><td>&nbsp;</td><td></td><td style="text-align: left;"><?echo number_format($NETPAY,2);?></td><td style="text-align: left;"></td><td style="text-align: right;"></tr>
     <tr>
     <td>Employee's Signature</td><td colspan="3" align="center">This is Computer Generated Signature Not Required</td>
     </tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
     </tbody>
     </table>
      <?

      $j=$i%4;
      $i++;

    if($j==0)
    {
      ?>
     </div>
     <div class="single_record"> </div>
    <?
    }
  }
  else
  {
        ?>
     <div class="single_record">
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0" border="0">
     <thead>
       <?php
      if($company_name=="ELEGANT OFFSET PRINTERS PVT.LTD.")
      {
        $company_name1="EOPPL";
      }
      else
      {
        $company_name1="I";
      }
      ?>
  <!--   <tr><th colspan="7" align="center"><? echo $company_name1;?></th></tr>
     <tr><th colspan="7" align="center">WAGES FOR THE MONTH/YEAR : <?echo $monthsql;?></th></tr>
     <tr><td align="left">Joining Date : <?echo $JoinDate;?></td><td align="left"></td><td ></td><td>&nbsp;&nbsp;&nbsp;</td>
     <td align="center">Leave Bal as on:<?echo $lastdayofmonth;?></td><td align="center"><?echo $total;?></td></tr>
    <tr><td colspan="7" style="border-bottom: 1px dashed;"></td></tr> -->
      <tr><th colspan="7" align="center"><? echo $company_name1;?> - WAGES FOR THE MONTH/YEAR : <?echo $monthsql;?></th></tr>
     <tr>
      <td style="" colspan="2">Name:<b><? echo $Name;?></b></td>
      <td colspan="2" align="left"><i>Wages for No. of Days: <?php echo $Present; ?></i></td>
      <td align="center">No. : <? echo $id;?></td>
      <td align="center"><?echo $total;?></td>
   </tr>
     </thead>
     <tbody>
      <tr style="margin-top: 1px solid;">
      <td colspan="2" align="left">Joining Date : <?echo $JoinDate;?></td>
       <td colspan=2 align='left'>Leave Bal as on:<?echo $lastdayofmonth;?></td>
     <!-- <td align="center"><?echo $total;?></td> -->
     <!-- <td style="" colspan="2">Name:<b><? echo $Name;?></b></b></td><td align="left" colspan="2"><i>Wages for No. of Days: <?php echo $Present; ?></i></td><td></td><td>Code No. : <? echo $id;?></td> -->
     </tr>
      <tr><td colspan="7" style="border-bottom: 1px dashed;"></td></tr>

     <tr>
     <td>Additions = Basic + D.A</td><td><?php echo $Basic."+".$DA;?></td><td align="center"><?php echo "&nbsp;";?></td><td><?echo $MonthlyWage;?></td><td>Advance Op:</td><td style="text-decoration: right";><?echo $AdvOpeningBalance;?></td><td style="text-align: right;"><?echo $Ded_Advance;?></td>
     </tr>
     </tr> <?
       if($paymentadjust=="")
       {
        $paymentadjust=0;
       }
       else
       {
        $paymentadjust=$paymentadjust;
       }
     ?>

     <tr>
      <td>Arrears</td><td>&nbsp;</td><td>&nbsp;</td><td><?echo $Add_Arrears;?></td><td>Payment Adjust</td><td style="text-align: right;"></td><td style="text-align: right;"><?echo $paymentadjust;?></td>
     </tr>
     <tr>
     <?
      //$LateHrs=$LTDoubleHrs + ($LTSingleHrs/2);

      $LateHrs=$LTDoubleHrs + ($LTSingleHrs);
       //echo "$LateHrs=$LTDoubleHrs + ($LTSingleHrs)<br/>";
      if($OTWorkedHrs > $LateHrs)
      {
       $otHrs=$OTWorkedHrs - $LateHrs;

      }
      else
      {
        $otHrs=0;
      }
      if($OTWorkedHrs > $LateHrs)
       {
           $OTHRS = $OTWorkedHrs - $LateHrs;


       }
       else
       {
          $OTHRS=0;
       }
       if($OTHRS > 0)
       {
         $otAmt = $OTAmount - $LTDoubleAmt - $LTSingleAmt;
       }
       else
       {
         $otAmt = 0;
       }
     ?>
     <td></td><td style="text-align: left;"></td style="text-align: right;"><td>&nbsp;</td><td style="text-align: left;">/td><td>Other Deduction</td><td style="text-align: right;"></td><td style="text-align: right;"><?echo $Ded_Other;?></td>
     </tr>
     <?


      if($LateHrs > $OTWorkedHrs)
      {
         $latehrs=$LateHrs - $OTWorkedHrs;

      }
      if($LateHrs > $OTWorkedHrs)
      {
         $LTHRS = $LateHrs - $OTWorkedHrs;

      }
       if($LateHrs=='0')
      {
          $LTHRS=0;

      }
      if($LTHRS > 0)
      {
        $LateAmt = $LTDoubleAmt + $LTSingleAmt - $OTAmount;

      }
      else
      {
        $LateAmt =0;
        //echo "latehrs=$latehrs";
      }
       //echo "$Employee_PFno = latehrs $latehrs=$LateHrs - $OTWorkedHrs";
     ?>
     <tr>
     <td>Other Allowances</td><td><?php echo number_format($actTotalAllowances,2);?></td><td>&nbsp;</td><td style="text-align: left;"><?echo number_format($TotalAllowances,2);?></td>
     <td>Late Hrs</td><td style="text-align: right;"><?echo $latehrs;?></td><td style="text-align: right;"><?echo $LateAmt;?></td>
     </tr>


<!-- 
     <tr>
     <td style="border-bottom: 1px solid;border-top: 1px solid;"><b>UAN No.</b></td><td style="border-bottom: 1px solid;border-top: 1px solid;"><b><?php echo  $uan;?></b></td><td>&nbsp;</td><td style="text-align: left;"></td>
      <td>LIC Ded.</td><td></td><td style="text-align: right;"><?echo $Ded_LIC;?></td>
     </tr> -->
    <!--  <?
       if($paymentadjust=="")
       {
        $paymentadjust=0;
       }
       else
       {
        $paymentadjust=$paymentadjust;
       }
     ?>

     <tr>
      <td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>Payment Adjust</td><td style="text-align: right;"></td><td style="text-align: right;"><?echo $paymentadjust;?></td>

     <tr>
      <td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>Other Deduction</td><td style="text-align: right;"></td><td style="text-align: right;"><?echo $Ded_Other;?></td>
     </tr> -->
     
    <!--  <tr>
      <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td style=""></td><td style="text-align: left;">Payment Adjust</td><td style="text-align: right;"></td><td style="text-align: right;"><?echo $paymentadjust;?></td>
      </tr>
      <tr>
      <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td style=""></td><td style="text-align: left;">Other Deduction</td><td style="text-align: right;"></td><td style="text-align: right;"><?echo $Ded_Other;?></td>
     </tr> -->

<?
   $Addition = $MonthlyWage + $Add_Arrears + $otAmt + $TotalAllowances;
   $Deduction = $LateAmt + $Ded_LIC + $Ded_Advance +  $Ded_Other + $paymentadjust;
   $NETPAY=$Addition - $Deduction;
   $ClosingBalance=$AdvOpeningBalance - $Ded_Advance;
   if($ClosingBalance < 0)
   {
    $ClosingBalance=$ClosingBalance*(-1);
   }
   $new_total=$Basic+$DA+$actTotalAllowances;
?>
    <tr>
     <td><b>TOTALS</b></td><td style="border-bottom: 1px dashed;border-top: 1px dashed; text-align: left;"><?php echo  number_format($new_total,2);?></td><td style="text-align:end;"><div></div></td><td  style="border-bottom: 1px dashed;border-top: 1px dashed;"><?echo number_format($Addition,2);?></td><td></td><td>&nbsp;</td><td><div style="border-bottom: 1px dashed;border-top: 1px dashed;text-align: right;"><?echo number_format($Deduction,2);?></div></td>
     </tr>
     <tr>
     <td></td>
     </tr>
     <?
     $Totaldeduction= $LateAmt  + $Ded_LIC + $Ded_Advance + $Ded_Other + $paymentadjust;
     ?>
     <tr>
     <td>Total Deductions</td><td>&nbsp;</td><td></td><td style="text-align: left;"><?echo number_format($Totaldeduction,2);?></td>
     </tr>
     <tr><td><b>NET PAYABLE</b></td><td>&nbsp;</td><td></td><td style="text-align: left;"><?echo number_format($NETPAY,2);?></td><td style="text-align: left;"></td><td style="text-align: right;">
      </td>
     </tr>
   <!--   <tr>
     <td>Employee's Signature</td><td colspan="3" align="center">Authorised Signature</td>
     </tr> -->
     <tr>
     <td>&nbsp;</td>
     </tr>
     </tbody>
     </table>
      <?

      $j=$i%4;
      $i++;

    if($j==0)
    {
      ?>
     </div>
     <div class="single_record"> </div>
    <?
    }
    }


       }
       }
       else
       {
        echo "No records found";
       }

     }

?>
