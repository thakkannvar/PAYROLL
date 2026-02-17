<?php
    if(!isset($_SESSION))
    {
        session_start();
        //ob_start();
    }
    $company_name=$_SESSION['COMPANY_NAME'];
    $month=$_SESSION['MONTH'];
    $year=$_SESSION['YEAR'];
    $user = $_SESSION["status"];

    $date2 = strtotime ($month);
    $month_in_num=$date2;
    $month_in_num=date("m", $month_in_num);

    $monthsql=$month_in_num."/".$year;

    $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

    include('dbconnection.php');
    $oper=$_REQUEST['oper'];




if($oper=="savedetails")
    {
       
        $timein1=$_REQUEST['timein1'];
        $timeout1=$_REQUEST['timeout1'];
        $todaydate=$_REQUEST['todaydate'];
        $todaydate=date('Y-m-d',strtotime($todaydate));
      

        $work=$_REQUEST['work'];
        $employee=$_REQUEST['employee'];
        $totalhours=$_REQUEST['totalhours'];

         $sql11=mysql_query("select max(id) as mid from db_outpass");
            $row=mysql_fetch_array($sql11);
            $mid=$row['mid']+1;


          $sql12=mysql_query("insert into db_outpass(id,emp_id,intime,outtime,totalhours,work,date) values ('$mid','$employee','$timein1','$timeout1','$totalhours','$work','$todaydate')");



          if($sql12)
            {
              echo '1';
            }
            else
            {
              echo '0';  
            }
    }

?>