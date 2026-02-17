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

        $monthsql=$month_in_num."/".$year;
        include('dbconnection.php');
        include('paging.php');
     ?>

     <?
     $oper=$_REQUEST['oper'];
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
       //echo "select e.Basic,e.DA,m.Present,m.Leave1,m.Holiday,m.weeklyoff,e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS from db_employeemaster e,db_monthlywage m where e.id=m.id and e.CompanyName=m.CompanyName and e.CompanyName='$company_name' and m.month1='$monthsql' and e.EmpLeft='0' and e.Status='PMT' order by e.id";
     $sql3=mysql_query("select m.Basic,m.DA,m.Present,m.Leave1,m.Holiday,m.weeklyoff,e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS,e.branchname,e.uan from db_employeemaster e,db_monthlywage m where e.id=m.id and e.CompanyName=m.CompanyName and e.CompanyName='$company_name' and m.month1='$monthsql' and e.EmpLeft='0' and e.Status='$user' order by e.id");
    // echo ("select m.Basic,m.DA,m.Present,m.Leave1,m.Holiday,m.weeklyoff,e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS,e.branchname,e.uan from db_employeemaster e,db_monthlywage m where e.id=m.id and e.CompanyName=m.CompanyName and e.CompanyName='$company_name' and m.month1='$monthsql' and e.EmpLeft='0' and e.Status='$user' order by e.id");

     $num3=mysql_num_rows($sql3);
     if($num3 > 0)
     {     $i=1;
     while($row3=mysql_fetch_array($sql3))
     {

     $branchname=$row3['branchname'];

     $sql2_1=mysql_query("select esi,pf from db_companystandards where branch='$branchname' and companyname='$company_name'");
     $row2_1=mysql_fetch_array($sql2_1);
     $esiname = $row2_1['esi'];
     $pfname = $row2_1['pf'];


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
    /* if ($id=='3405')
     {
       echo"select e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS from db_employeemaster e,db_monthlywage m where e.id=m.id and e.CompanyName=m.CompanyName and e.CompanyName='$company_name' and m.month1='$monthsql' and e.EmpLeft='0' and e.Status='PMT' order by e.id";
     }*/
     $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
     $row21=mysql_fetch_array($sql21);
     $EnjoyedPL=$row21['EnjoyedPL'];
     $Absent=$row3['Absent'];
     $Present=$row3['Present']+$row3['Leave1']+$row3['Holiday']+$row3['weeklyoff'];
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
     $Ded_Advance=$row3['Ded_Advance'];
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

     ?>
     <div class="single_record">
     <table width="960;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="7" align="center"><? echo $company_name;?></th></tr>
     <tr><th colspan="7" align="center"><? echo $address;?></th></tr>
     <tr><th colspan="7" align="center">PAY-SLIP FOR THE MONTH/YEAR : <?echo $monthsql;?></th></tr>
     <tr><td align="left">Joining Date : <?echo $JoinDate;?></td><td align="left"></td><td align="center">PF No: <?echo $Employee_PFno;?></td><td>&nbsp;&nbsp;&nbsp;ESI No:<?echo $Employee_ESIno;?></td>
     <td align="center">Leave Bal as on:<?echo $lastdayofmonth;?></td><td align="center"><?echo $total;?></td></tr>
     <tr><td colspan="6">------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     </thead>
     <tbody>
     <tr style="margin-top: 1px solid;">
     <td style="" colspan="2">Name:<b><? echo $Name;?></b></b></td><td align="left" colspan="2"><i>Salary for No. of Days</i></td><td></td><td>Code No. : <? echo $id;?></td>
     </tr>
     <tr>
     <!--<td>Additions = Basic + D.A</td><td><?php echo $Absent;?></td><td>Days</td><td><?echo $MonthlyWage;?></td><td>Deductions</td><td>PF 12.00%</td><td><?echo $pf;?></td>-->
     <td>Additions = Basic + D.A</td><td><?php echo $Basic."+".$DA;?></td><td align="center"><?php echo $Present;?></td><td><?echo $MonthlyWage;?></td><td>Deductions</td><td>PF <?php echo $pfname;?>.00%</td><td><?echo $pf;?></td>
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
     <td>OT HRS</td><td><?echo $otHrs;?></td><td>&nbsp;</td><td><?echo $otAmt;?></td><td>Advance Op:</td><td><?echo $AdvOpeningBalance;?></td><td><?echo $Ded_Advance;?></td>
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
     <td>Other Allowances</td><td><?php echo number_format($TotalAllowances,2);?></td><td>&nbsp;</td><td><?echo number_format($TotalAllowances,2);?></td>
     <td>Late Hrs</td><td><?echo $latehrs;?></td><td><?echo $LateAmt;?></td>
     </tr>

      <tr>
      <td style="border-bottom: 1px solid;border-top: 1px solid;"><b>UAN No.</b></td><td style="border-bottom: 1px solid;border-top: 1px solid;"><b><?php echo  $uan;?></b></td><td>&nbsp;</td><td style="text-align: left;"></td>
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

   $new_total=$Basic+$DA+$TotalAllowances;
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
     <td>***NET PAYABLE***</td><td>&nbsp;</td><td style="text-align: right;"></td><td><?echo number_format($NETPAY,2);?></td><td>(Note : Advance closing as on  <?echo $lastdayofmonth;?></td> <td style="text-align: left;"><?php if($ClosingBalance<0)
                                                                                                                                                                                                                         {
                                                                                                                                                                                                                           echo "(".number_format($ClosingBalance,2).")";
                                                                                                                                                                                                                          }
                                                                                                                                                                                                                          else
                                                                                                                                                                                                                          {
                                                                                                                                                                                                                           echo number_format($ClosingBalance,2) ;
                                                                                                                                                                                                                         } ?> )</td>
     </tr>
     <tr>
     <td>Employee's Signature</td><td colspan="3" style="padding-left:75px;">Authorised Signature</td>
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

     
       $sql3=mysql_query("select m.Basic,m.DA,m.Present,m.Leave1,m.Holiday,m.weeklyoff,e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS,e.branchname,e.uan from db_employeemaster e,db_monthlywage m where e.id=m.id and e.CompanyName=m.CompanyName and e.CompanyName='$company_name' and m.month1='$monthsql' and e.EmpLeft='0' and e.Status='$user' and e.id='$empid' order by e.id");
   // echo ("select m.Basic,m.DA,m.Present,m.Leave1,m.Holiday,m.weeklyoff,e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS,e.branchname,e.uan from db_employeemaster e,db_monthlywage m where e.id=m.id and e.CompanyName=m.CompanyName and e.CompanyName='$company_name' and m.month1='$monthsql' and e.EmpLeft='0' and e.Status='$user' and e.id='$empid' order by e.id");



     $num3=mysql_num_rows($sql3);
     if($num3 > 0)
     {     $i=1;
     while($row3=mysql_fetch_array($sql3))
     {

     $branchname=$row3['branchname'];

     $sql2_1=mysql_query("select esi,pf from db_companystandards where branch='$branchname' and companyname='$company_name'");
     $row2_1=mysql_fetch_array($sql2_1);
     $esiname = $row2_1['esi'];
     $pfname = $row2_1['pf'];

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
          $Present=$row3['Present']+$row3['Leave1']+$row3['Holiday']+$row3['weeklyoff'];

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

     $Ded_Advance=$row3['Ded_Advance'];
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
     ?>
     <div class="single_record">
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="7" align="center" ><? echo $company_name;?></th></tr>
     <tr><th colspan="7" align="center"><? echo $address;?></th></tr>
     <tr><th colspan="7" align="center">PAY-SLIP FOR THE MONTH/YEAR : <?echo $monthsql;?></th></tr>
     <tr><td align="left">Joining Date : <?echo $JoinDate;?></td><td align="left"></td><td align="center">PF No: <?echo $Employee_PFno;?></td><td>&nbsp;&nbsp;&nbsp;ESI No:<?echo $Employee_ESIno;?></td>
     <td align="center">Leave Bal as on:<?echo $lastdayofmonth;?></td><td align="center"><?echo $total;?></td></tr>
     <tr><td colspan="6">-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     <!-- </thead>
<tr><td colspan="7" style="border-top: 1px dashed;"></td></tr> -->
     </thead>
     <tbody>
     <tr style="margin-top: 1px solid;">
     <td style="" colspan="2">Name:<b><? echo $Name;?></b></td><td align="left" colspan="2"><i>Salary for No. of Days</i></td><td></td><td>Code No. : <? echo $id;?></td>
     </tr>
     <tr>
     <td>Additions = Basic + D.A</td><td><?php echo $Basic."+".$DA;?></td><td align="center"><?php echo $Present;?></td><td><?echo $MonthlyWage;?></td><td>Deductions</td><td>PF <?php echo $pfname?>.00%</td><td><?echo $pf;?></td>
     </tr>
     <tr>
      <td>Arrears</td><td>&nbsp;</td><td>&nbsp;</td><td><?echo $Add_Arrears;?></td><td>&nbsp;</td><td><? echo "ESI ".$esiname."%";?></td><td><?echo $esi;?></td>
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
     <td>OT HRS</td><td><?echo $otHrs;?></td><td>&nbsp;</td><td><?echo $otAmt;?></td><td>Advance Op:</td><td><?echo $AdvOpeningBalance;?></td><td><?echo $Ded_Advance;?></td>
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
     <td>Other Allowances &nbsp; </td><td><?php echo number_format($TotalAllowances,2);?></td><td>&nbsp;</td><td><?echo number_format($TotalAllowances,2);?></td>
     <td>Late Hrs</td><td><?echo $latehrs;?></td><td><?echo $LateAmt;?></td>
     </tr>



     <tr>
     <td style="border-bottom: 1px solid;border-top: 1px solid;"><b>UAN No.</b></td><td style="border-bottom: 1px solid;border-top: 1px solid;"><b><?php echo  $uan;?></b></td><td>&nbsp;</td><td style="text-align: left;"></td>
      <td>Prof. Tax</td><td>&nbsp;</td><td><?echo $ProfTax;?></td>
     </tr>

     <tr>
      <td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>LIC Ded.</td><td></td><td><?echo $Ded_LIC;?></td>
     </tr>

     <tr>
      <td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>TDS Deduction</td><td></td><td><?echo $Ded_TDS;?></td>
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
      <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td style=""></td><td style="text-align: right;">Payment Adjust</td><td style="text-align: left;"></td><td><?echo $paymentadjust;?></td>
      </tr>
      <tr>
      <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td style=""></td><td style="text-align: right;">Other Deduction</td><td style="text-align: left;"></td><td><?echo $Ded_Other;?></td>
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
   $new_total=$Basic+$DA+$TotalAllowances;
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
     <td>***NET PAYABLE***</td><td>&nbsp;</td><td></td><td style="text-align: left;"><?echo number_format($NETPAY,2);?></td><td style="text-align: left;">(Note : Advance closing as on  <?echo $lastdayofmonth;?></td><td style="text-align: right;">Rs.&nbsp;&nbsp;<?php if($ClosingBalance<0)
                                                                                                                                                                                                                                                                                    {
                                                                                                                                                                                                                                                                                      echo "(".number_format($ClosingBalance,2).")";
                                                                                                                                                                                                                                                                                    }
                                                                                                                                                                                                                                                                                    else
                                                                                                                                                                                                                                                                                    {
                                                                                                                                                                                                                                                                                      echo number_format($ClosingBalance,2) ;
                                                                                                                                                                                                                                                                                    } ?> )
                                                                                                                                                                                                                                                                                      </td>
     </tr>
     <tr>
     <td>Employee's Signature</td><td colspan="3" align="center">Authorised Signature</td>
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
       }
       else
       {
        echo "No records found";
       }

     }




     if($flag==3)


   {


      $q1 =  mysql_query("select * from db_employeemaster where id!='000' and id!='' and emailid<>'' and leftdate is null order by Name ");
     // echo ("select * from db_employeemaster where id!='000' and id!='' and emailid<>'' and leftdate is null order by name ");
    if($q1)
    {
      $c1 = mysql_num_rows($q1);
      if($c1>0)
      {   $i=0;
                $str='';
                 ?>
          <table width="100%" border="1px;" cellpadding="0" cellspacing="0">
                                 <tr>
                                 <td width="75px"><center><b>Emp id</b></center></td>

                                 
                                 <td width="150px"><center><b>Emp Name</b></center></td>
                                 <td width="225px"><center><b>E-mail</b></center></td>
                                 <td width="10px"><center><b>Chk</b></center></td>
                                 </tr>
                                 <tr>
                                 <?
        while($r1 = mysql_fetch_array($q1))
        {

         
            $id=$r1['id'];
                    $name=$r1['Name'];
                    $mail=$r1['emailid'];
                    $str.="<tr>
                            <td  id='id_".$i."'>".$id."</td>
                            <td  id='name_".$i."' name='name_".$i."' onclick='chkpay(".$i.")' >".$name."</td>
                            <td  id='mail_".$i."'>".$mail."</td>
                            <td  ><input type='checkbox' id='ch_".$i."' ></td>
                            </tr>";

                    $i++;
                    ?>
                    </table>
                    <?

        }
                 $str.="<input type='hidden' id='row' name='row' value=".$i." >";
                 echo $str;
      }
      else
      {
        echo "No records";
      }
    }
   }


?>