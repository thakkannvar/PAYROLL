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

     include('paging.php');
     include('dbconnection.php');
     $PMTMP=$_REQUEST['PMTMP'];
     $branch=$_REQUEST['branch'];
     $flag=$_REQUEST['flag'];
     $all="and Name='$branch'";
     $branch="ALL";
     if($branch=="ALL")
     {
        $all='';
     }
     ?>
     <?
     $tb=0;
      $status1[0]='PMT';
      $status1[1]='TMP';

     
    ?>

      <script type="text/javascript">
      function ExportToExcel(mytblId)
      {
        var htmltable= document.getElementById(mytblId);
        var html = htmltable.outerHTML;
        // MS OFFICE 2003  : data:application/vnd.ms-excel
        // MS OFFICE 2007  : application/vnd.openxmlformats-officedocument.spreadsheetml.sheet
        // Open Office     :
        window.open('data:application/vnd.ms-excel,' + encodeURIComponent(html));
      }
      </script>
      <input type="button" value="Export to excel" name="exp" onclick="ExportToExcel('tb<?echo $tb?>')">

     <table width="960px;" name="tb<?echo $tb?>" id="tb<?echo $tb?>" style="margin: 0 auto; font-family: Calibri; font-size: 10pt;empty-cells:show;" cellpadding="2" cellspacing="0">
     <thead style="font-size: 10pt;">
     <tr><td  colspan="17" align="center" ><b><? echo "Wage Register  ".date("F",strtotime($datesql))."  ".date("Y",strtotime($datesql));?></b></td></tr>
     <tr><td></td></tr>
     

     <tr style="text-align: center">
     <td  style="border: 1px solid;border-bottom: 0px solid;"><b>Branch<b></td>
     <td  style="border-top: 1px solid; border-right: 1px solid;  "><b>Pay (Basic + DA Amount)</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>Previous Month Adjusted</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>Rates Actual Wages</b></td>
     <!-- <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Total Atten</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Absent Days</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>O.T /L.T Hours</b></td> -->
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>Total O.T Amount</b></td>
     <!-- <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Total L.T Amount</b></td> -->
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>Other Allow.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>Total Gross Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>P.F Amount Ded.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>E.S.I Contri. Ded.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>Advance Amount Ded.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>PofTax Ded. Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>Other Ded. Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>TDS Ded. Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>LIC Ded. Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>Payment Adjust Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>Total Ded. Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid;  "><b>Net Amt paid By CHQ/DAT</b></td>
     <!-- <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>.   Sign  .</b></td> -->
     </tr>
     </thead>
     <tbody>

      <?
       foreach($status1 as $stat)
      {
        if($stat=='TMP')
        {
          $year.='_tmp'; 
          
        }
          ?>
          <tr>
           <td style="border-top: 1px solid; border-right: 1px solid;border-left: 1px solid; border-bottom: 1px solid;" ><?echo $stat?></td>
           <td colspan="16" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;" ><? echo date("M",strtotime($datesql))."-".date("y",strtotime($datesql)); ?></td>
         </tr>
        <?
      $totalbasicda1=0;
      $totalBasic1=0;
      $totalda1=0;
      $totalarrears1=0;
      $totalratesofactwage1=0;
      $total_attendance1=0;
      $totalattendance1=0;
      $totalabsentdays1=0;
      $totalotlthours1=0;
      $totalOtamt1=0;
      $totalLtamt1=0;
      $Grandtotalallowance1=0;
      $totalGrossAmt1=0;
      $totalpf1=0;
      $totalesi1=0;
      $totalDed_Advance1=0;
      $totalProfTax1=0;
      $totalDed_Other1=0;
      $totalGDed_TDS1=0;
      $totalDed_LIC1=0;
      $totalpaymentadjust1=0;
      $GrandTotalDeductions1=0;
      $totalnetpay1=0;

      //$company_name=$branchacomp1['cmp'];
      $tb++;


      $branchall=mysql_query(" SELECT * from payroll$year.db_branchmaster order by CompanyName,Name ");
      //echo " SELECT * from payroll$year.db_branchmaster order by CompanyName,Name ";
    while($branchdb1=mysql_fetch_array($branchall))
    {
      

        $branch=$branchdb1['Name'];
        $company_name=$branchdb1['CompanyName'];
        $wagebit=$branchdb1['cmpwagebit'];
        if($wagebit==1)
        {
        if($company_name=='IMPRESSIONS')
        {
          $cmpna='IMP';
        }
        else
        {
          $cmpna='EOP';
        }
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
    <!--  <tr><td colspan="24" align="center"><b><? echo $address;?></b></td></tr>
     <tr><td colspan="24" align="center" style="font-size: 30px; font-weight: bold;">Wage Register</td></tr>
     <tr><td colspan="24" align="center">For the month : <? echo $month;?> / <? echo $year;?></td></tr> -->
    <!-- <tr><td colspan="23" align="left">Branch : <? echo $branch;?></td><td align="right">Page No.</td></tr> -->
     <? /*$sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
        $row2=mysql_fetch_array($sql2);*/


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
      
//echo "select e.id,e.name,e.Designation,e.Employee_PFno,e.Employee_ESIno,e.JoinDate,m.Basic,m.da,m.Add_Arrears,m.MonthlyWage,m.Present,m.leave1,m.Holiday,m.Weeklyoff,m.Absent,m.OTWorkedHrs,m.LTDoubleHrs,m.LTSingleHrs,m.OTAmount,m.LTSingleAmt,m.LTDoubleAmt,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.GrossAmt,m.pf,m.esi,m.Ded_Advance,m.ProfTax,m.Ded_Other,m.Ded_TDS,m.Ded_LIC,m.TotalDeductions,m.paymentadjust
                         //from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and m.month1='$monthsql' and e.Status='$user' and (e.leftdt IS NULL or e.leftdt >= '$datesql' or e.leftdt='0000-00-00') and e.id=m.id and m.BranchName='$branch' order by e.id";
      
      $sql1=mysql_query("select e.id,e.name,e.Designation,e.Employee_PFno,e.Employee_ESIno,e.JoinDate,m.Basic,m.da,m.Add_Arrears,m.MonthlyWage,m.Present,m.leave1,m.Holiday,m.Weeklyoff,m.Absent,m.OTWorkedHrs,m.LTDoubleHrs,m.LTSingleHrs,m.OTAmount,m.LTSingleAmt,m.LTDoubleAmt,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.GrossAmt,m.pf,m.esi,m.Ded_Advance,m.ProfTax,m.Ded_Other,m.Ded_TDS,m.Ded_LIC,m.TotalDeductions,m.paymentadjust from payroll$year.db_employeemaster e,payroll$year.db_monthlywage m where e.CompanyName='$company_name' and m.month1='$monthsql' and (e.leftdt IS NULL or e.leftdt >= '$datesql' or e.leftdt='0000-00-00') and e.id=m.id and m.BranchName='$branch' and (m.Present>0 or m.leave1>0) and e.status='$stat' order by e.id");
      //sum query 
       /*echo ("select sum(m.Basic),sum(m.da),sum(m.Add_Arrears),sum(m.MonthlyWage),sum(m.Present),sum(m.leave1),sum(m.Holiday),sum(m.Weeklyoff),sum(m.Absent),sum(m.OTWorkedHrs),sum(m.LTDoubleHrs),sum(m.LTSingleHrs),sum(m.OTAmount),sum(m.LTSingleAmt),sum(m.LTDoubleAmt),sum(m.Add_AttenAllowance),sum(m.Add_ProdAllowance),sum(m.Add_ConvAllowance),sum(m.Add_SpAllowance),sum(m.Add_TeaAllowance),sum(m.Add_MedAllowance),sum(m.Add_OtherAllowance),sum(m.GrossAmt),sum(m.pf),sum(m.esi),sum(m.Ded_Advance),sum(m.ProfTax),sum(m.Ded_Other),sum(m.Ded_TDS),sum(m.Ded_LIC),sum(m.TotalDeductions),sum(m.paymentadjust)
                         from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and m.month1='$monthsql' and e.Status='$user' and (e.leftdt IS NULL or e.leftdt >= '$datesql' or e.leftdt='0000-00-00') and e.id=m.id and m.BranchName='$branch' ");*/
      $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
      while($row1=mysql_fetch_array($sql1))
      {
              $JoinDate=$row1['JoinDate'];
               $Basic=$row1['Basic'];
               $da=$row1['da'];
               $Absent=$row1['Absent'];
             $Add_Arrears=$row1['Add_Arrears'];
             $JoinDate=date('d-m-Y',strtotime($JoinDate));
             $id=$row1['id'];
              $MonthlyWage=$row1['MonthlyWage'];
             $basic1=$MonthlyWage-$da;
      ?>
     
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;border-left: 1px solid; text-align: left;"><?echo $id;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: left;"><?echo $row1['name'];?>
      <table width="50px">
      <tr><td>Join : <?echo $JoinDate;?> ESI :<?echo $row1['Employee_ESIno'];?></td></tr>
      </table>

      </td> -->
     <!--  <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Designation'];?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Employee_PFno'];?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $Basic;?>&nbsp;|&nbsp;<?echo $da;?></td> -->
      <!-- <td  colspan='4' style="border-right: 1px solid; border-bottom: 1px solid;"></td> -->
      <?

       $MonthlyWage=$row1['MonthlyWage'];
       $rates=$MonthlyWage;
      ?>
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo number_format($rates,2,".","");?></td> -->
      <?
       $Present=$row1['Present'];
       $leave1=$row1['leave1'];
       $Holiday=$row1['Holiday'];
       $Weeklyoff=$row1['Weeklyoff'];
       $total_attendance=$Present+$leave1+$Holiday+$Weeklyoff;
      ?>
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo $total_attendance;?></td> -->
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo $Absent;?></td> -->
      <?

       $OTWorkedHrs=$row1['OTWorkedHrs'];
       $LTDoubleHrs=$row1['LTDoubleHrs'];
       $LTSingleHrs=$row1['LTSingleHrs'];
       //echo"abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs/2))";
       //$otlthours= abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs/2));
       $otlthours= abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs));
      ?>

      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo number_format($otlthours,2);?></td> -->
       <?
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
       ?>
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($Otamt,2,".","");?></td> -->
      <?
      if($Late > $OTWorkedHrs)
      {
       $Ltamt=($LTSingleAmt + $LTDoubleAmt)-$OTAmount;
      }
      else
      {
       $Ltamt = 0;
      }

      ?>
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($Ltamt,2,".","");?></td> -->
      <?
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
       $GDed_TDS=$row1['Ded_TDS'];
       $Ded_LIC=$row1['Ded_LIC'];

       if($Ded_Advance=="")
       {
         $Ded_Advance=0;
       }


      $totalallowance=$Add_AttenAllowance+$Add_ProdAllowance+$Add_ConvAllowance+$Add_SpAllowance+$Add_TeaAllowance+$Add_MedAllowance+$Add_OtherAllowance;
      ?>
     <!--  <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($totalallowance,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $GrossAmt;?> </td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $pf;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $esi;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($Ded_Advance,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $ProfTax;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Ded_Other;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $GDed_TDS;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Ded_LIC;?></td>
 -->
      <?
       $paymentadjust=$row1['paymentadjust'];
       if($paymentadjust=="")
       {
        $paymentadjust=0;
       }
      ?>
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $paymentadjust;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($TotalDeductions,2,".","");?></td>
       --><?


       $netpay=$GrossAmt-$TotalDeductions;
      ?>
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($netpay,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"></td>
      -->
     <?
       $totalBasic=$totalBasic+$Basic;
       $totalda=$totalda+$da;
       $totalarrears=$totalarrears+$Add_Arrears;
       $totalratesofactwage=$totalratesofactwage+$rates;
       $totalattendance=$totalattendance + $total_attendance;
       $totalabsentdays = $totalabsentdays + $Absent;
       $totalotlthours = $totalotlthours + $otlthours;
       $totalOtamt = $totalOtamt + $Otamt;
       $totalLtamt = $totalLtamt + $Ltamt;
       $Grandtotalallowance = $Grandtotalallowance + $totalallowance;
       $totalGrossAmt = $totalGrossAmt + $GrossAmt;
       $totalpf = $totalpf + $pf;
       $totalesi = $totalesi + $esi;
       $totalDed_Advance = $totalDed_Advance + $Ded_Advance;
       $totalProfTax = $totalProfTax + $ProfTax;
       $totalDed_Other = $totalDed_Other + $Ded_Other;
       $totalGDed_TDS = $totalGDed_TDS + $GDed_TDS;
       $totalDed_LIC = $totalDed_LIC + $Ded_LIC;
       $totalpaymentadjust = $totalpaymentadjust + $paymentadjust;
       $GrandTotalDeductions = $GrandTotalDeductions + $TotalDeductions;
       $totalnetpay = $totalnetpay + $netpay;

      }
        }
        else
        {
         //echo "Records not found";
        }
      ?>
   <!--  </tbody>
     </table>-->

     <?
      
      
         /* table Grand total row */
        $totalbasicda=$totalBasic + $totalda;

        $totalbasicda1=$totalbasicda1+$totalbasicda;
        $totalBasic1=$totalBasic1+$totalBasic;
        $totalda1=$totalda1+$totalda;
        $totalarrears1=$totalarrears1+$totalarrears;
        $totalratesofactwage1=$totalratesofactwage1+$totalratesofactwage;
        $total_attendance1=$total_attendance1+$total_attendance;
        $totalattendance1=$totalattendance1+$totalattendance;
        $totalabsentdays1=$totalabsentdays1+$totalabsentdays;
        $totalotlthours1=$totalotlthours1+$totalotlthours;
        $totalOtamt1=$totalOtamt1+$totalOtamt;
        $totalLtamt1=$totalLtamt1+$totalLtamt;
        $Grandtotalallowance1=$Grandtotalallowance1+$Grandtotalallowance;
        $totalGrossAmt=$totalGrossAmt;
        $totalGrossAmt1=$totalGrossAmt1+$totalGrossAmt;
        $totalpf1=$totalpf1+$totalpf;
        $totalesi1=$totalesi1+$totalesi;
        $totalDed_Advance1=$totalDed_Advance1+$totalDed_Advance;
        $totalProfTax1=$totalProfTax1+$totalProfTax;
        $totalDed_Other1=$totalDed_Other1+$totalDed_Other;
        $totalGDed_TDS1=$totalGDed_TDS1+$totalGDed_TDS;
        $totalDed_LIC1=$totalDed_LIC1+$totalDed_LIC;
        $totalpaymentadjust1=$totalpaymentadjust1+$totalpaymentadjust;
        $GrandTotalDeductions1=$GrandTotalDeductions1+$GrandTotalDeductions;
        $totalnetpay1=$totalnetpay1+$totalnetpay;
   ?>

    <tr>
    <td  style="border-right: 1px solid; border-bottom: 1px solid;height:30px; border-left: 1px solid; text-align: right"><b><?php echo $cmpna."  ".$branch ;?></b></td>
    <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right">&nbsp;</td> -->
    <!-- <td  style=" border-bottom: 1px solid; text-align: right"><?echo $totalBasic;?> +</td>
    <td  style=" border-bottom: 1px solid; text-align: left"><?echo $totalda;?></td> -->
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"> <?echo $totalbasicda;?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalarrears,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalratesofactwage,2,".","");?></td>
    <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalattendance,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalabsentdays,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalotlthours,2,".","");?></td> -->
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalOtamt,2,".","");?></td>
    <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalLtamt,2,".","");?></td> -->
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($Grandtotalallowance,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalGrossAmt,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalpf,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalesi,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_Advance,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalProfTax,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_Other,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalGDed_TDS,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_LIC,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalpaymentadjust,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($GrandTotalDeductions,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalnetpay,2,".","");?></td>
    <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"></td> -->
    <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"></td> -->
    </tr>
    <!-- <tr><td colspan="17"  style="border-right: 1px solid; border-bottom: 1px solid;height:30px; border-left: 1px solid; text-align: right" >&nbsp</td></tr> -->
    <!-- <?php
    /* $sql12=mysql_query("select sum(m.Basic) as Basic,sum(m.da) as da,sum(m.Add_Arrears) as Add_Arrears,sum(m.MonthlyWage) as MonthlyWage,sum(m.Present) as Present,sum(m.Absent) as Absent,sum(m.LTSingleHrs) as LTSingleHrs,sum(m.OTAmount) as OTAmount,sum(m.LTSingleAmt) as LTSingleAmt,(sum(m.Add_OtherAllowance)+sum(m.Add_AttenAllowance)+sum(m.Add_ProdAllowance)+sum(m.Add_ConvAllowance)+sum(m.Add_SpAllowance)+sum(m.Add_TeaAllowance)+sum(m.Add_MedAllowance)) as Add_OtherAllowance,sum(m.GrossAmt) as GrossAmt,sum(m.pf) as pf,sum(m.esi) as esi,sum(m.Ded_Advance) as Ded_Advance,sum(m.ProfTax) as ProfTax,sum(m.Ded_Other) as Ded_Other,sum(m.Ded_TDS) as Ded_TDS,sum(m.Ded_LIC) as Ded_LIC,sum(m.TotalDeductions) as TotalDeductions,sum(m.paymentadjust)  as paymentadjust
                         from payroll$year.db_employeemaster e,payroll$year.db_monthlywage m where e.CompanyName='$company_name' and m.month1='$monthsql' and e.Status='$user' and (e.leftdt IS NULL or e.leftdt >= '$datesql' or e.leftdt='0000-00-00') and e.id=m.id and m.BranchName='$branch' ");
      $row=mysql_fetch_array($sql12);
      $totalBasic=$row['Basic'];
      $totald0a=$row['da'];
      $totalbasicda=$row['Basic']+$row['da'];
      $totalarrears=$row['Add_Arrears'];
      $totalratesofactwage=$row['MonthlyWage'];
      $totalattendance=$row['Present'];
      $totalabsentdays=$row['Absent'];
      $totalotlthours=$row['LTSingleHrs'];
      $totalOtamt=$row['OTAmount'];
      $totalLtamt=$row['LTSingleAmt'];
      $Grandtotalallowance=$row['Add_OtherAllowance'];
      $totalGrossAmt=$row['GrossAmt'];
      $totalpf=$row['pf'];
      $totalesi=$row['esi'];
      $totalDed_Advance=$row['Ded_Advance'];
      $totalProfTax=$row['ProfTax'];
      $totalDed_Other=$row['Ded_Other'];
      $totalGDed_TDS=$row['Ded_TDS'];
      $totalDed_LIC=$row['Ded_LIC'];
      $totalpaymentadjust=$row['paymentadjust'];
      $GrandTotalDeductions=$row['TotalDeductions'];
      $totalnetpay=$row['Add_MedAllowance'];//*/
    ?> -->
        <!-- <tr>
    <td colspan="4" style="border-right: 1px solid; border-bottom: 1px solid;height:30px; border-left: 1px solid; text-align: right">&nbsp;</td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right">&nbsp;</td>
    <td  style=" border-bottom: 1px solid; text-align: right"><?echo number_format($totalBasic,0,".","");?> +</td>
    <td  style=" border-bottom: 1px solid; text-align: left"><?echo $totalda;?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"> =<?echo $totalbasicda;?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalarrears,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalarrears,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalratesofactwage,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalattendance,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalabsentdays,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalotlthours,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalOtamt,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalLtamt,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($Grandtotalallowance,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalGrossAmt,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalpf,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalesi,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_Advance,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalProfTax,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_Other,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalGDed_TDS,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_LIC,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalpaymentadjust,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($GrandTotalDeductions,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalnetpay,2,".","");?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"></td>
    </tr> -->
       <?php
      }
     }

       ?>
       <tr>
        <td  style="border-right: 1px solid; border-bottom: 1px solid;height:30px; border-left: 1px solid; text-align: right"><b>Total </b></td>
        <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right">&nbsp;</td> -->
       <!--  <td  style=" border-bottom: 1px solid; text-align: right"><?echo $totalBasic1;?> +</td>
        <td  style=" border-bottom: 1px solid; text-align: left"><?echo $totalda1;?></td> -->
        <td   style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"> <?echo $totalbasicda1;?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalarrears1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalratesofactwage1,2,".","");?></td>
       <!--  <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalattendance1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalabsentdays1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalotlthours1,2,".","");?></td> -->
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalOtamt1,2,".","");?></td>
        <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalLtamt1,2,".","");?></td> -->
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($Grandtotalallowance1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalGrossAmt1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalpf1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalesi1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_Advance1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalProfTax1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_Other1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalGDed_TDS1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalDed_LIC1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalpaymentadjust1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($GrandTotalDeductions1,2,".","");?></td>
        <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo number_format($totalnetpay1,2,".","");?></td>
        <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"></td> -->

        <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"></td> -->
        </tr>
        <tr><td colspan="17">&nbsp</td></tr>


       <?php 
    } 
       ?>
        </tbody>
       </table>
       <br/>
       <br/>
