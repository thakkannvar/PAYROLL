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
        $user = $_SESSION["status"];          
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $monthsql=$month_in_num."/".$year;
?>
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="9" align="center">THE EMPLOYEES PROVIDENT FUND SCHEME,1952 (Paragraph 43} AND</th></tr>
     <tr><td colspan="9" align="center">THE EMPLOYEES PENSION SCHEME 1995</td></tr>
<tr>
<td width="37px" align="center"  style=" border-right: 1px solid;border-top: 1px solid;border-left: 1px solid;">SNO</td>
<td width="40px" align="center"  style=" border-right: 1px solid;border-top: 1px solid;">Month</td>
<td width="140px" align="center"  style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">Reconcillation of Remittances</td>
<td colspan="2" width="100px" align="center"  style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">Amount Remitted</td>
<td width="100px" align="center"  style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
<td colspan="3" width="98px" align="center"  style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">(Adm. Charges Rs. at 0.65% of wages)</td>
</tr>

<tr>
<td align="center"  style=" border-right: 1px solid;border-left: 1px solid;">&nbsp;</td>
<td align="center"  style=" border-right: 1px solid;">&nbsp;</td>
<td align="center"  style=" border-right: 1px solid;">FPF Contributions</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">Pension Fund</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">Inspection</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">Adm Charges</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">EDLI ADM.</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">Date of</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">Aggregate Contributions ( Rs.</td>
</tr>

<tr>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;border-left: 1px solid;">&nbsp;</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">&nbsp;</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">Including refund of A/C. No. 1</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">Contribution</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">Charges</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">A/c. No. 2</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">Charges</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">Remittance</td>
<td align="center"  style="border-bottom: 1px solid; border-right: 1px solid;">&nbsp;</td>
</tr>
     </thead>
     <tbody>
     <?
        if($month == "January " || $month == "February")
        {
           $nextyear=$year;
           $year=date('Y', strtotime('-1 year', strtotime($year)) );
        }
        else
        {
          $nextyear=date('Y', strtotime('+1 year', strtotime($year)) );
        }
     ?>
     <tr>
     <td align="center" width="80px;" style="border-right: 1px solid;border-bottom: 1px dotted;border-left: 1px solid;">Mar - <?echo $year;?></td>
     <td align="center" width="80px;" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" width="80px;" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" width="80px;" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" width="80px;" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" width="80px;" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" width="80px;" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" width="80px;" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="left" style="border-right: 1px solid;font-size: 11px;">i) Total munber of contribution cards</td>
     </tr>

     <tr>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;border-left: 1px solid;">Apr - <?echo $year;?></td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="left" style="border-right: 1px solid;font-size: 11px;"> enclosed ( Form3A (Revised)} </td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;border-left: 1px solid;">May - <?echo $year;?></td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="left" style="border-right: 1px solid;font-size: 11px;">ii) Certified that Form 3A dily</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;border-left: 1px solid;">Jun - <?echo $year;?></td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="left" style="border-right: 1px solid;font-size: 11px;">completed, of all the members</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;border-left: 1px solid;">Jul - <?echo $year;?></td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="left" style="border-right: 1px solid;font-size: 11px;">listed in this statement are</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;border-left: 1px solid;">Aug - <?echo $year;?></td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="left" style="border-right: 1px solid;font-size: 11px;">enclosed except those already</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;border-left: 1px solid;">Sep - <?echo $year;?></td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="left" style="border-right: 1px solid;font-size: 11px;">sent during the course of the</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;border-left: 1px solid;">Oct - <?echo $year;?></td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="left" style="border-right: 1px solid;font-size: 11px;">currency period for the final</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;border-left: 1px solid;">Nov - <?echo $year;?></td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="left" style="border-right: 1px solid;font-size: 11px;">settlement of the names of the</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;border-left: 1px solid;">Dec - <?echo $year;?></td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="left" style="border-right: 1px solid;font-size: 11px;">concerned members account vide</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;border-left: 1px solid;">Jan - <?echo $nextyear;?></td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="left" style="border-right: 1px solid;font-size: 11px;">'Remarks' furnished against the names</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;border-left: 1px solid;">Feb - <?echo $nextyear;?></td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px solid;border-bottom: 1px dotted;">Mar - </td>
     <td align="left" style="border-right: 1px solid;border-bottom: 1px solid;font-size: 11px;">of the respective members above.</td>
     </tr>

     </tbody>
     </table>
<?

?>