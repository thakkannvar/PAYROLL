<?php 
// created by : omkar naik 
// start date : 27-03-2020 @ 10:20
// end date : 27-03-2020 @ 11:40
if(!isset($_SESSION))
    {
        session_start();
        //ob_start();
    }
    set_time_limit(0);

include "dbconnection.php";
$startdateloop=date('Y-m-d',strtotime('2020-04-01'));
$enddateloop=date('Y-m-d',strtotime('2020-04-15'));

$startdateloop1=$startdateloop;
while (strtotime($startdateloop1) <= strtotime($enddateloop)) 
{
    echo"$startdateloop1 <br/>";
    $fetchemployee=mysql_query("SELECT * from db_employeemaster where EmpLeft='0' and Attendence_Type='DAILY' and Status='TMP' and BranchName='BELGAUM' and id in (SELECT id FROM monthlychildattend WHERE MONTH='04/2020' AND absent in ('25','26') AND BranchName='BELGAUM') order by id");
    while($fetchemployeerow=mysql_fetch_array($fetchemployee))
    {
        $status=$fetchemployeerow['Status'];
        $id=$fetchemployeerow['id'];
        $name=$fetchemployeerow['Name'];
        $BranchName=$fetchemployeerow['BranchName'];
        $company_name=$fetchemployeerow['CompanyName'];
        $timesheet=$fetchemployeerow['TimeSheet'];
        $statename=$fetchemployeerow['State'];
        $weeklyoff=$fetchemployeerow['WeeklyOff'];
        $username='admin';
        $remarks="Ported Absent Covid-19";
        $str="PL";
        //code to show todays status
        $sql0=mysql_query("SELECT * from db_holidaymaster where Holiday='$startdateloop1' and Statename='$statename'");
        $row0=mysql_num_rows($sql0);
        if ($row0>0)
        {
            $str="Hol.";
        }

        $jd=cal_to_jd(CAL_GREGORIAN,date('m',strtotime($startdateloop1)),date('d',strtotime($startdateloop1)),date('Y',strtotime($startdateloop1)));
        $dayofweek=(jddayofweek($jd,1));

        if($dayofweek=="Sunday" && $weeklyoff=="SUNDAY")
        {
            $str="W.O.";
        }
        else if($dayofweek=="Monday" && $weeklyoff=="MONDAY")
        {
            $str='W.O.';
        }
        else if($dayofweek=="Tuesday" && $weeklyoff=="TUESDAY")
        {
            $str='W.O.';
        }
        else if($dayofweek=="Wednesday" && $weeklyoff=="WEDNESDAY")
        {
            $str='W.O.';
        }
        else if($dayofweek=="Thursday" && $weeklyoff=="THURSDAY")
        {
            $str='W.O.';
        }
        else if($dayofweek=="Friday" && $weeklyoff=="FRIDAY")
        {
            $str='W.O.';
        }
        else if($dayofweek=="Saturday" && $weeklyoff=="SATURDAY")
        {
            $str='W.O.';
        }
        //end of code to show todays status
        if($str!='PL')
        {
            $wohol=$str;
            $todaystatus=$str;
            $totalwork="";
            $timein1="";
            $timein2="";
            $timeout1="";
            $timeout2="";
            $mstatus="A";
            if($str=="W.O.")
            {
                //$updateworking=",WeeklyOff=WeeklyOff+1,Total=Total+1";
                $mstatus="W.O.";
            }
            else if($str=="Hol.")
            {
               //$updateworking=",Holiday=Holiday+1,Total=Total+1";
                $mstatus="Hol.";
            }
            else
            {
                $updateworking=",Absent=Absent+1,Total=Total+1";
            }
        }
        else
        {
            $wohol="";
            $todaystatus="Present";
            $totalwork="8";
            $timein1="09:00";
            $timein2="13:00";
            $timeout1="13:30";
            $timeout2="17:00";
            $mstatus="P";
            $updateworking=",Working=Working+1";
        }
        if($todaystatus == "PL")
        {
            $plquery=mysql_query("select * from db_employeemaster where id='$id' and Status='$status'");
            $plqueryrow=mysql_fetch_array($plquery);
            $BalancePL=$plqueryrow['BalancePL'];
            $EnjoyedPL=$plqueryrow['EnjoyedPL'];
            $BalancePL=$BalancePL-1.0;
            $EnjoyedPL=$EnjoyedPL+1.0;
            $updatepl=mysql_query("update db_employeemaster set BalancePL='$BalancePL',EnjoyedPL='$EnjoyedPL' where id='$id'");
        }
        $todaydate1=intval(date('d',strtotime($startdateloop1)));
        $mmonthyear=date('m/Y',strtotime($startdateloop1));
        //echo("delete from db_dailyattendance where id='$id' and Today_date='$todaydate1' and month='$mmonthyear';<br/>");
        $deletebeforeinsertintodailyatt=mysql_query("DELETE from db_dailyattendance where id='$id' and Today_date='$todaydate1' and month='$mmonthyear';");
        //echo("insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,TotalWorking,Today_Date,Month,Other_Status,remarks,username) values('$id','$name','$BranchName','$company_name','$status','$timesheet','$todaystatus','$timein1','$timeout1','$timein2','$timeout2','$totalwork','$todaydate1','$mmonthyear','$wohol','$remarks','$username')<br/>");
        $insertintodailyatt=mysql_query("INSERT into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,TotalWorking,Today_Date,Month,Other_Status,remarks,username) values('$id','$name','$BranchName','$company_name','$status','$timesheet','$todaystatus','$timein1','$timeout1','$timein2','$timeout2','$totalwork','$todaydate1','$mmonthyear','$wohol','$remarks','$username')");

       /* if($todaydate1==1)
        {
            $insertintomonthlychildatt=mysql_query("insert into monthlychildattend (ID,Name,BranchName,CompanyName,Month,D1,Working,Holiday,Leave1,WeeklyOff,Absent,Total) values('$id','$name','$BranchName','$company_name','$mmonthyear','$mstatus','0','0','0','0','1','1');");
        }
        else
        {*/
            $insertintomonthlychildatt=mysql_query("UPDATE monthlychildattend set D$todaydate1='$mstatus' $updateworking where id='$id' and Month='$mmonthyear';");
        //}
    }

    $startdateloop1=date('Y-m-d',strtotime($startdateloop1."+1 day"));
}
if($insertintodailyatt)
{
    echo"Record saved successfully";
}
else{
    echo"Failed to save records";
}
?>