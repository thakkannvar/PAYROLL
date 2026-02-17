<?php
if(!isset($_SESSION))
{
        session_start();
        //ob_start();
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
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ('01-'.$month.'-'.$year);
        $month_in_num=$date2;
        $name2=$_REQUEST['name'];
        $name1=explode('--', $name2);
        $name4=$name1[0];
        $name=$name1[1];
        $month_in_num=date("m", $month_in_num);
        //$num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
        $num_of_days =date('t',strtotime('01-'.$month.''.$year));
        $monthsql=$month_in_num."/".$year;
        set_time_limit(0);
     include('dbconnection.php');
     include('paging.php');
     $PMTMP=$_REQUEST['PMTMP'];
     $branch=$_REQUEST['branch'];
     $name=$_REQUEST['name'];
     $flag=$_REQUEST['flag'];
    $sql201=mysql_query("select * from db_companymaster where city='$branch' and companyname LIKE '$company_name%'");
    $row201=mysql_fetch_array($sql201);
    $address=$row201['address'];
    $pfno=$row201['pfno'];
    $esino=$row201['esino'];
     if($branch=='MAPUSAGOA')
     {
       $esino='32530082610010803';
        $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
     }
     if($branch=='MAPUSAGOA Unit-1')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
       $esino='32530082610010803';
     }
     if($branch=='MAPUSAGOA Unit-2')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
       $esino='32530082610010803';
     }
     ?>
     <table width="960px;" style="margin: 0 auto;empty-cells: show;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="36" align="center"><?php echo $company_name;?></th></tr>
     <tr><th colspan="36" align="center"><?php echo $address;?></th></tr>
     <tr><th colspan="36" align="center"><h1>EMPLOYEES MUSTER ROLL</h1></th></tr>
     <tr><td colspan="36" align="center">For the month : <? echo $month;?> / <? echo $year;?></td></tr>
     <tr><td colspan="35" align="left">Branch : <?php echo $branch ;?> &nbsp;&nbsp;&nbsp; <?php echo "PF NO: KN/HBL/".$pfno ;?> &nbsp;&nbsp;&nbsp; <?php echo  "ESI NO: ".$esino ;?></td><td colspan="36" align="right">Page No.</td></tr>
     <tr>
     <td style="border: 1px solid;width: 50px;"><b>ID</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Name</b></td>
     <? for($i=1;$i<=$num_of_days;$i++)
     {
      ?>
        <td align="center" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b>D<?echo $i;?></b></td>
      <?
     }
     //$i=$i-1;
     ?>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b>Working</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Leave</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Holiday</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Weekly Off</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Total</b></td>
     </tr>
     </thead>
     <tbody>
      <?php
      if($flag==0)
      {
      //echo("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID  and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' order by e.id");
        /*echo"select * from db_employeemaster e,monthlychildattend m where e.id=m.ID  and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' and e.Name='$Name' and e.Name=m.Name and m.name='$Name' order by e.id";*/
       /* echo"select * from db_employeemaster e,monthlychildattend m where e.id=m.ID  and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' and e.Name='$name' and e.Name=m.Name  order by e.id";*/

      $sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID  and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' and a.NAME='$name' order by e.id");
      $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
        $col1=0;
        $col2=0;
        $col3=0;
        $col4=0;
        $col34=0;
        $col35=0;
        $col36=0;
        $col37=0;
      while($row1=mysql_fetch_array($sql1))
      {
      ?>
     <tr>
     <td  style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;"><?echo $row1['id'];?></td>
     <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Name'];?></td>
     <? for($j=1;$j<=$num_of_days;$j++)
     {
      ?>
        <td align="center"  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['D'.$j];?></td>
      <?
     }
     ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Working'];?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Leave1'];?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Holiday'];?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['WeeklyOff'];?></td>
       <?
            $WeeklyOff=$row1['WeeklyOff'];
            $Absent=$row1['Absent'];
            $dbtotal=$row1['Working']+ $row1['Leave1']+$row1['Holiday']+$row1['WeeklyOff'];
            //$dbtotal=$dbtotal - ( $Absent);
           // $total=$dbtotal - ($WeeklyOff + $Absent);
            $working=$row1['Working'];
            $leave=$row1['Leave1'];
            $holiday=$row1['Holiday'];

            $col1=$col1+$clo34+$working;
            $col2=$col2+$clo35+$leave;
            $col3=$col3+$clo36+$holiday;
            $col4=$col4+$col37+$working+$leave+$holiday;

            $dbtotal=number_format((float)$dbtotal, 2, '.', '');
       ?>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $dbtotal;?></td>
     </tr>
      <?
      }

          $col1=number_format((float)$col1, 2, '.', '');
          $col2=number_format((float)$col2, 2, '.', '');
          $col3=number_format((float)$col3, 2, '.', '');
          $col4=number_format((float)$col4, 2, '.', '');

        ?>
             <td colspan="<?php echo 1+$i?>" style="border-right: 1px solid;border-left: 1px solid; border-bottom: 1px solid;">**GRAND TOTAL**</td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col1;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col2;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col3;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col4;?></td>
        <?php
        }
        else
        {
         echo "Records not found";
        }
      }
      else if($flag==1)
      {
         $sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' and e.NAME='$name' and m.Month='$monthsql' order by e.id");
      $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
        $col1=0;
        $col2=0;
        $col3=0;
        $col4=0;
        $col34=0;
        $col35=0;
        $col36=0;
        $col37=0;
        $count=0;
        $lvcnt=0;
      while($row1=mysql_fetch_array($sql1))
      {
      ?>
     <tr style="height: 34px;">
     <td style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;"><?echo $row1['id'];?></td>
     <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Name'];?></td>
     <?
     for($j=1;$j<=$num_of_days;$j++)
     {
      ?>
        <td align="center"  style="border-right: 1px solid; border-bottom: 1px solid;">
        <?php
          if($row1['D'.$j]=='PL')
          {
            $nvalue=$row1['id'];
           // $sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and e.Status='$PMTMP' and m.BranchName='$branch' and m.CompanyName='$company_name' order by e.id");
           $sql21=mysql_query("select * from db_dailyattendance where ID='$nvalue' and Month='$monthsql' and Today_Date='$j' and CompanyName='$company_name'");
            while($row21=mysql_fetch_array($sql21))
           {
            if($row21['Other_Status']=='W.O.')
            {
               echo 'W.O.';
            }
            else
            {
               echo $row1['D'.$j];
            }
           }

           ///FOR MONTHLY ATTENDANCE
            $sql21=mysql_query("select * from db_monthlyattendance where ID='$nvalue' and Month='$monthsql' and date1='$j' and Company='$company_name'");
            while($row21=mysql_fetch_array($sql21))
           {
            if($row21['Other_Status']=='W.O.')
            {
               echo 'W.O.';
            }
            else
            {
               echo $row1['D'.$j];
            }
           }

         }
         else
         {
           echo $row1['D'.$j];
         }


        ?></td>
      <?
        $lvcnt=$row1['Leave1'];

        if($row1['D'.$j]=='P' || $row1['D'.$j]=='p' || $row1['D'.$j]=='T' )
        {
          $count=$count+1.00;
        }
        if($row1['D'.$j]=='PL/2' || $row1['D'.$j]=='P/2'|| $row1['D'.$j]=='UPL/2')
        {
          $count=$count+0.50;
         // $lvcnt=$lvcnt+0.50;
        }

        /////for weekly off and leave
                            $id=$row1['id'];
                            $weeklyoff=$row1['WeeklyOff'];
                             $sql21=mysql_query("select * from db_monthlyattendance where ID='$id' and Month='$monthsql' and date1='$i' and status='PL' and Other_Status='W.O.' and Company='$company_name'");
                              while($row21=mysql_fetch_array($sql21))
                             {
                               $weeklyoff=$weeklyoff-1;
                             }

                             //echo "select * from db_dailyattendance where ID='$id' and Today_Status='PL' and Other_Status='W.O.' and Month='$monthsql' and Today_Date='$i' and CompanyName='$company_name'";
                           $sql21_1=mysql_query("select * from db_dailyattendance where ID='$id' and Today_Status='PL' and Other_Status='W.O.' and Month='$monthsql' and Today_Date='$i' and CompanyName='$company_name'");
                           $numrows=mysql_num_rows($sql21_1) ;
                           if($numrows>0)
                           {
                                while($row21_1=mysql_fetch_array($sql21_1))
                             {
                               $weeklyoff=$weeklyoff-1;
                             }
                           }

     }
     ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo number_format($count,2) ;/*$row1['Working'];*/?></td>
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Leave1'];?></td>-->
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo number_format($lvcnt,2) ; /*echo $row1['Leave1'];*/?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Holiday'];?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $weeklyoff;?></td>
       <?
            $WeeklyOff=$row1['WeeklyOff'];
            $Absent=$row1['Absent'];
            //$dbtotal=$count+ $row1['Leave1']+$row1['Holiday'];
            $dbtotal=$count+$lvcnt+$row1['Holiday']+$weeklyoff;
            $count=0;
            //$dbtotal=$row1['Working']+ $row1['Leave1']+$row1['Holiday'];
            //$dbtotal=$dbtotal -($Absent);

            //$total=$dbtotal - ($WeeklyOff + $Absent);
            $working=$row1['Working'];
            $leave=$row1['Leave1'];
            $holiday=$row1['Holiday'];

            $col1=$col1+$clo34+$working;
            $col2=$col2+$clo35+$leave;

            $col3=$col3+$clo36+$holiday;

            $col4=$col4+$col47+$weeklyoff;

            $col5=$col5+$col48+$working+$leave+$holiday+$weeklyoff;

            $dbtotal=number_format((float)$dbtotal, 2, '.', '');


       ?>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $dbtotal;?></td>
     </tr>
      <?
      }     //$col2=$col2+0.5;

          $col1=number_format((float)$col1, 2, '.', '');
          $col2=number_format((float)$col2, 2, '.', '');
          $col3=number_format((float)$col3, 2, '.', '');
          $col4=number_format((float)$col4, 2, '.', '');
          $col5=number_format((float)$col5, 2, '.', '');
         ?>
             <td colspan="<?php echo 1+$i?>" style="border-left: 1px solid;;border-right: 1px solid; border-bottom: 1px solid;">**GRAND TOTAL**</td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col1;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col2;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col3;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col4;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col5;?></td>
        <?php
        }
        else
        {
         echo "Records not found";
        }
      }
      else if($flag==3)
      {
        $sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' and e.id='$name4' and e.Name=m.Name and m.month='$monthsql' order by e.id");

     
      
       
       //echo ("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' and e.Name='$name' and e.Name=m.Name and m.Name='$name' and m.month1='$monthsql' order by e.id");
      $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
        $col1=0;
        $col2=0;
        $col3=0;
        $col4=0;
        $col34=0;
        $col35=0;
        $col36=0;
        $col37=0;
        $count=0;
        $lvcnt=0;
      while($row1=mysql_fetch_array($sql1))
      {
      ?>
     <tr style="height: 34px;">
     <td style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;"><?echo $row1['id'];?></td>
     <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Name'];?></td>
     <?
     for($j=1;$j<=$num_of_days;$j++)
     {
      ?>
        <td align="center"  style="border-right: 1px solid; border-bottom: 1px solid;">
        <?php
          if($row1['D'.$j]=='PL')
          {
          $nvalue=$row1['id'];
          //$sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and e.Status='$PMTMP' and m.BranchName='$branch' and m.CompanyName='$company_name' order by e.id");
           $sql21=mysql_query("select * from db_dailyattendance where ID='$nvalue' and Month='$monthsql' and Today_Date='$j' and CompanyName='$company_name'");
            while($row21=mysql_fetch_array($sql21))
           {
            if($row21['Other_Status']=='W.O.')
            {
               echo 'W.O.';
            }
            else
            {
               echo $row1['D'.$j];
            }
           }
           ///FOR MONTHLY ATTENDANCE
          $sql21=mysql_query("select * from db_monthlyattendance where ID='$nvalue' and Month='$monthsql' and date1='$j' and Company='$company_name'");
            while($row21=mysql_fetch_array($sql21))
           {
            if($row21['Other_Status']=='W.O.')
            {
               echo 'W.O.';
            }
            else
            {
               echo $row1['D'.$j];
            }
           }

         }
         else
         {
           echo $row1['D'.$j];
         }
        ?>
        </td>
      <?
        $lvcnt=$row1['Leave1'];

        if($row1['D'.$j]=='P' || $row1['D'.$j]=='p' || $row1['D'.$j]=='T' )
        {
          $count=$count+1.00;
        }
        if($row1['D'.$j]=='PL/2' || $row1['D'.$j]=='P/2'|| $row1['D'.$j]=='UPL/2')
        {
          $count=$count+0.50;
         // $lvcnt=$lvcnt+0.50;
        }
        /////for weekly off and leave
                            $id=$row1['id'];
                            $weeklyoff=$row1['WeeklyOff'];
                            $sql21=mysql_query("select * from db_monthlyattendance where ID='$id' and Month='$monthsql' and date1='$i' and status='PL' and Other_Status='W.O.' and Company='$company_name'");
                              while($row21=mysql_fetch_array($sql21))
                             {
                               $weeklyoff=$weeklyoff-1;
                             }
                             //echo "select * from db_dailyattendance where ID='$id' and Today_Status='PL' and Other_Status='W.O.' and Month='$monthsql' and Today_Date='$i' and CompanyName='$company_name'";
                           $sql21_1=mysql_query("select * from db_dailyattendance where ID='$id' and Today_Status='PL' and Other_Status='W.O.' and Month='$monthsql' and Today_Date='$i' and CompanyName='$company_name'");
                           $numrows=mysql_num_rows($sql21_1) ;
                           if($numrows>0)
                           {
                                while($row21_1=mysql_fetch_array($sql21_1))
                             {
                               $weeklyoff=$weeklyoff-1;
                             }
                           }

     }
     ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo number_format($count,2) ;/*$row1['Working'];*/?></td>
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Leave1'];?></td>-->
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo number_format($lvcnt,2) ; /*echo $row1['Leave1'];*/?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Holiday'];?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $weeklyoff;?></td>
       <?
            $WeeklyOff=$row1['WeeklyOff'];
            $Absent=$row1['Absent'];
            //$dbtotal=$count+ $row1['Leave1']+$row1['Holiday'];
            $dbtotal=$count+$lvcnt+$row1['Holiday']+$weeklyoff;
            $count=0;
            //$dbtotal=$row1['Working']+ $row1['Leave1']+$row1['Holiday'];
            //$dbtotal=$dbtotal -($Absent);

            //$total=$dbtotal - ($WeeklyOff + $Absent);
            $working=$row1['Working'];
            $leave=$row1['Leave1'];
            $holiday=$row1['Holiday'];

            $col1=$col1+$clo34+$working;
            $col2=$col2+$clo35+$leave;

            $col3=$col3+$clo36+$holiday;

            $col4=$col4+$col47+$weeklyoff;

            $col5=$col5+$col48+$working+$leave+$holiday+$weeklyoff;

            $dbtotal=number_format((float)$dbtotal, 2, '.', '');


       ?>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $dbtotal;?></td>
     </tr>
      <?
      }     //$col2=$col2+0.5;

          $col1=number_format((float)$col1, 2, '.', '');
          $col2=number_format((float)$col2, 2, '.', '');
          $col3=number_format((float)$col3, 2, '.', '');
          $col4=number_format((float)$col4, 2, '.', '');
          $col5=number_format((float)$col5, 2, '.', '');
         ?>
             <td colspan="<?php echo 1+$i?>" style="border-left: 1px solid;;border-right: 1px solid; border-bottom: 1px solid;">**GRAND TOTAL**</td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col1;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col2;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col3;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col4;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col5;?></td>
        <?php
        }
        else
        {
         echo "Records not found";
        }
      }
      else
      {   
      //for all status
      //echo "select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and e.Status='$PMTMP' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' order by e.id";
      //ECHO "select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and e.Status='$PMTMP' and m.BranchName='$branch' and m.CompanyName='$company_name' order by e.id";
      //echo("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' order by e.id");
      /*echo"select * from db_employeemaster e,monthlychildattend m 
      where e.id=m.ID  and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' and e.Name='$name' 
      and e.Name=m.Name and m.name='$name' 
      order by e.id";*/
     /* echo"select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user'and e.Name='$name' and e.Name=m.Name order by e.id";*/

      /*$sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' and e.Name='$name' and e.Name=m.Name and m.Name='$name' order by e.id");*/

      $sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' order by e.id");

      $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
        $col1=0;
        $col2=0;
        $col3=0;
        $col4=0;
        $col34=0;
        $col35=0;
        $col36=0;
        $col37=0;
        $count=0;
        $lvcnt=0;
      while($row1=mysql_fetch_array($sql1))
      {
      ?>
     <tr style="height: 34px;">
     <td style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;"><?echo $row1['id'];?></td>
     <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Name'];?></td>
     <?
     for($j=1;$j<=$num_of_days;$j++)
     {
      ?>
        <td align="center"  style="border-right: 1px solid; border-bottom: 1px solid;">
        <?php
          if($row1['D'.$j]=='PL')
          {
            $nvalue=$row1['id'];
           // $sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and e.Status='$PMTMP' and m.BranchName='$branch' and m.CompanyName='$company_name' order by e.id");
           $sql21=mysql_query("select * from db_dailyattendance where ID='$nvalue' and Month='$monthsql' and Today_Date='$j' and CompanyName='$company_name'");
            while($row21=mysql_fetch_array($sql21))
           {
            if($row21['Other_Status']=='W.O.')
            {
               echo 'W.O.';
            }
            else
            {
               echo $row1['D'.$j];
            }
           }

           ///FOR MONTHLY ATTENDANCE
            $sql21=mysql_query("select * from db_monthlyattendance where ID='$nvalue' and Month='$monthsql' and date1='$j' and Company='$company_name'");
            while($row21=mysql_fetch_array($sql21))
           {
            if($row21['Other_Status']=='W.O.')
            {
               echo 'W.O.';
            }
            else
            {
               echo $row1['D'.$j];
            }
           }

         }
         else
         {
           echo $row1['D'.$j];
         }


        ?></td>
      <?
        $lvcnt=$row1['Leave1'];

        if($row1['D'.$j]=='P' || $row1['D'.$j]=='p' || $row1['D'.$j]=='T' )
        {
          $count=$count+1.00;
        }
        if($row1['D'.$j]=='PL/2' || $row1['D'.$j]=='P/2'|| $row1['D'.$j]=='UPL/2')
        {
          $count=$count+0.50;
         // $lvcnt=$lvcnt+0.50;
        }

        /////for weekly off and leave
                            $id=$row1['id'];
                            $weeklyoff=$row1['WeeklyOff'];
                             $sql21=mysql_query("select * from db_monthlyattendance where ID='$id' and Month='$monthsql' and date1='$i' and status='PL' and Other_Status='W.O.' and Company='$company_name'");
                              while($row21=mysql_fetch_array($sql21))
                             {
                               $weeklyoff=$weeklyoff-1;
                             }

                             //echo "select * from db_dailyattendance where ID='$id' and Today_Status='PL' and Other_Status='W.O.' and Month='$monthsql' and Today_Date='$i' and CompanyName='$company_name'";
                           $sql21_1=mysql_query("select * from db_dailyattendance where ID='$id' and Today_Status='PL' and Other_Status='W.O.' and Month='$monthsql' and Today_Date='$i' and CompanyName='$company_name'");
                           $numrows=mysql_num_rows($sql21_1) ;
                           if($numrows>0)
                           {
                                while($row21_1=mysql_fetch_array($sql21_1))
                             {
                               $weeklyoff=$weeklyoff-1;
                             }
                           }

     }
     ?>
      <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo number_format($count,2) ;/*$row1['Working'];*/?></td>
      <!-- <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Leave1'];?></td>-->
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo number_format($lvcnt,2) ; /*echo $row1['Leave1'];*/?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Holiday'];?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $weeklyoff;?></td>
       <?
            $WeeklyOff=$row1['WeeklyOff'];
            $Absent=$row1['Absent'];
            //$dbtotal=$count+ $row1['Leave1']+$row1['Holiday'];
            $dbtotal=$count+$lvcnt+$row1['Holiday']+$weeklyoff;
            $count=0;
            //$dbtotal=$row1['Working']+ $row1['Leave1']+$row1['Holiday'];
            //$dbtotal=$dbtotal -($Absent);

            //$total=$dbtotal - ($WeeklyOff + $Absent);
            $working=$row1['Working'];
            $leave=$row1['Leave1'];
            $holiday=$row1['Holiday'];

            $col1=$col1+$clo34+$working;
            $col2=$col2+$clo35+$leave;

            $col3=$col3+$clo36+$holiday;

            $col4=$col4+$col47+$weeklyoff;

            $col5=$col5+$col48+$working+$leave+$holiday+$weeklyoff;

            $dbtotal=number_format((float)$dbtotal, 2, '.', '');


       ?>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $dbtotal;?></td>
     </tr>
      <?
      }     //$col2=$col2+0.5;

          $col1=number_format((float)$col1, 2, '.', '');
          $col2=number_format((float)$col2, 2, '.', '');
          $col3=number_format((float)$col3, 2, '.', '');
          $col4=number_format((float)$col4, 2, '.', '');
          $col5=number_format((float)$col5, 2, '.', '');
         ?>
             <td colspan="<?php echo 1+$i?>" style="border-left: 1px solid;;border-right: 1px solid; border-bottom: 1px solid;">**GRAND TOTAL**</td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col1;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col2;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col3;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col4;?></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $col5;?></td>
        <?php
        }
        else
        {
         echo "Records not found";
        }
     }
      ?>
     </tbody>
     </table>