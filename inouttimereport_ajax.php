<?php
if (!isset($_SESSION)) {
    session_start();
    //ob_start();
}
?>
<style type="text/css">
    tr:hover {
        background-color: #C4E1FF;
    }
</style>
<?php
$company_name = $_SESSION['COMPANY_NAME'];
$month = $_SESSION['MONTH'];
$year = $_SESSION['YEAR'];
$user = $_SESSION["status"];
$date2 = strtotime($month);
$month_in_num = $date2;
$month_in_num = date("m", $month_in_num);
$num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
$monthsql = $month_in_num . "/" . $year;

include('dbconnection.php');
include('paging.php');

$empid = $_REQUEST['empid'];
$branch = $_REQUEST['branch'];
$oper = $_REQUEST['oper'];
$emp = $_REQUEST['emp'];

if ($oper == 'getsubcode') {
    $term = strip_tags(substr($_GET['searchit'], 0, 100));
    $term = mysql_escape_string($term);
    $result3 = mysql_query("Select sno as id,timesheetname as Name from db_timesheet where companyname='$company_name' and TimeSheetName like '$term%' order by TimeSheetName");
    $n = mysql_num_rows($result3);
    $str = "<select size='10' class='select-list' id='selectcompanyname' name='selectcompanyname' onchange='setfield(this.value);' style='width:300px;'>";
    if ($n > 0) {
        while ($rs = mysql_fetch_array($result3)) {
            $id = $rs['id'];
            $name = $rs['Name'];
            $str .= "<option value='$id'>$name--$id</option>";
        }
    } else {
        $str .= "<option value='-1'>No Records Found.</option>";
    }
    $str .= "</select>";
    echo "$str";
}

if ($oper == 'viewdetails') {
    ?>
    <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
        <thead>
        <tr><th colspan="16" align="center"><?php echo $company_name; ?></th></tr>
        <tr><th colspan="16" align="center"><?php echo $address; ?></th></tr>
        <tr><th colspan="16" align="center">TIME REGISTER FOR THE MONTH : <?php echo $month; ?></th></tr>
        <tr><th colspan="16" align="center">TIME SHEET NAME : <?php echo $empid; ?></th></tr>
        <tr><td colspan="16">--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
        <tr>
            <td align="left">NAME</td>
            <td align="left">O/W</td>
            <td align="center">DAY</td>
            <td align="center">Status</td>
            <td align="center">IN TIME</td>
            <td align="center">OUT TIME</td>
            <td align="center">IN TIME</td>
            <td align="center">OUT TIME</td>
            <td align="center">IN TIME</td>
            <td align="center">OUT TIME</td>
            <td align="center">IN TIME</td>
            <td align="center">OUT TIME</td>
            <td align="center">TOTAL TIME</td>
            <td align="center">OVER TIME</td>
            <td align="center">LATE TIME</td>
        </tr>
        <tr><td colspan="16">--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
        </thead>
    <?php

    if (!function_exists('format_time')) {
        function format_time($seconds) {
            $hours = floor($seconds / 3600);
            $minutes = floor(($seconds % 3600) / 60);
            if ($hours > 0 && $minutes > 0) {
                return "$hours hr $minutes min";
            } elseif ($hours > 0) {
                return "$hours hr";
            } else {
                return "$minutes min";
            }
        }
    }

    if (!function_exists('normalize_time')) {
        function normalize_time($time) {
            if (strpos($time, ':') === false) {
                return $time . ":00";
            } elseif (strpos($time, '.') !== false) {
                list($h, $m) = explode('.', $time);
                return $h . ':' . str_pad(round(($m / 100) * 60), 2, '0', STR_PAD_LEFT);
            }
            return $time;
        }
    }

    if (!function_exists('format_minutes')) {
        function format_minutes($minutes) {
            $h = floor($minutes / 60);
            $m = $minutes % 60;
            return ($h > 0 ? "$h hrs " : "") . "$m min";
        }
    }

    if ($empid == "") 
    {
        $sql1 = mysql_query("select b.TimeSheet,b.Name,Today_date,in1,out1,in2,out2,in3,out3,in4,out4,totalworking,ot,lt_double,Today_status,b.Balancepl as Balance_pl,b.staff_worker from db_dailyattendance a, db_employeemaster b where a.companyname=b.companyname and b.name='$emp' and b.name=a.name and b.Status='$user' and b.companyname='$company_name' and a.Month='$monthsql' and b.BranchName='$branch' order by today_date");
    
    } else {
        $sql1 = mysql_query("select b.TimeSheet,b.Name,Today_date,in1,out1,in2,out2,in3,out3,in4,out4,totalworking,ot,lt_double,Today_status,b.Balancepl as Balance_pl,b.staff_worker from db_dailyattendance a, db_employeemaster b where a.companyname=b.companyname and b.TimeSheet='$empid' and b.Status='$user' and b.companyname='$company_name' and a.Month='$monthsql' and b.BranchName='$branch' and b.BranchName=a.BranchName and b.TimeSheet=a.TimeSheet and b.id=a.id order by today_date");
     
    }

    while ($row1 = mysql_fetch_array($sql1)) {
        $Name = $row1['Name'];
        $TimeSheet = $row1['TimeSheet'];
        $Today_date = $row1['Today_date'];
        $staff_worker = $row1['staff_worker'];
        $in1 = $row1['in1'];
        $out1 = $row1['out1'];
        $in2 = $row1['in2'];
        $out2 = $row1['out2'];
        $in3 = $row1['in3'];
        $out3 = $row1['out3'];
        $in4 = $row1['in4'];
        $out4 = $row1['out4'];
        $totalworking = $row1['totalworking'];
        $ot = $row1['ot'];
        $lt_double = $row1['lt_double'];
        $Today_status = $row1['Today_status'];
        if($Today_status=='Absent')
        {
            $Today_status='LWP';
        }
        else
        {
           $Today_status=$Today_status;
 
        }
        $Balance_pl = $row1['Balance_pl'];

        $sql11 = mysql_query("select * from db_timesheet WHERE companyname='$company_name' and TimeSheetName='$TimeSheet' ");
        while ($row11 = mysql_fetch_array($sql11)) {
            $fromtime = $row11['fromtime'];
            $totime = $row11['totime'];
            $sattimefrom = $row11['sattimefrom'];
            $sattimeto = $row11['sattimeto'];

            $day_of_week = date('N', strtotime($Today_date));
            $scheduled_from = ($day_of_week == 6) ? $sattimefrom : $fromtime;
            $scheduled_to = ($day_of_week == 6) ? $sattimeto : $totime;

            $in1_time = strtotime($in1);
            $out1_time = strtotime($out1);
            $from_time = strtotime($scheduled_from);
            $to_time = strtotime($scheduled_to);

            $actual_worked_seconds = max(0, $out1_time - $in1_time);
            $scheduled_seconds = max(0, $to_time - $from_time);

            if ($actual_worked_seconds > $scheduled_seconds) {
                $ot_seconds = $actual_worked_seconds - $scheduled_seconds;
                $total_working_seconds = $scheduled_seconds;
            } else {
                $ot_seconds = 0;
                $total_working_seconds = $actual_worked_seconds;
            }

            $total_working_hours = format_time($total_working_seconds);
            $overtime_hours = format_time($ot_seconds);

            // Late time calculation with 00:00:00 condition
            $late = 0;
            if (trim($in1) != "00:00:00" && trim($out1) != "00:00:00") {
                $expected_in = normalize_time($scheduled_from);
                $expected_out = normalize_time($scheduled_to);
                $actual_in = normalize_time(trim($in1));
                $actual_out = normalize_time(trim($out1));

                $late_minutes = (strtotime($actual_in) > strtotime($expected_in)) ? round((strtotime($actual_in) - strtotime($expected_in)) / 60) : 0;
                $early_out_minutes = (strtotime($actual_out) < strtotime($expected_out)) ? round((strtotime($expected_out) - strtotime($actual_out)) / 60) : 0;
                $late = $late_minutes + $early_out_minutes;
            }
            ?>
            <tr style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;">
                <td align="left"><?php echo $Name; ?></td>
                <td align="center"><?php echo $staff_worker; ?></td>
                <td align="center"><?php echo $Today_date; ?></td>
                <td align="center"><?php echo $Today_status; ?></td>
                <td align="center"><?php echo $in1; ?></td>
                <td align="center"><?php echo $out1; ?></td>
                <td align="center"><?php echo $in2; ?></td>
                <td align="center"><?php echo $out2; ?></td>
                <td align="center"><?php echo $in3; ?></td>
                <td align="center"><?php echo $out3; ?></td>
                <td align="center"><?php echo $in4; ?></td>
                <td align="center"><?php echo $out4; ?></td>
                <td align="center"><?php echo $totalworking; ?></td>
                <td align="center"><?php echo $overtime_hours; ?></td>
                <td align="center"><?php echo format_minutes($late); ?></td>
            </tr>
            <?php
        }
    }
    echo "</table>";
}
?>
