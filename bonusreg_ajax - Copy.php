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
        $datesql=$year."-".$month_in_num."-"."01";


     include('dbconnection.php');
     include('paging.php');
     $PMTMP=$_REQUEST['PMTMP'];
     $branch=$_REQUEST['branch'];
     $flag=$_REQUEST['flag'];

    // echo "flag".$flag;
     ?>
            <style>
      tr:hover { background: #EEEEEE; }
      .bordertopright
      {
       border-top: 1px solid;
       border-right: 1px solid;
       font-size: 12px;
       text-align: left;

      }
      .bordertopright1
      {
       border-top: 1px solid;
       border-right: 1px solid;
       font-size: 12px;
       text-align: right;
      }
      .bordertopright2
      {
       border-top: 1px solid;
       border-right: 1px solid;
       font-size: 12px;
       text-align: right;
       width: 70px;
      }
      .firstcell
      {
        border-top:1px solid;
        border-left:1px solid;
        border-right:1px solid;
      }
      .maintable
      {
         width:auto;
         margin:auto 0;
         font-family:Calibri;
         font-size=12px;
         empty-cells:show;
      }
      .maintable td
      {
        font-size:12px;
        padding:0px;
      }
       .allborder1
    {
     border: none;
     padding: 0px;
    }
     .allborder
    {
     border: 1px dotted;
     font-size: 8px;
     padding: 0px;
    }

      </style>

     <?
       // echo  "select * from db_companymaster where companyname='$company_name'";

          $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");

          $row2=mysql_fetch_array($sql2);
          $address=$row2['address'];
     ?>

     <?php

    // echo "abc"."\n".
     //govind start 09.08.2014 bonus cal start
     // echo "select id,name,BranchName from db_EmployeeMaster where CompanyName='$company_name'and Status='PMT' and BranchName = '$branch' order by id";
        if($flag==0)
        {
         $Sql ="select id,name,BranchName from db_EmployeeMaster where CompanyName='$company_name' and BranchName = '$branch'  order by id";
        }
        if($flag==1)
        {
         $Sql ="select id,name,BranchName from db_EmployeeMaster where CompanyName='$company_name'and Status='PMT'  order by id";
        }

        if($flag==2)
        {
          $Sql ="select id,name,BranchName from db_EmployeeMaster where CompanyName='$company_name'and Status='TMP'  order by id";
        }

        if($flag==3)
        {
            $Sql ="select id,name,BranchName from db_EmployeeMaster where CompanyName='$company_name'and Status='PMT' and BranchName = '$branch' order by id";
        }
        if($flag==4)
        {
            $Sql ="select id,name,BranchName from db_EmployeeMaster where CompanyName='$company_name'and Status='TMP' and BranchName = '$branch' order by id";
        }


      if($month=="April" || $month=="May" || $month=="June" || $month=="July" || $month=="August" || $month=="September" || $month=="October" || $month=="November" || $month=="December")
      {
        rptBonnusREgisterAprDec($Sql,$month,$month1,$month12,$company_name,$year);
      }
      if($month=="January" || $month=="February" || $month=="March")
      {
       // echo $company_name."====";
         rptBonnusRegister($Sql,$month,$month1,$month12,$company_name,$year);      
      }

       function rptBonnusRegister($Sql,$month,$month1,$month12,$company_name,$year)
       {
                    ////govind start
                     $PastYear = $year - 1;
                    // echo  $PastYear."--year" ;
                     $db_name1="payroll".$PastYear;
                     $month11="01/".$PastYear;
                     $month112="03/".$PastYear;

                     $month1="01/".$year;
                     $month12="03/".$year;

                      $STR3 = mysql_query("delete  from annualbonus");
                      $STR4 = mysql_query("delete  from AnnualBonusRegister");

              $sql1=mysql_query($Sql);
              $num2=mysql_num_rows($sql1);
              if($num2 > 0)
              {
              while($row2=mysql_fetch_array($sql1))
              {
                      $apr = 0; $may = 0; $jun = 0; $jul = 0; $aug = 0; $sept = 0; $oct = 0; $nov = 0; $dec = 0;  $jan = 0; $feb = 0; $mar = 0;
                      $apr1 = 0; $may1 = 0; $jun1 = 0; $jul1 = 0; $aug1 = 0; $sept1 = 0; $oct1 = 0; $nov1 = 0; $dec1 = 0; $jan1 = 0; $feb1 = 0; $mar1 = 0;
                      $PT1 = 0; $PT2 = 0; $PT3 = 0; $PT4 = 0; $PT5 = 0; $PT6 = 0; $PT7 = 0; $PT8 = 0; $PT9 = 0; $PT10 = 0; $PT11 = 0; $PT12 = 0;
                      $pd1 = 0; $pd2 = 0; $pd3 = 0; $pd4 = 0; $pd5 = 0; $pd6 = 0; $pd7 = 0; $pd8 = 0; $pd9 = 0; $pd10 = 0; $pd11 = 0; $pd12 = 0;

                      $TempBonus = 0;
                      $id= $row2['id'];
                      $BranchName = $row2['BranchName'];
                      $totamt = 0 ;
                      $TempBonusMonth = 0;
                      $salary1 = 0;

                      //// '-------------------------------------------Connect Previous Year------------------------------------------------
                      //Call BonusLastYear_Register(MSal.Fields(0), MSal.Fields("BranchName"))

                      //---------------------------------------------Gross Amount Data From Apr-Dec----------------------------------------------

                      $totamt = 0;
                      $salary = 0;
                      $sql2 = mysql_query("select sum(MonthlyWage),sum(Add_Arrears) from $db_name1.db_MonthlyWage where ID='$id' and month1>='$month1' and month1<= '$month12'");
                      $num2=mysql_num_rows($sql2);
                      if($num2 > 0)
                      {
                          $row3=mysql_fetch_array($sql2);
                          $monthlywage_1=$row3['sum(MonthlyWage)'];
                          $arrears = $row3['sum(Add_Arrears)'];
                          if($monthlywage_1=="")
                          {
                              $monthlywage_1=0;
                          }

                         if($arrears=="")
                          {
                              $arrears=0;
                          }

                          $salary = 0;
                          $salary = $salary + $monthlywage_1 + $arrears;
                        //  echo $salary."---line 121";

                          $sql_select=mysql_query("select Bonus from $db_name1.db_CompanyStandards where CompanyName='$company_name'");
                          $no=mysql_num_rows($sql_select);
                          if($no>0)
                          {
                            $row12=mysql_fetch_array($sql_select);
                            $bonus=$row12['Bonus'];
                            $totamt =  $monthlywage_1;
                            /*$PT1 = ($totamt * $bonus) / 100;
                            $TempBonus = (($PT1) / ($nMonth - 3)) +$TempBonus;*/
                          }
                       }

                      //==========================No of Days Worked Start====================
                                $DaysWorked = 0;

                                $sql55=mysql_query("select sum(Working)+ sum(Holiday) + sum(Leave1) as total from $db_name1.Monthlychildattend where ID='$id' and month>='$month1'  and month<= '$month12'");
                                $num55=mysql_num_rows($sql55);
                                if($num55>0)
                                {
                                  $row55=mysql_fetch_array($sql55);
                                  $DaysWorked = 0;
                                  $total=$row55['total'];

                                  if($total=="")
                                  {
                                    $total=0;
                                  }
                                    $DaysWorked = $DaysWorked + $total;
                                }
                      //==========================No of Days Worked End====================
                     //echo "select sum(MonthlyWage),sum(add_arrears) from $db_name1.db_MonthlyWage where ID='$id' and month1>='$month1'  and month1<= '$month12'  and GrossAmt > 0";
                     $sql51= mysql_query("SELECT SUM(MonthlyWage),SUM(add_arrears) FROM $db_name1.db_MonthlyWage WHERE ID='$id' AND month1>='$month1' AND month1<= '$month12' AND GrossAmt > 0");
                    $num51=mysql_num_rows($sql51);

                      if($num51>0)
                     {
                         $salary1 = 0;
                     }
                     else
                     {         //mysql_fetch_array(mysql_query(""))
                       $row51=mysql_fetch_array($sql51);
                       $monthlywage_1=$row51['sum(MonthlyWage)'];
                       $arrears=$row51['sum(add_arrears)'];
                       $salary1 = $salary1 + $monthlywage_1+$arrears;

                     }

                      //---------------------------------------------Data From Jan,Feb,Mar----------------------------------------------
                      $month1_1="01".$year;
                     $month12_3="03".$year;
                    $sql2 = mysql_query("select sum(GrossAmt),sum(MonthlyWage),sum(Add_Arrears) from db_MonthlyWage where ID='$id' and month1>='$month1_1'  and month1<= '$month12_3' ");
                      $num2=mysql_num_rows($sql2);
                      if($num2 > 0)
                      {
                          $row3=mysql_fetch_array($sql2);
                          $monthlywage_1=$row3['sum(MonthlyWage)'];
                          $arrears = $row3['sum(Add_Arrears)'];
                          if ($monthlywage_1=="")
                          {
                              $monthlywage_1=0;
                          }

                         if($arrears=="")
                          {
                              $arrears=0;
                          }

                          $salary = 0;
                          $salary = $salary + $monthlywage_1 + $arrears;

                         // echo "--194".$salary."---line 194";

                          $sql_select=mysql_query("select Bonus from db_CompanyStandards where CompanyName='$company_name'");
                          $no=mysql_num_rows($sql_select);
                          if($no>0)
                          {
                            $row12=mysql_fetch_array($sql_select);
                            $bonus=$row12['Bonus'];
                            $totamt = $totamt + $monthlywage_1 + $arrears;
                            $PT1 = ($totamt * $bonus) / 100;

                          }
                       }

                       $sql61=mysql_query("select count(GrossAmt) from $db_name1.db_MonthlyWage where ID='$id' and month1>='$month1'  and month1<= '$month12'  and GrossAmt > 0");
                       $num61=mysql_num_rows($sql61);
                       if($num61>0)
                       {
                         $row61=mysql_fetch_array($sql61);
                          $TempBonusMonth=$row61['count(GrossAmt)'];
                         if($TempBonusMonth!=0 && $TempBonusMonth=="")
                         {
                          $TempBonusMonth=$TempBonusMonth;
                         }
                         else
                         {
                           $TempBonusMonth=0;
                         }

                       }


                       $sql62=mysql_query("select count(GrossAmt) from db_MonthlyWage where ID='$id' and month1>='$month1_1'  and month1<= '$month12_3'  and GrossAmt > 0");
                       $num62=mysql_num_rows($sql62);
                       if($num61>0)
                       {
                         $row62=mysql_fetch_array($sql62);
                          $TempBonusMonth1=$row62['count(GrossAmt)'];
                         if($TempBonusMonth1!=0 && $TempBonusMonth1=="")
                         {
                          $TempBonus=round(($PT1)/($TempBonusMonth+$TempBonusMonth1));
                         }
                         else
                         {
                           $TempBonusMonth1=0;
                         }

                       }

                      //Call Calculate_Bonus(MSal.Fields(0), MSal.Fields("BranchName"))
                          $sql4=mysql_query( "select GrossAmt,ProfTax,month1 from $db_name1.db_MonthlyWage where ID='$id' and month1>='$month1'  and month1<= '$month12' ");
                      $num4=mysql_num_rows($sql4);
                      if($num4>0)
                      {
                          while ($row4=mysql_fetch_array($sql4))
                          {
                                 $month=$row4['month1'];
                                 //echo "month".$month;

                                 //  echo "04"."/".$year;
                               if($month=="04"."/".$year)
                              {
                                      $apr =$row4['GrossAmt'];
                                      $apr1=$row4['ProfTax'];

                                    if($apr1=="")
                                    {
                                      $apr1=0;
                                    }
                                 //echo"select *  from DB_ProfTaxMaster where BranchName='$BranchName';

                                    $sql5=mysql_query("select *  from $db_name1.DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($apr+$TempBonus >=$Slabfrom)
                                       {
                                        $pd1=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="05"."/".$year)
                              {
                                      $may=$row4['GrossAmt'];
                                      $may1=$row4['ProfTax'];

                                    if($may=="")
                                    {
                                      $may1=0;
                                    }
                                    $sql5=mysql_query("select *  from $db_name1.DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($jan+$TempBonus >=$Slabfrom)
                                       {
                                        $pd2=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="06"."/".$year)
                              {
                                      $jun=$row4['GrossAmt'];
                                      $jun1=$row4['ProfTax'];

                                    if($jun1=="")
                                    {
                                      $jun1=0;
                                    }
                                    $sql5=mysql_query("select *  from $db_name1.DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($jun+$TempBonus >=$Slabfrom)
                                       {
                                        $pd3=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="07"."/".$year)
                              {
                                      $jul=$row4['GrossAmt'];
                                      $jul1=$row4['ProfTax'];

                                    if($jul1=="")
                                    {
                                      $jul1=0;
                                    }
                                    $sql5=mysql_query("select *  from $db_name1.DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($jul+$TempBonus >=$Slabfrom)
                                       {
                                        $pd4=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="08"."/".$year)
                              {
                                      $aug=$row4['GrossAmt'];
                                      $aug1=$row4['ProfTax'];

                                    if($aug1=="")
                                    {
                                      $aug1=0;
                                    }
                                    $sql5=mysql_query("select *  from $db_name1.DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($aug+$TempBonus >=$Slabfrom)
                                       {
                                        $pd5=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="09"."/".$year)
                              {
                                      $sept=$row4['GrossAmt'];
                                      $sept1=$row4['ProfTax'];

                                    if($sept1=="")
                                    {
                                      $sept1=0;
                                    }
                                    $sql5=mysql_query("select *  from $db_name1.DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($sept+$TempBonus >=$Slabfrom)
                                       {
                                        $pd6=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="10"."/".$year)
                              {
                                      $oct=$row4['GrossAmt'];
                                      $oct1=$row4['ProfTax'];

                                    if($oct1=="")
                                    {
                                      $oct1=0;
                                    }
                                    $sql5=mysql_query("select *  from $db_name1.DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($oct+$TempBonus >=$Slabfrom)
                                       {
                                        $pd7=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="11"."/".$year)
                              {
                                      $nov=$row4['GrossAmt'];
                                      $nov1=$row4['ProfTax'];

                                    if($nov1=="")
                                    {
                                      $nov1=0;
                                    }
                                    $sql5=mysql_query("select *  from $db_name1.DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($nov+$TempBonus >=$Slabfrom)
                                       {
                                        $pd8=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="12"."/".$year)
                              {
                                      $dec=$row4['GrossAmt'];
                                      $dec1=$row4['ProfTax'];

                                    if($dec1=="")
                                    {
                                      $dec1=0;
                                    }
                                    $sql5=mysql_query("select *  from $db_name1.DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($dec+$TempBonus >=$Slabfrom)
                                       {
                                        $pd9=$row5['Amount'];
                                       }
                                      }
                                    }
                               }
                             }
                       }

                      $sql4=mysql_query( "select GrossAmt,ProfTax,month1 from db_MonthlyWage where ID='$id' and month1>='$month1_1'  and month1<= '$month12_3' ");
                      $num4=mysql_num_rows($sql4);
                      if($num4>0)
                      {
                          while ($row4=mysql_fetch_array($sql4))
                          {
                                 $month=$row4['month1'];
                                 //echo "month".$month;
                              if($month=="01"."/".$year)
                              {
                                      $jan=$row4['GrossAmt'];
                                      $jan1=$row4['ProfTax'];

                                    if($jan1=="")
                                    {
                                      $jan1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($num5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($jan+$TempBonus >=$Slabfrom)
                                       {
                                        $pd10=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="02"."/".$year)
                              {
                                      $feb=$row4['GrossAmt'];
                                      $feb1=$row4['ProfTax'];

                                    if($feb1=="")
                                    {
                                      $feb1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($feb+$TempBonus >=$Slabfrom)
                                       {
                                        $pd11=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="03"."/".$year)
                              {
                                      $mar =$row4['GrossAmt'];
                                      $mar1=$row4['ProfTax'];

                                    if($mar1=="")
                                    {
                                      $mar1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($mar+$TempBonus >=$Slabfrom)
                                       {
                                        $pd12=$row5['Amount'];
                                       }
                                      }
                                    }
                               }
                          }
                      }


                                $sql55=mysql_query("select sum(Working)+ sum(Holiday) + sum(Leave1) as total from Monthlychildattend where ID='$id' and month>='$month1'  and month<= '$month12'");
                                $num55=mysql_num_rows($sql55);
                                if($num55>0)
                                {
                                  $row55=mysql_fetch_array($sql55);
                                  $DaysWorked = 0;
                                  $total=$row55['total'];

                                  if($total=="")
                                  {
                                    $total=0;
                                  }
                                    $DaysWorked = $DaysWorked + $total;
                                }

                                //echo "apr".$apr;
                                if ( ($apr > 0) || ($may > 0) || ($jun > 0) || ($jul > 0) || ($aug > 0) || ($sept > 0) || ($oct > 0) || ($nov > 0) || ($dec > 0) || ($jan > 0) || ($feb > 0) || ($mar > 0) )
                                {
                                  // echo "Insert into annualbonus values('$id', '$apr ', '$may', '$jun ', '$jul' , '$aug', '$sept', '$oct', '$nov', '$dec', '$jan', '$feb', '$mar', '$apr1', '$may1', '$jun1', '$jul1', '$aug1', '$sept1', '$oct1', '$nov1', '$dec1', '$jan1', '$feb1', '$mar1', '$pd1', '$pd2', '$pd3' , '$pd4', '$pd5', '$pd6' , '$pd7', '$pd8', '$pd9', '$pd10', '$pd11', '$pd12',0)";
                                   $Sql33 =mysql_query("Insert into annualbonus values('$id', '$apr ', '$may', '$jun ', '$jul' , '$aug', '$sept', '$oct', '$nov', '$dec', '$jan', '$feb', '$mar', '$apr1', '$may1', '$jun1', '$jul1', '$aug1', '$sept1', '$oct1', '$nov1', '$dec1', '$jan1', '$feb1', '$mar1', '$pd1', '$pd2', '$pd3' , '$pd4', '$pd5', '$pd6' , '$pd7', '$pd8', '$pd9', '$pd10', '$pd11', '$pd12',0)");

                                 if ($BranchName!= "")
                                 {
                                       $oyear=$year-1;
                                      //***for PMT employees of impressions and elegant
                                      $month3_3old="03/".$oyear;
                                      $month3_3="03/".$year;
                                     if (($id > 1000 && $id < 2001) || ($id > 3000 && $id < 4001))
                                     {
                                         $sql73=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                         $sql74=mysql_query("select basic,da,monthlywage,add_arrears,month1 from db_monthlywage where id='$id' and trim(branchname)='$BranchName'and trim(companyname)='$company_name' and month1<= '$month3_3'");
                                     }


                                      //***for TMP employees of impressions and elegant
                                    if (($id > 2000 && $id < 3000) || ($id > 4000 && $id < 5001))
                                     {
                                             $sql73=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                             $sql74=mysql_query("select basic,da,monthlywage,add_arrears,month1 from db_monthlywage where id='$id' and trim(branchname)='$BranchName'and trim(companyname)='$company_name' and month1<= '$month3_3'");
                                     }

                                     if ($id > 5001)
                                     {
                                        $sql73=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                        $sql74=mysql_query("select basic,da,monthlywage,add_arrears,month1 from db_monthlywage where id='$id' and trim(branchname)='$BranchName'and trim(companyname)='$company_name' and month1<= '$month3_3'");
                                     }

                                    // echo "---" ;
                                    // echo "select basic,da,monthlywage,add_arrears,month1 from $dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'";
                                 $num73=mysql_num_rows($sql73);
                                 $num74=mysql_num_rows($sql74);

                                $absflag=0;
                                if($num73>0 && $absflag!=1)
                                {
                                 while($row73=mysql_fetch_array($sql73))
                                 {
                                   $basic=$row73['basic'];
                                   $da=$row73['da'];
                                   $add_arrears=$row73['add_arrears'];
                                   $monthlywage=$row73['monthlywage'];
                                   if(($basic+$da)!=$monthlywage)
                                   {
                                        $absflag = 1 ;

                                   }
                                 }
                                }

                                 if($num74>0 && $absflag!=1)
                                {
                                 while($row74=mysql_fetch_array($sql74))
                                 {
                                   $basic=$row74['basic'];
                                   $da=$row74['da'];
                                   $monthlywage=$row74['monthlywage'];
                                   if(($basic+$da)!= $monthlywage)
                                   {
                                        $absflag = 1 ;
                                        //exit fun
                                   }
                                 }
                                }
                                 $sql75=mysql_query("select id,basic,da,monthlywage,add_arrears from dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                $num75=mysql_query($sql75);
                                if($num75>0)
                                {
                                  $mcount=0;
                                  while($row75=mysql_fetch_array($sql75))
                                  {
                                      $monthlywage1=$row75['monthlywage'];
                                      $add_arrears=$row75['add_arrears'];
                                     if($monthlywage<$monthlywage1)
                                     {
                                       $absflag=1;
                                       //exit fun
                                     }
                                     if($monthlywage<$monthlywage1+$add_arrears)
                                     {
                                       $absflag=1;
                                       //exitfun
                                     }
                                     $mcount++;
                                  }
                                }
                                if($mcount>0)
                                {
                                   // rsprv.MoveFirst
                                    //$sql75=mysql_query("select id,basic,da,monthlywage,add_arrears from dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and cdate(month)= '$month3_3old'");

                                     $row75=mysql_fetch_array($sql75);
                                     $da=$row75['da'];
                                     $row74=mysql_fetch_array($sql74);
                                     $da74=$row74['da'];

                                    $sql76=mysql_query("select basic,da,monthlywage,add_arrears from db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1<= '$month3_3old'");
                                    $num76=mysql_num_rows($sql76);
                                    if($num76>0)
                                    {
                                      while($row76=mysql_fetch_array($sql76))
                                      {
                                        $monthlywage2=$row76['monthlywage'];
                                        $add_arrears2=$row76['add_arrears'];
                                        if($add_arrears<$monthlywage2)
                                        {
                                          $absflag=1;
                                           //exitfun
                                        }

                                        if($add_arrears< $monthlywage2+ $add_arrears2)
                                        {
                                          $absflag=1;
                                           //exitfun
                                        }
                                        $mcount++;
                                      }
                                      $row74=mysql_fetch_array($sql74);
                                      $basic74=$row74['basic'];
                                      $da74=$row74['basic'];
                                      $monthlywage74=$row74['monthlywage'];
                                      $add_arrears74=$row74['add_arrears'];
                                      $month74=$row['month'];

                                    }

                                   //*****to chk for change increment in jan
                                  //changes for arrears in jan & dec to be made
                                  $month12_12old='12'.$year-1;
                                  $month1_new='01'.$year;

                                  $sql77=mysql_query("select basic,da,monthlywage from db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1<= '$month12_12old'");
                                  $sql78=mysql_query("select basic,da,monthlywage from db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1>= '$month1_new'");
                                  $row77=mysql_affected_rows($sql77);
                                  $num77=mysql_num_rows($sql77);
                                  $row78=mysql_affected_rows($sql78);
                                  $num78=mysql_num_rows($sql78);
                                  $monthlywage77=$row77['monthlywage'];
                                  $monthlywage78=$row78['monthlywage'];

                                  if ($num77>0 || $num78>0)
                                  {
                                    if ($monthlywage77 < $monthlywage78)
                                     {

                                       $absflag = 1;
                                       //Exit Function
                                     }
                                  }



                                  if ($mcount = 12)
                                  {
                                     $row74=mysql_fetch_array($sql74);
                                      $basic74=$row74['basic'];
                                      $da74=$row74['basic'];
                                      $monthlywage74=$row74['monthlywage'];
                                      $add_arrears74=$row74['add_arrears'];
                                      $month74=$row['month'];
                                  }



                                  if ($absflag == 0 && $mcount == 12)
                                  {

                                     $BonusAmount = $monthlywage74;
                                     $TempBonus = $monthlywage74 / 12;
                                  }

                                 else
                                 {
                                    $absflag = 1;
                                 }

                                }


                         }

                         else
                         {
                                     //Call bnsabsentall(MSal.Fields(0), Val(salary), MSal.Fields(3))
                            //***for PMT employees of impressions and elegant
                                      $month3_3old="03".$year-1;
                                      $month3_3="03".$year;
                                     if (($id > 1000 && $id < 2001) || ($id > 3000 && $id < 4001))
                                     {
                                         $sql73=mysql_query("select basic,da,monthlywage,add_arrears,month1 from dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                         $sql74=mysql_query("select basic,da,monthlywage,add_arrears,month1 from db_monthlywage where id='$id' and trim(branchname)='$BranchName'and trim(companyname)='$company_name' and month1<= '$month3_3'");
                                     }


                                      //***for TMP employees of impressions and elegant
                                     if (($id > 2000 && $id < 3000) || ($id > 4000 && $id < 5001))
                                     {
                                             $sql73=mysql_query("select basic,da,monthlywage,add_arrears,month1 from dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                             $sql74=mysql_query("select basic,da,monthlywage,add_arrears,month1 from db_monthlywage where id='$id' and trim(branchname)='$BranchName'and trim(companyname)='$company_name' and month1<= '$month3_3'");
                                     }

                                     if ($id > 5001)
                                     {
                                        $sql73=mysql_query("select basic,da,monthlywage,add_arrears,month1 from db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                        $sql74=mysql_query("select basic,da,monthlywage,add_arrears,month1 from db_monthlywage where id='$id' and trim(branchname)='$BranchName'and trim(companyname)='$company_name' and month1<= '$month3_3'");
                                     }

                                 $num73=mysql_num_rows($sql73);
                                 $num74=mysql_num_rows($sql74);

                                $absflag=0;
                                if($num73>0 && $absflag!=1)
                                {
                                 while($row73=mysql_fetch_array($sql73))
                                 {
                                   $basic=$row73['basic'];
                                   $da=$row73['da'];
                                   $add_arrears=$row73['add_arrears'];
                                   $monthlywage=$row73['monthlywage'];
                                   if($basic+$da <> $monthlywage)
                                   {
                                        $absflag = 1 ;
                                         //goto: label;
                                   }
                                   else
                                   {
                                        $absflag1 = True;
                                   }
                                 }
                                }
                                else
                                {

                                        $absflag1 = True;
                                }

                                 if($num74>0 && $absflag!=1)
                                {
                                 while($row74=mysql_fetch_array($sql74))
                                 {
                                   $basic=$row74['basic'];
                                   $da=$row74['da'];
                                   $monthlywage=$row74['monthlywage'];
                                   if(($basic+$da)!=$monthlywage)
                                   {
                                        $absflag = 1 ;
                                        //exit fun
                                   }
                                   else
                                   {
                                     $absflag2 = True;
                                   }
                                 }
                                }
                                 else
                                 {
                                    $absflag2 = True;
                                 }
                                 $sql75=mysql_query("select id,basic,da,monthlywage,add_arrears from dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                $num75=mysql_query($sql75);
                                if($num75>0)
                                {
                                  $mcount=0;
                                  while($row75=mysql_fetch_array($sql75))
                                  {
                                      $monthlywage1=$row75['monthlywage'];
                                      $add_arrears=$row75['add_arrears'];
                                     if($monthlywage<$monthlywage1)
                                     {
                                       $absflag=1;
                                       //exit fun
                                     }
                                     else
                                     {
                                       $absflag3 = True;
                                     }
                                     if($monthlywage<$monthlywage1+$add_arrears)
                                     {
                                       $absflag=1;
                                       //exitfun
                                     }
                                     else
                                     {
                                        $absflag4 = True;
                                     }
                                     $mcount++;
                                  }
                                }
                                else
                                {
                                   $absflag3 = True;
                                   $absflag4 = True;
                                }

                                $month3_3='03'.$year;
                                $sql76=mysql_query("select id,basic,da,monthlywage,add_arrears from db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3'");
                                $num76=mysql_query($sql76);
                                if($num76>0)
                                {
                                  $mcount=0;
                                  while($row76=mysql_fetch_array($sql76))
                                  {
                                      $monthlywage1=$row76['monthlywage'];
                                      $add_arrears=$row76['add_arrears'];
                                     if($monthlywage<$monthlywage1)
                                     {
                                       $absflag=1;
                                       //exit fun
                                     }
                                     else
                                     {
                                       $absflag5 = True;
                                     }
                                     if($monthlywage<$monthlywage1+$add_arrears)
                                     {
                                       $absflag=1;
                                       //exitfun
                                     }
                                     else
                                     {
                                        $absflag6 = True;
                                     }
                                     $mcount++;

                                  }
                                   $absflag5 = True;
                                   $absflag6 = True;
                                }
                                else
                                {
                                   $absflag5 = True;
                                   $absflag6 = True;
                                }

                                  $month12_12old='12'.$year-1;
                                  $month1_new='01'.$year;

                                  $sql77=mysql_query("select basic,da,monthlywage from db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1= '$month12_12old'");
                                  $sql78=mysql_query("select basic,da,monthlywage from db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1>= '$month1_new'");
                                  $row77=mysql_affected_rows($sql77);
                                  $num77=mysql_num_rows($sql77);
                                  $row78=mysql_affected_rows($sql78);
                                  $num78=mysql_num_rows($sql78);
                                  $monthlywage77=$row77['monthlywage'];
                                  $monthlywage78=$row78['monthlywage'];

                                  if ($num77>0 || $num78>0)
                                  {
                                    if ($monthlywage77 < $monthlywage78)
                                     {

                                       $absflag = 1;
                                       //Exit Function
                                       }
                                    else
                                    {
                                       $absflag7 = True;
                                    }
                                  }
                                  else
                                  {
                                     $absflag7 = True;
                                  }





                                  if ($absflag == 0)
                                  {
                                       if ($num74>0 && $mcount == 12)
                                      {

                                         $BonusAmount = $monthlywage74;
                                         $TempBonus = $monthlywage74 / 12;
                                      }

                                     if ($num75>0)
                                     {
                                        $BonusAmount = $monthlywage75;
                                        if($num74>0)
                                        {
                                           $TempBonus = $monthlywage74 / 12;
                                        }
                                     }
                                  }

                                  if ($absflag1 == True && $absflag2 == True && $absflag3 == True && $absflag4 == True && $absflag5 == True && $absflag6 == True && $absflag7 == True)
                                  {
                                      $absflag = 1;
                                  }

                                }
                                    if ($absflag == 1)
                                    {
                                      $sql_bonus= mysql_query("Select Bonus From db_CompanyStandards where CompanyName='$company_name' and Branch='$BranchName'");
                                      $num22=mysql_num_rows($sql_bonus);
                                     if($num22>0)
                                     {
                                       $row22=mysql_fetch_array($sql_bonus);
                                       $bonus=$row22['Bonus'];


                                             if($bonus=="")
                                             {
                                              $getbonus=0;
                                             }
                                             else
                                             {
                                                $getbonus=(($bonus)/100);
                                             }
                                     }

                                      else
                                      {
                                         $getbonus=0;
                                      }


                                    $BonusAmount = $salary * $getbonus;

                                            $BonusAmount1 = (($salary * 8.33) / 100);

                                            if($BonusAmount > 6600 && $BonusAmount1 > 6600)
                                            {
                                             $BonusAmount2 = ((($salary) * 8.33) / 100);
                                            }
                                  }

                                if($BonusAmount < 6600 && $BonusAmount1 < 6600)
                                {
                                     $sql_bonus= mysql_query("Select Bonus From db_CompanyStandards where CompanyName='$company_name' and Branch='$BranchName'");
                                      $num22=mysql_num_rows($sql_bonus);
                                     if($num22>0)
                                     {
                                       $row22=mysql_fetch_array($sql_bonus);
                                       $bonus=$row22['Bonus'];


                                             if($bonus=="")
                                             {
                                              $getbonus=0;
                                             }
                                             else
                                             {
                                                $getbonus=(($bonus)/100);
                                             }
                                     }

                                      else
                                      {
                                         $getbonus=0;
                                      }

                                   $BonusAmount2 = $salary * $getbonus;
                                }
                                if ($BonusAmount > 6600 && $BonusAmount1 < 6600)
                                {
                                    $BonusAmount2 = 6600;
                                }
                                $month3_3='03'.$year;

                                 $STR44 = mysql_query("select basic,da from db_monthlywage where id='$id' and month1 ='$month3_3'");
                                 $num44=mysql_num_rows($STR44);
                                 if($num44>0)
                                 {
                                  $row44=mysql_fetch_array($STR44);
                                  $basic44=$row44['basic'];
                                  $da44=$row44['da'];
                                  $bon1; $bon2;
                                  if($basic44=="" || $basic44==0)
                                  {
                                    $bon1=0;
                                  }

                                  if($da44=="" || $da44==0)
                                  {
                                    $bon2=0;
                                  }
                                    $bonval=$bon1+$bon2;

                                  if(($salary/12) >= $bonval)
                                  {
                                      $BonusAmount = $salary / 12;
                                  }



                                }

                            //----19 Oct 2010----BONUS AMOUNT------------------


                              if($month=="January" || $month=="February" || $month=="March")
                            {
                              $BonusAmount = $PT1;
                            }
                                //-------------------------------------------------------------------
                              //  echo "Insert into AnnualBonusRegister values('$id','$salary','$BonusAmount2','$DaysWorked')";
                            $sql_last =mysql_query("Insert into AnnualBonusRegister values('$id','$salary','$BonusAmount2','$DaysWorked')");

                          }
                         }

              }
           }
            ////govind end

       function  rptBonnusREgisterAprDec($Sql,$month,$month1,$month12,$company_name,$year)
       {
                     $month1="04/".$year;
                     $month12="12/".$year;
                    //function start
                   $STR3 = mysql_query("delete from annualbonus");

                   $STR4 = mysql_query("delete from AnnualBonusRegister");


                          if($month=="April")
                          {
                            $nMonth = 4 ;
                          }
                          if($month=="May")
                          {
                              $nMonth = 5;
                          }
                          if($month== "June")
                          {
                               $nMonth = 6;
                          }
                          if($month== "July")
                          {
                             $nMonth = 7 ;
                          }
                          if($month== "August")
                          {
                              $nMonth = 8;
                          }
                          if($month== "September")
                          {
                              $nMonth = 9;
                          }
                          if($month== "October")
                          {
                              $nMonth = 10;
                          }
                          if($month== "November")
                          {
                              $nMonth = 11;
                          }
                          if($month== "December")
                          {
                              $nMonth = 12 ;
                          }

              $sql1=mysql_query($Sql);
              $num2=mysql_num_rows($sql1);
              if($num2 > 0)
              {
              while($row2=mysql_fetch_array($sql1))
              {
                       $apr = 0; $may = 0; $jun = 0; $jul = 0; $aug = 0; $sept = 0; $oct = 0; $nov = 0; $dec = 0;  $jan = 0; $feb = 0; $mar = 0;
                      $apr1 = 0; $may1 = 0; $jun1 = 0; $jul1 = 0; $aug1 = 0; $sept1 = 0; $oct1 = 0; $nov1 = 0; $dec1 = 0; $jan1 = 0; $feb1 = 0; $mar1 = 0;
                      $PT1 = 0; $PT2 = 0; $PT3 = 0; $PT4 = 0; $PT5 = 0; $PT6 = 0; $PT7 = 0; $PT8 = 0; $PT9 = 0; $PT10 = 0; $PT11 = 0; $PT12 = 0;
                      $pd1 = 0; $pd2 = 0; $pd3 = 0; $pd4 = 0; $pd5 = 0; $pd6 = 0; $pd7 = 0; $pd8 = 0; $pd9 = 0; $pd10 = 0; $pd11 = 0; $pd12 = 0;

                      $TempBonus = 0;
                      $id= $row2['id'];
                      $BranchName = $row2['BranchName'];
                      $totamt = 0 ;

                      //---------------------------------------------Data From Jan,Feb,Mar .. Dec ----------------------------------------------

                     // echo "select sum(GrossAmt),sum(MonthlyWage),sum(Add_Arrears) from db_MonthlyWage where ID='$id' and month1>='$month1'  and month1<= '$month12' ";
                      $sql2 = mysql_query("select sum(GrossAmt),sum(MonthlyWage),sum(Add_Arrears) from db_MonthlyWage where ID='$id' and month1>='$month1'  and month1<= '$month12' ");
                      $num2=mysql_num_rows($sql2);
                      if($num2 > 0)
                      {
                          $row3=mysql_fetch_array($sql2);
                          $monthlywage_1=$row3['sum(MonthlyWage)'];
                          $arrears = $row3['sum(Add_Arrears)'];
                          if ($monthlywage_1=="")
                          {
                              $monthlywage_1=0;
                          }

                         if ($arrears=="")
                          {
                              $arrears=0;
                          }

                          $salary = 0;
                          $salary = $salary + $monthlywage_1 + $arrears;


                          $sql_select=mysql_query("select Bonus from db_CompanyStandards where CompanyName='$company_name'");
                          $no=mysql_num_rows($sql_select);
                          if($no>0)
                          {
                            $row12=mysql_fetch_array($sql_select);
                            $bonus=$row12['Bonus'];
                            $totamt = $totamt + $monthlywage_1 + $arrears;
                            $PT1 = ($totamt * $bonus) / 100;
                            $TempBonus = (($PT1) / ($nMonth - 3)) +$TempBonus;
                          }
                       }

                      //---------------------For Apr - Dec Calculation-------------------
                     // If Ptr.state = 1 Then Ptr.Close


                      // echo "select GrossAmt,ProfTax,month1 from db_MonthlyWage where ID='$id' and month1>='$month1'  and month1<= '$month12' ";
                     //echo "---";
                      $sql4=mysql_query( "select GrossAmt,ProfTax,month1 from db_MonthlyWage where ID='$id' and month1>='$month1'  and month1<= '$month12' ");
                      $num4=mysql_num_rows($sql4);
                      if($num4>0)
                      {
                          while ($row4=mysql_fetch_array($sql4))
                          {
                                 $month=$row4['month1'];
                                 //echo "month".$month;
                              if($month=="01"."/".$year)
                              {
                                      $jan=$row4['GrossAmt'];
                                      $jan1=$row4['ProfTax'];

                                    if($jan1=="")
                                    {
                                      $jan1=0;
                                    }

                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($num5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($jan+$TempBonus >=$Slabfrom)
                                       {
                                        $pd10=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="02"."/".$year)
                              {
                                      $feb=$row4['GrossAmt'];
                                      $feb1=$row4['ProfTax'];

                                    if($feb1=="")
                                    {
                                      $feb1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($num5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($feb+$TempBonus >=$Slabfrom)
                                       {
                                        $pd11=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="03"."/".$year)
                              {
                                      $mar =$row4['GrossAmt'];
                                      $mar1=$row4['ProfTax'];

                                    if($mar1=="")
                                    {
                                      $mar1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($num5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($mar+$TempBonus >=$Slabfrom)
                                       {
                                        $pd12=$row5['Amount'];
                                       }
                                      }
                                    }
                               }
                                 //  echo "04"."/".$year;
                               if($month=="04"."/".$year)
                              {
                                       // echo "hi";
                                      $apr =$row4['GrossAmt'];
                                      $apr1=$row4['ProfTax'];

                                    //echo "--apr".$apr."apr1".$apr1;
                                    if($apr1=="")
                                    {
                                      $apr1=0;
                                    }
                                 //   echo"select *  from DB_ProfTaxMaster where BranchName='$BranchName';

                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                         //echo "----".$apr."---".$TempBonus."---";
                                      if(($apr+$TempBonus) >=$Slabfrom)
                                       {
                                        $pd1=$row5['Amount'];
                                       }
                                       //echo "---pd".$pd1."---";
                                      }
                                    }


                               }

                               if($month=="05"."/".$year)
                              {
                                      //echo "May..";
                                      $may=$row4['GrossAmt'];
                                      $may1=$row4['ProfTax'];

                                    if($may=="")
                                    {
                                      $may1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($jan+$TempBonus >=$Slabfrom)
                                       {
                                        $pd2=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="06"."/".$year)
                              {
                                      $jun=$row4['GrossAmt'];
                                      $jun1=$row4['ProfTax'];

                                    if($jun1=="")
                                    {
                                      $jun1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($jun+$TempBonus >=$Slabfrom)
                                       {
                                        $pd3=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="07"."/".$year)
                              {
                                      $jul=$row4['GrossAmt'];
                                      $jul1=$row4['ProfTax'];

                                    if($jul1=="")
                                    {
                                      $jul1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($jul+$TempBonus >=$Slabfrom)
                                       {
                                        $pd4=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="08"."/".$year)
                              {
                                      $aug=$row4['GrossAmt'];
                                      $aug1=$row4['ProfTax'];

                                    if($aug1=="")
                                    {
                                      $aug1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($aug+$TempBonus >=$Slabfrom)
                                       {
                                        $pd5=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="09"."/".$year)
                              {
                                      $sept=$row4['GrossAmt'];
                                      $sept1=$row4['ProfTax'];

                                    if($sept1=="")
                                    {
                                      $sept1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($sept+$TempBonus >=$Slabfrom)
                                       {
                                        $pd6=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="10"."/".$year)
                              {
                                      $oct=$row4['GrossAmt'];
                                      $oct1=$row4['ProfTax'];

                                    if($oct1=="")
                                    {
                                      $oct1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($oct+$TempBonus >=$Slabfrom)
                                       {
                                        $pd7=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="11"."/".$year)
                              {
                                      $nov=$row4['GrossAmt'];
                                      $nov1=$row4['ProfTax'];

                                    if($nov1=="")
                                    {
                                      $nov1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($nov+$TempBonus >=$Slabfrom)
                                       {
                                        $pd8=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="12"."/".$year)
                              {
                                      $dec=$row4['GrossAmt'];
                                      $dec1=$row4['ProfTax'];

                                    if($dec1=="")
                                    {
                                      $dec1=0;
                                    }
                                    $sql5=mysql_query("select *  from DB_ProfTaxMaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];

                                      if($dec+$TempBonus >=$Slabfrom)
                                       {
                                        $pd9=$row5['Amount'];
                                       }
                                      }
                                    }
                               }
                             }
                             }

                               $sql55=mysql_query("select sum(Working)+ sum(Holiday) + sum(Leave1) as total from Monthlychildattend where ID='$id' and month>='$month1'  and month<= '$month12'");
                                $num55=mysql_num_rows($sql55);
                                if($num55>0)
                                {
                                  $row55=mysql_fetch_array($sql55);
                                  $DaysWorked = 0;
                                  $total=$row55['total'];

                                  if($total=="")
                                  {
                                    $total=0;
                                  }
                                    $DaysWorked = $DaysWorked + $total;
                                }



                              //echo "apr".$apr;
                                if ( ($apr > 0) || ($may > 0) || ($jun > 0) || ($jul > 0) || ($aug > 0) || ($sept > 0) || ($oct > 0) || ($nov > 0) || ($dec > 0) || ($jan > 0) || ($feb > 0) || ($mar > 0) )
                                {
                                  // echo "Insert into annualbonus values('$id', '$apr ', '$may', '$jun ', '$jul' , '$aug', '$sept', '$oct', '$nov', '$dec', '$jan', '$feb', '$mar', '$apr1', '$may1', '$jun1', '$jul1', '$aug1', '$sept1', '$oct1', '$nov1', '$dec1', '$jan1', '$feb1', '$mar1', '$pd1', '$pd2', '$pd3' , '$pd4', '$pd5', '$pd6' , '$pd7', '$pd8', '$pd9', '$pd10', '$pd11', '$pd12',0)";
                                   $Sql33 =mysql_query("Insert into annualbonus values('$id', '$apr ', '$may', '$jun ', '$jul' , '$aug', '$sept', '$oct', '$nov', '$dec', '$jan', '$feb', '$mar', '$apr1', '$may1', '$jun1', '$jul1', '$aug1', '$sept1', '$oct1', '$nov1', '$dec1', '$jan1', '$feb1', '$mar1', '$pd1', '$pd2', '$pd3' , '$pd4', '$pd5', '$pd6' , '$pd7', '$pd8', '$pd9', '$pd10', '$pd11', '$pd12',0)");

                                    $sql_bonus= mysql_query("Select Bonus From db_CompanyStandards where CompanyName='$company_name' and Branch='$BranchName'");
                                     $num22=mysql_num_rows($sql_bonus);
                                     if($num22>0)
                                     {
                                       $row22=mysql_fetch_array($sql_bonus);
                                       $bonus=$row22['Bonus'];


                                             if($bonus=="")
                                             {
                                              $getbonus=0;
                                             }
                                             else
                                             {
                                                $getbonus=(($bonus)/100);
                                             }
                                     }

                                      else
                                      {
                                         $getbonus=0;
                                      }


                                    //  $BonusAmount = $salary * $getbonus;

                                      $cal1=(($salary*11)/100);
                                     $cal2=(($salary*8.33)/100);

                                      if($cal1<=6600 && $cal2<6600)
                                      {
                                             $column7=(($salary*11)/100);
                                        }
                                    else if ($cal1>6600 && $cal2>6600)
                                    {
                                        $column7=(($salary*8.33)/100);
                                     }
                                     else if($cal1>6600 && $cal2<6600)
                                    {
                                        $column7=6600;
                                     }

                                      $column7=round($column7);
                                      $column7=number_format((float)$column7, 2, '.', '');

                                      $STR333 =mysql_query("Insert into annualbonusregister values('$id','$salary','$column7','$DaysWorked')");

                                }



                            }


                        }
                   }

 // echo "SELECT * FROM annualbonusregister a, annualbonus b, db_employeemaster c WHERE (a.id='3001' AND c.id='3001' AND b.id='3001') || (a.id='3013' AND c.id='3013' AND b.id='3013')" ;
 $sql81=mysql_query("SELECT * FROM annualbonusregister a, annualbonus b, db_employeemaster c WHERE a.id=c.id ");
 $num81=mysql_num_rows($sql81);
 if($num81>0)
 {
    while($row81=mysql_fetch_array($sql81))
    {
      $id=$row81['id'];
      $name=$row81['Name'];
      $designation=$row81['Designation'];
      $noofdaysworked=$row81['WorkDays'];
      $totalsalary=$row81['TotalSalary'];
     // $cal1=(($totalsalary*11)/100);
     // $cal2=(($totalsalary*8.33)/100);

     /* if($cal1<=6600 && $cal2<6600)
      {
        $column7=(($totalsalary*11)/100);
      }
      else if ($cal1>6600 && $cal2>6600)
      {
        $column7=(($totalsalary*8.33)/100);
      }
      else if($cal1>6600 && $cal2<6600)
      {
        $column7=6600;
      }*/
        $column7=$totalsalary;
        $column10=0;
      for($j=1;$j<=12;$j++)
      {
        $Pd=$row81['Pd'.$j];
        $P=abs($row81['P'.$j]);
        $taxpay=$Pd-$P;
        $column10=$column10+$taxpay;
       // echo  $column10."---".$j;
      }
      //echo $column10."endn";
    }
    $column12=$column7-$column10;
    $column13=$column12;
 }

?>
      <div>
     <!-- <h3 align="center" style="font-family: Times New Roman">SALES REGISTER FROM </h3>  -->
     <table class='maintable' border=0 cellspacing=0  id="table2" style="border:solid 1px;margin:0 auto">
     <thead>
     <tr>
     <th class='allborder1' colspan="16" style="text-align: center;"><? echo $company_name;?></th>
     </tr>
     <tr>
     <th class='allborder1' colspan="16" style="text-align: center;"><?php echo $address;?></th>
     </tr>
     <tr>
     <th class='allborder1' colspan="16" style="text-align: center;">Form "C"</th>
     </tr>
     <tr>
     <th class='allborder1' colspan="16" style="text-align: center;">SEE RULE</th>
     </tr>
     <tr>
     <th class='allborder1' colspan="16" style="text-align: center">Bonus Paid To Employees For Accounting Year Ending From <?php echo "01-APR-".--$year;?> TO <?echo "31-MAR-".++$year;?></th>
     </tr>
     <tr>
     <th class='allborder'>SL NO</th>
     <th class='allborder'>Id</th>
     <th class='allborder'>Name of the Employee</th>
     <th class='allborder'  style="">Whether He Has completed 15 years of age at the Begg of the Financil Year</th>
     <th class='allborder'  style="">Designation</th>
     <th class='allborder'  style="">No of Days Worked in the year</th>
     <th class='allborder'  style="">Total Salary of wage in respect of the accounting year</th>
     <th class='allborder'  style="">Amount of Bonus Payable under section 10 or section 11 as the case may be</th>
     <th class='allborder'  style="">Puja Bonus or other Customery bonus paid during the accouting year </th>
     <th class='allborder'  style="">Interim Bonus or Bonus paid in Advance</th>
     <th class='allborder'  style="">Deduction on Account of Financial Lossif any caused by misconduct of the Emp(PT)</th>
     <th class='allborder'  style="">Total Deduct col 9, 10 and 11</th>
     <th class='allborder'  style="">Net Amt payable col 9- col 12</th>
     <th class='allborder'  style="">Amount actually paid</th>
     <th class='allborder'  style="">Date on which paid </th>
     <th class='allborder'  style="">Signature/Thumb Impression of Employee</th>

     </tr>
     <tr>
                <th  class='allborder'  style=""></th>
                <th class='allborder'  style="">(1)</th>
                <th class='allborder'  style="">(2)</th>
                <th class='allborder'  style="">(3)</th>
                <th class='allborder'  style="">(4)</th>
                <th class='allborder'  style="">(5)</th>
                <th class='allborder'  style="">(6)</th>
                <th class='allborder'  style="">(7)</th>
                <th class='allborder'  style="">(8)</th>
                <th class='allborder'  style="">(9)</th>
                <th class='allborder'  style="">(10)</th>
                <th class='allborder'  style="">(11)</th>
                <th class='allborder'  style="">(12)</th>
                <th class='allborder'  style="">(13)</th>
                <th class='allborder'  style="">(14)</th>
                <th class='allborder'  style="">(15)</th>

     </tr>
        </thead>

  <?

//  echo "SELECT * FROM annualbonusregister a, annualbonus b, db_employeemaster c WHERE a.id=c.id AND b.id=c.id";
 $sql81=mysql_query("SELECT * FROM annualbonusregister a, annualbonus b, db_employeemaster c WHERE a.id=c.id AND b.id=c.id");
 $num81=mysql_num_rows($sql81);
 if($num81>0)
 {   $i=0;
    $lastrow1=0;
    $lastrow2=0;
    $lastrow3=0;
    $lastrow4=0;
    $lastrow5=0;
    while($row81=mysql_fetch_array($sql81))
    {
      $i++;
      $id=$row81['id'];
      $name=$row81['Name'];
      $designation=$row81['Designation'];
      $noofdaysworked=$row81['WorkDays'];
      $totalsalary=$row81['TotalSalary'];
      $cal1=(($totalsalary*11)/100);
      $cal2=(($totalsalary*8.33)/100);

      if($cal1<=6600 && $cal2<6600)
      {
        $column7=(($totalsalary*11)/100);
      }
      else if ($cal1>6600 && $cal2>6600)
      {
        $column7=(($totalsalary*8.33)/100);
      }
      else if($cal1>6600 && $cal2<6600)
      {
        $column7=6600;
      }
      $column7=round($column7);
     $column7=number_format((float)$column7, 2, '.', '');
        //$column7=round_to_2dp($column7);
        $column10=0;
      for($j=1;$j<=12;$j++)
      {
        $Pd=$row81['Pd'.$j];
        $P=abs($row81['P'.$j]);
        $taxpay=$Pd-$P;
        $taxpay=abs($taxpay);
        $column10=$column10+$taxpay;
       // echo  $column10."---".$j;
      }
      //echo $column10."endn";
        if($flag=='4')
        {
          $column10=0;
        }
        $column12=$column7-$column10;
        $column12=round($column12);
        $column12=number_format((float)$column12, 2, '.', '');
        $column13=$column12;

        $lastrow1=$lastrow1+$totalsalary;
        $lastrow2=$lastrow2+$column7;
        $lastrow3=$lastrow3+$column10;
        $lastrow4=$lastrow4+$column12;
        $lastrow5=$lastrow5+$column13;
        //$lastrow6=$lastrow6+$totalsalary;

        ?>
      <tr>
                       <td class='bordertopright' style="padding-left: 2px; "><? echo $i ;?></td>
                       <td class='bordertopright' style="padding-left: 2px; "><? echo $id;?></td>
                       <td class='bordertopright' style="padding-left: 2px;width: 200px;"><? echo $name;?></td>
                       <td class='bordertopright2' style="text-align: center;">Yes</td>
                       <td class='bordertopright' style="padding-left: 2px;width: 142px; "><? echo $designation;?></td>
                       <td class='bordertopright' style="padding-left: 2px; "><? echo $noofdaysworked;?></td>
                       <td class='bordertopright2' style="padding-right: 2px;"><? echo $totalsalary;?></td>
                       <td class='bordertopright2' style="empty-cells: show;"><? echo $column7;?></td>
                       <td class='bordertopright2' style="text-align: center;">----</td>
                       <td class='bordertopright2' style="text-align: center;">----</td>
                       <td class='bordertopright2' style="padding-right: 2px;"><? echo $column10 ;?></td>
                       <td class='bordertopright' style="text-align:center">----</td>
                       <td class='bordertopright2' style="padding-right: 2px;"><? echo $column12;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $column13;?></td>
                       <td class='bordertopright' style="empty-cells: show;"></td>
                       <td class='bordertopright' style="empty-cells: show;"></td>
      </tr>

    <?
    }
   ?>
     <?php
                  $lastrow1=round($lastrow1);
                  $lastrow1=number_format((float)$lastrow1, 2, '.', '');
                  $lastrow2=round($lastrow2);
                  $lastrow2=number_format((float)$lastrow2, 2, '.', '');
                  $lastrow3=round($lastrow3);
                  $lastrow3=number_format((float)$lastrow3, 2, '.', '');
                  $lastrow4=round($lastrow4);
                  $lastrow4=number_format((float)$lastrow4, 2, '.', '');
                  $lastrow5=round($lastrow5);
                  $lastrow5=number_format((float)$lastrow5, 2, '.', '');
     ?>
      <tr>
                       <td class='bordertopright' colspan="3" style="padding-left: 2px; ">**GRAND TOTAL**</td>

                       <td class='bordertopright2' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="padding-left: 2px;width: 142px;empty-cells: show; "></td>
                       <td class='bordertopright' style="padding-left: 2px;empty-cells: show; "></td>
                       <td class='bordertopright2' style="padding-right: 2px;"><? echo $lastrow1;?></td>
                       <td class='bordertopright2' style="empty-cells: show;"><? echo $lastrow2;?></td>
                       <td class='bordertopright2' style="text-align: center;">----</td>
                       <td class='bordertopright2' style="text-align: center;">----</td>
                       <td class='bordertopright2' style="padding-right: 2px;"><? echo $lastrow3 ;?></td>
                       <td class='bordertopright' style="text-align:center">----</td>
                       <td class='bordertopright2' style="padding-right: 2px;"><? echo $lastrow4;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $lastrow5;?></td>
                       <td class='bordertopright' style="empty-cells: show;"></td>
                       <td class='bordertopright' style="empty-cells: show;"></td>
      </tr>
      <?php

 }
  ?>
        </table>
       </div>