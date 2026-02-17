<?php
// ================== DB Connection ===================|
include("dbconnection.php");

// ================== Input Values ===================
$monthsql     = isset($_GET['monthsql']) ? $_GET['monthsql'] : "07/2025"; // e.g. "07/2025"
$company_name = isset($_GET['company']) ? $_GET['company'] : "RPD COLLEGE BELAGAVI";

echo "<h2>".htmlspecialchars($company_name)."</h2>";
echo "<h3>Salary Abstract Report - ".htmlspecialchars($monthsql)."</h3>";
echo "<h4>Branch Wise Report</h4>";

// ------------------- Branch Master -------------------
$branch_q = "
    SELECT Sno, Name, ShortName, cmpwagebit
    FROM db_branchmaster
    WHERE CompanyName = '".mysql_real_escape_string($company_name)."'
    ORDER BY Sno";
$branch_res = mysql_query($branch_q) or die(mysql_error());

// Build branch list with account numbers
$branches = array();
while ($b = mysql_fetch_assoc($branch_res)) {
    $key = $b['Name'];
    $branches[$key] = array(
        'name' => $b['Name'],
        'short' => $b['ShortName'],
        'acct' => $b['cmpwagebit']
    );
}

// Helper to safely format money
function fmt2($n) {
    return number_format((float)$n, 2);
}

// ================== SALARY ABSTRACT ===================
echo "<h3>Salary Abstract</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Branch</th><th style='text-align:right;'>Salary</th><th>Acct. No.</th></tr>";

$salary_total = 0;

foreach ($branches as $branchName => $meta) {
    // NOTE: If you want NET/PAYABLE instead of GrossAmt:
    // Salary as NET:  SUM(m.GrossAmt - m.TotalDeductions)  (ensure TotalDeductions has all parts)
    // Salary as PAYABLE: add/adjust as per your wage logic
    $q = mysql_query("
        SELECT SUM(m.GrossAmt) AS salary, MAX(e.Bank_AccountNo) AS acctno
        FROM db_monthlywage m
        JOIN db_employeemaster e ON e.id = m.id
        WHERE m.month1 = '".mysql_real_escape_string($monthsql)."'
          AND e.CompanyName = '".mysql_real_escape_string($company_name)."'
          AND m.BranchName = '".mysql_real_escape_string($branchName)."'
    ") or die(mysql_error());


    $row = mysql_fetch_assoc($q);
    $salary = (float)$row['salary'];
    $acctno = $meta['acct']; // use branch master account number

    echo "<tr>
        <td>".htmlspecialchars($branchName)."</td>
        <td align='right'>".fmt2($salary)."</td>
        <td>".htmlspecialchars($acctno)."</td>
    </tr>";

    $salary_total += $salary;
}
echo "<tr><td><b>TOTAL</b></td>
<td align='right'><b>".fmt2($salary_total)."</b></td><td></td></tr>";
echo "</table><br>";


// ================== ESI CONTRIBUTION ===================
// Staff value is already in m.esi (0.75%). Mgmt is derived at 3.25%.
echo "<h3>ESI Contribution</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr>
        <th>Branch</th>
        <th style='text-align:right;'>Staff (0.75%)</th>
        <th style='text-align:right;'>Mgmt (3.25%)</th>
        <th style='text-align:right;'>Total</th>
        <th>Acct. No.</th>
      </tr>";

$esi_staff_total = 0;
$esi_mgmt_total  = 0;
$esi_total       = 0;

foreach ($branches as $branchName => $meta) {
    $q = mysql_query("
        SELECT SUM(m.esi) AS esi_staff
        FROM db_monthlywage m
        JOIN db_employeemaster e ON e.id = m.id
        WHERE m.month1 = '".mysql_real_escape_string($monthsql)."'
          AND e.CompanyName = '".mysql_real_escape_string($company_name)."'
          AND m.BranchName = '".mysql_real_escape_string($branchName)."'
    ") or die(mysql_error());

    $row = mysql_fetch_assoc($q);
    $esi_staff = (float)$row['esi_staff']; // already 0.75% amount
    $esi_mgmt  = round($esi_staff * (3.25 / 0.75)); // derive mgmt amount
    $esi_tot   = $esi_staff + $esi_mgmt;

    echo "<tr>
        <td>".htmlspecialchars($branchName)."</td>
        <td align='right'>".fmt2($esi_staff)."</td>
        <td align='right'>".fmt2($esi_mgmt)."</td>
        <td align='right'>".fmt2($esi_tot)."</td>
        <td>".htmlspecialchars($meta['acct'])."</td>
    </tr>";

    $esi_staff_total += $esi_staff;
    $esi_mgmt_total  += $esi_mgmt;
    $esi_total       += $esi_tot;
}

echo "<tr>
<td><b>TOTAL</b></td>
<td align='right'><b>".fmt2($esi_staff_total)."</b></td>
<td align='right'><b>".fmt2($esi_mgmt_total)."</b></td>
<td align='right'><b>".fmt2($esi_total)."</b></td>
<td></td></tr>";
echo "</table><br>";


// ================== PROVIDENT FUND ===================
// m.PF is the staff contribution (12%). Rebuild PF base = staff / 0.12, then split employer: EPS 8.33%, EPF 3.67%, EDLI 0.5%, Admin 0.5%.
echo "<h3>Provident Fund</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr>
    <th>Branch</th>
    <th style='text-align:right;'>EPS (8.33%)</th>
    <th style='text-align:right;'>EPF (3.67%)</th>
    <th style='text-align:right;'>EDLI (0.5%)</th>
    <th style='text-align:right;'>EPF Admin (0.5%)</th>
    <th style='text-align:right;'>Total (Mgmt 13%)</th>
    <th style='text-align:right;'>Staff (12%)</th>
    <th style='text-align:right;'>Total Transfer</th>
    <th>Acct. No.</th>
</tr>";

$pf_eps_total      = 0;
$pf_epf_total      = 0;
$pf_edli_total     = 0;
$pf_admin_total    = 0;
$pf_mgmt_total     = 0;
$pf_staff_total    = 0;
$pf_transfer_total = 0;

foreach ($branches as $branchName => $meta) {
    $q = mysql_query("
        SELECT SUM(m.PF) AS pf_staff
        FROM db_monthlywage m
        JOIN db_employeemaster e ON e.id = m.id
        WHERE m.month1 = '".mysql_real_escape_string($monthsql)."'
          AND e.CompanyName = '".mysql_real_escape_string($company_name)."'
          AND m.BranchName = '".mysql_real_escape_string($branchName)."'
    ") or die(mysql_error());

    $row = mysql_fetch_assoc($q);
    $pf_staff = (float)$row['pf_staff']; // staff 12%

    // Avoid division by zero
    if ($pf_staff <= 0) {
        $eps = $epf = $edli = $admin = $mgmt = $transfer = 0;
    } else {
        $pf_base = $pf_staff / 0.12; // reconstruct base (already capped per employee in payroll)
        // Employer split (corrected: EPS 8.33%, EPF 3.67%)
        $eps   = round($pf_base * 0.0833);
        $epf   = round($pf_base * 0.0367);
        $edli  = round($pf_base * 0.0050);
        $admin = round($pf_base * 0.0050);
        $mgmt  = $eps + $epf + $edli + $admin; // 13%
        $transfer = $mgmt + $pf_staff;
    }

    echo "<tr>
        <td>".htmlspecialchars($branchName)."</td>
        <td align='right'>".fmt2($eps)."</td>
        <td align='right'>".fmt2($epf)."</td>
        <td align='right'>".fmt2($edli)."</td>
        <td align='right'>".fmt2($admin)."</td>
        <td align='right'>".fmt2($mgmt)."</td>
        <td align='right'>".fmt2($pf_staff)."</td>
        <td align='right'>".fmt2($transfer)."</td>
        <td>".htmlspecialchars($meta['acct'])."</td>
    </tr>";

    $pf_eps_total      += $eps;
    $pf_epf_total      += $epf;
    $pf_edli_total     += $edli;
    $pf_admin_total    += $admin;
    $pf_mgmt_total     += $mgmt;
    $pf_staff_total    += $pf_staff;
    $pf_transfer_total += $transfer;
}

echo "<tr>
<td><b>TOTAL</b></td>
<td align='right'><b>".fmt2($pf_eps_total)."</b></td>
<td align='right'><b>".fmt2($pf_epf_total)."</b></td>
<td align='right'><b>".fmt2($pf_edli_total)."</b></td>
<td align='right'><b>".fmt2($pf_admin_total)."</b></td>
<td align='right'><b>".fmt2($pf_mgmt_total)."</b></td>
<td align='right'><b>".fmt2($pf_staff_total)."</b></td>
<td align='right'><b>".fmt2($pf_transfer_total)."</b></td>
<td></td></tr>";
echo "</table><br>";

// Mgmt remittance summary (ESI + PF employer portions)
$grand_remit = $esi_mgmt_total + $pf_mgmt_total;
echo "<p><b>Please remit the Total ESI + EPFO Management Contribution of Rs. ".fmt2($grand_remit)." /- to the respective branch account numbers shown above.</b></p>";


// ================== PROFESSIONAL TAX ===================
echo "<h3>Professional Tax</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Branch</th><th style='text-align:right;'>PT</th><th>Acct. No.</th></tr>";

$pt_total = 0;

foreach ($branches as $branchName => $meta) {
    $q = mysql_query("
        SELECT SUM(m.ProfTax) AS pt
        FROM db_monthlywage m
        JOIN db_employeemaster e ON e.id = m.id
        WHERE m.month1 = '".mysql_real_escape_string($monthsql)."'
          AND e.CompanyName = '".mysql_real_escape_string($company_name)."'
          AND m.BranchName = '".mysql_real_escape_string($branchName)."'
    ") or die(mysql_error());

    $row = mysql_fetch_assoc($q);
    $pt = (float)$row['pt'];

    echo "<tr>
        <td>".htmlspecialchars($branchName)."</td>
        <td align='right'>".fmt2($pt)."</td>
        <td>".htmlspecialchars($meta['acct'])."</td>
    </tr>";

    $pt_total += $pt;
}

echo "<tr>
<td><b>TOTAL</b></td>
<td align='right'><b>".fmt2($pt_total)."</b></td>
<td></td>
</tr>";
echo "</table>";
?>
