<?php
// changed by Samarth S S on 2021-11-02
// save actual bonus in new table `actbonus` (has log)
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
        if($user=='PMT')
         {
            $payrollyear="payroll".$year;
         }
         else
         {
            $payrollyear="payroll".$year."_tmp";
         }
       
      $rowcnt=$_REQUEST['rowcnt'];
      // echo "-".$rowcnt; 
     
        $delsql=mysql_query("truncate actbonus");
           for($i=1;$i<=$rowcnt;$i++)
           {
              $eid=$_REQUEST['eid_'.$i];
              $bonus=$_REQUEST['bonus_'.$i];
              $sal=$_REQUEST['sal_'.$i];
              $nodays=$_REQUEST['nodays_'.$i];
              $actual_bonus=$_REQUEST['actual_bonus_'.$i];
              $remark=$_REQUEST['remark_'.$i];
              if($actual_bonus!=''){
              // echo("<br>INSERT INTO $payrollyear.actbonus(id,TotalSalary,BonusAmount,WorkDays,ActBonusAmount)  VALUES('$eid','$sal','$bonus','$nodays','$actual_bonus')");
              $sql1=mysql_query("INSERT INTO $payrollyear.actbonus(id,TotalSalary,BonusAmount,WorkDays,ActBonusAmount,remark)  VALUES('$eid','$sal','$bonus','$nodays','$actual_bonus','$remark')");
              $sql2=mysql_query("INSERT INTO $payrollyear.actbonus_log(id,TotalSalary,BonusAmount,WorkDays,ActBonusAmount,remark)  VALUES('$eid','$sal','$bonus','$nodays','$actual_bonus','$remark')");
              // echo "<br>".mysql_error();
              }
            }
            if($sql1)
            {
                ?>
                <script>
                    alert("Actual bonus amount is inserted successfully");
                    window.close();
                </script>
                <?
            }
            else
            {
            ?>
            <script>
                    alert("Actual bonus amount is not inserted ");
                    window.close();
                </script>
                <?
          }
      
      
     ?>