<?php
	    if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
     include('dbconnection.php');
     $oper=$_REQUEST['oper'];
    if($oper=="adddetails")
    {
        $sql2=mysql_query("select MAX(Sno) as Sno from db_timesheet");
         if(mysql_num_rows($sql2)==1)
         {
            $row2=mysql_fetch_array($sql2);
            $Sno=$row2['Sno']+1;
            echo $Sno;
         }
    }
    if($oper=="setfield")
    {
     $timesheet=$_REQUEST['timesheet'];
     $sql1=mysql_query("select * from db_timesheet where TimeSheetName='$timesheet' and CompanyName='$company_name'");
     if(mysql_num_rows($sql1)==1)
     {
        $row1=mysql_fetch_array($sql1);
        $Sno=$row1['Sno'];
        $TimeSheetName=$row1['TimeSheetName'];
        $fromtime=$row1['fromtime'];
        $totime=$row1['totime'];
        $sattimefrom=$row1['sattimefrom'];
        $sattimeto=$row1['sattimeto'];
        echo $Sno."--".$TimeSheetName."--".$fromtime."--".$totime."--".$sattimefrom."--".$sattimeto;
     }

    }
    if($oper=="savedetails")
    {
     $modifybit=$_REQUEST['modifybit'];
     if($modifybit==0)
     {
     $timesheetid=$_REQUEST['timesheetid'];
     $timesheetname=$_REQUEST['timesheetname'];
     $timefrom=$_REQUEST['timefrom'];
     $timeto=$_REQUEST['timeto'];
     $sattimefrom=$_REQUEST['sattimefrom'];
     $sattimeto=$_REQUEST['sattimeto'];

     $sql3=mysql_query("insert into db_timesheet(Sno,TimeSheetName,CompanyName,fromtime,totime,sattimefrom,sattimeto)values('$timesheetid','$timesheetname','$company_name','$timefrom','$timeto','$sattimefrom','$sattimeto')");
     
     if($sql3)
     {
       echo "Record saved successfully.";
     }
     else
     {
       echo "Could not save record.";
     }
     }
     else if($modifybit==1)
     {
     $timesheetid=$_REQUEST['timesheetid'];
     $timesheetname=$_REQUEST['timesheetname'];
     $timefrom=$_REQUEST['timefrom'];
     $timeto=$_REQUEST['timeto'];
     $sattimefrom=$_REQUEST['sattimefrom'];
     $sattimeto=$_REQUEST['sattimeto'];
     $sql4=mysql_query("update db_timesheet set TimeSheetName='$timesheetname',fromtime='$timefrom',totime='$timeto',sattimefrom='$sattimefrom',sattimeto='$sattimeto' where Sno='$timesheetid'");
     if($sql4)
     {
       echo "Record updated successfully.";
     }
     else
     {
       echo "Could not update record.";
     }
     }
    }
?>