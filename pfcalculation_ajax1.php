<?php
     $oper=$_REQUEST['oper'];
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
     include('paging.php');
     include('dbconnection.php');
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $monthsql=$month_in_num."/".$year;
           $i=1;
    $totalgrossamt =0;
    $totalempcontr = 0;
    $totalpf1 = 0;
    $totalpf2 = 0;
    $grandtotal=0;
     mysql_query("delete from pfsummary where companyname='$company_name'");
    $sql10=mysql_query("select PF,PF_ACC1,PF_ACC10,pf_slab from db_companystandards where companyname='$company_name'");
    $num10=mysql_num_rows($sql10);
  while($row10=mysql_fetch_array($sql10))
 {
    $pf=$row10['pf'];
    $pf_acc1=$row10['PF_ACC1'];
    $pf_acc10=$row10['PF_ACC10'];
    //if ($monthsql<='08/2014')
    if ($monthsql<='$month_in_num/$year')
    {
       $pf_slab=6500;
    }
    else
    {
       $pf_slab=$row10['pf_slab'];
    }

 }



 $sql1=mysql_query("select e.id,e.Employee_PFno,e.Name,e.CompanyName,e.branchname,(w.basic+w.da) as WageAmount,w.basic,w.da,w.add_arrears,w.absent,w.pf,w.monthlywage from db_employeemaster e,db_monthlywage w where e.id=w.id and e.companyname='$company_name' and w.month1='$monthsql' and (Employee_PFno<>'-' and Employee_PFno<>'0' and EmpLeft!=1  and Employee_PFno<>'000')");
 $num1=mysql_num_rows($sql1);
 while($row1=mysql_fetch_array($sql1))
 {
  $Employee_PFno=$row1['Employee_PFno'];
  $branchname=$row1['branchname'];
  $Name=$row1['Name'];
  $id=$row1['id'];
  $WageAmount1=$row1['WageAmount'];

  $WageAmountGSB=$row1['monthlywage'];

  $WageAmount=$row1['WageAmount']/26;
  $WageAmount=$WageAmount*$row1['absent'];


   //Wage amount will be calculated as per slab. 07/apr/2015 as Halkarnikar sir
    $WageAmountrate=($WageAmount1/26)*$row1['absent'];
  if($WageAmountGSB>$pf_slab)
  {
     $WageAmountrate=($pf_slab/26)*$row1['absent'];
  }

  $WageAmount1=round($WageAmount1-$WageAmount)+$row1['add_arrears'];

  if($WageAmount1>=$pf_slab)
  {
     $WageAmount=$pf_slab;
  }
  else
  {
      //$WageAmount=round($WageAmount1-$WageAmount);
      //$WageAmount=round($WageAmount1);
	//as per instruction of halkarnikar sir 09.03.2015
	$WageAmount=round($row1['monthlywage'])+$row1['add_arrears'];
  }

  if($WageAmount>=$pf_slab)
  {
     $WageAmount=$pf_slab;
  }

  if ($WageAmount<$pf_slab)          //07/apr/2015
  {
  //$WageAmount=round($row1['monthlywage']-$WageAmountrate)+$row1['add_arrears'];
  $WageAmount=round($row1['WageAmount']-$WageAmountrate)+$row1['add_arrears'];  //08/apr/2015 as per Halkarnikar sir instruction
  }
  else
  {
       $WageAmount=round($pf_slab-$WageAmountrate)+$row1['add_arrears'];
  }

  if($WageAmount>=$pf_slab)
  {
     $WageAmount=$pf_slab;
  }
  //$WageAmount=$WageAmount+$row1['add_arrears'];
  $PFAmount=round($row1['pf']);
  $id=$row1['id'];
  $CompanyName=$row1['CompanyName'];

  $PF1=round(($WageAmount*$pf_acc10)/100);
  $PF2=$PFAmount-$PF1;
   if($WageAmount<=0)
  {
     $WageAmount=round($row1['monthlywage']);
     $PFAmount=round($row1['pf']);

     $PF1=round(($WageAmount*$pf_acc10)/100);
     $PF2=round($PFAmount-$PF1);

  }
  if ($id==3574)
  {
        $WageAmount=round($WageAmountGSB)+$row1['add_arrears'];
  }
      if($Employee_PFno==539)        //Solution
  {
        $WageAmount=round($WageAmountGSB)+$row1['add_arrears'];
  }
?>
     <?
if(($id == 1009 && $CompanyName=="IMPRESSIONS") || ($id == 3209 && $CompanyName =="ELEGANT OFFSET PRINTERS PVT.LTD."))
{
  $pf2=0;
}
else
{
  $pf2=$PFAmount - $PF2;
}
$pf1=$PFAmount - $pf2;
$total=$pf1 + $pf2;

   mysql_query("insert into pfsummary values('$CompanyName','$branchname','$PFAmount','1','$WageAmount','$id','$Name','$pf1','$pf2')");

}

?>
 <div class="single_record">
     <table width="792px;;;;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="4" align="center"><? echo $company_name;?></th></tr>
     <tr><td colspan="4" align="center">P.F. CALCULATION STATEMENT FOR THE MONTH : <?echo $monthsql;?></td></tr>
<tr><td colspan="4">-----------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     </thead>
     <tbody>
     <tr>
     <td width="173px">SNO.</td>
     <td width="103px">NO.OF EMPLOYEES</td>
     <td width="84px" style="text-align: right">GROSS AMOUNT</td>
     <td width="132px" style="text-align: right">PF DEDUCTION @12% AMOUNT</td>
     </tr>
<tr><td colspan="4">-----------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
<?
    $total=0;
    $totalgross=0;
    $totalpfamt=0;
    $totpf1=0;
    $totpf2=0;
    //echo"select branchname,sum(wageamount) as wageamount,sum(pfamount) as PFAmount,sum(NoOfEmployees) as numemp,sum(PF1) as PF1,sum(PF2) as PF2 from pfsummary where CompanyName='$company_name' group by branchname";
 $sql1=mysql_query("select branchname,sum((pfamount*100)/12) as wageamount,sum(pfamount) as PFAmount,sum(NoOfEmployees) as numemp,sum(PF1) as PF1,sum(PF2) as PF2 from pfsummary where CompanyName='$company_name' group by branchname");
 $num1=mysql_num_rows($sql1);
 while($row1=mysql_fetch_array($sql1))
 {
   $BranchName=$row1['branchname'];
   $PFAmount=$row1['PFAmount'];
   $gross=$row1['wageamount'];
   $num10=$row1['numemp'];
?>
<tr>
<td style='height: 30px'><?echo $BranchName;?></td>
<td><?echo $num10;?></td>
<td style='text-align: right'><?echo number_format(round($gross),2);?></td>
<td style='text-align: right'><?echo number_format(round($PFAmount),2);?></td>
</tr>
<?
    $total=$total+$num10;
    $totalgross=$totalgross+$gross;
    $totalpfamt=$totalpfamt+$PFAmount;
    $totpf1=$totpf1+$row1['PF1'];
    $totpf2=$totpf2+$row1['PF2'];
 }
?>
<tr><td colspan="4">-----------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
<tr>
<td style='height: 30px'>Total</td>
<td><?echo round($total);?></td>
<td style='text-align: right'><?echo number_format(round($totalgross),2);?></td>
<td style='text-align: right'><?echo number_format(round($totalpfamt),2);?></td>
</tr>
<tr><td colspan="4">-----------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
<tr>
<td style="height: 30px">NUMBER OF EMPLOYEES</td><td><?echo round($total);?></td>
</tr>
<tr>
<td style="height: 30px">TOTAL GROSS AMOUNT</td><td><?echo number_format(round($totalgross),2);?></td>
</tr>
<tr>
<td style="height: 30px"></td>
<td style='text-align: right'>EMPLOYEES 12.00%</td>
<td style='text-align: right'>EMPLOYEES 3.67%</td>
<td style='text-align: right'>TOTAL</td>
</tr>

<tr>
<td style="height: 30px">A/C 1 @12% + @3.67%</td>
<?
 $emp12= round($totalpfamt);
?>
<td style='text-align: right'><?echo number_format(round($totalpfamt),2);?></td>
<?

    $emp367=$totpf1;
    $emp833=$totpf2;
    $emptotal=$emp12 + $emp367;
?>
<td style='text-align: right'><?echo number_format(round($emp367),2);?></td>
<td style='text-align: right'><?echo number_format(round($emptotal),2);?></td>
</tr>

<tr>
<td style="height: 30px">A/C  I I @  0.85  Admn.  Charges</td>
<?
$accharges=($totalgross*0.85)/100;
?>
<td style="height: 30px"></td>
<td style='text-align: right'><?echo number_format(round($accharges),2);?></td>
<td style='text-align: right'><?echo number_format(round($accharges),2);?></td>
</tr>

<tr>
<td style="height: 30px">A/C   X      @ 8.33   Employees EPF</td>
<td></td>
<td style='text-align: right'><?echo number_format(round($emp833),2);?></td>
<td style='text-align: right'><?echo number_format(round($emp833),2);?></td>
</tr>

<tr>
<td style="height: 30px">A/C  XX1   @  0.00 Insp. Charges</td>
<td></td>
<td style='text-align: right'>0.00</td>
<td style='text-align: right'>0.00</td>
</tr>

<tr>
<td style="height: 30px">A/C  XX II   @  0.005  EDLI Charges</td>
<td></td>
<?
  $acedli=($totalgross*0.005)/100;
  if ($acedli<200)
  {
        $acedli=200;
  }
?>
<td style='text-align: right'><?echo number_format(round($acedli),2);?></td>
<td style='text-align: right'><?echo number_format(round($acedli),2);?></td>
</tr>

<tr><td colspan="4">-----------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
<tr>
<td>GRAND TOTAL</td>
<td></td>
<td></td>
<?
 $grandtotal=$emptotal + $accharges + $emp833 + $acedli;
?>
<td style='text-align: right'><?echo number_format(round($grandtotal),2);?></td>
</tr>
<tr><td colspan="4">-----------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
<tr>
<td>&nbsp;</td>
</tr>
<tr>
<td>CHECKED BY</td>
<td></td>
<td></td>
<td>PASSED BY</td>
</tr>
     </tbody>
     </table>
     </div>