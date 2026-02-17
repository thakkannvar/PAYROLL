<?php
set_time_limit(0);
if(!isset($_SESSION))
{
    session_start();
    //ob_start();
}
$company_name=$_SESSION['COMPANY_NAME'];
$month=$_SESSION['MONTH'];
//$year=$_SESSION['YEAR'];
 $month=$_SESSION['MONTH'];
    $year=$_SESSION['YEAR'];
    $user = $_SESSION["status"];

include('dbconnection.php');
//******Askarali 08-Jan-2015
//Wants to Check All records and Update.
//echo"select id,AdjWork from db_adjustmentwork where adjl is null and AdjWork>='$year-01-01'";

mysql_query("DELETE  FROM db_adjustmentwork where AdjWork>='$year-01-01'");

mysql_query("DELETE FROM db_dailyattendance where id not in (select id from db_employeemaster)");


/*$sql1=mysql_query("select id,AdjWork from db_adjustmentwork where adjl is null and AdjWork>='$year-01-01'");
$rows=mysql_num_rows($sql1);
if($rows>1)
{
  while($res1=mysql_fetch_array($sql1))
  {


    $date2 = strtotime ($month);


            $id=$res1['id'];
            $AdjWork=$res1['AdjWork'];
             $day=intval(date('d',strtotime($AdjWork)));
           $month_in_num=$AdjWork;
            $month_in_num=substr($month_in_num,5,2);

            $monthyear=$month_in_num."/".$year;


            //echo"select * from db_dailyattendance where id='$id' and today_date='$day' and month='$monthyear' and totalworking>0";
             $sql2=mysql_query("select * from db_dailyattendance where id='$id' and today_date='$day' and month='$monthyear' and totalworking>0  AND Today_Status='AdjW.'");
            $rows2=mysql_num_rows($sql2);
            if($rows2<=0)
            {
                    if($id==1016)
                    {
                      echo"$rows2";
                    }

                  mysql_query("delete from db_adjustmentwork where id='$id' and AdjWork='$AdjWork'");

            }

  }//END OF while($res1=mysql_fetch_array($sql1))
  echo "success";
}
else
{
  echo "No Records Found To Update";
}*/
   $i=0;
//echo"SELECT * FROM db_dailyattendance WHERE today_status LIKE 'AdjW%' and Month like '%$year'";
$sql2=mysql_query("SELECT * FROM db_dailyattendance WHERE today_status LIKE 'AdjW%' and Month like '%$year' order by month,today_date");
$rows2=mysql_num_rows($sql2);
if($rows2>1)
{
  while($res2=mysql_fetch_array($sql2))
  {         $i++;
           $id=$res2['ID'];
           $day=$res2['Today_Date'];
           $month_in_num=substr($res2['Month'],0,2);
           $year_in_num=substr($res2['Month'],3,4);
          // echo"$month_in_num";
           if(strlen($day)<2)
           {
             $day="0".$day;
           }

           $date1=$year_in_num."-".$month_in_num."-".$day;

           //echo"$date1------";

           $date1=date('Y-m-d',strtotime($date1));
            //echo"$date1";
            mysql_query("Insert into db_adjustmentwork(sno,id,adjwork)values('$i','$id','$date1')");
  }//END OF while($res1=mysql_fetch_array($sql1))
  echo "success";
}
else
{
  echo "No Records Found To Update";
}

$sql2_1=mysql_query("select id,AdjWork from db_adjustmentwork where adjl is null and AdjWork>='$year-01-01' order by AdjWork");
$rows2=mysql_num_rows($sql2_1);
if($rows2>1)
{
  while($res2_2=mysql_fetch_array($sql2_1))
  {
            $id=$res2_2['id'];

            $AdjWork=$res2_2['AdjWork'];
            $day=intval(date('d',strtotime($AdjWork)));
            $month_in_num=$AdjWork;
            $month_in_num=date("m", $month_in_num);

            $monthyear=$month_in_num."/".$year;

            //echo"select * from db_adjustmentwork where id='$id' and adjwork='$date1'";


            $sql3=mysql_query("select * from db_dailyattendance where id='$id' and today_status='AdjL.'
                                and id not in (select id from db_adjustmentwork where day(adjl)=db_dailyattendance.today_date and db_dailyattendance.month=DATE_FORMAT(adjl, '%m/%Y')) and Month like '%$year' order by month,today_date");
            $rows3=mysql_num_rows($sql3);
            if($rows3>0)
            {
                     $res2_1=mysql_fetch_array($sql3);
                     $day=$res2_1['Today_Date'];
                     $month_in_num=substr($res2_1['Month'],0,2);
                     $year_in_num=substr($res2_1['Month'],3,4);

                     if(strlen($day)<2)
                     {
                       $day="0".$day;
                     }

                     $date1=$year_in_num."-".$month_in_num."-".$day;


                     $date1=date('Y-m-d',strtotime($date1));

                     mysql_query("update db_adjustmentwork set adjl='$date1' where id='$id' and adjwork='$AdjWork'");

            }

  }//END OF while($res1=mysql_fetch_array($sql1))
  echo "success";
}
else
{
  echo "No Records Found To Update";
}
//***End of code- Askarali

?>