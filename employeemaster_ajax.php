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
     if($oper=="toprecord")
     {   //echo "select * from  db_employeemaster where companyname='$company_name' and Status='$user' order by id limit 1";
       $sql1=mysql_query("select * from  db_employeemaster where companyname='$company_name' and Status='$user' order by id limit 1");
       $row1=mysql_fetch_array($sql1);
       $sno=$row1['sno'];
       $Status=$row1['Status'];
       $id=$row1['id'];
       $Allow_ESI_aft_slab=$row1['Allow_ESI_aft_slab'];
       //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE


       $Name=$row1['Name'];
       $Father_Husband_Name=$row1['Father_Husband_Name'];
       $Nominee_Relation=$row1['Nominee_Relation'];
       $NomineeName=$row1['NomineeName'];
       $Nominee_BirthDate1=$row1['Nominee_BirthDate'];
       $Address=$row1['Address'];
       $Sex=$row1['Sex'];
       $City=$row1['City'];
       $State=$row1['State'];
       $PhoneNo=$row1['PhoneNo'];
       $Qualification=$row1['Qualification'];
       $Basic=$row1['Basic'];
       $DA=$row1['DA'];
       $WeeklyOff=$row1['WeeklyOff'];
       $Designation=$row1['Designation'];
       $Category=$row1['Category'];
       $Group=$row1['Group1'];
       $BirthDate1=$row1['BirthDate'];
       $JoinDate1=$row1['JoinDate'];
       $LeftDate1=$row1['LeftDate'];
       if($LeftDate1=='1970-01-01')
       {
         $LeftDate="";
       }
       else
       {
       $LeftDate=date('Y-m-d',strtotime($LeftDate1));
       }
        if($LeftDate=='1970-01-01')
       {
         $LeftDate="";
       }

       $Employee_PFno=$row1['Employee_PFno'];
       $pf_deduct=$row1['pf_deduct'];
       $Employee_ESIno=$row1['Employee_ESIno'];
       $Employee_Gratuityno=$row1['Employee_Gratuityno'];
       $BankName=$row1['BankName'];
       $Bank_AccountNo=$row1['Bank_AccountNo'];
       $BranchName=$row1['BranchName'];
       $CompanyName=$row1['CompanyName'];
       $TimeSheet=$row1['TimeSheet'];
       $OpeningPL=$row1['OpeningPL'];
       $OpeningML=$row1['OpeningML'];
       $OpeningCL=$row1['OpeningCL'];
       $CreditPL=$row1['CreditPL'];
       $CreditML=$row1['CreditML'];
       $CreditCL=$row1['CreditCL'];

       $EnjoyedML=$row1['EnjoyedML'];
      // $EnjoyedCL=$row1['EnjoyedCL'];

       //$BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;


       $BalanceML=$row1['BalanceML'];
      // $BalanceCL=$row1['BalanceCL'];
        $sql21=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];

       //CODE FOR LEAVE
       //echo " $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;  <br/>";
        $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

         $sql212=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row212=mysql_fetch_array($sql212);
       $EnjoyedCL=$row212['EnjoyedCL'];
        $BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;


         $sql2121=mysql_query("SELECT SUM(VL_leave) as EnjoyedVL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row2121=mysql_fetch_array($sql2121);
       $EnjoyedVL=$row2121['EnjoyedVL'];
        $BalanceML=$OpeningML + $CreditML - $EnjoyedVL;

       $EmpLeft=$row1['EmpLeft'];
       $ESI_Exemption=$row1['ESI_Exemption'];
       $Attendence_Type=$row1['Attendence_Type'];
       $Staff_Worker=$row1['Staff_Worker'];
       $Attendance_Allowance=$row1['Attendance_Allowance'];
       $Production_Allowance=$row1['Production_Allowance'];
       $Conv_Allowance=$row1['Conv_Allowance'];
       $Special_Allowance=$row1['Special_Allowance'];
       $Tea_Allowance=$row1['Tea_Allowance'];
       $Medical_Allowance=$row1['Medical_Allowance'];
       $Other_Allowance=$row1['Other_Allowance'];
       $totalallowance=$Attendance_Allowance + $Production_Allowance + $Conv_Allowance + $Special_Allowance + $Tea_Allowance + $Medical_Allowance + $Other_Allowance;
       $PFExempt=$row1['PFExempt'];
       //$GNO=$row1['GNO'];
       $GNO=$row1['Employee_Gratuityno'];
       $Dispensary=$row1['Dispensary'];
       $leftdt=$row1['leftdt'];

       $uan=$row1['uan'];
       $aadhar=$row1['aadhar'];

       $bankbranch=$row1['bankbranch'];
       $ifsccode=$row1['ifsccode'];
       $panno=$row1['panno'];

       if($BirthDate1=='1970-01-01')
       {
         $BirthDate="";
       }
       else
       {
       $BirthDate=date('Y-m-d',strtotime($BirthDate1));
       }
       if($Nominee_BirthDate1=='1970-01-01')
       {
         $Nominee_BirthDate="";
       }
       else
       {
       $Nominee_BirthDate=date('Y-m-d',strtotime($Nominee_BirthDate1));
       }
       if($JoinDate1=='1970-01-01')
       {
         $JoinDate="";
       }
       else
       {
       $JoinDate=date('Y-m-d',strtotime($JoinDate1));
       }

       echo $Status."<###>".$BranchName."<###>".$id."<###>".$TimeSheet."<###>".$Name."<###>".$Address."<###>".$Attendence_Type."<###>".$Sex."<###>".$Staff_Worker."<###>".$City."<###>".$State."<###>".$PhoneNo."<###>".$Qualification;
       echo "<###>".$Basic."<###>".$DA."<###>".$WeeklyOff."<###>".$Designation."<###>".$Category."<###>".$Group."<###>".$OpeningPL."<###>".$OpeningML."<###>".$OpeningCL."<###>".$CreditPL."<###>".$CreditML."<###>".$CreditCL;
       echo "<###>".$EnjoyedPL."<###>".$EnjoyedML."<###>".$EnjoyedCL."<###>".$BalancePL."<###>".$BalanceML."<###>".$BalanceCL."<###>".$BirthDate."<###>".$LeftDate."<###>".$Father_Husband_Name."<###>".$Nominee_Relation."<###>".$Nominee_BirthDate."<###>".$Employee_PFno;
       echo "<###>".$Employee_ESIno."<###>".$GNO."<###>".$Dispensary."<###>".$BankName."<###>".$Bank_AccountNo."<###>".$JoinDate."<###>".$Attendance_Allowance."<###>".$Production_Allowance."<###>".$Conv_Allowance."<###>".$Special_Allowance."<###>".$Tea_Allowance."<###>".$Medical_Allowance."<###>".$Other_Allowance."<###>".$totalallowance."<###>".$NomineeName."<###>".$uan."<###>".$aadhar."<###>".$bankbranch."<###>".$ifsccode."<###>".$Allow_ESI_aft_slab."<###>".$ESI_Exemption."<###>".$panno."<###>".$pf_deduct;

}
     if($oper=="nextrecord")
     {
       $employee_id=$_REQUEST['employee_id'];
       $set=0;
       //echo "SELECT * FROM  db_employeemaster WHERE id = (select min(id) from db_employeemaster where id > '$employee_id' and companyname='$company_name') and companyname='$company_name' and Status='$user'";
       $sql2=mysql_query("SELECT * FROM  db_employeemaster WHERE id = (select min(id) from db_employeemaster where id > '$employee_id' and companyname='$company_name') and companyname='$company_name' and Status='$user'");
       //$sql2=mysql_query("SELECT * FROM  db_employeemaster WHERE id = (select min(id) from db_employeemaster where id > '$employee_id')");
       $num2=mysql_num_rows($sql2);
       if($num2!="0")
       {
       $row2=mysql_fetch_array($sql2);
       $sno=$row2['sno'];
       $Status=$row2['Status'];
       $id=$row2['id'];
       $Allow_ESI_aft_slab=$row2['Allow_ESI_aft_slab'];

       //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE

       $Name=$row2['Name'];
       $Father_Husband_Name=$row2['Father_Husband_Name'];
       $Nominee_Relation=$row2['Nominee_Relation'];
       $NomineeName=$row2['NomineeName'];
       $Nominee_BirthDate1=$row2['Nominee_BirthDate'];
       $Address=$row2['Address'];
       $Sex=$row2['Sex'];
       $City=$row2['City'];
       $State=$row2['State'];
       $PhoneNo=$row2['PhoneNo'];
       $Qualification=$row2['Qualification'];
       $Basic=$row2['Basic'];
       $DA=$row2['DA'];
       $WeeklyOff=$row2['WeeklyOff'];
       $Designation=$row2['Designation'];
       $pf_deduct=$row2['pf_deduct'];
       $Category=$row2['Category'];
       $Group=$row2['Group1'];
       $BirthDate1=$row2['BirthDate'];
       $JoinDate1=$row2['JoinDate'];
       $LeftDate1=$row2['Leftdt'];

       $uan=$row2['uan'];
       $aadhar=$row2['aadhar'];

        $bankbranch=$row2['bankbranch'];
       $ifsccode=$row2['ifsccode'];
       $panno=$row2['panno'];

      $LeftDate1=$row2['LeftDate'];
       if($LeftDate1=='1970-01-01')
       {
         $LeftDate="";
       }
       else
       {
       $LeftDate=date('Y-m-d',strtotime($LeftDate1));
       }
        if($LeftDate=='1970-01-01')
       {
         $LeftDate="";
       }

       $Employee_PFno=$row2['Employee_PFno'];
       $Employee_ESIno=$row2['Employee_ESIno'];
       $Employee_Gratuityno=$row2['Employee_Gratuityno'];
       $BankName=$row2['BankName'];
       $Bank_AccountNo=$row2['Bank_AccountNo'];
       $BranchName=$row2['BranchName'];
       $CompanyName=$row2['CompanyName'];
       $TimeSheet=$row2['TimeSheet'];
       $OpeningPL=$row2['OpeningPL'];
       $OpeningML=$row2['OpeningML'];
       $OpeningCL=$row2['OpeningCL'];
       $CreditPL=$row2['CreditPL'];
       $CreditML=$row2['CreditML'];
       $CreditCL=$row2['CreditCL'];

       $EnjoyedML=$row2['EnjoyedML'];
       //$EnjoyedCL=$row2['EnjoyedCL'];

      // $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

       $BalanceML=$OpeningML + $CreditML - $EnjoyedML;
       //$BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;

       //$BalancePL=$row2['BalancePL'];
       $BalanceML=$row2['BalanceML'];
       //$BalanceCL=$row2['BalanceCL'];

        $sql21=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];

       //CODE FOR LEAVE
       //echo " $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;  <br/>";
        $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

         $sql212=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row212=mysql_fetch_array($sql212);
       $EnjoyedCL=$row212['EnjoyedCL'];
        $BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;

         $sql2121=mysql_query("SELECT SUM(VL_leave) as EnjoyedVL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row2121=mysql_fetch_array($sql2121);
       $EnjoyedVL=$row2121['EnjoyedVL'];
        $BalanceML=$OpeningML + $CreditML - $EnjoyedVL;

       $EmpLeft=$row2['EmpLeft'];
       $ESI_Exemption=$row2['ESI_Exemption'];
       $Attendence_Type=$row2['Attendence_Type'];
       $Staff_Worker=$row2['Staff_Worker'];
       $Attendance_Allowance=$row2['Attendance_Allowance'];
       $Production_Allowance=$row2['Production_Allowance'];
       $Conv_Allowance=$row2['Conv_Allowance'];
       $Special_Allowance=$row2['Special_Allowance'];
       $Tea_Allowance=$row2['Tea_Allowance'];
       $Medical_Allowance=$row2['Medical_Allowance'];
       $Other_Allowance=$row2['Other_Allowance'];
       $totalallowance=$Attendance_Allowance + $Production_Allowance + $Conv_Allowance + $Special_Allowance + $Tea_Allowance + $Medical_Allowance + $Other_Allowance;
       $PFExempt=$row2['PFExempt'];
       //$GNO=$row2['GNO'];
       $GNO=$row2['Employee_Gratuityno'];
       $Dispensary=$row2['Dispensary'];
       $leftdt=$row2['leftdt'];
       if($BirthDate1=='1970-01-01')
       {
         $BirthDate="";
       }
       else
       {
       $BirthDate=date('Y-m-d',strtotime($BirthDate1));
       }
       if($Nominee_BirthDate1=='1970-01-01')
       {
         $Nominee_BirthDate="";
       }
       else
       {
       $Nominee_BirthDate=date('Y-m-d',strtotime($Nominee_BirthDate1));
       }
       if($JoinDate1=='1970-01-01')
       {
         $JoinDate="";
       }
       else
       {
       $JoinDate=date('Y-m-d',strtotime($JoinDate1));
       }
       }


       echo $Status."<###>".$BranchName."<###>".$id."<###>".$TimeSheet."<###>".$Name."<###>".$Address."<###>".$Attendence_Type."<###>".$Sex."<###>".$Staff_Worker."<###>".$City."<###>".$State."<###>".$PhoneNo."<###>".$Qualification;
       echo "<###>".$Basic."<###>".$DA."<###>".$WeeklyOff."<###>".$Designation."<###>".$Category."<###>".$Group."<###>".$OpeningPL."<###>".$OpeningML."<###>".$OpeningCL."<###>".$CreditPL."<###>".$CreditML."<###>".$CreditCL;
       echo "<###>".$EnjoyedPL."<###>".$EnjoyedML."<###>".$EnjoyedCL."<###>".$BalancePL."<###>".$BalanceML."<###>".$BalanceCL."<###>".$BirthDate."<###>".$LeftDate."<###>".$Father_Husband_Name."<###>".$Nominee_Relation."<###>".$Nominee_BirthDate."<###>".$Employee_PFno;
       echo "<###>".$Employee_ESIno."<###>".$GNO."<###>".$Dispensary."<###>".$BankName."<###>".$Bank_AccountNo."<###>".$JoinDate."<###>".$Attendance_Allowance."<###>".$Production_Allowance."<###>".$Conv_Allowance."<###>".$Special_Allowance."<###>".$Tea_Allowance."<###>".$Medical_Allowance."<###>".$Other_Allowance."<###>".$num2."<###>".$NomineeName."<###>".$totalallowance."<###>".$uan."<###>".$aadhar."<###>".$bankbranch."<###>".$ifsccode."<###>".$Allow_ESI_aft_slab."<###>".$ESI_Exemption."<###>".$panno."<###>".$pf_deduct;



     }
     if($oper=="previousrecord")
     {
       $employee_id=$_REQUEST['employee_id'];
       //echo "SELECT * FROM  db_employeemaster WHERE id < '$employee_id' ORDER BY id LIMIT 1";
       $sql3=mysql_query("SELECT * FROM  db_employeemaster WHERE id =(select max(id) from db_employeemaster where id < '$employee_id' and companyname='$company_name') and companyname='$company_name' and Status='$user'");
       $num3=mysql_num_rows($sql3);
       if($num3!="0")
       {
       $row3=mysql_fetch_array($sql3);
       $sno=$row3['sno'];
       $Status=$row3['Status'];
       $id=$row3['id'];
       $Allow_ESI_aft_slab=$row3['Allow_ESI_aft_slab'];

         //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE

       $Name=$row3['Name'];
       $Father_Husband_Name=$row3['Father_Husband_Name'];
       $Nominee_Relation=$row3['Nominee_Relation'];
       $NomineeName=$row3['NomineeName'];
       $Nominee_BirthDate1=$row3['Nominee_BirthDate'];
       $Address=$row3['Address'];
       $Sex=$row3['Sex'];
       $City=$row3['City'];
       $State=$row3['State'];
       $PhoneNo=$row3['PhoneNo'];
       $Qualification=$row3['Qualification'];
       $Basic=$row3['Basic'];
       $DA=$row3['DA'];
       $WeeklyOff=$row3['WeeklyOff'];
       $Designation=$row3['Designation'];
       $Category=$row3['Category'];
       $Group=$row3['Group1'];
       $BirthDate1=$row3['BirthDate'];
       $JoinDate1=$row3['JoinDate'];
       $LeftDate1=$row3['LeftDate'];
       if($LeftDate1=='1970-01-01')
       {
         $LeftDate="";
       }
       else
       {
       $LeftDate=date('Y-m-d',strtotime($LeftDate1));
       }
         if($LeftDate=='1970-01-01')
       {
         $LeftDate="";
       }

       $Employee_PFno=$row3['Employee_PFno'];
       $Employee_ESIno=$row3['Employee_ESIno'];
       $Employee_Gratuityno=$row3['Employee_Gratuityno'];
       $BankName=$row3['BankName'];
       $pf_deduct=$row3['pf_deduct'];
       $Bank_AccountNo=$row3['Bank_AccountNo'];
       $BranchName=$row3['BranchName'];
       $CompanyName=$row3['CompanyName'];
       $TimeSheet=$row3['TimeSheet'];
       $OpeningPL=$row3['OpeningPL'];
       $OpeningML=$row3['OpeningML'];
       $OpeningCL=$row3['OpeningCL'];
       $CreditPL=$row3['CreditPL'];
       $CreditML=$row3['CreditML'];
       $CreditCL=$row3['CreditCL'];

       $EnjoyedML=$row3['EnjoyedML'];
       //$EnjoyedCL=$row3['EnjoyedCL'];

      // $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

       $BalanceML=$OpeningML + $CreditML - $EnjoyedML;
       //$BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;

        $sql21=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];

       //CODE FOR LEAVE
       //echo " $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;  <br/>";
        $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

         $sql212=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row212=mysql_fetch_array($sql212);
       $EnjoyedCL=$row212['EnjoyedCL'];
        $BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;

         $sql2121=mysql_query("SELECT SUM(VL_leave) as EnjoyedVL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row2121=mysql_fetch_array($sql2121);
       $EnjoyedVL=$row2121['EnjoyedVL'];
        $BalanceML=$OpeningML + $CreditML - $EnjoyedVL;

       $EmpLeft=$row3['EmpLeft'];
       $ESI_Exemption=$row3['ESI_Exemption'];
       $Attendence_Type=$row3['Attendence_Type'];
       $Staff_Worker=$row3['Staff_Worker'];
       $Attendance_Allowance=$row3['Attendance_Allowance'];
       $Production_Allowance=$row3['Production_Allowance'];
       $Conv_Allowance=$row3['Conv_Allowance'];
       $Special_Allowance=$row3['Special_Allowance'];
       $Tea_Allowance=$row3['Tea_Allowance'];
       $Medical_Allowance=$row3['Medical_Allowance'];
       $Other_Allowance=$row3['Other_Allowance'];
        $totalallowance=$Attendance_Allowance + $Production_Allowance + $Conv_Allowance + $Special_Allowance + $Tea_Allowance + $Medical_Allowance + $Other_Allowance;
       $PFExempt=$row3['PFExempt'];
       //$GNO=$row3['GNO'];
       $GNO=$row3['Employee_Gratuityno'];
       $Dispensary=$row3['Dispensary'];
       $leftdt=$row3['leftdt'];

       $uan=$row3['uan'];
       $aadhar=$row3['aadhar'];

       $bankbranch=$row3['bankbranch'];
       $ifsccode=$row3['ifsccode'];
       $panno=$row3['panno'];

       if($BirthDate1=='1970-01-01')
       {
         $BirthDate="";
       }
       else
       {
       $BirthDate=date('Y-m-d',strtotime($BirthDate1));
       }
       if($Nominee_BirthDate1=='1970-01-01')
       {
         $Nominee_BirthDate="";
       }
       else
       {
       $Nominee_BirthDate=date('Y-m-d',strtotime($Nominee_BirthDate1));
       }
       if($JoinDate1=='1970-01-01')
       {
         $JoinDate="";
       }
       else
       {
       $JoinDate=date('Y-m-d',strtotime($JoinDate1));
       }
       }

       echo $Status."<###>".$BranchName."<###>".$id."<###>".$TimeSheet."<###>".$Name."<###>".$Address."<###>".$Attendence_Type."<###>".$Sex."<###>".$Staff_Worker."<###>".$City."<###>".$State."<###>".$PhoneNo."<###>".$Qualification;
       echo "<###>".$Basic."<###>".$DA."<###>".$WeeklyOff."<###>".$Designation."<###>".$Category."<###>".$Group."<###>".$OpeningPL."<###>".$OpeningML."<###>".$OpeningCL."<###>".$CreditPL."<###>".$CreditML."<###>".$CreditCL;
       echo "<###>".$EnjoyedPL."<###>".$EnjoyedML."<###>".$EnjoyedCL."<###>".$BalancePL."<###>".$BalanceML."<###>".$BalanceCL."<###>".$BirthDate."<###>".$LeftDate."<###>".$Father_Husband_Name."<###>".$Nominee_Relation."<###>".$Nominee_BirthDate."<###>".$Employee_PFno;
       echo "<###>".$Employee_ESIno."<###>".$GNO."<###>".$Dispensary."<###>".$BankName."<###>".$Bank_AccountNo."<###>".$JoinDate."<###>".$Attendance_Allowance."<###>".$Production_Allowance."<###>".$Conv_Allowance."<###>".$Special_Allowance."<###>".$Tea_Allowance."<###>".$Medical_Allowance."<###>".$Other_Allowance."<###>".$num3."<###>".$totalallowance."<###>".$NomineeName."<###>".$uan."<###>".$aadhar."<###>".$bankbranch."<###>".$ifsccode."<###>".$Allow_ESI_aft_slab."<###>".$ESI_Exemption."<###>".$panno."<###>".$pf_deduct; 
       //".$NomineeName."<###>".$totalallowance;
     }

     if($oper=="bottomrecord")
     {
       $sql1=mysql_query("select * from  db_employeemaster where companyname='$company_name' and Status='$user' order by id DESC limit 1");
       $row4=mysql_fetch_array($sql1);
       $sno=$row4['sno'];
       $Status=$row4['Status'];
       $id=$row4['id'];
       $Allow_ESI_aft_slab=$row4['Allow_ESI_aft_slab'];

       //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE

       $Name=$row4['Name'];
       $Father_Husband_Name=$row4['Father_Husband_Name'];
       $Nominee_Relation=$row4['Nominee_Relation'];
       $NomineeName=$row4['NomineeName'];
       $Nominee_BirthDate1=$row4['Nominee_BirthDate'];
       $Address=$row4['Address'];
       $Sex=$row4['Sex'];
       $City=$row4['City'];
       $State=$row4['State'];
       $PhoneNo=$row4['PhoneNo'];
       $Qualification=$row4['Qualification'];
       $Basic=$row4['Basic'];
       $DA=$row4['DA'];
       $WeeklyOff=$row4['WeeklyOff'];
       $Designation=$row4['Designation'];
       $Category=$row4['Category'];
       $Group=$row4['Group1'];
       $BirthDate1=$row4['BirthDate'];
       $JoinDate1=$row4['JoinDate'];
       $LeftDate1=$row4['LeftDate'];
       if($LeftDate1=='1970-01-01')
       {
         $LeftDate="";
       }
       else
       {
         $LeftDate=date('Y-m-d',strtotime($LeftDate1));
       }
       if($LeftDate=='1970-01-01')
       {
         $LeftDate="";
       }
          if($LeftDate=='1970-01-01')
       {
         $LeftDate="";
       }

       $Employee_PFno=$row4['Employee_PFno'];
       $Employee_ESIno=$row4['Employee_ESIno'];
       $Employee_Gratuityno=$row4['Employee_Gratuityno'];
       $BankName=$row4['BankName'];
       $Bank_AccountNo=$row4['Bank_AccountNo'];
       $BranchName=$row4['BranchName'];
       $CompanyName=$row4['CompanyName'];
       $pf_deduct=$row4['pf_deduct'];
       $TimeSheet=$row4['TimeSheet'];
       $OpeningPL=$row4['OpeningPL'];
       $OpeningML=$row4['OpeningML'];
       $OpeningCL=$row4['OpeningCL'];
       $CreditPL=$row4['CreditPL'];
       $CreditML=$row4['CreditML'];
       $CreditCL=$row4['CreditCL'];

       $EnjoyedML=$row4['EnjoyedML'];
       //$EnjoyedCL=$row4['EnjoyedCL'];
      // $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

       $BalanceML=$OpeningML + $CreditML - $EnjoyedML;
       //$BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;
       //$BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;

        $sql21=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];

       //CODE FOR LEAVE
       //echo " $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;  <br/>";
        $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

         $sql212=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row212=mysql_fetch_array($sql212);
       $EnjoyedCL=$row212['EnjoyedCL'];
        $BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;

         $sql2121=mysql_query("SELECT SUM(VL_leave) as EnjoyedVL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row2121=mysql_fetch_array($sql2121);
       $EnjoyedVL=$row2121['EnjoyedVL'];
        $BalanceML=$OpeningML + $CreditML - $EnjoyedVL;
       $EmpLeft=$row4['EmpLeft'];
       $ESI_Exemption=$row4['ESI_Exemption'];
       $Attendence_Type=$row4['Attendence_Type'];
       $Staff_Worker=$row4['Staff_Worker'];
       $Attendance_Allowance=$row4['Attendance_Allowance'];
       $Production_Allowance=$row4['Production_Allowance'];
       $Conv_Allowance=$row4['Conv_Allowance'];
       $Special_Allowance=$row4['Special_Allowance'];
       $Tea_Allowance=$row4['Tea_Allowance'];
       $Medical_Allowance=$row4['Medical_Allowance'];
       $Other_Allowance=$row4['Other_Allowance'];
$totalallowance=$Attendance_Allowance + $Production_Allowance + $Conv_Allowance + $Special_Allowance + $Tea_Allowance + $Medical_Allowance + $Other_Allowance;
       $PFExempt=$row4['PFExempt'];
       //$GNO=$row4['GNO'];
       $GNO=$row4['Employee_Gratuityno'];
       $Dispensary=$row4['Dispensary'];
       $leftdt=$row4['leftdt'];

       $uan=$row4['uan'];
       $aadhar=$row4['aadhar'];

       $bankbranch=$row4['bankbranch'];
       $ifsccode=$row4['ifsccode'];
       $panno=$row4['panno'];

       if($BirthDate1=='1970-01-01')
       {
         $BirthDate="";
       }
       else
       {
       $BirthDate=date('Y-m-d',strtotime($BirthDate1));
       }
       if($Nominee_BirthDate1=='1970-01-01')
       {
         $Nominee_BirthDate="";
       }
       else
       {
       $Nominee_BirthDate=date('Y-m-d',strtotime($Nominee_BirthDate1));
       }
       if($JoinDate1=='1970-01-01')
       {
         $JoinDate="";
       }
       else
       {
       $JoinDate=date('Y-m-d',strtotime($JoinDate1));
       }

       echo $Status."<###>".$BranchName."<###>".$id."<###>".$TimeSheet."<###>".$Name."<###>".$Address."<###>".$Attendence_Type."<###>".$Sex."<###>".$Staff_Worker."<###>".$City."<###>".$State."<###>".$PhoneNo."<###>".$Qualification;
       echo "<###>".$Basic."<###>".$DA."<###>".$WeeklyOff."<###>".$Designation."<###>".$Category."<###>".$Group."<###>".$OpeningPL."<###>".$OpeningML."<###>".$OpeningCL."<###>".$CreditPL."<###>".$CreditML."<###>".$CreditCL;
       echo "<###>".$EnjoyedPL."<###>".$EnjoyedML."<###>".$EnjoyedCL."<###>".$BalancePL."<###>".$BalanceML."<###>".$BalanceCL."<###>".$BirthDate."<###>".$LeftDate."<###>".$Father_Husband_Name."<###>".$Nominee_Relation."<###>".$Nominee_BirthDate."<###>".$Employee_PFno;
       echo "<###>".$Employee_ESIno."<###>".$GNO."<###>".$Dispensary."<###>".$BankName."<###>".$Bank_AccountNo."<###>".$JoinDate."<###>".$Attendance_Allowance."<###>".$Production_Allowance."<###>".$Conv_Allowance."<###>".$Special_Allowance."<###>".$Tea_Allowance."<###>".$Medical_Allowance."<###>".$Other_Allowance."<###>".$totalallowance."<###>".$NomineeName."<###>".$uan."<###>".$aadhar."<###>".$bankbranch."<###>".$ifsccode."<###>".$Allow_ESI_aft_slab."<###>".$ESI_Exemption."<###>".$panno."<###>".$pf_deduct;
       

     }
     if($oper=="createemployeeid")
     {
       $status=$_REQUEST['status'];
       $company_name=$_SESSION['COMPANY_NAME'];
       //echo "select MAX(id) as id from db_employeemaster where CompanyName='$company_name' and Status='$status'";
       $sql6=mysql_query("select MAX(id) as id from db_employeemaster where CompanyName='$company_name'");
       $row6=mysql_fetch_array($sql6);
       $id=$row6['id'];


       switch($company_name)
       {
         case "IMPRESSIONS":

         if($status=="PMT")
         {
                if(!is_null($id))
                {
                  $maxid=$id+1;
                 if($maxid >= 1000 && $maxid <=1009)
                 {
                   $txtid=$maxid;
                  }
                 elseif($maxid > 1009 && $maxid <= 1099)
                 {
                   $txtid=$maxid;
                 }
                 elseif($maxid > 1099 && $maxid <= 1999)
                 {
                  $txtid=$maxid;
                 }
                 elseif($maxid >=10001 && $maxid <= 10099)
                 {
                  $txtid=$maxid;
                 }
                 elseif($maxid > 10099 && $maxid <= 10999)
                 {
                  $txtid=$maxid;
                 }
                 elseif($maxid > 10999 && $maxid <= 19999)
                 {
                  $txtid=$maxid;
                 }
                 if($maxid==2000)
                 {
                    $txtid=10001;
                 }
             }
             else
             {
                  $txtid=1001;
             }
       }

        if($status=="TMP")
         {
            if(!is_null($id))
            {
               $maxid=$id+1;
               if($maxid >= 2000 && $maxid <=2009)
               {
                 $txtid=$maxid;
                }
               elseif($maxid > 2009 && $maxid <= 2099)
               {
                 $txtid=$maxid;
               }
               elseif($maxid > 2099 && $maxid <= 2999)
               {
                $txtid=$maxid;
               }
               elseif($maxid >=20001 && $maxid <= 20099)
               {
                $txtid=$maxid;
               }
               elseif($maxid > 20099 && $maxid <= 20999)
               {
                $txtid=$maxid;
               }
               elseif($maxid > 20999 && $maxid <= 19999)
               {
                $txtid=$maxid;
               }
               if($maxid==3000)
               {
                  $txtid=20001;
               }
             }
           else
           {

            $txtid=2001;
           }
         }
        break;
         case "ELEGANT OFFSET PRINTERS PVT.LTD.":
         if($status=="PMT")
         {
            if(!is_null($id))
            {
               $maxid=$id+1;
               //echo $maxid;
               if($maxid >= 3000 && $maxid <= 3009)
               {
                 $txtid=$maxid;
               }
               elseif($maxid > 3009 && $maxid <= 3099)
               {
                 $txtid=$maxid;
               }
               elseif($maxid > 3099 && $maxid <= 3999)
               {
                $txtid=$maxid;
               }
               elseif($maxid >=30001 && $maxid <= 30099)
               {
                $txtid=$maxid;
               }
               elseif($maxid > 30099 && $maxid <= 30999)
               {
                $txtid=$maxid;
               }
               elseif($maxid > 30999 && $maxid <= 39999)
               {
                $txtid=$maxid;
               }
             if($maxid==4000)
             {
                $txtid=30001;
             }
            }
           else
           {
           $txtid=3001;
           }
         }
        if($status=="TMP")
         {
            if(!is_null($id))
            {
               $maxid=$id+1;
               if($maxid >= 4000 && $maxid <=4009)
               {
                   $txtid=$maxid;
               }
             elseif($maxid > 4009 && $maxid <= 4099)
             {
               $txtid=$maxid;
             }
             elseif($maxid > 4099 && $maxid <= 4999)
             {
              $txtid=$maxid;
             }
             elseif($maxid >=40001 && $maxid <= 40099)
             {
              $txtid=$maxid;
             }
             elseif($maxid > 40099 && $maxid <= 40999)
             {
              $txtid=$maxid;
             }
             elseif($maxid > 40999 && $maxid <= 49999)
             {
              $txtid=$maxid;
             }
             if($maxid==5000)
             {
                $txtid=40001;
             }
             }
             else
             {
             $txtid=4001;
             }
        }
           break;
         case "SUPER CARTON":
         if($status=="PMT")
         {
            if(!is_null($id))
            {
               $maxid=$id+1;
               if($maxid >= 5000 && $maxid <=5009)
               {
                 $txtid=$maxid;
               }
               elseif($maxid > 5009 && $maxid <= 5099)
               {
                 $txtid=$maxid;
               }
               elseif($maxid > 5099 && $maxid <= 5999)
               {
                $txtid=$maxid;
               }
               elseif($maxid >=50001 && $maxid <= 50099)
               {
                $txtid=$maxid;
               }
               elseif($maxid > 50099 && $maxid <= 50999)
               {
                $txtid=$maxid;
               }
               elseif($maxid > 50999 && $maxid <= 59999)
               {
                $txtid=$maxid;
               }
               if($maxid==6000)
               {
                  $txtid=50001;
               }
              }
           else
           {
            $txtid=5001;
           }
         }
        if($status=="TMP")
         {
            if(!is_null($id))
            {
               $maxid=$id+1;
               if($maxid >= 6000 && $maxid <=6009)
               {
                 $txtid=$maxid;
                }
               elseif($maxid > 6009 && $maxid <= 6099)
               {
                 $txtid=$maxid;
               }
               elseif($maxid > 6099 && $maxid <= 6999)
               {
                $txtid=$maxid;
               }
               elseif($maxid >=60001 && $maxid <= 60099)
               {
                $txtid=$maxid;
               }
               elseif($maxid > 60099 && $maxid <= 60999)
               {
                $txtid=$maxid;
               }
               elseif($maxid > 60999 && $maxid <= 69999)
               {
                $txtid=$maxid;
               }
                 if($maxid==7000)
                 {
                    $txtid=60001;
                 }
                 }
                else
                 {
                 $txtid=6001;
                 }
         }
            break;
       }

         //echo $txtid;
         //to get branch id from db_branchmaster
       $sql7=mysql_query("select * from  db_branchmaster where CompanyName='$company_name'");
       $row7=mysql_fetch_array($sql7);
       $Sno=$row7['Sno'];

       //echo $Sno.$txtid;
       $identity=$txtid;
       echo $identity;


     }
     if($oper=="savedetails")
     {
       //code for save
       $modifybit=$_REQUEST['modifybit'];
       $unexm_esi=$_REQUEST['unexm_esi'];
       if($modifybit=="0")
       {
             $company_name=$_REQUEST['company_name'];
             $status=$_REQUEST['status'];

             //to increment sno from db_employeemaster
              $sql10=mysql_query("select max(sno) as maxsno from db_employeemaster");
              $row10 = mysql_fetch_array($sql10);
              $maxsno=$row10['maxsno']+1;

             $employee_id=$_REQUEST['employee_id'];
             $dispensary=$_REQUEST['dispensary'];
             $branch=$_REQUEST['branch'];
             $timesheet=$_REQUEST['timesheet'];
             $name=$_REQUEST['name'];
             $staffworker=$_REQUEST['staffworker'];
             $basic=$_REQUEST['basic'];
             $da=$_REQUEST['da'];
             $weeklyoff=$_REQUEST['weeklyoff'];
             $designation=$_REQUEST['designation'];
             $category=$_REQUEST['category'];

             $joindate=$_REQUEST['joindate'];
             $joindate1=date('Y-m-d',strtotime($joindate));
             $wagemonth=date('m/Y',strtotime($joindate1));
             $nomineename=$_REQUEST['nomineename'];
             $nomineebirthdate=$_REQUEST['nomineebirthdate'];
             $nomineebirthdate1=date('Y-m-d',strtotime($nomineebirthdate));
             $city=$_REQUEST['city'];
             $state=$_REQUEST['state'];
             $phoneno=$_REQUEST['phoneno'];
             $qualification=$_REQUEST['qualification'];
             $address=$_REQUEST['address'];
             $group=$_REQUEST['group'];
             $nomineerelation=$_REQUEST['nomineerelation'];
             $pfno=$_REQUEST['pfno'];


             //UAN AND AADHAR CARD NO.
             $uan=$_REQUEST['uan'];
             $aadhar=$_REQUEST['aadhar'];

             $bankbranch=$_REQUEST['bankbranch'];
             $ifsccode=$_REQUEST['ifsccode'];
             $panno=$_REQUEST['panno'];


             if($pfno=="" || $pfno==0)
             {
              $PFExempt=1;
             }
             else
             {
              $PFExempt=0;
             }
             $esino=$_REQUEST['esino'];
             if($esino=="" || $esino==0)
             {
              $ESI_Exemption=1;
             }
             else
             {
              $ESI_Exemption=0;
             }
             $basicDA=($basic+$da);
            // echo "select ESI_Slab from db_companystandards where Companyname='$company_name'";
             $qq1=mysql_query("select ESI_Slab from db_companystandards where Companyname='$company_name'");
             $res1=mysql_fetch_array($qq1);
             $ESI_Slab=$res1['ESI_Slab'];
             if($basicDA>=$ESI_Slab)
             {
               $ESI_Exemption=1;
             }
             $gratuityno=$_REQUEST['gratuityno'];
             $gno=explode("/",$gratuityno);
             $gno1=$gno[1];
             $accountno=$_REQUEST['accountno'];

             $attenallown=$_REQUEST['attenallown'];
             $prodallown=$_REQUEST['prodallown'];
             $convallown=$_REQUEST['convallown'];
             $spallown=$_REQUEST['spallown'];
             $teaallown=$_REQUEST['teaallown'];
             $medicalallown=$_REQUEST['medicalallown'];
             $otherallown=$_REQUEST['otherallown'];
             $totalallowance=$_REQUEST['totalallowance'];
             $pf_deduct=$_REQUEST['pf_deduct'];

             $openingpl=$_REQUEST['openingpl'];
             $openingml=$_REQUEST['openingml'];
             $openingcl=$_REQUEST['openingcl'];
             $creditedpl=$_REQUEST['creditedpl'];
             $creditedml=$_REQUEST['creditedml'];
             $creditedcl=$_REQUEST['creditedcl'];
             $enjoyedpl=$_REQUEST['enjoyedpl'];
             $enjoyedml=$_REQUEST['enjoyedml'];
             $enjoyedcl=$_REQUEST['enjoyedcl'];
             $balancepl=$_REQUEST['balancepl'];
             $balanceml=$_REQUEST['balanceml'];
             $balancecl=$_REQUEST['balancecl'];

             $attendance_type=$_REQUEST['attendance_type'];
             $birthdate=$_REQUEST['birthdate'];
             $birthdate1=date('Y-m-d',strtotime($birthdate));
             $bankname=$_REQUEST['bankname'];
             $fathername=$_REQUEST['fathername'];
             $leftdate=$_REQUEST['leftdate'];
             if($leftdate=="")
             {
              $leftdate1="";
             }
             else
             {
               $leftdate1=date('Y-m-d',strtotime($leftdate));
             }

             if($leftdate=="")
             {
              $EmpLeft=0;
             }
             else
             {
              $EmpLeft=1;
             }
             $sex=$_REQUEST['sex'];



           //  echo "insert into db_employeemaster(sno,Status,id,Name,Father_Husband_Name,Nominee_Relation,NomineeName,Nominee_BirthDate,Address,Sex,City,State,PhoneNo,Qualification,Basic,DA,WeeklyOff,Designation,Category,Group1,BirthDate,JoinDate,LeftDate,Employee_PFno,Employee_ESIno,BankName,Bank_AccountNo,BranchName,CompanyName,TimeSheet,OpeningPL,OpeningML,OpeningCL,CreditPL,CreditML,CreditCL,EnjoyedPL,EnjoyedML,EnjoyedCL,BalancePL,BalanceML,BalanceCL,Attendence_Type,Staff_Worker,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,GNO,Dispensary)
           //  values ('$maxsno','$status','$identity','$name','$fathername','$nomineerelation','$nomineename','$nomineebirthdate1','$address','$nomineename','$city','$state','$phoneno','$qualification','$basic','$da','$weeklyoff','$designation','$category','$group','$birthdate1','$joindate1','$leftdate1','$pfno','$esino','$bankname','$accountno','$branch','$company_name','$timesheet','$openingpl','$openingml','$openingcl','$creditedpl','$creditedml','$creditedcl','$enjoyedpl','$enjoyedml','$enjoyedcl','$balancepl','$balanceml','$balancecl','$attendance_type','$staffworker','$attenallown','$prodallown','$convallown','$spallown','$teaallown','$medicalallown','$otherallown','$gratuityno','$dispensary')";

             $sql8=mysql_query("insert into db_employeemaster(sno,Status,id,Name,Father_Husband_Name,Nominee_Relation,NomineeName,Nominee_BirthDate,Address,Sex,City,State,PhoneNo,Qualification,Basic,DA,WeeklyOff,Designation,Category,Group1,BirthDate,JoinDate,LeftDate,Employee_PFno,Employee_ESIno,BankName,Bank_AccountNo,BranchName,CompanyName,TimeSheet,OpeningPL,OpeningML,OpeningCL,CreditPL,CreditML,CreditCL,EnjoyedPL,EnjoyedML,EnjoyedCL,BalancePL,BalanceML,BalanceCL,Attendence_Type,Staff_Worker,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,Employee_Gratuityno,Dispensary,leftdt,PFExempt,ESI_Exemption,EmpLeft,Total_Allowance,gno,uan,aadhar,bankbranch,ifsccode,panno,emp_tmp_pmt)
             values ('$maxsno','$status','$employee_id','$name','$fathername','$nomineerelation','$nomineename','$nomineebirthdate1','$address','$sex','$city','$state','$phoneno','$qualification','$basic','$da','$weeklyoff','$designation','$category','$group','$birthdate1','$joindate1','$leftdate1','$pfno','$esino','$bankname','$accountno','$branch','$company_name','$timesheet','$openingpl','$openingml','$openingcl','$creditedpl','$creditedml','$creditedcl','$enjoyedpl','$enjoyedml','$enjoyedcl','$balancepl','$balanceml','$balancecl','$attendance_type','$staffworker','$attenallown','$prodallown','$convallown','$spallown','$teaallown','$medicalallown','$otherallown','$gratuityno','$dispensary','$leftdate1','$PFExempt','$ESI_Exemption','$EmpLeft','$totalallowance','$gno1','$uan','$aadhar','$bankbranch','$ifsccode','$panno','$pf_deduct')");

           $sqlorder=mysql_query("update db_employeemaster set LeftDate=NULL,LeftDt=NULL where LeftDate='1970-01-01' where id='$employee_id'");

      
        $sql19=mysql_query("insert into db_monthlywage(id,name1,branchname,companyname,staff_worker,month1,Add_AttenAllowance,Add_ProdAllowance,Add_ConvAllowance,Add_SpAllowance,Add_TeaAllowance,Add_MedAllowance,Add_OtherAllowance,Balance_PL,Balance_ML,Balance_CL,paymentadjust,Basic,da)
                           values('$employee_id','$name','$branch','$company_name','$staffworker','$wagemonth','$attenallown','$prodallown','$convallown','$spallown','$teaallown','$medicalallown','$otherallown','$balancepl','$balanceml','$balancecl','0','$basic','$da')");

        
             if($sql8 && $sql19)
             {
              $sqllog=mysql_query("select max(id) as maxsno from db_employeemaster_log");
              $rowlog = mysql_fetch_array($sqllog);
              $maxsnolog=$rowlog['maxsno']+1;
              $currdate=date('Y-m-d');
              $sql7=mysql_query("insert into db_empsalary_log (id,emp_id,Name,Designation,Department,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,modifydate) values('$maxsnolog','$employee_id','$name','$designation','$timesheet','$company_name','$branch','$joindate1','$basic','$da','$attenallown','$prodallown','$convallown','$spallown','$teaallown','$medicalallown','$otherallown','$currdate')");

               echo "Record inserted successfully.";
               $sq_log=mysql_query("insert into db_employeemaster_log(sno,Status,id,Name,Father_Husband_Name,Nominee_Relation,NomineeName,Nominee_BirthDate,Address,Sex,City,State,PhoneNo,Qualification,Basic,DA,WeeklyOff,Designation,Category,Group1,BirthDate,JoinDate,LeftDate,Employee_PFno,Employee_ESIno,BankName,Bank_AccountNo,BranchName,CompanyName,TimeSheet,OpeningPL,OpeningML,OpeningCL,CreditPL,CreditML,CreditCL,EnjoyedPL,EnjoyedML,EnjoyedCL,BalancePL,BalanceML,BalanceCL,Attendence_Type,Staff_Worker,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,Employee_Gratuityno,Dispensary,leftdt,PFExempt,ESI_Exemption,EmpLeft,Total_Allowance,gno,uan,aadhar,bankbranch,ifsccode,Allow_ESI_aft_slab,panno)
               values ('$maxsno','$status','$employee_id','$name','$fathername','$nomineerelation','$nomineename','$nomineebirthdate1','$address','$sex','$city','$state','$phoneno','$qualification','$basic','$da','$weeklyoff','$designation','$category','$group','$birthdate1','$joindate1','$leftdate1','$pfno','$esino','$bankname','$accountno','$branch','$company_name','$timesheet','$openingpl','$openingml','$openingcl','$creditedpl','$creditedml','$creditedcl','$enjoyedpl','$enjoyedml','$enjoyedcl','$balancepl','$balanceml','$balancecl','$attendance_type','$staffworker','$attenallown','$prodallown','$convallown','$spallown','$teaallown','$medicalallown','$otherallown','$gratuityno','$dispensary','$leftdate1','$PFExempt','$ESI_Exemption','$EmpLeft','$totalallowance','$gno1','$uan','$aadhar','$bankbranch','$ifsccode','$unexm_esi','$panno')");
             }
             else
             {
               echo "Could not insert record";
             }
      }
      else if($modifybit=="1") //modifybit==1 ; to update
      {
               $company_name=$_REQUEST['company_name'];
               $employee_id=$_REQUEST['employee_id'];
               $status=$_REQUEST['status'];
               $dispensary=$_REQUEST['dispensary'];
               $branch=$_REQUEST['branch'];
               $timesheet=$_REQUEST['timesheet'];
               $name=$_REQUEST['name'];
               $staffworker=$_REQUEST['staffworker'];
               $basic=$_REQUEST['basic'];
               //echo $basic."<**>";
               $da=$_REQUEST['da'];
               $weeklyoff=$_REQUEST['weeklyoff'];
               $designation=$_REQUEST['designation'];
               $category=$_REQUEST['category'];
               $pf_deduct=$_REQUEST['pf_deduct'];

               $joindate=$_REQUEST['joindate'];
               $joindate1=date('Y-m-d',strtotime($joindate));
               $wagemonth=date('m/Y',strtotime($joindate1));

               $nomineename=$_REQUEST['nomineename'];
               $nomineebirthdate=$_REQUEST['nomineebirthdate'];
               $nomineebirthdate1=date('Y-m-d',strtotime($nomineebirthdate));
               $city=$_REQUEST['city'];
               $state=$_REQUEST['state'];
               $phoneno=$_REQUEST['phoneno'];
               $qualification=$_REQUEST['qualification'];
               $address=$_REQUEST['address'];
               $group=$_REQUEST['group'];
               $nomineerelation=$_REQUEST['nomineerelation'];
               $pfno=$_REQUEST['pfno'];


               //UAN AND AADHAR CARD NO.
             $uan=$_REQUEST['uan'];
             $aadhar=$_REQUEST['aadhar'];

              $bankbranch=$_REQUEST['bankbranch'];
             $ifsccode=$_REQUEST['ifsccode'];
             $panno=$_REQUEST['panno'];


               if($pfno=="")
               {
                $PFExempt=1;
               }
               else
               {
                $PFExempt=0;
               }
               $esino=$_REQUEST['esino'];
               if($esino=="" || $esino==0)
               {
                $ESI_Exemption=1;
               }
               else
               {
                $ESI_Exemption=0;
               }
               $gratuityno=$_REQUEST['gratuityno'];
               $gno=explode("/",$gratuityno);
               $basicDA=$basic+$da;
                $qq1=mysql_query("select ESI_Slab from db_companystandards where Companyname='$company_name'  and Branch='$branch'");
               $res1=mysql_fetch_array($qq1);
               $ESI_Slab=$res1['ESI_Slab'];
              /* if($basicDA>=$ESI_Slab)
               {
                 $ESI_Exemption=1;
               }*/

               //echo "------".$gno1."------";
               if ($gno[1]=="")
               {
                $gno1=$gratuityno;
               }
               else
               {
                 $gno1=$gno[1];
               }

               $accountno=$_REQUEST['accountno'];

               $attenallown=$_REQUEST['attenallown'];
               $prodallown=$_REQUEST['prodallown'];
               $convallown=$_REQUEST['convallown'];
               $spallown=$_REQUEST['spallown'];
               $teaallown=$_REQUEST['teaallown'];
               $medicalallown=$_REQUEST['medicalallown'];
               $otherallown=$_REQUEST['otherallown'];
               $totalallowance=$_REQUEST['totalallowance'];

               $openingpl=$_REQUEST['openingpl'];
               $openingml=$_REQUEST['openingml'];
               $openingcl=$_REQUEST['openingcl'];
               $creditedpl=$_REQUEST['creditedpl'];
               $creditedml=$_REQUEST['creditedml'];
               $creditedcl=$_REQUEST['creditedcl'];
               $enjoyedpl=$_REQUEST['enjoyedpl'];
               $enjoyedml=$_REQUEST['enjoyedml'];
               $enjoyedcl=$_REQUEST['enjoyedcl'];
               $balancepl=$_REQUEST['balancepl'];
               $balanceml=$_REQUEST['balanceml'];
               $balancecl=$_REQUEST['balancecl'];

               $attendance_type=$_REQUEST['attendance_type'];
               $birthdate=$_REQUEST['birthdate'];
               $birthdate1=date('Y-m-d',strtotime($birthdate));
               $bankname=$_REQUEST['bankname'];
               $fathername=$_REQUEST['fathername'];
               $leftdate=$_REQUEST['leftdate'];

               if($leftdate=="")
               {
                $EmpLeft=0;
               }
               else
               {
                 $leftdate1=date('Y-m-d',strtotime($leftdate));
                $EmpLeft=1;
               }
               $sex=$_REQUEST['sex'];
                //patch for deteling count(*)-1
                    //echo "select distinct(id) as id db_dailyattendance where today_date=19 and month='11/2014' order by id";
                  /*  $sql101=mysql_query("select id,ot_data  from db_monthlyattendance where  month='11/2014' and ot_data >0 order by id");
                    while($sqlrow=mysql_fetch_array($sql101))
                    {
                         $id=$sqlrow['id'];

                         $ot1=$sqlrow['ot_data'];
                         echo "update db_monthlywage set otworkedhrs='$ot1' where  mONTH1='11/2014'  AND id='$id'";
                         $sql102=mysql_query("update db_monthlywage set otworkedhrs='$ot1' where  mONTH1='11/2014'  AND id='$id' ");
                    }
        */


             $sqlempbasic=mysql_query("select Basic from db_employeemaster where companyname='$company_name' and id='$employee_id'");
             $rowempbasic=mysql_fetch_array($sqlempbasic);
             $oldbasic=$rowempbasic["Basic"];
           //  echo $oldbasic."<###>";


             //if basic amount change then insert old basic amount into db_employeemaster_log
             if($oldbasic!=$basic)
             {
               $currdate=date('Y-m-d');

               $sqllog=mysql_query("select max(id) as maxsno from db_employeemaster_log");
                $rowlog = mysql_fetch_array($sqllog);
                $maxsnolog=$rowlog['maxsno']+1;
                $sqlempbasic=mysql_query("insert into db_employeemaster_log (id,emp_id,Name,Designation,Department,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,modifydate)
                                                                select '$maxsnolog',id,Name,Designation,TimeSheet,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,'$currdate' from db_employeemaster where companyname='$company_name' and id='$employee_id'");
             }



             $sql11=mysql_query("update db_employeemaster set Status='$status',id='$employee_id',Name='$name',Father_Husband_Name='$fathername',Nominee_Relation='$nomineerelation',NomineeName='$nomineename',Nominee_BirthDate='$nomineebirthdate1',Address='$address',Sex='$sex',City='$city',State='$state',PhoneNo='$phoneno',Qualification='$qualification',Basic='$basic',DA='$da',WeeklyOff='$weeklyoff',Designation='$designation',Category='$category',Group1='$group',BirthDate='$birthdate1',JoinDate='$joindate1',LeftDate='$leftdate1',Employee_PFno='$pfno',Employee_ESIno='$esino',
             BankName='$bankname',Bank_AccountNo='$accountno',BranchName='$branch',CompanyName='$company_name',TimeSheet='$timesheet',OpeningPL='$openingpl',OpeningML='$openingml',OpeningCL='$openingcl',CreditPL='$creditedpl',CreditML='$creditedml',CreditCL='$creditedcl',EnjoyedPL='$enjoyedpl',EnjoyedML='$enjoyedml',EnjoyedCL='$enjoyedcl',BalancePL='$balancepl',BalanceML='$balanceml',BalanceCL='$balancecl',Attendence_Type='$attendance_type',Staff_Worker='$staffworker',Attendance_Allowance='$attenallown',Production_Allowance='$prodallown',Conv_Allowance='$convallown',
             Special_Allowance='$spallown',Tea_Allowance='$teaallown',Medical_Allowance='$medicalallown',Other_Allowance='$otherallown',Employee_Gratuityno='$gratuityno',Dispensary='$dispensary',leftdt='$leftdate1',PFExempt='$PFExempt',ESI_Exemption='$ESI_Exemption',EmpLeft='$EmpLeft',Total_Allowance='$totalallowance',gno='$gno1',uan='$uan',aadhar='$aadhar',bankbranch='$bankbranch',ifsccode='$ifsccode',Allow_ESI_aft_slab='$unexm_esi',panno='$panno',emp_tmp_pmt='$pf_deduct',BranchName='$branch' where companyname='$company_name' and id='$employee_id'");

             $sqlorder=mysql_query("update db_employeemaster set LeftDate=NULL, LeftDt=NULL where LeftDate='1970-01-01' AND id='$employee_id' ");

      $sql20=mysql_query("update db_monthlywage set name1='$name',branchname='$branch',staff_worker='$staffworker',Add_AttenAllowance='$attenallown',Add_ProdAllowance='$prodallown',Add_ConvAllowance='$convallown',Add_SpAllowance='$spallown',Add_TeaAllowance='$teaallown',Add_MedAllowance='$medicalallown',Add_OtherAllowance='$otherallown',Balance_PL='$balancepl',Balance_ML='$balanceml',Balance_CL='$balancecl',basic='$basic',da='$da' where id='$employee_id' and companyname='$company_name'");


       


             $sqlorder1=mysql_query("update db_dailyattendance set BranchName='$branch' where CompanyName='$company_name' AND ID='$employee_id' ");


             $sqlorder2=mysql_query("update monthlychildattend set BranchName='$branch' where CompanyName='$company_name' AND ID='$employee_id' ");

             
             //if basic amount change then insert New basic amount into db_empsalary_log
             if($oldbasic!=$basic)
             {
               $currdate=date('Y-m-d');

               $sqllog=mysql_query("select max(id) as maxsno from db_empsalary_log");
                $rowlog = mysql_fetch_array($sqllog);
                $maxsnolog=$rowlog['maxsno']+1;
                $sqlempbasic=mysql_query("insert into db_empsalary_log (id,emp_id,Name,Designation,Department,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,modifydate)
                                                                select '$maxsnolog',id,Name,Designation,TimeSheet,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,'$currdate' from db_employeemaster where companyname='$company_name' and id='$employee_id'");


   /*  echo("insert into db_empsalary_log (id,emp_id,Name,Designation,Department,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,modifydate)
                                                                select '$maxsnolog',id,Name,Designation,TimeSheet,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,'$currdate' from db_employeemaster where companyname='$company_name' and id='$employee_id'");  */         
             }

                 if($sql11)
                 {
                   echo "Record updated successfully.";
                   $sq_log=mysql_query("insert into db_employeemaster_log(sno,Status,emp_id,Name,Father_Husband_Name,Nominee_Relation,NomineeName,Nominee_BirthDate,Address,Sex,City,State,PhoneNo,Qualification,Basic,DA,WeeklyOff,Designation,Category,Group1,BirthDate,JoinDate,LeftDate,Employee_PFno,Employee_ESIno,BankName,Bank_AccountNo,BranchName,CompanyName,TimeSheet,OpeningPL,OpeningML,OpeningCL,CreditPL,CreditML,CreditCL,EnjoyedPL,EnjoyedML,EnjoyedCL,BalancePL,BalanceML,BalanceCL,Attendence_Type,Staff_Worker,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,Employee_Gratuityno,Dispensary,leftdt,PFExempt,ESI_Exemption,EmpLeft,Total_Allowance,gno,uan,aadhar,bankbranch,ifsccode,Allow_ESI_aft_slab,panno)
                                           values ('$employee_id','$status','$employee_id','$name','$fathername','$nomineerelation','$nomineename','$nomineebirthdate1','$address','$sex','$city','$state','$phoneno','$qualification','$basic','$da','$weeklyoff','$designation','$category','$group','$birthdate1','$joindate1','$leftdate1','$pfno','$esino','$bankname','$accountno','$branch','$company_name','$timesheet','$openingpl','$openingml','$openingcl','$creditedpl','$creditedml','$creditedcl','$enjoyedpl','$enjoyedml','$enjoyedcl','$balancepl','$balanceml','$balancecl','$attendance_type','$staffworker','$attenallown','$prodallown','$convallown','$spallown','$teaallown','$medicalallown','$otherallown','$gratuityno','$dispensary','$leftdate1','$PFExempt','$ESI_Exemption','$EmpLeft','$totalallowance','$gno1','$uan','$aadhar','$bankbranch','$ifsccode','$unexm_esi','$panno')");
                 }
                 else
                 {
                   echo "Could not update.";
                 }

      }

      }
     if($oper=="deletedetails")
     {
       //code for delete
       $deletebit=$_REQUEST['deletebit'];
       $leftdate=$_REQUEST['leftdate'];
       $leftdate1=date('Y-m-d',strtotime($leftdate));
       $employee_id=$_REQUEST['employee_id'];
       //echo "Update db_employeemaster set LeftDate='$leftdate1',leftdt='$leftdate1',EmpLeft='1' WHERE id = '$employee_id'";
       $sql6=mysql_query("Update db_employeemaster set LeftDate='$leftdate1',leftdt='$leftdate1',EmpLeft='1' WHERE id = '$employee_id'");
       if($sql6)
       {
         echo "Record is deleted";
       }
       else
       {
         echo "Unable to delete record";
       }

     }

     if($oper=="loadlocate")
     {
       $locateid=$_REQUEST['locateid'];
       $sql5=mysql_query("select * from  db_employeemaster WHERE id = '$locateid' and Status='$user'");
       $row5=mysql_fetch_array($sql5);
       $sno=$row5['sno'];
       $Status=$row5['Status'];
       $id=$row5['id'];
       $Allow_ESI_aft_slab=$row5['Allow_ESI_aft_slab'];

       //CODE FOR LEAVE
       $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
       //CODE FOR LEAVE

       $Name=$row5['Name'];
       $Father_Husband_Name=$row5['Father_Husband_Name'];
       $Nominee_Relation=$row5['Nominee_Relation'];
       $NomineeName=$row5['NomineeName'];
       $Nominee_BirthDate1=$row5['Nominee_BirthDate'];
       $Address=$row5['Address'];
       $Sex=$row5['Sex'];
       if($Sex=='M')
       {
         $Sex='M';
       }
       else
       {
         $Sex='F';
       }
       $City=$row5['City'];
       $State=$row5['State'];
       $PhoneNo=$row5['PhoneNo'];
       $Qualification=$row5['Qualification'];
       $Basic=$row5['Basic'];
       $DA=$row5['DA'];
       $WeeklyOff=$row5['WeeklyOff'];
       $Designation=$row5['Designation'];
       $Category=$row5['Category'];
       $Group=$row5['Group1'];
       $BirthDate1=$row5['BirthDate'];
       $JoinDate1=$row5['JoinDate'];
       $LeftDate1=$row5['LeftDate'];
       $pf_deduct=$row5['pf_deduct'];
       $Employee_PFno=$row5['Employee_PFno'];
       $Employee_ESIno=$row5['Employee_ESIno'];
       $Employee_Gratuityno=$row5['Employee_Gratuityno'];
       $BankName=$row5['BankName'];
       $Bank_AccountNo=$row5['Bank_AccountNo'];
       $BranchName=$row5['BranchName'];
       $CompanyName=$row5['CompanyName'];
       $TimeSheet=$row5['TimeSheet'];
       $OpeningPL=$row5['OpeningPL'];
       $OpeningML=$row5['OpeningML'];
       $OpeningCL=$row5['OpeningCL'];
       $CreditPL=$row5['CreditPL'];
       $CreditML=$row5['CreditML'];
       $CreditCL=$row5['CreditCL'];

       $EnjoyedML=$row5['EnjoyedML'];
      // $EnjoyedCL=$row5['EnjoyedCL'];
       //$BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

       $BalanceML=$OpeningML + $CreditML - $EnjoyedML;
       //$BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;

        $sql21=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];

       //CODE FOR LEAVE
       //echo " $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;  <br/>";
        $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

         $sql212=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row212=mysql_fetch_array($sql212);
       $EnjoyedCL=$row212['EnjoyedCL'];
        $BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;

         $sql2121=mysql_query("SELECT SUM(VL_leave) as EnjoyedVL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row2121=mysql_fetch_array($sql2121);
       $EnjoyedVL=$row2121['EnjoyedVL'];
        $BalanceML=$OpeningML + $CreditML - $EnjoyedVL;

       $EmpLeft=$row5['EmpLeft'];
       $ESI_Exemption=$row5['ESI_Exemption'];
       $Attendence_Type=$row5['Attendence_Type'];
       $Staff_Worker=$row5['Staff_Worker'];
       $Attendance_Allowance=$row5['Attendance_Allowance'];
       $Production_Allowance=$row5['Production_Allowance'];
       $Conv_Allowance=$row5['Conv_Allowance'];
       $Special_Allowance=$row5['Special_Allowance'];
       $Tea_Allowance=$row5['Tea_Allowance'];
       $Medical_Allowance=$row5['Medical_Allowance'];
       $Other_Allowance=$row5['Other_Allowance'];
       $Total_Allowance=$row5['Total_Allowance'];
       $PFExempt=$row5['PFExempt'];
       //$GNO=$row5['GNO'];
       $GNO=$row5['Employee_Gratuityno'];
       $Dispensary=$row5['Dispensary'];
       $leftdt=$row5['leftdt'];

       $uan=$row5['uan'];
       $aadhar=$row5['aadhar'];

       $bankbranch=$row5['bankbranch'];
       $ifsccode=$row5['ifsccode'];
       $panno=$row5['panno'];

       if($BirthDate1=='1970-01-01')
       {
         $BirthDate="";
       }
       else
       {
       $BirthDate=date('Y-m-d',strtotime($BirthDate1));
       }
       if($Nominee_BirthDate1=='1970-01-01')
       {
         $Nominee_BirthDate="";
       }
       else
       {
       $Nominee_BirthDate=date('Y-m-d',strtotime($Nominee_BirthDate1));
       }
       if($JoinDate1=='1970-01-01')
       {
         $JoinDate="";
       }
       else
       {
       $JoinDate=date('Y-m-d',strtotime($JoinDate1));
       }
       $LeftDate1=$row5['LeftDate'];
       if($LeftDate1=='1970-01-01')
       {
         $LeftDate="";
       }
       else
       {
       $LeftDate=date('Y-m-d',strtotime($LeftDate1));
       }
         if($LeftDate=='1970-01-01')
       {
         $LeftDate="";
       }


       echo $Status."<###>".$BranchName."<###>".$id."<###>".$TimeSheet."<###>".$Name."<###>".$Address."<###>".$Attendence_Type."<###>".$Sex."<###>".$Staff_Worker."<###>".$City."<###>".$State."<###>".$PhoneNo."<###>".$Qualification;
       echo "<###>".$Basic."<###>".$DA."<###>".$WeeklyOff."<###>".$Designation."<###>".$Category."<###>".$Group."<###>".$OpeningPL."<###>".$OpeningML."<###>".$OpeningCL."<###>".$CreditPL."<###>".$CreditML."<###>".$CreditCL;
       echo "<###>".$EnjoyedPL."<###>".$EnjoyedML."<###>".$EnjoyedCL."<###>".$BalancePL."<###>".$BalanceML."<###>".$BalanceCL."<###>".$BirthDate."<###>".$LeftDate."<###>".$Father_Husband_Name."<###>".$Nominee_Relation."<###>".$Nominee_BirthDate."<###>".$Employee_PFno;
       echo "<###>".$Employee_ESIno."<###>".$GNO."<###>".$Dispensary."<###>".$BankName."<###>".$Bank_AccountNo."<###>".$JoinDate."<###>".$Attendance_Allowance."<###>".$Production_Allowance."<###>".$Conv_Allowance."<###>".$Special_Allowance."<###>".$Tea_Allowance."<###>".$Medical_Allowance."<###>".$Other_Allowance."<###>".$Total_Allowance."<###>".$NomineeName."<###>".$uan."<###>".$aadhar."<###>".$bankbranch."<###>".$ifsccode."<###>".$Allow_ESI_aft_slab."<###>".$panno."<###>".$pf_deduct;

     }

     else if($oper=='getsubcode')
    {
        $term = strip_tags(substr($_GET['searchit'],0, 100));
        $term = mysql_escape_string($term);
       /*$q = strtolower($_GET["q"]);
        if($q==" ")
        {
            $q="";
        }
        $q=trim($q);
        //echo "Select dwgno from db_mdrawingmaster where (upper(dwgno) Like '$q%' or lower(dwgno) like '$q%') order by dwgno";*/
        //echo("Select * from db_employeemaster where companyname='$company_name' and Name like '$term%' and Status='$user' order by Name");
        $result3=mysql_query("Select * from db_employeemaster where companyname='$company_name' and Name like '$term%' and Status='$user' order by Name");
        $n=mysql_num_rows($result3);
        $str="<select size='10' class='select-list' id='locateid' name='locateid'  onkeydown='loadlocate(event);' onchange='setfield(this.value);' style='width:420px;'>";
        if($n>0)
        {
            while($rs=mysql_fetch_array($result3))
            {
                    $id=$rs['id'];
                    $name=$rs['Name'];
                    //echo "$name\n";
                    $str.="<option value='$id'>$name--$id</option>";
            }
        }
        else
        {
            //echo "No Records Found.";
            $str.="<option value='-1'>No Records Found.</option>";
        }
        $str.="</select>";
        echo "$str";
    }

elseif($oper=='branchdropdown')
{
     $company_name=$_SESSION['COMPANY_NAME'];
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_branchmaster WHERE Name LIKE '$q%' and CompanyName='$company_name'");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['Sno'];
            $head=$r['Name'];
            echo"$head|$id\n";
          }
}
elseif($oper=='designationdropdown')
{
       $company_name=$_SESSION['COMPANY_NAME'];
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_designationmaster WHERE Name LIKE '$q%' and CompanyName='$company_name'");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['Sno'];
            $head=$r['Name'];
            echo"$head|$id\n";
          }
}
elseif($oper=='categorydropdown')
{
       $company_name=$_SESSION['COMPANY_NAME'];
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_categorymaster WHERE CategoryName LIKE '$q%' and CompanyName='$company_name'");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['Sno'];
            $head=$r['CategoryName'];
            echo"$head|$id\n";
          }


}
elseif($oper=='timesheetdropdown')
{
        $company_name=$_SESSION['COMPANY_NAME'];
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_timesheet WHERE TimeSheetName LIKE '$q%' and CompanyName='$company_name' order by TimeSheetName");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['Sno'];
            $head=$r['TimeSheetName'];
            echo"$head|$id\n";
          }
}
elseif($oper=='banknamedropdown')
{
        $company_name=$_SESSION['COMPANY_NAME'];
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_bankmaster WHERE Name LIKE '$q%' and CompanyName='$company_name' order by Name");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['ID'];
            $head=$r['Name'];
            echo"$head|$id\n";
          }
}
elseif($oper=='employeedropdown')
{
     $Name=$_SESSION['Name'];
     $BranchName=$_SESSION['BranchName'];
     //$name=$_REQUEST['name'];
     //echo $name;
     // $company_name=$_SESSION['COMPANY_NAME'];
     $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     //echo"select * from db_employeemaster WHERE Name LIKE '$q%' order by Name";
    $query = mysql_query("select * from db_employeemaster WHERE Name LIKE '$q%' order by Name");
     while($r=mysql_fetch_array($query))
          {
            //$id=$r['ID'];
            $head=$r['Name'];
            echo"$head\n";
          }
}

elseif($oper=='employeedropdown_new')
{
     $Name=$_SESSION['Name'];
     $BranchName=$_SESSION['BranchName'];
     //$name=$_REQUEST['name'];
     //echo $name;
     // $company_name=$_SESSION['COMPANY_NAME'];
     $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     //echo"select * from db_employeemaster WHERE Name LIKE '$q%' order by Name";
    $query = mysql_query("select * from db_employeemaster WHERE Name LIKE '$q%' order by Name");
     while($r=mysql_fetch_array($query))
          {
            $id=$r['id'];
            $head=$r['Name'];
            echo"$id--$head\n";
          }
}
?>