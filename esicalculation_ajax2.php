<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        include('dbconnection.php');
        include('paging.php');
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];     
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
        $monthsql=$month_in_num."/".$year;

        ?>
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="4" align="center"><? echo $company_name;?></th></tr>
     <tr><th colspan="4" align="center">ESI CALCULATION REPORT FOR THE MONTH: <?echo $month;?> / <?echo $year;?></th></tr>
<tr><td colspan="4">------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     <tr>
     <td align="left">Branch Name : </td>
     <td>No. of Employees</td>
     <td>Gross Amount</td>
     <td>ESI Deduction @ 1.75%</td>
     </tr>
<tr><td colspan="4">------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     </thead>
        <?
         $totalemployee = 0;
         $totalgross = 0;
         $totalesided = 0;
        $sql3=mysql_query("select distinct Name from db_branchmaster where CompanyName='$company_name'");
        $num3=mysql_num_rows($sql3);
        while($row3=mysql_fetch_array($sql3))
        {
            $NewActwage1=0;
            $EsiAmt1=0;


           $BranchName=$row3['Name'];

        $sql1=mysql_query("select * from db_monthlywage where CompanyName='$company_name' and month1 = '$monthsql' and esi > 0 and id in (select id from db_employeemaster where status='$user' ) and BranchName='$BranchName'");
        $num1=mysql_num_rows($sql1);


            while($row1=mysql_fetch_array($sql1))
            {
             $MonthValue =$row1['month1'];
             $OTAmount =$row1['OTAmount'];
             $LTDoubleAmt =$row1['LTDoubleAmt'];
             $LTSingleAmt =$row1['LTSingleAmt'];
             $actwage =$row1['MonthlyWage'];
             $actwage1=$row1['basic']+$row1['da'];
             $Arrears =$row1['Add_Arrears'];
             $aaa =$row1['Add_AttenAllowance'];
             $bbb =$row1['Add_ProdAllowance'];
             $ccc =$row1['Add_ConvAllowance'];
             $ddd =$row1['Add_SpAllowance'];
             $eee =$row1['Add_TeaAllowance'];
             $fff =$row1['Add_MedAllowance'];
             $ggg =$row1['Add_OtherAllowance'];
             $esi =$row1['esi'];
             $b= $OTAmount - $LTDoubleAmt - $LTSingleAmt;
             $Total_Allowances=$aaa + $bbb + $ccc + $ddd + $eee + $fff + $ggg;

             $sql2=mysql_query("select PF_Slab,ESI_Slab from db_companystandards where CompanyName='$company_name' and Branch='$BranchName'");
             $row2=mysql_fetch_array($sql2);
             $PF_Slab=$row2['PF_Slab'];
             $ESI_Slab=$row2['ESI_Slab'];


      if($b > 0)
      {

         if ($actwage1<=$ESI_Slab)
         {
           $sal = $actwage + $Arrears + $b + $Total_Allowances;
           $Esii = $esi;
         }
         else
         {
            $sal=0;
            $Esii=0;
         }


             //call esi
             If($monthsql >= "01/2005")
             {
                  $EsAmt = 0;
                  $DotValue = 0;
                  $EsAmt = substr(strrchr($Esii, '.'), 1);

                  If($EsAmt >= "05" )
                  {
                      If($EsAmt != "")
                      {
                      $EsAmt =  current(explode(".", $EsAmt));
                      $Esii = Round($EsAmt, 0) + 1;
                      }
                  }
             }
             $Cal_Esi = $Esii;
             //end of call esi
         if($esi == $Esii)
         {
            $NewActwage=$sal;
            $NewActwage1=$NewActwage1+$NewActwage;
            $EsiAmt1=$EsiAmt1+$Esii;
         }
      }
      else
      {

          if ($actwage1<=$ESI_Slab)
         {
            $sal = $actwage + $Arrears + $b + $Total_Allowances;
            $Esii = $esi;
         }
         else
         {
            $sal=0;
            $Esii=0;
         }

             //call esi
             If($monthsql >= "01/2005")
             {
                  $EsAmt = 0;
                  $DotValue = 0;
                  $EsAmt = substr(strrchr($Esii, '.'), 1);

                  If($EsAmt >= "05" )
                  {
                      If($EsAmt != "")
                      {
                      $EsAmt =  current(explode(".", $EsAmt));
                      $Esii = Round($EsAmt, 0) + 1;
                      }
                  }
             }
             $Cal_Esi = $Esii;
             //end of call esi

         if($esi == $Esii)
         {
            $NewActwage=$sal;
            $NewActwage1=$NewActwage1+$NewActwage;
            $EsiAmt1=$EsiAmt1+$Esii;
         }
      }



            }//end of while
            if($num1>0)
            {
     ?>
     <tbody>
     <tr>
     <td><?echo $BranchName;?></td><td><?echo $num1;?></td><td><?echo round($NewActwage1);?></td><td><?echo $EsiAmt1;?></td>
     </tr>

     <?
       $totalemployee=$totalemployee + $num1;
       $totalgross=$totalgross + $NewActwage1;
       $totalesided=$totalesided + $EsiAmt1;
          } //end of num1
     }//end of branch name
     ?>
<tr><td colspan="4">------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     <tr>
      <td>Total</td> <td><?echo $totalemployee;?></td>  <td><?echo round($totalgross);?></td>   <td><?echo $totalesided;?></td>
     </tr>
<tr><td colspan="4">------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
<tr>
<td></td> <td>Number of Employee's </td> <td><?echo $totalemployee;?></td><td></td>
</tr>
<tr>
<td></td> <td>Total Gross Amount</td> <td><?echo round($totalgross);?></td><td></td>
</tr>
<tr>
<td></td> <td>Employee's contr. @1.75</td> <td><?echo round($totalesided);?></td> <td></td>
</tr>
<?
  //to calculate 4.75 of total gross amount
     $Contri=(round($totalgross) * 4.75)/100;

     if($Contri-round($Contri)>0)
     {
        $Contri=$Contri+1;
     }

     $grandtotal = $totalesided + $Contri;
     $grandtotalround= round($grandtotal);

?>
<tr>
<td></td> <td>Employee's contr. @4.75</td> <td><?echo round($Contri);?></td> <td></td>
</tr>
<tr><td colspan="4">------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
<tr>
<td></td> <td>GRAND TOTAL</td> <td><?echo round($grandtotal);?></td> <td></td>
</tr>
<tr><td colspan="4">------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
<tr>
<td></td> <td>ROUND UP AMOUNT</td> <td><?echo round($grandtotalround);?></td><td></td>
</tr>
<tr>
<td>&nbsp;</td> <td>&nbsp;</td>
</tr>
<tr>
<td></td> <td>CHECKED BY</td> <td>PASSED BY</td><td></td>
</tr>
     </tbody>
     </table>
         <?



?>