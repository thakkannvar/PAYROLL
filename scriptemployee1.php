<?php
// Start session at the very beginning of the file
if(!isset($_SESSION)) {
    session_start();
}

 include('dbconnection.php');


$company_name = $_SESSION['COMPANY_NAME'];
$month = $_SESSION['MONTH'];
$year = $_SESSION['YEAR'];
$month1 = date('m', strtotime($month));
$monthsql = $month1 . "/" . $year;

$file_tmp = $_FILES['file1']['tmp_name'];
$filename1 = $_FILES['file1']['name'];
$extension = pathinfo($filename1, PATHINFO_EXTENSION);
$file_type = $_FILES['file1']['type'];


    $cnt = 0;
    $introduceddate = date('Y-m-d');
    $ctime = date('H:i:s');
    $fp1 = fopen($file_tmp, "r");

    while ($data = fgetcsv($fp1, NULL, ","))
     {
        $id = $data[0];
        $name = $data[1];
        $joinDate = $data[2];
        $joinDate = date("Y-m-d", strtotime($joinDate));
        $fatherHusbandName = $data[3];
        $department = $data[5];
        $designation = $data[6];
        $sex = $data[7];
        $staffWorker = $data[8];
        $employeePFno = $data[11];
        $uan = $data[12];
        $employeeESIno = $data[13];
        $address = $data[15];
        $phoneNo = $data[18];
        $bloodGrp = $data[19];
        $email = $data[20];
        $qualification = $data[21];
        $birthDate = $data[22];
        $birthDate = date("Y-m-d", strtotime($birthDate));
        $nomineeName = $data[23];
        $nomineeRelation = $data[24];
        $nomineeBirthDate = $data[25];
        $nomineeBirthDate = date("Y-m-d", strtotime($nomineeBirthDate));
        $bankAccountNo = $data[28];
        $aadhar = $data[30];
        $panno = $data[31];
        $basic = $data[33];
        $da = $data[34];
        $hra = $data[35];
        $medicalAllowance = $data[36];

        $query = mysql_query("INSERT INTO db_employeemaster 
        (id, Name, JoinDate, Father_Husband_Name, department, Designation, Sex, Staff_Worker, Employee_PFno, uan, Employee_ESIno, Address, PhoneNo, blood_grp, email, Qualification, BirthDate, NomineeName, Nominee_Relation, Nominee_BirthDate, Bank_AccountNo, aadhar, panno, Basic, DA, hra, Medical_Allowance,CompanyName,Status,BranchName) 
        VALUES 
        ('$id', '$name', '$joinDate', '$fatherHusbandName', '$department', '$designation', '$sex', '$staffWorker', '$employeePFno', '$uan', '$employeeESIno', '$address', '$phoneNo', '$bloodGrp', '$email', '$qualification', '$birthDate', '$nomineeName', '$nomineeRelation', '$nomineeBirthDate', '$bankAccountNo', '$aadhar', '$panno', '$basic', '$da', '$hra', '$medicalAllowance','$company_name','PMT','BELGAUM')");

       /* $sql7=mysql_query("insert into db_empsalary_log (id,emp_id,Name,Designation,Department,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,modifydate,hra) values('$maxsnolog','$id','$name','$designation','$timesheet','RPD COLLEGE BELAGAVI','BELGAUM','$joinDate','$basic','$da','$attenallown','$prodallown','$convallown','$spallown','$teaallown','$medicalAllowance','$otherallown','2024-10-21','$hra')");*/
      

       /* $querysub = mysql_query("INSERT INTO db_monthlywage
        (id, Name1, BranchName, CompanyName, month1, DaysInMonth, Staff_Worker, Basic, da, MonthlyWage, Add_Arrears, Add_AttenAllowance, Add_ProdAllowance, Add_ConvAllowance, Add_SpAllowance, Add_TeaAllowance, Add_MedAllowance, Add_OtherAllowance, AdvOpeningBalance, Ded_Advance, Ded_Other, Ded_LIC, Ded_otherpmtdeduct, Ded_mobcharges, Ded_loandeductamt, Ded_tiffindeductamt, pf, esi, Ded_RDAmount, Ded_TDS, ProfTax, TotalAdditions, TotalDeductions, OTWorkedHrs, OTAmount, LTDoubleHrs, LTDoubleAmt, LTSingleHrs, LTSingleAmt, GrossAmt, NetPayment, Balance_PL, Balance_ML, Balance_CL, Present, Absent, leave1, WeeklyOFF, Holiday, paymentadjust, arrears, username, actual_bonus, edli_amt, emp_bit, ded_dec)
        VALUES
        ('$id', '$name', 'BELGAUM', 'RPD COLLEGE BELAGAVI', '01/2025', '31', '$staffWorker', '$basic', '$da', '0', '', '', '', '', '$hra', '', '$medicalAllowance', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$TotalAdditions', '$TotalDeductions', '$OTWorkedHrs', '$OTAmount', '$LTDoubleHrs', '$LTDoubleAmt', '$LTSingleHrs', '$LTSingleAmt', '$GrossAmt', '$NetPayment', '$Balance_PL', '$Balance_ML', '$Balance_CL', '$Present', '$Absent', '$leave1', '$WeeklyOFF', '$Holiday', '$paymentadjust', '$arrears', '$username', '$actual_bonus', '$edli_amt', '$emp_bit', '$ded_dec')");
*/


        if($query && $querysub && $sql7) 
        {
            ?>   
            <script type="text/javascript">
            alert("Record Updated.");
            window.location.href='scriptemployee.php';
            </script>
            <?php 
        } else 
        {   
            ?>   
            <script type="text/javascript">
           alert("Record Not Updated");
            window.location.href='scriptemployee.php';
            </script>
            <?php 
        }
    }

?>
