<?php
// salary_register_and_abstract.php
// PHP 5.6 compatible. Uses mysql_* functions.
// Assumes dbconnection.php exists and sets up mysql connection.

// ---------------- session & basic checks ----------------
@session_start();
$company_name = isset($_SESSION['COMPANY_NAME']) ? $_SESSION['COMPANY_NAME'] : '';
$month = isset($_SESSION['MONTH']) ? $_SESSION['MONTH'] : '';
$year  = isset($_SESSION['YEAR'])  ? $_SESSION['YEAR'] : '';

if (!$company_name || !$month || !$year) {
    die('Missing session values: COMPANY_NAME, MONTH or YEAR.');
}

$date2 = strtotime('01-'.$month.'-'.$year);
$month_in_num = date('m', $date2);
$monthsql = $month_in_num . "/" . $year;   // eg "07/2025"

        $num_of_days =date('t',strtotime('01-'.$month.'-'.$year));

$datesql  = $year . "-" . $month_in_num . "-01";

// ---------------- includes ----------------
include('dbconnection.php'); // your DB connection (mysql_*)

// ---------------- account numbers (replace with actuals if needed) ----------------
$acctNos = array(
    "PUC ARTS"   => "13858",
    "PUC COMMERCE"    => "13858",
    "DEGREE ARTS"=> "13858",
    "DEGREE COMMERCE" => "13858",
    "BBA"    => "13858",
    "BELGAUM"    => "13858",
    "BCOM"    => "13858",
    "BCA"    => "14270",
    "PU"    => "14270",
    "PG"    => "14270",
    "DEGREE"    => "14270",
    "GSS OFFICE"    => "14270",
    "BHANDARI HIGH SCHOOL"    => "5170",
    "BHANDARI PRIMARY SCHOOL"    => "5170",
    "BHANDARI BALWADI SCHOOL"    => "5170",
    "SKE STAFF"    => "14270",
    "SKE DRIVER"    => "14270",
    "SWADHYAY VIDYA MANDIR"    => "8859",
    "THALAWADI SCHOOL"    => "23538",
    "VM Shanbhag High School"    => "5168",
    "VM Shanbhag Primary"    => "5170",
    "VM Shanbhag Balwadi"    => "5169",


);




 // one account for PF, ESI, PT


// ---------------- helper ----------------
function nz($v) { return ($v === '' || $v === null) ? 0 : $v; }
function safe_num($v) { return floatval(str_replace(',', '', nz($v))); }

// ---------------- fetch branches for this company ----------------
$branch_q = "SELECT Sno, Name, ShortName, cmpwagebit FROM db_branchmaster
             WHERE CompanyName = '".mysql_real_escape_string($company_name)."'
             ORDER BY Sno";
$branch_rs = mysql_query($branch_q);
if (!$branch_rs) {
    die("Branch query error: " . mysql_error());
}
$branches = array();
while ($b = mysql_fetch_assoc($branch_rs)) {
    $branches[] = $b['Name'];
}
if (count($branches) == 0) die("No branches found for company: " . htmlspecialchars($company_name));

// ---------------- prepare accumulators for abstract (per branch) ----------------
$abstract = array();
foreach ($branches as $br) {
    $abstract[$br] = array(
        'salary' => 0,      // payable salary sum (Newallowance2)
        'esi_staff' => 0,
        'esi_mgmt'  => 0,
        'pf_staff'  => 0,
        'pf_eps'    => 0,
        'pf_epf'    => 0,
        'pf_edli'   => 0,
        'pf_admin'  => 0,
        'pf_mgmt'   => 0,   // slab-based MgmtPF
        'pt'        => 0
    );
}

// Also grand totals placeholder (we'll compute properly later)
$grand = array();
foreach ($abstract as $k=>$v) { $grand[$k] = 0; } // not used; we'll compute grand later

// ---------------- HTML header ----------------
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title><?php echo htmlspecialchars($company_name); ?> - Salary Abstract (<?php echo htmlspecialchars($month . "/" . $year); ?>)</title>
<style>
body { font-family: Calibri, Arial, sans-serif; font-size:14px; }
table { border-collapse: collapse; width: 700px; margin: 10px auto; }
th, td { border:1px solid #000; padding:4px; }
th { background:#eef; text-align:center; }
.right { text-align:right; }
.center { text-align:center; }
.small { font-size:11px; }
h2 { text-align:center; }
.branch-title { margin-top:18px; text-align:center; font-weight:bold; }
</style>
</head>
<body>

<h2><?php echo htmlspecialchars($company_name); ?> — Salary Register & Abstract</h2>
<div style="text-align:center; margin-bottom:10px;">Month: <strong><?php echo htmlspecialchars($month . " / " . $year); ?></strong></div>

<?php



// ---------------- loop branches & produce detailed wage register per branch --------------
foreach ($branches as $branch) {


    if (trim($company_name) === 'GOVINDRAM SEKSARIA SCIENCE COLLEGE, BELAGAVI') 

{
$commonAcct = "14270";
}
if($company_name=='RPD COLLEGE BELAGAVI')

{
    $commonAcct = "13858";

}
if($branch=='VM Shanbhag Balwadi')

{
$commonAcct = "5169";
}
if($branch=='VM Shanbhag Primary')

{
    $commonAcct = "5170";

}


if($branch=='VM Shanbhag High School')

{
    $commonAcct = "5170";

}
if (trim($company_name) === 'SOUTH KONKAN EDUCATION SOCIETY')

{
$commonAcct = "14270";
}
if($branch=='BHANDARI HIGH SCHOOL')

{
    $commonAcct = "5170";

}
if($branch=='BHANDARI PRIMARY SCHOOL')

{
    $commonAcct = "5170";

}
if($branch=='BHANDARI BALWADI SCHOOL')

{
    $commonAcct = "5170";

}
if($company_name=='Swadhyay Vidya Mandir')
{
    $commonAcct = "8859";

}

if($company_name=='Thalakwadi High School')

{
   $commonAcct = "23538";

}

if($company_name=='Vaikunt Mukund Shanbhag Marathi School')

{
   $commonAcct = "5170";
}

    // Print branch header

    // Query employees & monthly wage rows for this branch and month
    $sql = "SELECT 
            e.Bank_AccountNo, e.id, e.name, e.Designation, e.Employee_PFno, e.Employee_ESIno, e.JoinDate,
            m.Basic, m.da, m.Add_Arrears, m.MonthlyWage, m.Present, m.leave1, m.Holiday, m.Weeklyoff, 
            m.Absent, m.OTWorkedHrs, m.LTDoubleHrs, m.LTSingleHrs, m.OTAmount, m.LTSingleAmt, m.LTDoubleAmt, 
            m.Add_AttenAllowance, m.Add_ProdAllowance, m.Add_ConvAllowance, m.Add_SpAllowance, m.Add_TeaAllowance, 
            m.Add_MedAllowance, m.Add_OtherAllowance, m.GrossAmt, m.pf, m.esi, m.Ded_Advance, m.ProfTax, 
            m.Ded_Other, m.Ded_TDS, m.Ded_LIC, m.TotalDeductions, m.paymentadjust, m.Ded_RDAmount,
            e.hra AS emp_hra, e.Medical_Allowance AS emp_med, m.Ded_mobcharges, m.Ded_otherpmtdeduct,
            e.Basic AS BASIC, e.da AS DA, e.Bank_AccountNo,e.PFExempt,emp_tmp_pmt,e.Other_Allowance,m.DaysInMonth
        FROM db_employeemaster e, db_monthlywage m
        WHERE m.month1 = '".mysql_real_escape_string($monthsql)."'
          AND (e.LeftDate IS NULL OR e.LeftDate >= '".mysql_real_escape_string($datesql)."' OR e.LeftDate = '0000-00-00')
          AND e.id = m.id
          AND m.BranchName = '".mysql_real_escape_string($branch)."'
          AND e.CompanyName = '".mysql_real_escape_string($company_name)."'
          AND e.CompanyName = m.CompanyName
        ORDER BY e.id";

    $rs = mysql_query($sql);
    if (!$rs) {
        continue;
    }

    // If no employees for this branch, show message and continue
    if (mysql_num_rows($rs) == 0) {
       
        continue;
    }

    // Print detailed table header (columns similar to your wage register)
   
    // branch level totals for detailed display (optional)
    $branchTotals = array_fill_keys(array(
        'Basic','DA','BasicDA','hra','medical','gross','payable','lwp','pf','esi','pt',
        'ded_total','netpay'
    ), 0);

    // Loop employees
    while ($row = mysql_fetch_assoc($rs)) {
        // fetch fields safely
        $eid = $row['id'];
        $JoinDate = $row['JoinDate'];
        $Basic = safe_num($row['Basic']);       // monthly wage Basic (m.Basic)
        $da = safe_num($row['da']);             // monthly wage da (m.da)
        $Ded_TDS = safe_num($row['Ded_TDS']);             // monthly wage da (m.da)
        $emp_Basic = safe_num($row['BASIC']);   // e.Basic (employee master)
        $emp_DA = safe_num($row['DA']);         // e.da
        $Other_Allowance = safe_num($row['Other_Allowance']);         // e.da
        $emp_hra_default = safe_num($row['emp_hra']);
        // IMPORTANT: keep emp_tmp_pmt as string (don't cast to number)
        $emp_tmp_pmt = isset($row['emp_tmp_pmt']) ? trim($row['emp_tmp_pmt']) : '';
        $emp_med_default = safe_num($row['emp_med']);
        $PFExempt = safe_num($row['PFExempt']);
        $DaysInMonth = safe_num($row['DaysInMonth']);
        $Weeklyoff = safe_num($row['Weeklyoff']);

        // check overrides in db_empsalary_log (latest)
        $hra = $emp_hra_default;
        $medical_allow = $emp_med_default;
        $ovq = "SELECT Medical_Allowance, hra FROM db_empsalary_log
                WHERE CompanyName='".mysql_real_escape_string($company_name)."'
                  AND BranchName='".mysql_real_escape_string($branch)."'
                  AND emp_id='".mysql_real_escape_string($eid)."'
                ORDER BY modifydate DESC LIMIT 1";
        $ovrs = mysql_query($ovq);
        if ($ovrs && mysql_num_rows($ovrs) > 0) {
            $ovr = mysql_fetch_assoc($ovrs);
            if ($ovr['Medical_Allowance'] !== '' && $ovr['hra'] !== '') {
                $medical_allow = safe_num($ovr['Medical_Allowance']);
                $hra = safe_num($ovr['hra']);
            }
        }

        // attendance
        $Present = safe_num($row['Present']);
        $leave1  = safe_num($row['leave1']);
       // $Absent  = safe_num($row['Absent']);
       $total_attendance=$DaysInMonth-$Weeklyoff;
        if ($total_attendance <= 0) $total_attendance = 1; // avoid div by zero

        // Newallowance (monthly Basic+DA + hra + medical)
        $Newallowance = $Basic + $da + $hra + $medical_allow;
        // newgrosstotal uses employee master BASIC + DA + hra + med (as per original script)
        $newgrosstotal = $emp_Basic + $emp_DA + $hra + $medical_allow;


        ////////////////////////////////////

        // ====== FETCH ATTENDANCE DATA ======
    $sql122 = mysql_query("
        SELECT * 
        FROM monthlychildattend 
        WHERE CompanyName = '$company_name' 
          AND BranchName  = '$branch' 
          AND ID          = '$eid' 
          AND Month       = '$monthsql'
    ");

     

    $num11 = mysql_num_rows($sql122);

    // Initialize attendance counters
    $p_count = $cl_count = $cl1_count = $pl1_count = $ab_count = $h_count = $t_count = $ml_count = 0;
    $lev = $lev1 = $pp = $hpc_count = $a_count = $Absent=$hpc_count=$vl_count = $vl1_count=0;

    if ($num11 > 0) {
        while ($row122 = mysql_fetch_array($sql122)) {
            for ($j = 1; $j <= $num_of_days; $j++) { 
                $val = strtoupper(trim($row122['D' . $j])); 

                // Convert PL → CL
                if ($val == "PL") $val = "CL";

                if ($val == "P") $p_count++;
                if ($val == "HOL.") $h_count++;
                if ($val == "T") $t_count++;
                if ($val == "ML") $ml_count++;
                if ($val == "A") $ab_count++;
                if ($val == "CL") $cl_count++;
                if ($val == "CL/2") $cl1_count += 0.5;
                if ($val == "PL/2") $pl1_count += 0.5;
                if ($val == "P/2") $hpc_count += 0.5;
                 if ($val == "VL") $vl_count++;
                if ($val == "VL/2") $vl1_count += 0.5;
                                if ($val == "V/2") $vpc_count += 0.5;

              //  echo $ab_count;
            }

$Absent=$hpc_count+$ab_count+$vpc_count;
        }
    }


        // LWP deduction: proportion of newgrosstotal
        if ($Absent > 0) {
            $LWA_deduct = ($newgrosstotal / $total_attendance) * $Absent;
            $LWA_deduct1 = round($LWA_deduct);
            // Newallowance1: newgrosstotal minus LWP
            $Newallowance1 = round($newgrosstotal - $LWA_deduct);
            $Newallowance2 = round($Newallowance1);
        } else {
            $LWA_deduct1 = 0;
            $Newallowance1 = $Newallowance;
            $Newallowance2 = round($Newallowance1);
        }

        // HRA and medical split logic (as in original)
        if ($Absent > 0) {
            $tbasicda = $Basic + $da;
            $tbasicda1 = round($tbasicda);
            $hra_calc = $Newallowance1 - $tbasicda;
            $hranew = $hra_calc / 2;
            $hra1 = round($hranew);

            $medical_calc = $Newallowance1 - $tbasicda;
            $medicalnew = $medical_calc / 2;
            $medical1 = round($medicalnew);
        } else {
            $tbasicda = $Basic + $da;
            $tbasicda1 = round($tbasicda);
            $hra1 = round($hra); // as per employee/default
            $medical1 = round($medical_allow);
        }

        // OT/LT logic (as original)
        $OTWorkedHrs = safe_num($row['OTWorkedHrs']);
        $LTDoubleHrs = safe_num($row['LTDoubleHrs']);
        $LTSingleHrs = safe_num($row['LTSingleHrs']);
        $OTAmount = safe_num($row['OTAmount']);
        $LTSingleAmt = safe_num($row['LTSingleAmt']);
        $LTDoubleAmt = safe_num($row['LTDoubleAmt']);

        $otlthours = abs($OTWorkedHrs - $LTDoubleHrs - $LTSingleHrs);
        $Late = ($LTDoubleHrs + ($LTSingleHrs));
        if ($OTWorkedHrs >= $Late) {
            $Otamt = $OTAmount - ($LTSingleAmt + $LTDoubleAmt);
            if ($Otamt < 0) $Otamt = 0;
        } else {
            $Otamt = 0;
        }
        if ($Late > $OTWorkedHrs) {
            $Ltamt = ($LTSingleAmt + $LTDoubleAmt) - $OTAmount;
            if ($Ltamt < 0) $Ltamt = 0;
        } else {
            $Ltamt = 0;
        }

        // allowances
        $Add_AttenAllowance = safe_num($row['Add_AttenAllowance']);
        $Add_ProdAllowance = safe_num($row['Add_ProdAllowance']);
        $Add_ConvAllowance = safe_num($row['Add_ConvAllowance']);
        $Add_SpAllowance = safe_num($row['Add_SpAllowance']);
        $Add_TeaAllowance = safe_num($row['Add_TeaAllowance']);
        $Add_MedAllowance = safe_num($row['Add_MedAllowance']);
        $Add_OtherAllowance = safe_num($row['Add_OtherAllowance']);

        $GrossAmt = safe_num($row['GrossAmt']);
        $pf = safe_num($row['pf']);
        $esi = safe_num($row['esi']);
        $Ded_Advance = safe_num($row['Ded_Advance']);
        $TotalDeductions1 = safe_num($row['TotalDeductions']);
        $ded_dec = safe_num($row['Ded_RDAmount']);
        $Ded_mobcharges = safe_num($row['Ded_mobcharges']);
        $Ded_otherpmtdeduct = safe_num($row['Ded_otherpmtdeduct']);
        $ProfTax = safe_num($row['ProfTax']);
        if ($Ded_Advance == "") $Ded_Advance = 0;

        // total deductions
        $TotalDeductions = $TotalDeductions1 + $ded_dec;
        $totalnetpaynew = ($Newallowance2 - $TotalDeductions);

        // accumulate branch totals for detailed (optional)
        $branchTotals['Basic'] += $Basic;
        $branchTotals['DA'] += $da;
        $branchTotals['BasicDA'] += ($Basic + $da);
        $branchTotals['hra'] += $hra1;
        $branchTotals['medical'] += $medical1;
        $branchTotals['gross'] += $Newallowance;
        $branchTotals['payable'] += $Newallowance2;
        $branchTotals['lwp'] += $LWA_deduct1;
        $branchTotals['pf'] += $pf;
        $branchTotals['esi'] += $esi;
        $branchTotals['pt'] += $ProfTax;
        $branchTotals['ded_total'] += $TotalDeductions;
        $branchTotals['netpay'] += $totalnetpaynew;
$abstract[$branch]['salary'] += $Newallowance2 + $Other_Allowance;


        // ESI
        $esi_staff = round($esi);                 // DB has 0.75% staff share
        $Ded_TDS_new = round(($Ded_TDS *3.25)/0.75);                 // DB has 0.75% staff share
        $esi_mgmt  = round(($esi_staff *3.25)/0.75);  // convert to 3.25%

        $abstract[$branch]['esi_staff'] += $esi_staff;
        $abstract[$branch]['esi_mgmt']  += $esi_mgmt;

        // PF calculations (Basic+DA capped at 15000)
        $pf_wage = $Basic + $da;
        if ($pf_wage > 15000) $pf_wage = 15000;

        // Staff PF (12%) - this is staff contribution and stays as is
        $pf_staff = round($pf_wage * 0.12);

        // Initialize management components (we'll derive these from $MgmtPF below)
        $pf_eps = 0;
        $pf_epf = 0;
        $pf_edli = 0;
        $pf_admin = 0;


        ////////////////////////////////////////



        // ---- slab-based MgmtPF (from db_companystandards) - CALCULATED PER EMPLOYEE ----
        $MgmtPF = 0;
        $Provident_Fund = 0; // staff-side slab result (not used below)
        if ($PFExempt == 0) {
            $std_q = "SELECT * FROM db_companystandards
                      WHERE Branch = '".mysql_real_escape_string($branch)."'
                        AND CompanyName = '".mysql_real_escape_string($company_name)."'
                        AND fdate <= '".mysql_real_escape_string($datesql)."'
                        AND tdate >= '".mysql_real_escape_string($datesql)."'
                      ORDER BY fdate DESC LIMIT 1";
            $std_rs = mysql_query($std_q);
            if ($std_rs && mysql_num_rows($std_rs) > 0) {
                $row23 = mysql_fetch_assoc($std_rs);
                $slab = floatval($row23['PF_Slab']);
                $PFpct = floatval($row23['PF']);   // percent applied for staff part in slab logic
                $MGpct = 13;                        // management percent (fixed 13)
                $sal = $Basic + $da;

                // Base for 'Payable Salary' option should be the payable amount
                $payable_base = $Basic + $da;
 
if ($pf == 0) {
    // If employee PF is zero, management PF should also be zero
    $Provident_Fund = 0;
    $MgmtPF = 0;
} elseif ($pf == 1800) {
    // Special override rule: if PF is 1800, MgmtPF should be 1950
    $Provident_Fund = 1800;
    $MgmtPF = 1950;
} else {
    if (strtolower(trim($emp_tmp_pmt)) == strtolower('Payable Salary')) {
        if ($payable_base > $slab) {
            $Provident_Fund = round($slab * ($PFpct / 100));
            $MgmtPF = ceil($slab * ($MGpct / 100));
        } elseif ($Newallowance2 < $slab) {
            $Provident_Fund = round($Newallowance2 * ($PFpct / 100));
            $MgmtPF = ceil($Newallowance2 * ($MGpct / 100));
        } else {
            $Provident_Fund = round($Newallowance2 * ($PFpct / 100));
            $MgmtPF = ceil($Newallowance2 * ($MGpct / 100));
        }
    } else { // 'Basic DA' or other - base on sal (Basic+DA)
        if ($sal > $slab) {
            $Provident_Fund = round($slab * ($PFpct / 100));
            $MgmtPF = ceil($slab * ($MGpct / 100));
        } elseif ($sal < $slab) {
            $Provident_Fund = round($sal * ($PFpct / 100));
            $MgmtPF = ceil($sal * ($MGpct / 100));
        } else {
            $Provident_Fund = round($sal * ($PFpct / 100));
            $MgmtPF = ceil($sal * ($MGpct / 100));
        }
    }
}


            }
        }

        // ---- derive management breakup from MgmtPF using your requested ratios ----
        if ($MgmtPF != 0) {
            // split MgmtPF proportionally as requested
            $pf_eps   = round(($MgmtPF * 3.67) / 13);
            $pf_epf   = round(($MgmtPF * 8.33) / 13);
            $pf_edli  = round(($MgmtPF * 0.5)  / 13);
            $pf_admin = round(($MgmtPF * 0.5)  / 13);
        }

        // ---- accumulate abstract values ----
        $abstract[$branch]['pf_staff'] += round($pf);  // use DB’s actual staff PF
      //  $abstract[$branch]['pf_staff'] += round($pf_staff);
        $abstract[$branch]['pf_eps']   += round($pf_eps);
        $abstract[$branch]['pf_epf']   += round($pf_epf);
        $abstract[$branch]['pf_edli']  += round($pf_edli);
        $abstract[$branch]['pf_admin'] += round($pf_admin);
        $abstract[$branch]['Ded_TDS_new'] += round($Ded_TDS_new);
        $abstract[$branch]['Ded_TDS'] += round($Ded_TDS);

        // slab-based MgmtPF goes here (store the total MgmtPF)
        $abstract[$branch]['pf_mgmt']  += round($MgmtPF);

        // prof tax
        $abstract[$branch]['pt'] += $ProfTax;

        // ---- print the employee row in detailed table ----
       
    } // end employee loop


} // end branches loop

// ---------------- Now build grand totals for abstract ----------------
$grandTotals = array(
    'salary'=>0,'esi_staff'=>0,'esi_mgmt'=>0,
    'pf_staff'=>0,'pf_eps'=>0,'pf_epf'=>0,'pf_edli'=>0,'pf_admin'=>0,'pf_mgmt'=>0,
    'pt'=>0,'Ded_TDS_new'=>0,'Ded_TDS'=>0
);

// CORRECT accumulation of grand totals (use the keys in $abstract)
foreach ($abstract as $br => $vals) {
    $grandTotals['salary'] += $vals['salary'];
    $grandTotals['esi_staff'] += $vals['esi_staff'];
    $grandTotals['esi_mgmt']  += $vals['esi_mgmt'];
    $grandTotals['pf_staff']  += $vals['pf_staff'];
    $grandTotals['pf_eps']    += $vals['pf_eps'];
    $grandTotals['pf_epf']    += $vals['pf_epf'];
    $grandTotals['pf_edli']   += $vals['pf_edli'];
    $grandTotals['pf_admin']  += $vals['pf_admin'];
    $grandTotals['pf_mgmt']   += $vals['pf_mgmt'];
    $grandTotals['pt']        += $vals['pt'];
    $grandTotals['Ded_TDS_new']        += $vals['Ded_TDS_new'];
    $grandTotals['Ded_TDS']        += $vals['Ded_TDS'];
}

// ------------------- Print Abstract Tables -------------------
echo "<div style='width:1000px; margin:10px auto;'>";

// SALARY (Payable) table
echo "<table>";
echo "<tr><th colspan='3' class='center'>Salary (Payable)</th></tr>";
echo "<tr><th>Particulars</th><th>Payable</th><th>Acct. No.</th></tr>";
foreach ($abstract as $br=>$v) 
{
    echo "<tr><td>".htmlspecialchars($br)."</td><td class='right'>".number_format($v['salary'],0,'.','')."</td><td class='center'>".htmlspecialchars(isset($acctNos[$br]) ? $acctNos[$br] : '')."</td></tr>";
}
echo "<tr style='font-weight:bold;'><td>TOTAL</td><td class='right'>".number_format($grandTotals['salary'],0,'.','')."</td><td class='center'>".htmlspecialchars(isset($acctNos['TOTAL']) ? $acctNos['TOTAL'] : '')."</td></tr>";
echo "</table><br/>";

// ESI table
echo "<table border='1' cellspacing='0' cellpadding='5'>";
echo "<tr><th colspan='7' class='center'>E.S.I. Contribution</th></tr>";
echo "<tr>
        <th>Particulars</th>
        <th>Staff (0.75%)</th>
        <th>Mgmt <br>(3.25%)</th>
        <th>Other  ESI <br>(0.75%)</th>
        <th>Other Mgmt <br>ESI (3.25%)</th>
        <th>Total</th>
        <th>Acct. No.</th>
      </tr>";

$rowCount = count($abstract) + 1; // +1 for TOTAL row
$i = 0;

foreach ($abstract as $br=>$v) {
    $t = $v['esi_staff'] + $v['esi_mgmt'] + $v['Ded_TDS']+$v['Ded_TDS_new'];
    echo "<tr>";
    echo "<td>".htmlspecialchars($br)."</td>";
    echo "<td class='right'>".number_format($v['esi_staff'],0,'.','')."</td>";
    echo "<td class='right'>".number_format($v['esi_mgmt'],0,'.','')."</td>";
    echo "<td class='right'>".number_format($v['Ded_TDS'],0,'.','')."</td>";
    echo "<td class='right'>".number_format($v['Ded_TDS_new'],0,'.','')."</td>";
    echo "<td class='right'>".number_format($t,0,'.','')."</td>";
    echo "<td class='right'>".number_format($commonAcct,0,'.','')."</td>";

    

    echo "</tr>";
    $i++;
}

$esiGrandTotal = $grandTotals['esi_staff'] + $grandTotals['esi_mgmt']+$grandTotals['Ded_TDS']+$grandTotals['Ded_TDS_new'];

echo "<tr style='font-weight:bold;'>";
echo "<td>TOTAL</td>";
echo "<td class='right'>".number_format($grandTotals['esi_staff'],0,'.','')."</td>";
echo "<td class='right'>".number_format($grandTotals['esi_mgmt'],0,'.','')."</td>";
echo "<td class='right'>".number_format($grandTotals['Ded_TDS'],0,'.','')."</td>";
echo "<td class='right'>".number_format($grandTotals['Ded_TDS_new'],0,'.','')."</td>";
echo "<td class='right'>".number_format($esiGrandTotal,0,'.','')."</td>";
// no <td> here, since Acct. No. is already merged
echo "</tr>";

echo "</table><br/>";




echo "<table border='1' cellspacing='0' cellpadding='5'>";
echo "<tr>
        <th rowspan='2'>Institution</th>
        <th colspan='5' class='center'>Management Contribution at 13%</th>
        <th rowspan='2'>Staff <br> contribution <br>P.F. (12%)</th>
        <th rowspan='2'>TOTAL <br> PF AMOUNT <br>TRANSFERABLE <br>TO COLLEGES</th>
        <th rowspan='2'>Acct. No.</th>
      </tr>";
echo "<tr>
        <th>EPS (3.67%)</th>
        <th>EPF (8.33%)</th>
        <th>EDLI (0.5%)</th>
    <th >EPF Admin<br>charges (0.5%)</th>
            <th>Total (Mgmt)</th>
      </tr>";

$rowCount = count($abstract) + 1; // include TOTAL row
$i = 0;

foreach ($abstract as $br=>$v) {
    $pf_eps   = round(($v['pf_mgmt'] * 3.67) / 13);
    $pf_epf   = round(($v['pf_mgmt'] * 8.33) / 13);
    $pf_edli  = round(($v['pf_mgmt'] * 0.5)  / 13);
    $pf_admin = round(($v['pf_mgmt'] * 0.5)  / 13);

    $pfTransfer = $v['pf_mgmt'] + $v['pf_staff'];

    echo "<tr>";
    echo "<td>".htmlspecialchars($br)."</td>";
    echo "<td class='right'>".number_format($pf_eps,0,'.','')."</td>";
    echo "<td class='right'>".number_format($pf_epf,0,'.','')."</td>";
    echo "<td class='right'>".number_format($pf_edli,0,'.','')."</td>";
    echo "<td class='right'>".number_format($pf_admin,0,'.','')."</td>";
    echo "<td class='right'>".number_format($v['pf_mgmt'],0,'.','')."</td>";
    echo "<td class='right'>".number_format($v['pf_staff'],0,'.','')."</td>";
    echo "<td class='right'>".number_format($pfTransfer,0,'.','')."</td>";
    echo "<td class='right'>".number_format($commonAcct,0,'.','')."</td>";

    echo "</tr>"; // 🔑 make sure every row closes
    $i++;
}

// TOTAL row
$grand_pf_eps   = round(($grandTotals['pf_mgmt'] * 3.67) / 13);
$grand_pf_epf   = round(($grandTotals['pf_mgmt'] * 8.33) / 13);
$grand_pf_edli  = round(($grandTotals['pf_mgmt'] * 0.5)  / 13);
$grand_pf_admin = round(($grandTotals['pf_mgmt'] * 0.5)  / 13);
$pfTransferGrand = $grandTotals['pf_mgmt'] + $grandTotals['pf_staff'];

echo "<tr style='font-weight:bold;'>";
echo "<td>TOTAL</td>";
echo "<td class='right'>".number_format($grand_pf_eps,0,'.','')."</td>";
echo "<td class='right'>".number_format($grand_pf_epf,0,'.','')."</td>";
echo "<td class='right'>".number_format($grand_pf_edli,0,'.','')."</td>";
echo "<td class='right'>".number_format($grand_pf_admin,0,'.','')."</td>";
echo "<td class='right'>".number_format($grandTotals['pf_mgmt'],0,'.','')."</td>";
echo "<td class='right'>".number_format($grandTotals['pf_staff'],0,'.','')."</td>";
echo "<td class='right'>".number_format($pfTransferGrand,0,'.','')."</td>";
echo "</tr>";

echo "</table><br/>";
// Remittance line (ESI + PF mgmt)
$remitAmount = $grandTotals['esi_mgmt'] + $grandTotals['pf_mgmt'] +$grandTotals['Ded_TDS_new'];
echo "<div style='width:600px; margin:4px auto;margin:top-2px;'><strong>PLEASE REMIT TOTAL ESI + EPF MANAGEMENT CONTRIBUTION: ".number_format($remitAmount,0,'.','')." to A/c No. 13858   </strong> 
 </div>";
// Professional Tax table


echo "<table border='1'>";
echo "<tr><th colspan='3' class='center'>Professional Tax</th></tr>";
echo "<tr><th>Institution</th><th>Prof. Tax</th><th>Acct. No.</th></tr>";

$rowCount = count($abstract);   // number of branches
$i = 0;
foreach ($abstract as $br => $v) {
    echo "<tr>";
    echo "<td>".htmlspecialchars($br)."</td>";
    echo "<td class='right'>".number_format($v['pt'],0,'.','')."</td>";
    echo "<td class='right'>".number_format($commonAcct,0,'.','')."</td>";
    
    // print account no. only once with rowspan

    echo "</tr>";
    $i++;
}

echo "<tr style='font-weight:bold;'><td>TOTAL</td><td class='right'>".number_format($grandTotals['pt'],0,'.','')."</td><td class='center'>".htmlspecialchars(isset($acctNos['TOTAL'])?$acctNos['TOTAL']:'')."</td></tr>";
echo "</table><br/>";


echo "</div>"; // container div

?>

</body>
</html>
