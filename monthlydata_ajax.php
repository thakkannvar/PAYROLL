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
        //echo $user;
        $date21 = strtotime ($month);
        $month_in_num=$date21;
        $month_in_num=date("m", $month_in_num);
        $monthsql=$month_in_num."/".$year;
        //echo "$monthsql ____ month";
      /*$tablechangescheck=mysql_query("SELECT Ded_otherpmtdeduct,Ded_mobcharges,Ded_loandeductamt,Ded_tiffindeductamt from db_monthlywage;");
      if(!$tablechangescheck)
      {*/
        //"ALTER TABLE db_monthlywage ADD COLUMN Ded_otherpmtdeduct DECIMAL(12,2) NULL AFTER Ded_LIC,ADD COLUMN Ded_mobcharges DECIMAL(12,2) NULL AFTER Ded_otherpmtdeduct,ADD COLUMN Ded_loandeductamt DECIMAL(12,2) NULL AFTER Ded_mobcharges,ADD COLUMN Ded_tiffindeductamt DECIMAL(12,2) NULL AFTER Ded_loandeductamt;";
        //"ALTER TABLE deductions ADD COLUMN Ded_otherpmtdeduct DECIMAL(12,2) NULL AFTER TDS_Deduction,ADD COLUMN Ded_mobcharges DECIMAL(12,2) NULL AFTER Ded_otherpmtdeduct,ADD COLUMN Ded_loandeductamt DECIMAL(12,2) NULL AFTER Ded_mobcharges,ADD COLUMN Ded_tiffindeductamt DECIMAL(12,2) NULL AFTER Ded_loandeductamt;";
      /*}
      else
      {*/
        $changesmade='';
      //}
     if($oper=="toprecord")
     {
       $status=$user;
       //echo "select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,e.Basic,e.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$status' order by m.id limit 1";
       $sql1=mysql_query("select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,m.Basic,m.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.Ded_otherpmtdeduct,m.Ded_mobcharges,m.Ded_loandeductamt,m.Ded_tiffindeductamt,m.pf,m.esi,m.ded_dec,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' order by m.id limit 1");

       $row1=mysql_fetch_array($sql1);
       $BranchName=$row1['BranchName'];
       $id=$row1['id'];
       $Name=$row1['Name'];
       $DaysInMonth=$row1['DaysInMonth'];
       $Staff_Worker=$row1['Staff_Worker'];
       $Basic=$row1['Basic'];
       $DA=$row1['DA'];
       $Present=$row1['Present'];
       $Absent=$row1['Absent'];
       $WeeklyOFF=$row1['WeeklyOFF'];
       $Balance_PL=$row1['BalancePL'];
       $Balance_ML=$row1['BalanceML'];
       $Balance_CL=$row1['BalanceCL'];
       $Add_Arrears=$row1['Add_Arrears'];
       $arrears_new=$row1['arrears'];
       $Add_AttenAllowance=$row1['Add_AttenAllowance'];
       $Add_ProdAllowance=$row1['Add_ProdAllowance'];
       $Add_ConvAllowance=$row1['Add_ConvAllowance'];
       $Add_SpAllowance=$row1['Add_SpAllowance'];
       $Add_TeaAllowance=$row1['Add_TeaAllowance'];
       $Add_MedAllowance=$row1['Add_MedAllowance'];
       $Add_OtherAllowance=$row1['Add_OtherAllowance'];
       //$AdvOpeningBalance=$row1['AdvOpeningBalance'];
       //$Ded_Advance=$row1['Ded_Advance'];
        //Askarali 04-Mar-2015
       //echo "select OpeningBalance,Deduction from payroll$year.db_advanceregister where id='$id' and CompanyName='$company_name'";

       $q1=mysql_query("select OpeningBalance,Deduction from payroll$year.db_advanceregister where id='$id' and CompanyName='$company_name'");
       $rs1=mysql_fetch_array($q1);
       $AdvOpeningBalance=$rs1['OpeningBalance'];
       $Ded_Advance=$rs1['Deduction'];
       //****** end
       $Ded_Other=$row1['Ded_Other'];
       $Ded_LIC=$row1['Ded_LIC'];
       $pf=$row1['pf'];
       $esi=$row1['esi'];
       $Ded_RDAmount=$row1['ded_dec'];
       $Ded_TDS=$row1['Ded_TDS'];
       $Ded_otherpmtdeduct=$row1['Ded_otherpmtdeduct'];
       $Ded_mobcharges=$row1['Ded_mobcharges'];
       $Ded_loandeductamt=$row1['Ded_loandeductamt'];
       $Ded_tiffindeductamt=$row1['Ded_tiffindeductamt'];
       $ProfTax=$row1['ProfTax'];
       $paymentadjust=$row1['paymentadjust'];
       $OTWorkedHrs=$row1['OTWorkedHrs'];
       $OTAmount=$row1['OTAmount'];
       $LTDoubleHrs=$row1['LTDoubleHrs'];
       $LTDoubleAmt=$row1['LTDoubleAmt'];
       $LTSingleHrs=$row1['LTSingleHrs'];
       $LTSingleAmt=$row1['LTSingleAmt'];
       $GrossAmt=$row1['GrossAmt'];
       $NetPayment=$row1['NetPayment'];
       $TotalAdditions=$row1['TotalAdditions'];
       $TotalDeductions=$row1['TotalDeductions'];


      echo $BranchName."<###>".$id."<###>".$Name."<###>".$DaysInMonth."<###>".$Staff_Worker."<###>".$Basic."<###>".$DA."<###>".$Present."<###>".$Absent."<###>".$WeeklyOFF."<###>".$Balance_PL."<###>".$Balance_ML."<###>".$Balance_CL."<###>".$Add_Arrears."<###>".$Add_AttenAllowance."<###>".$Add_ProdAllowance."<###>".$Add_ConvAllowance."<###>".$Add_SpAllowance."<###>".$Add_TeaAllowance."<###>".$Add_MedAllowance."<###>".$Add_OtherAllowance."<###>".$AdvOpeningBalance."<###>".$Ded_Advance."<###>".$Ded_Other."<###>".$Ded_LIC."<###>".$pf."<###>".$esi."<###>".$Ded_RDAmount."<###>".$Ded_TDS."<###>".$ProfTax."<###>".$paymentadjust."<###>".$OTWorkedHrs."<###>".$OTAmount."<###>".$LTDoubleHrs."<###>".$LTDoubleAmt."<###>".$LTSingleHrs."<###>".$LTSingleAmt."<###>".$GrossAmt."<###>".$NetPayment."<###>".$TotalAdditions."<###>".$TotalDeductions."<###>".$arrears_new."<###>".$changesmade."<###>".$Ded_otherpmtdeduct."<###>".$Ded_mobcharges."<###>".$Ded_loandeductamt."<###>".$Ded_tiffindeductamt;

       }
     if($oper=="bottomrecord")
     {
        $status=$user;
       $sql2=mysql_query("select e.BranchName,e.id,e.Name,m.arrears,m.DaysInMonth,e.Staff_Worker,m.Basic,m.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.ded_dec,m.Ded_TDS,m.Ded_otherpmtdeduct,m.Ded_mobcharges,m.Ded_loandeductamt,m.Ded_tiffindeductamt,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' order by m.id DESC limit 1");

       $row2=mysql_fetch_array($sql2);
       $BranchName=$row2['BranchName'];
       $id=$row2['id'];
       $Name=$row2['Name'];
       $DaysInMonth=$row2['DaysInMonth'];
       $Staff_Worker=$row2['Staff_Worker'];
       $Basic=$row2['Basic'];
       $DA=$row2['DA'];
       $Present=$row2['Present'];
       $Absent=$row2['Absent'];
       $WeeklyOFF=$row2['WeeklyOFF'];
       $Balance_PL=$row2['BalancePL'];
       $Balance_ML=$row2['BalanceML'];
       $Balance_CL=$row2['BalanceCL'];
       $Add_Arrears=$row2['Add_Arrears'];
       $arrears_new=$row2['arrears'];
       $Add_AttenAllowance=$row2['Add_AttenAllowance'];
       $Add_ProdAllowance=$row2['Add_ProdAllowance'];
       $Add_ConvAllowance=$row2['Add_ConvAllowance'];
       $Add_SpAllowance=$row2['Add_SpAllowance'];
       $Add_TeaAllowance=$row2['Add_TeaAllowance'];
       $Add_MedAllowance=$row2['Add_MedAllowance'];
       $Add_OtherAllowance=$row2['Add_OtherAllowance'];
       //$AdvOpeningBalance=$row2['AdvOpeningBalance'];
       //$Ded_Advance=$row2['Ded_Advance'];
       //Askarali 04-Mar-2015
       //echo "select OpeningBalance,Deduction from payroll$year.db_advanceregister where id='$id' and CompanyName='$company_name'";

       $q1=mysql_query("select OpeningBalance,Deduction from payroll$year.db_advanceregister where id='$id' and CompanyName='$company_name'");
       $rs1=mysql_fetch_array($q1);
       $AdvOpeningBalance=$rs1['OpeningBalance'];
       $Ded_Advance=$rs1['Deduction'];
       //****** end
       $Ded_Other=$row2['Ded_Other'];
       $Ded_LIC=$row2['Ded_LIC'];
       $pf=$row2['pf'];
       $esi=$row2['esi'];
       $Ded_RDAmount=$row2['ded_dec'];
       $Ded_TDS=$row2['Ded_TDS'];
       $Ded_otherpmtdeduct=$row2['Ded_otherpmtdeduct'];
       $Ded_mobcharges=$row2['Ded_mobcharges'];
       $Ded_loandeductamt=$row2['Ded_loandeductamt'];
       $Ded_tiffindeductamt=$row2['Ded_tiffindeductamt'];
       $ProfTax=$row2['ProfTax'];
       $paymentadjust=$row2['paymentadjust'];
       $OTWorkedHrs=$row2['OTWorkedHrs'];
       $OTAmount=$row2['OTAmount'];
       $LTDoubleHrs=$row2['LTDoubleHrs'];
       $LTDoubleAmt=$row2['LTDoubleAmt'];
       $LTSingleHrs=$row2['LTSingleHrs'];
       $LTSingleAmt=$row2['LTSingleAmt'];
       $GrossAmt=$row2['GrossAmt'];
       $NetPayment=$row2['NetPayment'];
       $TotalAdditions=$row2['TotalAdditions'];
       $TotalDeductions=$row2['TotalDeductions'];

      echo $BranchName."<###>".$id."<###>".$Name."<###>".$DaysInMonth."<###>".$Staff_Worker."<###>".$Basic."<###>".$DA."<###>".$Present."<###>".$Absent."<###>".$WeeklyOFF."<###>".$Balance_PL."<###>".$Balance_ML."<###>".$Balance_CL."<###>".$Add_Arrears."<###>".$Add_AttenAllowance."<###>".$Add_ProdAllowance."<###>".$Add_ConvAllowance."<###>".$Add_SpAllowance."<###>".$Add_TeaAllowance."<###>".$Add_MedAllowance."<###>".$Add_OtherAllowance."<###>".$AdvOpeningBalance."<###>".$Ded_Advance."<###>".$Ded_Other."<###>".$Ded_LIC."<###>".$pf."<###>".$esi."<###>".$Ded_RDAmount."<###>".$Ded_TDS."<###>".$ProfTax."<###>".$paymentadjust."<###>".$OTWorkedHrs."<###>".$OTAmount."<###>".$LTDoubleHrs."<###>".$LTDoubleAmt."<###>".$LTSingleHrs."<###>".$LTSingleAmt."<###>".$GrossAmt."<###>".$NetPayment."<###>".$TotalAdditions."<###>".$TotalDeductions."<###>".$arrears_new."<###>".$Ded_otherpmtdeduct."<###>".$Ded_mobcharges."<###>".$Ded_loandeductamt."<###>".$Ded_tiffindeductamt;
    }
     if($oper=="previousrecord")
     {
       //$status=$_REQUEST['status'];
        $status=$user;
       $empid=$_REQUEST['empid'];
       //echo"select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,e.Basic,e.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$status' and m.id=(select max(b.id) from db_employeemaster a,db_monthlywage b where a.id=b.id and b.month1='$monthsql' and a.id < '$empid' and Status='$status' and a.CompanyName='$company_name')";
       $sql3=mysql_query("select e.BranchName,e.id,e.Name,m.arrears,m.DaysInMonth,e.Staff_Worker,m.Basic,m.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.ded_dec,m.Ded_TDS,m.Ded_otherpmtdeduct,m.Ded_mobcharges,m.Ded_loandeductamt,m.Ded_tiffindeductamt,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' and m.id=(select max(b.id) from db_employeemaster a,db_monthlywage b where a.id=b.id and b.month1='$monthsql' and a.id < '$empid' and Status='$user' and a.CompanyName='$company_name')");
       $num3=mysql_num_rows($sql3);
       if($num3!="0")
       {
       $row3=mysql_fetch_array($sql3);
       $BranchName=$row3['BranchName'];
       $id=$row3['id'];
       $Name=$row3['Name'];
       $DaysInMonth=$row3['DaysInMonth'];
       $Staff_Worker=$row3['Staff_Worker'];
       $Basic=$row3['Basic'];
       $DA=$row3['DA'];
       $Present=$row3['Present'];
       $Absent=$row3['Absent'];
       $WeeklyOFF=$row3['WeeklyOFF'];
       $Balance_PL=$row3['BalancePL'];
       $Balance_ML=$row3['BalanceML'];
       $Balance_CL=$row3['BalanceCL'];
       $Add_Arrears=$row3['Add_Arrears'];
       $arrears_new=$row3['arrears'];
       $Add_AttenAllowance=$row3['Add_AttenAllowance'];
       $Add_ProdAllowance=$row3['Add_ProdAllowance'];
       $Add_ConvAllowance=$row3['Add_ConvAllowance'];
       $Add_SpAllowance=$row3['Add_SpAllowance'];
       $Add_TeaAllowance=$row3['Add_TeaAllowance'];
       $Add_MedAllowance=$row3['Add_MedAllowance'];
       $Add_OtherAllowance=$row3['Add_OtherAllowance'];
       //$AdvOpeningBalance=$row3['AdvOpeningBalance'];
       //$Ded_Advance=$row3['Ded_Advance'];
       //Askarali 04-Mar-2015
       //echo "select OpeningBalance,Deduction from payroll$year.db_advanceregister where id='$id' and CompanyName='$company_name'";

       $q1=mysql_query("select OpeningBalance,Deduction from payroll$year.db_advanceregister where id='$id' and CompanyName='$company_name'");
       $rs1=mysql_fetch_array($q1);
       $AdvOpeningBalance=$rs1['OpeningBalance'];
       $Ded_Advance=$rs1['Deduction'];
       //****** end
       $Ded_Other=$row3['Ded_Other'];
       $Ded_LIC=$row3['Ded_LIC'];
       $pf=$row3['pf'];
       $esi=$row3['esi'];
       $Ded_RDAmount=$row3['ded_dec'];
       $Ded_TDS=$row3['Ded_TDS'];
       $Ded_otherpmtdeduct=$row3['Ded_otherpmtdeduct'];
       $Ded_mobcharges=$row3['Ded_mobcharges'];
       $Ded_loandeductamt=$row3['Ded_loandeductamt'];
       $Ded_tiffindeductamt=$row3['Ded_tiffindeductamt'];
       $ProfTax=$row3['ProfTax'];
       $paymentadjust=$row3['paymentadjust'];
       $OTWorkedHrs=$row3['OTWorkedHrs'];
       $OTAmount=$row3['OTAmount'];
       $LTDoubleHrs=$row3['LTDoubleHrs'];
       $LTDoubleAmt=$row3['LTDoubleAmt'];
       $LTSingleHrs=$row3['LTSingleHrs'];
       $LTSingleAmt=$row3['LTSingleAmt'];
       $GrossAmt=$row3['GrossAmt'];
       $NetPayment=$row3['NetPayment'];
       $TotalAdditions=$row3['TotalAdditions'];
       $TotalDeductions=$row3['TotalDeductions'];
       }

      echo $BranchName."<###>".$id."<###>".$Name."<###>".$DaysInMonth."<###>".$Staff_Worker."<###>".$Basic."<###>".$DA."<###>".$Present."<###>".$Absent."<###>".$WeeklyOFF."<###>".$Balance_PL."<###>".$Balance_ML."<###>".$Balance_CL."<###>".$Add_Arrears."<###>".$Add_AttenAllowance."<###>".$Add_ProdAllowance."<###>".$Add_ConvAllowance."<###>".$Add_SpAllowance."<###>".$Add_TeaAllowance."<###>".$Add_MedAllowance."<###>".$Add_OtherAllowance."<###>".$AdvOpeningBalance."<###>".$Ded_Advance."<###>".$Ded_Other."<###>".$Ded_LIC."<###>".$pf."<###>".$esi."<###>".$Ded_RDAmount."<###>".$Ded_TDS."<###>".$ProfTax."<###>".$paymentadjust."<###>".$OTWorkedHrs."<###>".$OTAmount."<###>".$LTDoubleHrs."<###>".$LTDoubleAmt."<###>".$LTSingleHrs."<###>".$LTSingleAmt."<###>".$GrossAmt."<###>".$NetPayment."<###>".$TotalAdditions."<###>".$TotalDeductions."<###>".$num3."<###>".$arrears_new."<###>".$Ded_otherpmtdeduct."<###>".$Ded_mobcharges."<###>".$Ded_loandeductamt."<###>".$Ded_tiffindeductamt;
  }

     if($oper=="nextrecord")
     {
       //$status=$_REQUEST['status'];
        $status=$user;
       $empid=$_REQUEST['empid'];
       //echo "select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,e.Basic,e.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$status' and m.id > '$empid' ORDER BY m.id LIMIT 1";
       $sql4=mysql_query("select e.BranchName,e.id,e.Name,m.arrears,m.DaysInMonth,e.Staff_Worker,m.Basic,m.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.ded_dec,m.Ded_TDS,m.Ded_otherpmtdeduct,m.Ded_mobcharges,m.Ded_loandeductamt,m.Ded_tiffindeductamt,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' and m.id > '$empid' ORDER BY m.id LIMIT 1");
       $num4=mysql_num_rows($sql4);
       if($num4!="0")
       {
       $row4=mysql_fetch_array($sql4);
       $BranchName=$row4['BranchName'];
       $id=$row4['id'];
       $Name=$row4['Name'];
       $DaysInMonth=$row4['DaysInMonth'];
       $Staff_Worker=$row4['Staff_Worker'];
       $Basic=$row4['Basic'];
       $DA=$row4['DA'];
       $Present=$row4['Present'];
       $Absent=$row4['Absent'];
       $WeeklyOFF=$row4['WeeklyOFF'];
       $Balance_PL=$row4['BalancePL'];
       $Balance_ML=$row4['BalanceML'];
       $Balance_CL=$row4['BalanceCL'];
       $Add_Arrears=$row4['Add_Arrears'];
       $arrears_new=$row4['arrears'];
       $Add_AttenAllowance=$row4['Add_AttenAllowance'];
       $Add_ProdAllowance=$row4['Add_ProdAllowance'];
       $Add_ConvAllowance=$row4['Add_ConvAllowance'];
       $Add_SpAllowance=$row4['Add_SpAllowance'];
       $Add_TeaAllowance=$row4['Add_TeaAllowance'];
       $Add_MedAllowance=$row4['Add_MedAllowance'];
       $Add_OtherAllowance=$row4['Add_OtherAllowance'];
       //$AdvOpeningBalance=$row4['AdvOpeningBalance'];
       //$Ded_Advance=$row4['Ded_Advance'];
       //Askarali 04-Mar-2015
       //echo "select OpeningBalance,Deduction from payroll$year.db_advanceregister where id='$id' and CompanyName='$company_name'";

       $q1=mysql_query("select OpeningBalance,Deduction from payroll$year.db_advanceregister where id='$id' and CompanyName='$company_name'");
       $rs1=mysql_fetch_array($q1);
       $AdvOpeningBalance=$rs1['OpeningBalance'];
       $Ded_Advance=$rs1['Deduction'];
       //****** end
       $Ded_Other=$row4['Ded_Other'];
       $Ded_LIC=$row4['Ded_LIC'];
       $Ded_otherpmtdeduct=$row4['Ded_otherpmtdeduct'];
       $Ded_mobcharges=$row4['Ded_mobcharges'];
       $Ded_loandeductamt=$row4['Ded_loandeductamt'];
       $Ded_tiffindeductamt=$row4['Ded_tiffindeductamt'];
       $pf=$row4['pf'];
       $esi=$row4['esi'];
       $Ded_RDAmount=$row4['ded_dec'];
       $Ded_TDS=$row4['Ded_TDS'];
       $ProfTax=$row4['ProfTax'];
       $paymentadjust=$row4['paymentadjust'];
       $OTWorkedHrs=$row4['OTWorkedHrs'];
       $OTAmount=$row4['OTAmount'];
       $LTDoubleHrs=$row4['LTDoubleHrs'];
       $LTDoubleAmt=$row4['LTDoubleAmt'];
       $LTSingleHrs=$row4['LTSingleHrs'];
       $LTSingleAmt=$row4['LTSingleAmt'];
       $GrossAmt=$row4['GrossAmt'];
       $NetPayment=$row4['NetPayment'];
       $TotalAdditions=$row4['TotalAdditions'];
       $TotalDeductions=$row4['TotalDeductions'];
       }

      echo $BranchName."<###>".$id."<###>".$Name."<###>".$DaysInMonth."<###>".$Staff_Worker."<###>".$Basic."<###>".$DA."<###>".$Present."<###>".$Absent."<###>".$WeeklyOFF."<###>".$Balance_PL."<###>".$Balance_ML."<###>".$Balance_CL."<###>".$Add_Arrears."<###>".$Add_AttenAllowance."<###>".$Add_ProdAllowance."<###>".$Add_ConvAllowance."<###>".$Add_SpAllowance."<###>".$Add_TeaAllowance."<###>".$Add_MedAllowance."<###>".$Add_OtherAllowance."<###>".$AdvOpeningBalance."<###>".$Ded_Advance."<###>".$Ded_Other."<###>".$Ded_LIC."<###>".$pf."<###>".$esi."<###>".$Ded_RDAmount."<###>".$Ded_TDS."<###>".$ProfTax."<###>".$paymentadjust."<###>".$OTWorkedHrs."<###>".$OTAmount."<###>".$LTDoubleHrs."<###>".$LTDoubleAmt."<###>".$LTSingleHrs."<###>".$LTSingleAmt."<###>".$GrossAmt."<###>".$NetPayment."<###>".$TotalAdditions."<###>".$TotalDeductions."<###>".$num4."<###>".$arrears_new."<###>".$Ded_otherpmtdeduct."<###>".$Ded_mobcharges."<###>".$Ded_loandeductamt."<###>".$Ded_tiffindeductamt;
  }
     if($oper=="loadlocate")
     {
       $locateid=$_REQUEST['locateid'];
        $status=$user;
        //echo"select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,e.Basic,e.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.id=m.id and m.month1='$monthsql' and e.id = '$locateid' ";
       $sql5=mysql_query("select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,m.Basic,m.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.ded_dec,m.Ded_TDS,m.Ded_otherpmtdeduct,m.Ded_mobcharges,m.Ded_loandeductamt,m.Ded_tiffindeductamt,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.id=m.id and m.month1='$monthsql' and e.id = '$locateid' ");   // e.Status='$status'

       $row5=mysql_fetch_array($sql5);
       $BranchName=$row5['BranchName'];
       $id=$row5['id'];
       $Name=$row5['Name'];
       $DaysInMonth=$row5['DaysInMonth'];
       $Staff_Worker=$row5['Staff_Worker'];
       $Basic=$row5['Basic'];
       $DA=$row5['DA'];
       $Present=$row5['Present'];
       $Absent=$row5['Absent'];
       $WeeklyOFF=$row5['WeeklyOFF'];
       $Balance_PL=$row5['BalancePL'];
       $Balance_ML=$row5['BalanceML'];
       $Balance_CL=$row5['BalanceCL'];
       $Add_Arrears=$row5['Add_Arrears'];
       $arrears_new=$row5['arrears'];
       $Add_AttenAllowance=$row5['Add_AttenAllowance'];
       $Add_ProdAllowance=$row5['Add_ProdAllowance'];
       $Add_ConvAllowance=$row5['Add_ConvAllowance'];
       $Add_SpAllowance=$row5['Add_SpAllowance'];
       $Add_TeaAllowance=$row5['Add_TeaAllowance'];
       $Add_MedAllowance=$row5['Add_MedAllowance'];
       $Add_OtherAllowance=$row5['Add_OtherAllowance'];
       //$AdvOpeningBalance=$row5['AdvOpeningBalance'];
       //$Ded_Advance=$row5['Ded_Advance'];
       //Askarali 04-Mar-2015
       //echo "select OpeningBalance,Deduction from payroll$year.db_advanceregister where id='$id' and CompanyName='$company_name'";

       $q1=mysql_query("select OpeningBalance,Deduction from payroll$year.db_advanceregister where id='$id' and CompanyName='$company_name'");
       $rs1=mysql_fetch_array($q1);
       $AdvOpeningBalance=$rs1['OpeningBalance'];
       $Ded_Advance=$rs1['Deduction'];
       //****** end
       $Ded_Other=$row5['Ded_Other'];
       $Ded_LIC=$row5['Ded_LIC'];
       $Ded_otherpmtdeduct=$row5['Ded_otherpmtdeduct'];
       $Ded_mobcharges=$row5['Ded_mobcharges'];
       $Ded_loandeductamt=$row5['Ded_loandeductamt'];
       $Ded_tiffindeductamt=$row5['Ded_tiffindeductamt'];
       $pf=$row5['pf'];
       $esi=$row5['esi'];
       $Ded_RDAmount=$row5['ded_dec'];
       $Ded_TDS=$row5['Ded_TDS'];
       $ProfTax=$row5['ProfTax'];
       $paymentadjust=$row5['paymentadjust'];
       $OTWorkedHrs=$row5['OTWorkedHrs'];
       $OTAmount=$row5['OTAmount'];
       $LTDoubleHrs=$row5['LTDoubleHrs'];
       $LTDoubleAmt=$row5['LTDoubleAmt'];
       $LTSingleHrs=$row5['LTSingleHrs'];
       $LTSingleAmt=$row5['LTSingleAmt'];
       $GrossAmt=$row5['GrossAmt'];
       $NetPayment=$row5['NetPayment'];
       $TotalAdditions=$row5['TotalAdditions'];
       $TotalDeductions=$row5['TotalDeductions'];

      echo $BranchName."<###>".$id."<###>".$Name."<###>".$DaysInMonth."<###>".$Staff_Worker."<###>".$Basic."<###>".$DA."<###>".$Present."<###>".$Absent."<###>".$WeeklyOFF."<###>".$Balance_PL."<###>".$Balance_ML."<###>".$Balance_CL."<###>".$Add_Arrears."<###>".$Add_AttenAllowance."<###>".$Add_ProdAllowance."<###>".$Add_ConvAllowance."<###>".$Add_SpAllowance."<###>".$Add_TeaAllowance."<###>".$Add_MedAllowance."<###>".$Add_OtherAllowance."<###>".$AdvOpeningBalance."<###>".$Ded_Advance."<###>".$Ded_Other."<###>".$Ded_LIC."<###>".$pf."<###>".$esi."<###>".$Ded_RDAmount."<###>".$Ded_TDS."<###>".$ProfTax."<###>".$paymentadjust."<###>".$OTWorkedHrs."<###>".$OTAmount."<###>".$LTDoubleHrs."<###>".$LTDoubleAmt."<###>".$LTSingleHrs."<###>".$LTSingleAmt."<###>".$GrossAmt."<###>".$NetPayment."<###>".$TotalAdditions."<###>".$TotalDeductions."<###>".$arrears_new."<###>".$Ded_otherpmtdeduct."<###>".$Ded_mobcharges."<###>".$Ded_loandeductamt."<###>".$Ded_tiffindeductamt;
     }
     if($oper=="savedetails")
     {
       $arrears=$_REQUEST['arrears'];
       $advdeduction=$_REQUEST['advdeduction'];
       $otherdeduction=$_REQUEST['otherdeduction'];
       $otherpmtdeduct=$_REQUEST['otherpmtdeduct'];
       $mobcharges=$_REQUEST['mobcharges'];
       $loandeductamt=$_REQUEST['loandeductamt'];
       $tiffindeductamt=$_REQUEST['tiffindeductamt'];
       $licdeduction=$_REQUEST['licdeduction'];
       $rdamount=$_REQUEST['rdamount'];
       $tdsdeduction=$_REQUEST['tdsdeduction'];
       $paymentadjustment=$_REQUEST['paymentadjustment'];
       $empid=$_REQUEST['empid'];
       $status=$_REQUEST['status'];
       $totaladdition=$_REQUEST['totaladdition'];
       $totaldeduction=$_REQUEST['totaldeduction'];
       $arrears_2=$_REQUEST['arrears_2'];

       $sql6=mysql_query("update db_monthlywage set arrears='$arrears_2',Add_Arrears='$arrears',Ded_Advance='$advdeduction',Ded_Other='$otherdeduction',Ded_LIC='$licdeduction',ded_dec='$rdamount',Ded_TDS='$tdsdeduction',Ded_otherpmtdeduct='$otherpmtdeduct',Ded_mobcharges='$mobcharges',Ded_loandeductamt='$loandeductamt',Ded_tiffindeductamt='$tiffindeductamt',paymentadjust='$paymentadjustment',TotalAdditions='$totaladdition',TotalDeductions='$totaldeduction' where id='$empid' and month1='$monthsql'");
       //echo ("update db_monthlywage set arrears='$arrears_2',Add_Arrears='$arrears',Ded_Advance='$advdeduction',Ded_Other='$otherdeduction',Ded_LIC='$licdeduction',Ded_RDAmount='$rdamount',Ded_TDS='$tdsdeduction',Ded_otherpmtdeduct='$otherpmtdeduct',Ded_mobcharges='$mobcharges',Ded_loandeductamt='$loandeductamt',Ded_tiffindeductamt='$tiffindeductamt',paymentadjust='$paymentadjustment',TotalAdditions='$totaladdition',TotalDeductions='$totaldeduction' where id='$empid' and month1='$monthsql'");

        $sqldeduction=mysql_query("select * from deductions where id='$empid'");
        $numdeduction=mysql_num_rows($sqldeduction);
        if($numdeduction > 0)
        {
          $sqlup=mysql_query("update deductions set Other_Deduction='$otherdeduction',LIC_Deduction='$licdeduction',RD_Amount='$rdamount',TDS_Deduction='$tdsdeduction',Ded_otherpmtdeduct='$otherpmtdeduct',Ded_mobcharges='$mobcharges',Ded_loandeductamt='$loandeductamt',Ded_tiffindeductamt='$tiffindeductamt' where id='$empid' and Company_Name='$company_name'");
          //echo ("update deductions set Other_Deduction='$otherdeduction',LIC_Deduction='$licdeduction',RD_Amount='$rdamount',TDS_Deduction='$tdsdeduction' where id='$empid' and Company_Name='$company_name'");
        }
        else
        {
          $sqlinsert=mysql_query("insert into deductions(id,Company_Name,Other_Deduction,LIC_Deduction,RD_Amount,TDS_Deduction,Ded_otherpmtdeduct,Ded_mobcharges,Ded_loandeductamt,Ded_tiffindeductamt) values ('$empid','$company_name','$otherdeduction','$licdeduction','$rdamount','$tdsdeduction','$otherpmtdeduct','$mobcharges','$loandeductamt','$tiffindeductamt')");
          //echo ("insert into deductions(id,Company_Name,Other_Deduction,LIC_Deduction,RD_Amount,TDS_Deduction) values ('$empid','$company_name','$otherdeduction','$licdeduction','$rdamount','$tdsdeduction')");
        }
      //exit();

    if($sql6)
    {
     echo "Record updated successfully.";
    }
    else
    {
     echo "Could not update record.";
    }
     }

    if($oper=='getsubcode')
    {
        $term = strip_tags(substr($_GET['searchit'],0, 100));
        $term = mysql_escape_string($term);
        $pertemp=$_REQUEST['pertemp'];
       /*$q = strtolower($_GET["q"]);
        if($q==" ")
        {
            $q="";
        }
        $q=trim($q);
        //echo "Select dwgno from db_mdrawingmaster where (upper(dwgno) Like '$q%' or lower(dwgno) like '$q%') order by dwgno";*/

        $str="<select size='10' class='select-list' id='locateid' style='width:420px;' onkeydown='loadlocate(event);' onchange='setfield(this.value);'>";

        /*if($pertemp == "p" || $pertemp == "P")
        {
            //echo "select e.Name,e.id from db_employeemaster e,db_monthlywage m where e.id=m.id and m.month1='$monthsql' and e.Status='PMT' order by m.id";
            $sql2=mysql_query("select e.Name,e.id from payroll$year.db_employeemaster e,payroll$year.db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' and e.Name like '$term%' order by e.Name");
            while($row2=mysql_fetch_array($sql2))
            {
                 $id=$row2['id'];
                 $name=$row2['Name'];
                 $str.="<option value='$id'>$name--$id</option>";

            }
        }
        else
        {*/
                //echo"select e.Name,e.id from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql'  and e.Name like '$term%' order by e.Name";
              //echo ("select e.Name,e.id from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql'  and e.Name like '$term%' order by e.Name");
              $sql3=mysql_query("select e.Name,e.id from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql'  and e.Name like '$term%' order by e.Name");
              while($row3=mysql_fetch_array($sql3))
              {
                    $id=$row3['id'];
                    $name=$row3['Name'];
                    $str.="<option value='$id'>$name--$id</option>";
              }
        // }
        $str.="</select>";
        echo "$str";
    }
?>