<?php

    include("dbconnection.php");
    $oper=$_REQUEST['oper'];
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
          set_time_limit(0);
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $month1=date('m',strtotime($month));
        $monthsql=$month1."/".$year;
        $uyear=$year."/".$month1."/01";
    //echo "===".$oper;
    if($oper=='updateall')
    {
     $todaymonth=$_REQUEST['todaymonth'];
     $flag=$_REQUEST['flag'];
     
     $sql1=mysql_query("select Name from db_branchmaster order by Name");    $num1=mysql_num_rows($sql1);
     if($num1 > 0)
     {
       while($row1=mysql_fetch_array($sql1))
       {
       $BranchName=$row1['Name'];
     
       $sql2=mysql_query("select * from db_monthlywage where BranchName='$BranchName' and CompanyName='$company_name' and month1='$monthsql' order by id");
      $Total_Allowances=0;
       $weekly=0;
       while($row2=mysql_fetch_array($sql2))
       {
        $Adv_Deduction=0;
        $TDS_Deduction=0;
        $Other_Deduction=0;
        $LIC_Deduction=0;
        $RD_Amount=0;
        $aaa=0;
        $bbb=0;
        $ccc=0;
        $ddd=0;
        $eee=0;
        $fff=0;
        $ggg=0;
        $Arrears=$row2['Add_Arrears'];
        $arrears1=$row2['arrears'];
        $new_arrears=$Arrears-$arrears1;
        $id=$row2['id'];
        $AdvOpeningBal=$row2['AdvOpeningBalance'];
        $Ded_Advance=$row2['Ded_Advance'];
        $esi=$row2['esi'];
        $ded_dec=$row2['ded_dec'];
        $DaysInMonth=$row2['DaysInMonth'];
      
        $sql3=mysql_query("SELECT Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance FROM db_empsalary_log WHERE emp_id='$id' and CompanyName='$company_name' order by modifydate desc limit 1");




        $sqlemp3=mysql_query("SELECT STATUS,PFExempt,emp_tmp_pmt FROM db_employeemaster WHERE id='$id' and CompanyName='$company_name'");

        
      
        $num3=mysql_num_rows($sql3);
        if($num3 > 0)
        {
        $rowemp3=mysql_fetch_array($sqlemp3);
        $row3=mysql_fetch_array($sql3);
        $aaa=$row3['Attendance_Allowance'];
        $bbb=$row3['Production_Allowance'];
        $ccc=$row3['Conv_Allowance'];
        $ddd=$row3['Special_Allowance'];
        $eee=$row3['Tea_Allowance'];
        $fff=$row3['Medical_Allowance'];
        $ggg=$row3['Other_Allowance'];
        $PFExempt=$rowemp3['PFExempt'];
        $emp_tmp_pmt=$rowemp3['emp_tmp_pmt'];
        $STATUS=$rowemp3['STATUS'];
        if($STATUS=="PMT")
        {

          $sql5=mysql_query("SELECT * FROM db_month where CompanyName='$company_name' order by sno desc");
          $num5=mysql_num_rows($sql5);
         if($num5 > 0)
         {
                while($row5=mysql_fetch_array($sql5))
                {
                  $MonthName=$row5['MonthName'];
                  if($MonthName == $month)
                  {

                          $sql4=mysql_query("select Deduction,OpeningBalance from db_advanceregister where id='$id' and companyname='$company_name'");

                          $num4=mysql_num_rows($sql4);
                           $row4=mysql_fetch_array($sql4);
                          if($num4==0)
                          {
                             $Adv_Deduction=0;
                             $AdvOpeningBalance=0;
                          }
                          else
                          {
                               $Adv_Deduction=$row4['Deduction'];

                               $AdvOpeningBalance=$row4['OpeningBalance'];
                               $Ded_Advance=$Adv_Deduction;
                          }
                  }
                  else
                  {
                      $AdvOpeningBalance=$AdvOpeningBal;
                      $Adv_Deduction=$Ded_Advance;
                  }
                }
         }
         //echo "advop".$AdvOpeningBalance;
        }

        $sql7=mysql_query("SELECT * FROM db_month where CompanyName='$company_name' order by sno desc");
          $num7=mysql_num_rows($sql7);
         $row7=mysql_fetch_array($sql7);
         if($num7 > 0)
         {
                $MonthName=$row7['MonthName'];

                if($MonthName == $month)
                {
                 //echo "select * from DEDUCTIONS where id='$id' and Company_Name='$company_name'";
                 $sql8=mysql_query("select * from deductions where id='$id' and Company_Name='$company_name'");
                 $num8=mysql_num_rows($sql8);
                 $row8=mysql_fetch_array($sql8);
                   if($num8 > 0)
                   {
                              $Other_Deduction = $row8['Other_Deduction'];
                              $LIC_Deduction = $row8['LIC_Deduction'];
                              $RD_Amount = $row8['RD_Amount'];
                              $TDS_Deduction = $row8['TDS_Deduction'];
                   }
                   else
                   {
                       $Other_Deduction=0;
                       $LIC_Deduction=0;
                       $RD_Amount=0;
                       $TDS_Deduction=0;
                   }
                }
                else
                {
                            $Other_Deduction = $row2['Ded_Other'];
                            $LIC_Deduction = $row2['Ded_LIC'];
                            $RD_Amount = $row2['Ded_RDAmount'];
                            $TDS_Deduction = $row2['Ded_TDS'];
                }
                //echo "otherded".$Other_Deduction;
                $Total_Allowances = 0;
            $Total_Allowances = $aaa + $bbb + $ccc + $ddd + $eee + $fff + $ggg;

            //echo $Total_Allowances."<(((>";
          }

         }//end of employee

          $basic=0;
          $tempOther_Allowance=0;
          $da=0;
          $Present=0;
          $Absent=0;
          $WeeklyHoliday=0;
          $holy=0;
          $leave=0;
          if($flag == 1)
          {
           
              $sql9=mysql_query("select * from db_empsalary_log where emp_id='$id' and CompanyName='$company_name' order by modifydate desc limit 1");

          

              $num9=mysql_num_rows($sql9);
              if($num9 > 0)
              {
                $row9=mysql_fetch_array($sql9);
                $basic=$row9['Basic'];
                $da=$row9['DA'];
                $tempOther_Allowance=$row9['Other_Allowance'];
                $Medical_Allowance1=$row9['Medical_Allowance'];
                  $hra=$row9['hra'];
                   //echo $basic.'-'.$da.'-'.<br>";
              }
              else if($num9==0)
              {
                $sql9=mysql_query("select * from db_employeemaster where id='$id' and CompanyName='$company_name'");
                $num9=mysql_num_rows($sql9);
                if($num9 > 0)
                {
                  $row9=mysql_fetch_array($sql9);
                  $basic=$row9['Basic'];
                  $da=$row9['DA'];
                  $tempOther_Allowance=$row9['Other_Allowance'];
                  $Medical_Allowance1=$row9['Medical_Allowance'];
                  $hra=$row9['hra'];

                }
              }
          }
          else
          {
              $sql9=mysql_query("select * from db_monthlywage where id='$id' and CompanyName='$company_name' and month1='$monthsql'");
              $num9=mysql_num_rows($sql9);
              if($num9 > 0)
              {
                $row9=mysql_fetch_array($sql9);
                $basic=$row9['Basic'];
                $da=$row9['da'];
                $tempOther_Allowance=$row9['Add_OtherAllowance'];

              }
          }



          $sql10=mysql_query("Select Working,Holiday,Leave1,WeeklyOff,Absent from monthlychildattend where ID='$id' and CompanyName='$company_name' and Month='$monthsql'");
          $num10=mysql_num_rows($sql10);
          $row10=mysql_fetch_array($sql10);
          if($num10>0)
          {
                //$Present = $row2['Present'];     //earlier all four were fetched from $row2
                $holy = $row10['Holiday'];
                $leave1 = $row10['Leave1'];
                $Absent = $row10['Absent'];
                $WeeklyOff = $row10['WeeklyOff'];
                //echo $Absent."<br>";
               
                $Present = $row10['Working'];

                $total_attendance=$DaysInMonth-$WeeklyOff;

                $sql11=mysql_query("select WeeklyOff from db_employeemaster where CompanyName='$company_name' and ID='$id'");
                $row11=mysql_fetch_array($sql11);
                $WeeklyOff=$row11['WeeklyOff'];
                $weekly=0;
                $date2 = strtotime ($month);
                $month_in_num=$date2;
                $month_in_num=date("m", $month_in_num);
                $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
                 $j=0;


                 $sql45=mysql_query("select * from monthlychildattend where ID='$id' and CompanyName='$company_name' and  Month='$monthsql'");
                 $row45=mysql_fetch_array($sql45);


                for($i=1;$i<=$num_of_days;$i++)
                {

                     $blankatt=$row45['D'.$i];


                     if ($blankatt=="")
                     {
                         $jd=cal_to_jd(CAL_GREGORIAN,date($month_in_num),date($i),date($year));
                        $dayofweek=(jddayofweek($jd,1));


                          if($dayofweek=="Sunday" && $WeeklyOff=="SUNDAY")    /*$weeklyoff*/
                          {
                            $weekly=$weekly+1;
                          }
                          else if($dayofweek=="Monday" && $WeeklyOff=="MONDAY")
                          {
                            $weekly=$weekly+1;
                          }
                          else if($dayofweek=="Tuesday" && $WeeklyOff=="TUESDAY")
                          {
                           $weekly=$weekly+1;
                          }
                          else if($dayofweek=="Wednesday" && $WeeklyOff=="WEDNESDAY")
                          {
                            $weekly=$weekly+1;
                          }
                          else if($dayofweek=="Thursday" && $WeeklyOff=="THURSDAY")
                          {
                            $weekly=$weekly+1;
                          }
                          else if($dayofweek=="Friday" && $WeeklyOff=="FRIDAY")
                          {
                            $weekly=$weekly+1;
                          }
                          else if($dayofweek=="Saturday" && $WeeklyOff=="SATURDAY")
                          {
                            $weekly=$weekly+1;
                          }
                    }
                }

                //finding wo even 10 days attendance is present'
                $weeklyholiday=0;

                //echo "select WeeklyOff from db_employeemaster where id='$id' and CompanyName='$company_name'";
                $sql13=mysql_query("select WeeklyOff from db_employeemaster where id='$id' and CompanyName='$company_name'");
                $num13=mysql_num_rows($sql13);
                if($num13 > 0)
                {
                        $row13=mysql_fetch_array($sql13);
                        $WeeklyOff=$row13['WeeklyOff'];
                        for($i=1;$i<=$num_of_days;$i++)
                        {

                          $jd=cal_to_jd(CAL_GREGORIAN,date($month_in_num),date($i),date($year));
                          $dayofweek=(jddayofweek($jd,1));

                            if($dayofweek=="Sunday" && $WeeklyOff=="SUNDAY" )    /*$weeklyoff*/
                            {
                              $weeklyholiday=$weeklyholiday+1;
                            }
                            else if($dayofweek=="Monday" && $WeeklyOff=="MONDAY")
                            {
                              $weeklyholiday=$weeklyholiday+1;
                            }
                            else if($dayofweek=="Tuesday" && $WeeklyOff=="TUESDAY")
                            {
                             $weeklyholiday=$weeklyholiday+1;
                            }
                            else if($dayofweek=="Wednesday" && $WeeklyOff=="WEDNESDAY")
                            {
                              $weeklyholiday=$weeklyholiday+1;
                            }
                            else if($dayofweek=="Thursday" && $WeeklyOff=="THURSDAY")
                            {
                              $weeklyholiday=$weeklyholiday+1;
                            }
                            else if($dayofweek=="Friday" && $WeeklyOff=="FRIDAY")
                            {
                              $weeklyholiday=$weeklyholiday+1;
                            }
                            else if($dayofweek=="Saturday" && $WeeklyOff=="SATURDAY")
                            {
                              $weeklyholiday=$weeklyholiday+1;
                            }


                        }

                }
                else
                {
                 $weeklyholiday=0;
                }
      






                //upadte by sandip k 26-09-2024
                $weeklyholiday=0;

                $middleabs=0;
               //echo "select * from Monthlychildattend where id='$id' and CompanyName='$company_name' and Month='$monthsql'";
                $sql14=mysql_query("select * from monthlychildattend where id='$id' and CompanyName='$company_name' and Month='$monthsql'");
                $num14=mysql_num_rows($sql14);
                if($num14 > 0)
                {
                        $s="";
                        $middleabs=0;
                        /*$i=5; */


                         while($row14=mysql_fetch_array($sql14))
                         {

                              for($i=1;$i<=$num_of_days;$i++)
                             {
                                $s=$row14['D'.$i];

                                  if ($s == "")
                                  {
                                     $middleabs=$middleabs+1;

                                  }



                             }
                          }

                }

                $blankattendance=$middleabs-$weekly;

                //$Absent=$Absent+$blankattendance;
                $Absent=$Absent;
                //$leave=$row2['leave1'];

                $sql15=mysql_query("update db_monthlywage set absent='$Absent',present='$Present',holiday='$holy',leave1='$leave1' where id='$id' and CompanyName='$company_name' and month1='$monthsql'");

          }

          /////for weekly off and leave
                             $sql21=mysql_query("select * from db_monthlyattendance where ID='$id' and Month='$monthsql' and date1='$i' and status='PL' and Other_Status='W.O.' and Company='$company_name'");
                              while($row21=mysql_fetch_array($sql21))
                             {
                               $leave=$leave-1;
                             }

                              $sql21=mysql_query("select * from db_dailyattendance where ID='$id' and Today_Status='PL' and Other_Status='W.O.' and Month='$monthsql' and Today_Date='$i' and CompanyName='$company_name'");
                              while($row21=mysql_fetch_array($sql21))
                             {
                               $leave=$leave-1;
                             }

                               $sql21=mysql_query("select * from db_monthlyattendance where ID='$id' and Month='$monthsql' and date1='$i' and status='VL' and Other_Status='W.O.' and Company='$company_name'");
                              while($row21=mysql_fetch_array($sql21))
                             {
                               $leave=$leave-1;
                             }

                              $sql21=mysql_query("select * from db_dailyattendance where ID='$id' and Today_Status='VL' and Other_Status='W.O.' and Month='$monthsql' and Today_Date='$i' and CompanyName='$company_name'");
                              while($row21=mysql_fetch_array($sql21))
                             {
                               $leave=$leave-1;
                             }
          //end of calculate wage**************************************************************************************************************************


          //calculate actual allowances
          $actallow = 0;
          $Totalattend = 0;
          $febattend = 0;
          $actwage = 0;
          $Totalattend = $Present + $holy + $leave;
          $febattend = $Present + $holy + $leave + $weeklyholiday + $Absent;


          If($Absent >= 26)
          {
              $actallow = 0;
          }


          Else If ($month =="February")
          {
             If ($Absent >= 24)
             {
                  $actallow = 0;
             }
          else
          {
              If ($Totalattend  == 0)
              {
                 $actallow = 0;
              }
              /*Else If ($Totalattend == 27 && $weeklyholiday == 4 )
              {
                 $actallow = $da;
              }*/
              Else If ($Totalattend == 25 && $weeklyholiday == 5 && $Absent == 0)
              {
                 $actallow = $da;
              }
              Else If ($febattend == 28 && $weeklyholiday == 4 && $Totalattend = 24)
              {
                 $actallow = $da;
              }
              Else If ($febattend == 29 && $weeklyholiday == 4 && $Totalattend = 25)
              {
                 $actallow = $da;
              }
              Else If ($febattend == 29 && $weeklyholiday == 5 && $Totalattend = 24)
              {
                 $actallow = $da;
              }
              Else
              {
                 $actallow = Round((((($da) / (26)) * $Totalattend)), 2);
              }
              If($Absent > 0  )
              {
                 $actallow = Round((((($da) - ($da) / (26)) * $Absent)), 2);
              }
          }
          }
          //end of calculate actual allowances

          ///calculate actual wage
          $m = 0;
   $m = $year % 4;


   If ($month == "January" || $month == "March" || $month == "May" || $month == "July" || $month == "August" || $month == "October" || $month == "December")
   {
      $k = 31;
   }
   ElseIf($month == "February" && $m == 0)
   {
      $k = 29;
   }

   ElseIf($month == "February" && $m != 0)
   {
       $k = 28;
   }
   ElseIf($month == "April" || $month == "June" || $month == "September" || $month == "November")
   {
      $k = 30;
   }

                            /////for weekly off and leave
                             $sql21=mysql_query("select * from db_monthlyattendance where ID='$id' and Month='$monthsql' and date1='$i' and status='PL' and Other_Status='W.O.' and Company='$company_name'");
                              while($row21=mysql_fetch_array($sql21))
                             {
                               $leave=$leave-1;
                             }

                              $sql21=mysql_query("select * from db_dailyattendance where ID='$id' and Today_Status='PL' and Other_Status='W.O.' and Month='$monthsql' and Today_Date='$i' and CompanyName='$company_name'");
                              while($row21=mysql_fetch_array($sql21))
                             {
                               $leave=$leave-1;
                             }

                                 $sql21=mysql_query("select * from db_monthlyattendance where ID='$id' and Month='$monthsql' and date1='$i' and status='VL' and Other_Status='W.O.' and Company='$company_name'");
                              while($row21=mysql_fetch_array($sql21))
                             {
                               $leave=$leave-1;
                             }

                              $sql21=mysql_query("select * from db_dailyattendance where ID='$id' and Today_Status='VL' and Other_Status='W.O.' and Month='$monthsql' and Today_Date='$i' and CompanyName='$company_name'");
                              while($row21=mysql_fetch_array($sql21))
                             {
                               $leave=$leave-1;
                             }




   $actwage = 0;
   $Totalattend = 0;
   $febattend = 0;
   $Totalattend = $Present + $holy + $leave;
   $febattend = $Present + $holy + $leave +$weeklyholiday + $Absent;

   $sql16=mysql_query("update db_monthlywage set leave1='$leave' where ID='$id' and CompanyName='$company_name' and Month='$monthsql'");

   If ($Absent > 26)
   {
      $actwage = 0;
      if(($month1>='09' && $year=='2019') || ($year>='2019'))
      {
        $aaa=0;
        $bbb=0;
        $ccc=0;
        $ddd=0;
        $eee=0;
        $fff=0;
        $ggg=0;
      }
      
   }
   Else If($MonthDate == "February")
   {

      If ($Absent >= 24)
      {
         $actwage = 0;
         if(($month1>='09' && $year=='2019') || ($year>='2019'))
        {
          $aaa=0;
          $bbb=0;
          $ccc=0;
          $ddd=0;
          $eee=0;
          $fff=0;
          $ggg=0;
        }
      }
   }

        If ($Totalattend == 0)
        {
           $actwage = 0;
           if(($month1>='09' && $year>='2019') || ($year>='2019'))
           {
              $aaa=0;
              $bbb=0;
              $ccc=0;
              $ddd=0;
              $eee=0;
              $fff=0;
              $ggg=0;
           }
        }
        Else If (($Totalattend >= 26 || $Totalattend == 27) && ($weeklyholiday == 4 || $weeklyholiday == 5))
        {
           $actwage = $basic + $da;

        }
        Else If (($Totalattend == 25 && ($weeklyholiday == 4 || $weeklyholiday == 5)) && $Absent == 0)
        {
           $actwage = $basic + $da;

        }
        /*Else If (($febattend == 28 && ($weeklyholiday == 4 || $weeklyholiday == 5)) && $Totalattend == 24)
        {
           $actwage = $basic + $da;
        }*/
         Else If (($febattend == 28 && ($weeklyholiday == 4 )) && $Totalattend == 24)
        {
           $actwage = $basic + $da;

        }
        Else If (($febattend == 29 && ($weeklyholiday == 4 || $weeklyholiday == 5)) && $Totalattend == 25)
        {
           $actwage = $basic + $da;
        }
        Else If (($febattend == 29 && ($weeklyholiday == 4 || $weeklyholiday == 5)) && $Totalattend == 24)
        {
           $actwage = $basic + $da;
        }
        Else
        {


          ////////////////////changed///////////////////
          //////////22-10-2024/////////
           $actwage = (($basic + $da) /  $Totalattend) * $Totalattend;
           // echo $actwage."<!!!!>";
          
           /*echo "!0! $aaa --- $id\n";
           $aaa=($aaa / 26) * $Totalattend;
           echo "!1! $aaa --- $id\n";
           $bbb=($bbb / 26) * $Totalattend;
           $ccc=($ccc / 26) * $Totalattend;
           $ddd=($ddd / 26) * $Totalattend;
           $eee=($eee / 26) * $Totalattend;
           $fff=($fff / 26) * $Totalattend;
           $ggg=($ggg / 26) * $Totalattend;*/
        }

        If($Present == 25 && $k == 30 && ($weeklyholiday == 4 || $weeklyholiday == 5))
        {
          $actwage = $basic + $da;

          
        }
        If ($Absent > 0)
        {
           If($k == 31 && ($weeklyholiday == 4 || $weeklyholiday == 5))
           {
			   /*if($weeklyholiday==5)
			   {
					$actdaysworking=26;
			   }
			   else
			   {	
					$actdaysworking=27;
			   }*/
			   $actdaysworking=26;
             //$actwage = ((($basic + $da) - (($basic + $da) / (26))) * $Absent);
              $actwage = ($basic + $da) - (($basic + $da) / ($actdaysworking) * $Absent);  


              if(($month1>='09' && $year>='2019') || ($year>='2019'))
              {
                $aaa=$aaa - (($aaa / $actdaysworking) * $Absent);
                $bbb=$bbb - (($bbb / $actdaysworking) * $Absent);
                $ccc=$ccc - (($ccc / $actdaysworking) * $Absent);
                $ddd=$ddd - (($ddd / $actdaysworking) * $Absent);
                $eee=$eee - (($eee / $actdaysworking) * $Absent);
                $fff=$fff - (($fff / $actdaysworking) * $Absent);
                $ggg=$ggg - (($ggg / $actdaysworking) * $Absent);
              }
              else if (($month1>='12' && $year>='2021') || ($year>='2021')) 
              {
                $aaa=$aaa - round((($aaa / $actdaysworking) * $Absent),2);
                $bbb=$bbb - round((($bbb / $actdaysworking) * $Absent),2);
                $ccc=$ccc - round((($ccc / $actdaysworking) * $Absent),2);
                $ddd=$ddd - round((($ddd / $actdaysworking) * $Absent),2);
                $eee=$eee - round((($eee / $actdaysworking) * $Absent),2);
                $fff=$fff - round((($fff / $actdaysworking) * $Absent),2);
                $ggg=$ggg - round((($ggg / $actdaysworking) * $Absent),2);
              }
           }


           Else If($k == 30 && ($weeklyholiday == 4 || $weeklyholiday == 5))
           {
			   /*if($weeklyholiday==5)
			   {
					$actdaysworking=25;
			   }
			   else
			   {	
					$actdaysworking=26;
			   }*/
			   $actdaysworking=26;
            $actwage = ($basic + $da) - (($basic + $da) / ($actdaysworking) * $Absent);

            if(($month1>='09' && $year>='2019') || ($year>='2019'))
            {
              $aaa=$aaa - (($aaa / $actdaysworking) * $Absent);
              $bbb=$bbb - (($bbb / $actdaysworking) * $Absent);
              $ccc=$ccc - (($ccc / $actdaysworking) * $Absent);
              $ddd=$ddd - (($ddd / $actdaysworking) * $Absent);
              $eee=$eee - (($eee / $actdaysworking) * $Absent);
              $fff=$fff - (($fff / $actdaysworking) * $Absent);
              $ggg=$ggg - (($ggg / $actdaysworking) * $Absent);
            }
           }

           Else If ($k == 29 && ($weeklyholiday == 4 || $weeklyholiday == 5))
           {
              If($Absent>=25)
              {
                $actwage =0;
              }
              else
              {
                 $actwage = ($basic + $da) - (($basic + $da) / (26) * $Absent);

                  if(($month1>='09' && $year>='2019') || ($year>='2019'))
                  {
                    $aaa=$aaa - (($aaa / 26) * $Absent);
                    $bbb=$bbb - (($bbb / 26) * $Absent);
                    $ccc=$ccc - (($ccc / 26) * $Absent);
                    $ddd=$ddd - (($ddd / 26) * $Absent);
                    $eee=$eee - (($eee / 26) * $Absent);
                    $fff=$fff - (($fff / 26) * $Absent);
                    $ggg=$ggg - (($ggg / 26) * $Absent);
                  }
              }

           }
           Else If ($k == 28 && ($weeklyholiday == 4))
           {
              If($Absent>=24)
              {
                $actwage =0;
              }
              else
              {
                 $actwage = ($basic + $da) - (($basic + $da) / (26) * $Absent);
                  if(($month1>='09' && $year>='2019') || ($year>='2019'))
                  {
                    $aaa=$aaa - (($aaa / 26) * $Absent);
                    $bbb=$bbb - (($bbb / 26) * $Absent);
                    $ccc=$ccc - (($ccc / 26) * $Absent);
                    $ddd=$ddd - (($ddd / 26) * $Absent);
                    $eee=$eee - (($eee / 26) * $Absent);
                    $fff=$fff - (($fff / 26) * $Absent);
                    $ggg=$ggg - (($ggg / 26) * $Absent);
                  }
              }

           }


        }

        $actwage = Round($actwage);
        $tempda=0;
        if ($actwage<=0)
        {
          $tempda=$da;
          $actwage=0;
          $da=0;
          $actallow=0;
        }
      



$sql122 = mysql_query("
    SELECT * 
    FROM monthlychildattend 
    WHERE CompanyName = '$company_name' 
      AND ID          = '$id' 
      AND Month       = '$monthsql'
");

$num11 = mysql_num_rows($sql122);

if ($num11 > 0) {
    while ($row122 = mysql_fetch_array($sql122)) {


$a_count = 0; 
$pl12_count = 0; 
$vl12_count = 0; 


        // Loop through days in the month
        for ($j = 1; $j <= $num_of_days; $j++) 
        { 
            $val = strtoupper(trim($row122['D' . $j])); 

    
if ($val == "A") {
        $a_count++;
    }

     if ($val == "P/2") {
    $pl12_count += 0.5; // adds 0.5
}
    if ($val == "V/2") {
    $vl12_count += 0.5; // adds 0.5
}

}


 $Newallowance=$basic+$da+$hra+$Medical_Allowance1+$tempOther_Allowance;
                   $Absentnew=$a_count+$pl12_count+$vl12_count;


 //echo $a_count."<##>".$total_attendance."<br>";
 //echo $Absent."<##>".$total_attendance."<##>".$Newallowance."<##>".$id."<br>";
        if($Absentnew!='0')
       {

        

 $Newallowance=$basic+$da+$hra+$Medical_Allowance1+$tempOther_Allowance;

        
                  $Absentnew=$a_count+$pl12_count+$vl12_count;


        
          $LWA_deduct=$Newallowance/$total_attendance*$Absentnew;

          $Newallowance1=$Newallowance-$LWA_deduct;
         

       
       
      $Basic=((($Newallowance1*60)/100)-$da);


                $Basic = Round($Basic);

       }
       else
       {
        $Basic=$basic;

         $Basic = Round($Basic);

         $Newallowance1=$Newallowance;

       }

     // echo $Newallowance1."<br>";


        ///end of calculate actual wage
        $Total_Allowances=$aaa + $bbb + $ccc + $ddd + $eee + $fff + $ggg;

        //Calculate OT amount
        $OT_Hours = 0;
        $OT_Amount = 0;
        $sql17=mysql_query("select sum(OTWorkedHrs) as OT_Hours from db_monthlywage where ID='$id' and BranchName='$BranchName' and CompanyName='$company_name' and month1='$monthsql'");
        $row17=mysql_fetch_array($sql17);
        $OT_Hours=$row17['OT_Hours'];
        $sql18=mysql_query("select OverTime from db_companystandards where CompanyName='$company_name' and Branch='$BranchName' and fdate <= '$uyear' and tdate >= '$uyear' ");
        $num18=mysql_num_rows($sql18);
        if($num18 > 0)
        {
        $row18=mysql_fetch_array($sql18);
        $OverTime=$row18['OverTime'];
        // added Other_Allowance to OT calculation if branch is belgaum
        if($BranchName=='BELGAUM')
        {
          if($tempOther_Allowance=='')
          {
            $tempOther_Allowance=0;
          }
               $PerDaySalary = ($Basic + $da + $tempOther_Allowance) / 26;
        }
        else
        {
               $PerDaySalary = ($Basic + $da) / 26;
        }

       $PerHourSalary = $PerDaySalary / 8;
       $OT_Amount = $OT_Hours * $PerHourSalary * $OverTime;
       $OT_Amount = Round($OT_Amount);
        }
        // end of  Calculate OT amount

        //calculate LT single amount
       $LT_SingleHours = 0;
       $LT_SingleAmount = 0;
       $PerDaySalary = 0;
       $PerHourSalary = 0;
       $sql19=mysql_query("select sum(LTSingleHrs) as LTSingleHrs from db_monthlywage where ID='$id' and BranchName='$BranchName' and CompanyName='$company_name' and month1='$monthsql'");
        $row19=mysql_fetch_array($sql19);
        $LT_SingleHours=$row19['LTSingleHrs'];
       $sql20=mysql_query("select LateHours from db_companystandards where CompanyName='$company_name' and Branch='$BranchName' and fdate <= '$uyear' and tdate >= '$uyear'");
        $num20=mysql_num_rows($sql20);
        if($num20 > 0)
        {
        $row20=mysql_fetch_array($sql20);
        $OverTime=$row20['OverTime'];

        $X = 0;
        $X = substr(strrchr($LTSingleHrs, '.'), 1);

        if($X > 0)
        {
          if($X == 25)
          {
            $LT_SingleHours = (Int)$LTSingleHrs / 2;
          }
          elseif($X == 50)
          {
            $LT_SingleHours = $LTSingleHrs / 2;
          }
          elseif($X == 75)
          {
             $LT_SingleHours = ($LTSingleHrs - 0.25) / 2;
          }
          else
          {
            $LT_SingleHours = ($LTSingleHrs) / 2;
          }
        }
        else
        {
          $LT_SingleHours = ($LTSingleHrs) / 2;
        }


   $PerDaySalary = ($Basic + $da) / 26;
   $PerHourSalary = $PerDaySalary / 8;
   $LT_SingleAmount = $LT_SingleHours * $PerHourSalary * $OverTime;

   $LT_SingleAmount = Round($LT_SingleAmount);

        }
        //end of calculate LT single amount

        //calculate LT double amount
         $LT_DoubleHours = 0;
        $LT_DoubleAmount = 0;
        $PerDaySalary = 0;
        $PerHourSalary = 0;
        $sql21=mysql_query("select sum(LTDoubleHrs) as LTDoubleHrs from db_monthlywage where ID='$id' and BranchName='$BranchName' and CompanyName='$company_name' and month1='$monthsql'");
        $row21=mysql_fetch_array($sql21);
        $LT_DoubleHours=$row21['LTDoubleHrs'];

       $sql22=mysql_query("select LateHours from db_companystandards where CompanyName='$company_name' and  Branch='$BranchName' and fdate <= '$uyear' and tdate >= '$uyear'");
        $num22=mysql_num_rows($sql22);
        if($num22 > 0)
        {
        $row22=mysql_fetch_array($sql22);
        $LateHours=$row22['LateHours'];
        // added Other_Allowance to LT calculation if branch is belgaum
        if($BranchName=='BELGAUM' && $monthsql>='11/2021'){
          if($tempOther_Allowance==''){
            $tempOther_Allowance=0;
          }
               $PerDaySalary = ($Basic + $da + $tempOther_Allowance) / 26;
        }
        else{
               $PerDaySalary = ($Basic + $da) / 26;
        }

        $PerHourSalary = $PerDaySalary / 8;
        $LT_DoubleAmount = $LT_DoubleHours * $PerHourSalary * $LateHours;
        $LT_DoubleAmount = Round($LT_DoubleAmount);
        }
        //end of calculate LT double amount

        //calculate gross amount
        $GrossAmount = 0;

        $GrossAmount = $actwage + $Arrears + $OT_Amount - $LT_DoubleAmount - $LT_SingleAmount + $Total_Allowances;

        $GrossAmount = Round($GrossAmount);



       
        //end of calculate gross amount


       $Provident_Fund = 0;
                $Esii = 0;
                $PTax = 0;

                // echo $actwage."<br>";
        if($num3 > 0)
        {
         //echo $Basic."<br>";
             if($STATUS=="PMT")
             {
               $Provident_Fund = 0;
               $edliamt=0;
               if($PFExempt==0)
               {
                //Calculation_PFund
               // echo $Basic;
                 $Provident_Fund = 0;
                // if($id!=3713) //MOHAMADHUSEN G MULLA id PF=0.
                // {
                     $sql23=mysql_query("select * from db_companystandards where Branch='$BranchName' and CompanyName='$company_name' and fdate <= '$uyear' and tdate >= '$uyear'");


                    

                   
                    $num23=mysql_num_rows($sql23);
                    if($num23 > 0)
                    {
                        while($row23=mysql_fetch_array($sql23))
                        {
                            $slab=$row23['PF_Slab'];
                           // echo $slab;
                            $PF=$row23['PF'];

                            $sal = $Basic + $da;//not using because calculation wrong
  if($emp_tmp_pmt=='Payable Salary')
{
 // echo $Newallowance1."<$$>".$id."<br>"
                       if ($Newallowance1 > $slab) 
                       {
    $Provident_Fund = $slab * ($PF / 100);
   // echo $Provident_Fund."<br>".$id;
} elseif ($Newallowance1 < $slab) 
{
    $Provident_Fund = Round((($Newallowance1) * $PF) / 100);
} else {
    $Provident_Fund = Round(($Newallowance1 * $PF) / 100);
}
}

if($emp_tmp_pmt=='Basic DA')
{
        if($sal > $slab) 
{
    $Provident_Fund = $slab * ($PF / 100);
} elseif ($sal < $slab) 
{
    $Provident_Fund = Round((($sal) * $PF) / 100);
} else {
    $Provident_Fund = Round(($sal * $PF) / 100);
}
}
                  }

                    }
                //}end of id!=3713
                    // edli calc
                     $sqledli=mysql_query("select * from db_companystandards where Branch='$BranchName' and CompanyName='$company_name' and fdate <= '$uyear' and tdate >= '$uyear'");
                     while($sqledlirow=mysql_fetch_array($sqledli))
                     {
                     	$edli_per=$sqledlirow['EDLI_AC'];
                     	$edli_slab=$sqledlirow['edli'];
                     	$sal2=$actwage;
                     	if($sal2>0)
                     	{
                     		if($sal2 >= $edli_slab)
	                     	{
	                     		$edliamt=($edli_slab*$edli_per)/100;
	                     	}
	                     	else
	                     	{
	                     		$edliamt=($sal2*$edli_per)/100;
	                     	}
                     	}
                     	else
                     	{
                     		$edliamt=0;
                     	}
                     }
                     //for elegant edliamt is 0
                      if($company_name=='ELEGANT OFFSET PRINTERS PVT.LTD.')
                     {
                      $edliamt=0;
                     }

                     //edli end
               }
                $Provident_Fund = Round($Provident_Fund);
                //end of Calculation_PFund

                //calculation of esi
                    $kk = 0;
                    $Esii = 0;
                    $flg = 0;
		            $EsiAmt=0;
  		            $EsAmt=0;


                   $sql24=mysql_query("select ESI_Exemption,Allow_ESI_aft_slab from db_employeemaster where ID='$id' and BranchName='$BranchName' and CompanyName='$company_name'");

                   $num24=mysql_num_rows($sql24);
                   if($num24 > 0)
                   {
                    $row24=mysql_fetch_array($sql24);
                    $kk=$row24['ESI_Exemption'];
                    $Allow_ESI_aft_slab=$row24['Allow_ESI_aft_slab'];
                    if($Allow_ESI_aft_slab==1)
                    {
                      $kk=0;
                    }
                    $X=$monthsql;
                    if($flg == 0)
                    {
                             if($kk==0 && $X > "03/".$year)
                             {

                               $sql25=mysql_query("select * from db_companystandards where Branch='$BranchName' and CompanyName='$company_name' and fdate <= '$uyear' and tdate >= '$uyear'");

                               $num25=mysql_num_rows($sql25);
                               if($num25 > 0)
                               {
                                 $row25=mysql_fetch_array($sql25);
                                 $slab=$row25['ESI_Slab'];
                                 $ESI=$row25['ESI'];
                                 $b=$OT_Amount - $LT_DoubleAmount - $LT_SingleAmount;
                                 if($b >= 0)     /*added = (equals) sign here */
                                 {
                                 // echo $Newallowance1."<br";
                                   $sal = $Basic + $Arrears + $b + $Total_Allowances;
                                   //Askarali
                                       $mnth1=date('m',strtotime($month));
                                       if($mnth1 > 01 && $year>=2015)  //Dont wants to change before jan/2015
                                       {
                                            $Esii = ceil($ESI * ($Newallowance1 / 100));

                                       }
                                       else
                                       {
                                             $Esii = Round($ESI * ($Newallowance1 / 100));
                                       }

                                    //**********
                                   $EsiAmt=$Esii;
                                      //call esi
                                        If($monthsql >= "01/2005")
                                        {
                                        $EsAmt = 0;
                                        $DotValue = 0;
                                         $EsAmt = substr(strrchr($EsiAmt, '.'), 1);

                                        If($EsAmt >= "05" )
                                        {
                                           If($EsAmt != "")
                                           {
                                              $EsAmt =  current(explode(".", $EsAmt));
                                              $EsiAmt = Round($EsAmt, 0) + 1;
                                           }
                                        }

                                        }
                                         $Cal_Esi = $EsiAmt;
                                      //enf of call esi
                                            $Esii =$Cal_Esi;

                                }
                                else
                                {	
					
					
                                     $sal = $Basic + $Arrears + $b + $Total_Allowances;
                                     $Esii = Round($ESI * ($Newallowance1 / 100));
				                     $Cal_Esi=$Esii;
                                     $Esii = $Cal_Esi;
                                 }

                               }

                             }
                    }   //flag=0;

                    //if(($kk == 0 &&  $esi >= 0) && $monthsql < "04/".$year)
                    if($kk == 0 && $monthsql < "04/".$year)
                    {

                             $sql26=mysql_query("select * from db_companystandards where Branch='$BranchName' and CompanyName='$company_name' and fdate <= '$uyear' and tdate >= '$uyear'");
                             $num26=mysql_num_rows($sql26);
                             $row26=mysql_fetch_array($sql26);

                             $ESI=$row26['ESI'];

                              $b=$OT_Amount - $LT_DoubleAmount - $LT_SingleAmount;
                              if ($b>0)
                              {
                                  $slab=$row26['ESI_Slab'];
                                    $sal = $actwage + $Arrears + $b + $Total_Allowances;
                                      //Askarali
                                       $mnth1=date('m',strtotime($month));
                                       if($mnth1 > 01 && $year>=2015)  //Dont wants to change before jan/2015
                                       {
                                            $Esii = ceil($ESI * ($Newallowance1 / 100));

                                       }
                                       else
                                       {
                                             $Esii = Round($ESI * ($Newallowance1 / 100));
                                       }

                                    //**********
                                     $EsiAmt=$Esii;
                                    //call esi
                                                If($monthsql >= "01/2005")
                                                {
                                                $EsAmt = 0;
                                                $DotValue = 0;
                                                 $EsAmt = substr(strrchr($EsiAmt, '.'), 1);

                                                If($EsAmt >= "05" )
                                                {
                                                   If($EsAmt != "")
                                                   {
                                                      $EsAmt =  current(explode(".", $EsAmt));
                                                      $EsiAmt = Round($EsAmt, 0) + 1;
                                                   }
                                                }
                                                }
                                                 $Cal_Esi = $EsiAmt;
                                                 $Esii=$Cal_Esi;
                                              //enf of call esi


                              }
                              else
                              {
                                    $slab=$row26['ESI_Slab'];
                                    $sal = $actwage + $Arrears + $b + $Total_Allowances;
                                    //Askarali
                                       $mnth1=date('m',strtotime($month));
                                       if($mnth1 > 01 && $year>=2015)  //Dont wants to change before jan/2015
                                       {
                                            $Esii = ceil($ESI * ($Newallowance1 / 100));

                                       }
                                       else
                                       {
                                             $Esii = Round($ESI * ($Newallowance1 / 100));
                                       }

                                    //**********



                                    $EsiAmt=$Esii;

                                     //call esi
                                                If($monthsql >= "01/2005")
                                                {
                                                $EsAmt = 0;
                                                $DotValue = 0;
                                                 $EsAmt = substr(strrchr($EsiAmt, '.'), 1);

                                                If($EsAmt >= "05" )
                                                {
                                                   If($EsAmt != "")
                                                   {
                                                      $EsAmt =  current(explode(".", $EsAmt));
                                                      $EsiAmt = Round($EsAmt, 0) + 1;
                                                   }
                                                }
                                                }
                                                 $Cal_Esi = $EsiAmt;
                                                 $Esii=$Cal_Esi;

                                              //enf of call esi
                              }
                              $flg=1;
                    }
                   }
                //end of calculation of esi
                 ////18 feb 2019 calculation
                 $salesi1=$Basic+$da+$Total_Allowances;

                 if($Newallowance1>21000 && $Allow_ESI_aft_slab!=1)
                 {
                    $Esii=0;
                 }
                 ////18 feb 2019 calculation
              //} calculation of professional tax

                          $PTax = 0;
                        //  echo "SELECT * FROM DB_MONTH where CompanyName='$company_name' order by sno desc<br/>";
                $sql27=mysql_query("SELECT * FROM db_month where CompanyName='$company_name' order by sno desc");
                    $num27=mysql_num_rows($sql27);

                   if($num27 > 0)
                   {
                         while($row27=mysql_fetch_array($sql27))
                         {
                         $MonthName=$row27['MonthName'];
                          if($MonthName == $month)
                          {
                            
                           $sql28=mysql_query("select * from db_proftaxmaster WHERE BranchName='$BranchName'");
                          
                           $num28=mysql_num_rows($sql28);

                           if($num28>0)
                           {
                              while($row28=mysql_fetch_array($sql28))
                              {
                                $sal = $Newallowance1;
                                $Slabfrom=$row28['Slabfrom'];
                                $Slabto=$row28['Slabto'];
                                $Amount=$row28['Amount'];

                                if($sal >= $Slabfrom && $sal <= $Slabto)
                                {
                                  $PTax = $Amount;


                                }
                                if($sal > $Slabfrom && $Slabto == 0)
                                {
                                  $PTax = $Amount;

                                }

                              }
                           }
                           else
                           {
                             //echo  "select ProfTax from db_monthlywage where ID='$id' and CompanyName='$company_name' AND MONTH1='$monthsql'<br/>";
                               $sql29=mysql_query("select ProfTax from db_monthlywage where ID='$id' and CompanyName='$company_name' AND MONTH1='$monthsql' and BranchName='$BranchName'");
                               $num29=mysql_num_rows($sql29);
                               if($num29 > 0)
                               {
                                $row29=mysql_fetch_array($sql29);
                                $ProfTax=$row29['ProfTax'];
                                 $PTax = $ProfTax;
                               }

                           }
                          }
                       }

                     }
                //end calculation of professional tax
             }


         //echo $Basic."<br>";
          
        }


 $sql262=mysql_query("select * from db_dec_monthdeduction ");
 $row262=mysql_fetch_array($sql262);
 //$dec_month_deduction=$row262['ded_amt'];
 $ded_month=$row262['ded_month'];

        $year = $_SESSION['YEAR'];

$decmonth = $ded_month . "/" . $year;



if($monthsql == $decmonth) 
{
    $dec_month_deduction = $ded_dec;
} else 
{
    $dec_month_deduction = 0;
}




          $totdeduct = $Provident_Fund + $Esii + $PTax + $Adv_Deduction + $Other_Deduction + $LIC_Deduction + $TDS_Deduction;

            $netpay = 0;
            $netpay = $GrossAmount - $totdeduct;

        //end of calculation totaldeduction

         //update calculated wage
         $TotalAddition=0;
         $TotalAddition=$aaa + $bbb + $ccc + $ddd + $eee + $fff + $ggg;
         //echo "select paymentadjust from db_monthlywage where id='$id' and month1='$monthsql'";
         $sql30=mysql_query("select paymentadjust from db_monthlywage where id='$id' and month1='$monthsql'");
         $num30=mysql_num_rows($sql30);
         if($num30 > 0)
         {
          $row30=mysql_fetch_array($sql30);
          $nAdjustPayment=$row30['paymentadjust'];
         }
         else
         {
          $nAdjustPayment=0;
         }
         $totdeduct=$totdeduct + $nAdjustPayment;
         $Basic=round($Basic);
         //echo $id."<br>";
//echo "update db_monthlywage set Ded_Other='$Other_Deduction',ded_lic='$LIC_Deduction', Ded_TDS='$TDS_Deduction',Ded_RDAmount='$RD_Amount',BASIC='$basic',DA='$da',AdvOpeningBalance='$AdvOpeningBalance',Ded_Advance='$Adv_Deduction',PF='$Provident_Fund',MonthlyWage='$actwage',ESI='$Esii',ProfTax='$PTax',OTAmount='$OT_Amount', LTDoubleAmt='$LT_DoubleAmount',LTSingleAmt='$LT_SingleAmount',GrossAmt='$GrossAmount',TotalDeductions='$totdeduct', NetPayment='$netpay',Add_AttenAllowance='$aaa',Add_ProdAllowance='$bbb',Add_ConvAllowance='$ccc',Add_SpAllowance='$ddd' ,Add_TeaAllowance='$eee',Add_MedAllowance='$fff',Add_OtherAllowance='$ggg' where id='$id'  and CompanyName='$company_name' and month1='$monthsql'";
       //echo "dedother".$Other_Deduction;

       //echo "update db_monthlywage set Ded_Other='$Other_Deduction',Ded_LIC='$LIC_Deduction',Ded_TDS='$TDS_Deduction',Ded_RDAmount='$RD_Amount',Basic='$basic',da='$da',AdvOpeningBalance='$AdvOpeningBalance',Ded_Advance='$Adv_Deduction',pf='$Provident_Fund',MonthlyWage='$actwage',esi='$Esii',ProfTax='$PTax',OTAmount='$OT_Amount', LTDoubleAmt='$LT_DoubleAmount',LTSingleAmt='$LT_SingleAmount',GrossAmt='$GrossAmount',TotalDeductions='$totdeduct', NetPayment='$netpay',Add_AttenAllowance='$aaa',Add_ProdAllowance='$bbb',Add_ConvAllowance='$ccc',Add_SpAllowance='$ddd',Add_TeaAllowance='$eee',Add_MedAllowance='$fff',Add_OtherAllowance='$ggg' where id='$id' and CompanyName='$company_name' and month1='$monthsql'<br/>";
        if($da==0 && $tempda!=0 && $tempda!='')
        {
          $da=$tempda;
        }
        $sql31=mysql_query("update db_monthlywage set Ded_Other='$Other_Deduction',Ded_LIC='$LIC_Deduction',Ded_TDS='$TDS_Deduction',Ded_RDAmount='$RD_Amount',Basic='$Basic',da='$da',AdvOpeningBalance='$AdvOpeningBalance',Ded_Advance='$Adv_Deduction',pf='$Provident_Fund',MonthlyWage='$actwage',esi='$Esii',ProfTax='$PTax',OTAmount='$OT_Amount', LTDoubleAmt='$LT_DoubleAmount',LTSingleAmt='$LT_SingleAmount',GrossAmt='$GrossAmount',TotalDeductions='$totdeduct', NetPayment='$netpay',Add_AttenAllowance='$aaa',Add_ProdAllowance='$bbb',Add_ConvAllowance='$ccc',Add_SpAllowance='$ddd',Add_TeaAllowance='$eee',Add_MedAllowance='$fff',Add_OtherAllowance='$ggg',edli_amt='$edliamt',ded_dec='$dec_month_deduction' where id='$id' and CompanyName='$company_name' and month1='$monthsql'");

   

         //end of update calculated wage
         }//end of while of monthly wage

 } //end of while of branch
 } //end of number of rows of branch
  
      }}
  if($sql31)
  {
   echo "Updated Successfully.";
  }
  else
  {
     //echo "update db_monthlywage set Ded_Other='$Other_Deduction',Ded_LIC='$LIC_Deduction',Ded_TDS='$TDS_Deduction',Ded_RDAmount='$RD_Amount',Basic='$basic',da='$da',AdvOpeningBalance='$AdvOpeningBalance',Ded_Advance='$Adv_Deduction',pf='$Provident_Fund',MonthlyWage='$actwage',esi='$Esii',ProfTax='$PTax',OTAmount='$OT_Amount', LTDoubleAmt='$LT_DoubleAmount',LTSingleAmt='$LT_SingleAmount',GrossAmt='$GrossAmount',TotalDeductions='$totdeduct', NetPayment='$netpay',Add_AttenAllowance='$aaa',Add_ProdAllowance='$bbb',Add_ConvAllowance='$ccc',Add_SpAllowance='$ddd',Add_TeaAllowance='$eee',Add_MedAllowance='$fff',Add_OtherAllowance='$ggg' where id='$id' and CompanyName='$company_name' and month1='$monthsql'";
   echo "Could not Update.";
  }
 }

?>