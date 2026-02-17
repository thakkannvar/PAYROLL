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
 <!--<div class="single_record">-->
      <style>
    .break
    {
      page-break-before: always;
    }
      </style>

     <?
     $sql1=mysql_query("select * from db_companymaster where companyname='$company_name'");
     $row=mysql_fetch_array($sql1);
     $pfno=$row['pfno'];
     $address=$row['address'];

     $sql2=mysql_query("select * from db_employeemaster where CompanyName = '$company_name' and Status='$user'");
     while($row2=mysql_fetch_array($sql2))
     {
       $Employee_PFno=$row2['Employee_PFno'];
       $Name=$row2['Name'];
       $Father_Husband_Name=$row2['Father_Husband_Name'];
       $Employee_PFno=$row2['Employee_PFno'];
       $BirthDate=$row2['BirthDate'];
       $BirthDate=date("d-m-Y",strtotime($BirthDate));


     ?>
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <tbody>
     <tr><td align="center">The Employee's Provident Funds Scheme 1952 ( Paras 35 & 42 ) and</td></tr>
     <tr><td align="center">The Employee's Pension Scheme, 1955 ( Para 19 )</td></tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
     <tr><td align="center" style="font-size: 16px;"><b>Form 3 A ( Revised )</b></td></tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
     <tr><td align="center">(For unexempted establishments only)</td></tr>
     <tr><td align="center">CONTRIBUTION CARD FOR CURRENCY PERIOD FROM</td></tr>
     </tbody>
     </table>

     <table  width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
 <tr><td align="left">1. Account No.</td><td><?echo $pfno;?>/<?echo $Employee_PFno;?></td></tr>
     <tr><td align="left">2. Name / Surname ( In block capitals)</td><td><?echo $Name;?></td></tr>
     <tr><td align="left">3. Father's / Husband's Name</td><td><?echo $Father_Husband_Name;?></td></tr>
     <tr><td align="left">4. Date of Birth</td><td><?echo $BirthDate;?></td></tr>
     <tr><td align="left">5. Name and Address of the Factory -</td><td><?echo $company_name;?></td></tr>
     <tr><td align="left"> / Establishment</td><td><?echo $address;?></td></tr>
     <tr><td align="left">6. Statutory rate of Contribution</td><td>12%</td></tr>
     </table>

     <table  width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <tbody>
     <tr>
     <td>&nbsp;</td>
     </tr>
     <tr><th colspan="4" align="center">CONTRIBUTION CHART</th></tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
     <tr>
     <td>Code No. KN/HBL/</td>
     <td>KN/HBL/<?echo $pfno;?></td>
     <td>P.F. A/c. No.<?echo $Employee_PFno;?></td>
     <td>Name of the EE</td>
     </tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
     </tbody>
     </table>

     <table width="960px;" style="margin: 0 auto; border: 1px dotted;" cellpadding="0" cellspacing="0">
     <tr>
 <td rowspan="2" width="80px;" align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">Month</td>
 <td colspan="2" width="80px;" align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">Worker's Share</td>
     <td colspan="3" width="80px;" align="center"  style="border-bottom: 1px dotted; border-right: 1px dotted;">Employer's Share</td>
     <td rowspan="2" width="80px;" align="center"  style="border-bottom: 1px dotted; border-right: 1px dotted;">Ref.of Adv.</td>
     <td rowspan="2" width="80px;" align="center"  style="border-bottom: 1px dotted; border-right: 1px dotted;">No.of.days/ periodofnon contributing service(ifany)</td>
     <td rowspan="2" width="210px;" align="center"  style="border-bottom: 1px dotted;">Remarks</td>
     </tr>

     <tr>
     <td width="80px;" align="center"  style="border-bottom: 1px dotted; border-right: 1px dotted;">Amount of Wages</td>
     <td width="80px;" align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">EPF</td>
     <td width="80px;" align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">EPF difference between 12% & 8 - 1 / 3%(if any)</td>
     <td width="80px;" align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">PENSION FUND Contribution 8 - 1 / 3%</td>
     <td width="80px;" align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">total </td>
     </tr>

     <tr>
     <td align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">1</td>
     <td align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">2</td>
     <td align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">3</td>
     <td align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">4a</td>
     <td align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">4b</td>
     <td align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">4c</td>
     <td align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">5</td>
     <td align="center" style="border-bottom: 1px dotted; border-right: 1px dotted;">6</td>
     <td align="center" style="border-bottom: 1px dotted;">7</td>
     </tr>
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
     <td align="center" width="80px;" style="border-right: 1px dotted;">Mar - <?echo $year;?></td>
     <td align="center" width="80px;" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" width="80px;" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" width="80px;" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" width="80px;" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" width="80px;" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" width="80px;" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" width="80px;" style="border-right: 1px dotted;">Mar - </td>
     <td align="center">a) Dtd of leaving service if any</td>
     </tr>

     <tr>
     <td align="center" style="border-right: 1px dotted;">Apr - <?echo $year;?></td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center">b) Reasons for leaving</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px dotted;">May - <?echo $year;?></td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center">service, if any Certified </td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px dotted;">Jun - <?echo $year;?></td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center"> that the total amount of</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px dotted;">Jul - <?echo $year;?></td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center">contributions (both shares)</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px dotted;">Aug - <?echo $year;?></td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center">indicated in this card i.e.</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px dotted;">Sep - <?echo $year;?></td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center">Rs.</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px dotted;">Oct - <?echo $year;?></td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center">has already been remitted</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px dotted;">Nov - <?echo $year;?></td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center">in full in EPF A/c. No.1and</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px dotted;">Dec - <?echo $year;?></td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center"> Pension Fund A/c. No.10</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px dotted;">Jan - <?echo $nextyear;?></td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center"> Rs.</td>
     </tr>

      <tr>
     <td align="center" style="border-right: 1px dotted;">Feb - <?echo $nextyear;?></td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center" style="border-right: 1px dotted;">Mar - </td>
     <td align="center">( Vide note below ) .</td>
     </tr>
     </table>

     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <tr>
     <td>&nbsp;</td>
     </tr>

     <tr>
     <td>&nbsp;</td>
     </tr>

     <tr>
     <td align="right">Signature of Employer</td>
     </tr>
     <tr>
     <td align="right">( Office Seal )</td>
     </tr>

     <tr>
     <td align="left" style="font-size: 11px;">Certified theat the difference between the total of the contribution shown under Cols.3&4a & 4b of the above of table and that arrived at on the</td>
     </tr>
     <tr>
     <td align="left" style="font-size: 11px;">total wages shown in column 2 at the prescribed rate is solely due to rounding off on contributions to the nearest rupee under the rules.</td>
     </tr>
     <tr>
     <td align="left" style="font-size: 11px;">NOTE : 1)  In resepect to the form 3A sent to the Regional Office during the course of the currency period for the purpose of final settlement of </td>
     </tr>
     <tr>
     <td align="left" style="font-size: 11px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;the account of the member who has left service, details of date and reasons for leaving service should be furnished under col.7 (a) & (b).</td>
     </tr>
     <tr>
     <td align="left" style="font-size: 11px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2) In respect of those who are not members of the Pension Fund the employers share of contribution to the EPF will be 8 - 1 / 13 or 10%</td>
     </tr>
     <tr>
     <td align="left" style="font-size: 11px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;as the case may be & is to be shown under column 4 (a).</td>
     </tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
     <tr>
     <td>&nbsp;</td>
     </tr>
     </table>
     <div class="break"></div>

     <?
     }
     ?>


<!--     </div>   -->