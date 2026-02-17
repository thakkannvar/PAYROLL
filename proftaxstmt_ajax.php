<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
     $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

        $lastdayofmonth=$num_of_days."/".$month_in_num."/".$year;
        $monthsql=$month_in_num."/".$year;
        include('dbconnection.php');
        include('paging.php');
        //echo $month_in_num;
       if($month_in_num == '04' )
       {
        $from="01-Apr-$year";
        $to="30-Apr-$year";
       }
       else if ($month_in_num == '05')
       {
          $from="01-May-$year";
        $to="31-May-$year";
       }
       else if($month_in_num == '06')
       {
        $from="01-Jun-$year";
        $to="30-Jun-$year";
       }
       else if($month_in_num == '07' )
       {
           $from="01-Jul-$year";
        $to="31-Jul-$year";
       }
        else if($month_in_num == '08' )
       {
           $from="01-Aug-$year";
        $to="31-Aug-$year";
       }
       else if($month_in_num == '09')
       {
        $from="01-Sep-$year";
        $to="30-Sep-$year";
       }
         else if($month_in_num == '10' )
       {
            $from="01-Oct-$year";
        $to="31-Oct-$year";
       }
         else if($month_in_num == '11' )
       {
           $from="01-Nov-$year";
        $to="30-Nov-$year";
       }

       else if($month_in_num == '03')
       {
        $from="01-Mar-$year";
        $to="31-Mar-$year";
       }
       else if($month_in_num == '12')
       {
        $from="01-Dec-$year";
        $to="31-Dec-$year";
       }
       else if($month_in_num =='01')
       {
          $from="01-Jan-$year";
        $to="31-Jan-$year";
       }
       else if( $month_in_num == '02')
       {

        $from="01-Feb-$year";
            if($year%4 == 0)
            {
                $to="29-Feb-$year";
            }
            else
            {
                $to="28-Feb-$year";
            }
       }

     $totalRs1=0;
     $totalRs2=0;
     $totalsum1=0;
     $totalsum2=0;
     $totalamount=0;

     $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
     $row2=mysql_fetch_array($sql2);
     $address = $row2['address'];
        ?>
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="11" align="center"><? echo $company_name;?></th></tr>
     <tr><th colspan="11" align="center"><? echo $address;?></th></tr>
     <tr><th colspan="11" align="center">PROFESSIONAL TAX STATEMENT FROM PERIOD <?echo $from?> TO <?echo $to;?></th></tr>
     <!--<tr><td align="left"  style="border: 1px solid;width:150px;text-align: center">Branch Name</td>
     <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">No. of Employees</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Rs.30</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Rs.60</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Rs.100</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Rs.150</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Rs.175</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Rs.200</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Total</td></tr>-->
     <tr><td align="left"  style="border: 1px solid;width:150px;text-align: center">Branch Name</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">No. Of Employee</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Exempt</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">175</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">200</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">300</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">175</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">200</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">300</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Total</td></tr>
     </thead>

        <?
        $flag=$_REQUEST['flag'];
        if($flag == 1)
        {
        $sql1=mysql_query("select  Name from db_branchmaster where CompanyName='$company_name' group by Name");
        $num1=mysql_num_rows($sql1);
        while($row1=mysql_fetch_array($sql1))
        {
           $Branchname=$row1['Name'];


           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 = '$monthsql'");


           $num3=mysql_num_rows($sql3);

                  $Rs1 = 0;
                  $Rs2 = 0;
                  $Rs0 = 0;
                  $Rs3 = 0;
              while($row3=mysql_fetch_array($sql3))
              {
                $ProfTax=$row3['ProfTax'];
                $BranchName=$row3['BranchName'];
                $Rs0=$Rs0+1;
                if($ProfTax == 175)
                {
                  $Rs1 =$Rs1 + 1;
                }
                if($ProfTax == 200)
                {
                  $Rs2 =$Rs2 + 1;
                }
                if($ProfTax == 300)
                {
                  $Rs3=$Rs3 + 1;
                }
              } //end of while of monthly wage
              $multotalRs1=175*$Rs1;
              $multotalRs2=200*$Rs2;
              $multotalRs3=300*$Rs3;

              $addtotalRs=$multotalRs1+$multotalRs2+$multotalRs3;

              $totalRs1=$totalRs1+$Rs1;
              $totalRs2=$totalRs2+$Rs2;
              $totalRs3=$totalRs3+$Rs3;

              $totalsum1 = $totalsum1 + $multotalRs1;
              $totalsum2 = $totalsum2 + $multotalRs2;
              $totalsum3 = $totalsum3 + $multotalRs3;

              $totalamount= $totalamount + $addtotalRs;
             $Rs=($Rs0-($Rs2+$Rs1+$Rs3));
           ?>
           <tbody>
           <!--<tr><td align="center"><?echo $BranchName;?></td><td align="center"><?echo $num3;?></td><td align="center"><?echo $rs1;?></td><td align="center"><?echo $Rs2;?></td><td align="center"><?echo $Rs3;?></td><td align="center"><?echo $Rs4;?></td><td align="center"><?echo $Rs5;?></td><td align="center"><?echo $Rs6;?></td><td align="center"><?echo $num3;?></td></tr>-->
           <tr><td align="center"><?echo $BranchName;?></td><td align="center"><?echo $Rs0;?></td><td align="center"><?echo $Rs;?></td><td align="center"><?echo $Rs1;?></td><td align="center"><?echo $Rs2;?></td><td align="center"><?echo $Rs3;?></td><td align="center"><?echo $multotalRs1;?></td><td align="center"><?echo $multotalRs2;?></td><td align="center"><?echo $multotalRs3;?></td><td align="center"><?echo $addtotalRs;?></td></tr>

           <?


        } //end of while of branch name

        }  //end of flag1
        if($flag == 2)
        {
        $Branchname=$_REQUEST['Branchname'];


           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 = '$monthsql' ");


           $num3=mysql_num_rows($sql3);

                  $Rs1 = 0;
                  $Rs2 = 0;
                  $Rs3 = 0;
             $Rs0 = 0;
              while($row3=mysql_fetch_array($sql3))
              {
                $ProfTax=$row3['ProfTax'];
                $BranchName=$row3['BranchName'];
                $Rs0=$Rs0+1;
                if($ProfTax == 175)
                {
                  $Rs1 =$Rs1 + 1;
                }
                if($ProfTax == 200)
                {
                  $Rs2 =$Rs2 + 1;
                }
                if($ProfTax == 300)
                {
                  $Rs3 =$Rs3 + 1;
                }

              } //end of while of monthly wage
              $multotalRs1=175*$Rs1;
              $multotalRs2=200*$Rs2;
              $multotalRs3=300*$Rs3;

              $addtotalRs=$multotalRs1+$multotalRs2+$multotalRs3;

              $totalRs1=$totalRs1+$Rs1;
              $totalRs2=$totalRs2+$Rs2;
              $totalRs3=$totalRs3+$Rs3;

              $totalsum1 = $totalsum1 + $multotalRs1;
              $totalsum2 = $totalsum2 + $multotalRs2;
              $totalsum3 = $totalsum3 + $multotalRs3;

              $totalamount= $totalamount + $addtotalRs;
            $Rs=($Rs0-($Rs2+$Rs1+$Rs3));
           ?>
           <tbody>
           <!--<tr><td align="center"><?echo $BranchName;?></td><td align="center"><?echo $num3;?></td><td align="center"><?echo $rs1;?></td><td align="center"><?echo $Rs2;?></td><td align="center"><?echo $Rs3;?></td><td align="center"><?echo $Rs4;?></td><td align="center"><?echo $Rs5;?></td><td align="center"><?echo $Rs6;?></td><td align="center"><?echo $num3;?></td></tr>-->
           <tr><td align="center"><?echo $BranchName;?></td><td align="center"><?echo $Rs0;?></td><td align="center"><?echo $Rs;?></td><td align="center"><?echo $Rs1;?></td><td align="center"><?echo $Rs2;?></td><td align="center"><?echo $Rs3;?></td><td align="center"><?echo $multotalRs1;?></td><td align="center"><?echo $multotalRs2;?></td><td align="center"><?echo $multotalRs3;?></td><td align="center"><?echo $addtotalRs;?></td></tr>

           <?

        } //end of flag 2
        if($flag == 3)
        {
        $state=$_REQUEST['state'];
        /*echo "select distinct b.Name from db_branchmaster b,db_companymaster c where b.CompanyName='$company_name' and b.CompanyName=c.companyname and c.state='$state'";*/
        $sql1=mysql_query("select  c.city as Name from db_companymaster c where c.CompanyName like '$company_name%' and c.state='$state' group by c.city");
        $num1=mysql_num_rows($sql1);
        while($row1=mysql_fetch_array($sql1))
        {
           $Branchname=$row1['Name'];

           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 = '$monthsql' ");


           $num3=mysql_num_rows($sql3);

                  $Rs1 = 0;
                  $Rs2 = 0;
                   $Rs3 = 0;
                    $Rs0 = 0;
              while($row3=mysql_fetch_array($sql3))
              {
                $ProfTax=$row3['ProfTax'];
                $BranchName=$row3['BranchName'];
                $Rs0=$Rs0+1;
                if($ProfTax == 175)
                {
                  $Rs1 =$Rs1 + 1;
                }
                if($ProfTax == 200)
                {
                  $Rs2 =$Rs2 + 1;
                }
                if($ProfTax == 300)
                {
                  $Rs3 =$Rs3 + 1;
                }

              } //end of while of monthly wage
              $multotalRs1=175*$Rs1;
              $multotalRs2=200*$Rs2;
              $multotalRs3=200*$Rs3;

              $addtotalRs=$multotalRs1+$multotalRs2+$multotalRs3;

              $totalRs1=$totalRs1+$Rs1;
              $totalRs2=$totalRs2+$Rs2;
              $totalRs3=$totalRs3+$Rs3;

              $totalsum1 = $totalsum1 + $multotalRs1;
              $totalsum2 = $totalsum2 + $multotalRs2;
              $totalsum3 = $totalsum3 + $multotalRs3;

              $totalamount= $totalamount + $addtotalRs;
              $Rs=($Rs0-($Rs2+$Rs1+$Rs3));
           ?>
           <tbody>
           <!--<tr><td align="center"><?echo $BranchName;?></td><td align="center"><?echo $num3;?></td><td align="center"><?echo $rs1;?></td><td align="center"><?echo $Rs2;?></td><td align="center"><?echo $Rs3;?></td><td align="center"><?echo $Rs4;?></td><td align="center"><?echo $Rs5;?></td><td align="center"><?echo $Rs6;?></td><td align="center"><?echo $num3;?></td></tr>-->
           <tr><td align="center"><?echo $BranchName;?></td><td align="center"><?echo $Rs0;?></td><td align="center"><?echo $Rs;?></td><td align="center"><?echo $Rs1;?></td><td align="center"><?echo $Rs2;?></td><td align="center"><?echo $Rs3;?></td><td align="center"><?echo $multotalRs1;?></td><td align="center"><?echo $multotalRs2;?></td><td align="center"><?echo $multotalRs3;?></td><td align="center"><?echo $addtotalRs;?></td></tr>


           <?
        } //end of while of branch name
        } //end of flag 3




      ?>

      <tr><td colspan="10">-----------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
       <tr><td></td><td></td><td></td><td align="center"><?echo $totalRs1;?></td><td align="center"><?echo $totalRs2;?></td><td align="center"><?echo $totalRs3;?></td><td align="center"><?echo $totalsum1;?></td><td align="center"><?echo $totalsum2;?></td><td align="center"><?echo $totalsum3;?></td><td align="center"><?echo $totalamount;?></td></tr>
      <tr><td colspan="10">-----------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
      <tr>
      <td>Cheque No.</td><td></td><td>Date : ../../....</td><td>&nbsp;</td><td>&nbsp;</td><td>Bank : </td>
      </tr>
      <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
      <tr>
      <td></td><td>CHECKED BY</td><td></td><td>PASSED BY</td><td></td>
      </tr>
           </tbody>
             </table>
        <?



?>