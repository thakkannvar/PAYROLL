<?php

$conn=odbc_connect('payroll','','arms2721954');
        if (!$conn)
        {
            exit("Connection Failed: " . $conn);
        }
        else
        {
            echo "connected<br>";
        }

         $sql="SELECT cardno,punchtime,punchdate FROM tran_punch where cardno = '00000017' and punchdate>='01/04/2025' order by cardno,punchdate,punchtime";
    //$sql="SELECT 0 as srno,logdatetime as logtime,LogDateTime as LogDate,0 as LogID FROM dbo.Logs where EmployeeCode = '$empid' order by LogDateTime";
        $rs=odbc_exec($conn,$sql);
        if (!$rs)
        {
            exit("Error in SQL");
        }

         if ($rs)
        {
            while(odbc_fetch_row($rs))
            {
                $cardno=odbc_result($rs,"cardno");
                $punchtime=odbc_result($rs,"punchtime");
                $punchdate=odbc_result($rs,"punchdate");

                echo $cardno."---".$punchtime."----".$punchdate."<br>";
             }
        }        

?>