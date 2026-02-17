<?php
      if(!isset($_SESSION))
    {
        session_start();
                //ob_start();
      }
       $company_name=$_SESSION['COMPANY_NAME'];
if($company_name=='Vaikunt Mukund Shanbhag Marathi School' || $company_name=='Mohanlal Rampal Bhandari Kannada School')
{
      ?>

      <style type="text/css">


           tr:hover
           {
                    background-color:#C4E1FF;
           }

      </style>
      <?php
        $company_name=$_SESSION['COMPANY_NAME'];

        $month=$_SESSION['MONTH'];
       // echo  $month;
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ('01-'.$month.'-'.$year);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        //$num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
        $num_of_days =date('t',strtotime('01-'.$month.'-'.$year));
        $monthsql=$month_in_num."/".$year;
        // echo $monthsql;
        $datesql=$year."-".$month_in_num."-"."01";

     include('dbconnection.php');
     include('paging.php');
     $PMTMP=$_REQUEST['PMTMP'];
     $branch=$_REQUEST['branch'];
     $flag=$_REQUEST['flag'];

     $sql201=mysql_query("select * from db_companymaster where city='$branch' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
     if ($branch=='MAPUSAGOA')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
       $esino='32530082610010803';
     }
     if ($branch=='MAPUSAGOA Unit-1')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
     $esino='32530082610010803';
     }
     if ($branch=='MAPUSAGOA Unit-2')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
       $esino='32530082610010803';
     }
     ?>
     <table width="1000px;" style="margin: 0 auto; font-family: Calibri; font-size: 10pt;empty-cells:show;" cellpadding="2" cellspacing="0">
     <thead style="font-size: 10pt;">
     <tr><td colspan="24" align="center"><b><? echo $company_name;?></b></td></tr>
     <tr><td colspan="24" align="center"><b><? echo $address;?></b></td></tr>
     <tr><td colspan="24" align="center" style="font-size: 30px; font-weight: bold;">Salary Register</td></tr>
     <tr><td colspan="24" align="center">For the month : <? echo $month;?> / <? echo $year;?></td></tr>
    <!-- <tr><td colspan="23" align="left">Branch : <? echo $branch;?></td><td align="right">Page No.</td></tr> -->
     <? $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
        $row2=mysql_fetch_array($sql2);


     ?>  <?
if($company_name=='Vaikunt Mukund Shanbhag Marathi School')
    {
    ?>


    <tr><td colspan='5'>Branch : <?php echo $branch ;?></td> <td colspan="7">PF No. GBHBL27552</td><td colspan="10"></td><td colspan="8">ESI No. 58005053680001302
</td></tr>


    <?
    }
    ?>

<?
if($company_name=='Mohanlal Rampal Bhandari Kannada School')
    {
    ?>


    <tr><td colspan='5'>Branch : <?php echo $branch ;?></td> <td colspan="7">PF No. GBHBL0027552000</td><td colspan="10"></td><td colspan="8">ESI No. 58005053680001302
</td></tr>
    <?
    }
    ?>
   
     <tr><td colspan="35" align="left"></td></tr>
     <tr  class="info" style="text-align: center">
     <td style="border: 1px solid;"><b>ID</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Name</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Designation</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Present Days</b></td>
          <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Days On Leave</b></td>
          <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>LWP</b></td>
          <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Work Load</b></td>
          <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Basic</b></td>
          <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>DA</b></td>
     
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Basic + DA + LWP Amount</b></td>
  
    
     

     
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>HRA</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Medical Allow.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>H.M Allow.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Gross Salary</b></td>

      <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Payable Salary</b></td>
       <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>LWP Deductions</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>EPF</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>ESI</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b> OTHER ESI</b></td>
    
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>PT</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Staff Qtr Rent</b></td>
     
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>LIC Ded. Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>SWF</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Other</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Total Deductions</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Net Salary</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Account No</b></td>
     </tr>
     </thead>
     <tbody>

      <?
      $totalbasicda=0;
      $totalBasic=0;
      $totalda=0;
      $totalarrears=0;
      $totalratesofactwage=0;
      $total_attendance=0;
      $totalattendance=0;
      $totalabsentdays=0;
      $totalotlthours=0;
      $totalOtamt=0;
      $totalLtamt=0;
      $Grandtotalallowance=0;
      $totalGrossAmt=0;
      $totalpf=0;
      $totalesi=0;
      $totalDed_Advance=0;
      $totalProfTax=0;
      $totalDed_Other=0;
      $totalGDed_TDS=0;
      $totalDed_LIC=0;
      $totalpaymentadjust=0;
      $GrandTotalDeductions=0;
      $totalnetpay=0;
      $LWA_deduct=0;
      if($flag==0)
      {

$sql1 = mysql_query("SELECT 
    e.Bank_AccountNo, e.id, e.name, e.Designation, e.Employee_PFno, e.Employee_ESIno, e.JoinDate,
    m.Basic, m.da, m.Add_Arrears, m.MonthlyWage, m.Present, m.leave1, m.Holiday, m.Weeklyoff, 
    m.Absent, m.OTWorkedHrs, m.LTDoubleHrs, m.LTSingleHrs, m.OTAmount, m.LTSingleAmt, m.LTDoubleAmt, 
    m.Add_AttenAllowance, m.Add_ProdAllowance, m.Add_ConvAllowance, m.Add_SpAllowance, m.Add_TeaAllowance, 
    m.Add_MedAllowance, e.Other_Allowance, m.GrossAmt, m.pf, m.esi, m.Ded_Advance, m.ProfTax, 
    m.Ded_Other, m.Ded_TDS, m.Ded_LIC, m.TotalDeductions, m.paymentadjust, m.Ded_RDAmount,
    e.hra, e.Medical_Allowance, m.Ded_mobcharges, m.Ded_otherpmtdeduct,m.DaysInMonth,
    e.Basic as BASIC, e.da as DA
FROM 
    db_employeemaster e, db_monthlywage m 
WHERE  
    m.month1 = '$monthsql'  
    AND (e.LeftDate IS NULL OR e.LeftDate >= '$datesql' OR e.LeftDate = '0000-00-00') 
    AND e.id = m.id 
    AND m.BranchName = '$branch' 
    AND e.CompanyName = '$company_name' 
    AND e.CompanyName = m.CompanyName 
ORDER BY 
    e.id");

$num1 = mysql_num_rows($sql1);
if ($num1 > 0) {
    while ($row1 = mysql_fetch_array($sql1)) {
        // Base employee data
        $eid = $row1['id'];
        $JoinDate = $row1['JoinDate'];
        $Basic = $row1['Basic'];
        $Bank_AccountNo = $row1['Bank_AccountNo'];
        $da = $row1['da'];
        $hra = $row1['hra'];
        $Medical_Allowance1 = $row1['Medical_Allowance'];
        $Other_Allowance = $row1['Other_Allowance'];
        $BASIC = $row1['BASIC'];
        $DA = $row1['DA'];
        $DaysInMonth = $row1['DaysInMonth'];

        // Step 2: Per-employee override from db_empsalary_log
        $sql3 = mysql_query("SELECT Medical_Allowance, hra, Other_Allowance 
                             FROM db_empsalary_log 
                             WHERE CompanyName = '$company_name' 
                               AND BranchName = '$branch' 
                               AND emp_id = '$eid' 
                             ORDER BY modifydate DESC LIMIT 1");

        if ($sql3 && mysql_num_rows($sql3) > 0) {
            $row3 = mysql_fetch_array($sql3);
            if ($row3['Medical_Allowance'] != '' && $row3['hra'] != '' && $row3['Other_Allowance'] != '') {
                $hra = $row3['hra'];
                $Medical_Allowance1 = $row3['Medical_Allowance'];
                $Other_Allowance = $row3['Other_Allowance'];
            }
        }

        // Step 3: Final calculations
        $Newallowance = $Basic + $da + $hra + $Medical_Allowance1 + $Other_Allowance;
        $newgrosstotal = $BASIC + $DA + $hra + $Medical_Allowance1 + $Other_Allowance;
     


    

         

              // $Absent=$row1['Absent'];


             $Add_Arrears=$row1['Add_Arrears'];
             $JoinDate=date('d-m-Y',strtotime($JoinDate));
             $id=$row1['id'];
              $MonthlyWage=$row1['MonthlyWage'];
             $basic1=$MonthlyWage-$da;

              $Present=$row1['Present'];
       $leave1=$row1['leave1'];
       $Holiday=$row1['Holiday'];
       $Weeklyoff=$row1['Weeklyoff'];
     


// Query attendance table
$sql122 = mysql_query("
    SELECT * 
    FROM monthlychildattend 
    WHERE CompanyName = '$company_name' 
      AND BranchName  = '$branch' 
      AND ID          = '$eid' 
      AND Month       = '$monthsql'
");

$num11 = mysql_num_rows($sql122);

if ($num11 > 0) {
    while ($row122 = mysql_fetch_array($sql122)) {

        // Initialize counters
        $p_count   = 0; // Present
        $cl_count  = 0; // Full CL
        $cl1_count = 0; // Half CL
        $pl1_count = 0; // Half PL

          $vl_count  = 0; // Full CL
        $vl1_count = 0; // Half CL
        $vl1_count = 0; // Half PL

$a_count = 0; // counter for "CL"
$h_count = 0; // counter for "CL"
$t_count = 0; // counter for "CL"
$ml_count = 0; // counter for "CL"
$lev = 0; // counter for "CL"
$lev1 = 0; // counter for "CL"
$pp = 0; // counter for "CL"
$ab_count = 0; // counter for "CL"
$hpc_count = 0; // counter for "CL"


        // Loop through days in the month
        for ($j = 1; $j <= $num_of_days; $j++) { 
            $val = strtoupper(trim($row122['D' . $j])); 

               // Convert PL → CL
    if ($val == "PL") {
        $val = "CL";
    }

    if ($val == "P") {
        $p_count++;
    }

    if ($val == "HOL.") {
        $h_count++;
    }
    if ($val == "T") {
        $t_count++;
    }
    if ($val == "ML") {
        $ml_count++;
    }
if ($val == "A") {
        $ab_count++;
    }
    // count CL
    if ($val == "CL") {
        $cl_count++;
    }
    if ($val == "CL/2") {
    $cl1_count += 0.5; // adds 0.5
}
   if ($val == "PL/2") {
    $pl1_count += 0.5; // adds 0.5
}


   if ($val == "P/2") {
    $hpc_count += 0.5; // adds 0.5
}

 if ($val == "VL") {
        $vl_count++;
    }
    if ($val == "VL/2") {
    $vl1_count += 0.5; // adds 0.5
}
 if ($val == "V/2") {
    $vpc_count += 0.5; // adds 0.5
}

        }



$a_count=$ab_count+$hpc_count;



    //   $total_attendance=$p_count+$a_count+$h_count+$cl_count+$cl1_count;
       $total_attendance=$DaysInMonth-$Weeklyoff;

       $lev=($t_count+$ml_count+$cl_count+$cl1_count+$vl_count+$vl1_count);
       //echo $lev."<br>";


       if($a_count!='0.00')
       {
       $LWA_deduct=$newgrosstotal/$total_attendance*$a_count;
       
       $LWA_deduct1=round($LWA_deduct);
 

      

       if($Newallowance!='0.00')
       {
        $Newallowance1=round($newgrosstotal-$LWA_deduct);

         
        $Newallowance2=round($Newallowance1);

       }

          }
       else
       {
        $Newallowance1=$Newallowance;
        $Newallowance2=round($Newallowance1);
       }


        if($a_count!='0.00')
       {
        $tbasicda=$Basic+$da;
        $tbasicda1=round($tbasicda);
           
        $hra=$Newallowance1-$tbasicda;
        $hranew=$hra/2;
        $hra1=round($hranew);

      $medical=$Newallowance1-$tbasicda;
        $medicalnew=$medical/2;
        $medical1=round($medicalnew);
       }
       else
       {
         $tbasicda=$Basic+$da;
         $tbasicda1=round($tbasicda);

        $hra=$hra;
       // $hranew=$hra/2;
        $hra1=round($hra);

        $medical=$Medical_Allowance1;
        //$medicalnew=$medical/2;
        $medical1=round($medical);
       }
  






      ?>
     <tr>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;border-left: 1px solid; text-align: left;"><?echo $id;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: left;"><?echo $row1['name'];?>
      <table width="50px">
      <tr><td>Join : <?echo $JoinDate;?> ESI :<?echo $row1['Employee_ESIno'];?></td></tr>
      </table>

      </td>
      <?
$lev1=round($cl1_count);
$lev2=round($vl1_count);
       $pp = ($p_count+$h_count+$cl_count+$hpc_count+$vl_count+$lev2+$vpc_count);  // forces integer

      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Designation'];?></td>
<td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo $pp;?></td>
          <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo $lev;?></td>
          <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo $a_count;?></td>

          <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo $workload;?></td>
          <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Basic;?></td>
          <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $da;?></td>

     
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;"><?echo $tbasicda1;?></td>      
     
      <?

       $MonthlyWage=$row1['MonthlyWage'];
       $rates=$Add_Arrears + $MonthlyWage;
      

       $OTWorkedHrs=$row1['OTWorkedHrs'];
       $LTDoubleHrs=$row1['LTDoubleHrs'];
       $LTSingleHrs=$row1['LTSingleHrs'];
       //echo"abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs/2))";
       //$otlthours= abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs/2));
       $otlthours= abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs));
     
       //$Late=($LTDoubleHrs + ($LTSingleHrs/2));
        $Late=($LTDoubleHrs + ($LTSingleHrs));

       $OTAmount=$row1['OTAmount'];
       $LTSingleAmt=$row1['LTSingleAmt'];
       $LTDoubleAmt=$row1['LTDoubleAmt'];
       if($OTWorkedHrs >= $Late)
       {
        $Otamt=$OTAmount-($LTSingleAmt+$LTDoubleAmt);
       }
       else
       {
         $Otamt=0;
       }
       
      if($Late > $OTWorkedHrs)
      {
       $Ltamt=($LTSingleAmt + $LTDoubleAmt)-$OTAmount;
      }
      else
      {
       $Ltamt = 0;
      }

      
       $Add_AttenAllowance=$row1['Add_AttenAllowance'];
       $Add_ProdAllowance=$row1['Add_ProdAllowance'];
       $Add_ConvAllowance=$row1['Add_ConvAllowance'];
       $Add_SpAllowance=$row1['Add_SpAllowance'];
       $Add_TeaAllowance=$row1['Add_TeaAllowance'];
       $Add_MedAllowance=$row1['Add_MedAllowance'];
       $Add_OtherAllowance=$row1['Add_OtherAllowance'];

       $GrossAmt=$row1['GrossAmt'];
       $pf=$row1['pf'];
       //echo $pf."<&&>";
       $esi=$row1['esi'];
       $Ded_Advance=$row1['Ded_Advance'];
        $TotalDeductions1=$row1['TotalDeductions'];
       $ded_dec=$row1['Ded_RDAmount'];
       $Ded_mobcharges=$row1['Ded_mobcharges'];
       $Ded_otherpmtdeduct=$row1['Ded_otherpmtdeduct'];
       $TotalDeductions=$TotalDeductions1+$ded_dec;
        $totalnetpaynew=($Newallowance2-$TotalDeductions);
      /* if($Ded_Advance==0)
     {
       $q1=mysql_query("select Deduction from db_advanceregister WHERE id='$id' and companyname='$company_name'");
       $r1=mysql_fetch_array($q1);
      // $AdvOpeningBalance=$r1['OpeningBalance'];
       $Ded_Advance=$r1['Deduction'];
       $TotalDeductions=$TotalDeductions+$Ded_Advance;
     }*/
       $ProfTax=$row1['ProfTax'];
       $Ded_Other=$row1['Ded_Other'];
       $Ded_TDS=$row1['Ded_TDS'];
       $Ded_LIC=$row1['Ded_LIC'];

       if($Ded_Advance=="")
       {
         $Ded_Advance=0;
       }


      $totalallowance=$Add_AttenAllowance+$Add_ProdAllowance+$Add_ConvAllowance+$Add_SpAllowance+$Add_TeaAllowance+$Add_MedAllowance+$Add_OtherAllowance;




      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($hra1,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($medical1,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($Other_Allowance,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Newallowance;?> </td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Newallowance2;?> </td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($LWA_deduct1 ,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $pf;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $esi;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Ded_TDS;?></td>
     
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $ProfTax;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Ded_mobcharges;?></td>
    
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Ded_LIC;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $ded_dec;?></td>

      <?
       $paymentadjust=$row1['paymentadjust'];
       if($paymentadjust=="")
       {
        $paymentadjust=0;
       }
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Ded_otherpmtdeduct;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($TotalDeductions,2,".","");?></td>
      <?


       $netpay=$GrossAmt-$TotalDeductions;
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($totalnetpaynew,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><? echo $Bank_AccountNo?></td>
     </tr>
     <?
             $totalBasic=$totalBasic+$Basic;
             $tothm=$tothm+$Other_Allowance;
       $totalda=$totalda+$da;
       $totalbasicda1=$totalbasicda1+$tbasicda1;
       $totalhra1=$totalhra1+$hra1;
       $totalmedical1=$totalmedical1 + $medical1;
       $totalnewgrosstotal = $totalnewgrosstotal + $newgrosstotal;
       $totalNewallowance2 = $totalNewallowance2 + $Newallowance2;
       $totalLWA_deduct1 = $totalLWA_deduct1 + $LWA_deduct1;
       $totalpf = $totalpf + $pf;
       $totalesi = $totalesi + $esi;
       $totalProfTax = $totalProfTax + $ProfTax;
       $totalDed_Other = $totalDed_Other + $Ded_mobcharges;
       $totalDed_LIC = $totalDed_LIC + $Ded_LIC;
       $totalded_dec = $totalded_dec + $ded_dec;
              $totalDed_tds = $totalDed_tds + $Ded_TDS;

       $totalpaymentadjust = $totalpaymentadjust + $Ded_otherpmtdeduct;
       $totalTotalDeductions = $totalTotalDeductions + $TotalDeductions;
       $totaltotalnetpaynew = $totaltotalnetpaynew + $totalnetpaynew;
      
     $LWA_deduct1='';
      }

        }

    }}
        else
        {
         echo "Records not found";
        }
      ?>


     <?
      }
         $totalbasicda=$totalBasic + $totalda
   ?>
    <tr>
    <td style="border-right: 1px solid; border-bottom: 1px solid;height:30px; border-left: 1px solid; text-align: right">&nbsp;</td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right">&nbsp;</td>

    <td  style=" border-bottom: 1px solid; text-align: right"></td>
    <td  style=" border-bottom: 1px solid; text-align: right"></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalBasic,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalda,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalbasicda1,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalhra1,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalmedical1,2,".","");?></td>
     <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($tothm,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalnewgrosstotal,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalNewallowance2,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalLWA_deduct1,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalpf,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalesi,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_tds,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalProfTax,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_Other,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_LIC,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalded_dec,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalpaymentadjust,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalTotalDeductions,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totaltotalnetpaynew,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"></td>
    </tr>
        </tbody>
       </table>

       <?
if($branch=='VM Shanbhag High School')

{
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 5168</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 5168</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>
        <tr><td>Staff Qtr Rent to S.B. A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>
        <tr><td>Other to S.B. A/c No. 222</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?><?
if($branch=='VM Shanbhag Primary')

{
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 5168</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 5168</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>
         <tr><td>Staff Qtr Rent to S.B. A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>

        <tr><td>Other to S.B. A/c No. 222</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?><?
if($branch=='VM Shanbhag Balwadi')

{
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 5168</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 5168</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>
         <tr><td>Staff Qtr Rent to S.B. A/c No. 5168</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>

        <tr><td>Other to S.B. A/c No. 222</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>
<?
if($branch=='BHANDARI BALWADI SCHOOL')

{
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 5171</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 5171</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>
         <tr><td>Staff Qtr Rent to S.B. A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>

        <tr><td>Other to S.B. A/c No. 222</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>

<?
if($branch=='BHANDARI PRIMARY SCHOOL')

{
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 5171</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 5171</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>
         <tr><td>Staff Qtr Rent to S.B. A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>

        <tr><td>Other to S.B. A/c No. 222</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>


<?
if($branch=='BHANDARI HIGH SCHOOL')

{
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 5171</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 5171</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>
         <tr><td>Staff Qtr Rent to S.B. A/c No. 5171</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>

        <tr><td>Other to S.B. A/c No. 222</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>
       <?
     }
else
{
        ?>

      <style type="text/css">


           tr:hover
           {
                    background-color:#C4E1FF;
           }

      </style>
      <?php
        $company_name=$_SESSION['COMPANY_NAME'];

        $month=$_SESSION['MONTH'];
       // echo  $month;
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ('01-'.$month.'-'.$year);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        //$num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
        $num_of_days =date('t',strtotime('01-'.$month.'-'.$year));
        $monthsql=$month_in_num."/".$year;
        // echo $monthsql;
        $datesql=$year."-".$month_in_num."-"."01";

     include('dbconnection.php');
     include('paging.php');
     $PMTMP=$_REQUEST['PMTMP'];
     $branch=$_REQUEST['branch'];
     $flag=$_REQUEST['flag'];

     $sql201=mysql_query("select * from db_companymaster where city='$branch' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
     if ($branch=='MAPUSAGOA')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
       $esino='32530082610010803';
     }
     if ($branch=='MAPUSAGOA Unit-1')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
     $esino='32530082610010803';
     }
     if ($branch=='MAPUSAGOA Unit-2')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
       $esino='32530082610010803';
     }
     ?>
     <table width="1000px;" style="margin: 0 auto; font-family: Calibri; font-size: 10pt;empty-cells:show;" cellpadding="2" cellspacing="0">
     <thead style="font-size: 10pt;">
     <tr><td colspan="24" align="center"><b><? echo $company_name;?></b></td></tr>
     <tr><td colspan="24" align="center"><b><? echo $address;?></b></td></tr>
     <tr><td colspan="24" align="center" style="font-size: 30px; font-weight: bold;">Salary Register</td></tr>
     <tr><td colspan="24" align="center">For the month : <? echo $month;?> / <? echo $year;?></td></tr>
    <!-- <tr><td colspan="23" align="left">Branch : <? echo $branch;?></td><td align="right">Page No.</td></tr> -->
     <? $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
        $row2=mysql_fetch_array($sql2);


     ?>

<?
if($company_name=='RPD COLLEGE BELAGAVI')
    {
    ?>
    <tr><td colspan='5'>Branch : <?php echo $branch ;?></td> <td colspan="7">PF No. GBHBL0008000000</td><td colspan="10"></td><td colspan="8">ESI No. 580005053640001303</td></tr>
    <?
    }
    ?>


<?
if($company_name=='Thalakwadi High School')
    {
    ?>


    <tr><td colspan='5'>Branch : <?php echo $branch ;?></td> <td colspan="7">PF No. GBHBL0008551000</td><td colspan="10"></td><td colspan="8">ESI No. 58005053690001302</td></tr>
    <?
    }
    ?>



<?
if($company_name=='Swadhyay Vidya Mandir')
    {
    ?>


    <tr><td colspan='5'>Branch : <?php echo $branch ;?></td> <td colspan="7">PF No. GBHBL0008791000</td><td colspan="10"></td><td colspan="8">ESI No. 580005053720001302</td></tr>
    <?}
    ?>


<?
if (trim($company_name) === 'GOVINDRAM SEKSARIA SCIENCE COLLEGE, BELAGAVI') {        ?>



    <tr><td colspan='5'>Branch : <?php echo $branch ;?></td> <td colspan="7">PF No. GBHBL0008791000</td><td colspan="10"></td><td colspan="8">ESI No. 
58005053710001303</td></tr>
    <?
    }
    ?>
     <tr><td colspan="35" align="left"></td></tr>
     <tr  class="info" style="text-align: center">
     <td style="border: 1px solid;"><b>ID</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Name</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Designation</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Present Days</b></td>
          <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Days On Leave</b></td>
          <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>LWP</b></td>
          <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Work Load</b></td>
          <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Basic</b></td>
          <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>DA</b></td>
     
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Basic + DA + LWP Amount</b></td>
  
    
     

     
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>HRA</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Medical Allow.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Gross Salary</b></td>

      <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Payable Salary</b></td>
       <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>LWP Deductions</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>EPF</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>ESI</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>OTHER ESI</b></td>
    
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>PT</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Staff Qtr Rent</b></td>
     
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>LIC Ded. Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>SWF</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Other</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Total Deductions</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Net Salary</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Account No</b></td>
     </tr>
     </thead>
     <tbody>

      <?
      $totalbasicda=0;
      $totalBasic=0;
      $totalda=0;
      $totalarrears=0;
      $totalratesofactwage=0;
      $total_attendance=0;
      $totalattendance=0;
      $totalabsentdays=0;
      $totalotlthours=0;
      $totalOtamt=0;
      $totalLtamt=0;
      $Grandtotalallowance=0;
      $totalGrossAmt=0;
      $totalpf=0;
      $totalesi=0;
      $totalDed_Advance=0;
      $totalProfTax=0;
      $totalDed_Other=0;
      $totalGDed_TDS=0;
      $totalDed_LIC=0;
      $totalpaymentadjust=0;
      $GrandTotalDeductions=0;
      $totalnetpay=0;
      $LWA_deduct=0;
      if($flag==0)
      {

$sql1 = mysql_query("SELECT 
    e.Bank_AccountNo, e.id, e.name, e.Designation, e.Employee_PFno, e.Employee_ESIno, e.JoinDate,
    m.Basic, m.da, m.Add_Arrears, m.MonthlyWage, m.Present, m.leave1, m.Holiday, m.Weeklyoff, 
    m.Absent, m.OTWorkedHrs, m.LTDoubleHrs, m.LTSingleHrs, m.OTAmount, m.LTSingleAmt, m.LTDoubleAmt, 
    m.Add_AttenAllowance, m.Add_ProdAllowance, m.Add_ConvAllowance, m.Add_SpAllowance, m.Add_TeaAllowance, 
    m.Add_MedAllowance, m.Add_OtherAllowance, m.GrossAmt, m.pf, m.esi, m.Ded_Advance, m.ProfTax, 
    m.Ded_Other, m.Ded_TDS, m.Ded_LIC, m.TotalDeductions, m.paymentadjust, m.Ded_RDAmount,
    e.hra, e.Medical_Allowance, m.Ded_mobcharges, m.Ded_otherpmtdeduct,m.DaysInMonth,
    e.Basic as BASIC, e.da as DA
FROM 
    db_employeemaster e, db_monthlywage m 
WHERE  
    m.month1 = '$monthsql'  
    AND (e.LeftDate IS NULL OR e.LeftDate >= '$datesql' OR e.LeftDate = '0000-00-00') 
    AND e.id = m.id 
    AND m.BranchName = '$branch' 
    AND e.CompanyName = '$company_name' 
    AND e.CompanyName = m.CompanyName 
ORDER BY 
    e.id");

$num1 = mysql_num_rows($sql1);
if ($num1 > 0) {
    while ($row1 = mysql_fetch_array($sql1)) {
        // Basic fields
        $eid = $row1['id'];
        $JoinDate = $row1['JoinDate'];
        $Basicnew = $row1['Basic'];
        $Bank_AccountNo = $row1['Bank_AccountNo'];
        $da = $row1['da'];
        $hra = $row1['hra'];
        $DaysInMonth = $row1['DaysInMonth'];
        $Medical_Allowance1 = $row1['Medical_Allowance'];
        $BASIC = $row1['BASIC'];
        $DA = $row1['DA'];

        $override_sql = mysql_query("SELECT Basic,DA as da, Medical_Allowance, hra 
                                     FROM db_empsalary_log 
                                     WHERE CompanyName = '$company_name' AND BranchName = '$branch' 
                                       AND emp_id = '$eid' 
                                     ORDER BY modifydate DESC LIMIT 1");


        if ($override_sql && mysql_num_rows($override_sql) > 0) 
        {
            $row_override = mysql_fetch_array($override_sql);
            if ($row_override['Medical_Allowance'] != '' && $row_override['hra'] != '')
             {
                $hra = $row_override['hra'];
                $Basic = $row_override['Basic'];

                $da = $row_override['da'];
                $Medical_Allowance1 = $row_override['Medical_Allowance'];
            }
        }
        // Step 3: Final Calculations
        $Newallowance = $Basic + $da + $hra + $Medical_Allowance1;
        $newgrosstotal = $BASIC + $DA + $hra + $Medical_Allowance1;
      
               $Absent=$row1['Absent'];


             $Add_Arrears=$row1['Add_Arrears'];
             $JoinDate=date('d-m-Y',strtotime($JoinDate));
             $id=$row1['id'];
              $MonthlyWage=$row1['MonthlyWage'];
             $basic1=$MonthlyWage-$da;

              $Present=$row1['Present'];
       $leave1=$row1['leave1'];
       $Holiday=$row1['Holiday'];
      // echo $Holiday."<^^^>";
       $Weeklyoff=$row1['Weeklyoff'];



// Query attendance table
$sql122 = mysql_query("
    SELECT * 
    FROM monthlychildattend 
    WHERE CompanyName = '$company_name' 
      AND BranchName  = '$branch' 
      AND ID          = '$eid' 
      AND Month       = '$monthsql'
");

$num11 = mysql_num_rows($sql122);

if ($num11 > 0) {
    while ($row122 = mysql_fetch_array($sql122)) {

        // Initialize counters
        $p_count   = 0; // Present
        $cl_count  = 0; // Full CL
        $cl1_count = 0; // Half CL
          $vl_count  = 0; // Full CL
        $vl1_count = 0; // Half CL
        $pl1_count = 0; // Half PL

$ab_count = 0; // counter for "CL"
$h_count = 0; // counter for "CL"
$t_count = 0; // counter for "CL"
$ml_count = 0; // counter for "CL"
$lev = 0; // counter for "CL"
$lev1 = 0; // counter for "CL"
$pp = 0; // counter for "CL"
$hpc_count = 0; // counter for "CL"
$vpc_count = 0; // counter for "CL"
$a_count = 0; // counter for "CL"


        // Loop through days in the month
        for ($j = 1; $j <= $num_of_days; $j++) { 
            $val = strtoupper(trim($row122['D' . $j])); 

               // Convert PL → CL
    if ($val == "PL") {
        $val = "CL";
    }

    if ($val == "P") {
        $p_count++;
    }

    if ($val == "HOL.") {
        $h_count++;
    }
    if ($val == "T") {
        $t_count++;
    }
    if ($val == "ML") {
        $ml_count++;
    }
if ($val == "A") {
        $ab_count++;
    }
    // count CL
    if ($val == "CL") {
        $cl_count++;
    }
    if ($val == "CL/2") {
    $cl1_count += 0.5; // adds 0.5
}
   if ($val == "PL/2") {
    $pl1_count += 0.5; // adds 0.5
}

   if ($val == "P/2") {
    $hpc_count += 0.5; // adds 0.5
}
if ($val == "V/2") {
    $vpc_count += 0.5; // adds 0.5
}

    if ($val == "VL") {
        $vl_count++;
    }
    if ($val == "VL/2") {
    $vl1_count += 0.5; // adds 0.5
}
        }


$a_count=$hpc_count+$ab_count; 




    //   $total_attendance=$p_count+$a_count+$h_count+$cl_count+$cl1_count;
       $total_attendance=$DaysInMonth-$Weeklyoff;

       $lev=($t_count+$ml_count+$cl_count+$cl1_count+$vl_count+$vl1_count);
       





       if($a_count!='0.00')
       {

       $LWA_deduct=$Newallowance/$total_attendance*$a_count;
       
       $LWA_deduct1=round($LWA_deduct);
 



       if($Newallowance!='0.00')
       {
        $Newallowance1=round($Newallowance-$LWA_deduct);

         
        $Newallowance2=round($Newallowance1);

       }

          }
       else
       {
        $Newallowance1=$Newallowance;
        $Newallowance2=round($Newallowance1);
       }
        if($a_count!='0.00')
       {

        $tbasicda=$Basicnew+$da;
        $tbasicda1=round($tbasicda);

        $Basiclwp=$Basicnew;


           
        $hra=$Newallowance1-$tbasicda;
        $hranew=$hra/2;
        $hra1=round($hranew);

      $medical=$Newallowance1-$tbasicda;
        $medicalnew=$medical/2;
        $medical1=round($medicalnew);
       }
       else
       {
         $tbasicda=$Basic+$da;
         $tbasicda1=round($tbasicda);

        $Basiclwp=$Basic;

        $hra=$hra;
       // $hranew=$hra/2;
        $hra1=round($hra);

        $medical=$Medical_Allowance1;
        //$medicalnew=$medical/2;
        $medical1=round($medical);
       }
  

      ?>
     <tr>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;border-left: 1px solid; text-align: left;"><?echo $id;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: left;"><?echo $row1['name'];?>
      <table width="50px">
      <tr><td>Join : <?echo $JoinDate;?> ESI :<?echo $row1['Employee_ESIno'];?></td></tr>
      </table>

      </td>

      <? 
// $lev1=round($cl1_count);
// $lev2=round($vl1_count);
       $pp = ($p_count+$cl_count+$cl1_count+$hpc_count+$vl_count+$vl1_count+$h_count);  // forces integer
       // echo $pp;

      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Designation'];?></td>
<td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo $pp;?></td>
          <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo $lev;?></td>
          <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo $a_count;?></td>
          <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo $workload;?></td>
          <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Basiclwp;?></td>
          <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $da;?></td>

     
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;"><?echo $tbasicda1;?></td>
     
      <?

       $MonthlyWage=$row1['MonthlyWage'];           
       $rates=$Add_Arrears + $MonthlyWage;
      

       $OTWorkedHrs=$row1['OTWorkedHrs'];
       $LTDoubleHrs=$row1['LTDoubleHrs'];
       $LTSingleHrs=$row1['LTSingleHrs'];
       //echo"abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs/2))";
       //$otlthours= abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs/2));
       $otlthours= abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs));
     
       //$Late=($LTDoubleHrs + ($LTSingleHrs/2));
        $Late=($LTDoubleHrs + ($LTSingleHrs));

       $OTAmount=$row1['OTAmount'];
       $LTSingleAmt=$row1['LTSingleAmt'];
       $LTDoubleAmt=$row1['LTDoubleAmt'];
       if($OTWorkedHrs >= $Late)
       {
        $Otamt=$OTAmount-($LTSingleAmt+$LTDoubleAmt);
       }
       else
       {
         $Otamt=0;
       }
       
      if($Late > $OTWorkedHrs)
      {
       $Ltamt=($LTSingleAmt + $LTDoubleAmt)-$OTAmount;
      }
      else
      {
       $Ltamt = 0;
      }

      
       $Add_AttenAllowance=$row1['Add_AttenAllowance'];
       $Add_ProdAllowance=$row1['Add_ProdAllowance'];
       $Add_ConvAllowance=$row1['Add_ConvAllowance'];
       $Add_SpAllowance=$row1['Add_SpAllowance'];
       $Add_TeaAllowance=$row1['Add_TeaAllowance'];
       $Add_MedAllowance=$row1['Add_MedAllowance'];
       $Add_OtherAllowance=$row1['Add_OtherAllowance'];

       $GrossAmt=$row1['GrossAmt'];
       $pf=$row1['pf'];
       //echo $pf."<&&>";
       $esi=$row1['esi'];
       $Ded_Advance=$row1['Ded_Advance'];
        $TotalDeductions1=$row1['TotalDeductions'];
       $ded_dec=$row1['Ded_RDAmount'];
       $Ded_mobcharges=$row1['Ded_mobcharges'];
       $Ded_otherpmtdeduct=$row1['Ded_otherpmtdeduct'];
       $TotalDeductions=$TotalDeductions1+$ded_dec;
        $totalnetpaynew=($Newallowance2-$TotalDeductions);
      /* if($Ded_Advance==0)
     {
       $q1=mysql_query("select Deduction from db_advanceregister WHERE id='$id' and companyname='$company_name'");
       $r1=mysql_fetch_array($q1);
      // $AdvOpeningBalance=$r1['OpeningBalance'];
       $Ded_Advance=$r1['Deduction'];
       $TotalDeductions=$TotalDeductions+$Ded_Advance;
     }*/
       $ProfTax=$row1['ProfTax'];
       $Ded_Other=$row1['Ded_Other'];
       $Ded_TDS=$row1['Ded_TDS'];
       $Ded_LIC=$row1['Ded_LIC'];

       if($Ded_Advance=="")
       {
         $Ded_Advance=0;
       }


      $totalallowance=$Add_AttenAllowance+$Add_ProdAllowance+$Add_ConvAllowance+$Add_SpAllowance+$Add_TeaAllowance+$Add_MedAllowance+$Add_OtherAllowance;




      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($hra1,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($medical1,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Newallowance;?> </td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Newallowance2;?> </td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($LWA_deduct1 ,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $pf;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $esi;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Ded_TDS;?></td>
     
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $ProfTax;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Ded_mobcharges;?></td>
    
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Ded_LIC;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $ded_dec;?></td>

      <?
       $paymentadjust=$row1['paymentadjust'];
       if($paymentadjust=="")
       {
        $paymentadjust=0;
       }
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Ded_otherpmtdeduct;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($TotalDeductions,2,".","");?></td>
      <?


       $netpay=$GrossAmt-$TotalDeductions;
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($totalnetpaynew,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><? echo $Bank_AccountNo?></td>
     </tr>
     <?


             $totalBasic=$totalBasic+$Basic;
       $totalda=$totalda+$da;
       $totalbasicda1=$totalbasicda1+$tbasicda1;
       $totalhra1=$totalhra1+$hra1;
       $totalmedical1=$totalmedical1 + $medical1;
       $totalnewgrosstotal = $totalnewgrosstotal + $Newallowance;
       $totalNewallowance2 = $totalNewallowance2 + $Newallowance2;
       $totalLWA_deduct1 = $totalLWA_deduct1 + $LWA_deduct1;
       $totalpf = $totalpf + $pf;
       $totalesi = $totalesi + $esi;
       $totalProfTax = $totalProfTax + $ProfTax;
       $totalDed_Other = $totalDed_Other + $Ded_mobcharges;
       $totalDed_LIC = $totalDed_LIC + $Ded_LIC;
       $totalded_dec = $totalded_dec + $ded_dec;
       $totalDed_tds = $totalDed_tds + $Ded_TDS;
       $totalpaymentadjust = $totalpaymentadjust + $Ded_otherpmtdeduct;
       $totalTotalDeductions = $totalTotalDeductions + $TotalDeductions;
       $totaltotalnetpaynew = $totaltotalnetpaynew + $totalnetpaynew;
      
     $LWA_deduct1='';
      }

        }

    }}
        else
        {
         echo "Records not found";
        }
      ?>

     <?
      }
      else
      { 


                      /*deleted*/
     
      }
         $totalbasicda=$totalBasic + $totalda
   ?>
    <tr>
    <td style="border-right: 1px solid; border-bottom: 1px solid;height:30px; border-left: 1px solid; text-align: right">&nbsp;</td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right">&nbsp;</td>

    <td  style=" border-bottom: 1px solid; text-align: right"></td>
    <td  style=" border-bottom: 1px solid; text-align: right"></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalBasic,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalda,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalbasicda1,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalhra1,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalmedical1,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalnewgrosstotal,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalNewallowance2,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalLWA_deduct1,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalpf,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalesi,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_tds,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalProfTax,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_Other,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_LIC,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalded_dec,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalpaymentadjust,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalTotalDeductions,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totaltotalnetpaynew,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"></td>
    </tr>
        </tbody>
       </table>

<?
if($branch=='BBA')

{
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 50288</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 50288</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 50288</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 50288</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 50288</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 50288</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 50288</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>

         <tr><td>Staff Qtr Rent to S.B. A/c No. 50288</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>

        <tr><td>Other to S.B. A/c No. 222</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>


<?
if($branch=='PUC COMMERCE')

{
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 6292</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 6292</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 6292</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 6102</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 6292</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 6292</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 6292</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>

         <tr><td>Staff Qtr Rent to S.B. A/c No. 6292</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>
        <tr><td>Other to S.B. A/c No. 222</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>

<?
if($branch=='DEGREE ARTS')

{
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 4531</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 4531</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 4531</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 4531</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 4531</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 4531</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 4531</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>

         <tr><td>Staff Qtr Rent to S.B. A/c No. 4531</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>
        <tr><td>Other to S.B. A/c No. 222</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>

<?
if($branch=='DEGREE COMMERCE')

{
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 5056</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 5056</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 5056</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 5056</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 5056</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 5056</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 5056</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>

         <tr><td>Staff Qtr Rent to S.B. A/c No. 5056</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>
        <tr><td>Other to S.B. A/c No. 222</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>

<?
if($branch=='PUC ARTS')

{
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 6102</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 6102</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 6102</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 6102</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 6102</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 6102</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 6102</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>

         <tr><td>Staff Qtr Rent to S.B. A/c No. 6102</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>
        <tr><td>Other to S.B. A/c No. 222</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>



<!--  //|| $company_name=='SOUTH KONKAN EDUCATION SOCIETY'
 -->
<?
if (trim($company_name) === 'SOUTH KONKAN EDUCATION SOCIETY')
 {
 

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 14270</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 14270</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>

         <tr><td>Staff Qtr Rent to S.B. A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>
        <tr><td>Other to S.B. A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>




 <?
if (trim($company_name) === 'GOVINDRAM SEKSARIA SCIENCE COLLEGE, BELAGAVI') {
 

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 14270</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 14270</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>
        <tr><td>Other to S.B. A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>

         <tr><td>Staff Qtr Rent to S.B. A/c No. 14270</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>



<?
if($company_name=='Swadhyay Vidya Mandir')

{
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 8859</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 8859</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 8859</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 8859</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 8859</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 8859</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 8859</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>

         <tr><td>Staff Qtr Rent to S.B. A/c No. 8859</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>
        <tr><td>Other to S.B. A/c No. 222</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>

<?
if($company_name=='Thalakwadi High School')

{
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SKE Report</title>
  <style>
    .new-report {
      margin-top: 40px;
      font-family: Calibri, Arial, sans-serif;
    }

    .new-table {
      border-collapse: collapse;
      width: 45%; /* reduce width so two can fit */
      margin: 10px;
      font-size: 14px;
      align:right;
    }

    .new-table th, 
    .new-table td {
      border: 1px solid #000;
      text-align: left;
      padding: 4px 6px;
    }

    .new-table th {
      font-weight: bold;
    }

    /* Flexbox container */
    .table-row {
      display: flex;
      justify-content: space-between; /* spread them apart */
      align-items: flex-start;
    }

    .new-note {
      text-align: right;
      font-size: 14px;
      margin: 10px 0;
      font-weight: bold;
      flex-basis: 100%;
    }
  </style>
</head>
<body>

  <div class="new-report">

    <div class="table-row">

    <p class="new-note">
      I request you to kindly transfer the amounts as shown
    </p>
        <!-- Second Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please debit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>A/C No. 23538</td><td style="text-align:right"><?php echo number_format($totalNewallowance2,2,".","");?></td></tr>
      </table>
      <!-- First Table -->
      <table class="new-table">
        <tr>
          <th style="text-align:center">Please credit</th>
          <th style="text-align:center">Amount (Rs.)</th>
        </tr>
        <tr><td>E.P.F. Cont. to A/c. 23538</td><td style="text-align:right"><?php echo number_format($totalpf,2,".","");?></td></tr>
        <tr><td>E.S.I contbn to S.B. A/c No. 23538</td><td style="text-align:right"><?php echo number_format($totalesi,2,".","");?></td></tr>
        <tr><td>Other E.S.I Deduction A/c No. 23538</td><td style="text-align:right"><?php echo number_format($totalDed_tds,2,".","");?></td></tr>
        <tr><td>Prof Tax to S.B. A/c No. 23538</td><td style="text-align:right"><?php echo number_format($totalProfTax,2,".","");?></td></tr>
        <tr><td>Staff Welfare Fund to A/c No. 23538</td><td style="text-align:right"><?php echo number_format($totalded_dec,2,".","");?></td></tr>
        <tr><td>LIC to S.B. A/c No. 23538</td><td style="text-align:right"><?php echo number_format($totalDed_LIC,2,".","");?></td></tr>
        <tr><td>Other to S.B. A/c No. 23538</td><td style="text-align:right"><?php echo number_format($totalpaymentadjust,2,".","");?></td></tr>

         <tr><td>Staff Qtr Rent to S.B. A/c No. 23538</td><td style="text-align:right"><?php echo number_format($totalDed_Other,2,".","");?></td></tr>
        <tr><td>To Individual accounts Numbers</td><td style="text-align:right"><?php echo number_format($totaltotalnetpaynew,2,".","");?></td></tr>
      </table>

      
    </div>


  </div>

</body>
</html>
<?
}
?>



       <?

}
?>
