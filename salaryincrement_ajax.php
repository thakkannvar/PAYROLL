<?php
     include('dbconnection.php');
     $oper=$_REQUEST['oper'];
  	  
      ?>
      

      <?php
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
        $changesmade='';

     if($oper=="toprecord")
     {
       $status=$user;
       //echo "select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,e.Basic,e.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$status' order by m.id limit 1";
       $sql1=mysql_query("select e.JoinDate,e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,m.Basic,m.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.Ded_otherpmtdeduct,m.Ded_mobcharges,m.Ded_loandeductamt,m.Ded_tiffindeductamt,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' order by m.id limit 1");

       $row1=mysql_fetch_array($sql1);
       $BranchName=$row1['BranchName'];
       $jdate=date('d-m-Y',strtotime($row1['JoinDate']));
       $id=$row1['id'];
       $Name=$row1['Name'];
       $DaysInMonth=$row1['DaysInMonth'];
       $Staff_Worker=$row1['Staff_Worker'];
       $sql11=mysql_query("SELECT * from db_empsalary_log where emp_id='$id' order by modifydate desc limit 1");
       $row111=mysql_fetch_array($sql11);
       $Basic=$row111['Basic'];
       $DA=$row111['DA'];
       $Present=$row1['Present'];
       $Absent=$row1['Absent'];
       $WeeklyOFF=$row1['WeeklyOFF'];
       $Balance_PL=$row1['BalancePL'];
       $Balance_ML=$row1['BalanceML'];
       $Balance_CL=$row1['BalanceCL'];
       $Add_Arrears=$row1['Add_Arrears'];
       $arrears_new=$row1['arrears'];
       $Add_AttenAllowance=$row111['Attendance_Allowance'];
       $Add_ProdAllowance=$row111['Production_Allowance'];
       $Add_ConvAllowance=$row111['Conv_Allowance'];
       $Add_SpAllowance=$row111['hra'];
       $Add_TeaAllowance=$row111['Tea_Allowance'];
       $Add_MedAllowance=$row111['Medical_Allowance'];
       $Add_OtherAllowance=$row111['Other_Allowance'];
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
       $Ded_RDAmount=$row1['Ded_RDAmount'];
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


      echo $BranchName."<###>".$id."<###>".$Name."<###>".$DaysInMonth."<###>".$Staff_Worker."<###>".$Basic."<###>".$DA."<###>".$Present."<###>".$Absent."<###>".$WeeklyOFF."<###>".$Balance_PL."<###>".$Balance_ML."<###>".$Balance_CL."<###>".$Add_Arrears."<###>".$Add_AttenAllowance."<###>".$Add_ProdAllowance."<###>".$Add_ConvAllowance."<###>".$Add_SpAllowance."<###>".$Add_TeaAllowance."<###>".$Add_MedAllowance."<###>".$Add_OtherAllowance."<###>".$AdvOpeningBalance."<###>".$Ded_Advance."<###>".$Ded_Other."<###>".$Ded_LIC."<###>".$pf."<###>".$esi."<###>".$Ded_RDAmount."<###>".$Ded_TDS."<###>".$ProfTax."<###>".$paymentadjust."<###>".$OTWorkedHrs."<###>".$OTAmount."<###>".$LTDoubleHrs."<###>".$LTDoubleAmt."<###>".$LTSingleHrs."<###>".$LTSingleAmt."<###>".$GrossAmt."<###>".$NetPayment."<###>".$TotalAdditions."<###>".$TotalDeductions."<###>".$arrears_new."<###>".$changesmade."<###>".$Ded_otherpmtdeduct."<###>".$Ded_mobcharges."<###>".$Ded_loandeductamt."<###>".$Ded_tiffindeductamt."<###>".$jdate;

       }
     if($oper=="bottomrecord")
     {
        $status=$user;
       $sql2=mysql_query("select e.JoinDate,e.BranchName,e.id,e.Name,m.arrears,m.DaysInMonth,e.Staff_Worker,m.Basic,m.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.Ded_otherpmtdeduct,m.Ded_mobcharges,m.Ded_loandeductamt,m.Ded_tiffindeductamt,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' order by m.id DESC limit 1");

       $row2=mysql_fetch_array($sql2);
       $BranchName=$row2['BranchName'];
       $jdate=date('d-m-Y',strtotime($row2['JoinDate']));
       $id=$row2['id'];
       $Name=$row2['Name'];
       $DaysInMonth=$row2['DaysInMonth'];
       $Staff_Worker=$row2['Staff_Worker'];
       $sql11=mysql_query("SELECT * from db_empsalary_log where emp_id='$id' order by modifydate desc limit 1");
       $row111=mysql_fetch_array($sql11);
       $Basic=$row111['Basic'];
       $DA=$row111['DA'];
       $Present=$row1['Present'];
       $Absent=$row1['Absent'];
       $WeeklyOFF=$row1['WeeklyOFF'];
       $Balance_PL=$row1['BalancePL'];
       $Balance_ML=$row1['BalanceML'];
       $Balance_CL=$row1['BalanceCL'];
       $Add_Arrears=$row1['Add_Arrears'];
       $arrears_new=$row1['arrears'];
       $Add_AttenAllowance=$row111['Attendance_Allowance'];
       $Add_ProdAllowance=$row111['Production_Allowance'];
       $Add_ConvAllowance=$row111['Conv_Allowance'];
       $Add_SpAllowance=$row111['hra'];
       $Add_TeaAllowance=$row111['Tea_Allowance'];
       $Add_MedAllowance=$row111['Medical_Allowance'];
       $Add_OtherAllowance=$row111['Other_Allowance'];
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
       $Ded_RDAmount=$row2['Ded_RDAmount'];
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

      echo $BranchName."<###>".$id."<###>".$Name."<###>".$DaysInMonth."<###>".$Staff_Worker."<###>".$Basic."<###>".$DA."<###>".$Present."<###>".$Absent."<###>".$WeeklyOFF."<###>".$Balance_PL."<###>".$Balance_ML."<###>".$Balance_CL."<###>".$Add_Arrears."<###>".$Add_AttenAllowance."<###>".$Add_ProdAllowance."<###>".$Add_ConvAllowance."<###>".$Add_SpAllowance."<###>".$Add_TeaAllowance."<###>".$Add_MedAllowance."<###>".$Add_OtherAllowance."<###>".$AdvOpeningBalance."<###>".$Ded_Advance."<###>".$Ded_Other."<###>".$Ded_LIC."<###>".$pf."<###>".$esi."<###>".$Ded_RDAmount."<###>".$Ded_TDS."<###>".$ProfTax."<###>".$paymentadjust."<###>".$OTWorkedHrs."<###>".$OTAmount."<###>".$LTDoubleHrs."<###>".$LTDoubleAmt."<###>".$LTSingleHrs."<###>".$LTSingleAmt."<###>".$GrossAmt."<###>".$NetPayment."<###>".$TotalAdditions."<###>".$TotalDeductions."<###>".$arrears_new."<###>".$Ded_otherpmtdeduct."<###>".$Ded_mobcharges."<###>".$Ded_loandeductamt."<###>".$Ded_tiffindeductamt."<###>".$jdate;
    }
     if($oper=="previousrecord")
     {
       //$status=$_REQUEST['status'];
        $status=$user;
       $empid=$_REQUEST['empid'];
       //echo"select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,e.Basic,e.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$status' and m.id=(select max(b.id) from db_employeemaster a,db_monthlywage b where a.id=b.id and b.month1='$monthsql' and a.id < '$empid' and Status='$status' and a.CompanyName='$company_name')";
       $sql3=mysql_query("select e.JoinDate,e.BranchName,e.id,e.Name,m.arrears,m.DaysInMonth,e.Staff_Worker,m.Basic,m.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.Ded_otherpmtdeduct,m.Ded_mobcharges,m.Ded_loandeductamt,m.Ded_tiffindeductamt,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' and m.id=(select max(b.id) from db_employeemaster a,db_monthlywage b where a.id=b.id and b.month1='$monthsql' and a.id < '$empid' and Status='$user' and a.CompanyName='$company_name')");
       $num3=mysql_num_rows($sql3);
       if($num3!="0")
       {
       $row3=mysql_fetch_array($sql3);
       $BranchName=$row3['BranchName'];
       $jdate=date('d-m-Y',strtotime($row3['JoinDate']));
       $id=$row3['id'];
       $Name=$row3['Name'];
       $DaysInMonth=$row3['DaysInMonth'];
       $Staff_Worker=$row3['Staff_Worker'];
       $sql11=mysql_query("SELECT * from db_empsalary_log where emp_id='$id' order by modifydate desc limit 1");
       $row111=mysql_fetch_array($sql11);
       $Basic=$row111['Basic'];
       $DA=$row111['DA'];
       $Present=$row1['Present'];
       $Absent=$row1['Absent'];
       $WeeklyOFF=$row1['WeeklyOFF'];
       $Balance_PL=$row1['BalancePL'];
       $Balance_ML=$row1['BalanceML'];
       $Balance_CL=$row1['BalanceCL'];
       $Add_Arrears=$row1['Add_Arrears'];
       $arrears_new=$row1['arrears'];
       $Add_AttenAllowance=$row111['Attendance_Allowance'];
       $Add_ProdAllowance=$row111['Production_Allowance'];
       $Add_ConvAllowance=$row111['Conv_Allowance'];
       $Add_SpAllowance=$row111['hra'];
       $Add_TeaAllowance=$row111['Tea_Allowance'];
       $Add_MedAllowance=$row111['Medical_Allowance'];
       $Add_OtherAllowance=$row111['Other_Allowance'];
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
       $Ded_RDAmount=$row3['Ded_RDAmount'];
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

      echo $BranchName."<###>".$id."<###>".$Name."<###>".$DaysInMonth."<###>".$Staff_Worker."<###>".$Basic."<###>".$DA."<###>".$Present."<###>".$Absent."<###>".$WeeklyOFF."<###>".$Balance_PL."<###>".$Balance_ML."<###>".$Balance_CL."<###>".$Add_Arrears."<###>".$Add_AttenAllowance."<###>".$Add_ProdAllowance."<###>".$Add_ConvAllowance."<###>".$Add_SpAllowance."<###>".$Add_TeaAllowance."<###>".$Add_MedAllowance."<###>".$Add_OtherAllowance."<###>".$AdvOpeningBalance."<###>".$Ded_Advance."<###>".$Ded_Other."<###>".$Ded_LIC."<###>".$pf."<###>".$esi."<###>".$Ded_RDAmount."<###>".$Ded_TDS."<###>".$ProfTax."<###>".$paymentadjust."<###>".$OTWorkedHrs."<###>".$OTAmount."<###>".$LTDoubleHrs."<###>".$LTDoubleAmt."<###>".$LTSingleHrs."<###>".$LTSingleAmt."<###>".$GrossAmt."<###>".$NetPayment."<###>".$TotalAdditions."<###>".$TotalDeductions."<###>".$num3."<###>".$arrears_new."<###>".$Ded_otherpmtdeduct."<###>".$Ded_mobcharges."<###>".$Ded_loandeductamt."<###>".$Ded_tiffindeductamt."<###>".$jdate;
  }

     if($oper=="nextrecord")
     {
       //$status=$_REQUEST['status'];
        $status=$user;
       $empid=$_REQUEST['empid'];
       //echo "select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,e.Basic,e.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$status' and m.id > '$empid' ORDER BY m.id LIMIT 1";
       $sql4=mysql_query("select e.JoinDate,e.BranchName,e.id,e.Name,m.arrears,m.DaysInMonth,e.Staff_Worker,m.Basic,m.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.Ded_otherpmtdeduct,m.Ded_mobcharges,m.Ded_loandeductamt,m.Ded_tiffindeductamt,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' and m.id > '$empid' ORDER BY m.id LIMIT 1");
       $num4=mysql_num_rows($sql4);
       if($num4!="0")
       {
       $row4=mysql_fetch_array($sql4);
       $BranchName=$row4['BranchName'];
        $jdate=date('d-m-Y',strtotime($row4['JoinDate']));
       $id=$row4['id'];
       $Name=$row4['Name'];
       $DaysInMonth=$row4['DaysInMonth'];
       $Staff_Worker=$row4['Staff_Worker'];
       $sql11=mysql_query("SELECT * from db_empsalary_log where emp_id='$id' order by modifydate desc limit 1");
       $row111=mysql_fetch_array($sql11);
       $Basic=$row111['Basic'];
       $DA=$row111['DA'];
       $Present=$row1['Present'];
       $Absent=$row1['Absent'];
       $WeeklyOFF=$row1['WeeklyOFF'];
       $Balance_PL=$row1['BalancePL'];
       $Balance_ML=$row1['BalanceML'];
       $Balance_CL=$row1['BalanceCL'];
       $Add_Arrears=$row1['Add_Arrears'];
       $arrears_new=$row1['arrears'];
       $Add_AttenAllowance=$row111['Attendance_Allowance'];
       $Add_ProdAllowance=$row111['Production_Allowance'];
       $Add_ConvAllowance=$row111['Conv_Allowance'];
       $Add_SpAllowance=$row111['hra'];
       $Add_TeaAllowance=$row111['Tea_Allowance'];
       $Add_MedAllowance=$row111['Medical_Allowance'];
       $Add_OtherAllowance=$row111['Other_Allowance'];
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
       $Ded_RDAmount=$row4['Ded_RDAmount'];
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

      echo $BranchName."<###>".$id."<###>".$Name."<###>".$DaysInMonth."<###>".$Staff_Worker."<###>".$Basic."<###>".$DA."<###>".$Present."<###>".$Absent."<###>".$WeeklyOFF."<###>".$Balance_PL."<###>".$Balance_ML."<###>".$Balance_CL."<###>".$Add_Arrears."<###>".$Add_AttenAllowance."<###>".$Add_ProdAllowance."<###>".$Add_ConvAllowance."<###>".$Add_SpAllowance."<###>".$Add_TeaAllowance."<###>".$Add_MedAllowance."<###>".$Add_OtherAllowance."<###>".$AdvOpeningBalance."<###>".$Ded_Advance."<###>".$Ded_Other."<###>".$Ded_LIC."<###>".$pf."<###>".$esi."<###>".$Ded_RDAmount."<###>".$Ded_TDS."<###>".$ProfTax."<###>".$paymentadjust."<###>".$OTWorkedHrs."<###>".$OTAmount."<###>".$LTDoubleHrs."<###>".$LTDoubleAmt."<###>".$LTSingleHrs."<###>".$LTSingleAmt."<###>".$GrossAmt."<###>".$NetPayment."<###>".$TotalAdditions."<###>".$TotalDeductions."<###>".$num4."<###>".$arrears_new."<###>".$Ded_otherpmtdeduct."<###>".$Ded_mobcharges."<###>".$Ded_loandeductamt."<###>".$Ded_tiffindeductamt."<###>".$jdate;
  }
     if($oper=="loadlocate")
     {
       $locateid=$_REQUEST['locateid'];
        $status=$user;
        //echo"select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,e.Basic,e.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.id=m.id and m.month1='$monthsql' and e.id = '$locateid' ";
       $sql5=mysql_query("select e.JoinDate,e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,m.Basic,m.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.Ded_otherpmtdeduct,m.Ded_mobcharges,m.Ded_loandeductamt,m.Ded_tiffindeductamt,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions from db_employeemaster e,db_monthlywage m where e.id=m.id and m.month1='$monthsql' and e.id = '$locateid' ");   // e.Status='$status'

       $row5=mysql_fetch_array($sql5);
       $BranchName=$row5['BranchName'];
        $jdate=date('d-m-Y',strtotime($row5['JoinDate']));
       $id=$row5['id'];
       $Name=$row5['Name'];
       $DaysInMonth=$row5['DaysInMonth'];
       $Staff_Worker=$row5['Staff_Worker'];
       $sql11=mysql_query("SELECT * from db_empsalary_log where emp_id='$id' order by modifydate desc limit 1");
       $row111=mysql_fetch_array($sql11);
       $Basic=$row111['Basic'];
       $DA=$row111['DA'];
       $Present=$row1['Present'];
       $Absent=$row1['Absent'];
       $WeeklyOFF=$row1['WeeklyOFF'];
       $Balance_PL=$row1['BalancePL'];
       $Balance_ML=$row1['BalanceML'];
       $Balance_CL=$row1['BalanceCL'];
       $Add_Arrears=$row1['Add_Arrears'];
       $arrears_new=$row1['arrears'];
       $Add_AttenAllowance=$row111['Attendance_Allowance'];
       $Add_ProdAllowance=$row111['Production_Allowance'];
       $Add_ConvAllowance=$row111['Conv_Allowance'];
       $Add_SpAllowance=$row111['hra'];
       $Add_TeaAllowance=$row111['Tea_Allowance'];
       $Add_MedAllowance=$row111['Medical_Allowance'];
       $Add_OtherAllowance=$row111['Other_Allowance'];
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
       $Ded_RDAmount=$row5['Ded_RDAmount'];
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

      echo $BranchName."<###>".$id."<###>".$Name."<###>".$DaysInMonth."<###>".$Staff_Worker."<###>".$Basic."<###>".$DA."<###>".$Present."<###>".$Absent."<###>".$WeeklyOFF."<###>".$Balance_PL."<###>".$Balance_ML."<###>".$Balance_CL."<###>".$Add_Arrears."<###>".$Add_AttenAllowance."<###>".$Add_ProdAllowance."<###>".$Add_ConvAllowance."<###>".$Add_SpAllowance."<###>".$Add_TeaAllowance."<###>".$Add_MedAllowance."<###>".$Add_OtherAllowance."<###>".$AdvOpeningBalance."<###>".$Ded_Advance."<###>".$Ded_Other."<###>".$Ded_LIC."<###>".$pf."<###>".$esi."<###>".$Ded_RDAmount."<###>".$Ded_TDS."<###>".$ProfTax."<###>".$paymentadjust."<###>".$OTWorkedHrs."<###>".$OTAmount."<###>".$LTDoubleHrs."<###>".$LTDoubleAmt."<###>".$LTSingleHrs."<###>".$LTSingleAmt."<###>".$GrossAmt."<###>".$NetPayment."<###>".$TotalAdditions."<###>".$TotalDeductions."<###>".$arrears_new."<###>".$Ded_otherpmtdeduct."<###>".$Ded_mobcharges."<###>".$Ded_loandeductamt."<###>".$Ded_tiffindeductamt."<###>".$jdate;
     }
     if($oper=="savedetails")
     {
       $empid=$_REQUEST['empid'];
       $status=$_REQUEST['status'];
       $basic=$_REQUEST['basic'];
       $da=$_REQUEST['da'];
       $attenallown=$_REQUEST['attenallown'];
       $prodallown=$_REQUEST['prodallown'];
       $convallown=$_REQUEST['convallown'];
       $spallown=$_REQUEST['spallown'];
       $teaallown=$_REQUEST['teaallown'];
       $medicalallown=$_REQUEST['medicalallown'];
       $otherallown=$_REQUEST['otherallown'];
       $newtotal=$basic+$da+$attenallown+$prodallown+$convallown+$spallown+$teaallown+$medicalallown+$otherallown;

       $checkoldtotal=mysql_query("SELECT (Basic+DA
       	+Attendance_Allowance+Production_Allowance+Conv_Allowance+Special_Allowance+Tea_Allowance+Medical_Allowance+Other_Allowance) as totalamt from db_empsalary_log where emp_id='$empid' ORDER BY modifydate DESC LIMIT 1;");
       $checkoldtotalrow=mysql_fetch_array($checkoldtotal);
       $oldtotal=$checkoldtotalrow['totalamt'];

       $totalincrement=$newtotal-$oldtotal;

       $checkmaxlogno=mysql_query("SELECT max(id) as maxsnolog from db_empsalary_log;");
       $checkmaxlognorow=mysql_fetch_array($checkmaxlogno);
       $maxsnolog=$checkmaxlognorow['maxsnolog']+1;
       
       $currdate=date('Y-m-d');


       //echo("update db_monthlywage set basic='$basic',da='$da',Add_AttenAllowance='$attenallown',Add_ProdAllowance='$prodallown',Add_ConvAllowance='$convallown',Add_SpAllowance='$spallown',Add_TeaAllowance='$teaallown',Add_MedAllowance='$medicalallown',Add_OtherAllowance='$otherallown' where id='$empid' and month1='$monthsql'\n");
       $sql6=mysql_query("update db_monthlywage set basic='$basic',da='$da',Add_AttenAllowance='$attenallown',Add_ProdAllowance='$prodallown',Add_ConvAllowance='$convallown',Add_SpAllowance='$spallown',Add_TeaAllowance='$teaallown',Add_MedAllowance='$medicalallown',Add_OtherAllowance='$otherallown' where id='$empid' and month1='$monthsql'");
       //echo("insert into db_empsalary_log (id,emp_id,Name,Designation,Department,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,modifydate)select '$maxsnolog',id,Name,Designation,TimeSheet,CompanyName,BranchName,JoinDate,'$basic','$da','$attenallown','$prodallown','$convallown','$spallown','$teaallown','$medicalallown','$otherallown','$currdate' from db_employeemaster where companyname='$company_name' and id='$empid'\n");
       $sql7=mysql_query("insert into db_empsalary_log (id,emp_id,Name,Designation,Department,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,totalincrement,modifydate,hra)select '$maxsnolog',id,Name,Designation,TimeSheet,CompanyName,BranchName,JoinDate,'$basic','$da','$attenallown','$prodallown','$convallown','$spallown','$teaallown','$medicalallown','$otherallown','$totalincrement','$currdate','$spallown' from db_employeemaster where companyname='$company_name' and id='$empid'");
       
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
  if($oper=='salaryhistory')
  {
    $empid=$_REQUEST['empid'];
    $status=$_REQUEST['status'];

    $salsql=mysql_query("SELECT * from db_empsalary_log where emp_id='$empid' order by modifydate desc;");
    $salsqlcheck=mysql_num_rows($salsql);
    if($salsqlcheck>0)
    { 
      $i=0;
      while($salsqlrow=mysql_fetch_array($salsql))
      {
        $i++;
        $empname=$salsqlrow['Name'];
        $joindate=$salsqlrow['JoinDate'];
        $basicsal=$salsqlrow['Basic'];
        $dasal=$salsqlrow['DA'];
        $attallown=$salsqlrow['Attendance_Allowance'];
        $prodallown=$salsqlrow['Production_Allowance'];
        $convallown=$salsqlrow['Conv_Allowance'];
        $famallown=$salsqlrow['Special_Allowance'];
        $teaallown=$salsqlrow['Tea_Allowance'];
        $mediallown=$salsqlrow['Medical_Allowance'];
        $otherallown=$salsqlrow['Other_Allowance'];
        $totalincrement=$salsqlrow['totalincrement'];
        $modifydate=$salsqlrow['modifydate'];
        $hra=$salsqlrow['hra'];

        echo "
          <tr>
              <td style=\"display:none;\" id='empid_$i'> $id</td>
              <td title='sl no.'> $i</td>
              <td title='Name of Employee'> $empname</td>
              <td title='Date of Join'> $joindate</td>
              <td title='Basic'> $basicsal</td>
              <td title='DA'> $dasal</td>
              <td title='Atten. Allown.'> $attallown</td>
              <td title='Prod. Allown.'> $prodallown</td>
              <td title='Conv. Allown.'> $convallown</td>
              <td title='Family Allown.'> $hra</td>
              <td title='Tea. Allown.'> $teaallown</td>
              <td title='Medical. Allown.'> $mediallown</td>
              <td title='Other Allown.'> $otherallown</td>
              <td title='Increment Amt.'> $totalincrement</td>
              <td title='Modify Date'> $modifydate</td>
          </tr>";

      }
    }
    else
    {
      echo "
      <tr>
          <td colspan='14' style=\"text-align: center;\">No Record Found.</td>
      </tr>";
    }
  }
?>