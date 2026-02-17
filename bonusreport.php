<?php
if(!isset($_SESSION))
{
session_start();
}
include('dbconnection.php');
$company_name=$_SESSION['COMPANY_NAME'];
$bankname=$_REQUEST['bankname'];
$cheque=$_REQUEST['cheque'];
$reportdate=$_REQUEST['reportdate'];
$user = $_SESSION["status"];
?>
<style>
.myclass td{
  border-top: 1px solid;
  border-bottom: 1px solid;
  border-left: 1px solid;
  font-weight: bold;
}
.myclass1 td{
  border-bottom: 1px dotted;
  height: 21pt;
  font-size: 11pt;
}
*{
  font-family: monospace;
}
.forborder{
  border-left: 1px solid;
}
tr:hover
{
  background-color: #9FFFFF;
}

</style>
<table cellspacing="0" border="0" style="width:700px; border:solid 1px;margin:0 auto;empty-cells: show;">
<thead>
<tr><td colspan=4 align="center"><h2><b>BANK STATEMENT</h2></b></td></tr>
<tr><td colspan=4 align="left">Company Name:&nbsp;<?php echo $company_name;?></td></tr>
<tr><td colspan=4 align="left">Bank Name:&nbsp;<?php echo $bankname;?></td></tr>
<tr><td colspan=4 align="left">Date:&nbsp;<?php echo $reportdate;?></td></tr>
<tr><td colspan=4 align="left">Cheque No.:&nbsp;<?php echo $cheque;?></td></tr>
<tr class="myclass"><td>S.No.</td><td>SB A/C No.</td><td>Employee Name</td><td>Net Bonus Paid</td></tr>
</thead>
<tbody>
<?php
//echo  ("select c.id,a.TotalSalary,c.name,c.bank_accountno,a.BonusAmount as bonusamt from annualbonusregister a, annualbonus b, db_employeemaster c WHERE a.id=c.id and BankName='$bankname' and CompanyName='$company_name' and c.Status='$user' GROUP BY c.name,c.bank_accountno,a.BonusAmount ORDER BY c.id");
$sql1=mysql_query("select c.id,a.TotalSalary,c.name,c.bank_accountno,a.BonusAmount as bonusamt from annualbonusregister a, annualbonus b, db_employeemaster c WHERE a.id=c.id and BankName='$bankname' and CompanyName='$company_name' and c.Status='$user' GROUP BY c.name,c.bank_accountno,a.BonusAmount ORDER BY c.id");
if(mysql_num_rows($sql1)>0)
{
   $i=1;
   $grandtotal=0;
   while($res1=mysql_fetch_array($sql1))
   {
     $id=$res1['id'];
     $employeename=$res1['name'];
     $bankaccno=$res1['bank_accountno'];
     $bonusamount=$res1['bonusamount'];
     $bonusamount=round($bonusamount);
     $bonusamount=number_format((float)$bonusamount, 2, '.', '');

     $bonusamt=$res1['bonusamt'];
     $bonusamt=round($bonusamt);
     $bonusamt=number_format((float)$bonusamt, 2, '.', '');
     //CALCULATEING ONLY DEDUCTION AMMOUNT
      $totalsalary=$res1['TotalSalary'];
      $cal1=(($totalsalary*11)/100);
      $cal2=(($totalsalary*8.33)/100);

      if($cal1<=6600 && $cal2<6600)
      {
        $column7=(($totalsalary*11)/100);
      }
      else if ($cal1>6600 && $cal2>6600)
      {
        $column7=(($totalsalary*8.33)/100);
      }
      else if($cal1>6600 && $cal2<6600)
      {
        $column7=6600;
      }

     $column7=number_format($column7, 2, '.', '');

        $column10=0;
        $id=$res1['id'];
      $sql2=mysql_query("SELECT * FROM annualbonusregister a, annualbonus b, db_employeemaster c WHERE a.id=c.id AND b.id=c.id and c.id='$id' and c.Status='$user'");
      $res2=mysql_fetch_array($sql2);
      for($j=1;$j<=12;$j++)
      {
        $Pd=$res2['Pd'.$j];
        $P=abs($res2['P'.$j]);
        $taxpay=$Pd-$P;
        $taxpay=abs($taxpay);
        $column10=$column10+$taxpay;
      }
      $qq1=mysql_query("SELECT * FROM db_employeemaster WHERE id='$id' and Status='$user'");
      $res33=mysql_fetch_array($qq1);
      $status=$res33['Status'];
        if($status=='TMP')       //IF EMPLOYEE TEMPRARY
        {
          $column10=0;
        }
        //END
       $qq1=mysql_query("select * from payroll$year.taxtopay where id='$id'");
        $rss1=mysql_fetch_array($qq1);
        $taxtopay=$rss1['TaxToPay'];



        //$column12=$column7-$column10;   //5063 -
        $bonusamount=$bonusamt-$taxtopay;   //5063 -
       $bonusamount=round($bonusamount);
       $bonusamount=number_format((float)$bonusamount, 2, '.', '')

     ?>
      <tr class="myclass1"><td><?php echo $i;?></td><td class="forborder"><?php echo $bankaccno?></td><td class="forborder"><?php echo $employeename;?></td><td align="right" class="forborder"><?php echo $bonusamount;?></td></tr>
     <?php
     $i++;
     $grandtotal=$grandtotal+$bonusamount;
     $bonusamount=0;
     $totalsalary=0;
   }
   $grandtotal=number_format((float)$grandtotal, 2, '.', '');
   ?>
   <tr><td style="height: 21pt;">&nbsp;</td><td class="forborder">&nbsp;</td><td align="center" class="forborder"><b>***GRAND TOTAL***</b></td><td align="right" class="forborder"><b><?php echo $grandtotal;?></b></td></tr>
   <?php

}
else
{
  echo "<tr><td colspan=4>No Records Found</td></tr>";
}
?>
</tbody>
</table>