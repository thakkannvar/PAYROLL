<?php
   	    if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];

        $month=$_SESSION['MONTH'];
       // echo  $month;
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ('01-'.$month.'-'.$year);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        //$num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
        $num_of_days =date('t',strtotime('01-'.$month.'-'.$year));
        $monthsql=$month_in_num."/".$year;
        // echo $monthsql;
        $datesql=$year."-".$month_in_num."-"."01";

     include('dbconnection.php');
     //include('paging.php');

     ?>
       <table>
     <?php

     $sql11=mysql_query("select * from db_advanceregister where companyname='$company_name'");
      $num11=mysql_num_rows($sql11);

        if($num11)
        {
           while ($row11=mysql_fetch_array($sql11))
           {
               $id=$row11['id'];
           // $sql12=mysql_query("update db_advanceregister set OpeningBalance=OpeningBalance-deduction where companyname='$company_name' and id='$id'");
            echo("<br>update db_advanceregister set OpeningBalance=OpeningBalance-deduction where companyname='$company_name' and id='$id';");
           }
        }

      ?>
