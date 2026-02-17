<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
     //print_r($_SESSION);
      //echo '4 yer 3 month';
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
        function dateDifference($date_1 , $date_2)
        {
          $age_years = date('Y',strtotime($date_1)) - date('Y',strtotime($date_2));
          $age_months = date('m',strtotime($date_1)) - date('m',strtotime($date_2));
          $age_days = date('d',strtotime($date_1)) - date('d',strtotime($date_2));
          if ($age_days<0) {
          $days_in_month = date('t',strtotime($date_1));
          $age_months--;
          $age_days= $days_in_month+$age_days;
          }
          if ($age_months<0) {
          $age_years--;
          $age_months = 12+$age_months;
          }
          $age=$age_years."<-->".$age_months."<-->".$age_days;
          return $age;
        }
       /* function datediffer($t1,$t2)
{
  $ts1 = strtotime(str_replace('/', '-', $t1));
  $ts2 = strtotime(str_replace('/', '-', $t2));
  $diff = abs($ts1 - $ts2) / 3600;
  return $diff;
}*/
     $flag=$_REQUEST['flag'];
     $empid=$_REQUEST['empid'];
     $oper=$_REQUEST['oper'];
     $rem=$_REQUEST['rem'];
     $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
     $row2=mysql_fetch_array($sql2);
     $address = $row2['address'];
     $JoinDate = $row2['JoinDate'];
     ?>

     <?
     if($flag=='empdropdown')
     {
        $q = strtolower($_GET["q"]);
         // echo"$q";
        if($q==' ')
        {
        $q='';
        }
        $q=trim($q);
        $query = mysql_query("select * from db_employeemaster WHERE Name LIKE '$q%' and CompanyName='$company_name' and Status='$user' order by name");
        while($r=mysql_fetch_array($query))
        {
        $sno=$r['Sno'];
        $head=$r['Name'];
        $id=$r['id'];
        echo"$head ---- $id|$id\n";
        }
     }

    else if($flag=='view')
     {
        $sql3=mysql_query("select * from db_employeemaster  where CompanyName='$company_name' and id='$empid' ");
       $num3=mysql_num_rows($sql3);
       if($num3 > 0)
       {     $i=1;
       while($row3=mysql_fetch_array($sql3))
       {

       $branchname=$row3['branchname'];

       $sql2_1=mysql_query("select esi,pf from db_companystandards where branch='$branchname' and companyname='$company_name' and fdate <='$uyear' and tdate >= '$uyear' ");
       $row2_1=mysql_fetch_array($sql2_1);
       $esiname = $row2_1['esi'];
       $pf_per = $row2_1['pf'];
      // $pf_per = 10;


        $JoinDate=$row3['JoinDate'];
        $JoinDate=date('d-m-Y',strtotime($JoinDate));
        $LeftDate=$row3['LeftDate'];
        $LeftDate=date('d-m-Y',strtotime($LeftDate));
        if($LeftDate=='01-01-1970')
        {
          $LeftDate='';
          $Serviceper=dateDifference(date("d-m-Y"),$JoinDate);
          $Serviceper=explode("<-->", $Serviceper);
        }
        else
        {
          $Serviceper=dateDifference($LeftDate,$JoinDate);
          $Serviceper=explode("<-->", $Serviceper);
        }
        $age_years=$Serviceper[0];
        $age_months=$Serviceper[1];
        $age_days=$Serviceper[2];
        $Serviceper1=$age_years." Years, ".$age_months." Months ".$age_days." Days ";
        if($age_years>=4 && $age_months>=3)
        {
          $gratuityremark='Group Gratuity IS Eigilble';
        }
        else
        {
          $gratuityremark='Group Gratuity IS Not Eigilble';
        }
       $BirthDate=$row3['BirthDate'];
       $BirthDate=date('d-m-Y',strtotime($BirthDate));
       $Employee_PFno=$row3['Employee_PFno'];
       $Employee_ESIno=$row3['Employee_ESIno'];
       $OpeningPL=$row3['OpeningPL'];
       $CreditPL=$row3['CreditPL'];
       //$EnjoyedPL=$row3['EnjoyedPL'];
      /* $Basic=$row3['Basic'];
       $DA=$row3['DA'];*/
       $empname=$row3['Name'];
       $gender=$row3['sex'];
       if($gender=='F')
       {
          $empname="Mrs.".$empname;
       }
       else
       {
          $empname="Mr.".$empname;
       }
       $id=$row3['id'];
       $uan=$row3['uan'];
       $Employee_Gratuityno=$row3['Employee_Gratuityno'];
       $Employee_PFno=$row3['Employee_PFno'];
      /* $gratuityremark=$row3['gratuityremark'];
       if($gratuityremark=='' &&  $Employee_Gratuityno!='0')
       {
        $gratuityremark='Group Gratuity IS Eigilble';
       }*/

       $sql212=mysql_query("SELECT * FROM db_empsalary_log WHERE emp_id='$id' AND companyname='$company_name' ORDER BY  modifydate DESC LIMIT 1");
         $row212=mysql_fetch_array($sql212);
         $Basic=$row212["Basic"];
         $DA=$row212["DA"];
         $presalery=$Basic+$DA;

         $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
         $row21=mysql_fetch_array($sql21);
         $EnjoyedPL=$row21['EnjoyedPL'];
          $sql212=mysql_query("SELECT *  FROM  monthlychildattend WHERE id ='$id'  and companyname='$company_name'");
          $row2121=mysql_fetch_array($sql212);
          $pl=0;
          $day=date("d",strtotime($todate));
          for($i=1;$i<=$day;$i++)
          {
          $i=str_pad($i,2,'0',STR_PAD_LEFT);
          if($row2121['D'.$i]=='PL')
          {
          $pl++;
          }
          if($row2121['D'.$i]=='PL/2')
          {
          $pl+=0.5;
          }
          }
          if($pl!=0)
          {
          $EnjoyedPL+=$pl;
          }
        $perday=$presalery/26;
        $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;
        if($BalancePL>0)
        {
          $encash=$perday*$BalancePL;
        }
        else
        {
          $encash=0;
        }
        $encash=number_format($encash,2,'.','');
        $sql_select=mysql_query("select Bonus from db_companystandards where CompanyName='$company_name'");
        $no=mysql_num_rows($sql_select);
        if($no>0)
        {
          $row12=mysql_fetch_array($sql_select);
          $bonus=$row12['Bonus'];
        }
        $yerbonus1=0;
        $yerbonus2=0;
        $yerbonus3=0;
        $yearnum=$year;
        $yearnum--;
        $sql_select=mysql_query("select Bonus from payroll$yearnum.db_companystandards where CompanyName='$company_name'");
        $no=mysql_num_rows($sql_select);
        if($no>0)
        {
          $row12=mysql_fetch_array($sql_select);
          $bonus=$row12['Bonus'];
        }
        for($count=4;$count<=12;$count++)
        {
          $monthinnum=str_pad($count,2,'0', STR_PAD_LEFT);
          
          $sqlmonthwage=mysql_query("SELECT * from payroll$yearnum.db_monthlywage where month1='$monthinnum/$yearnum' and GrossAmt<>0 and CompanyName='$company_name' and id =$id order by BranchName;");
          while($sqlmonthwagerow=mysql_fetch_array($sqlmonthwage))
          {
            $MonthlyWage=$sqlmonthwagerow['MonthlyWage'];
            $Add_Arrears=$sqlmonthwagerow['Add_Arrears'];
            $rates=$Add_Arrears + $MonthlyWage;
            $monthlybonus=round(($rates/100)*$bonus);
            $yerbonus1+=$monthlybonus;
            $monthlybonus=0;
          }
        }
        if($oper!='withremark')
        {
         $sql_select=mysql_query("select remarks from db_emp_set_repo where empid='$empid' and year='$year' order by slno desc limit 1");
          $no=mysql_num_rows($sql_select);
          if($no>0)
          {
            $row12=mysql_fetch_array($sql_select);
            $rem=$row12['remarks'];
          }
        }
        $yearnum++;
        $sql_select=mysql_query("select Bonus from payroll$yearnum.db_companystandards where CompanyName='$company_name'");
        $no=mysql_num_rows($sql_select);
        if($no>0)
        {
          $row12=mysql_fetch_array($sql_select);
          $bonus=$row12['Bonus'];
        }
        for($count=1;$count<=3;$count++)
        {
          $monthinnum=str_pad($count,2,'0', STR_PAD_LEFT);
          $sql_select=mysql_query("select Bonus from payroll$yearnum.db_companystandards where CompanyName='$company_name'");
          $no=mysql_num_rows($sql_select);
          if($no>0)
          {
          $row12=mysql_fetch_array($sql_select);
          $bonus=$row12['Bonus'];
          }
          $sqlmonthwage=mysql_query("SELECT * from payroll$yearnum.db_monthlywage where month1='$monthinnum/$yearnum' and GrossAmt<>0 and CompanyName='$company_name' and id =$id order by BranchName;");
          while($sqlmonthwagerow=mysql_fetch_array($sqlmonthwage))
          {
            $MonthlyWage=$sqlmonthwagerow['MonthlyWage'];
            $Add_Arrears=$sqlmonthwagerow['Add_Arrears'];
            $rates=$Add_Arrears + $MonthlyWage;
            $monthlybonus=round(($rates/100)*$bonus);
            $yerbonus2+=$monthlybonus;
            $monthlybonus=0;
          }
        }
    //$yearnum++;
        for($count=4;$count<=12;$count++)
        {
          $monthinnum=str_pad($count,2,'0', STR_PAD_LEFT);
          $sql_select=mysql_query("select Bonus from payroll$yearnum.db_companystandards where CompanyName='$company_name'");
          $no=mysql_num_rows($sql_select);
          if($no>0)
          {
          $row12=mysql_fetch_array($sql_select);
          $bonus=$row12['Bonus'];
          }
          $sqlmonthwage=mysql_query("SELECT * from payroll$yearnum.db_monthlywage where month1='$monthinnum/$yearnum' and GrossAmt<>0 and CompanyName='$company_name' and id =$id order by BranchName;");
          while($sqlmonthwagerow=mysql_fetch_array($sqlmonthwage))
          {
            $MonthlyWage=$sqlmonthwagerow['MonthlyWage'];
            $Add_Arrears=$sqlmonthwagerow['Add_Arrears'];
            $rates=$Add_Arrears + $MonthlyWage;
            if($rates!=0&&$rates!='')
            {
              $monthlybonus=round(($rates/100)*$bonus);
              $yerbonus3+=$monthlybonus;
            }
            $monthlybonus=0;
          }
        }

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
       $Ded_Advance=$row3['Ded_Advance'];
        if($AdvOpeningBalance==0)
       {
         $q1=mysql_query("select OpeningBalance,Deduction from db_advanceregister WHERE id='$id' and companyname='$company_name'");
         $r1=mysql_fetch_array($q1);
         $AdvOpeningBalance=$r1['OpeningBalance'];
        // $Ded_Advance=$r1['Deduction'];

       }
      /* $Add_AttenAllowance=$row3['Add_AttenAllowance'];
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
       $TotalAllowances=$Add_AttenAllowance+$Add_ProdAllowance+$Add_ConvAllowance+$Add_SpAllowance+$Add_TeaAllowance+$Add_MedAllowance+$Add_OtherAllowance;*/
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

       ?>
       <table cellspacing="0" border="0">
  <colgroup width="227"></colgroup>
  <colgroup width="190"></colgroup>
  <colgroup width="43"></colgroup>
  <colgroup width="306"></colgroup>
  <tr>
    <td colspan=4 height="20" align="center" valign=middle><b><font face="Arial"><?php echo $company_name;?></font></b></td>
    </tr>
  <tr>
    <td colspan=4 height="20" align="center" valign=middle><font face="Arial">Settlement of Account <?php echo $empname?></font></td>
    </tr>
  <tr>
    <td height="19" align="left" valign=bottom><font color="#000000"><br></font></td>
    <td align="left" valign=bottom><font color="#000000"><br></font></td>
    <td align="left" valign=bottom><font color="#000000"><br></font></td>
    <td align="left" valign=bottom><font color="#000000"><br></font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial">Date of Joining</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><?php echo $JoinDate?></font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial">Date of Leaving (Death)</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><?php echo $LeftDate?></font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial">Date of Brith</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><?php echo $BirthDate;?></font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial">P.F. &amp; Group Gratuity No.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="center" valign=middle><b><font face="Arial" size=3>UAN No. <?php echo $uan; ?></font></b></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle ><b><font face="Arial">P.F. <?php echo $Employee_PFno; ?> G.G. No. <?php echo $Employee_Gratuityno; ?></font></b></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><b><font face="Arial" size=4>(<?php echo $gratuityremark;?>)</font></b></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial">Present Salary</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Rs.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><?php echo $presalery; ?> per month </font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial">All. Amount</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Rs.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><?php echo $actTotalAllowances?> per month </font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial">Period of Service</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><b><font face="Arial"><?php echo $Serviceper1; ?></font></b></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial">LEAVE ENCASHMENT (Old Balance)</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Days</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle sdval="0" sdnum="1033;"><font face="Arial"><?php echo $OpeningPL; ?></font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial">Total Leave Encashment Days</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Days</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle sdval="17" sdnum="1033;"><b><font face="Arial"><?php echo $BalancePL;?></font></b></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial">Bonus for the year <?php echo $year-1; ?> - <?php echo $year; ?></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Rs.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle sdval="0" sdnum="1033;0;0.00"><font face="Arial"><?php echo $bonus1=$yerbonus1+$yerbonus2;?></font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial">Bonus for the year <?php echo $year; ?> - <?php echo $year+1; ?></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Rs.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle sdval="8567" sdnum="1033;0;0.00"><font face="Arial"><?php echo $yerbonus3;?></font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">a) GROUP GRATUITY</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Rs.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle sdval="0" sdnum="1033;0;0.00"><font face="Arial">0.00</font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">b) LEAVE ENCASHMENT</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Rs.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle sdval="9055" sdnum="1033;0;0.00"><font face="Arial"><?php echo $encash; ?></font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">c) TOTAL BONUS</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Rs.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle sdval="8567" sdnum="1033;0;0.00"><font face="Arial"><?php echo $yerbonus1+$yerbonus2+$yerbonus3; ?></font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">d) RETRENCHMENT PAYABLE</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Rs.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle sdval="0" sdnum="1033;0;0.00"><font face="Arial">0.00</font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">( One month Salary ) </font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Others Amount Payable</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Rs.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle sdval="0" sdnum="1033;0;0.00"><font face="Arial">0.00</font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Gross Amount</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Rs.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle sdval="17622" sdnum="1033;0;0.00"><font face="Arial"><?php echo $presalery+$actTotalAllowances+$yerbonus+$encash; ?></font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Less Advance Deductioon</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Rs.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle sdval="0" sdnum="1033;0;0.00"><font face="Arial">0.00</font></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><b><font face="Arial">Net Aount Payable/paid</font></b></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial">Rs.</font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle sdval="17622" sdnum="1033;0;0.00"><b><font face="Arial"><?php echo $presalery+$actTotalAllowances+$yerbonus1+$yerbonus2+$yerbonus3+$encash; ?></font></b></td>
  </tr>
  <tr>
    <td colspan="5" style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left"  >Remarks: <?php echo $rem; ?></td>
  </tr>
  <tr>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" height="43" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" align="left" valign=middle><font face="Arial"><br></font></td>
  </tr>
  <tr>
    <td height="43" align="left" valign=middle><font face="Arial">Date:<?php echo $todaydate=date("d-m-Y")?></font></td>
    <td align="left" valign=bottom><font color="#000000"><br></font></td>
    <td align="left" valign=middle><font face="Arial"><br></font></td>
    <td align="center" valign=middle><font face="Arial"><?php echo $company_name; ?></font></td>
  </tr>
  <tr>
    <td height="43" align="left" valign=middle><font face="Arial">Checked by</font></td>
    <td align="left" valign=middle><b><font face="Arial"><br></font></b></td>
    <td align="left" valign=middle><font face="Arial"><br></font></td>
    <td align="left" valign=middle><font face="Arial"><br></font></td>
  </tr>
</table>
<?php
     }
   }
   if($oper=='withremark')
   {
      $JoinDate=date("Y-m-d",strtotime($JoinDate));
      $LeftDate=date("Y-m-d",strtotime($LeftDate));
      $BirthDate=date("Y-m-d",strtotime($BirthDate));
      $todaydate=date("Y-m-d",strtotime($todaydate));
      $query=mysql_query("insert into db_emp_set_repo(empid,JoinDate,LeftDate,BirthDate,uan,Employee_Gratuityno,Employee_PFno,presalery,alallowance,encashold,encashtot,bonus1,bonus2,encashval,remarks,dtransdate,CompanyName,year) values('$empid','$JoinDate','$LeftDate','$BirthDate','$uan','$Employee_Gratuityno','$Employee_PFno','$presalery','$actTotalAllowances','$OpeningPL','$BalancePL','$bonus1','$yerbonus3','$encash','$rem','$todaydate','$company_name','$year');");
   }

 }

?>