<?php
	if(!isset($_SESSION))
    {
        session_start();
        //ob_start();
    }
    $company_name=$_SESSION['COMPANY_NAME'];
    $month=$_SESSION['MONTH'];
    $year=$_SESSION['YEAR'];
    $user = $_SESSION["status"];

    $date2 = strtotime ($month);
    $month_in_num=$date2;
    $month_in_num=date("m", $month_in_num);

    $monthsql=$month_in_num."/".$year;

    $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

    include('dbconnection.php');
    $oper=$_REQUEST['oper'];

    if($oper=="updateall")
    {
        //echo"hi";
        $empid=$_REQUEST['empid'];
        $todaydate=$_REQUEST['todaydate'];
        $todaydateacess=date('m/d/Y',strtotime($todaydate));
        $NextDateacess = date('m/d/Y', strtotime($todaydate . " +1 days"));
        $PreviousDateacess = date('m/d/Y', strtotime($todaydate . " -1 days"));
        $todaydate=date('Y-m-d',strtotime($todaydate));


        $conn=odbc_connect('payroll','','');
        if (!$conn)
        {
            exit("Connection Failed: " . $conn);
        }

        $sqlgov1="delete from log";
        $w1=odbc_exec($conn,$sqlgov1);

        $sql="SELECT DeviceLogId as srno,userid as EmployeeId,logdate as intime,logDate,DeviceLogId as AttendanceLogId FROM Devicelogs order by DeviceLogId";
        $rs=odbc_exec($conn,$sql);
        if (!$rs)
        {
            exit("Error in SQL");
        }
        $saig=0;
        if ($rs)
        {
            while(odbc_fetch_row($rs))
            {
                $SrNo=odbc_result($rs,"SrNo");

                $LogID=0;
                $LogID1=odbc_result($rs,"EmployeeId");
                //echo"select EmployeeCode from Employees where EmployeeId=$LogID1";
                $sql_empid="select EmployeeCode from Employees where EmployeeId=$LogID1";
                 $rsempid=odbc_exec($conn,$sql_empid);

                 while(odbc_fetch_row($rsempid))
                {
                  $LogID=odbc_result($rsempid,"EmployeeCode");
                }



                $sql_q="Select * from log where logid='$LogID'";
                $rs1=odbc_exec($conn,$sql_q);
                if (!$rs1)
                {
                   exit("Error in SQL");
                }
                else
                {

                    $LogDate=date('Y-m-d',strtotime(odbc_result($rs,"AttendanceDate")));
                    $Logtime=odbc_result($rs,"InTime");

                    $LogDate=substr($LogDate,0,10);

                    //echo"insert into log (logid,logdate,logtime)values ('$LogID',#$LogDate#,'$Logtime')";
                    $sqlgov="insert into log (logid,logdate,logtime)values ('$LogID',#$LogDate#,#$Logtime#)";
                    $q1=odbc_exec($conn,$sqlgov);
                    $Logtime=odbc_result($rs,"OutTime");

                    //echo"insert into log (logid,logdate,logtime)values ('$LogID',#$LogDate#,#$Logtime#)";
                    $sqlgov1="insert into log (logid,logdate,logtime)values ('$LogID',#$LogDate#,#$Logtime#)";
                    $q2=odbc_exec($conn,$sqlgov1);
                }


            }

             if($q2)
             {
               echo "Attendance Updation Process Completed";
             }
             else
             {
               echo "error";
             }


            //////////////////////////////
            //echo $IN1;
            //echo "in".$IN1;
            //echo "out".$OUT1;

        }
        //////////////////////////////////////////
        /////////////////////////
        else
        {

        }
    /////////////////////////////
    }
    ?>