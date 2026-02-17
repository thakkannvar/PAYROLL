<?php
$oper=$_REQUEST['oper'];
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
$user = $_SESSION["status"];

include('dbconnection.php');
if($oper=='branchdropdown')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_branchmaster WHERE lower(Name) LIKE '$q%' and CompanyName='$company_name' order by Name");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['Sno'];
            $head=$r['Name'];
            echo"$head\n";
          }

}
if($oper=='statedropdown')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select distinct state from db_companymaster WHERE lower(state) LIKE '$q%'  order by state");
          while($r=mysql_fetch_array($query))
          {
            $state=$r['state'];
            echo"$state\n";
          }

}
if($oper=='viewreport')
{

   $branch=$_REQUEST["branch"];

   $year=$_REQUEST["year"];
   $y1=substr($year,0,4);
   $suby1=substr($year,5,7);
   $y1=intval($y1);
   $y2=$y1+1;

   $link2 = mysql_connect('localhost','root','',false,196608);
   if($_SESSION["status"]=='PMT')
   {
        $db = mysql_select_db('payroll'.$year);
        //echo 'payroll'.$y1;
   }
   else
   {
        $db = mysql_select_db('payroll'.$year.'_tmp');
        //echo 'payroll'.$y1.'_tmp';
   }

   include('paging.php');
   ?>
   <html>
    <head>
        <title>Salary and Wages Expenses.</title>
           <style>
            *{
              font-family: Verdana;
            }
            .right{
              text-align: right;
            }

           </style>
          <script type="text/javascript" src="js/annualreturns.js"></script>
    </head>
    <body>
    <center>
        <table   style="width: 80%;font-family: Verdana;border-collapse: collapse;" cellpadding="2px" border="1">
        <thead >
            <tr style="border: none;">
                <th colspan="15" style="border: none;"><h1>Annual Returns Of Year. <?php echo $y1; ?></h1></th>
            </tr>
            <tr  style="border: none;">
                <th colspan="15" style="border: none;" ><h2><?php echo $company_name; ?></h2></th>
            </tr>
            <?php
                if($branch!="")
                {
                  ?>
                    <tr  style="border: none;">
                     <th colspan="15" style="border: none;" ><h2>Branch Name : <?php echo $branch; ?></h2></th>
                    </tr>
                  <?php
                }
            ?>




            <tr  border="1">
                <th style="width: 3%;">Sl.No.</th>
                <th style="width: 5%;">Month</th>
                <th style="width: 5%;">No. of Emp</th>
                <th style="width: 5%;">Factory Working Day</th>
                <th style="width: 8%;">Paid Holidays</th>
                <th style="width: 8%;">Weekly Of</th>
                <th style="width: 8%;">Total Days</th>
                <th style="width: 8%;">Total Man Days</th>
                <th style="width: 8%;">Total Holidays.</th>
                <th style="width: 8%;">Total Leave.</th>
                <th style="width: 8%;">Total Days.</th>
                <th style="width: 8%;">Male</th>
                <th style="width: 8%;">Female</th>
                <th style="width: 8%;">Total</th>
                <th >Total Gross Amt .Paid</th>
            </tr>
        </thead>
        <tbody>
             <?php

             $facworkingdays='0';
             $m=01;

             /*$basictotal=0;
             $ottotal=0;
             $grandtotal=0;

             $diff1=0;
             $gsdiff1=0;
             $pfdiff1=0;
             $esidiff1=0;

             $grosstotal=0;
             $pftotal=0;
             $esitotal=0;
             $comptotal=0;
             $othrtotal=0;
             $dtotal=0;
             $gstotal=0;
             $pfdifftotal=0;
             $esidifftotal=0;
             $difftotal2=0;
             $totalexpstotal=0;*/



             for($i=1;$i<=12;$i++)
             {
                if($m==13)
                {
                  $m=1;
                  $y1=$y1+1;
                }
                $mstart=$y1."-".$m."-01";
                $myearhol=date('Y-m',strtotime($mstart));

                $myear=date('m/Y',strtotime($mstart));
                $yy=date('y',strtotime($mstart));
                $mname=date('M',strtotime($mstart));



               /* $grosssubtot=0;
                $pfsubtot=0;
                $esisubtot=0;
                $othallowsubtot=0;
                $compexps=0;
                $totalexps=0;
                $diff=0;
                $gsdiff=0;
                $pfdiff=0;
                $esidiff=0;
                $difftotal=0;*/
                 $totalholiday=0;
                 $leaves=0;
                 $male=0;
                 $fmale=0;
                 $totalmandays=0;
                 $totalmanwork=0;
                 $malepresent=0;
                 $fmalepresent=0;
                 $grossamt=0;

                 if($branch=="")
                 {
                     $result2=mysql_query("select a.*,b.sex as sex,b.State from db_monthlywage a,db_employeemaster b where a.id=b.id and a.month1='$myear' and a.CompanyName='$company_name' and monthlywage>0");
                 }
                 else
                 {
                    $result2=mysql_query("select a.*,b.sex as sex,b.State from db_monthlywage a,db_employeemaster b where a.id=b.id and a.month1='$myear'and a.BranchName='$branch' and a.CompanyName='$company_name' and monthlywage>0");
                 }
                 $numrows1=mysql_num_rows($result2);
                   if($numrows1>0)
                      {

                        while($row=mysql_fetch_array($result2))
                        {
                              $totalholiday=$totalholiday+$row['Holiday'];
                              $leaves=$leaves + $row['leave1'];
                              $State=$row['State'];
                              //echo $State."<br>";
                              if($row['sex']=="M")
                              {
                                 $totalmale=$totalmale + 1 ;
                                 $malepresent=$malepresent + $row['Present'];
                              }
                              if($row['sex']=="F")
                              {
                                 $totalfmale=$totalfmale + 1;
                                 $fmalepresent=$fmalepresent + $row['Present'];
                              }

                        }
                        //$total=$male+$fmale;
                      }



                $year=$_REQUEST["year"];
                //echo"select max(a.DaysInMonth) as DaysInMonth,sum(a.Present) as Present,sum(a.GrossAmt) as GrossAmt,a.Holiday,a.WeeklyOFF,b.sex  from db_monthlywage a,db_employeemaster b where a.id=b.id and a.month1='$myear' and a.CompanyName='$company_name'";
                //echo"select max(a.DaysInMonth) as DaysInMonth,sum(a.Present) as Present,sum(a.GrossAmt) as GrossAmt,SUM(a.Holiday) as Holiday,sum(a.WeeklyOFF) as WeeklyOFF  from db_monthlywage a,db_employeemaster b where a.id=b.id and a.month1='$myear' and a.CompanyName='$company_name'";
                if($branch=="")
                {
                    $result1=mysql_query("select c.Total as DaysInMonth,sum(a.Present) as Present,sum(a.GrossAmt) as GrossAmt,SUM(c.Holiday) as Holiday,sum(c.WeeklyOFF) as WeeklyOFF  from db_monthlywage a,db_employeemaster b,monthlychildattend c WHERE a.id=b.id AND b.id=c.id AND a.id=c.id and a.month1=c.month and a.month1='$myear' and a.CompanyName='$company_name' and a.monthlywage>0");
                }
                else
                {
                  //echo"select max(a.DaysInMonth) as DaysInMonth,sum(a.Present) as Present,sum(a.GrossAmt) as GrossAmt,SUM(a.Holiday) as Holiday,sum(a.WeeklyOFF) as WeeklyOFF  from db_monthlywage a,db_employeemaster b where a.id=b.id and a.month1='$myear' and a.BranchName='$branch' and a.CompanyName='$company_name' and monthlywage>0";
                    $result1=mysql_query("select c.Total as DaysInMonth,sum(a.Present) as Present,sum(a.GrossAmt) as GrossAmt,SUM(c.Holiday) as Holiday,sum(c.WeeklyOFF) as WeeklyOFF  from db_monthlywage a,db_employeemaster b,monthlychildattend c WHERE a.id=b.id AND b.id=c.id AND a.id=c.id AND a.month1=c.month and   a.month1='$myear' and a.BranchName='$branch' and a.CompanyName='$company_name' and a.monthlywage>0");
                }




                if($branch=="")
                {
                    $result1_1=mysql_query("select count(*) as countpaidhol from db_holidaymaster where Holiday like '$myearhol%' and CompanyName='$company_name' ");
                }
                else
                {
                     $result1_1=mysql_query("select count(*) as countpaidhol from db_holidaymaster where Holiday like '$myearhol%' and CompanyName='$company_name' and statename='$State'");
                }
                 $row_1=mysql_fetch_array($result1_1);
                 $paidholiday=$row_1["countpaidhol"];
                 if($paidholiday=="")
                 {
                   $paidholiday=0;
                 }
                 $paidholiday=intval($paidholiday);

               $numrows=mysql_num_rows($result1);
                if($numrows>0)
                {
                  while($row=mysql_fetch_array($result1))
                  {
                       $d=cal_days_in_month(CAL_GREGORIAN,$m,$yy);
                       $totaldays=$d;
                      //$paidholiday=$row['Holiday'];
                      $weeklyoff= $row['WeeklyOFF'];
                      /*if($branch=="")
                      {
                         $result1_1=mysql_query("select b.Total as DaysInMonth,a.Holiday as Holiday,a.WeeklyOFF as WeeklyOFF from db_monthlywage a,monthlychildattend b where a.id=b.id and a.month1=b.month and  a.month1='$myear' and a.CompanyName='$company_name'");
                      }
                      else
                      {
                        //echo"select b.Total as DaysInMonth,a.Holiday as Holiday,a.WeeklyOFF as WeeklyOFF from db_monthlywage a,monthlychildattend b where  a.id=b.id and a.month1=b.month and a.month1='$myear' and a.BranchName='$branch' and a.CompanyName='$company_name'";
                         $result1_1=mysql_query("select b.Total as DaysInMonth,a.Holiday as Holiday,a.WeeklyOFF as WeeklyOFF from db_monthlywage a,monthlychildattend b where  a.id=b.id and a.month1=b.month and a.month1='$myear' and a.BranchName='$branch' and a.CompanyName='$company_name'");
                      }
                       $row_1=mysql_fetch_array($result1_1);
                       $paidholiday=$row_1["Holiday"];*/

                       $d=cal_days_in_month(CAL_GREGORIAN,$m,$yy);
                       $totaldays=$d;
                        $count=0;

                       for($j=1;$j<=$totaldays; $j++)
                       {
                             $todaydate=$yy."-".$m."-".$j;
                            // echo $todaydate."<br>";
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

                        $facworkingdays=$totaldays-($paidholiday+$weeklyoff);

                      $totalmandays=$totalmandays + $row['Present'];
                      $totaldays1= $totalmandays +  $totalholiday + $leaves ;
                      $grossamt= $grossamt + $row['GrossAmt'];

                  }

                }

               $totalmanwork=$malepresent + $fmalepresent;
              //  $difftotal=$gsdiff+$pfdiff+$esidiff;    echo number_format($difftotal,2);

                 ?>
                    <tr  border="1" class="right">
                        <td style="text-align: center;"><?php echo $i; ?></td>
                        <td style="text-align: left;"><?php echo $mname."-".$yy; ?></td>
                        <td><?php echo "$numrows1"; ?></td>
                        <td><?php echo "$facworkingdays";  ?></td>
                        <td><?php echo "$paidholiday"; ?></td>
                        <td><?php echo "$weeklyoff"; ?></td>
                        <td><?php echo "$totaldays"; ?></td>
                        <td><?php echo number_format($totalmandays,2); ?></td>
                        <td><?php echo "$totalholiday"; ?></td>
                        <td><?php echo number_format($leaves,2); ?></td>
                        <td><?php echo number_format($totaldays1,2); ?></td>
                        <td><?php echo number_format($malepresent,2); ?></td>
                        <td><?php echo number_format($fmalepresent,2); ?></td>
                        <td><?php echo number_format($totalmanwork,2);?></td>
                        <td style="text-align: right"><?php echo number_format($grossamt,2);?></td>

                    </tr>
                 <?php

             $tnoofemp=$tnoofemp+  $numrows1;
            $tfacworday= $tfacworday + $facworkingdays;
            $tpaidholiday=$tpaidholiday + $paidholiday;
            $tweekoff=$tweekoff + $weeklyoff;
            $ttotaldays=$ttotaldays + $totaldays;
            $ttotalmanday=$ttotalmanday +$totalmandays;
            $ttotalholiday=$ttotalholiday + $totalholiday;
            $ttotalleve= $ttotalleve + $leaves;
            $ttotaldays1=$ttotaldays1 + $totaldays1;
            $tmaleday= $tmaleday +  $malepresent;
            $tfmaledays =$tfmaledays +  $fmalepresent;
            $ttotalgross=$ttotalgross +  $grossamt;
               $m=$m+1;
             }


             ?>
             <tr  class="right">
                <td colspan="2" style="text-align: right;padding-right: 10px;"><b>Total</b></td>
                 <td><b><?php echo number_format($tnoofemp); ?></b></td>
                <td><b><?php echo number_format($tfacworday); ?></b></td>
                <td><b><?php echo number_format($tpaidholiday); ?></b></td>
                <td><b><?php echo number_format($tweekoff); ?></b></td>
                <td><b><?php echo number_format($ttotaldays); ?></b></td>
                <td><b><?php echo number_format($ttotalmanday,2); ?></b></td>
                <td><b><?php echo number_format($ttotalholiday); ?></b></td>
                <td><b><?php echo number_format($ttotalleve,2); ?></b></td>
                <td><b><?php echo number_format($ttotaldays1,2); ?></b></td>
                <td><b><?php echo number_format($tmaleday,2); ?></b></td>
                <td><b><?php echo number_format($tfmaledays,2); ?></b></td>
                <td><b><?php echo number_format($ttotalmanday,2); ?></b></td>
                <td><b><?php echo number_format($ttotalgross,2); ?></b></td>
             </tr>
         </tbody>
        </table>
        <table>
           <tr>
              <td>Less Than 18000/-</td>
              <td><input type="text" id="less" class="less" onkeyup="show()"; /> </td>
              <td>BONUS</td>
              <td><input type="text" id="bonus" class="bonus"  /></td>
           </tr>
           <tr>
              <td>More Than 18000/-</td>
              <td><input type="text" id="more" class="more" onkeyup="show()";/></td>
              <td></td>
              <td></td>
           </tr>
           <tr>
               <td>total</td>
              <td><input type="text" id="total" class="total" /></td>
              <td></td>
              <td></td>
           </tr>
        </table>
    </center>
   </body>
   </html>
   <?php
   mysql_close($link2);
}
?>
