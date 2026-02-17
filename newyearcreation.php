<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        include('dbconnection.php');
        include('newyearleave.php');

        leveRag();

        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $newyearfile=$year+1;
        echo "New-Year".$newyearfile;

        $newmonth="01/".$newyearfile;
        $lastmonth="12/".$year;
       // $orinaldb="payroll2014";
        if($_SESSION["status"]=='PMT')
        {
            $orinaldb="payroll2014";
            $olddb="payroll".$year;
        $newdb="payroll".$newyearfile;
        }
        else
        {
           $orinaldb="payroll2014_tmp";
           $olddb="payroll".$year."_tmp";
        $newdb="payroll".$newyearfile."_tmp";
        }


?>

 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    </head>
<?php
   $Month_Name1 = "January";
   $Month_Name2 = "February";
   $Month_Name3 = "March";
   $Month_Name4 = "April";
   $Month_Name5 = "May";
   $Month_Name6 = "June";
   $Month_Name7 = "July";
   $Month_Name8 = "August";
   $Month_Name9 = "September";
   $Month_Name10 = "October";
   $Month_Name11 = "November";
   $Month_Name12 = "December";
//echo"select * from $orinaldb.newyearfile where CompanyName='$company_name' and year='$newyearfile'";
  $sql1=mysql_query("select * from $orinaldb.newyearfile where CompanyName='$company_name' and year='$newyearfile'");
  $num1=mysql_num_rows($sql1);
  if($num1 > 0)
  {
    echo "New year is already present for the company."."   ".$company_name;
  }
  else
  {
  // $sql111=mysql_query("Delete from $newdb.db_adjustmentwork ");
   $sql111=mysql_query("Delete from $newdb.db_dailyattendance where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.db_holidaymaster where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.db_individualincometax where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.db_month where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.db_monthlyattendance where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.db_monthlywage where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.db_tdsform1 ");
   $sql111=mysql_query("Delete from $newdb.esisummary where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.finaldata where CompanyName='$company_name'");
   //$sql111=mysql_query("Delete from $newdb.form14 ");
   $sql111=mysql_query("Delete from $newdb.form3a where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.form6a where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.form6areconcillation where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.form7 where Company='$company_name'");
   $sql111=mysql_query("Delete from $newdb.gratuity ");
   $sql111=mysql_query("Delete from $newdb.lastmonthemp ");
   $sql111=mysql_query("Delete from $newdb.log_attn ");
   $sql111=mysql_query("Delete from $newdb.login ");
   $sql111=mysql_query("Delete from $newdb.monthlychildattend where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.newyearfile where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.ot_ltreport where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.pfsummary where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.pfsummary1 where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.proftaxstatement where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.taxtopay ");
   $sql111=mysql_query("Delete from $newdb.temp_proftaxmaster ");
   $sql111=mysql_query("Delete from $newdb.tempadvanceregister where CompanyName='$company_name'");
   $sql111=mysql_query("Delete from $newdb.timeinoutdetails ");

   /*echo"insert into $newdb.db_monthlywage(id,name1,BranchName,CompanyName,month1,DaysInMonth,STAFF_WORKER,basic,da,monthlywage,Add_Arrears,Add_AttenAllowance
                        ,Add_ProdAllowance,Add_ConvAllowance,Add_SpAllowance,Add_TeaAllowance,Add_MedAllowance,Add_OtherAllowance,AdvOpeningBalance,ded_advance
                        ,ded_other,ded_lic,pf,ESI,ded_rdamount,Ded_TDS,ProfTax,TotalAdditions,TotalDeductions,OTWorkedHrs,OTAmount,LTDoubleHrs,LTDoubleAmt,LTSingleHrs,LTSingleAmt
                        ,GrossAmt,NetPayment,Balance_PL,Balance_ML,Balance_CL,Present,Absent,leave1,Weeklyoff,Holiday)
                        select  id,name1,BranchName,CompanyName,'$newmonth',0,STAFF_WORKER,basic,da,0,0,Add_AttenAllowance
                        ,Add_ProdAllowance,Add_ConvAllowance,Add_SpAllowance,Add_TeaAllowance,Add_MedAllowance,Add_OtherAllowance,AdvOpeningBalance,ded_advance
                        ,ded_other,ded_lic,0,0,ded_rdamount,Ded_TDS,0,TotalAdditions,TotalDeductions,0,0,0,0,0,0
                        ,0,0,Balance_PL,Balance_ML,Balance_CL,0,0,0,0,0 from  $olddb.db_monthlywage where month1='$lastmonth'";  */

   $sql111=mysql_query("insert into $newdb.db_monthlywage(id,name1,BranchName,CompanyName,month1,DaysInMonth,STAFF_WORKER,basic,da,monthlywage,Add_Arrears,Add_AttenAllowance
                        ,Add_ProdAllowance,Add_ConvAllowance,Add_SpAllowance,Add_TeaAllowance,Add_MedAllowance,Add_OtherAllowance,AdvOpeningBalance,ded_advance
                        ,ded_other,ded_lic,pf,ESI,ded_rdamount,Ded_TDS,ProfTax,TotalAdditions,TotalDeductions,OTWorkedHrs,OTAmount,LTDoubleHrs,LTDoubleAmt,LTSingleHrs,LTSingleAmt
                        ,GrossAmt,NetPayment,Balance_PL,Balance_ML,Balance_CL,Present,Absent,leave1,Weeklyoff,Holiday)
                        select  id,name1,BranchName,CompanyName,'$newmonth',0,STAFF_WORKER,basic,da,0,0,Add_AttenAllowance
                        ,Add_ProdAllowance,Add_ConvAllowance,Add_SpAllowance,Add_TeaAllowance,Add_MedAllowance,Add_OtherAllowance,AdvOpeningBalance,ded_advance
                        ,ded_other,ded_lic,0,0,ded_rdamount,Ded_TDS,0,TotalAdditions,TotalDeductions,0,0,0,0,0,0
                        ,0,0,Balance_PL,Balance_ML,Balance_CL,0,0,0,0,0 from  $olddb.db_monthlywage where month1='$lastmonth'");

   $sql111=mysql_query("insert into $newdb.db_month values(1,'$Month_Name1',1,'$company_name')");
   $sql111=mysql_query("update $newdb.db_employeemaster set EnjoyedPL=0,EnjoyedML=0,EnjoyedCL=0 where companyname='$company_name'");
     // echo"select * from $newdb.db_employeemaster where   CompanyName='$company_name'";
      $sql1=mysql_query("select * from $newdb.db_employeemaster where   CompanyName='$company_name'");
     //echo("select * from $newdb.db_employeemaster where   CompanyName='$company_name'");
      $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
        while($row1=mysql_fetch_array($sql1))
        {
           $sqladv=mysql_query("update $newdb.db_employeemaster set OpeningPL=(select OpeningPL+CreditPL-(PL1+PL2+PL3+PL4+PL5+PL6+PL7+PL8+PL9+PL10+PL11+PL12) from $olddb.form14 where  id='$row1[id]' ) where companyname='$company_name' and id='$row1[id]'");
           $sqladv=mysql_query("update $newdb.db_employeemaster set OpeningPL=0 where companyname='$company_name' and OpeningPL<0 and id='$row1[id]'");
           //echo"update $newdb.db_employeemaster set CreditPL=(select Credit_ToNExtYear from $newdb.form14 where  id='$row1[id]' ) where companyname='$company_name'  and id='$row1[id]'";
           $sqladv=mysql_query("update $newdb.db_employeemaster set CreditPL=(select Credit_ToNExtYear from $olddb.form14 where  id='$row1[id]' ) where companyname='$company_name'  and id='$row1[id]'");
           $sqladv=mysql_query("update $newdb.db_employeemaster set BalancePL=OpeningPL+CreditPL where companyname='$company_name'  and id='$row1[id]'");



           $sqladv=mysql_query("update $newdb.db_employeemaster set OpeningCL=(select Open_CL+Credit_CL-(CL1+CL2+CL3+CL4+CL5+CL6+CL7+CL8+CL9+CL10+CL11+CL12) from $olddb.form14 where  id='$row1[id]' ) where companyname='$company_name' and id='$row1[id]'");
         // echo("update $newdb.db_employeemaster set OpeningCL=(select Open_CL+Credit_CL-(CL1+CL2+CL3+CL4+CL5+CL6+CL7+CL8+CL9+CL10+CL11+CL12) from $olddb.form14 where  id='$row1[id]' ) where companyname='$company_name' and id='$row1[id]'")."<br>";
           $sqladv=mysql_query("update $newdb.db_employeemaster set OpeningCL=0 where companyname='$company_name' and OpeninCL<0 and id='$row1[id]'");
         // echo("update $newdb.db_employeemaster set OpeningCL=0 where companyname='$company_name' and OpeninCL<0 and id='$row1[id]'")."<br>";
           //echo"update $newdb.db_employeemaster set CreditCL=(select Credit_ToNExtYear from $newdb.form14 where  id='$row1[id]' ) where companyname='$company_name'  and id='$row1[id]'";
           $sqladv=mysql_query("update $newdb.db_employeemaster set CreditCL=(select Credit_CL_TonYear from $olddb.form14 where  id='$row1[id]' ) where companyname='$company_name'  and id='$row1[id]'");
          //echo("update $newdb.db_employeemaster set CreditCL=(select Credit_CL_TonYear from $olddb.form14 where  id='$row1[id]' ) where companyname='$company_name'  and id='$row1[id]'");
           $sqladv=mysql_query("update $newdb.db_employeemaster set BalanceCL=OpeningCL+CreditCL where companyname='$company_name'  and id='$row1[id]'");

        }
      }

      $sql1=mysql_query("select * from $newdb.db_AdvanceRegister where CompanyName='$company_name'");
      $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
        while($row1=mysql_fetch_array($sql1))
        {
           $sqladv=mysql_query("update $newdb.db_advanceregister set OpeningBalance=OpeningBalance-deduction where companyname='$company_name' and id='$row1[id]'");

        }
      }

$sql111=mysql_query("insert into $orinaldb.newyearfile values('$newyearfile','$company_name')");
echo "New year is created for the company."."   ".$company_name;
}

?>
