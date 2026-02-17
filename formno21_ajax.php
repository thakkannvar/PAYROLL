<?php
$oper=$_REQUEST['oper'];
if(!isset($_SESSION))
{
    session_start();
}
$company_name=$_SESSION['COMPANY_NAME'];
$user = $_SESSION["status"];

include('dbconnection.php');
if($oper=='viewreport')
{

   $branch=$_REQUEST["branch"];
   $year=$_REQUEST["year"];
   $sixmonth1=$_REQUEST["sixmonth"];
   $sixmonth=explode("--",$sixmonth1);
   $frommonth='01-'.$sixmonth[0].'-'.$year;
   $tomonth='01-'.$sixmonth[1].'-'.$year;
   $frommonth=date('Y-m-d',strtotime($frommonth));
   $tomonth=date('Y-m-t',strtotime($tomonth));  //t -> last day number in a month

   //echo $frommonth."<--->".$tomonth."<br>";
   $y1=substr($year,0,4);
   $y1=intval($y1);

   $link2 = mysql_connect('localhost','root','',false,196608);
   if($_SESSION["status"]=='PMT')
   {
        $db = mysql_select_db('payroll'.$y1);
        //echo 'payroll'.$y1;
   }
   else
   {
        $db = mysql_select_db('payroll'.$y1.'_tmp');
        //echo 'payroll'.$y1.'_tmp';
   }


   ?>
   <html>
    <head>
        <title>Half Yearly Returns Report.</title>
        <style>
            *{
               font-family: Verdana;
            }
            table{
              border: none;
              width: 720px;
              font-family: Verdana;
              font-size: 11pt;
              line-height: 29px;
            }
           td{
               padding-left: 5px;
           }
           @media print{
               input[type="button"], button{
                     display: none;
               }

           }

        </style>
    </head>
    <body>
    <center>
     <?php
       if($branch!="")
       {
         $str="and Branchname='$branch'";
       }
       $result7=mysql_query("select * from db_companymaster where  CompanyName='$company_name'");
       $numrows7=mysql_num_rows($result7);
       if($numrows7>0)
       {
         $i=1;
         $totfemalep=0;
        while($row7=mysql_fetch_array($result7))
        {
          $occupier=$row7["occupier"];
          $manager=$row7["manager"];
          $address=$row7["address"];
          $city=$row7["city"];
        }
       }

       $m=date('m/Y',strtotime($mstart));
       $m=intval($m);

       $totalfworkdays=0;
       $totalwd=0;

       $countnempjoined=0;

       for($i=1;$i<=6;$i++)
       {
          $mstart='01-'.$m.'-'.$year;
          $myear=date('m/Y',strtotime($mstart));
          $myear2=date('Y-m',strtotime($mstart));
          $yy=date('y',strtotime($mstart));
          $mname=date('M',strtotime($mstart));

          $wd=0;
          $result1=mysql_query("select * from db_monthlywage where  month1='$myear' $str and CompanyName='$company_name' and MonthlyWage>0");
          $numrows=mysql_num_rows($result1);
          if($numrows>0)
          {
            while($row=mysql_fetch_array($result1))
            {
               $Present=$row["Present"];
               $Absent=$row["Absent"];
               $leave1=$row["leave1"];
               //$Holiday=$row["Holiday"];

               if($Present!=0 && $Present!="")
              {
                       $result1_1=mysql_query("select max(DaysInMonth) as DaysInMonth,max(Holiday) as Holiday,max(WeeklyOFF) as WeeklyOFF from db_monthlywage where  month1='$myear' $str and CompanyName='$company_name'");
                       $row_1=mysql_fetch_array($result1_1);
                       $Holiday=$row_1["Holiday"];
                       $workingdays=$row_1["DaysInMonth"];
                       $weeklyoff=$row_1["WeeklyOFF"];
                       $d=cal_days_in_month(CAL_GREGORIAN,$m,$year);
                       $totaldays=$d;
                        $count=0;

                       for($j=1;$j<=$totaldays; $j++)
                       {
                             $todaydate=$y1."-".$i."-".$j;

                         $jd=cal_to_jd(CAL_GREGORIAN,date('m',strtotime($todaydate)),date('d',strtotime($todaydate)),date('Y',strtotime($todaydate)));
                             $dayofweek=(jddayofweek($jd,1));
                             //echo $dayofweek;
                        if($dayofweek=="Sunday" || $dayofweek=="SUNDAY")
                        {
                         $count++;
                         //echo $dayofweek;
                        }
                       }


                       //$weeklyoff=$row_1["WeeklyOFF"];
                       $weeklyoff=$count;

                        $fworkdays=$totaldays-($Holiday+$weeklyoff);


               }
               $wd=$wd+$Present;


            }

           $totalfworkdays=$totalfworkdays+$fworkdays;
           $totalwd=$totalwd+$wd;


          }

       //Count max no of employee joined in a month  and date of joining.
      // echo ("select * from db_employeemaster where JoinDate like '$myear2%'  $str and CompanyName='$company_name' order by JoinDate desc<br>");
      // $result8=mysql_query("select * from db_employeemaster where JoinDate like '$myear2%'  $str and CompanyName='$company_name' order by JoinDate desc");

     // ECHO ("SELECT COUNT(*) as epcount,today_date,MONTH FROM db_dailyattendance WHERE today_status='Present' $str and CompanyName='$company_name' AND MONTH='$myear' GROUP BY today_date,MONTH <BR>");
       $result8=mysql_query("SELECT COUNT(*) as epcount,today_date,MONTH FROM db_dailyattendance WHERE today_status='Present' $str and CompanyName='$company_name' AND MONTH='$myear' GROUP BY today_date,MONTH ");
       $numrows8=mysql_num_rows($result8);
       if($numrows8>0)
       {
          while($row8=mysql_fetch_array($result8))
          {
            $epcount=$row8['epcount'];
            if($epcount>$countnempjoined)
            {
              $today_date=$row8['today_date'];
              $MONTH=$row8['MONTH'];
              $maxempdate=$today_date."/".$MONTH;
              $countnempjoined=$epcount;
            }
          }
       }


         $m=$m+1;
       }
       $fmonth=date('m/Y',strtotime($frommonth));
       $tmonth=date('m/Y',strtotime($tomonth));
       $result2=mysql_query("select distinct id from db_monthlywage where  month1>='$fmonth' and  month1<='$tmonth' $str and CompanyName='$company_name' and MonthlyWage>0");
       $numrows2=mysql_num_rows($result2);
       if($numrows2>0)
       {
         $i=1;
         $totfemalep=0;
        while($row2=mysql_fetch_array($result2))
        {
            $id=$row2['id'];
            $result3=mysql_query("select Name from db_employeemaster where  id='$id' and Sex='F' $str and CompanyName='$company_name' ");
            $numrows3=mysql_num_rows($result3);
            $row3=mysql_fetch_array($result3);
            $Name=$row3['Name'];
           if($numrows3>0)
           {
            $result4=mysql_query("select sum(Present) as Present from db_monthlywage where id='$id' and month1>='$fmonth' and  month1<='$tmonth' $str and CompanyName='$company_name'");
            $row4=mysql_fetch_array($result4);
            $Present=$row4['Present'];

            $totfemalep=$totfemalep+$Present;
            $i++;
           }
        }
       }
       $totalmalep=$totalwd-$totfemalep;


       ?>
  <table  cellspacing="0" cellpadding="0" style="margin-top: 20px;">
  <thead>
      <tr>
          <th colspan="5">From No. 21<br />(See Rule 134(3))</th>
      </tr>
      <tr>
          <th colspan="5" style="line-height: 10px;"><h3>HALF YEARLY RETURNS</h3></th>
      </tr>
  </thead>
  </table>
  <table cellspacing="0" cellpadding="0">
  <tbody>
     <tr>
     <?php
         $daystr=date('dS',strtotime($tomonth));
         $len=strlen($daystr);
         $supstr=substr($daystr,$len-2,$len);
         $day11=date('d',strtotime($tomonth));
         $month11=date('F',strtotime($tomonth));
         $year11=date('Y',strtotime($tomonth));
     ?>
       <td colspan="2">Period ending <?php echo $day11."<sup>".$supstr."</sup> ".$month11." ".$year11; ?></td>
       <td>&nbsp;</td>
       <td style="text-align: right;">Licence No.</td>
       <td><b>MY/BGM/2151</b></td>
     </tr>
     <tr>
      <td colspan="2">Name of the Factory<span style="float: right;">:</span></td>
      <td colspan="3"><b><?php echo $company_name; ?></b></td>
     </tr>
     <tr>
      <td colspan="2">Name of the Occupier<span style="float: right;">:</span></td>
      <td colspan="3"><?php echo $occupier; ?></td>
     </tr>
     <tr>
      <td colspan="2">Name of the Manager<span style="float: right;">:</span></td>
      <td colspan="3"><?php echo $manager; ?></td>
     </tr>
     <tr>
      <td colspan="2">1) District<span style="float: right;">:</span></td>
      <td colspan="3"><?php echo $branch; ?></td>
     </tr>
     <tr>
      <td colspan="2">2) Postal Address<span style="float: right;">:</span></td>
      <td colspan="3"><?php echo $address; ?></td>
     </tr>
     <tr>
      <td colspan="2">3) Nature of Industry<span style="float: right;">:</span></td>
      <td colspan="3"><b>TYPE SETTING, BINDING, PRINTING ECT.</b></td>
     </tr>
     <tr>
      <td colspan="2">4) Total Days Worked<span style="float: right;">:</span></td>
      <td colspan="3"><?php echo $totalfworkdays; ?> Days</td>
     </tr>
     <tr>
      <td colspan="2">5) Total Attendance<span style="float: right;">:</span></td>
      <td colspan="3"><?php echo number_format($totalwd,2); ?> Days</td>
     </tr>
     <tr>
      <td colspan="5">
          <table cellspacing="0" cellpadding="0" style="width: 100%;">
              <tr>
                  <td colspan="2" rowspan="2" style="text-align: center;width: 40%;">Adult</td>
                  <td style="width: 20%;">Men</td>
                  <td colspan="2"  style="width: 40%;"><?php echo number_format($totalmalep,2); ?></td>
              </tr>
              <tr>
                  <td>Women</td>
                  <td colspan="2"><?php echo number_format($totfemalep,2);  ?></td>
              </tr>
              <tr>
                  <td colspan="2" rowspan="2" style="text-align: center;">Adolescents</td>
                  <td>Male</td>
                  <td colspan="2">0</td>
              </tr>
              <tr>
                  <td>Female</td>
                  <td colspan="2">0</td>
              </tr>
              <tr>
                  <td colspan="2" rowspan="2" style="text-align: center;">Children</td>
                  <td>Male</td>
                  <td colspan="2">0</td>
              </tr>
              <tr>
                  <td>Female</td>
                  <td colspan="2">0</td>
              </tr>
          </table>
      </td>
     </tr>
      <tr>
      <td colspan="2" rowspan="2" style="width : 40%;"><span style="float: right;">:</span>6) Maximum number of workers employed during the half year and date of the such employment</td>
      <td colspan="3" style="vertical-align: top;">&nbsp;&nbsp;<?php echo $countnempjoined; ?> Nos.</td>
     </tr>
     <tr>
      <td colspan="3" style="vertical-align: top;">&nbsp;&nbsp;<?php echo $maxempdate;?></td>
     </tr>
     <?php
        $fmonth=$sixmonth[0];
       $tmonth=$sixmonth[1];
       $result6=mysql_query("select hp from db_halfyearreturns where fmonth='$fmonth' and tmonth='$tmonth' and hyear='$year' and companyname='$company_name' and branchname='$branch' ORDER BY id desc");
       $numrows6=mysql_num_rows($result6);
       $hp=0;
       $modifybit=0;
        if($numrows6>0)
        {
          $row6=mysql_fetch_array($result6);
          $hp=$row6["hp"];
          $modifybit=1;
        }

       ?>
     <tr>
      <td colspan="2"><span style="float: right;">:</span>7) Maximum amount of H.P. installed</td>
      <td colspan="2"style="vertical-align: top;"><span style="float: left;"><b><input type="text" id="hp" name="hp" value="<?php echo $hp; ?>" style="width: 40%;text-align: right;border: none;font-weight: bold;" /> H.P.</b></span></td>
      <td >&nbsp;</td>
     </tr>
  </tbody>
  </table>
  <div style="clear: both;">&nbsp;</div>
  <div>
    <input id="save" type="button" name="save" value="Save" onclick="save_func('<?php echo $totalmalep ?>','<?php echo $totfemalep ?>','<?php echo $totalfworkdays ?>','<?php echo $totalwd ?>','<?php echo $numrows8; ?>','hp','<?php echo $modifybit; ?>');"> <!--Save</button>-->
  </div>
</center>
 <script>
         function save_func(male,female,fwdays,att,numempjoins,hpid,modifybit)
         {
            var hp=document.getElementById(hpid).value;
            if(hp=="")
            {
              alert("Please enter Total H.P.!");
              return false;
            }
            window.location.href="formno21_ajax.php?oper=save_func&year=<?php echo $year; ?>&branch=<?php echo $branch; ?>&sixmonth=<?php echo $sixmonth1; ?>&male="+male+"&female="+female+"&fwdays="+fwdays+"&att="+att+"&hp="+hp+"&numempjoins="+numempjoins+"&modifybit="+modifybit;
         }
 </script>
</body>
</html>
<?php

}
else if($oper=='save_func')
{
   $branch=$_REQUEST["branch"];
   $year=$_REQUEST["year"];
   $sixmonth=$_REQUEST["sixmonth"];
   $month=explode("--",$sixmonth);
   $fmonth=$month[0];
   $tmonth=$month[1];
   $male=$_REQUEST["male"];
   $female=$_REQUEST["female"];
   $fwdays=$_REQUEST["fwdays"];
   $att=$_REQUEST["att"];
   $numempjoins=$_REQUEST["numempjoins"];
   $hp=$_REQUEST["hp"];
   $modifybit=$_REQUEST["modifybit"];
   $modifydate=date('Y-m-d');

   $link2 = mysql_connect('localhost','root','',false,196608);
   if($_SESSION["status"]=='PMT')
   {
        $db = mysql_select_db('payroll'.$year);
        //echo 'payroll'.$year;
   }
   else
   {
        $db = mysql_select_db('payroll'.$year.'_tmp');
        //echo 'payroll'.$year.'_tmp';
   }

   if($modifybit==0)
   {
     $result5=mysql_query("insert into db_formno21 (frommonth,tomonth,menwd,womenwd,totalworkdays,totalattend,hp,hyear,modifydate,companyname,nempjoin)
                                          values('$fmonth','$tmonth','$male','$female','$fwdays','$att','$hp','$year','$modifydate','$company_name','$numempjoins')");
   }
   else
   {
     //echo ("update db_formno21 set menwd='$male',womenwd='$female',totalworkdays='$fwdays',totalattend='$att',hp='$hp',modifydate='$modifydate',companyname='$company_name',nempjoin='$numempjoins' where frommonth='$fmonth' and tomonth='$tmonth' and hyear='$year'");
     $result5=mysql_query("update db_formno21 set menwd='$male',womenwd='$female',totalworkdays='$fwdays',totalattend='$att',hp='$hp',modifydate='$modifydate',companyname='$company_name',nempjoin='$numempjoins' where frommonth='$fmonth' and tomonth='$tmonth' and hyear='$year'");
   }
   if(!$result5)
   {
     ?>
        <script>
            alert("Record not saved!");
            window.location.href="formno21_ajax.php?oper=viewreport&year=<?php echo $year; ?>&sixmonth=<?php echo $sixmonth; ?>&branch=<?php echo $branch; ?>";
        </script>
     <?php
   }
   else
   {
     ?>
        <script>
            alert("Record saved successfully");
            window.location.href="formno21_ajax.php?oper=viewreport&year=<?php echo $year; ?>&sixmonth=<?php echo $sixmonth; ?>&branch=<?php echo $branch; ?>";
        </script>
     <?php
   }
     mysql_close($link2);
}
?>
