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
        $pmtmp=$_REQUEST['pmtmp'];
        /*if($pmtmp == 1)
        {*/
        ?>
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="6" align="center"><? echo $company_name;?></th></tr>
     <tr><th colspan="5" align="center"><?echo $user;?> EMPLOYEES OVER TIME STATEMENT FOR MONTH <?echo $month;?> / <?echo $year;?></th><td>Page No.</td></tr>
<tr><td colspan="6">------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     <tr>
     <td align="center">ID</td>
     <td align="center">Name of Employees</td>
     <td align="right">BASIC + DA</td>
     <td align="right">OT RATE in (Hrs * 1.5)</td>
     <td align="right">OVERTIME IN HRS</td>
     <td align="right">TOTAL AMOUNT</td>
     </tr>
<tr><td colspan="6">------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     </thead>
        <?
        $totalamount=0;
       /* echo "select m.id,m.Name1,e.Basic,e.DA from db_employeemaster e,db_monthlywage m where e.id=m.id and m.month1='$monthsql' and m.OTWorkedHrs > 0  and Status = 'PMT'"; */
        $sql1=mysql_query("select m.id,m.Name1,e.Basic,e.DA from db_employeemaster e,db_monthlywage m where e.id=m.id and m.month1='$monthsql' and e.CompanyName='$company_name' and m.OTWorkedHrs > 0 and e.Status='$user'");
        while($row1=mysql_fetch_array($sql1))
        {
           $id=$row1['id'];
           $Name=$row1['Name1'];
           $Basic=$row1['Basic'];
           $DA=$row1['DA'];
           $basicda=$Basic + $DA;

        $sql2=mysql_query("select * from db_monthlywage where id='$id' and month1='$monthsql' and OTWorkedHrs > 0");
        $row2=mysql_fetch_array($sql2);
        $basicwage=$row2['Basic'];
        $dawage=$row2['da'];
        $OTWorkedHrs=$row2['OTWorkedHrs'];
        $LTSingleHrs=$row2['LTSingleHrs'];
        $LTDoubleHrs=$row2['LTDoubleHrs'];
        $OTAmount=$row2['OTAmount'];
        $LTDoubleAmt=$row2['LTDoubleAmt'];
        $LTSingleAmt=$row2['LTSingleAmt'];

        $basicdawage=(((($basicwage+$dawage)/26)/8) * 1.5);
        $basicdawage=round($basicdawage,2);
        $otinhrs=$OTWorkedHrs - (($LTSingleHrs)+$LTDoubleHrs);
        $amount=$OTAmount - ($LTDoubleAmt + $LTSingleAmt);
        ?>
        <tbody>
        <tr>
        <td align="center"><?echo $id;?></td><td align="left"><?echo $Name;?></td><td align="right"><?echo number_format($basicda,2);?></td><td align="right"><?echo number_format($basicdawage,2);?></td><td align="right"><?echo number_format($otinhrs,2);?></td><td align="right"><?echo number_format($amount,2);?></td>
        </tr>

        <?
            $totalamount=$totalamount+$amount;
        }
        $totalamount=round($totalamount,2)
      ?>
     <tr><td colspan="6">-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
        <tr>
         <td>GRAND TOTAL</td><td></td><td></td> <td></td> <td></td><td align="right"><?echo number_format($totalamount,2);?></td>
        </tr>
     <tr><td colspan="6">-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
        </tbody>
        </table>

      <?
        //} //end of flag == 1
        /*else
        {
        ?>
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="6" align="center"><? echo $company_name;?></th></tr>
     <tr><th colspan="5" align="center">TEMPORARY EMPLOYEES OVER TIME STATEMENT FOR MONTH <?echo $month;?> / <?echo $year;?></th><td align="right">Page No.</td></tr>
<tr><td colspan="6">------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     <tr>
     <td align="center">ID</td>
     <td align="left">Name of Employees</td>
     <td align="right">BASIC + DA</td>
     <td align="right">OT RATE in (Hrs * 1.5)</td>
     <td align="right">OVERTIME IN HRS</td>
     <td align="right">TOTAL AMOUNT</td>
     </tr>
<tr><td colspan="6">------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     </thead>
        <?
        $totalamount=0;
        $sql1=mysql_query("select m.id,m.Name1,e.Basic,e.DA from db_employeemaster e,db_monthlywage m where e.id=m.id and m.month1='$monthsql'and e.CompanyName='$company_name' and m.OTWorkedHrs > 0 and e.Status='$user'");
        while($row1=mysql_fetch_array($sql1))
        {
           $id=$row1['id'];
           $Name=$row1['Name1'];
           $Basic=$row1['Basic'];
           $DA=$row1['DA'];
           $basicda=$Basic + $DA;

        $sql2=mysql_query("select * from db_monthlywage where id='$id' and month1='$monthsql' and OTWorkedHrs > 0");
        $row2=mysql_fetch_array($sql2);
        $basicwage=$row2['Basic'];
        $dawage=$row2['da'];
        $OTWorkedHrs=$row2['OTWorkedHrs'];
        $LTSingleHrs=$row2['LTSingleHrs'];
        $LTDoubleHrs=$row2['LTDoubleHrs'];
        $OTAmount=$row2['OTAmount'];
        $LTDoubleAmt=$row2['LTDoubleAmt'];
        $LTSingleAmt=$row2['LTSingleAmt'];

        $basicdawage=(((($basicwage+$dawage)/26)/8) * 1.5);
        $basicdawage=round($basicdawage,2);
        //$otinhrs=$OTWorkedHrs - (($LTSingleHrs/2)+$LTDoubleHrs);
        $otinhrs=$OTWorkedHrs - (($LTSingleHrs)+$LTDoubleHrs);
        if ($otinhrs<0)
        {
             $otinhrs=0;
        }
        $amount=$OTAmount - ($LTDoubleAmt + $LTSingleAmt);

        ?>
        <tbody>
        <tr>
        <td align="center"><?echo $id;?></td><td align="left"><?echo $Name;?></td><td align="right"><?echo number_format($basicda,2);?></td><td align="right"><?echo number_format($basicdawage,2);?></td><td align="right"><?echo number_format($otinhrs,2);?></td><td align="right"><?echo number_format($amount,2);?></td>
        </tr>

        <?
            $totalamount=$totalamount+$amount;
        }
        $totalamount=round($totalamount,2)

      ?>
     <tr><td colspan="6">-------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
        <tr>
         <td>GRAND TOTAL</td><td></td><td></td> <td></td> <td></td><td align="right"><?echo number_format($totalamount,2);?></td>
        </tr>
     <tr><td colspan="6">-------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
        </tbody>
        </table>

      <?
         }  */
?>