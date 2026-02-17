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
   $y1=substr($year,0,4);
   $suby1=substr($year,5,7);
   $y1=intval($y1);
   $y2=$y1+1;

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

   include('paging.php');
   ?>
   <html>
    <head>
        <title>Salary and Wages Expenses.</title>
        <style>
            .table{
                width: 720px;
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
            .table tr:hover{
              background-color: #D1E9E9;
            }
            .table thead tr{
              background-color: #E0F0F8
            }
        </style>
    </head>
    <body>
    <center>
        <table   style="border: none;width: 720px;font-family: Verdana;">
        <thead>
            <tr>
                <th colspan="13"><h1>Total Expenses Statement. <?php echo $y1."-".$suby1; ?></h1></th>
            </tr>
            <tr>
                <th colspan="13" style="line-height: 10px;"><h3><?php echo ""; ?></h3></th>
            </tr>
        </thead>
        </table>
        <table border="1px" cellspacing="0" cellpadding="0" class="table">
        <thead>
            <tr>
                <th style="width: 3%;">Sl.No.</th>
                <th style="width: 8%;">Month</th>
                <th style="width: 8%;">No. of Emp</th>
                <th style="width: 8%;">Total Gross Salary</th>
                <th style="width: 8%;">PF</th>
                <th style="width: 8%;">ESIC</th>
                <th style="width: 8%;">Company Exps.</th>
                <th style="width: 8%;">Total Other Exps.</th>
                <th style="width: 8%;">Total Exps.</th>
                <th style="width: 8%;">Diff.</th>
                <th style="width: 8%;">Gross Salary Diff.</th>
                <th style="width: 8%;">PF Diff.</th>
                <th style="width: 8%;">ESIC Diff.</th>
                <th style="width: 8%;">Total</th>
            </tr>
        </thead>
        <tbody>
             <?php

           /* $sqlww=mysql_query("select database() as db");
                   $rw=mysql_fetch_array($sqlww);
                   $rdb=$rw["db"];
                   echo $rdb."<br>";*/

             $m=04;

             $basictotal=0;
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
             $totalexpstotal=0;

             for($i=1;$i<=12;$i++)
             {
                if($m==13)
                {
                  $m=1;
                  $y1=$y1+1;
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
                  /* $sqlww=mysql_query("select database() as db");
                   $rw=mysql_fetch_array($sqlww);
                   $rdb=$rw["db"];
                   echo $rdb."<br>";*/

                }
                $mstart=$y1."-".$m."-01";
                $myear=date('m/Y',strtotime($mstart));
                $yy=date('y',strtotime($mstart));
                $mname=date('M',strtotime($mstart));



                $grosssubtot=0;
                $pfsubtot=0;
                $esisubtot=0;
                $othallowsubtot=0;
                $compexps=0;
                $totalexps=0;
                $diff=0;
                $gsdiff=0;
                $pfdiff=0;
                $esidiff=0;
                $difftotal=0;

                $year=$_REQUEST["year"];
               // echo ("select * from db_monthlywage where  month1='$myear'<br>");
                $result1=mysql_query("select * from db_monthlywage where  month1='$myear'");


               $numrows=mysql_num_rows($result1);
                if($numrows>0)
                {
                  while($row=mysql_fetch_array($result1))
                  {
                     $GrossAmt=$row["GrossAmt"];
                     $pf=$row["pf"];
                     $esi=$row["esi"];
                     $Add_OtherAllowance=$row["Add_OtherAllowance"];

                     $grosssubtot=$grosssubtot+floatval($GrossAmt);

                     $pfsubtot=$pfsubtot+floatval($pf);
                     $esisubtot=$esisubtot+floatval($esi);

                     $othallowsubtot=$othallowsubtot+floatval($Add_OtherAllowance);
                  }

                }
                $compexps=$pfsubtot+$esisubtot;
                $totalexps=$grosssubtot+$compexps+$Add_OtherAllowance;

                $diff=$diff1-$totalexps;
                $gsdiff=$gsdiff1-$grosssubtot;
                $pfdiff=$pfdiff1-$pfsubtot;
                $esidiff=$esidiff1-$esisubtot;

                $difftotal=$gsdiff+$pfdiff+$esidiff;

                 ?>
                    <tr>
                        <td style="text-align: left;"><?php echo $i; ?></td>
                        <td style="text-align: left;"><?php echo $mname."-".$yy; ?></td>
                        <td><?php echo $numrows; ?></td>
                        <td><?php echo number_format($grosssubtot,2); ?></td>
                        <td><?php echo number_format($pfsubtot,2); ?></td>
                        <td><?php echo number_format($esisubtot,2); ?></td>
                        <td><?php echo number_format($compexps,2); ?></td>
                        <td><?php echo number_format($othallowsubtot,2); ?></td>
                        <td><?php echo number_format($totalexps,2); ?></td>
                        <td><?php echo number_format($diff,2); ?></td>
                        <td><?php echo number_format($gsdiff,2); ?></td>
                        <td><?php echo number_format($pfdiff,2); ?></td>
                        <td><?php echo number_format($esidiff,2); ?></td>
                        <td><?php echo number_format($difftotal,2); ?></td>
                    </tr>
                 <?php

                 $diff1=$totalexps;
                 $gsdiff1=$grosssubtot;
                 $pfdiff1=$pfsubtot;
                 $esidiff1=$esisubtot;

               $grosstotal=$grosstotal+$grosssubtot;
               $pftotal=$pftotal+$pfsubtot;
               $esitotal=$esitotal+$esisubtot;
               $comptotal=$comptotal+$compexps;
               $othrtotal=$othrtotal+$othallowsubtot;
               $totalexpstotal=$totalexpstotal+$totalexps;
               $dtotal=$dtotal+$diff;
               $gstotal=$gsdifftotal+$gsdiff;
               $pfdifftotal=$pfdifftotal+$pfdiff;
               $esidifftotal=$esidifftotal+$esidiff;
               $difftotal2=$difftotal2+$difftotal;
               $m=$m+1;
             }
             ?>
             <tr>
                <td colspan="3" style="text-align: right;padding-right: 10px;"><b>Total</b></td>
                <td><b><?php echo number_format($grosstotal,2); ?></b></td>
                <td><b><?php echo number_format($pftotal,2); ?></b></td>
                <td><b><?php echo number_format($esitotal,2); ?></b></td>
                <td><b><?php echo number_format($comptotal,2); ?></b></td>
                <td><b><?php echo number_format($othrtotal,2); ?></b></td>
                <td><b><?php echo number_format($totalexpstotal,2); ?></b></td>
                <td><b><?php echo number_format($dtotal,2); ?></b></td>
                <td><b><?php echo number_format($gstotal,2); ?></b></td>
                <td><b><?php echo number_format($pfdifftotal,2); ?></b></td>
                <td><b><?php echo number_format($esidifftotal,2); ?></b></td>
                <td><b><?php echo number_format($difftotal2,2); ?></b></td>
             </tr>
         </tbody>
        </table>
    </center>
   </body>
   </html>
   <?php
   mysql_close($link2);
}
?>
