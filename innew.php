<?php
if (!isset($_SESSION)) {
    session_start();
}

// Database connection
include('dbconnection.php');

// Fetch session data
$company_name = isset($_SESSION['COMPANY_NAME']) ? $_SESSION['COMPANY_NAME'] : '';
$month = isset($_SESSION['MONTH']) ? $_SESSION['MONTH'] : '';
$year = isset($_SESSION['YEAR']) ? $_SESSION['YEAR'] : '';
$user = isset($_SESSION['status']) ? $_SESSION['status'] : '';
$date2 = strtotime($month);
$month_in_num = date("m", $date2);
$num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
$monthsql = $month_in_num . "/" . $year;

// Get request parameters
$empid = isset($_REQUEST['empid']) ? $_REQUEST['empid'] : '';
$oper = isset($_REQUEST['oper']) ? $_REQUEST['oper'] : '';
$emp = isset($_REQUEST['emp']) ? $_REQUEST['emp'] : '';

// Styling
echo '<style type="text/css">
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 0 auto;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #C4E1FF;
        }
      </style>';

if ($oper === 'viewdetails') {
    echo "<table>
            <thead>
                <tr><th colspan='" . ($num_of_days + 1) . "'>$company_name</th></tr>
                <tr><th colspan='" . ($num_of_days + 1) . "'>TIME REGISTER FOR THE MONTH: $month</th></tr>
                <tr><th colspan='" . ($num_of_days + 1) . "'>TIME SHEET NAME: $empid</th></tr>
                <tr>
                    <th>DAY</th>";

    // Generate days of the month headers dynamically
    for ($i = 1; $i <= $num_of_days; $i++) {
        echo "<th>$i</th>";
    }
    echo "</tr>
            </thead>
            <tbody>";

    // SQL query
    if (empty($empid)) {
        $sql = "SELECT b.Name, STR_TO_DATE(CONCAT('$year-$month_in_num-', Today_date), '%Y-%m-%d') AS FullDate, in1, out1, totalworking, Today_status 
                FROM db_dailyattendance a
                JOIN db_employeemaster b ON a.id = b.id
                WHERE b.name = '$emp' AND b.Status = '$user' AND b.companyname = '$company_name' AND a.Month = '$monthsql'
                ORDER BY today_date, b.id";
    } else {
        $sql = "SELECT b.Name, STR_TO_DATE(CONCAT('$year-$month_in_num-', Today_date), '%Y-%m-%d') AS FullDate, in1, out1, totalworking, Today_status 
                FROM db_dailyattendance a
                JOIN db_employeemaster b ON a.id = b.id
                WHERE b.TimeSheet = '$empid' AND b.Status = '$user' AND b.companyname = '$company_name' AND a.Month = '$monthsql'
                ORDER BY today_date, b.id";
    }

    // Debug the SQL query
   // echo "<p>Query: $sql</p>";

    $result = mysql_query($sql);

    // Initialize attendance data
    $attendance = array();
    for ($i = 1; $i <= $num_of_days; $i++) {
        $attendance[$i] = array(
            'status' => '-',
            'in_time' => '-',
            'out_time' => '-',
            'total_time' => '-'
        );
    }

    // Map attendance data to correct day
    while ($row = mysql_fetch_array($result)) {
        $day = (int)date("j", strtotime($row['FullDate'])); // Get day of the month

        // Debugging each record
      //  echo "<p>Mapping day $day: " . json_encode($row) . "</p>";

        $attendance[$day] = array(
            'status' => $row['Today_status'] === 'Present' ? 'P' : ($row['Today_status'] === 'Absent' ? 'AB' : $row['Today_status']),
            'in_time' => $row['in1'],
            'out_time' => $row['out1'],
            'total_time' => $row['totalworking']
        );
    }

    // Populate table rows dynamically based on total days in the month
    $fields = array(
        'status' => 'Status',
        'in_time' => 'IN TIME',
        'out_time' => 'OUT TIME',
        'total_time' => 'TOTAL TIME'
    );

    foreach ($fields as $key => $label) {
        echo "<tr><td>$label</td>";
        for ($i = 1; $i <= $num_of_days; $i++) {
            echo "<td>" . $attendance[$i][$key] . "</td>";
        }
        echo "</tr>";
    }

    echo "</tbody></table>";
}
?>
