<?php
     $oper=$_REQUEST['oper'];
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
     include('paging.php');
     include('dbconnection.php');
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $monthsql=$month_in_num."/".$year;
		$datesql=$year."-".$month_in_num."-"."01";
		
		$month1=date('m',strtotime($month));
        $monthsql=$month1."/".$year;
        $uyear=$year."/".$month1."/01";
           $i=1;
    $totalgrossamt =0;
    $totalempcontr = 0;
    $totalpf1 = 0;
    $totalpf2 = 0;
    $grandtotal=0;
     mysql_query("delete from pfsummary where companyname='$company_name'");
    $sql10=mysql_query("select PF,PF_ACC1,PF_ACC10,pf_slab,ADMN_Acc2,EDLI_AC from db_companystandards where companyname='$company_name' and fdate <= '$uyear' and tdate >= '$uyear'");

     //echo ("select PF,PF_ACC1,PF_ACC10,pf_slab,ADMN_Acc2,EDLI_AC from db_companystandards where companyname='$company_name' and fdate <= '$uyear' and tdate >= '$uyear'");
    $num10=mysql_num_rows($sql10);
  while($row10=mysql_fetch_array($sql10))
 {
    $pf=$row10['PF'];
    $pf_acc1=$row10['PF_ACC1'];
    $pf_acc10=$row10['PF_ACC10'];
    $admin_acc2=$row10['ADMN_Acc2'];
    $edli_ac=$row10['EDLI_AC'];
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



 $sql1=mysql_query("select e.id,e.Employee_PFno,e.Name,e.CompanyName,e.branchname,(w.basic+w.da) as WageAmount,w.basic,w.da,w.add_arrears,w.absent,w.pf,w.monthlywage,w.edli_amt from db_employeemaster e,db_monthlywage w where e.id=w.id and e.companyname='$company_name' and e.Status='$user' and w.month1='$monthsql' and (Employee_PFno<>'-' and Employee_PFno<>'0' and   Employee_PFno<>'000') and (w.basic+w.da)>0 and (e.leftdt IS NULL or e.leftdt >= '$datesql' or e.leftdt='0000-00-00')");
 $num1=mysql_num_rows($sql1);
 while($row1=mysql_fetch_array($sql1))
 {

  $Employee_PFno=$row1['Employee_PFno'];
  $branchname=$row1['branchname'];
  $Name=$row1['Name'];
  $id=$row1['id'];
  $WageAmount1=$row1['WageAmount'];

  $WageAmountGSB=$row1['monthlywage'];
  $edliamt=$row1['edli_amt'];

  $WageAmount=$row1['WageAmount']/26;
  $WageAmount=$WageAmount*$row1['absent'];


   //Wage amount will be calculated as per slab. 07/apr/2015 as Halkarnikar sir
    $WageAmountrate=round(($WageAmount1/26)*$row1['absent']);
  if($WageAmountGSB>$pf_slab)
  {
     $WageAmountrate=round(($pf_slab/26)*$row1['absent']);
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

  //$WageAmount=$row1['WageAmount'];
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

//if($id==3698)
//{
 $PFAmount=round($row1['pf']);
 $pfindecimal=$pf/100;
$pf1=round(($PFAmount*($pf_acc10/100))/$pfindecimal);
$pf2=$PFAmount-$pf1;
//}




if($pf2<0)
{
  $pf2=0;
  $pf1=0;
  $PFAmount=0;
  $total=0;
}
if($pf1<0)
{
  $pf2=0;
  $pf1=0;
  $PFAmount=0;
  $total=0;
}

   mysql_query("insert into pfsummary values('$CompanyName','$branchname','$PFAmount','1','$WageAmount','$id','$Name','$pf1','$pf2','$edliamt')");

}

?>
 <div class="single_record">
     <table width="792px;;;;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="4" align="center"><? echo $company_name;?></th></tr>
     <tr><td colspan="4" align="center">P.F. CALCULATION STATEMENT FOR THE MONTH : <?echo $monthsql;?></td></tr>
<tr><td colspan="4" style="border-bottom:  dashed 1px;" ></td></tr>
     </thead>
     <tbody>
     <tr>
     <td width="173px">BRANCH NAME</td>
     <td width="103px">NO.OF EMPLOYEES</td>
     <td width="84px" style="text-align: right">GROSS AMOUNT</td>
     <td width="132px" style="text-align: right">PF DEDUCTION @<?php echo $pf; ?>% AMOUNT</td>
     </tr>
<tr><td colspan="4" style="border-bottom:  dashed 1px;" ></td></tr>
<?
    $total=0;
    $totalgross=0;
    $totalpfamt=0;
    $totpf1=0;
    $totpf2=0;
    // echo"select branchname,sum((pfamount*100)/$pf) as wageamount,sum(pfamount) as PFAmount,sum(NoOfEmployees) as numemp,sum(PF1) as PF1,sum(PF2) as PF2,sum(edli_amt)as edliamt from pfsummary where CompanyName='$company_name' group by branchname";
 $sql1=mysql_query("select branchname,sum((pfamount*100)/$pf) as wageamount,sum(pfamount) as PFAmount,sum(NoOfEmployees) as numemp,sum(PF1) as PF1,sum(PF2) as PF2,sum(edli_amt)as edliamt from pfsummary where CompanyName='$company_name' group by branchname");
 $num1=mysql_num_rows($sql1);
 while($row1=mysql_fetch_array($sql1))
 {
   $BranchName=$row1['branchname'];
   $PFAmount=$row1['PFAmount'];
   $gross=$row1['wageamount'];
   $num10=$row1['numemp'];
   $edli_amt=$row1['edliamt'];
   $edliamt1+=$edli_amt;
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
    $totpf1=$totpf1+$row1['PF2'];
    $totpf2=$totpf2+$row1['PF1'];
 }


// $totpf1=round(($totalpfamt*0.0367)/0.12);
 //$totpf2=$totalpfamt-$totpf1;
?>
<tr><td colspan="4" style="border-bottom:  dashed 1px;" ></td></tr>
<tr>
<td style='height: 30px'>Total</td>
<td><?echo round($total);?></td>
<td style='text-align: right'><?echo number_format(round($totalgross),2);?></td>
<td style='text-align: right'><?echo number_format(round($totalpfamt),2);?></td>
</tr>
<tr><td colspan="4" style="border-bottom:  dashed 1px;" ></td></tr>
<tr>
<td style="height: 30px">NUMBER OF EMPLOYEES</td><td><?echo round($total);?></td>
</tr>
<tr>
<td style="height: 30px">TOTAL GROSS AMOUNT</td><td><?echo number_format(round($totalgross),2);?></td>
</tr>
<tr>
<td style="height: 30px"></td>
<td style='text-align: right'>EMPLOYEES <?php echo $pf; ?>%</td>
<td style='text-align: right'>EMPLOYEES <?php echo $pf_acc1;?>%</td>
<td style='text-align: right'>TOTAL</td>
</tr>

<tr>
<td style="height: 30px">A/C 1 @<?php echo $pf; ?>% + @<?php echo $pf_acc1;?>%</td>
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

<td style="height: 30px">A/C  I I @  <?php echo $admin_acc2 ?>  Admn.  Charges</td>
<?
$accharges=($totalgross*$admin_acc2)/100;
if($accharges<500)
{
	$accharges=500;
}
?>
<td style="height: 30px"></td>
<td style='text-align: right'><?echo number_format(round($accharges),2);?></td>
<td style='text-align: right'><?echo number_format(round($accharges),2);?></td>
</tr>

<tr>
<td style="height: 30px">A/C   X      @ <?php echo $pf_acc10;?>   Employees EPF</td>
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
<!-- <td style="height: 30px">A/C  XX II   @  <?php echo $edli_ac ?>  EDLI Charges</td> -->
<td style="height: 30px">Total EDLI Contribution (ER Share A/C 21)*</td>
<td></td>
<?
  //echo $totalgross."tttt".$edli_ac;
if($CompanyName=="IMPRESSIONS")
{
	 $acedli=($totalgross*$edli_ac)/100;
}
else
{
	$acedli=0;
}
 
  if($year<'2017')
  {
  if ($acedli<200)
  {
        $acedli=200;
  }
   }
?>
<td style='text-align: right'><?echo number_format(round($acedli),2);?></td>
<td style='text-align: right'><?echo number_format(round($acedli),2);?></td>


</tr>
<tr>
<!-- <td style="height: 30px">A/C  XX II   @  <?php echo $edli_ac ?>  EDLI Charges</td> -->
<td style="height: 30px">Total EDLI Charges (A/C 22)</td>
<td></td>
<td style='text-align: right'><?echo number_format(0,2);?></td>
<td style='text-align: right'><?echo number_format(0,2);?></td>
</tr>

<tr><td colspan="4" style="border-bottom:  dashed 1px;" ></td></tr>
<tr>
<td>GRAND TOTAL</td>
<td></td>
<td></td>
<?
//echo $emptotal."ss".$accharges."ss".$emp833."ss".$acedli;
 $grandtotal=$emptotal + $accharges + $emp833 + $acedli;
?>
<td style='text-align: right'><?echo number_format(round($grandtotal),2);?></td>
</tr>
<tr><td colspan="4" style="border-bottom:  dashed 1px;" ></td></tr>
<tr>
<td>&nbsp;</td>
</tr>
<tr>
<td>CHECKED BY</td>
<td></td>
<td></td>
<td>PASSED BY</td>
</tr>
<tr>
</tr>
     </tbody>
     </table>



     <table width="792px;;;;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="4" align="center"><? echo $company_name;?></th></tr>
     <tr><td colspan="4" align="center">Summary of P.F. EXEMPTED AMOUNT STATEMENT FOR THE MONTH : <?echo $monthsql;?></td></tr>
<tr><td colspan="4" style="border-bottom:  dashed 1px;" ></td></tr>
     </thead>
     <tbody>
     <tr>
     <td width="239px">BRANCH NAME</td>
     <td width="103px">NO.OF EMPLOYEES</td>
     <td width="150px" style="text-align: right">GROSS AMOUNT</td>
     </tr>
     <tr><td colspan="4" style="border-bottom:  dashed 1px;" ></td></tr>
     <?php
     $grandgross=0;
     $num10=0;
     //echo("select branchname,sum(grossamt) as wageamount,count(grossamt) as numemp from db_monthlywage where CompanyName='$company_name' and grossamt>0 and pf=0 group by branchname order by branchname");
      $sql1_1=mysql_query("select branchname,sum(grossamt) as wageamount,count(grossamt) as numemp from db_monthlywage where CompanyName='$company_name' and grossamt>0 and pf=0 and month1='$monthsql'group by branchname order by branchname");
 $num1_1=mysql_num_rows($sql1_1);
 while($row1_1=mysql_fetch_array($sql1_1))
 {
   $BranchName=$row1_1['branchname'];
   $gross=$row1_1['wageamount'];
   $num10=$row1_1['numemp'];
   $grandgross=$grandgross+$gross;
   $grandnum10= $grandnum10+$num10;
?>
<tr>
<td style='height: 30px'><?echo $BranchName;?></td>
<td><?echo $num10;?></td>
<td style='text-align: right'><?echo number_format(round($gross),2);?></td>
</tr>
<?php
}
?>
<tr><td colspan="4" style="border-bottom:  dashed 1px;" ></td></tr>
<tr>
<td>GRAND TOTAL</td>

<td style='text-align: left'><?echo number_format(round($grandnum10),0);?></td>
<td style='text-align: right'><?echo number_format(round($grandgross),2);?></td>

</tr>
<tr><td colspan="4" style="border-bottom:  dashed 1px;" ></td></tr>
<tr>
<td>&nbsp;</td>
</tr>
 </tbody>
 </table>
 </div>
