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
 <div class="single_record">
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="9" align="center"><? echo $company_name;?></th></tr>
     <?
     $sql1=mysql_query("select * from db_companymaster where companyname='$company_name'");
     $row1=mysql_fetch_array($sql1);
     $address=$row1['address'];
     ?>
     <tr><td colspan="9" align="center"><?echo $address;?></td></tr>
     <tr><td colspan="2" align="left"></td><td colspan="7" align="center">Contribution period from  to </td></tr>
<tr><td colspan="9">-----------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
<tr>
<td width="30px">Sr No</td>
<td width="30px">Ins. No</td>
<td width="144px">Name of the Employees</td>
<td width="100px">Total No.of DaysinContri periodwages paid</td>
<td width="100px">Total  Amount of Wages paid/pay in the contribution period</td>
<td width="98px">Total Employees  Contrib. in the period</td>
<td width="100px">Avg Daily Wages 24/23</td>
<td width="100px">Whether Still Continues & drawing wages</td>
<td width="100px">Remarks (Dispensary)</td>
</tr>
<tr><td colspan="9">-----------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     </thead>
     <tbody>
     <?
     $i=1;
     $grandgrossamt = 0;
     $grandesiamt = 0;
     $sql2=mysql_query("select f.ESINo,e.Name,f.EDays1,f.EDays2,f.EDays3,f.EDays4,f.EDays5,f.Days6,f.GrossAmount1,f.GrossAmount2,f.GrossAmount3,f.GrossAmount4,f.GrossAmount5,f.GrossAmount6,f.Esi1,f.Esi2,f.Esi3,f.Esi4,f.Esi5,f.Esi6,e.LeftDate,e.Dispensary from form7 f,db_employeemaster e where e.id=f.Id and e.Status='$user'");
      while($row2=mysql_fetch_array($sql2))
      {
       $ESINo=$row2['ESINo'];
       $Name=$row2['Name'];
       $EDays1=$row2['EDays1'];
       $EDays2=$row2['EDays2'];
       $EDays3=$row2['EDays3'];
       $EDays4=$row2['EDays4'];
       $EDays5=$row2['EDays5'];
       $Days6=$row2['Days6'];
       $NoofDays=$EDays1 + $EDays2 + $EDays3 + $EDays4 + $EDays5 + $Days6;
       $GrossAmount1=$row2['GrossAmount1'];
       $GrossAmount2=$row2['GrossAmount2'];
       $GrossAmount3=$row2['GrossAmount3'];
       $GrossAmount4=$row2['GrossAmount4'];
       $GrossAmount5=$row2['GrossAmount5'];
       $GrossAmount6=$row2['GrossAmount6'];
       $totalgrossamt=$GrossAmount1 + $GrossAmount2 + $GrossAmount3 + $GrossAmount4 + $GrossAmount5 + $GrossAmount6;
       $Esi1=$row2['Esi1'];
       $Esi2=$row2['Esi2'];
       $Esi3=$row2['Esi3'];
       $Esi4=$row2['Esi4'];
       $Esi5=$row2['Esi5'];
       $Esi6=$row2['Esi6'];
       $LeftDate=$row2['LeftDate'];
       $Dispensary=$row2['Dispensary'];
       $totalEsi=$Esi1 + $Esi2 + $Esi3 + $Esi4 + $Esi5 + $Esi6;
       if($NoofDays > 0)
       {
         $DailyWages=$totalgrossamt/$NoofDays;
       }
       if($LeftDate == "")
       {
         $Presentstatus="YES";
       }
       else
       {
         $Presentstatus="NO";
       }
      ?>
    <tr>
    <td><?echo $i;?></td>
    <td><?echo $ESINo;?></td>
    <td><?echo $Name;?></td>
    <td><?echo $NoofDays;?></td>
    <td><?echo $totalgrossamt;?></td>
    <td><?echo $totalEsi;?></td>
    <td><?echo $DailyWages;?></td>
    <td><?echo $Presentstatus;?></td>
    <td><?echo $Dispensary;?></td>
    </tr>
      <?
      $i++;
      $grandgrossamt=$grandgrossamt + $totalgrossamt;
       $grandesiamt=$grandesiamt + $totalEsi;
      }
     ?>
     <tr>
     <td></td>
     <td></td>
     <td></td>
     <td>Total Rs.</td>
     <td><?echo $grandgrossamt;?></td>
     <td><?echo $grandesiamt;?></td>
     <td></td>
     <td></td>
     <td></td>
     </tr>

     <tr>
     <td></td>
     <td></td>
     <td></td>
     <td>Employers Contri.</td>
     <td>@ 4.75%</td>
     <?
     $empcontri=$grandgrossamt * (4.75/100);
     ?>
     <td><?echo $empcontri;?></td>
     <td></td>
     <td></td>
     <td></td>
     </tr>

     <tr>
     <td></td>
     <td></td>
     <td></td>
     <td>TOTAL</td>
     <td></td>
     <?
     $tot=$grandesiamt + round($empcontri,2);
     ?>
     <td><?echo $tot;?></td>
     <td></td>
     <td></td>
     <td></td>
     </tr>
     </tbody>
     </table>
 </div>