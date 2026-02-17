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
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><td align="left" width="32%">Only for Un-Exempted Establishments</td><th align="left" width="70%">EMPLOYEE'S PROVIDENT FUND ORGANISATION</th></tr>
     <tr><td colspan="9" align="center">FORM 12 - A (Revised)</td></tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
     <tr><td colspan="9" align="center">Employees Provident Fund and Misc. Provision Act 1952 - Employees Pension Scheme (Paragraph 20(4) )</td></tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
    <tr><td colspan="9" align="left">Name and Address of the Establishment :</td></tr>
     </thead>
     </table>
     <table  width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
    <tr><td><b><?echo $company_name;?></b></td><td>Currency Period from March To February</td><td>To be filled by the EFFO</td></tr>
    <? $sql1=mysql_query("select * from db_companymaster where companyname='$company_name'");
       $row1=mysql_fetch_array($sql1);
       $address=$row1['address'];
       $pfno=$row1['pfno'];
    ?>
    <tr><td colspan="9" align="left"><?echo $address;?></td></tr>
    <tr><td align="left">Statement of Contribution for the month of</td><td align="right">Group Code:</td></tr>
    </table>

    <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <tr>
     <td>&nbsp;</td>
     </tr>
    <tr>
    <td>Code No: KN/HBL/<?echo $pfno;?></td>
    <td align="center">Statutory rate of Contribution : @ 12 %</td>
    <td>Establishment Status:</td>
    </tr>
    </table>

    <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
    <tr>
    <td width="75px;" style=" border-right: 1px solid;border-top: 1px solid;border-left: 1px solid;">&nbsp;</td>
    <td width="75px;" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td width="75px;" colspan="2" style=" border-right: 1px solid;border-top: 1px solid;">Amount of Contribution (3)</td>
    <td width="75px;" colspan="2" style=" border-right: 1px solid;border-top: 1px solid;">Amount of Contribution remitted (4)</td>
    <td width="75px;" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td width="75px;" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td width="75px;" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    </tr>

    <tr>
    <td align="center" style=" border-right: 1px solid;border-left: 1px solid;">Particulars (1)</td>
    <td align="center" style=" border-right: 1px solid;">Wages on which Contributions are payable (2)</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">Recovered From the Workers</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">Payable by the Employer</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">Employee's Contribution</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">Employer's Contribution</td>
    <td align="center" style=" border-right: 1px solid;">Amount of Administrative Charges due (5)</td>
    <td align="center" style=" border-right: 1px solid;">Amount of Administrative Charges remitted (6)</td>
    <td align="center" style=" border-right: 1px solid;">Date of Remittance (enclose triplicate copies of Challan/s)</td>
    </tr>

    <tr>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;border-left: 1px solid;">E.P.F.A/C No.01</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    </tr>

    <tr>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;border-left: 1px solid;">Pension Fund A/C No.10</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    </tr>

    <tr>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;border-left: 1px solid;border-bottom: 1px solid;">E.D.L.I. A/C No.21</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;border-bottom: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;border-bottom: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;border-bottom: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;border-bottom: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;border-bottom: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;border-bottom: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;border-bottom: 1px solid;">&nbsp;</td>
    <td align="center" style=" border-right: 1px solid;border-top: 1px solid;border-bottom: 1px solid;">&nbsp;</td>
    </tr>

    <tr>
    <td>&nbsp;</td>
    </tr>
    </table>

    <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
    <tr>
    <td>Total No. of Employees</td>
    <td align="right">Name & Address of the : STATE BANK OF INDIA  MAIN  BRANCH   BELGAUM</td>
    </tr>

    <tr>
    <td>Contract: -- </td><td align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Bank in which the Amount is remitted</td>
    </tr>

    <tr>
    <td>Rest:</td>
    </tr>

    <tr>
    <td>Total:</td>
    </tr>
    </table>

    <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
    <tr>

    <td width="70%;">
    <table width="700px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
    <tr>
    <td style=" border-right: 1px solid;border-top: 1px solid;border-left: 1px solid;">Details of Subscribers</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;">E.P.F.</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;">Pension Fund</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;">E.D.L.I.</td>
    </tr>

    <tr>
    <td style=" border-right: 1px solid;border-top: 1px solid;border-left: 1px solid;">No. of Subscribers as per last month</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    </tr>

    <tr>
    <td style=" border-right: 1px solid;border-top: 1px solid;border-left: 1px solid;">No. of New Subscribers (Vide Form 5)</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    </tr>

    <tr>
    <td style=" border-right: 1px solid;border-top: 1px solid;border-left: 1px solid;">No. of Subscribers Left Service (Vide Form 10)</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;">&nbsp;</td>
    </tr>

    <tr>
    <td style=" border-right: 1px solid;border-top: 1px solid;border-left: 1px solid;border-bottom: 1px solid;">Net Total Numbers of Subscribers</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;border-bottom: 1px solid;">&nbsp;</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;border-bottom: 1px solid;">&nbsp;</td>
    <td style=" border-right: 1px solid;border-top: 1px solid;border-bottom: 1px solid;">&nbsp;</td>
    </tr>
    </table>
    </td>

    <td width="70%;">
    <table>
    <tr>
    <td align="right">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature of the Employer</td>
    </tr>
    <tr>
    <td align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(with Official Seal)</td>
    </tr>
    </table>

    </td>

    </tr>

    </table>


<?

?>