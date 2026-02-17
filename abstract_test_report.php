<?php
include("dbconnection.php");

if (!isset($_SESSION)) session_start();

$company_name = $_SESSION['COMPANY_NAME'];
$month        = $_SESSION['MONTH'];
$year         = $_SESSION['YEAR'];
$BranchName   = $_REQUEST['branch'];

$month1   = date('m', strtotime($month));
$monthsql = $month1."/".$year;
$uyear    = $year."/".$month1."/01";

$totalGross1 = $totalGross = $totalPF = $totalMgmtPF = 0;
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

<?php
$sql1 = mysql_query("
SELECT 
    e.id, e.name, e.Basic as BASIC, e.da as DA, e.hra, e.Medical_Allowance,
    e.Other_Allowance, e.PFExempt, e.emp_tmp_pmt,
    m.Basic, m.da, m.pf, m.Weeklyoff, m.DaysInMonth
FROM db_employeemaster e
JOIN db_monthlywage m ON e.id = m.id AND e.CompanyName = m.CompanyName
WHERE m.month1='$monthsql'
  AND e.CompanyName='$company_name'
  AND m.BranchName='$BranchName'
ORDER BY e.id
");

while ($row1 = mysql_fetch_array($sql1)) {

    // Employee base fields
    $eid    = $row1['id'];
    $name   = $row1['name'];
    $Basic  = $row1['Basic'];
    $da     = $row1['da'];
    $hra    = $row1['hra'];
    $Medical = $row1['Medical_Allowance'];
    $Other  = $row1['Other_Allowance'];
    $pf     = $row1['pf'];
    $PFExempt = $row1['PFExempt'];
    $emp_tmp_pmt = $row1['emp_tmp_pmt'];
    $BASIC = $row1['BASIC'];
    $DA    = $row1['DA'];
    $Weeklyoff = $row1['Weeklyoff'];
    $DaysInMonth = $row1['DaysInMonth'];

    // === Step 1: Check overrides from db_empsalary_log
    $override_sql = mysql_query("
        SELECT Basic, hra, Medical_Allowance, Other_Allowance 
        FROM db_empsalary_log
        WHERE CompanyName='$company_name' 
          AND BranchName='$BranchName'
          AND emp_id='$eid'
        ORDER BY modifydate DESC
        LIMIT 1
    ");

    if ($override_sql && mysql_num_rows($override_sql) > 0) {
        $row_override = mysql_fetch_array($override_sql);
        if ($row_override['Medical_Allowance'] != '' && $row_override['hra'] != '') {
            $hra = $row_override['hra'];
            $Medical = $row_override['Medical_Allowance'];
            $Other = $row_override['Other_Allowance'];
            $Basic = $row_override['Basic'];
        }
    }

    // === Step 2: Attendance calculation from monthlychildattend
    $sqlAtt = mysql_query("
        SELECT * FROM monthlychildattend
        WHERE CompanyName='$company_name'
          AND BranchName='$BranchName'
          AND ID='$eid'
          AND Month='$monthsql'
    ");

    $a_count = 0; // Absent + Half-Present
    if (mysql_num_rows($sqlAtt) > 0) {
        $rowAtt = mysql_fetch_array($sqlAtt);
        for ($d=1; $d<=31; $d++) {
            $val = strtoupper(trim($rowAtt['D'.$d]));

            if ($val == 'PL') $val = 'CL';
            if ($val == 'A') $a_count++;
            if ($val == 'P/2') $a_count += 0.5;
            if ($val == 'CL/2') $a_count += 0.5;
        }
    }

    $total_attendance = $DaysInMonth - $Weeklyoff;

    // === Step 3: Payable salary calculation
    $Newallowance = $Basic + $da + $hra + $Medical + $Other;

    if ($a_count > 0) {
        $LWA_deduct = ($Newallowance / $total_attendance) * $a_count;
        $Newallowance1 = $Newallowance - $LWA_deduct;
    } else {
        $Newallowance1 = $Newallowance;
    }

    $Newallowance2 = round($Newallowance1); // final payable

    $tbasicda1 = round($Basic + $da);

    // === Step 4: Management PF calculation
    $MgmtPF = 0;
    if ($PFExempt == 0) {
        $sqlPF = mysql_query("
            SELECT PF_Slab FROM db_companystandards
            WHERE Branch='$BranchName'
              AND CompanyName='$company_name'
              AND fdate<='$uyear' AND tdate>='$uyear'
        ");

        if ($rowPF = mysql_fetch_array($sqlPF)) {
            $slab = $rowPF['PF_Slab'];
            $MG = 13;

            $pfBase = ($emp_tmp_pmt == 'Basic DA') ? $tbasicda1 : $Newallowance2;

            if ($pfBase > $slab)
                $MgmtPF = $slab * ($MG/100);
            else
                $MgmtPF = ceil(($pfBase * $MG)/100);
        }
    }

    // === Step 5: Output row
    echo "
    <tr>
        <td>$eid</td>
        <td>$name</td>
        <td>$emp_tmp_pmt</td>
        <td>$tbasicda1</td>
        <td>$Newallowance2</td>
        <td>".round($pf)."</td>
        <td>".ceil($MgmtPF)."</td>
    </tr>";

    // === Step 6: Totals
    $totalGross1 += $tbasicda1;
    $totalGross  += $Newallowance2;
    $totalPF     += $pf;
    $totalMgmtPF += $MgmtPF;
}
?>

<tr style="font-weight:bold;background:#e0e0e0">
    <td colspan="3">Total</td>
    <td><?php echo round($totalGross1); ?></td>
    <td><?php echo round($totalGross); ?></td>
    <td><?php echo round($totalPF); ?></td>
    <td><?php echo ceil($totalMgmtPF); ?></td>
</tr>

</table>
</body>
</html>
