<?php
    include("dbconnection.php");
    $oper=$_REQUEST['oper'];
         $BranchName=$_REQUEST['branch'];

  if(!isset($_SESSION))
    {
        session_start();
                //ob_start();
      }
          set_time_limit(0);
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $month1=date('m',strtotime($month));
        $monthsql=$month1."/".$year;
        $uyear=$year."/".$month1."/01";
        ?>

<html>
<head>
<title>Salary & PF Report</title>
<style>
    body { font-family: Arial; font-size: 13px; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border:1px solid #000; padding:6px; text-align:center; }
    th { background:#f0f0f0; }
</style>
</head>
<body>
<h3 align="center">Salary & PF Report - <?php echo $month." ".$year; ?></h3>

<table>
<tr>
    <th>Emp ID</th>
    <th>Employee Name</th>
    <th>PF Type</th>
    <th>Basic+DA</th>
    <th>Payable Salary</th>
    <th>PF Amount</th>
    <th>Management PF</th>
</tr>

<?
     $todaymonth=$_REQUEST['todaymonth'];
     $flag=$_REQUEST['flag'];
     
$sql1 = mysql_query("SELECT 
    e.Bank_AccountNo, e.id, e.name, e.Designation, e.Employee_PFno, e.Employee_ESIno, e.JoinDate,
    m.Basic, m.da, m.Add_Arrears, m.MonthlyWage, m.Present, m.leave1, m.Holiday, m.Weeklyoff, 
    m.Absent, m.OTWorkedHrs, m.LTDoubleHrs, m.LTSingleHrs, m.OTAmount, m.LTSingleAmt, m.LTDoubleAmt, 
    m.Add_AttenAllowance, m.Add_ProdAllowance, m.Add_ConvAllowance, m.Add_SpAllowance, m.Add_TeaAllowance, 
    m.Add_MedAllowance, m.Add_OtherAllowance, m.GrossAmt, m.pf, m.esi, m.Ded_Advance, m.ProfTax, 
    m.Ded_Other, m.Ded_TDS, m.Ded_LIC, m.TotalDeductions, m.paymentadjust, m.Ded_RDAmount,
    e.hra, e.Medical_Allowance, m.Ded_mobcharges, m.Ded_otherpmtdeduct,e.emp_tmp_pmt,
    e.Basic as BASIC, e.da as DA,e.PFExempt
FROM 
    db_employeemaster e, db_monthlywage m 
WHERE  
    m.month1 = '$monthsql'  
    AND (e.LeftDate IS NULL OR e.LeftDate >= '$datesql' OR e.LeftDate = '0000-00-00') 
    AND e.id = m.id 
    AND m.BranchName = '$BranchName' 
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
        $Basic = $row1['Basic'];
        $Bank_AccountNo = $row1['Bank_AccountNo'];
        $da = $row1['da'];
        $hra = $row1['hra'];
        $Medical_Allowance1 = $row1['Medical_Allowance'];
        $BASIC = $row1['BASIC'];
        $DA = $row1['DA'];
        $emp_tmp_pmt = $row1['emp_tmp_pmt'];
        $name = $row1['name'];

        $override_sql = mysql_query("SELECT Medical_Allowance, hra 
                                     FROM db_empsalary_log 
                                     WHERE CompanyName = '$company_name' AND BranchName = '$BranchName' 
                                       AND emp_id = '$eid' 
                                     ORDER BY modifydate DESC LIMIT 1");


        if ($override_sql && mysql_num_rows($override_sql) > 0) 
        {
            $row_override = mysql_fetch_array($override_sql);
            if ($row_override['Medical_Allowance'] != '' && $row_override['hra'] != '')
             {
                $hra = $row_override['hra'];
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
       $Weeklyoff=$row1['Weeklyoff'];
               $PFExempt=$row1['PFExempt'];

       $total_attendance=$Present+$leave1+$Absent;
     //  echo $total_attendance."<$$>";

       $lev=$leave1+$Absent;
       //echo $lev."<br>";


       if($Absent!='0.00')
       {
       $LWA_deduct=$newgrosstotal/$total_attendance*$Absent;
       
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
//echo $Newallowance2."<br>";
        
        if($Absent!='0.00')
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
              $pf=$row1['pf'];
if($PFExempt==0 )
               {
                $sql23=mysql_query("select * from db_companystandards where Branch='$BranchName' and CompanyName='$company_name' and fdate <= '$uyear' and tdate >= '$uyear'");


                    

                   
                    $num23=mysql_num_rows($sql23);
                    if($num23 > 0)
                    {
                        while($row23=mysql_fetch_array($sql23))
                        {
                            $slab=$row23['PF_Slab'];
                           // echo $slab;
                            $MG=13;

                            $sal = $Basic + $da;//not using because calculation wrong
 if($emp_tmp_pmt=='Payable Salary')
{
             // echo $tbasicda1."<br>";
              if ($Newallowance2 > $slab) 
                       {
    $MgmtPF = $slab * ($MG / 100);
} elseif ($Newallowance2 < $slab) 
{
    $MgmtPF = ceil((($Newallowance2) * $MG) / 100);
} else {
    $MgmtPF = ceil(($Newallowance2 * $PF) / 100);
}
}
if($emp_tmp_pmt=='Basic DA')
{
        if($tbasicda1 > $slab) 
{
    $MgmtPF = $slab * ($MG / 100);
} elseif ($tbasicda1 < $slab) 
{
    $MgmtPF = ceil((($tbasicda1) * $MG) / 100);
} else {
    $MgmtPF = ceil(($tbasicda1 * $MG) / 100);
}
}


                  }

                    }
                }


    echo "<tr>
            <td>$id</td>
            <td>$name</td>
            <td>$emp_tmp_pmt</td>
            <td>$tbasicda1</td>
            <td>".round($Newallowance2)."</td>
            <td>".round($pf)."</td>
            <td>".ceil($MgmtPF)."</td>
          </tr>";

   
    $totalGross1 += $tbasicda1;
    $totalGross += $Newallowance2;
$totalPF    += $pf;
$totalMgmtPF+= $MgmtPF;

         //end of update calculated wage
         }//end of while of monthly wage



  
 }
 
echo "<tr style='font-weight:bold;background:#e0e0e0'>
    <td colspan='3'>Total</td>
    <td>".round($totalGross1)."</td>
    <td>".round($totalGross)."</td>
    <td>".round($totalPF)."</td>
    <td>".ceil($totalMgmtPF)."</td>
  </tr>";

?>

</table>
</body>
</html>