<?php
     $oper=$_REQUEST['oper'];
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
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
     $query = mysql_query("select * from db_branchmaster WHERE Name LIKE '$q%' and CompanyName='$company_name' order by Name");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['Sno'];
            $head=$r['Name'];
            echo"$head\n";
          }

}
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
              font-size:10pt;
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
                <th colspan="6"><h1>Salary and Wages Expenses. <?php echo $y1."-".$suby1; ?></h1></th>
            </tr>
             <?php
              if(isset($_REQUEST["allcomp"]))
              {
                ?>
                <tr>
                    <th colspan="6" style="line-height: 10px;"><h3><?php echo "IMPRESSIONS + ELEGANT OFFSET PRINTERS PVT.LTD."; ?></h3></th>
                </tr>
                <?php
              }
              else
              {
                 ?>
                  <tr>
                      <th colspan="6" style="line-height: 10px;"><h3><?php echo $company_name; ?></h3></th>
                  </tr>
                 <?php
                }

                if(isset($_REQUEST["branchname"]))
                {
                     ?>
                    <tr>
                      <th colspan="6" style="font-weight: normal;line-height: 10px;"><?php echo "Branch Name : ".$_REQUEST["branchname"]; ?></th>
                    </tr>
                    <?php
                }
                ?>
        </thead>
        </table>
        <table border="1px" cellspacing="0" cellpadding="0" class="table">
        <thead>
            <tr>
                <th style="width: 7%;">Sl.No.</th>
                <th style="width: 23%;">Month</th>
                <th style="width: 10%;">No. of Emp</th>
                <th style="width: 20%;">Basic Salary</th>
                <th style="width: 20%;">OT</th>
                <th style="width: 20%;">Total</th>
            </tr>
        </thead>
        <tbody>
             <?php
              /*$sqlww=mysql_query("select database() as dbname");
                   $rww=mysql_fetch_array($sqlww);
                    $rdb=$rww["dbname"];
                    echo $rdb."<br>";*/
             $flag=$_REQUEST["flag"];

             $m=04;

             $basictotal=0;
             $ottotal=0;
             $grandtotal=0;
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
                   /*$sqlww=mysql_query("select database() as dbname");
                   $rww=mysql_fetch_array($sqlww);
                    $rdb=$rww["dbname"];
                    echo $rdb."<br>";*/
                }
                $mstart=$y1."-".$m."-01";
                $myear=date('m/Y',strtotime($mstart));
                $yy=date('y',strtotime($mstart));
                $mname=date('M',strtotime($mstart));
                $basicsubtot=0;
                $otsubtot=0;
                $totalsubtot=0;

               if($flag==1)
               {
                  $result1=mysql_query("select * from db_monthlywage where CompanyName='$company_name' and month1='$myear'");  //all branches
               }
               else if($flag==2)
               {
                  $branchname=$_REQUEST["branchname"];
                  $result1=mysql_query("select * from db_monthlywage where CompanyName='$company_name' and month1='$myear' and BranchName='$branchname'");
               }
               else if($flag==3)
               {
                  $year=$_REQUEST["year"];
                  $result1=mysql_query("select * from db_monthlywage where  month1='$myear'");
               }

               $numrows=mysql_num_rows($result1);
                if($numrows>0)
                {
                  while($row=mysql_fetch_array($result1))
                  {
                     $Basic=$row["Basic"];
                     $OTAmount=$row["OTAmount"];
                     $total=floatval($Basic)+floatval($OTAmount);

                     $basicsubtot=$basicsubtot+floatval($Basic);
                     $otsubtot=$otsubtot+floatval($OTAmount);
                     $totalsubtot=$totalsubtot+floatval($total);
                  }
                }
                 ?>
                    <tr>
                        <td style="text-align: left;"><?php echo $i; ?></td>
                        <td style="text-align: left;"><?php echo $mname."-".$yy; ?></td>
                        <td><?php echo $numrows; ?></td>
                        <td><?php echo number_format($basicsubtot,2); ?></td>
                        <td><?php echo number_format($otsubtot,2); ?></td>
                        <td><?php echo number_format($totalsubtot,2); ?></td>
                    </tr>
                 <?php

               $basictotal=$basictotal+$basicsubtot;
               $ottotal=$ottotal+$otsubtot;
               $grandtotal=$grandtotal+$totalsubtot;

               $m=$m+1;
             }
             ?>
             <tr>
                <td colspan="3" style="text-align: right;padding-right: 10px;"><b>Total</b></td>
                <td><b><?php echo number_format($basictotal,2); ?></b></td>
                <td><b><?php echo number_format($ottotal,2); ?></b></td>
                <td><b><?php echo number_format($grandtotal,2); ?></b></td>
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
