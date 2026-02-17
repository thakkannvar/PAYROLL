<?php
      if(!isset($_SESSION))
    {
        session_start();
                //ob_start();
      }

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
     $branch1=$_REQUEST['branch'];
    // $flag=$_REQUEST['flag'];
     if($branch1=='all')
     {
      $bstr='';
     }
     else
     {
      $bstr="and Name='$branch1' ";
     }
    $allbranch=mysql_query("select * from db_branchmaster where CompanyName='$company_name' $bstr ");
    // echo("select * from db_branchmaster where CompanyName='$company_name'");
    while($allbranchro=mysql_fetch_array($allbranch))
    {
     $branch=$allbranchro['Name'];
     // echo("select * from db_companymaster where city='$branch' and companyname LIKE '$company_name%'");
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
     <table width="960px;" style="margin: 0 auto; font-family: Calibri; font-size: 10pt;empty-cells:show;" cellpadding="2" cellspacing="0">
     <thead style="font-size: 10pt;">
     <tr><td colspan="25" align="center"><b><? echo $company_name;?></b></td></tr>
     <tr><td colspan="25" align="center"><b><? echo $address;?></b></td></tr>
     <tr><td colspan="25" align="center" style="font-size: 30px; font-weight: bold;">Salary Report</td></tr>
     <tr><td colspan="25" align="center">For the month : <? echo $month;?> / <? echo $year;?></td></tr>
    <!-- <tr><td colspan="23" align="left">Branch : <? echo $branch;?></td><td align="right">Page No.</td></tr> -->
     <? $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
        $row2=mysql_fetch_array($sql2);


     ?>

    <!-- <tr><td colspan="9">PF No.<? echo $row2['pfno'];?></td><td colspan="13">ESI Code No.<? echo $row2['esino'];?></td><td colspan="8">PT No.<? echo $row2['proftaxno'];?></td></tr>-->
     <tr>
    <td height="20" align="left" style="border-left: 1px solid;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >ID</td>
    <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Employee Name</td>
    <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"  > Basic Salary </td>
    <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Designation</td>
     <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Arrears of Salary</td>
    <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Overtime</td>
    <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Any other Allowance - 8</td>
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Bonus</td> -->
    <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >PofTax Ded. Amount</td>
    <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Statutory Provident Fund</td>
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Pin</td> -->
   
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Date of Birth</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Date of Joining</td> -->
    
    <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >LIC Ded. Amount</td>
    <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >TDS Ded. Amount</td>
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Any other Savings - 1</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Any other Savings - 2</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Any other Savings - 3</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Any other Savings - 4</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Any other Savings - 5</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Group (Branches if any)</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Title</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Gender (M or F)</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >National Savings Certificate VIII - New Pu</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >80CCC Pension Fund</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >HRA Rent Paid</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >80CCF Infrastructure Long Term</td> -->
    <!-- <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >Any Other Perks1</td> -->
     <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" >PAN</td>
  </tr>
     </thead>
     <tbody>

      <?
     /* $totalbasicda=0;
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
      */
      $sql1=mysql_query("select e.id,e.name,e.Designation,e.Employee_PFno,e.Employee_ESIno,e.JoinDate,e.panno,e.BirthDate,m.Basic,m.da,m.Add_Arrears,m.MonthlyWage,m.Present,m.leave1,m.Holiday,m.Weeklyoff,m.Absent,m.OTWorkedHrs,m.LTDoubleHrs,m.LTSingleHrs,m.OTAmount,m.LTSingleAmt,m.LTDoubleAmt,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.GrossAmt,m.pf,m.esi,m.Ded_Advance,m.ProfTax,m.Ded_Other,m.Ded_TDS,m.Ded_LIC,m.TotalDeductions,m.paymentadjust
                         from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and m.month1='$monthsql' and e.Status='$user' and (e.leftdt IS NULL or e.leftdt >= '$datesql' or e.leftdt='0000-00-00') and e.id=m.id and m.BranchName='$branch' order by e.id");
      $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
      while($row1=mysql_fetch_array($sql1))
      {
               $Basic=$row1['Basic'];
               $da=$row1['da'];
               $Absent=$row1['Absent'];
               $panno=$row1['panno'];
             $Add_Arrears=$row1['Add_Arrears'];
             
             $JoinDate=$row1['JoinDate'];
             $JoinDate=date('d-m-Y',strtotime($JoinDate));
              $BirthDate=$row1['BirthDate'];
             $BirthDate=date('d-m-Y',strtotime($BirthDate));
             $id=$row1['id'];
              $MonthlyWage=$row1['MonthlyWage'];
             $basic1=$MonthlyWage-$da;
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
             if($Otamt<0)
             {
              $Otamt=0;
             }
            $sql_select=mysql_query("select Bonus from db_companystandards where CompanyName='$company_name'");
            $no=mysql_num_rows($sql_select);
            if($no>0)
            {
            $row12=mysql_fetch_array($sql_select);
            $bonus=$row12['Bonus'];
            }
            $MonthlyWage=$row1['MonthlyWage'];
            $rates=$Add_Arrears + $MonthlyWage;

            $monthlybonus=round(($rates/100)*$bonus);
           $Add_AttenAllowance=$row1['Add_AttenAllowance'];
           $Add_ProdAllowance=$row1['Add_ProdAllowance'];
           $Add_ConvAllowance=$row1['Add_ConvAllowance'];
           $Add_SpAllowance=$row1['Add_SpAllowance'];
           $Add_TeaAllowance=$row1['Add_TeaAllowance'];
           $Add_MedAllowance=$row1['Add_MedAllowance'];
           $Add_OtherAllowance=$row1['Add_OtherAllowance'];

           $GrossAmt=$row1['GrossAmt'];
           $pf=$row1['pf'];
           $esi=$row1['esi'];
           $Ded_Advance=$row1['Ded_Advance'];
           $TotalDeductions=$row1['TotalDeductions'];
           $Present=$row1['Present'];
           $leave1=$row1['leave1'];
           $Holiday=$row1['Holiday'];
           $Weeklyoff=$row1['Weeklyoff'];
           $total_attendance=$Present+$leave1+$Holiday;//+$Weeklyoff commented as requested
           $OTWorkedHrs=$row1['OTWorkedHrs'];
           $LTDoubleHrs=$row1['LTDoubleHrs'];
           $LTSingleHrs=$row1['LTSingleHrs'];
           //echo"abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs/2))";
           //$otlthours= abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs/2));
           $otlthours= abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs));
           $ProfTax=$row1['ProfTax'];
           $Ded_Other=$row1['Ded_Other'];
           $GDed_TDS=$row1['Ded_TDS'];
           $Ded_LIC=$row1['Ded_LIC'];

           if($Ded_Advance=="")
           {
             $Ded_Advance=0;
           }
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


          $totalallowance=$Add_AttenAllowance+$Add_ProdAllowance+$Add_ConvAllowance+$Add_SpAllowance+$Add_TeaAllowance+$Add_MedAllowance+$Add_OtherAllowance;
      ?>
     <tr>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;border-left: 1px solid; text-align: left;"><?echo $id;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: left;"><?echo $row1['name'];?> </td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $MonthlyWage;//$Basic+$da;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Designation'];?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;"><?echo $Add_Arrears;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;"><?echo number_format($Otamt,2,'.','');?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;"><?echo number_format(round($totalallowance),2,'.','');?></td>
      
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $monthlybonus;?></td> -->
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;"><?echo $ProfTax;?></td>
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;"><?echo $pf;?></td>
     
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $BirthDate;?></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $JoinDate;?></td> -->
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;"><?echo $Ded_LIC;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;"><?echo $GDed_TDS;?></td>
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $panno;?></td>
      <?
      }
    }

   ?>
        </tbody>
       </table><br><br><br><br><br>
       <?
    }
       ?>
