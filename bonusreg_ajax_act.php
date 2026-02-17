<?php
	    if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        set_time_limit(0);
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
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

    //echo "flag".$branch;
     ?>
            <style>
      tr:hover { background: #66FFFF; }
      .bordertopright
      {
       border-top: 1px solid;
       border-right: 1px solid;
       font-size: 12px;
       text-align: left;
       height: 18pt;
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
     font-size: 10px;
     padding: 0px;
     height: 15pt;
    }
    .tableFixHead{
      position: fixed;
      top: 110px;
      right: 150px;
      /*background-color: #013463;*/            
    } 
    .tableFixHead input{
      padding: 2px 12px;
      color: #FFFFFF;
      background-color: #013463;
      text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.25);
      border: none;
      font-size: 13px;
      line-height: 20px;
      border: 1px solid #cccccc;
    }
      </style>
     <?
     // echo  "select * from db_companymaster where companyname='$company_name'";
     //echo "select * from db_companymaster where companyname='$company_name' and city='$branch'";
     $sql2=mysql_query("select * from $db_name.db_companymaster where city='$branch'");

     $row2=mysql_fetch_array($sql2);
     $address=$row2['address'];
     if ($branch=='MAPUSAGOA')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row2=mysql_fetch_array($sql2);
          $address=$row2['address'];
     }
     if ($branch=='MAPUSAGOA Unit-1')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row2=mysql_fetch_array($sql2);
          $address=$row2['address'];
     }
     if ($branch=='MAPUSAGOA Unit-2')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
      $row2=mysql_fetch_array($sql2);
          $address=$row2['address'];
     }
     ?>

     <?php
					$preyear=$year-1;
                    if($user=='PMT')
                    {
                      $db_name1="payroll".$year;
                      $db_name2="payroll".$preyear;
                      $db_name="payroll".$year;
                    }
                    else
                    {
                       $db_name1="payroll".$year."_tmp";
                       $db_name2="payroll".$preyear."_tmp";
                      $db_name="payroll".$year."_tmp";
                    }

          if($flag==0)
        {
         $Sql ="select id,name,BranchName from $db_name.db_employeemaster where CompanyName='$company_name' and (BranchName = '$branch' or id in (select id from $db_name.db_monthlywage where BranchName = '$branch') or id in (select id from $db_name2.db_monthlywage where BranchName = '$branch'))  and status='$PMTMP' order by id";
         if($branch!='MAPUSAGOA')
         {
           $status='PMT';
         }
          else   if($branch!='MAPUSAGOA Unit-1')
         {
           $status=$user;
         }
         else   if($branch!='MAPUSAGOA Unit-2')
         {
           $status=$user;
         }
         else
         {
           $status='TMP';
         }

        }
        if($flag==1)
        {
         $Sql ="select id,name,BranchName from $db_name.db_employeemaster where CompanyName='$company_name'and Status='$user' and (BranchName = '$branch' or id in (select id from $db_name.db_monthlywage where BranchName = '$branch') or id in (select id from $db_name2.db_monthlywage where BranchName = '$branch')) order by id";
         $status=$user;
        }

        if($flag==2)
        {
          $Sql ="select id,name,BranchName from $db_name.db_employeemaster where CompanyName='$company_name'and Status='TMP' and (BranchName = '$branch'  or id in (select id from $db_name.db_monthlywage where BranchName = '$branch') or id in (select id from $db_name2.db_monthlywage where BranchName = '$branch')) order by id";
          $status='TMP';
        }

        if($flag==3)
        {
             //echo "select id,name,BranchName from $db_name.db_employeemaster where CompanyName='$company_name'and Status='$user' and BranchName = '$branch' order by id";
            $Sql ="select id,name,BranchName from $db_name.db_employeemaster where CompanyName='$company_name'and Status='$user' and (BranchName = '$branch' or id in (select id from $db_name.db_monthlywage where BranchName = '$branch') or id in (select id from $db_name2.db_monthlywage where BranchName = '$branch')) order by id";
             if($branch!='MAPUSAGOA')
         {
           $status=$user;
         }
         else   if($branch!='MAPUSAGOA Unit-1')
         {
           $status=$user;
         }
         else   if($branch!='MAPUSAGOA Unit-2')
         {
           $status=$user;
         }
         else
         {
           $status=$user;
         }
        }
        if($flag==4)
        {
            $Sql ="select id,name,BranchName from $db_name.db_employeemaster where CompanyName='$company_name'and Status='TMP' and (BranchName = '$branch' or id in (select id from $db_name.db_monthlywage where BranchName = '$branch') or id in (select id from $db_name2.db_monthlywage where BranchName = '$branch')) order by id";
            $status='TMP';
        }


      if($month=="April" || $month=="May" || $month=="June" || $month=="July" || $month=="August" || $month=="September" || $month=="October" || $month=="November" || $month=="December")
      {
        rptBonnusREgisterAprDec($Sql,$month,$month1,$month12,$company_name,$year,$user);
      }
      if($month=="January" || $month=="February" || $month=="March")
      {
       // echo $company_name."====";
         rptBonnusRegister($Sql,$month,$month1,$month12,$company_name,$year,$user);
      }

       function rptBonnusRegister($Sql,$month,$month1,$month12,$company_name,$year,$user)
       {
       	global $branch;
                    ////govind start
                     $PastYear = $year - 1;
                    // echo  $PastYear."--year" ;
                    if($user=='PMT')
                    {
                      $db_name1="payroll".$PastYear;
                      $db_name="payroll".$year;
                    }
                    else
                    {
                       $db_name1="payroll".$PastYear."_tmp";
                      $db_name="payroll".$year."_tmp";
                    }



                     $month1="04/".$PastYear;
                     $month12="12/".$PastYear;



                      $STR3 = mysql_query("delete from $db_name.annualbonus");
                      $STR4 = mysql_query("delete from $db_name.annualbonusregister");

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
                      $SUMPd1=0; $SUMPd2=0;$SUMPd3=0;$SUMPd4=0;$SUMPd5=0;$SUMPd6=0;$SUMPd7=0;$SUMPd8=0;$SUMPd9=0;$SUMPd10=0;$SUMPd11=0;$SUMPd12=0;
                      $TempBonus = 0;
                      $id= $row2['id'];
                      // echo "<br>".$id;

                      // $BranchName = $row2['BranchName'];
                      $BranchName = $branch;
                      $totamt = 0 ;
                      $TempBonusMonth = 0;
                      $salary1 = 0;

                      //// '-------------------------------------------Connect Previous Year------------------------------------------------
                      //Call BonusLastYear_Register(MSal.Fields(0), MSal.Fields("BranchName"))

                      //---------------------------------------------Gross Amount Data From Apr-Dec----------------------------------------------

                      $totamt = 0;
                      $salary = 0;
                      //echo "select sum(MonthlyWage),sum(Add_Arrears) from $db_name1.db_monthlywage where ID='$id' and month1>='$month1' and month1<= '$month12'<br/>";
                      $sql2 = mysql_query("select sum(MonthlyWage),sum(Add_Arrears) from $db_name1.db_monthlywage where ID='$id' and month1>='$month1' and month1<= '$month12' and BranchName = '$branch' ");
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
                          $salary = $salary + $monthlywage_1 + $arrears;  //38000 + 0.00
                        //  echo $salary."---line 121";
                          //echo "select Bonus from $db_name1.db_companystandards where CompanyName='$company_name'<br/>";
                          $sql_select=mysql_query("select Bonus from $db_name1.db_companystandards where CompanyName='$company_name'");
                          $no=mysql_num_rows($sql_select);
                          if($no>0)
                          {
                            $row12=mysql_fetch_array($sql_select);
                            $bonus=$row12['Bonus'];    //11
                            $totamt =  $monthlywage_1;    //38000
                            /*$PT1 = ($totamt * $bonus) / 100;
                            $TempBonus = (($PT1) / ($nMonth - 3)) +$TempBonus;*/
                          }
                       }

                      //==========================No of Days Worked Start====================
                                $DaysWorked = 0;
                                //ECHO "select sum(Working)+ sum(Holiday) + sum(Leave1) as total from $db_name1.monthlychildattend where ID='$id' and month>='$month1'  and month<= '$month12'####<br/>";
                                $sql55=mysql_query("select sum(Working)+ sum(Holiday) + sum(Leave1) as total from $db_name1.monthlychildattend where ID='$id' and month>='$month1'  and month<= '$month12'  and BranchName = '$branch'  ");
                                $num55=mysql_num_rows($sql55);
                                if($num55>0)
                                {
                                  $row55=mysql_fetch_array($sql55);
                                  $DaysWorked = 0;
                                  $total=$row55['total'];  //0.00

                                  if($total=="")
                                  {
                                    $total=0;
                                  }
                                    $DaysWorked = $DaysWorked + $total;     //0.00
                                }
                      //==========================No of Days Worked End====================

                     $sql51= mysql_query("SELECT SUM(MonthlyWage),SUM(add_arrears) FROM $db_name1.db_monthlywage WHERE ID='$id' AND month1>='$month1' AND month1<= '$month12' AND GrossAmt > 0  and BranchName = '$branch' ");
                    $num51=mysql_num_rows($sql51);

                      if($num51>0)
                     {
                         $salary1 = 0;
                     }
                     else
                     {         //mysql_fetch_array(mysql_query(""))
                       $row51=mysql_fetch_array($sql51);
                       $monthlywage_1=$row51['sum(MonthlyWage)'];  //38000
                       $arrears=$row51['sum(add_arrears)'];        //0.00
                       $salary1 = $salary1 + $monthlywage_1+$arrears;  //0+38000+0.00

                     }

                      //---------------------------------------------Data From Jan,Feb,Mar----------------------------------------------
                      $month1_1="01/".$year;
                     $month12_3="03/".$year;

                     //echo "select sum(GrossAmt),sum(MonthlyWage),sum(Add_Arrears) from db_monthlywage where ID='$id' and month1>='$month1_1'  and month1<= '$month12_3' <br/>";
                    $sql2 = mysql_query("select sum(GrossAmt),sum(MonthlyWage),sum(Add_Arrears) from $db_name.db_monthlywage where ID='$id' and month1>='$month1_1'  and month1<= '$month12_3'  and BranchName = '$branch'  ");
                      $num2=mysql_num_rows($sql2);
                      if($num2 > 0)
                      {
                          $row3=mysql_fetch_array($sql2);
                          $monthlywage_1=$row3['sum(MonthlyWage)'];  //38000
                          $arrears = $row3['sum(Add_Arrears)'];       //0.00
                          if ($monthlywage_1=="")
                          {
                              $monthlywage_1=0;
                          }

                         if($arrears=="")
                          {
                              $arrears=0;
                          }
                           //echo "--".$salary."---<br/>";
                          //$salary = 0;
                          $salary = $salary + $monthlywage_1 + $arrears;   //38000
                           //echo "--".$salary."----------<br/>";


                          $sql_select=mysql_query("select Bonus from $db_name.db_companystandards where CompanyName='$company_name'");
                          $no=mysql_num_rows($sql_select);
                          if($no>0)
                          {
                            $row12=mysql_fetch_array($sql_select);
                            $bonus=$row12['Bonus'];      //0 (empty in db)
                            $totamt = $totamt + $monthlywage_1 + $arrears;   //38000+38000+0.00= 76000
                            $PT1 = ($totamt * $bonus) / 100;    //(76000*0.00)/100 = 760

                          }
                       }

                       $sql61=mysql_query("select count(GrossAmt) from $db_name1.db_monthlywage where ID='$id' and month1>='$month1'  and month1<= '$month12'  and GrossAmt > 0  and BranchName = '$branch' ");
                       $num61=mysql_num_rows($sql61);
                       if($num61>0)
                       {
                         $row61=mysql_fetch_array($sql61);
                          $TempBonusMonth=$row61['count(GrossAmt)'];   //2
                         if($TempBonusMonth!=0 && $TempBonusMonth!="")
                         {
                          $TempBonusMonth=$TempBonusMonth;
                         }
                         else
                         {
                           $TempBonusMonth=0;    //0
                         }

                       }


                       //echo("select count(GrossAmt) from $db_name.db_monthlywage where ID='$id' and month1>='$month1_1'  and month1<= '$month12_3'  and GrossAmt > 0");
                       $sql62=mysql_query("select count(GrossAmt) from $db_name.db_monthlywage where ID='$id' and month1>='$month1_1'  and month1<= '$month12_3'  and GrossAmt > 0  and BranchName = '$branch' ");
                       $num62=mysql_num_rows($sql62);
                       if($num61>0)
                       {
                         $row62=mysql_fetch_array($sql62);
                         $TempBonusMonth1=$row62['count(GrossAmt)'];  //2
                         if($TempBonusMonth1!=0 && $TempBonusMonth1!="")
                         {
                          $TempBonus=round(($PT1)/($TempBonusMonth+$TempBonusMonth1));
						  //echo "$TempBonus=round(($PT1)/($TempBonusMonth+$TempBonusMonth1)) ";
                         }
                         else
                         {
                           $TempBonusMonth1=0;   //0
                         }

                       }

                      //Call Calculate_Bonus(MSal.Fields(0), MSal.Fields("BranchName"))
                          //echo( "select GrossAmt,ProfTax,month1 from $db_name1.db_monthlywage where ID='$id' and month1>='$month1'  and month1<= '$month12'</br>");
                          $sql4=mysql_query( "select GrossAmt,ProfTax,month1 from $db_name1.db_monthlywage where ID='$id' and month1>='$month1'  and month1<= '$month12'  and BranchName = '$BranchName'  ");
                      $num4=mysql_num_rows($sql4);
                      if($num4>0)
                      {
                          while ($row4=mysql_fetch_array($sql4))
                          {
                                 $month=$row4['month1'];  //03/2013, 02/2013
                                 //echo "month".$month;

                                 //  echo "04"."/".$year;

                               if($month=="04"."/".$PastYear)
                              {
                                         // echo "hi";
                                      $apr =$row4['GrossAmt'];
                                      $apr1=$row4['ProfTax'];

                                    if($apr1=="")
                                    {
                                      $apr1=0;
                                    }

                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                        $Slabto=$row5['Slabto'];
                                        $TempBonus=round($TempBonus);
                                       // echo("(($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto) -APR- </br>");
                                        if((($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto))
                                       {
                                          $pd1=$row5['Amount'];
                                       }

                                      }
                                    }
                               }


                               if($month=="05"."/".$PastYear)
                              {
                                       $may=$row4['GrossAmt'];
                                      $may1=$row4['ProfTax'];

                                    if($may=="")
                                    {
                                      $may1=0;
                                    }
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                        $Slabto=$row5['Slabto'];
                                        $TempBonus=round($TempBonus);
										//echo("(($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto) -MAY- </br>");
                                        if((($may+$TempBonus) >=$Slabfrom) && (($may+$TempBonus)<=$Slabto))
                                       {
                                        $pd2=$row5['Amount'];
										
                                       }
                                      }
                                    }
                               }

                               if($month=="06"."/".$PastYear)
                              {
                                     $jun=$row4['GrossAmt'];
                                      $jun1=$row4['ProfTax'];

                                    if($jun1=="")
                                    {
                                      $jun1=0;
                                    }

                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                         $Slabto=$row5['Slabto'];
                                        $TempBonus=round($TempBonus);
										//echo("(($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto) -JUN- </br>");
                                        if((($jun+$TempBonus) >=$Slabfrom) && (($jun+$TempBonus)<=$Slabto))
                                       {
                                        $pd3=$row5['Amount'];
                                       }
                                      }
                                    }
                               }


                               if($month=="07"."/".$PastYear)
                              {
                                       $jul=$row4['GrossAmt'];
                                      $jul1=$row4['ProfTax'];

                                    if($jul1=="")
                                    {
                                      $jul1=0;
                                    }
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                        $Slabto=$row5['Slabto'];
                                         $TempBonus=round($TempBonus);
										//echo("(($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto) -JUL- </br>");
                                        if((($jul+$TempBonus) >=$Slabfrom) && (($jul+$TempBonus)<=$Slabto))
                                       {
                                        $pd4=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="08"."/".$PastYear)
                              {       $aug=$row4['GrossAmt'];
                                      $aug1=$row4['ProfTax'];

                                    if($aug1=="")
                                    {
                                      $aug1=0;
                                    }
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                         $Slabto=$row5['Slabto'];
                                         $TempBonus=round($TempBonus);
										// echo("(($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto) -AUG- </br>");
                                        if((($aug+$TempBonus) >=$Slabfrom) && (($aug+$TempBonus)<=$Slabto))
                                       {
                                        $pd5=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="09"."/".$PastYear)
                              {
                                       $sept=$row4['GrossAmt'];
                                      $sept1=$row4['ProfTax'];

                                    if($sept1=="")
                                    {
                                      $sept1=0;
                                    }
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                       $Slabto=$row5['Slabto'];
									  //echo("(($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto) -SEPT- </br>");
                                      if((($sept+$TempBonus) >=$Slabfrom) && (($sept+$TempBonus)<=$Slabto))
                                       {
                                        $pd6=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="10"."/".$PastYear)
                              {
                                        $oct=$row4['GrossAmt'];
                                      $oct1=$row4['ProfTax'];

                                    if($oct1=="")
                                    {
                                      $oct1=0;
                                    }
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                       $Slabto=$row5['Slabto'];
                                        $TempBonus=round($TempBonus);
										//echo("(($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto) -OCT- </br>");
                                        if((($oct+$TempBonus) >=$Slabfrom) && (($oct+$TempBonus)<=$Slabto))
                                       {
                                        $pd7=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="11"."/".$PastYear)
                              {
                                      $nov=$row4['GrossAmt'];
                                      $nov1=$row4['ProfTax'];

                                    if($nov1=="")
                                    {
                                      $nov1=0;
                                    }
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                        $Slabto=$row5['Slabto'];
                                        $TempBonus=round($TempBonus);
										//echo("(($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto) -NOV- </br>");
                                        if((($nov+$TempBonus) >=$Slabfrom) && (($nov+$TempBonus)<=$Slabto))
                                       {
                                        $pd8=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="12"."/".$PastYear)
                              {
                                     $dec=$row4['GrossAmt'];
                                      $dec1=$row4['ProfTax'];

                                    if($dec1=="")
                                    {
                                      $dec1=0;
                                    }
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                         $Slabto=$row5['Slabto'];
                                         $TempBonus=round($TempBonus);
										 //echo("(($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto) -DEC- </br>");
                                        if((($dec+$TempBonus) >=$Slabfrom) && (($dec+$TempBonus)<=$Slabto))
                                       {
                                        $pd9=$row5['Amount'];
                                       }
                                      }
                                    }
                               }


                             }
                       }
                      //echo "select GrossAmt,ProfTax,month1 from payroll$year.db_monthlywage where ID='$id' and month1>='$month1_1'  and month1<= '$month12_3'<br/>" ;
                      $sql4=mysql_query( "select GrossAmt,ProfTax,month1 from $db_name.db_monthlywage where ID='$id' and month1>='$month1_1'  and month1<= '$month12_3' and BranchName = '$BranchName' ");
                      $num4=mysql_num_rows($sql4);
                      if($num4>0)
                      {
                          while ($row4=mysql_fetch_array($sql4))
                          {
                                 $month=$row4['month1'];
                                 //echo "month".$month;
                              if($month=="01"."/".$year)
                              {

                                      $jan =$row4['GrossAmt'];
                                      $jan1=$row4['ProfTax'];


                                    if($jan1=="")
                                    {
                                      $jan1=0;
                                    }

                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                        $Slabto=$row5['Slabto'];
                                        $TempBonus=round($TempBonus);
										//echo("(($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto) -JAN- </br>");
                                        if((($jan+$TempBonus) >=$Slabfrom) && (($jan+$TempBonus)<=$Slabto))
                                       {
                                          $pd10=$row5['Amount'];
                                       }

                                      }
                                    }


                               }

                               if($month=="02/".$year)
                              {

                                      $feb=$row4['GrossAmt'];
                                      $feb1=$row4['ProfTax'];
                                      // echo "month=$month -->  $feb -- $feb1<br/>";
                                    if($feb1=="")
                                    {
                                      $feb1=0;
                                    }
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                        $Slabto=$row5['Slabto'];
                                        $TempBonus=round($TempBonus);
										//echo("(($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto) -FEB- </br>");
                                        if((($feb+$TempBonus) >=$Slabfrom) && (($feb+$TempBonus)<=$Slabto))
                                       {
                                        $pd11=$row5['Amount'];
                                       }
                                      }
                                    }
                               }

                               if($month=="03"."/".$year)
                              {
                                      $mar=$row4['GrossAmt'];
                                      $mar1=$row4['ProfTax'];

                                    if($mar1=="")
                                    {
                                      $mar1=0;
                                    }

                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                         $Slabto=$row5['Slabto'];
                                        $TempBonus=round($TempBonus);
										//echo("(($apr+$TempBonus) >=$Slabfrom) && (($apr+$TempBonus)<=$Slabto) -MAR- </br>");
                                        if((($mar+$TempBonus) >=$Slabfrom) && (($mar+$TempBonus)<=$Slabto))
                                       {
                                        $pd12=$row5['Amount'];
                                       }
                                      }
                                    }
                               }


                             }
                          }
                                // echo "DaysWorked=$DaysWorked ######<br/>";
                                //echo "select sum(Working)+ sum(Holiday) + sum(Leave1) as total from payroll$year.monthlychildattend where ID='$id' and month>='01/$year'  and month<= '03/$year'<br/>";
                                $sql55=mysql_query("select sum(Working)+ sum(Holiday) + sum(Leave1) as total from $db_name.monthlychildattend where ID='$id' and month>='01/$year'  and month<= '03/$year' and BranchName = '$BranchName' ");
                                $num55=mysql_num_rows($sql55);
                                if($num55>0)
                                {
                                  $row55=mysql_fetch_array($sql55);
                                  //$DaysWorked = 0;
                                  $total=$row55['total'];//0.

                                  if($total=="")
                                  {
                                    $total=0;
                                  }
                                    $DaysWorked = $DaysWorked + $total;
                                }
                                // echo "DaysWorked=$DaysWorked ######-------------------<br/>";
                                //echo "apr".$apr;

                                if ( ($apr > 0) || ($may > 0) || ($jun > 0) || ($jul > 0) || ($aug > 0) || ($sept > 0) || ($oct > 0) || ($nov > 0) || ($dec > 0) || ($jan > 0) || ($feb > 0) || ($mar > 0) )
                                {

                                   //echo "Insert into payroll$year.annualbonus values('$id', '$apr ', '$may', '$jun ', '$jul' , '$aug', '$sept', '$oct', '$nov', '$dec', '$jan', '$feb', '$mar', '$apr1', '$may1', '$jun1', '$jul1', '$aug1', '$sept1', '$oct1', '$nov1', '$dec1', '$jan1', '$feb1', '$mar1', '$pd1', '$pd2', '$pd3' , '$pd4', '$pd5', '$pd6' , '$pd7', '$pd8', '$pd9', '$pd10', '$pd11', '$pd12',0)<br/>";
                                   $Sql33 =mysql_query("Insert into $db_name.annualbonus values('$id', '$apr ', '$may', '$jun ', '$jul' , '$aug', '$sept', '$oct', '$nov', '$dec', '$jan', '$feb', '$mar', '$apr1', '$may1', '$jun1', '$jul1', '$aug1', '$sept1', '$oct1', '$nov1', '$dec1', '$jan1', '$feb1', '$mar1', '$pd1', '$pd2', '$pd3' , '$pd4', '$pd5', '$pd6' , '$pd7', '$pd8', '$pd9', '$pd10', '$pd11', '$pd12',0)");

                                 if ($BranchName!= "")
                                 {
                                       $oyear=$year-1;
                                      //***for PMT employees of impressions and elegant
                                      $month3_3old="03/".$oyear;
                                      $month3_3="03/".$year;
                                     if (($id > 1000 && $id < 2001) || ($id > 3000 && $id < 4001))
                                     {
                                         $sql73=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                         $sql74=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName'and trim(companyname)='$company_name' and month1<= '$month3_3'");
                                     }


                                      //***for TMP employees of impressions and elegant
                                    if (($id > 2000 && $id < 3000) || ($id > 4000 && $id < 5001))
                                     {
                                             $sql73=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                             $sql74=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName'and trim(companyname)='$company_name' and month1<= '$month3_3'");
                                     }

                                     if ($id > 5001)
                                     {
                                        $sql73=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                        $sql74=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName'and trim(companyname)='$company_name' and month1<= '$month3_3'");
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

                                    $sql76=mysql_query("select basic,da,monthlywage,add_arrears from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1<= '$month3_3old'");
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

                                  $sql77=mysql_query("select basic,da,monthlywage from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1<= '$month12_12old'");
                                  $sql78=mysql_query("select basic,da,monthlywage from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1>= '$month1_new'");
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



                                  if ($mcount == 12)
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
                                         $sql74=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName'and trim(companyname)='$company_name' and month1<= '$month3_3'");
                                     }


                                      //***for TMP employees of impressions and elegant
                                     if (($id > 2000 && $id < 3000) || ($id > 4000 && $id < 5001))
                                     {
                                             $sql73=mysql_query("select basic,da,monthlywage,add_arrears,month1 from dbname1.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                             $sql74=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName'and trim(companyname)='$company_name' and month1<= '$month3_3'");
                                     }

                                     if ($id > 5001)
                                     {
                                        $sql73=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3old'");
                                        $sql74=mysql_query("select basic,da,monthlywage,add_arrears,month1 from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName'and trim(companyname)='$company_name' and month1<= '$month3_3'");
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
                                $sql76=mysql_query("select id,basic,da,monthlywage,add_arrears from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1> '$month3_3'");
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

                                  $sql77=mysql_query("select basic,da,monthlywage from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1= '$month12_12old'");
                                  $sql78=mysql_query("select basic,da,monthlywage from $db_name.db_monthlywage where id='$id' and trim(branchname)='$BranchName' and trim(companyname)='$company_name' and month1>= '$month1_new'");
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
                                      $sql_bonus= mysql_query("Select Bonus From db_companystandards where CompanyName='$company_name' and Branch='$BranchName'");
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

                                            $BonusAmount1 = (($salary * $bonus) / 100);

                                            if($BonusAmount > 7000 && $BonusAmount1 > 7000)
                                            {
                                             $BonusAmount2 = ((($salary) * $bonus) / 100);
                                            }
                                  }

                                if($BonusAmount < 7000 && $BonusAmount1 < 7000)
                                {
                                     $sql_bonus= mysql_query("Select Bonus From db_companystandards where CompanyName='$company_name' and Branch='$BranchName'");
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

                                $flagbonus=0;

                                if ($BonusAmount > 7000 && $BonusAmount1 < 7000)
                                {
                                    $BonusAmount2 = 7000;
                                    $flagbonus=1;
                                }
                                if($flagbonus==1)
                                {
                                  $BonusAmount1 = (($salary * $bonus) / 100);
                                }

                                $month3_3='03'.$year;

                                 $STR44 = mysql_query("select basic,da from $db_name.db_monthlywage where id='$id' and month1 ='$month3_3'  and BranchName = '$BranchName'");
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

                            $sql_last =mysql_query("Insert into $db_name.annualbonusregister values('$id','$salary','$BonusAmount2','$DaysWorked')");

                          }
                         }

              }
           }   ///END OF FUNCTION 1 JAN TO MARCH ######################################################################################################################
            ////govind end

       function  rptBonnusREgisterAprDec($Sql,$month,$month1,$month12,$company_name,$year,$user)
       {
       	global $branch;
                     $month1="04/".$year;
                     $month12="12/".$year;
                    //function start
                    if($user=='PMT')
                    {
                      $db_name1="payroll".$PastYear;
                      $db_name="payroll".$year;
                    }
                    else
                    {
                       $db_name1="payroll".$PastYear."_tmp";
                      $db_name="payroll".$year."_tmp";
                    }
                   $STR3 = mysql_query("delete from annualbonus");

                   $STR4 = mysql_query("delete from annualbonusregister");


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
                      // $BranchName = $row2['BranchName'];
                      $BranchName = $branch;
                      $totamt = 0 ;

                      //---------------------------------------------Data From Jan,Feb,Mar .. Dec ----------------------------------------------

                     // echo "select sum(GrossAmt),sum(MonthlyWage),sum(Add_Arrears) from db_monthlywage where ID='$id' and month1>='$month1'  and month1<= '$month12' ";
                      $sql2 = mysql_query("select sum(GrossAmt),sum(MonthlyWage),sum(Add_Arrears) from $db_name.db_monthlywage where ID='$id' and month1>='$month1'  and month1<= '$month12' and BranchName = '$BranchName' ");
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


                          $sql_select=mysql_query("select Bonus from db_companystandards where CompanyName='$company_name'");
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


                       //echo "select GrossAmt,ProfTax,month1 from db_monthlywage where ID='$id' and month1>='$month1'  and month1<= '$month12' ";
                     //echo "---";
                      $sql4=mysql_query( "select GrossAmt,ProfTax,month1 from $db_name.db_monthlywage where ID='$id' and month1>='$month1'  and month1<= '$month12' and BranchName = '$BranchName' ");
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
                                       // echo "hi";
                                      $apr =$row4['GrossAmt'];
                                      $apr1=$row4['ProfTax'];

                                    if($apr1=="")
                                    {
                                      $apr1=0;
                                    }

                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                        $Slabto=$row5['Slabto'];
                                      if(($apr+$TempBonus) >=$Slabfrom && ($apr+$TempBonus)>=$Slabto)
                                       {
                                        $pd1=$row5['Amount'];
                                       }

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
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                        $Slabto=$row5['Slabto'];
                                      if(($apr+$TempBonus) >=$Slabfrom && ($apr+$TempBonus)>=$Slabto)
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
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                         $Slabto=$row5['Slabto'];
                                      if(($apr+$TempBonus) >=$Slabfrom && ($apr+$TempBonus)>=$Slabto)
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
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                        $Slabto=$row5['Slabto'];
                                      if(($apr+$TempBonus) >=$Slabfrom && ($apr+$TempBonus)>=$Slabto)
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
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                         $Slabto=$row5['Slabto'];
                                      if(($apr+$TempBonus) >=$Slabfrom && ($apr+$TempBonus)>=$Slabto)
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
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                       $Slabto=$row5['Slabto'];
                                      if(($apr+$TempBonus) >=$Slabfrom && ($apr+$TempBonus)>=$Slabto)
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
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                       $Slabto=$row5['Slabto'];
                                      if(($apr+$TempBonus) >=$Slabfrom && ($apr+$TempBonus)>=$Slabto)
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
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                       $Slabto=$row5['Slabto'];
                                      if(($apr+$TempBonus) >=$Slabfrom && ($apr+$TempBonus)>=$Slabto)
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
                                    $sql5=mysql_query("select *  from db_proftaxmaster where BranchName='$BranchName'");
                                    $num5=mysql_num_rows($sql5);
                                    if($num5>0)
                                    {
                                      while($row5=mysql_fetch_array($sql5))
                                      {
                                        $Slabfrom=$row5['Slabfrom'];
                                         $Slabto=$row5['Slabto'];
                                      if(($apr+$TempBonus) >=$Slabfrom && ($apr+$TempBonus)>=$Slabto)
                                       {
                                        $pd9=$row5['Amount'];
                                       }
                                      }
                                    }
                               }
                             }
                             }

                               $sql55=mysql_query("select sum(Working)+ sum(Holiday) + sum(Leave1) as total from $db_name.monthlychildattend where ID='$id' and month>='$month1'  and month<= '$month12' and BranchName = '$BranchName'");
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

                                 //  echo "Insert into annualbonus values('$id', '$apr ', '$may', '$jun ', '$jul' , '$aug', '$sept', '$oct', '$nov', '$dec', '$jan', '$feb', '$mar', '$apr1', '$may1', '$jun1', '$jul1', '$aug1', '$sept1', '$oct1', '$nov1', '$dec1', '$jan1', '$feb1', '$mar1', '$pd1', '$pd2', '$pd3' , '$pd4', '$pd5', '$pd6' , '$pd7', '$pd8', '$pd9', '$pd10', '$pd11', '$pd12',0)";

                                   $Sql33 =mysql_query("Insert into $db_name.annualbonus values('$id', '$apr ', '$may', '$jun ', '$jul' , '$aug', '$sept', '$oct', '$nov', '$dec', '$jan', '$feb', '$mar', '$apr1', '$may1', '$jun1', '$jul1', '$aug1', '$sept1', '$oct1', '$nov1', '$dec1', '$jan1', '$feb1', '$mar1', '$pd1', '$pd2', '$pd3' , '$pd4', '$pd5', '$pd6' , '$pd7', '$pd8', '$pd9', '$pd10', '$pd11', '$pd12',0)");

                                    $sql_bonus= mysql_query("Select Bonus From db_companystandards where CompanyName='$company_name' and Branch='$BranchName'");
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

                                      $cal1=(($salary*$bonus)/100);
                                     $cal2=(($salary*$bonus)/100);

                                   /*   if($cal1<=7000 && $cal2<7000)
                                      {
                                             $column7=(($salary*8.33)/100);
                                        }
                                    else if ($cal1>7000 && $cal2>7000)
                                    {
                                        $column7=(($salary*8.33)/100);
                                     }
                                     else if($cal1>7000 && $cal2<7000)
                                    {
                                        $column7=7000;
                                     }*/
                                   if ( ($apr > 0) && ($may > 0) && ($jun > 0) && ($jul > 0) && ($aug > 0) && ($sept > 0) && ($oct > 0) && ($nov > 0) && ($dec > 0) && ($jan > 0) && ($feb > 0) && ($mar > 0) )
                                {
                                      $mcount1=12;
                                }
                                else
                                {
                                     $mcount1=0;
                                }

                                  $flagbonus=0;

                                   if ($cal2>7000 && $mcount1==12)
                                  {
                                    $column7=(($totalsalary*$bonus)/100);
                                   // echo "$id -> column7=$column7 <br/>";
                                  }
                                  else if(($cal2>=3500 && $cal2<=7000) && $mcount1==12)
                                  {
                                    $column7=7000;
                                    $flagbonus=1;
                                    //echo "$id -> column7=$column7 <br/>";
                                  }
                                  else
                                  {
                                     $column7=(($totalsalary*$bonus)/100);
                                  }


                                if($flagbonus==1)
                                {
                                  $BonusAmount1 = (($salary * $bonus) / 100);
                                }

                                      $column7=round($column7);
                                      $column7=number_format((float)$column7, 2, '.', '');

                                      $STR333 =mysql_query("Insert into $db_name.annualbonusregister values('$id','$salary','$column7','$DaysWorked')");

                                }



                            }


                        }
                   }




//echo "SELECT * FROM $db_name.annualbonus a, $db_name.db_employeemaster c   WHERE a.id=c.id and c.Status='$user' and c.BranchName = '$branch' order BY a.id<br/>";
 $sql81=mysql_query("SELECT * FROM $db_name.annualbonus a, $db_name.db_employeemaster c   WHERE a.id=c.id and c.Status='$user' and (c.BranchName = '$branch' or c.id in (select id from $db_name.db_monthlywage where BranchName = '$branch') or c.id in (select id from $db_name2.db_monthlywage where BranchName = '$branch')) order BY a.id");//Take result from current year if u logined from apr to mar
 $num81=mysql_num_rows($sql81);
 if($num81>0)
 {

     //echo("delete from $db_name.taxtopay </br></br>");
     mysql_query("delete from $db_name.taxtopay");  //Deleting the old "tax to pay" amount

    while($row81=mysql_fetch_array($sql81))
    {
               if($jjfornextyeardata==1)
               {
                 $id1=$row81['id'];
                 $pastyear=$year-1;
                 //echo("select * from payroll$year.annualbonus where id='$id1'<br/>");
                 $q1=mysql_query("select * from $db_name.annualbonus where id='$id1'");
                 $rs1=mysql_fetch_array($q1);

                $M1=number_format((float)$rs1['M1'], 2, '.', '');
                $M2=number_format((float)$rs1['M2'], 2, '.', '');
                $M3=number_format((float)$rs1['M3'], 2, '.', '');
                $M4=number_format((float)$rs1['M4'], 2, '.', '');
                $M5=number_format((float)$rs1['M5'], 2, '.', '');
                $M6=number_format((float)$rs1['M6'], 2, '.', '');
                $M7=number_format((float)$rs1['M7'], 2, '.', '');
                $M8=number_format((float)$rs1['M8'], 2, '.', '');
                $M9=number_format((float)$rs1['M9'], 2, '.', '');
                //TAX
                $P1=$rs1['P1'];
                $P2=$rs1['P2'];
                $P3=$rs1['P3'];
                $P4=$rs1['P4'];
                $P5=$rs1['P5'];
                $P6=$rs1['P6'];
                $P7=$rs1['P7'];
                $P8=$rs1['P8'];
                $P9=$rs1['P9'];
               }
                else
                {
                  $M1=number_format((float)$row81['M1'], 2, '.', '');
                //$M1=$row81['M1'];
                $M2=number_format((float)$row81['M2'], 2, '.', '');
                $M3=number_format((float)$row81['M3'], 2, '.', '');
                $M4=number_format((float)$row81['M4'], 2, '.', '');
                $M5=number_format((float)$row81['M5'], 2, '.', '');
                $M6=number_format((float)$row81['M6'], 2, '.', '');
                $M7=number_format((float)$row81['M7'], 2, '.', '');
                $M8=number_format((float)$row81['M8'], 2, '.', '');
                $M9=number_format((float)$row81['M9'], 2, '.', '');
                //TAX
                $P1=$row81['P1'];
                $P2=$row81['P2'];
                $P3=$row81['P3'];
                $P4=$row81['P4'];
                $P5=$row81['P5'];
                $P6=$row81['P6'];
                $P7=$row81['P7'];
                $P8=$row81['P8'];
                $P9=$row81['P9'];
                }
                //echo "---id= $id1 <br/>";

                $i++;
                $count_month=0;
                $id=$row81['id'];
                $name=$row81['Name'];
                $M10=number_format((float)$row81['M10'], 2, '.', '');
                //echo "M10=$M10<br/>";
                $M11=number_format((float)$row81['M11'], 2, '.', '');
                $M12=number_format((float)$row81['M12'], 2, '.', '');

                if($M1>0)
                {
                  $count_month++;
                }
                if($M2>0)
                {
                  $count_month++;
                }
                if($M3>0)
                {
                  $count_month++;
                }
                if($M4>0)
                {
                  $count_month++;
                }
                if($M5>0)
                {
                  $count_month++;
                }
                if($M6>0)
                {
                  $count_month++;
                }
                if($M7>0)
                {
                  $count_month++;
                }
                if($M8>0)
                {
                  $count_month++;
                }
                if($M9>0)
                {
                  $count_month++;
                }
                if($M10>0)
                {
                  $count_month++;
                }
                if($M11>0)
                {
                  $count_month++;
                }
                if($M12>0)
                {
                  $count_month++;
                }


                $TempBonus=$row81['TempBonus'];


                //values of NEW TAX row
                $Pd1=$row81['Pd1'];
                //echo  $Pd1."--Pd1";
                $Pd2=$row81['Pd2'];
                $Pd3=$row81['Pd3'];
                $Pd4=$row81['Pd4'];
                $Pd5=$row81['Pd5'];
                $Pd6=$row81['Pd6'];
                $Pd7=$row81['Pd7'];
                $Pd8=$row81['Pd8'];
                $Pd9=$row81['Pd9'];
                $Pd10=$row81['Pd10'];
                $Pd11=$row81['Pd11'];
                $Pd12=$row81['Pd12'];


             //values of TAX PAID row

                $P10=$row81['P10'];
                $P11=$row81['P11'];
                $P12=$row81['P12'];


                if($M1>0)
                {
                  $M_TempBonus1=$TempBonus;
                }
                else
                {
                   $M_TempBonus1=0;
                }
                  if($M2>0)
                {
                  $M_TempBonus2=$TempBonus;
                }
                else
                {
                   $M_TempBonus2=0;
                }
                  if($M3>0)
                {
                  $M_TempBonus3=$TempBonus;
                }
                else
                {
                   $M_TempBonus3=0;
                }
                  if($M4>0)
                {
                  $M_TempBonus4=$TempBonus;
                }
                else
                {
                   $M_TempBonus4=0;
                }
                  if($M5>0)
                {
                  $M_TempBonus5=$TempBonus;
                }
                else
                {
                   $M_TempBonus5=0;
                }
                  if($M6>0)
                {
                  $M_TempBonus6=$TempBonus;
                }
                else
                {
                   $M_TempBonus6=0;
                }
                  if($M7>0)
                {
                  $M_TempBonus7=$TempBonus;
                }
                else
                {
                   $M_TempBonus7=0;
                }
                  if($M8>0)
                {
                  $M_TempBonus8=$TempBonus;
                }
                else
                {
                   $M_TempBonus8=0;
                }
                  if($M9>0)
                {
                  $M_TempBonus9=$TempBonus;
                }
                else
                {
                   $M_TempBonus9=0;
                }
                  if($M10>0)
                {
                  $M_TempBonus10=$TempBonus;
                }
                else
                {
                   $M_TempBonus10=0;
                }
                  if($M11>0)
                {
                  $M_TempBonus11=$TempBonus;
                }
                else
                {
                   $M_TempBonus11=0;
                }
                    if($M12>0)
                {
                  $M_TempBonus12=$TempBonus;
                }
                else
                {
                   $M_TempBonus12=0;
                }

                //values of before NEW TAX row
                $row1_21=$M_TempBonus1+$M1;
                $row1_22=$M_TempBonus2+$M2;
                $row1_23=$M_TempBonus3+$M3;
                $row1_24=$M_TempBonus4+$M4;
                $row1_25=$M_TempBonus5+$M5;
                $row1_26=$M_TempBonus6+$M6;
                $row1_27=$M_TempBonus7+$M7;
                $row1_28=$M_TempBonus8+$M8;
                $row1_29=$M_TempBonus9+$M9;
                $row1_210=$M_TempBonus10+$M10;
                $row1_211=$M_TempBonus11+$M11;
                $row1_212=$M_TempBonus12+$M12;




               //echo "select BonusAmount from annualbonusregister where id='$id'<br/>";
               $sqllast=mysql_query("select BonusAmount from $db_name.annualbonusregister where id='$id'");
               $lastrow=mysql_fetch_array($sqllast);
               $bonuslast=$lastrow['BonusAmount'];
               if($count_month!=0)
               {
				   //echo"$count_month __ -- $bonuslast --!$id!</br>";
               $M_TempBonus111=$bonuslast/$count_month;
               }
              // $M_TempBonus111=round($M_TempBonus111);
               $M_TempBonus111=number_format((float)$M_TempBonus111, 2, '.', '');
               $M_TempBonus1=$M_TempBonus111;
               $M_TempBonus2=$M_TempBonus111;
               $M_TempBonus3=$M_TempBonus111;
               $M_TempBonus4=$M_TempBonus111;
               $M_TempBonus5=$M_TempBonus111;
               $M_TempBonus6=$M_TempBonus111;
               $M_TempBonus7=$M_TempBonus111;
               $M_TempBonus8=$M_TempBonus111;
               $M_TempBonus9=$M_TempBonus111;
               $M_TempBonus10=$M_TempBonus111;
               $M_TempBonus11=$M_TempBonus111;
               $M_TempBonus12=$M_TempBonus111;
               //echo "M1=$M1 -- $M_TempBonus1 -- $id <br/>";
                if($M1==0)
                {
                   $M_TempBonus1=0;
                }
                if($M2==0)
                {
                   $M_TempBonus2=0;
                }
                 if($M3==0)
                {
                   $M_TempBonus3=0;
                }
                 if($M4==0)
                {
                   $M_TempBonus4=0;
                }
                 if($M5==0)
                {
                   $M_TempBonus5=0;
                }
                if($M6==0)
                {
                   $M_TempBonus6=0;
                }
                 if($M7==0)
                {
                   $M_TempBonus7=0;
                }
               if($M8==0)
                {
                   $M_TempBonus8=0;
                }
                 if($M9==0)
                {
                   $M_TempBonus9=0;
                }
                 if($M10==0)
                {
                   $M_TempBonus10=0;
                }
                 if($M11==0)
                {
                   $M_TempBonus11=0;
                }
                 if($M12==0)
                {
                   $M_TempBonus12=0;
                }

                $row1_21=$M1+$M_TempBonus1;  //echo "$row1_21:::::$M1+$M_TempBonus1<br/>";
                $row1_22=$M2+$M_TempBonus2;
                $row1_23=$M3+$M_TempBonus3;
                $row1_24=$M4+$M_TempBonus4;
                $row1_25=$M5+$M_TempBonus5;
                $row1_26=$M6+$M_TempBonus6;
                $row1_27=$M7+$M_TempBonus7;
                $row1_28=$M8+$M_TempBonus8;
                $row1_29=$M9+$M_TempBonus9;
                $row1_210=$M10+$M_TempBonus10;
                $row1_211=$M11+$M_TempBonus11;
                $row1_212=$M12+$M_TempBonus12;

                $row1_21=number_format((float)$row1_21, 2, '.', '');
                $row1_22=number_format((float)$row1_22, 2, '.', '');
                $row1_23=number_format((float)$row1_23, 2, '.', '');
                $row1_24=number_format((float)$row1_24, 2, '.', '');
                $row1_25=number_format((float)$row1_25, 2, '.', '');
                $row1_26=number_format((float)$row1_26, 2, '.', '');
                $row1_27=number_format((float)$row1_27, 2, '.', '');
                $row1_28=number_format((float)$row1_28, 2, '.', '');
                $row1_29=number_format((float)$row1_29, 2, '.', '');
                $row1_210=number_format((float)$row1_210, 2, '.', '');
                $row1_211=number_format((float)$row1_211, 2, '.', '');
                $row1_212=number_format((float)$row1_212, 2, '.', '');


                      if($P1==""){ $P1=0; }
                      if($P2==""){ $P2=0; }
                      if($P3==""){ $P3=0; }
                      if($P4==""){ $P4=0; }
                      if($P5==""){ $P5=0; }
                      if($P6==""){ $P6=0; }
                      if($P7==""){ $P7=0; }
                      if($P8==""){ $P8=0; }
                      if($P9==""){ $P9=0; }
                      if($P10==""){ $P10=0; }
                      if($P11==""){ $P11=0; }
                      if($P12==""){ $P12=0; }

                      if($P1==0 && $row1_21<10000)
                      {
                         $Pd1=0;
                         $TP1=0;      ///showing tax to pay
                      }
                     else if($P1==0 && $row1_21>10000 && $row1_21<=14999)
                      {

                        if($datesql<'2015-04-01')
                        {
                        $Pd1=150;
                        }
                        else
                        {
                         $Pd1=0;
                        }
                         $TP1=0;
                      }
                     else  if($P1>0 && $row1_21>=15000)
                      {
                         $Pd1=0;
                         $TP1=0;
                      }

                      if($P1==150 && $row1_21>15000)
                      {
                          $Pd1=200;
                      }
                      if($P1==150 && $row1_21<15000)  //CHECK ?
                      {
                          $Pd1=0;
                          $TP1=0;
                      }
                      if($Pd1>0)
                      {
                        $TP1=$Pd1-$P1;
                      }

                      //
                       if($P2==0 && $row1_22<10000)
                      {
                         $Pd2=0;
                         $TP2=0;
                      }
                     else if($P2==0 && $row1_22>10000 && $row1_22<=14999)
                      {

                          if($datesql<'2015-04-01')
                        {
                        $Pd2=150;
                        }
                        else
                        {
                         $Pd2=0;
                        }
                         $TP2=0;
                      }
                     else  if($P2>0 && $row1_22>=15000)
                      {

                         $Pd2=0;

                         $TP2=0;
                      }

                      if($P2==150 && $row1_22>15000)
                      {
                          $Pd2=200;
                      }
                      if($P2==150 && $row1_22<15000)  //CHECK ?
                      {
                          $Pd2=0;
                          $TP2=0;
                      }
                      if($Pd2>0)
                      {
                        $TP2=$Pd2-$P2;
                      }
                      //
                       // echo"gov".$P2."---".$row1_22."---".$Pd2;
                      //
                        if($P3==0 && $row1_23<10000)
                      {
                         $Pd3=0;
                         $TP3=0;
                      }
                     else if($P3==0 && $row1_23>10000 && $row1_23<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd3=150;
                        }
                        else
                        {
                         $Pd3=0;
                        }
                         $TP3=0;
                      }
                     else  if($P3>0 && $row1_23>=15000)
                      {
                         $Pd3=0;
                         $TP3=0;
                      }

                      if($P3==150 && $row1_23>15000)
                      {
                          $Pd3=200;
                      }
                      if($P3==150 && $row1_23<15000)  //CHECK ?
                      {
                          $Pd3=0;
                          $TP3=0;
                      }
                      if($Pd3>0)
                      {
                        $TP3=$Pd3-$P3;
                      }
                      //

                       if($P4==0 && $row1_24<10000)
                      {
                         $Pd4=0;
                         $TP4=0;
                      }
                     else if($P4==0 && $row1_24>10000 && $row1_24<=14999)
                      {

                        if($datesql<'2015-04-01')
                        {
                        $Pd4=150;
                        }
                        else
                        {
                         $Pd4=0;
                        }
                         $TP4=0;
                      }
                     else  if($P4>0 && $row1_24>=15000)
                      {
                         $Pd4=0;
                         $TP4=0;
                      }

                      if($P4==150 && $row1_24>15000)
                      {
                          $Pd4=200;
                      }
                       if($P4==150 && $row1_24<15000)  //CHECK ?
                      {
                          $Pd4=0;
                          $TP4=0;
                      }
                      if($Pd4>0)
                      {
                        $TP4=$Pd4-$P4;
                      }
                      //

                       if($P5==0 && $row1_25<10000)
                      {
                         $Pd5=0;
                         $TP5=0;
                      }
                     else if($P5==0 && $row1_25>10000 && $row1_25<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd5=150;
                        }
                        else
                        {
                         $Pd5=0;
                        }
                         $TP5=0;
                      }
                     else  if($P5>0 && $row1_25>=15000)
                      {
                         $Pd5=0;
                         $TP5=0;
                      }

                      if($P5==150 && $row1_25>15000)
                      {
                          $Pd5=200;
                      }
                      if($P5==150 && $row1_25<15000)  //CHECK ?
                      {
                          $Pd5=0;
                          $TP5=0;
                      }
                      if($Pd5>0)
                      {
                        $TP5=$Pd5-$P5;
                      }


                      //
                       if($P6==0 && $row1_26<10000)
                      {
                         $Pd6=0;
                         $TP6=0;
                      }
                     else if($P6==0 && $row1_26>10000 && $row1_26<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd6=150;
                        }
                        else
                        {
                         $Pd6=0;
                        }
                         $TP6=0;
                      }
                     else  if($P6>0 && $row1_26>=15000)
                      {
                         $Pd6=0;
                         $TP6=0;
                      }

                      if($P6==150 && $row1_26>15000)
                      {
                          $Pd6=200;
                      }
                      if($P6==150 && $row1_26<15000)  //CHECK ?
                      {
                          $Pd6=0;
                          $TP6=0;
                      }
                      if($Pd6>0)
                      {
                        $TP6=$Pd6-$P6;
                      }


                       if($P7==0 && $row1_27<10000)
                      {
                         $Pd7=0;
                         $TP7=0;
                      }
                     else if($P7==0 && $row1_27>10000 && $row1_27<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd7=150;
                        }
                        else
                        {
                         $Pd7=0;
                        }
                         $TP7=0;
                      }
                     else  if($P7>0 && $row1_27>=15000)
                      {
                         $Pd7=0;
                         $TP7=0;
                      }

                      if($P7==150 && $row1_27>15000)
                      {
                          $Pd7=200;
                      }
                      if($P7==150 && $row1_27<15000)  //CHECK ?
                      {
                          $Pd7=0;
                          $TP7=0;
                      }
                      if($Pd7>0)
                      {
                        $TP7=$Pd7-$P7;
                      }

                       if($P8==0 && $row1_28<10000)
                      {
                         $Pd8=0;
                         $TP8=0;
                      }
                     else if($P8==0 && $row1_28>10000 && $row1_28<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd8=150;
                        }
                        else
                        {
                         $Pd8=0;
                        }
                         $TP8=0;
                      }
                     else  if($P8>0 && $row1_28>=15000)
                      {
                         $Pd8=0;
                         $TP8=0;
                      }

                      if($P8==150 && $row1_28>15000)
                      {
                          $Pd8=200;
                      }
                      if($P8==150 && $row1_28<15000)  //CHECK ?
                      {
                          $Pd8=0;
                          $TP8=0;
                      }
                      if($Pd8>0)
                      {
                        $TP8=$Pd8-$P8;
                      }
						
                       if($P9==0 && $row1_29<10000)
                      {
                         $Pd9=0;
                         $TP9=0;
                      }
                     else if($P9==0 && $row1_29>10000 && $row1_29<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd9=150;
                        }
                        else
                        {
                         $Pd9=0;
                        }
                         $TP9=0;
                      }
                     else  if($P9>0 && $row1_29>=15000)
                      {
                         $Pd9=0;
                         $TP9=0;
                      }

                      if($P9==150 && $row1_29>15000)
                      {
                          $Pd9=200;
                      }
                       if($P9==150 && $row1_29<15000)  //CHECK ?
                      {
                          $Pd9=0;
                          $TP9=0;
                      }
                      if($Pd9>0)
                      {
                        $TP9=$Pd9-$P9;
                      }

                       if($P10==0 && $row1_210<10000)
                      {
                         $Pd10=0;
                         $TP10=0;
                      }
                     else if($P10==0 && $row1_210>10000 && $row1_210<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd10=150;
                        }
                        else
                        {
                         $Pd10=0;
                        }
                         $TP10=0;
                      }
                     else  if($P10>0 && $row1_210>=15000)
                      {
                         $Pd10=0;
                         $TP10=0;
                      }
                      if($P10==150 && $row1_210<15000)  //CHECK ?
                      {
                          $Pd10=0;
                          $TP10=0;
                      }
                      if($P10==150 && $row1_210>15000)
                      {
                          $Pd10=200;
                      }

                      if($Pd10>0)
                      {
                        $TP10=$Pd10-$P10;
                      }


                       if($P11==0 && $row1_211<10000)
                      {
                         $Pd11=0;
                         $TP11=0;
                      }
                     else if($P11==0 && $row1_211>10000 && $row1_211<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd11=150;
                        }
                        else
                        {
                         $Pd11=0;
                        }
                         $TP11=0;
                      }
                     else  if($P11>0 && $row1_211>=15000)
                      {
                         $Pd11=0;
                         $TP11=0;
                      }
                      if($P11==150 && $row1_211<15000)  //CHECK ?
                      {
                          $Pd11=0;
                          $TP11=0;
                      }
                      if($P11==150 && $row1_211>15000)
                      {
                          $Pd11=200;
                      }

                      if($Pd11>0)
                      {
                        $TP11=$Pd11-$P11;
                      }
                      if($P11==150 && $Pd11==150)     //ADDED BUT HAS CHECK ?
                      {
                          $Pd11=0;
                      }

                       if($P12==0 && $row1_212<10000)
                      {
                         $Pd12=0;
                         $TP12=0;
                      }
                     else if($P12==0 && $row1_212>10000 && $row1_212<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd12=150;
                        }
                        else
                        {
                         $Pd12=0;
                        }
                         $TP12=0;
                      }
                     else  if($P12>0 && $row1_212>=15000)
                      {
                         $Pd12=0;
                         $TP12=0;
                      }

                      if($P12==150 && $row1_212>15000)
                      {
                          $Pd12=200;
                      }
                       if($P12==150 && $row1_22<15000)  //CHECK ?
                      {
                          $Pd12=0;
                          $TP12=0;
                      }
                      if($Pd12>0)
                      {
                        $TP12=$Pd12-$P12;
                      }



                       $TP1=number_format((float)$TP1, 2, '.', '');
                       $TP2=number_format((float)$TP2, 2, '.', '');
                       $TP3=number_format((float)$TP3, 2, '.', '');
                       $TP4=number_format((float)$TP4, 2, '.', '');
                       $TP5=number_format((float)$TP5, 2, '.', '');
                       $TP6=number_format((float)$TP6, 2, '.', '');
                       $TP7=number_format((float)$TP7, 2, '.', '');
                       $TP8=number_format((float)$TP8, 2, '.', '');
                       $TP9=number_format((float)$TP9, 2, '.', '');
                       $TP10=number_format((float)$TP10, 2, '.', '');
                       $TP11=number_format((float)$TP11, 2, '.', '');
                       $TP12=number_format((float)$TP12, 2, '.', '');


           ?>



      <tr>              <?php
                              //echo "$TPTOTAL=$TP1+$TP2+$TP3+$TP4+$TP5+$TP6+$TP7+$TP8+$TP9+$TP10+$TP11+$TP12 --- $id </br>";
                              $TPTOTAL=$TP1+$TP2+$TP3+$TP4+$TP5+$TP6+$TP7+$TP8+$TP9+$TP10+$TP11+$TP12;
                              $TPTOTAL=number_format((float)$TPTOTAL, 2, '.', '');

                             
                  if($TPTOTAL>=0 && $status=='PMT')
                  {

                  $sql111=mysql_query("insert into $db_name.taxtopay(id,TaxToPay) values('$id','$TPTOTAL')");
                  }
                  else
                  {
                     $sql111=mysql_query("insert into $db_name.taxtopay(id,TaxToPay) values('$id','0')");
                  }
    }  //end of while

 }

















 // echo "SELECT * FROM annualbonusregister a, annualbonus b, db_employeemaster c WHERE (a.id='3001' AND c.id='3001' AND b.id='3001') || (a.id='3013' AND c.id='3013' AND b.id='3013')" ;
 //ECHO("SELECT * FROM $db_name.annualbonusregister a, $db_name.annualbonus b, $db_name.db_employeemaster c WHERE a.id=c.id and c.Status='$user' and c.BranchName = '$branch'");
 $sql81=mysql_query("SELECT * FROM $db_name.annualbonusregister a, $db_name.annualbonus b, $db_name.db_employeemaster c WHERE a.id=c.id and c.Status='$user' and (c.BranchName = '$branch'  or c.id in (select id from $db_name.db_monthlywage where BranchName = '$branch') or c.id in (select id from $db_name2.db_monthlywage where BranchName = '$branch')) ");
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

        $column7=$totalsalary;
        $column10=0;
      for($j=1;$j<=12;$j++)
      {
        $Pd=$row81['Pd'.$j];
        $P=abs($row81['P'.$j]);
        $taxpay=$Pd-$P;
        $column10=$column10+$taxpay;
      }
    }
    $column12=$column7-$column10;
    $column13=$column12;
 }

?>
      <form id='formadvid' method="POST">
      <div>
     <table class='maintable' border=0 cellspacing=0  id="table2" style="border:solid 1px;margin:0 auto">
     <thead>
     <tr>
     <th class='allborder1' colspan="7" style="text-align: center;"><h1><? echo $company_name;?></h1></th>
     </tr>
     <tr>
     <th class='allborder1' colspan="7" style="text-align: center;"><?php echo $address;?></th>
     </tr>
<!--      <tr>
     <th class='allborder1' colspan="17" style="text-align: center;">Form "C"</th>
     </tr>
     <tr>
     <th class='allborder1' colspan="17" style="text-align: center;">SEE RULE</th>
     </tr> -->
     <tr>
     <?
            if($month=="April" || $month=="May" || $month=="June" || $month=="July" || $month=="August" || $month=="September" || $month=="October" || $month=="November" || $month=="December")
            {


     ?>
            <th colspan="2" style="text-align: center;">Branch : <?php echo $branch;?> </th><th class='allborder1' colspan="5" style="text-align: center">Bonus Report For Accounting Year Ending From <? echo "01-APR-".$year;?> TO <? echo "31-MAR-".++$year;?></th>
     <?
            }
            else
            {

     ?>
           <th colspan="2" style="text-align: center;">Branch : <?php echo $branch;?> </th><th class='allborder1' colspan="5" style="text-align: center">Bonus Report For Accounting Year Ending From <? echo "01-APR-".--$year;?> TO <? echo "31-MAR-".++$year;?></th>
     <?
            }
     ?>
     </tr>
<tr>
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Sno</th>
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Employee Id</th>
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Name</th>
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">No of Days Worked <br> in the year</th>
          <!-- <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Branch</th> -->
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Total Salary of wage <br>in respect of the <br>accounting year</th>
          <!-- <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Prof. Tax</th> -->
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Bonus Amount</th>
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Actual Bonus Amount</th>
          <th class='allborder1' style="border-top: 1px dotted;">Remarks</th>
      </tr>
        </thead>
        <tbody id='tblid' >

  <?

 // echo "SELECT * FROM annualbonusregister a, annualbonus b, db_employeemaster c WHERE a.id=c.id AND b.id=c.id";
//ECHO("SELECT * FROM $db_name.annualbonusregister a, $db_name.annualbonus b, $db_name.db_employeemaster c WHERE a.id=c.id AND b.id=c.id and c.Status='$user' and c.BranchName = '$branch' order by c.id");
 $sql81=mysql_query("SELECT * FROM $db_name.annualbonusregister a, $db_name.annualbonus b, $db_name.db_employeemaster c WHERE a.id=c.id AND b.id=c.id and c.Status='$user' and (c.BranchName = '$branch'  or c.id in (select id from $db_name.db_monthlywage where BranchName = '$branch') or c.id in (select id from $db_name2.db_monthlywage where BranchName = '$branch')) order by c.id");
 $num81=mysql_num_rows($sql81);
 if($num81>0)
 {   $i=0;
    $lastrow1=0;
    $lastrow2=0;
    $lastrow3=0;
    $lastrow4=0;
    $lastrow5=0;

    $sql_select=mysql_query("select Bonus from $db_name1.db_companystandards where CompanyName='$company_name'");
    $no=mysql_num_rows($sql_select);
    if($no>0)
    {
      $row12=mysql_fetch_array($sql_select);
      $bonus=$row12['Bonus'];    //11
      $totamt =  $monthlywage_1;    //38000
      /*$PT1 = ($totamt * $bonus) / 100;
      $TempBonus = (($PT1) / ($nMonth - 3)) +$TempBonus;*/
    }

    while($row81=mysql_fetch_array($sql81))
    {
      $i++;
      $id=$row81['id'];

      $name=$row81['Name'];
      $Bank_AccountNo=$row81['Bank_AccountNo'];
      $designation=$row81['Designation'];
      $noofdaysworked=$row81['WorkDays'];
      $totalsalary=$row81['TotalSalary'];
      //echo $totalsalary;
      $cal1=(($totalsalary*$bonus)/100);
      $cal2=(($totalsalary*$bonus)/100);


      $m1=$row81['M1'];
      $m2=$row81['M2'];
      $m3=$row81['M3'];
      $m4=$row81['M4'];
      $m5=$row81['M5'];
      $m6=$row81['M6'];
      $m7=$row81['M7'];
      $m8=$row81['M8'];
      $m9=$row81['M9'];
      $m10=$row81['M10'];
      $m11=$row81['M11'];
      $m12=$row81['M12'];

      if($m1==0||$m2==0||$m3==0||$m4==0||$m5==0||$m6==0||$m7==0||$m8==0||$m9==0||$m10==0||$m11==0||$m12==0)
      {
         $mcount1=0;
      }
      else
      {
        $mcount1=12;
      }

       ////govind start


      $sql_salary1=mysql_query("SELECT SUM(basic+da) as sal1,sum(monthlywage) as monthlywage1 FROM $db_name1.db_monthlywage WHERE id='$id' AND month1>='04/$PastYear' and BranchName = '$branch'");
      while($row_salary1=mysql_fetch_array($sql_salary1))
      {
          $sal_1=$row_salary1['sal1'];
          $monthlywage_1=$row_salary1['monthlywage1'];
      }


      //ECHO("SELECT SUM(basic+da) as sal2,sum(monthlywage) as monthlywage2 FROM $db_name.db_monthlywage WHERE id='$id' AND month1<='03/$year'");
      $sql_salary2=mysql_query("SELECT SUM(basic+da) as sal2,sum(monthlywage) as monthlywage2 FROM $db_name.db_monthlywage WHERE id='$id' AND month1<='03/$year' and BranchName = '$branch'");
      if($sql_salary2)
      {
        while($row_salary2=mysql_fetch_array($sql_salary2))
        {
            $sal_2=$row_salary2['sal2'];
            $monthlywage_2=$row_salary2['monthlywage2'];
        }
      }

      $sal_0=$sal_1+$sal_2;
      $monthlywage_0=$monthlywage_1+$monthlywage_2;


       //echo "$id -> totalsalary=$totalsalary  ->  cal1=$cal1  -> cal2=$cal2 <br/>";
     /* if($cal1<=7000 && $cal2<7000)
      {
        $column7=(($totalsalary*8.33)/100);
       // echo "$id -> column7=$column7 <br/>";
      }
      else if ($cal1>7000 && $cal2>7000)
      {
        $column7=(($totalsalary*8.33)/100);
       // echo "$id -> column7=$column7 <br/>";
      }
      else if($cal1>7000 && $cal2<7000)
      {
        $column7=7000;
        //echo "$id -> column7=$column7 <br/>";
      }
*/

      if ($cal2>7000 && $mcount1==12)
      {
        $column7=(($totalsalary*$bonus)/100);
       // echo "$id -> column7=$column7 <br/>";
      }
       else if(($cal2>=5000 && $cal2<=7000) && $mcount1==12)
      {
        $column7=7000;
         //echo $id."/".$sal_0."/".$monthlywage_0;
         if($monthlywage_0==$sal_0)
        {
          $column7=7000;
        }
        else
        {
          $column7=(($totalsalary*$bonus)/100);
        }
        //echo "$id -> column7=$column7 <br/>";
      }
      else
      {
         $column7=(($totalsalary*$bonus)/100);
      }



      //echo ("update $db_name.annualbonusregister set BonusAmount='$column7' where id='$id'");
      $sqlbonus=mysql_query("update $db_name.annualbonusregister set BonusAmount='$column7' where id='$id'");
      $column7=round($column7);
      $column7=number_format((float)$column7, 2, '.', '');

      $sqlactbonus=mysql_query("select ActBonusAmount as actual_bonus,remark FROM $db_name.actbonus where id='$id'");
      if(mysql_num_rows($sqlactbonus)>0){
        $sbonusro=mysql_fetch_array($sqlactbonus);
        $actual_bonus=$sbonusro['actual_bonus'];
        $remark=$sbonusro['remark'];
      }
      
      $column10=0;
      for($j=1;$j<=12;$j++)
      {
        $Pd=$row81['Pd'.$j];
        $P=abs($row81['P'.$j]);
        $taxpay=$Pd-$P;
        $taxpay=abs($taxpay);
        $column10=$column10+$taxpay;
         //echo "$j --> column10 =  $column10 <br/>";
      }
      //echo $column10."endn";
        if($flag=='4')
        {
          $column10=0;
        }
        //echo "$id ->  bonusamount=$column7-$column10  <br/>";
         if($user=='PMT')
         {
            $link1 = mysql_select_db("payroll".$year);
         }
         else
         {
            $link1 = mysql_select_db("payroll".$year."_tmp");

         }

                	if(!$link1)
                	{
                		$year=$year-1;
                	}

          if($user=='PMT')
         {
            $payrollyear="payroll".$year;
         }
         else
         {
            $payrollyear="payroll".$year."_tmp";
         }

        if($user=='PMT')
        {
         $qq1=mysql_query("select * from $payrollyear.taxtopay where id='$id'");
        }
        else
        {
         $qq1=mysql_query("select * from $payrollyear.taxtopay where id='$id'");
        }

        $rss1=mysql_fetch_array($qq1);
        $taxtopay=$rss1['TaxToPay'];



        //$column12=$column7-$column10;   //5063 -
        $column12=$column7-$taxtopay;   //5063 -
        $column12=round($column12);
        $column12=number_format((float)$column12, 2, '.', '');
        $column13=$column12;
          $actual_bonus=$column12;
      /*  if($actual_bonus==''){
          $actual_bonus=$column7;
        }
        if($actual_bonus=='')
        {
          $actual_bonus=0;
        }*/

        $lastrow1=$lastrow1+$totalsalary;
        $lastrow2=$lastrow2+$column7;
        //$lastrow3=$lastrow3+$column10;
        $lastrow4=$lastrow4+$column12;
        $lastrow5=$lastrow5+$column13;
        //$lastrow6=$lastrow6+$totalsalary;
        if($taxtopay>=200)
        {
          //$taxtopay =$taxtopay-200;
        }
        $taxtopay=number_format((float)$taxtopay, 2, '.', '');
        ?>
<!--       <tr>
                       <td class='bordertopright' style="padding-left: 2px; "><? echo $i ;?></td>
                       <td class='bordertopright' style="padding-left: 2px; "><? echo $id;?></td>
                       <td class='bordertopright' style="padding-left: 2px;width: 150px;"><? echo $Bank_AccountNo;?></td>
                       <td class='bordertopright' style="padding-left: 2px;width: 180px;"><? echo $name;?></td>
                       <td class='bordertopright2' style="text-align: center;">Yes</td>
                       <td class='bordertopright' style="padding-left: 2px;width: 142px; "><? echo $designation;?></td>
                       <td class='bordertopright' style="padding-left: 2px; "><? echo $noofdaysworked;?></td>
                       <td class='bordertopright2' style="padding-right: 2px;"><? echo $totalsalary;?></td>
                       <td class='bordertopright2' style="empty-cells: show;"><? echo $column7;?></td>
                       <td class='bordertopright2' style="text-align: center;">----</td>
                       <td class='bordertopright2' style="text-align: center;">----</td>
                       <td class='bordertopright2' style="padding-right: 2px;"><? echo $taxtopay ;?></td>
                       <td class='bordertopright' style="text-align:center">----</td>
                       <td class='bordertopright2' style="padding-right: 2px;"><? echo $column12;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $column13;?></td>
                       <td class='bordertopright' style="empty-cells: show;"></td>
                       <td class='bordertopright' style="empty-cells: show;"></td>
      </tr> -->
      <tr>
            <td class='allborder1' title="Sno" style="text-align: right;border-top: 1px dotted;border-right: 1px dotted;"><?php echo $i; ?></td>
            <td class='allborder1' title="Employee Id" style="text-align: center;border-top: 1px dotted;border-right: 1px dotted;"><?php echo $id; ?></td>
            <td class='allborder1' title="Name" style="border-top: 1px dotted;border-right: 1px dotted;"><?php echo $name; ?></td>
            <td class='allborder1' title="Name" style="border-top: 1px dotted;border-right: 1px dotted;"><?php echo $noofdaysworked; ?></td>
            <td class='allborder1' title="Name" style="border-top: 1px dotted;border-right: 1px dotted;"><?php echo $totalsalary; ?></td>
            <!-- <td class='allborder1' title="Branch" style="border-top: 1px dotted;border-right: 1px dotted;"><?php echo $branchname; ?></td> -->
            <!-- <td class='allborder1' title="Monthly wage" style="text-align: right;border-top: 1px dotted;border-right: 1px dotted;"><?php echo $rates ?></td> -->
            <!-- <td class='allborder1' title="Prof. Tax" style="text-align: right;border-top: 1px dotted;border-right: 1px dotted;"><?php echo $proftax; ?></td> -->
            <td class='allborder1'  style="text-align: right;border-top: 1px dotted;"><?php echo number_format($column7,2,".",""); ?></td>
            <td class='allborder1' title="Actual Bonus Account " style="text-align: center;border-top: 1px dotted;border-right: 1px dotted;">
            <input type='text' width='80%' style="font-size: 11px;" id='actual_bonus_<?php echo $i; ?>' name='actual_bonus_<?php echo $i; ?>' value='<?php echo $actual_bonus;?>'>
            <input type='hidden' id='eid_<?php echo $i; ?>' name='eid_<?php echo $i; ?>' value='<?php echo $id;?>'>
            <input type='hidden' id='bonus_<?php echo $i; ?>' name='bonus_<?php echo $i; ?>' value='<?php echo $column7;?>'>
            <input type='hidden' id='sal_<?php echo $i; ?>' name='sal_<?php echo $i; ?>' value='<?php echo $totalsalary;?>'>
            <input type='hidden' id='nodays_<?php echo $i; ?>' name='nodays_<?php echo $i; ?>' value='<?php echo $noofdaysworked;?>'>
            </td>
            <td class='allborder1' title="Actual Bonus Account " style="text-align: center;border-top: 1px dotted;border-right: 1px dotted;">
            <input type='text' width='80%' id='remark_<?php echo $i; ?>' name='remark_<?php echo $i; ?>' value='<?php echo $remark;?>'>

            </td>
            <!-- <td class='allborder1'  style="text-align: center;border-top: 1px dotted;border-right: 1px dotted;"></td> -->
          </tr>

    <?
    }
   ?>
     <?php
                  $lastrow1=round($lastrow1);
                  $lastrow1=number_format((float)$lastrow1, 2, '.', '');
                  $lastrow2=round($lastrow2);
                  $lastrow2=number_format((float)$lastrow2, 2, '.', '');

                   //echo"SELECT SUM(TaxToPay) FROM payroll$year.taxtopay";




           if($user=='PMT')
         {
            $link1 = mysql_select_db("payroll".$year);

         }
         else
         {
            $link1 = mysql_select_db("payroll".$year."_tmp");

         }

                	if(!$link1)
                	{
                		$year=$year-1;
                	}

         if($user=='PMT')
         {
            $payrollyear="payroll".$year;
         }
         else
         {
            $payrollyear="payroll".$year."_tmp";
         }

        if($user=='PMT')
        {
         $sqq1=mysql_query("SELECT SUM(TaxToPay) FROM $payrollyear.taxtopay");
        }
        else
        {
          $sqq1=mysql_query("SELECT SUM(TaxToPay) FROM $payrollyear.taxtopay");
        }



                  $rss2=mysql_fetch_array($sqq1);
                  $taxpaytotal=$rss2['SUM(TaxToPay)'];


                  $lastrow3=round($lastrow3);
                  $lastrow3=number_format((float)$lastrow3, 2, '.', '');
                  $lastrow4=round($lastrow4);
                  $lastrow4=number_format((float)$lastrow4, 2, '.', '');
                  $lastrow5=round($lastrow5);
                  $lastrow5=number_format((float)$lastrow5, 2, '.', '');
     ?>
      <!-- <tr>
                       <td class='bordertopright' colspan="4" style="padding-left: 2px; ">**GRAND TOTAL**</td>

                       <td class='bordertopright2' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="padding-left: 2px;width: 142px;empty-cells: show; "></td>
                       <td class='bordertopright' style="padding-left: 2px;empty-cells: show; "></td>
                       <td class='bordertopright2' style="padding-right: 2px;"><? echo $lastrow1;?></td>
                       <td class='bordertopright2' style="empty-cells: show;"><? echo $lastrow2;?></td>
                       <td class='bordertopright2' style="text-align: center;">----</td>
                       <td class='bordertopright2' style="text-align: center;">----</td>
                       <td class='bordertopright2' style="padding-right: 2px;"><? echo $taxpaytotal ;?></td>
                       <td class='bordertopright' style="text-align:center">----</td>
                       <td class='bordertopright2' style="padding-right: 2px;"><? echo $lastrow4;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $lastrow5;?></td>
                       <td class='bordertopright' style="empty-cells: show;"></td>
                       <td class='bordertopright' style="empty-cells: show;"></td>
      </tr> -->
      <?php

 }
  ?>
  </tbody>
        </table>
      <div class='tableFixHead' >
      <input type="button"   id="save" name="save" onclick="formSubmit();" value="Save" > 
      </div>
      </form>
       </div>
       <script type="text/javascript">
        function formSubmit()
        {
          var rowcnt= document.getElementById('tblid').getElementsByTagName('tr').length;
         document.getElementById("formadvid").target="_blank";
         document.getElementById("formadvid").action="actual_bonus_ajax.php?rowcnt="+rowcnt;
         document.getElementById("formadvid").submit();
        }
       </script>