<?php
        if(!isset($_SESSION))
        {
                session_start();
                //ob_start();
        }
        $company_name=$_SESSION['COMPANY_NAME'];
      include('dbconnection.php');
     $dbnameold='payroll2021';
     $dbnamenew='payroll2022';
?>
<body>
<?php
  $sql1=mysql_query("select * from  $dbnameold.db_employeemaster where companyname='$company_name' and (LeftDate IS NULL OR LeftDate='0000-00-00') order by id");
    if($sql1)
    {
        $c = mysql_num_rows($sql1);
        if($c>0)
        {
            while($r = mysql_fetch_array($sql1))
            {

                $id = $r["id"];

                $sql12=mysql_query("SELECT * FROM $dbnamenew.db_employeemaster WHERE id='$id'");
                $row12=mysql_fetch_array($sql12);
                $OpeingPLnew=$row12['OpeningPL'];
                $EnjoyedPLnew=$row12['EnjoyedPL'];
                $Attendence_Type=$row12['Attendence_Type'];
                

         /*       if($Attendence_Type=='DAILY')
                {
                    $sql12=mysql_query("SELECT COUNT(Today_Status) as presentcount FROM $dbnameold.db_dailyattendance WHERE ID='$id'  AND Today_Status='Present' and CompanyName='$company_name' GROUP BY ID");

                    $row12=mysql_fetch_array($sql12);
                    $presentcount=$row12['presentcount'];

                    $CreditPLnew=round($presentcount/20);
                }
                else if($Attendence_Type=='MONTHLY')
                {
                     $sql12=mysql_query("SELECT COUNT(status) as presentcount FROM $dbnameold.db_monthlyattendance WHERE ID='$id'  AND status='Present' and Company='$company_name' GROUP BY ID");
                    $row12=mysql_fetch_array($sql12);
                    $presentcount=$row12['presentcount'];

                    $CreditPLnew=round($presentcount/20);
                }
                else
                {
                  $CreditPLnew='0.0';
                }*/

                $sql12=mysql_query("SELECT SUM(Working) as presentcount FROM $dbnameold.monthlychildattend WHERE ID='$id' and CompanyName='$company_name' GROUP BY ID");

                    $row12=mysql_fetch_array($sql12);
                    $presentcount=$row12['presentcount'];

                    $CreditPLnew=round($presentcount/20);

                $BalancePLnew=($OpeingPLnew+$CreditPLnew)-$EnjoyedPLnew;

                echo $OpeingPLnew."--".$CreditPLnew."--".$presentcount."--".$BalancePLnew."--".$id."<br>";
                if($sql1)
                {              
                  $sql=mysql_query("Update $dbnamenew.db_employeemaster set CreditPL='$CreditPLnew',BalancePL='$BalancePLnew' where ID='$id' and companyname='$company_name'");               
                }
            }
            if($sql)
            {
            ?>
             <script>alert("Updated Successful");
             // window.location.href='companyhome.php';
                </script>
             <?
            }
            else
            {
                ?>
             <script>alert("Not Updated");
              //window.location.href='companyhome.php';
                </script>
             <?
            }

        }
    }
?>
</body>
</html>