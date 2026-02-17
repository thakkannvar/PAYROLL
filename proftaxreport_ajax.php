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
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

        $lastdayofmonth=$num_of_days."/".$month_in_num."/".$year;
        $monthsql=$month_in_num."/".$year;
        include('dbconnection.php');
       // include('paging.php');

       if($month_in_num == 04 || $month_in_num == 05)
       {
        $from="01-Apr-$year";
        $to="31-May-$year";
       }
       else if($month_in_num == 06 || $month_in_num == 07 || $month_in_num == "08")
       {
        $from="01-Jun-$year";
        $to="31-Aug-$year";
       }
       else if($month_in_num == 09 || $month_in_num == 10 || $month_in_num == 11)
       {
        $from="01-Sep-$year";
        $to="30-Nov-$year";
       }
       else if($month_in_num == 03)
       {
        $from="01-Mar-$year";
        $to="31-Mar-$year";
       }
       else if($month_in_num == 12)
       {
        $from="01-Dec-$year";
        $to="31-Dec-$year";
       }
       else if($month_in_num ==01 || $month_in_num == 02)
       {
        $previousyear= $year - 1;
        $from="01-Dec-$previousyear";
            if($year%4 == 0)
            {
                $to="29-Feb-$year";
            }
            else
            {
                $to="28-Feb-$year";
            }
       }

       $totalemployee=0;
       $totalrs1=0;
       $totalRs2=0;
       $totalRs3=0;
       $totalRs4=0;
       $totalRs5=0;
       $totalRs6=0;
     $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
     $row2=mysql_fetch_array($sql2);
     $address = $row2['address'];
        ?>
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="9" align="center"><? echo $company_name;?></th></tr>
     <tr><th colspan="9" align="center"><? echo $address;?></th></tr>
     <tr><th colspan="9" align="center">PROFESSIONAL TAX STATEMENT FROM PERIOD <?echo $from?> TO <?echo $to;?></th></tr>
     <tr><td align="left"  style="border: 1px solid;width:150px;text-align: center">Branch Name</td>
     <td align="left" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">No. of Employees</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Rs.30</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Rs.60</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Rs.100</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Rs.150</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Rs.175</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Rs.200</td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;width:80px;text-align: center">Total</td></tr>
     </thead>

        <?
        $flag=$_REQUEST['flag'];
        if($flag == 1)
        {
        $sql1=mysql_query("select distinct Name from db_branchmaster where CompanyName='$company_name'");
        $num1=mysql_num_rows($sql1);
        while($row1=mysql_fetch_array($sql1))
        {
           $Branchname=$row1['Name'];

          if($month_in_num >= 04 && $month_in_num <= 05)
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('04/$year','05/$year') and proftax > 0");
          }
           if($month_in_num >= "06" && $month_in_num <= "08")
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('06/$year','07/$year','08/$year') and proftax > 0");
          }
           if($month_in_num >= 09 && $month_in_num <= 11)
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('09/$year','10/$year','11/$year') and proftax > 0");
          }
          if($month_in_num >= 01 && $month_in_num <= 02)
          {
           $preyear=$year - 1;
         /*  echo "select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('01/$year','12/$preyear','02/$year') and proftax > 0"; */
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('01/$year','12/$preyear','02/$year') and proftax > 0");
          }
           if($month_in_num == 12)
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 = '12/$year' and proftax > 0");
          }
          if($month_in_num == 03)
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 = '03/$year' and proftax > 0");
          }

           $num3=mysql_num_rows($sql3);

                  $rs1 = 0;
                  $Rs2 = 0;
                  $Rs3 = 0;
                  $Rs4 = 0;
                  $Rs5 = 0;
                  $Rs6 = 0;
              while($row3=mysql_fetch_array($sql3))
              {
                $ProfTax=$row3['ProfTax'];
                $BranchName=$row3['BranchName'];
                if($ProfTax == 30)
                {
                  $rs1 =$rs1 + 1;
                }
                if($ProfTax == 60)
                {
                  $Rs2 =$Rs2 + 1;
                }
                if($ProfTax == 100)
                {
                  $Rs3 =$Rs3 + 1;
                }
                if($ProfTax == 150)
                {
                  $Rs4 =$Rs4 + 1;
                }
                if($ProfTax == 175)
                {
                  $Rs5 =$Rs5 + 1;
                }
                if($ProfTax == 200)
                {
                  $Rs6 =$Rs6 + 1;
                }

              } //end of while of monthly wage
                $totalemployee=$totalemployee+$num3;
                $totalrs1=$totalrs1+$rs1;
                $totalRs2=$totalRs2+$Rs2;
                $totalRs3=$totalRs3+$Rs3;
                $totalRs4=$totalRs4+$Rs4;
                $totalRs5=$totalRs5+$Rs5;
                $totalRs6=$totalRs6+$Rs6;
           ?>
           <tbody>
           <tr><td align="center"><?echo $BranchName;?></td><td align="center"><?echo $num3;?></td><td align="center"><?echo $rs1;?></td><td align="center"><?echo $Rs2;?></td><td align="center"><?echo $Rs3;?></td><td align="center"><?echo $Rs4;?></td><td align="center"><?echo $Rs5;?></td><td align="center"><?echo $Rs6;?></td><td align="center"><?echo $num3;?></td></tr>


           <?


        } //end of while of branch name

        }  //end of flag1
        if($flag == 2)
        {
        $Branchname=$_REQUEST['Branchname'];

          if($month_in_num >= 04 && $month_in_num <= 05)
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('04/$year','05/$year') and proftax > 0");
          }
           if($month_in_num >= "06" && $month_in_num <= "08")
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('06/$year','07/$year','08/$year') and proftax > 0");
          }
           if($month_in_num >= 09 && $month_in_num <= 11)
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('09/$year','10/$year','11/$year') and proftax > 0");
          }
          if($month_in_num >= 01 && $month_in_num <= 02)
          {
           $preyear=$year - 1;
         /*  echo "select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('01/$year','12/$preyear','02/$year') and proftax > 0"; */
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('01/$year','12/$preyear','02/$year') and proftax > 0");
          }
           if($month_in_num == 12)
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 = '12/$year' and proftax > 0");
          }
          if($month_in_num == 03)
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 = '03/$year' and proftax > 0");
          }

           $num3=mysql_num_rows($sql3);

                  $rs1 = 0;
                  $Rs2 = 0;
                  $Rs3 = 0;
                  $Rs4 = 0;
                  $Rs5 = 0;
                  $Rs6 = 0;
              while($row3=mysql_fetch_array($sql3))
              {
                $ProfTax=$row3['ProfTax'];
                $BranchName=$row3['BranchName'];
                if($ProfTax == 30)
                {
                  $rs1 =$rs1 + 1;
                }
                if($ProfTax == 60)
                {
                  $Rs2 =$Rs2 + 1;
                }
                if($ProfTax == 100)
                {
                  $Rs3 =$Rs3 + 1;
                }
                if($ProfTax == 150)
                {
                  $Rs4 =$Rs4 + 1;
                }
                if($ProfTax == 175)
                {
                  $Rs5 =$Rs5 + 1;
                }
                if($ProfTax == 200)
                {
                  $Rs6 =$Rs6 + 1;
                }

              } //end of while of monthly wage
                $totalemployee=$totalemployee+$num3;
                $totalrs1=$totalrs1+$rs1;
                $totalRs2=$totalRs2+$Rs2;
                $totalRs3=$totalRs3+$Rs3;
                $totalRs4=$totalRs4+$Rs4;
                $totalRs5=$totalRs5+$Rs5;
                $totalRs6=$totalRs6+$Rs6;
           ?>
           <tbody>
           <tr><td align="center"><?echo $BranchName;?></td><td align="center"><?echo $num3;?></td><td align="center"><?echo $rs1;?></td><td align="center"><?echo $Rs2;?></td><td align="center"><?echo $Rs3;?></td><td align="center"><?echo $Rs4;?></td><td align="center"><?echo $Rs5;?></td><td align="center"><?echo $Rs6;?></td><td align="center"><?echo $num3;?></td></tr>

           <?

        } //end of flag 2
        if($flag == 3)
        {
        $state=$_REQUEST['state'];
     /*   echo "select distinct b.Name from db_branchmaster b,db_companymaster c where b.CompanyName='$company_name' and b.CompanyName=c.companyname and c.state='$state'";  */
        $sql1=mysql_query("select distinct b.Name from db_branchmaster b,db_companymaster c where b.CompanyName='$company_name' and b.CompanyName=c.companyname and c.state='$state'");
        $num1=mysql_num_rows($sql1);
        while($row1=mysql_fetch_array($sql1))
        {
           $Branchname=$row1['Name'];

          if($month_in_num >= 04 && $month_in_num <= 05)
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('04/$year','05/$year') and proftax > 0");
          }
           if($month_in_num >= "06" && $month_in_num <= "08")
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('06/$year','07/$year','08/$year') and proftax > 0");
          }
           if($month_in_num >= 09 && $month_in_num <= 11)
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('09/$year','10/$year','11/$year') and proftax > 0");
          }
          if($month_in_num >= 01 && $month_in_num <= 02)
          {
           $preyear=$year - 1;
         /*  echo "select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('01/$year','12/$preyear','02/$year') and proftax > 0"; */
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 in ('01/$year','12/$preyear','02/$year') and proftax > 0");
          }
           if($month_in_num == 12)
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 = '12/$year' and proftax > 0");
          }
          if($month_in_num == 03)
          {
           $sql3=mysql_query("select ProfTax,BranchName from db_monthlywage where  BranchName='$Branchname' and CompanyName='$company_name' and month1 = '03/$year' and proftax > 0");
          }

           $num3=mysql_num_rows($sql3);

                  $rs1 = 0;
                  $Rs2 = 0;
                  $Rs3 = 0;
                  $Rs4 = 0;
                  $Rs5 = 0;
                  $Rs6 = 0;
              while($row3=mysql_fetch_array($sql3))
              {
                $ProfTax=$row3['ProfTax'];
                $BranchName=$row3['BranchName'];
                if($ProfTax == 30)
                {
                  $rs1 =$rs1 + 1;
                }
                if($ProfTax == 60)
                {
                  $Rs2 =$Rs2 + 1;
                }
                if($ProfTax == 100)
                {
                  $Rs3 =$Rs3 + 1;
                }
                if($ProfTax == 150)
                {
                  $Rs4 =$Rs4 + 1;
                }
                if($ProfTax == 175)
                {
                  $Rs5 =$Rs5 + 1;
                }
                if($ProfTax == 200)
                {
                  $Rs6 =$Rs6 + 1;
                }

              } //end of while of monthly wage
                $totalemployee=$totalemployee+$num3;
                $totalrs1=$totalrs1+$rs1;
                $totalRs2=$totalRs2+$Rs2;
                $totalRs3=$totalRs3+$Rs3;
                $totalRs4=$totalRs4+$Rs4;
                $totalRs5=$totalRs5+$Rs5;
                $totalRs6=$totalRs6+$Rs6;
           ?>
           <tbody>
           <tr><td align="center"><?echo $BranchName;?></td><td align="center"><?echo $num3;?></td><td align="center"><?echo $rs1;?></td><td align="center"><?echo $Rs2;?></td><td align="center"><?echo $Rs3;?></td><td align="center"><?echo $Rs4;?></td><td align="center"><?echo $Rs5;?></td><td align="center"><?echo $Rs6;?></td><td align="center"><?echo $num3;?></td></tr>


           <?
        } //end of while of branch name
        } //end of flag 3

        ?>
      <tr><td colspan="9">---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
           <tr><td>&nbsp;</td><td align="center"><?echo $totalemployee;?></td><td align="center"><?echo $totalrs1;?></td><td align="center"><?echo $totalRs2;?></td><td align="center"><?echo $totalRs3;?></td><td align="center"><?echo $totalRs4;?></td><td align="center"><?echo $totalRs5;?></td><td align="center"><?echo $totalRs6;?></td><td align="center"><?echo $totalemployee;?></td>
            </tr>
      <tr><td colspan="9">---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
      <tr><td>No. of Employee's :<?echo $totalemployee;?> </td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
      <tr>
      <td></td><td width="110px;">NO. OF EMPLOYEES</td><td>* RATE</td><td>TOTAL AMOUNT</td>
      </tr>
      <?
      $multotalrs1=$totalrs1 * 30.00;
      $multotalRs2=$totalRs2 * 60;
      $multotalRs3=$totalRs3 * 100;
      $multotalRs4=$totalRs4 * 150;
      $multotalRs5=$totalRs5 * 175;
      $multotalRs6=$totalRs6 * 200;

      ?>
      <tr>
      <td></td><td align="center"><?echo $totalrs1;?> </td><td>* 30.00</td><td align="center"><?echo $multotalrs1;?></td>
      </tr>
      <tr>
      <td></td><td align="center"><?echo $totalRs2;?> </td><td>* 60.00</td><td align="center"><?echo $multotalRs2;?></td>
      </tr>
      <tr>
      <td></td><td align="center"><?echo $totalRs3;?></td><td>* 100.00</td><td align="center"><?echo $multotalRs3;?></td>
      </tr>
      <tr>
      <td></td><td align="center"><?echo $totalRs4;?></td><td>* 150.00</td><td align="center"><?echo $multotalRs4;?></td>
      </tr>
      <tr>
      <td></td><td align="center"><?echo $totalRs5;?></td><td>* 175.00</td><td align="center"><?echo $multotalRs5;?></td>
      </tr>
      <tr>
      <td></td><td align="center"><?echo $totalRs6;?></td><td>* 200.00</td><td align="center"><?echo $multotalRs6;?></td>
      </tr>
      <?
        $totalamount= $multotalrs1 + $multotalRs2 + $multotalRs3 + $multotalRs4 + $multotalRs5 + $multotalRs6;
      ?>
      <tr><td colspan="9">----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
       <tr><td></td><td>GROSS AMOUNT</td><td></td><td align="center"><?echo $totalamount;?></td></tr>
      <tr><td colspan="9">----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
      <tr>
      <td>Cheque No.</td><td></td><td></td><td>Date : ../../....</td><td>&nbsp;</td><td>&nbsp;</td><td>Bank : </td>
      </tr>
      <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
      <tr>
      <td></td><td>CHECKED BY</td><td></td><td>PASSED BY</td><td></td>
      </tr>
           </tbody>
             </table>
        <?



?>