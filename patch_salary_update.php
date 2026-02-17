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
     include('paging.php');

     ?>
       <table>
     <?php

     $query=mysql_query("select id,name from db_employeemaster ");
     $num1=mysql_num_rows($query);
      if($num1 > 0)
      {
        while($row1=mysql_fetch_array($query))
        {
          $id=$row1['id'];
          $name=$row1['name'];

          echo "<tr><td>$id </td><td> $name</td></tr>";

        }
      }

      ?>
       </table>
     <?php


?>