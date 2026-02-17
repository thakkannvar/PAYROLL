<?php
  if(!isset($_SESSION))
    {
        session_start();
                //ob_start();
      }
        ?>
      <style type="text/css">


           tr:hover
           {
                    background-color:#C4E1FF;
           }

      </style>
      <?php
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

        $monthsql=$month_in_num."/".$year;
        include('dbconnection.php');
        include('paging.php');
        $empid=$_REQUEST['empid'];
        $oper=$_REQUEST['oper'];
        $emp2=$_REQUEST['emp'];
        $emp1=explode('--', $emp2);
        $empcode=$emp1[0];
        $emp=$emp1[1];
        

if ($month_in_num == 1) {
    $prev_month = "12/" . ($year - 1);
} else {
    $prev_month = str_pad(($month_in_num - 1), 2, "0", STR_PAD_LEFT) . "/" . $year;
}


        if($oper=='getsubcode')
        {
            $term = strip_tags(substr($_GET['searchit'],0, 100));
            $term = mysql_escape_string($term);
           /*$q = strtolower($_GET["q"]);
            if($q==" ")
            {
                $q="";
            }
            $q=trim($q);         */
            //echo "Select * from db_employeemaster where companyname='$company_name' and Name like '$term%' and Status='$user' order by Name";
            $result3=mysql_query("Select sno as id,timesheetname as Name from db_timesheet where companyname='$company_name' and TimeSheetName like '$term%'  order by TimeSheetName");
            $n=mysql_num_rows($result3);
            $str="<select size='10' class='select-list'  id='selectcompanyname' name='selectcompanyname' onchange='setfield(this.value);' style='width:300px;'>";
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
if ($oper == 'viewdetails') {
?>
    <table width="50%" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
    <thead>
        <tr><th colspan="5" align="center"> <?php echo $company_name; ?></th></tr>
          <tr><th colspan="5" align="center">FORM XIV</th></tr>
        <tr><th colspan="5" align="center">(See Rule 76)</th></tr>
        <tr><th colspan="5" align="center">TIME REGISTER FOR THE MONTH: <?php echo $month; ?><?php echo $year; ?></th></tr>
        <tr><th colspan="5" align="center">TIME SHEET NAME: <?php echo $empid; ?></th></tr>
        <tr><td colspan="5">-------------------------------------------------------------------------------------------------------------</td></tr>
        <tr>
            <td align="center" style="width: 5px;">DAY</td>
            <td align="center" style="width: 5px;">Status</td>
            <td align="center" style="width: 5px;">IN TIME</td>
            <td align="center" style="width: 5px;">OUT TIME</td>
            <td align="center" style="width: 5px;">TOTAL TIME</td>
        </tr>
        <tr><td colspan="5">-------------------------------------------------------------------------------------------------------------</td></tr>
    </thead>

    <?php
    // SQL query for getting the employee data
    if ($emp2 == "") 
    {
$sql13 = mysql_query("
    SELECT 
        a.Today_date,b.id, 
        b.Name, 
        CONCAT(a.Today_date, '/', a.Month) AS FullDate,
        in1, out1, in2, out2, in3, out3, in4, out4, 
        TotalWorking, ot, lt_double, Today_status, 
        b.Balancepl AS Balance_pl, 
        b.staff_worker 
    FROM 
        db_dailyattendance a, 
        db_employeemaster b 
    WHERE 
        a.id = b.id 
        AND b.TimeSheet = '$empid' 
        AND b.Status = '$user' 
        AND b.companyname = '$company_name' 
       
        AND (
            (a.Month = '$prev_month' AND a.Today_date >= 26) OR 
            (a.Month = '$monthsql' AND a.Today_date <= 25)
        )
    ORDER BY 
        CASE 
            WHEN a.Month = '$prev_month' THEN 1
            ELSE 2
        END, 
        a.Today_date, 
        b.id
");
    } else
     {
        $sql13 = mysql_query("
    SELECT 
        a.Today_date,b.id, 
        b.Name, 
        CONCAT(a.Today_date, '/', a.Month) AS FullDate,
        in1, out1, in2, out2, in3, out3, in4, out4, 
        TotalWorking, ot, lt_double, Today_status, 
        b.Balancepl AS Balance_pl, 
        b.staff_worker 
    FROM 
        db_dailyattendance a, 
        db_employeemaster b 
    WHERE 
        a.id = b.id 
        AND b.TimeSheet = '$empid' 
        AND b.Status = '$user' 
        AND b.companyname = '$company_name' 
        AND b.id = '$emp1[0]' 
        AND (
            (a.Month = '$prev_month' AND a.Today_date >= 26) OR 
            (a.Month = '$monthsql' AND a.Today_date <= 25)
        )
    ORDER BY 
        CASE 
            WHEN a.Month = '$prev_month' THEN 1
            ELSE 2
        END, 
        a.Today_date, 
        b.id
");

   
    }

    $firstRecord = true;

    // Loop through the attendance records
    while ($row1 = mysql_fetch_array($sql13))
     {
        if ($firstRecord) {
            // Display the employee name only once at the top of the table
            $Name = $row1['Name'];
            $id = $row1['id'];
            $staff_worker = $row1['staff_worker'];
            echo "<tr><td colspan='5' align='left' >Employee Name: $Name &nbsp; $emp1[0] ($staff_worker)</td></tr>";
            $firstRecord = false; // Prevent the employee name from being printed again
        }

    $sql131 = mysql_query("SELECT * from monthlychildattend where ID='$emp1[0]' and CompanyName='$company_name' and Month='$monthsql'");


    while($row11 = mysql_fetch_array($sql131))
     {
           $Present = $row11['Working'];
            $Leave1 = $row11['Leave1'];
             $Holiday = $row11['Holiday'];
             $Absent = $row11['Absent'];
             $WeeklyOff = $row11['WeeklyOff'];
             $Total = $row11['Total'];
            $TotalWorking = $row1['TotalWorking'];

              $total_attendance=$Present+$Leave1+$Holiday;
$Total = isset($Total) ? (float)$Total : 0;
$Absent = isset($Absent) ? (float)$Absent : 0;
$WeeklyOff = isset($WeeklyOff) ? (float)$WeeklyOff : 0;

$total_attendance1 = $Total - $Absent - $WeeklyOff;

              //+$Weeklyoff commented as requested


}
        // Attendance details
        $Today_date = $row1['Today_date'];
        $in1 = $row1['in1'];
        $out1 = $row1['out1'];


        switch ($row1['Today_status']) {
    case 'Present':
        $Today_status = 'P';
        break;
    case 'Absent':
        $Today_status = 'AB';
        break;
    case 'Hol.':
        $Today_status = 'H';
        break;
    case 'Half-Day':
        $Today_status = 'P/2';
        break;
    default:
        $Today_status = $row1['Today_status'];
}    ?>
        <tr>
            <td align="center" style="border: 1px solid;"><?php echo $Today_date; ?>/<?php echo $month_in_num; ?>/<?php echo $year; ?></td>
            <td align="center" style="border: 1px solid;"><?php echo $Today_status; ?></td>
            <td align="center" style="border: 1px solid;"><?php echo $in1; ?></td>
            <td align="center" style="border: 1px solid;"><?php echo $out1; ?></td>
            <td align="center" style="border: 1px solid;"><?php echo $TotalWorking; ?></td>
        </tr>
    <?php
    }
?>
     <tr>
            <td align="center" style="border: 1px solid;"><b>Present Days-</b></td>
    <td align="center" style="border: 1px solid;"><? echo $total_attendance1; ?></td>
            <td align="center" style="border: 1px solid;"></td>
            <td align="center" style="border: 1px solid;"><b>Employee signature-</b></td>
            <td align="center" style="border: 1px solid;"></td>
        </tr>
      
        <?
    ?>
    </table>
<?php

}
?>



