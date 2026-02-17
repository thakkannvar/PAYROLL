<?php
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

?>
 <div class="single_record">
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="8" align="center"><? echo $company_name;?></th></tr>
     <tr><td colspan="8" align="center">P.F. DEDUCTION STATEMENT FOR THE MONTH : <?echo $monthsql;?></td></tr>
<tr><td colspan="8">----------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
<tr>
<td width="37px">SNO</td>
<td width="40px">PF NO</td>
<td width="140px">NAME OF THE EMPLOYEE</td>
<td width="100px">GROSS AMOUNT</td>
<td width="100px">EMPLOYEE'S CONTR.(1)</td>
<td width="98px">PF1 @3.67% (2)</td>
<td width="100px">PF@ @ 8.33 % (3)</td>
<td width="100px">TOTAL (2)+(3)</td>
</tr>
<tr><td colspan="8">----------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     </thead>
     <tbody>
<?
    $i=1;
    $totalgrossamt =0;
    $totalempcontr = 0;
    $totalpf1 = 0;
    $totalpf2 = 0;
    $grandtotal=0;
    $sql10=mysql_query("select PF,PF_ACC1,PF_ACC10,pf_slab from db_companystandards where companyname='$company_name' ORDER BY PF");
    $num10=mysql_num_rows($sql10);
  while($row10=mysql_fetch_array($sql10))
 {
    $pf=$row10['pf'];
    $pf_acc1=$row10['PF_ACC1'];
    $pf_acc10=$row10['PF_ACC10'];

    //if ($monthsql<='08/2014')     Erlier code
    if ($monthsql<='$month_in_num/$year')
    {
       $pf_slab=6500;
    }
    else
    {
       $pf_slab=$row10['pf_slab'];

    }

 }

//echo "select e.id,e.Employee_PFno,e.Name,e.CompanyName,(w.basic+w.da) as WageAmount,w.basic,w.da,w.add_arrears,w.absent,w.pf,w.monthlywage from db_employeemaster e,db_monthlywage w where e.id=w.id and e.companyname='$company_name' and w.month1='$monthsql' and (Employee_PFno<>'-' and Employee_PFno<>'0' and Employee_PFno<>'000') and EmpLeft!=1 ORDER BY CONVERT(e.Employee_PFno, SIGNED INTEGER)<br/>";
 $sql1=mysql_query("select e.id,e.Employee_PFno,e.Name,e.CompanyName,(w.basic+w.da) as WageAmount,w.basic,w.da,w.add_arrears,w.absent,w.pf,w.monthlywage from db_employeemaster e,db_monthlywage w where e.id=w.id and e.companyname='$company_name' and w.month1='$monthsql' and (Employee_PFno<>'-' and Employee_PFno<>'0' and Employee_PFno<>'000') and EmpLeft!=1 ORDER BY CONVERT(e.Employee_PFno, SIGNED INTEGER)");
 $num1=mysql_num_rows($sql1);
 while($row1=mysql_fetch_array($sql1))
 {  $id=$row1['id'];
   $WageAmount=0;
  $Employee_PFno=$row1['Employee_PFno'];
  $Name=$row1['Name'];
  $WageAmount1=$row1['WageAmount'];  //Basic + DA
  $WageAmount=$WageAmount1/26;    // (Basic+DA)/26
  $WageAmount=$WageAmount*$row1['absent'];

  $WageAmountrate=($WageAmount1/26)*$row1['absent'];

  $WageAmountGSB=$row1['monthlywage'];

  //Wage amount will be calculated as per slab. 07/apr/2015 as Halkarnikar sir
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
	$WageAmount=round($row1['monthlywage'])+$row1['add_arrears'];;
  }


  if ($WageAmount<$pf_slab)          //07/apr/2015
  {

 // $WageAmount=round($row1['monthlywage']-$WageAmountrate)+$row1['add_arrears']; //08/apr/2015
  $WageAmount=round($row1['WageAmount']-$WageAmountrate)+$row1['add_arrears'];    //08/apr/2015 as per Halkarnikar sir instruction
  }
  else
  {
       $WageAmount=round($pf_slab-$WageAmountrate)+$row1['add_arrears'];
  }

  if($WageAmount>=$pf_slab)
  {
     $WageAmount=$pf_slab;
  }

 //$WageAmount=$WageAmount+$row1['add_arrears'];    //Erlier code

  $PFAmount=round($row1['pf']);
  //$PFAmount1=$row1['pf'];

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


/*       if($Employee_PFno==539)
 {
      echo "--$id   $Name";
 }*/
   $WageAmount=round(($PFAmount*100)/12,0);


?>
     <tr>
     <td style="border-bottom: 1px solid;height:25px;"><?echo $i;?></td>
     <td style="border-bottom: 1px solid;height:25px; "><?echo $Employee_PFno;?></td>
     <td style="border-bottom: 1px solid; height:25px;"><?echo $Name;?></td>
     <td style="border-bottom: 1px solid;height:25px; "><?echo $WageAmount;?></td>
     <td style="border-bottom: 1px solid;height:25px; "><?echo $PFAmount;?></td>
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
     ?>
     <td  style=" border-bottom: 1px solid;height:25px; "><?echo $PF2;?></td>
     <td  style=" border-bottom: 1px solid;height:25px; "><?echo $PF1;?></td>
     <td  style=" border-bottom: 1px solid;height:25px; "><?echo $total;?></td>
     </tr>
<?
    $i++;
    $totalgrossamt=$totalgrossamt + $WageAmount;
    $totalempcontr=$totalempcontr + $PFAmount;
    $totalpf2=$totalpf2 + $PF2;
    $totalpf1=$totalpf1 + $PF1;
    $grandtotal=$grandtotal + $total;
    $WageAmount=0;
 }
?>
<tr><td colspan="8">----------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
<tr>
<td></td>
<td></td>
<td>Grand Total</td>
<td><?echo $totalgrossamt;?></td>
<td><?echo $totalempcontr;?></td>
<td><?echo $totalpf2;?></td>
<td><?echo $totalpf1;?></td>
<td><?echo $grandtotal;?></td>
</tr>
<tr><td colspan="8">----------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>

     </tbody>
     </table>
     </div>