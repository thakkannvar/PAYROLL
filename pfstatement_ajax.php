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
        include('paging.php');
        include('dbconnection.php');
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $monthsql=$month_in_num."/".$year;
        $uyear=$year."/".$month_in_num."/01";
        $sql10=mysql_query("select pfno from db_companymaster where companyname='$company_name' ");

        while($row10=mysql_fetch_array($sql10))
        {
          $PFNOCOM=$row10['pfno'];
        }
?>
 <div class="single_record">
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="12" align="center"><? echo $company_name;?></th></tr>
     <tr><td colspan="12" align="center">P.F. DEDUCTION STATEMENT FOR THE MONTH : <?echo $monthsql;?>      P.F.Code NO: KN/HBL/<?echo $PFNOCOM;?></td></tr>
<tr><td colspan="12" style="border-bottom:  dashed 1px;" ></td></tr>
<tr>
<td width="37px">SNO</td>
<!--<td width="40px">PF NO</td> -->
<td width="40px">UAN</td>
<td width="140px">NAME OF THE EMPLOYEE</td>
<!--<td width="100px">GROSS AMOUNT</td> -->
<td width="100px">GROSS WAGES</td>
<td width="100px">EPF WAGES</td>
<td width="100px">EPS WAGES</td>
<td width="100px">EDLI WAGES</td>
<td width="100px">EPF CONTRI REMITTED(1)</td>

<td width="100px">EPS CONTRI REMITTED</td>      <!--PF@ @ 8.33 % (3)-->
<td width="98px">EPF EPS DIFF CONTRI REMITTED</td>      <!--PF1 @3.67% (2)-->
<td width="98px">NCP DAYS</td>
<td width="98px">REFUND OF ADVANCE</td>
<!--<td width="100px">TOTAL (2)+(3)</td>-->
</tr>
<tr><td colspan="12" style="border-bottom:  dashed 1px;"> </td></tr>
     </thead>
     <tbody>
<?
    $i=1;
    $totalgrossamt =0;
    $totalempcontr = 0;
    $totalpf1 = 0;
    $totalpf2 = 0;
    $grandtotal=0;
   // echo("select PF,PF_ACC1,PF_ACC10,pf_slab from db_companystandards where companyname='$company_name' and fdate <= '$uyear' and tdate >= '$uyear' ORDER BY PF");
    $sql10=mysql_query("select PF,PF_ACC1,PF_ACC10,pf_slab from db_companystandards where companyname='$company_name' and fdate <= '$uyear' and tdate >= '$uyear' ORDER BY PF");
    $num10=mysql_num_rows($sql10);
  while($row10=mysql_fetch_array($sql10))
 {
    $pf=$row10['PF'];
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

 //echo("select e.id,e.Employee_PFno,e.uan,e.Name,e.CompanyName,(w.basic+w.da) as WageAmount,w.GrossAmt,w.basic,w.da,w.add_arrears,w.absent,w.pf,w.monthlywage from db_employeemaster e,db_monthlywage w where e.id=w.id and e.companyname='$company_name' and w.month1='$monthsql' and (Employee_PFno<>'-' and Employee_PFno<>'0' and Employee_PFno<>'000')and (w.basic+w.da)>0 and e.Status='$user' and e.leftdt='0000-00-00' ORDER BY e.Name");  //CONVERT(e.Employee_PFno, SIGNED INTEGER)
 $sql1=mysql_query("select e.id,e.Employee_PFno,e.uan,e.Name,e.CompanyName,(w.basic+w.da) as WageAmount,w.GrossAmt,w.basic,w.da,w.add_arrears,w.absent,w.pf,w.monthlywage,w.edli_amt from db_employeemaster e,db_monthlywage w where e.id=w.id and e.companyname='$company_name' and w.month1='$monthsql' and (Employee_PFno<>'-' and Employee_PFno<>'0' and Employee_PFno<>'000')and (w.basic+w.da)>0 and e.Status='$user'  ORDER BY e.Name");  //CONVERT(e.Employee_PFno, SIGNED INTEGER)
 $num1=mysql_num_rows($sql1);
 while($row1=mysql_fetch_array($sql1))
 {  $id=$row1['id'];
   $WageAmount=0;
  $Employee_PFno=$row1['Employee_PFno'];
  $uan=$row1['uan'];
  $Name=$row1['Name'];
  $WageAmount1=$row1['WageAmount'];  //Basic + DA
   $GrossAmt=$row1['GrossAmt'];
   $edli_amt=$row1['edli_amt'];
  $WageAmount=$WageAmount1/26;    // (Basic+DA)/26
  $WageAmount=$WageAmount*$row1['absent'];

  $WageAmountrate=($WageAmount1/26)*$row1['absent'];

  $WageAmountGSB=$row1['monthlywage'];

  //Wage amount will be calculated as per slab. 07/apr/2015 as Halkarnikar sir
  if($WageAmountGSB>$pf_slab)
  {
     $WageAmountrate=($pf_slab/26);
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
   $WageAmount=round(($PFAmount*100)/$pf,0);


?>
     <tr>
     <td style="border-bottom: 1px solid;height:25px;"><?echo $i;?></td>
     <!--<td style="border-bottom: 1px solid;height:25px; "><?echo $Employee_PFno;?></td> -->
     <td style="border-bottom: 1px solid;height:25px; "><?echo $uan;?></td>
     <td style="border-bottom: 1px solid;height:25px;"><?echo $Name;?></td>
     <td style="border-bottom: 1px solid;height:25px; "><?echo $GrossAmt;?></td>
     <td style="border-bottom: 1px solid;height:25px; "><?echo $WageAmount;?></td>
     <td style="border-bottom: 1px solid;height:25px; "><?echo $WageAmount;?></td>
     <td style="border-bottom: 1px solid;height:25px; "><?echo $edli_amt;?></td>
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
if($PF2<0)
{
  $PF2=0;
  $PF1=0;
  $total=0;
}
if($PF1<0)
{
  $PF2=0;
  $PF1=0;
  $total=0;
}
//cho $pf_acc10."--".$pf;
$PF1=round(($PFAmount*($pf_acc10/100))/($pf/100));
$PF2=$PFAmount-$PF1;
     ?>
     <td  style=" border-bottom: 1px solid;height:25px; "><?echo $PF1;?></td>
     <td  style=" border-bottom: 1px solid;height:25px; "><?echo $PF2;?></td>
     <td  style=" border-bottom: 1px solid;height:25px; "><?echo 0;?></td>
     <td  style=" border-bottom: 1px solid;height:25px; "><?echo 0;?></td>

     <!--<td  style=" border-bottom: 1px solid;height:25px; "><?echo $total;?></td> -->
     </tr>
<?
    $i++;
    $totalgw=$totalgw + $GrossAmt;
    $totalgrossamt=$totalgrossamt + $WageAmount;
    $totalempcontr=$totalempcontr + $PFAmount;
    $totalpf2=$totalpf2 + $PF2;
    $totalpf1=$totalpf1 + $PF1;
    $grandtotal=$grandtotal + $total;
    $totaledli_amt=$totaledli_amt+$edli_amt;
    $WageAmount=0;
 }
?>
<tr><td colspan="12" > &nbsp;</td></tr>
<tr><td colspan="12" style="border-bottom:  dashed 1px;"></td></tr>
<tr>
<td></td>
<td></td>
<td>Grand Total</td>
<td><?echo $totalgw;?></td>
<td><?echo $totalgrossamt;?></td>
<td><?echo $totalgrossamt;?></td>
<td><?echo $totaledli_amt;?></td>
<td><?echo $totalempcontr;?></td>
<td><?echo $totalpf1;?></td>
<td><?echo $totalpf2;?></td>
<td><?echo 0;?></td>
<td><?echo 0;?></td>

<!--<td><?echo $grandtotal;?></td> -->
</tr>
<tr><td colspan="12" style="border-bottom: dashed 1px;"></td></tr>

     </tbody>
     </table>
     </div>