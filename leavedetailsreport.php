<?php
	    if(!isset($_SESSION))
		{
				session_start();
             
	    }

       ?>
      <style type="text/css">


           tr:hover
           {
                    background-color:#C4E1FF;
           }

      </style>
      <?php
        $company_name=$_SESSION['COMPANY_NAME'];
       /* $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];*/
        $todate=$_REQUEST['seldt'];
        //echo $todate."--";
        $todate=date("Y-m-d",strtotime($todate));
        $day=date("d",strtotime($todate));
        $month=date("m",strtotime($todate));
        $year=date("Y",strtotime($todate));
        $user = $_SESSION["status"];
        $date2 = strtotime ('01-'.$month.'-'.$year);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        //$num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
        $num_of_days =date('t',strtotime('01-'.$month.''.$year));

        $monthsql=$month_in_num."/".$year;
        set_time_limit(0);
     include('dbconnection.php');
     include('paging.php');
     $PMTMP=$_REQUEST['PMTMP'];
     $branch=$_REQUEST['branch'];
     $flag=$_REQUEST['flag'];



     ?>
     <form method ='POST' action="leavedetailsreportajax.php">
     <table width="960px;" style="margin: 0 auto;empty-cells: show;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="6" align="center"><?php echo $company_name;?></th></tr>
     <tr><th colspan="6" align="center"><?php echo $address;?></th></tr>
     <tr><th colspan="6" align="center"><h1>LEAVE AVAILED REPORT</h1></th></tr>
     <tr><td colspan="6" align="center">AS ON Date : <? echo $day;?> /<? echo $month;?> / <? echo $year;?></td></tr>
     <!-- <tr><td colspan="6" align="left">Branch : <?php echo $branch ;?> &nbsp;&nbsp;&nbsp; <?php echo "PF NO: KN/HBL/".$pfno ;?> &nbsp;&nbsp;&nbsp; <?php echo  "ESI NO: ".$esino ;?></td></tr> -->
     <tr>
     <td style="border: 1px solid;width: 50px;"><b>ID</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Name</b></td>

     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b>Leave Status</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b>comments</b></td>

     </tr>
     </thead>
     <tbody>

      <?



      $sql1=mysql_query("SELECT * FROM db_dailyattendance WHERE CompanyName='$company_name' AND MONTH='$monthsql' AND Today_Date='$day' and (Today_Status='PL' OR Today_Status='Absent')");

      //echo "select * from db_employeemaster  where  CompanyName='$company_name' and Status='$user' order by id";
      $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
        $tempbranch='';
        $rowid =0;
      while($row1=mysql_fetch_array($sql1))
      {
        
       $employeeid=$row1['ID'];
       $status=$row1['Today_Status'];

       $sql2=mysql_query("select * from db_employeeleavedetails where trdate='$todate' AND empid='$employeeid'");
       $rem="";
       if($sql2)
       {
         if(mysql_num_rows($sql2))
         {
          $row2=mysql_fetch_array($sql2);
          $rem=$row2['remarks'];
         }
     }
       

      ?>
     <tr>
      <td  style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;"><?echo $employeeid;?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Name'];?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><? echo $status?></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><input id='remarks_<? echo $rowid?>' name='remarks_<? echo $rowid?>' style="width: 100%" type="text" value='<? echo $rem?>'></td>

      <td  style="border-right: 1px solid; border-bottom: 1px solid;" hidden><input id='status_<? echo $rowid?>' name='status_<? echo $rowid?>' style="width: 100%" type="text" value='<? echo $status?>'></td>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;" hidden=""><input id='empid_<? echo $rowid?>' name='empid_<? echo $rowid?>' style="width: 100%" type="text" value='<? echo $employeeid?>'></td>
     </tr>
      <?
      $rowid++;
      }
        $data =$rowid."<$$$>".$todate."<$$$>".$company_name;
      }

    ?>
     </tbody>
     </table>
     <div style="margin: 0 auto;text-align: center;" >
       <button style="margin:20px auto;width: 100px">Save</button>
       <button style="margin:20px auto;width: 100px" onclick="cancel_click(event)">Cancel</button>
     </div>
     <input id='hiddendata' name='hiddendata' style="width: 100%" type="text" value='<? echo $data?>' hidden="">
     </form>
      <script type="text/javascript">
        function cancel_click(eve) {
          eve.preventDefault();
          window.location.href = 'leavedetailsstscr.php';
        }
      </script>