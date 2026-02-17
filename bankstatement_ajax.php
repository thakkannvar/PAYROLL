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
      
      
     include('dbconnection.php');
     include('paging.php');
     include('moneyformatindia.php');
     $j=0;
     $oper=$_REQUEST['oper'];
     $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ($month);

        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);

        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

        $monthsql=$month_in_num."/".$year;
        $monthsql1=$month."/".$year;

     $bankname=$_REQUEST['bankname'];
     $statementdate=$_REQUEST['statementdate'];
     $chequeno=$_REQUEST['chequeno'];
     $j++;
     ?>
     <table width="994px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="6" align="center"><? echo $company_name;?></th></tr>
     <tr><th colspan="6" align="center">Bank Name : <?echo $bankname;?></th></tr>
     <tr><td colspan="6" align="center">BANK STATEMENT FOR THE MONTH : <?echo $monthsql1;?>  </td></tr>
     <tr><td colspan="4" align="left">Branch : BELGAUM</td><td align="right">Page No. : <?php echo $j; ?></td></tr>
     <tr><td colspan="4" align="left">Cheque No : <? echo $chequeno;?></td><td align="right">Date : <?php echo $statementdate; ?></td></tr>
      <tr>
     <td style="border: 1px solid; width: 53px;"><b>Sno</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width: 147px;text-align: center;"><b>SB A/c No.</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width: 109px;text-align: center;"><b>Net Paid Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width: 460px;text-align: center;"><b>Transfer Month</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width: 500px;text-align: center;"><b>Employee Name</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width: 160px;text-align: center;"><b>Branch</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width: 200px;text-align: center;"><b>IFSC CODE</b></td>
     <!--<td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width: 112px;text-align: center;"><b>Gross Amount</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width: 86px;text-align: center;"><b>RD Amount</b></td>-->

     </tr>
     </thead>
     <tbody>

     <?
/*     echo "select e.Bank_AccountNo,e.name,m.GrossAmt,m.TotalDeductions,m.Ded_RDAmount from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and m.month1='$monthsql' and e.id=m.id and e.Bank_AccountNo='$bankname'";*/
           $sql1=mysql_query("select e.id,e.Bank_AccountNo,e.name,m.GrossAmt,m.TotalDeductions,m.Ded_RDAmount,bankbranch,ifsccode from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.Status='$user' and m.month1='$monthsql' and e.id=m.id AND (MONTH(e.LeftDate)>='$month' and (YEAR(e.LeftDate)>='$year') OR e.EmpLeft=0) and (m.Present>0 or m.leave1>0) and e.BankName='$bankname'");
           //echo "select e.id,e.Bank_AccountNo,e.name,m.GrossAmt,m.TotalDeductions,m.Ded_RDAmount,bankbranch,ifsccode from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.Status='$user' and m.month1='$monthsql' AND (MONTH(e.LeftDate)>='$month' and (YEAR(e.LeftDate)>='$year') OR e.EmpLeft=0) and e.BankName='$bankname'";
      $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
       $i=1;
       $totalgrossamt=0;
       $totalded_RDamt=0;
       $totalnetpay=0;


      while($row1=mysql_fetch_array($sql1))
      {

        $Bank_AccountNo=$row1['Bank_AccountNo'];
        $id=$row1['id'];
        // echo "<br> $id" ;
        $name=$row1['name'];
        $GrossAmt=$row1['GrossAmt'];
        $TotalDeductions=$row1['TotalDeductions'];
        $Ded_RDAmount=$row1['Ded_RDAmount'];
        $bankbranch=$row1['bankbranch'];
        $ifsccode=$row1['ifsccode'];
        //Askarali 05-Mar-2015
        $q1=mysql_query("select Deduction from db_advanceregister WHERE id='$id' and companyname='$company_name'");
        $r1=mysql_fetch_array($q1);
        $Ded_Advance=$r1['Deduction'];
        //End
        $Grossamt= $GrossAmt - $TotalDeductions;
        $Netpay= $GrossAmt - $TotalDeductions - $Ded_RDAmount;
        $IndGrossamt=formatInIndianStyle($Grossamt,2);
        $IndDed_RDAmount=formatInIndianStyle($Ded_RDAmount,2);
        $IndNetpay=formatInIndianStyle($Netpay,2);
      ?>
      <tr>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;text-align: center;height:30pt;"><?echo $i++;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; text-align: center;height:19pt;"><?echo "&nbsp;".$Bank_AccountNo;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;height:19pt;"><?echo $IndNetpay;?></td>

      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: left;height:19pt;"><?echo "SALARY ".$monthsql1;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: left;height:19pt;"><?echo $name;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: left;height:19pt;"><?echo $bankbranch;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: left;height:19pt;"><?echo $ifsccode;?></td>
      <!--<td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;height:19pt;;"><?echo $IndGrossamt;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;height:19pt;"><?echo $IndDed_RDAmount;?></td>-->

      </tr>


      <?
                $totalgrossamt= $totalgrossamt + $Grossamt;
                $totalded_RDamt= $totalded_RDamt + $Ded_RDAmount;
                $totalnetpay= $totalnetpay + $Netpay;
              $Indtotalgrossamt=formatInIndianStyle($totalgrossamt,2);
              $Indtotalded_RDamt=formatInIndianStyle($totalded_RDamt,2);
              $Indtotalnetpay=formatInIndianStyle($totalnetpay,2);
      }
      ?>
      <tr>
      <td  style=" border-bottom: 1px solid; border-left: 1px solid;height:19pt;">&nbsp;</td>

      <th  style="border-right: 1px solid; border-bottom: 1px solid;height:19pt;">Total Amount</th>
     <!-- <th  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;height:19pt;"><?echo $Indtotalgrossamt;?></th>
      <th  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;height:19pt;"><?echo $Indtotalded_RDamt;?></th>-->
      <th  style="border-right: 1px solid; border-bottom: 1px solid;text-align: right;height:19pt;"><?echo $Indtotalnetpay;?></th>
      <td  style=" border-bottom: 1px solid;height:19pt;border-left: 1px solid;">&nbsp;</td>
      <td  style=" border-bottom: 1px solid;height:19pt;border-left: 1px solid;">&nbsp;</td>
      <td  style=" border-bottom: 1px solid;height:19pt;border-left: 1px solid;">&nbsp;</td>
      <td  style=" border-bottom: 1px solid;border-left: 1px solid;border-right: 1px solid;height:19pt;">&nbsp;</td>
      </tr>

      <?

      }
      else
      {
       echo "Record not found";
      }
     ?>
     </tbody>
     </table>
     <?


if($oper=='banknamedropdown')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_bankmaster WHERE Name LIKE '$q%' and CompanyName='$company_name'");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['ID'];
            $head=$r['Name'];
            echo"$head|$id\n";
          }
}

?>