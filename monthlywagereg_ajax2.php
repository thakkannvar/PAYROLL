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
     $branch=$_REQUEST['branch'];
     $flag=$_REQUEST['flag'];
     $sh=$_REQUEST['sh'];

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
     <tr><td colspan="24" align="center"><b><? echo $company_name;?></b></td></tr>
     <tr><td colspan="24" align="center"><b><? echo $address;?></b></td></tr>
     <tr><td colspan="24" align="center" style="font-size: 30px; font-weight: bold;">Wage Register</td></tr>
     <tr><td colspan="24" align="center">For the month : <? echo $month;?> / <? echo $year;?></td></tr>
    <!-- <tr><td colspan="23" align="left">Branch : <? echo $branch;?></td><td align="right">Page No.</td></tr> -->
     <? $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
        $row2=mysql_fetch_array($sql2);


     ?>

    <!-- <tr><td colspan="9">PF No.<? echo $row2['pfno'];?></td><td colspan="13">ESI Code No.<? echo $row2['esino'];?></td><td colspan="8">PT No.<? echo $row2['proftaxno'];?></td></tr>-->
     <tr><td colspan="35" align="left">Branch : <?php echo $branch ;?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo "PF NO: GB/HBL/".$row2['pfno'] ;?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo  "ESI NO: ".$esino ;?></td><td colspan="36" align="right">Page No.</td></tr>
     <tr style="text-align: center">
     <td style="border: 1px solid;"><b>ID</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Name</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Designation</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>PF A/c No.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Pay (Basic + DA Amount)</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Previous Month Adjusted</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Rates Actual Wages</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Total Atten</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Absent Days</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>O.T /L.T Hours</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Total O.T Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Total L.T Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Other Allow.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Total Gross Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>P.F Amount Ded.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>E.S.I Contri. Ded.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Advance Amount Ded.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>PofTax Ded. Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Other Ded. Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>TDS Ded. Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>LIC Ded. Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Payment Adjust Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Total Ded. Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Net Amt paid By CHQ/DAT</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>.   Sign  .</b></td>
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
      if($flag==0)
      {


      // $sql1=mysql_query("select e.id,e.name,e.Designation,e.Employee_PFno,e.Employee_ESIno,e.JoinDate,m.Basic,m.da,m.Add_Arrears,m.MonthlyWage,m.Present,m.leave1,m.Holiday,m.Weeklyoff,m.Absent,m.OTWorkedHrs,m.LTDoubleHrs,m.LTSingleHrs,m.OTAmount,m.LTSingleAmt,m.LTDoubleAmt,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.GrossAmt,m.pf,m.esi,m.Ded_Advance,m.ProfTax,m.Ded_Other,m.Ded_TDS,m.Ded_LIC,m.TotalDeductions,m.paymentadjust from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and m.month1='$monthsql' and e.Status='$user' and (e.leftdt IS NULL or e.leftdt >= '$datesql' or e.leftdt='0000-00-00') and e.id=m.id and m.BranchName='$branch' and m.Grossamt>0 order by e.id");
   if($sh==1)
   {
           

              $sql1=mysql_query("select e.id,e.name,e.Designation,e.Employee_PFno,e.Employee_ESIno,e.JoinDate,m.Basic,m.da,m.Add_Arrears,m.MonthlyWage,m.Present,m.leave1,m.Holiday,m.Weeklyoff,m.Absent,m.OTWorkedHrs,m.LTDoubleHrs,m.LTSingleHrs,m.OTAmount,m.LTSingleAmt,m.LTDoubleAmt,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.GrossAmt,m.pf,m.esi,m.Ded_Advance,m.ProfTax,m.Ded_Other,m.Ded_TDS,m.Ded_LIC,m.TotalDeductions,m.paymentadjust from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and m.month1='$monthsql' and e.Status='$user' and (e.leftdt IS NULL or e.leftdt >= '$datesql' or e.leftdt='0000-00-00') and e.id=m.id and m.BranchName='$branch' and e.id NOT IN(3828,3853,3854,3864,3866,3868,3856,3867,3829,3830,3832,3833)  order by e.id");
   }
   else
   {
           $sql1=mysql_query("select e.id,e.name,e.Designation,e.Employee_PFno,e.Employee_ESIno,e.JoinDate,m.Basic,m.da,m.Add_Arrears,m.MonthlyWage,m.Present,m.leave1,m.Holiday,m.Weeklyoff,m.Absent,m.OTWorkedHrs,m.LTDoubleHrs,m.LTSingleHrs,m.OTAmount,m.LTSingleAmt,m.LTDoubleAmt,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.GrossAmt,m.pf,m.esi,m.Ded_Advance,m.ProfTax,m.Ded_Other,m.Ded_TDS,m.Ded_LIC,m.TotalDeductions,m.paymentadjust from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and m.month1='$monthsql' and e.Status='$user' and (e.leftdt IS NULL or e.leftdt >= '$datesql' or e.leftdt='0000-00-00') and e.id=m.id and m.BranchName='$branch'  order by e.id"); 
   }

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

             $sql9=mysql_query("select * from db_empsalary_log where emp_id='$id' and CompanyName='$company_name' order by modifydate desc limit 1");
              $num9=mysql_num_rows($sql9);
              if($num9 > 0)
              {
                $row9=mysql_fetch_array($sql9);
                
                $tempOther_Allowance=$row9['Other_Allowance'];
              }
              else if($num9==0)
              {
                $sql9=mysql_query("select * from db_employeemaster where id='$id' and CompanyName='$company_name'");
                $num9=mysql_num_rows($sql9);
                if($num9 > 0)
                {
                  $row9=mysql_fetch_array($sql9);
                 
                  $tempOther_Allowance=$row9['Other_Allowance'];
                }
              }

      ?>
     <tr>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;border-left: 1px solid; text-align: left;"><?echo $id;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: left;"><?echo $row1['name'];?>
      <table width="50px">
      <tr><td>Join : <?echo $JoinDate;?> ESI :<?echo $row1['Employee_ESIno'];?></td></tr>
      </table>

      </td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Designation'];?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Employee_PFno'];?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $Basic;?>&nbsp;|&nbsp;<?echo $da;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $Add_Arrears;?></td>
      <?

       $MonthlyWage=$row1['MonthlyWage'];
       $rates=$Add_Arrears + $MonthlyWage;
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo number_format($rates,2,".","");?></td>
      <?
       $Present=$row1['Present'];
       $leave1=$row1['leave1'];
       $Holiday=$row1['Holiday'];
       $Weeklyoff=$row1['Weeklyoff'];
       $total_attendance=$Present+$leave1+$Holiday;//+$Weeklyoff commented as requested
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo $total_attendance;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;"><?echo $Absent;?></td>
      <?

       $OTWorkedHrs=$row1['OTWorkedHrs'];
       $LTDoubleHrs=$row1['LTDoubleHrs'];
       $LTSingleHrs=$row1['LTSingleHrs'];
       //echo"abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs/2))";
       //$otlthours= abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs/2));
       $otlthours= abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs));
       $otlthours1=($otlthours/4)*3;
	   
	   //vijay
	   $vfinal=0;
	   $OTAmount=$row1['OTAmount'];
       $LTSingleAmt=$row1['LTSingleAmt'];
       $LTDoubleAmt=$row1['LTDoubleAmt'];
       if($OTWorkedHrs > $Late)
       {
        $Otamt=$OTAmount-($LTSingleAmt+$LTDoubleAmt);
		$vij1bda=0;
		//echo "$id,$Basic,$da";
      if($branch=='BELGAUM' && $monthsql>='11/2021'){
          if($tempOther_Allowance==''){
            $tempOther_Allowance=0;
          }
        $vij1bda=$Basic+$da+$tempOther_Allowance ;
      }
      else
      {
		    $vij1bda=$Basic+$da;
      }
		$vij2f=($vij1bda/26)/8;
		$vij3f=$Otamt/$vij2f;
		$vfinal=$vij3f/2 ;
	   }
       else
       {
		$Ltamt=($LTSingleAmt + $LTDoubleAmt)-$OTAmount;
     	$vij1bda=0;
		//echo "$id,$Basic,$da";
		if($branch=='BELGAUM' && $monthsql>='11/2021'){
          if($tempOther_Allowance==''){
            $tempOther_Allowance=0;
          }
        $vij1bda=$Basic+$da+$tempOther_Allowance ;
      }
      else
      {
        $vij1bda=$Basic+$da;
      }
		$vij2f=($vij1bda/26)/8;
    if($vij2f > 0)
    {
      $vij3f=$Ltamt/$vij2f;
    }
		
		$vfinal=$vij3f/2 ;
        //$vfinal=$otlthours1;
		
       }
	   
		   
	   $Otamt=0;
	   $OTAmount=0;
	   $LTSingleAmt=0;
	   $LTDoubleAmt=0;
	   $Ltamt=0;
	   
	   //vijay 
	   

      ?>

      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;">0</td>
       <?
       //$Late=($LTDoubleHrs + ($LTSingleHrs/2));
        $Late=($LTDoubleHrs + ($LTSingleHrs));

       $OTAmount=$row1['OTAmount'];
       $LTSingleAmt=$row1['LTSingleAmt'];
       $LTDoubleAmt=$row1['LTDoubleAmt'];
       if($OTWorkedHrs > $Late)
       {
        $Otamt=$OTAmount-($LTSingleAmt+$LTDoubleAmt);
		//$vij1bda=0;
		//$vij1bda=$basic+$da ;
		//$vij2f=($vij1bda/26)/8;
		//$vij3f=$Otamt/$vij2f;
		//$vfinal=$vij3f/2 ;
       }
       else
       {
         $Otamt=0;
       }
       $Otamt1=(($Otamt/3)*4)
       ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;">0</td>
      <?
	  
	     
      if($Late > $OTWorkedHrs)
      {
       $Ltamt=($LTSingleAmt + $LTDoubleAmt)-$OTAmount;
      }
      else
      {
       $Ltamt = 0;
      }

      $GrossAmt=$row1['GrossAmt'];

      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($Ltamt,2,".","");?></td>
      <?
       $Add_AttenAllowance=$row1['Add_AttenAllowance'];
       $Add_ProdAllowance=$row1['Add_ProdAllowance'];
       $Add_ConvAllowance=$row1['Add_ConvAllowance'];
       $Add_SpAllowance=$row1['Add_SpAllowance'];
       $Add_TeaAllowance=$row1['Add_TeaAllowance'];
       $Add_MedAllowance=$row1['Add_MedAllowance'];
       $Add_OtherAllowance=$row1['Add_OtherAllowance'];

       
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
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($totalallowance,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $GrossAmt;?> </td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $pf;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $esi;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($Ded_Advance,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $ProfTax;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Ded_Other;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $GDed_TDS;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $Ded_LIC;?></td>

      <?
       $paymentadjust=$row1['paymentadjust'];
       if($paymentadjust=="")
       {
        $paymentadjust=0;
       }
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo $paymentadjust;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($TotalDeductions,2,".","");?></td>
      <?


       $netpay=$GrossAmt-$TotalDeductions;
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"><?echo number_format($netpay,2,".","");?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right;"></td>
     </tr>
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
         echo "Records not found";
        }
      ?>
   <!--  </tbody>
     </table>-->

     <?
      }
      else
      {   //for all status
     /* echo "select e.id,e.name,e.Designation,e.JoinDate,e.Employee_ESIno,e.Employee_PFno,m.Basic,m.da,m.Add_Arrears,m.MonthlyWage,m.Present,m.leave1,m.Holiday,m.Absent,m.OTWorkedHrs,m.LTDoubleHrs,m.LTSingleHrs,m.OTAmount,m.LTSingleAmt,m.LTDoubleAmt,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.GrossAmt,m.pf,m.esi,m.Ded_Advance,m.ProfTax,m.Ded_Other,m.Ded_TDS,m.Ded_LIC,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and m.month1='$monthsql' and (e.leftdt!='' or e.leftdt >= '$datesql') and e.LeftDate!='' and e.id=m.id and m.BranchName='$branch'";  */
      $sql1=mysql_query("select e.id,e.name,e.Designation,e.JoinDate,e.Employee_ESIno,e.Employee_PFno,m.Basic,m.da,m.Add_Arrears,m.MonthlyWage,m.Present,m.leave1,m.Holiday,m.Weeklyoff,m.Absent,m.OTWorkedHrs,m.LTDoubleHrs,m.LTSingleHrs,m.OTAmount,m.LTSingleAmt,m.LTDoubleAmt,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.GrossAmt,m.pf,m.esi,m.Ded_Advance,m.ProfTax,m.Ded_Other,m.Ded_TDS,m.Ded_LIC,m.TotalDeductions,m.paymentadjust from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.Status='$user' and m.month1='$monthsql' and (e.leftdt IS NULL or e.leftdt >= '$datesql' or e.leftdt='0000-00-00')  and e.id=m.id and m.BranchName='$branch'");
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
      ?>
     <tr>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;border-left: 1px solid;"><?echo $id;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: left"><?echo $row1['name'];?>
      <table width="50px">
      <tr><td>Join : <?echo $JoinDate;?> ESI :<?echo $row1['Employee_ESIno'];?></td></tr>
      </table>
      </td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: left"><?echo $row1['Designation'];?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Employee_PFno'];?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $Basic;?>&nbsp;|&nbsp;<?echo $da;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $Add_Arrears;?></td>
      <?

       $MonthlyWage=$row1['MonthlyWage'];
       $rates=$Add_Arrears + $MonthlyWage;
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center"><?echo $rates;?></td>
      <?
       $Present=$row1['Present'];
       $leave1=$row1['leave1'];
       $Holiday=$row1['Holiday'];
       $Weeklyoff=$row1['Weeklyoff'];
       $total_attendance=$Present+$leave1+$Holiday;//+$Weeklyoff commented as requested
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center"><?echo $total_attendance;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center"><?echo $Absent;?></td>
      <?

       $OTWorkedHrs=$row1['OTWorkedHrs'];
       $LTDoubleHrs=$row1['LTDoubleHrs'];
       $LTSingleHrs=$row1['LTSingleHrs'];
       //$otlthours= abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs/2));
       $otlthours= abs($OTWorkedHrs-$LTDoubleHrs-($LTSingleHrs));
      ?>

      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: center"><?echo number_format($otlthours,2);?></td>
       <?
       //$Late=$LTDoubleHrs + (($LTSingleHrs/2));
       $Late=$LTDoubleHrs + (($LTSingleHrs));
       $OTAmount=$row1['OTAmount'];
       $LTSingleAmt=$row1['LTSingleAmt'];
       $LTDoubleAmt=$row1['LTDoubleAmt'];
       if($OTWorkedHrs > $Late)
       {
        $Otamt=$OTAmount-($LTSingleAmt+$LTDoubleAmt);
       }
       else
       {
         $Otamt=0;
       }

        $Otamt1=(($Otamt/3)*4)
       ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $Otamt1;?></td>
      <?
      if($Late > $OTWorkedHrs)
      {
       $Ltamt=($LTSingleAmt + $LTDoubleAmt)-$OTAmount;
      }
      else
      {
       $Ltamt = 0;
      }
        $LTDoubleAmt=$row1['LTDoubleAmt'];
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $Ltamt;?></td>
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
        /*if($Ded_Advance==0)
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

       
      $totalallowance=$Add_AttenAllowance+$Add_ProdAllowance+$Add_ConvAllowance+$Add_SpAllowance+$Add_TeaAllowance+$Add_MedAllowance+$Add_OtherAllowance;
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $totalallowance;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $GrossAmt;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $pf;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $esi;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $Ded_Advance;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $ProfTax;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $Ded_Other;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $GDed_TDS;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $Ded_LIC;?></td>

      <?
       $paymentadjust=$row1['paymentadjust'];
       if($paymentadjust=="")
       {
        $paymentadjust=0;
       }
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $paymentadjust;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $TotalDeductions;?></td>
      <?
       $GrossAmt=$row1['GrossAmt'];
       //$TotalDeductions=$row1['TotalDeductions'];
       $netpay=$GrossAmt-$TotalDeductions;
      ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"><?echo $netpay;?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right">     </td>
     </tr>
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
         echo "Records not found";
        }
      ?>




     <?
      }
         /* table Grand total row */
         $totalbasicda=$totalBasic + $totalda
   ?>
    <tr>
    <td style="border-right: 1px solid; border-bottom: 1px solid;height:30px; border-left: 1px solid; text-align: right">&nbsp;</td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right">&nbsp;</td>
    <td  style=" border-bottom: 1px solid; text-align: right"><?echo $totalBasic;?> +</td>
    <td  style=" border-bottom: 1px solid; text-align: right"><?echo $totald0a;?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: right"> =&nbsp;&nbsp; <?echo $totalbasicda;?></td>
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
    </tr>
        </tbody>
       </table>
