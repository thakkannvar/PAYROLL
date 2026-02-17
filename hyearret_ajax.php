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

   $year=$_REQUEST["year"];
   $branch=$_REQUEST["branch"];
   $sixmonth1=$_REQUEST["sixmonth"];
    //echo $sixmonth1;
   $sixmonth=explode("--",$sixmonth1);
   $frommonth='01-'.$sixmonth[0].'-'.$year;
   $tomonth='01-'.$sixmonth[1].'-'.$year;
   $frommonth=date('Y-m-d',strtotime($frommonth));
   $tomonth=date('Y-m-d',strtotime($tomonth));  //t -> last day number in a month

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
            .table{
                width: 75%;
                font-family: Verdana;
                border-collapse: collapse;
            }
            th{
              font-size: 14px;
            }
            td{
              font-size:12px;
              text-align: right;
            }
            .table tr:hover,tr:hover input{
              background-color: #D1E9E9;
            }
            .table thead tr{
              background-color: #E0F0F8
            }
            @media print {
              input[type="button"]{
                visibility: hidden;
              }

            }

        </style>
    </head>
    <body>
    <center>
        <table style="border: none;width: 720px;font-family: Verdana;">
        <thead>
            <tr>
                <th colspan="8"><h1><?php echo $company_name; ?></h1></th>
            </tr>
            <?php
              if($branch!="")
              {
                ?>
                <tr>
                    <th colspan="8"><h3>Branch Name : <?php echo $branch; ?></h3></th>
                </tr>
                <?php
              }
            ?>
            <tr>
                <th colspan="8" style="line-height: 10px;"><h3>Half Yearly Returns for the Year <?php echo $year; ?></h3></th>
            </tr>
        </thead>
        </table>
        <table border="1px" cellspacing="0" cellpadding="0" class="table">
        <thead>
            <tr>
                <th style="width: 5%;">Sl.No.</th>
                <th style="width: 17%;">Month</th>
                <th style="width: 13%;">Factory Working Days</th>
                <th style="width: 13%;">No. of Employees</th>
                <th style="width: 13%;">Working Days</th>
                <th style="width: 13%;">Leave Days</th>
                <th style="width: 13%;">Holidays</th>
                <th style="width: 13%;">Total</th>
            </tr>
        </thead>
        <tbody>
             <?php

              if($branch!="")
              {
                 $str=" and BranchName='$branch'";
              }


             $m=date('m/Y',strtotime($mstart));
             $m=intval($m);
             $totalemp=0;
             $totalfworkdays=0;
             $totalwd=0;
             $totalleaves=0;
             $totalhol=0;
             $gtotaldays=0;
             for($i=$sixmonth[0];$i<=$sixmonth[1];$i++)
             {
                $mstart='01-'.$i.'-'.$year;
                $myear=date('m/Y',strtotime($mstart));
                $yy=date('y',strtotime($mstart));
                $mname=date('M',strtotime($mstart));

                $wd=0;
                $leavem=0;
                $holday=0;
                $totaldays=0;

                $result1=mysql_query("select * from db_monthlywage where  month1='$myear' and CompanyName='$company_name'  $str and MonthlyWage>0");

                $numrows=mysql_num_rows($result1);
                if($numrows>0)
                {
                  while($row=mysql_fetch_array($result1))
                  {
                     $Present=$row["Present"];
                     $Absent=$row["Absent"];
                     $leave1=$row["leave1"];


                     if($Present!=0 && $Present!="")
                     {
                       $result1_1=mysql_query("select max(DaysInMonth) as DaysInMonth,max(Holiday) as Holiday,max(WeeklyOFF) as WeeklyOFF from db_monthlywage where  month1='$myear'  $str  and CompanyName='$company_name'");
                       $row_1=mysql_fetch_array($result1_1);
                       $Holiday=$row_1["Holiday"];
                       $workingdays=$row_1["DaysInMonth"];
                       $weeklyoff=$row_1["WeeklyOFF"];


                       $d=cal_days_in_month(CAL_GREGORIAN,$m,$y1);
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
                     $leavem=$leavem+$leave1;
                     $holday=$holday+$Holiday;

                  }
                 $totalemp=$totalemp+$numrows;
                 $totalfworkdays=$totalfworkdays+$fworkdays;
                 $totalwd=$totalwd+$wd;
                 $totalleaves=$totalleaves+$leavem;
                 $totalhol=$totalhol+$holday;


                 $totaldays=$wd+$leavem+$holday;
                 $gtotaldays=$gtotaldays+$totaldays;

                }


                 ?>
                    <tr>
                        <td style="text-align: center;"><?php echo $i; ?></td>
                        <td style="text-align: left;"><?php echo $mname."-".$yy; ?></td>
                        <td><?php echo number_format($fworkdays); ?></td>
                        <td><?php echo number_format($numrows); ?></td>
                        <td><?php echo number_format($wd,2); ?></td>
                        <td><?php echo number_format($leavem,2); ?></td>
                        <td><?php echo number_format($holday); ?></td>
                        <td><?php echo number_format($totaldays,2); ?></td>
                    </tr>
                 <?php


               $m=$m+1;
             }
             ?>
             <tr>
                <td colspan="2" style="text-align: right;padding-right: 10px;"><b>Total</b></td>
                <td><b><?php echo number_format($totalfworkdays); ?></b></td>
                <td><b><?php echo number_format($totalemp); ?></b></td>
                <td><b><?php echo number_format($totalwd,2); ?></b></td>
                <td><b><?php echo number_format($totalleaves,2); ?></b></td>
                <td><b><?php echo number_format( $totalhol); ?></b></td>
                <td><b><?php echo number_format($gtotaldays,2); ?></b></td>
             </tr>

            </tbody>
        </table>
        <br />
        <span  style="display: inline;width: 40%;float: left;padding-left: 90px;" >
         <table  style="width: 300px;" class="table"  border="1px"  cellspacing="0" cellpadding="0">
         <?php

         $fmonth=date('m/Y',strtotime($frommonth));
         $tmonth=date('m/Y',strtotime($tomonth));
         //echo ("select distinct id from db_monthlywage where  month1>='$myear' and  month1<='$tmonth' and CompanyName='$company_name'");
           $result2=mysql_query("select distinct id from db_monthlywage where  month1>='$fmonth' and  month1<='$tmonth'  $str  and CompanyName='$company_name' and MonthlyWage>0");
           $numrows2=mysql_num_rows($result2);
           if($numrows2>0)
           {
             $i=1;
             $totfemalep=0;
            while($row2=mysql_fetch_array($result2))
            {
                $id=$row2['id'];
                $result3=mysql_query("select Name from db_employeemaster where  id='$id' and Sex='F'  $str  and CompanyName='$company_name'");
                $numrows3=mysql_num_rows($result3);
                $row3=mysql_fetch_array($result3);
                $Name=$row3['Name'];
               if($numrows3>0)
               {
                // echo ("select sum(Present) as Present from db_monthlywage where id='$id' and month1>='$fmonth' and  month1<='$tmonth' and CompanyName='$company_name'<br>");
                $result4=mysql_query("select sum(Present) as Present from db_monthlywage where id='$id' and month1>='$fmonth' and  month1<='$tmonth'  $str  and CompanyName='$company_name' and MonthlyWage>0");
                $row4=mysql_fetch_array($result4);
                $Present=$row4['Present'];
                ?>
                 <tr>
                  <td style="text-align: left;"><?php echo $i; ?></td>
                  <td style="text-align: left;"><?php echo $Name; ?></td>
                  <td><?php echo round($Present,2); ?></td>
                </tr>
                <?php
                $totfemalep=$totfemalep+$Present;
                $i++;
               }


            }
           }

         ?>
              <tr>
                  <td colspan="2"><b>TOTAL</b></td>
                  <td><?php echo round($totfemalep,2); ?></td>
                </tr>
          </table>
          <?php
             $totalmalep=$totalwd-$totfemalep;
             $fmonth=$sixmonth[0];
             $tmonth=$sixmonth[1];
             $result6=mysql_query("select hp from db_halfyearreturns where fmonth='$fmonth' and tmonth='$tmonth' and hyear='$year' and companyname='$company_name' and branchname='$branch' ORDER BY id desc");
             $numrows6=mysql_num_rows($result6);
             $hp=0;
             $moidifybit=0;
              if($numrows6>0)
              {
                $row6=mysql_fetch_array($result6);
                $hp=$row6["hp"];
                $moidifybit=1;
              }

          ?>
         </span>
         <span style="display: inline;width: 40%;float: left;" >
          <table style="width: 260px;" class="table" border="1px" cellspacing="0" cellpadding="0">
          <tbody>
              <tr>
                  <td>Male</td>
                  <td><?php echo number_format($totalmalep,2); ?></td>
              </tr>
              <tr>
                  <td>Female</td>
                  <td><?php echo number_format($totfemalep,2); ?></td>
              </tr>
              <tr>
                  <td>Total Days Worked</td>
                  <td><?php echo round($totalfworkdays); ?></td>
              </tr>
              <tr>
                  <td>Total Attendance</td>
                  <td><?php echo number_format($totalwd,2); ?></td>
              </tr>
              <tr>
                  <td>Total H.P.</td>
                  <td style="background-color: #FFECD9;"><input type="text" id="hp" name="hp" value="<?php echo $hp; ?>" style="border: none;width: 75%;text-align: right;background-color: #FFECD9;">&nbsp;H.P.</td>
              </tr>
          </tbody>
          </table>
         </span>
         <div style="clear: both;">&nbsp;</div>
         <div>
            <input id="save" type="button" name="save" value="Save" onclick="save_func('<?php echo $totalmalep ?>','<?php echo $totfemalep ?>','<?php echo $totalfworkdays ?>','<?php echo $totalwd ?>','hp','<?php echo $moidifybit; ?>');"> <!--Save</button>-->
         </div>
    </center>
    <script>
         function save_func(male,female,fwdays,att,hpid,modifybit)
         {
            var hp=document.getElementById(hpid).value;
            if(hp=="")
            {
              alert("Please enter Total H.P.!");
              return false;
            }
            window.location.href="hyearret_ajax.php?oper=save_func&year=<?php echo $year; ?>&branch=<?php echo $branch; ?>&sixmonth=<?php echo $sixmonth1; ?>&male="+male+"&female="+female+"&fwdays="+fwdays+"&att="+att+"&hp="+hp+"&modifybit="+modifybit;
         }
    </script>
   </body>
   </html>
   <?php
   mysql_close($link2);
}
else if($oper=='save_func')
{
   $year=$_REQUEST["year"];
   $branch=$_REQUEST["branch"];
   $sixmonth=$_REQUEST["sixmonth"];
   $month=explode("--",$sixmonth);
   $fmonth=$month[0];
   $tmonth=$month[1];
   $male=$_REQUEST["male"];
   $female=$_REQUEST["female"];
   $fwdays=$_REQUEST["fwdays"];
   $att=$_REQUEST["att"];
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
        $result5=mysql_query("insert into db_halfyearreturns (fmonth,tmonth,malewdays,femalewdays,factwdays,totalattendence,hp,hyear,modifydate,companyname,branchname)
                                        values('$fmonth','$tmonth','$male','$female','$fwdays','$att','$hp','$year','$modifydate','$company_name','$branch')");
   }
   else
   {
        $result5=mysql_query("update db_halfyearreturns set malewdays='$male',femalewdays='$female',factwdays='$fwdays',totalattendence='$att',hp='$hp',modifydate='$modifydate',companyname='$company_name' where fmonth='$fmonth' and tmonth='$tmonth' and hyear='$year' and branchname='$branch'");
   }
   if(!$result5)
   {
     ?>
        <script>
            alert("Record not saved!");
            window.location.href="hyearret_ajax.php?oper=viewreport&year=<?php echo $year; ?>&sixmonth=<?php echo $sixmonth; ?>&branch=<?php echo $branch; ?>";
        </script>
     <?php
   }
   else
   {
     ?>
        <script>
            alert("Record saved successfully");
            window.location.href="hyearret_ajax.php?oper=viewreport&year=<?php echo $year; ?>&sixmonth=<?php echo $sixmonth; ?>&branch=<?php echo $branch; ?>";
        </script>
     <?php
   }
     mysql_close($link2);
}
?>
