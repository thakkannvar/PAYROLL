<?php
if(!isset($_SESSION))
{
    session_start();
}
$oper=$_REQUEST['oper'];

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

   $branch=$_REQUEST["branch"];
   $year=$_REQUEST["year"];
   $y1=substr($year,2,4);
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
          <script type="text/javascript" src="js/annualreturns.js"></script>
          <style type="text/css">
            tr:hover
           {
                    background-color:#C4E1FF;
           }

          </style>
    </head>
    <body>
    <center>
        <table   style="width: 80%;font-family: Verdana;border-collapse: collapse;" border="1">
        <thead >
            <tr style="border: none;">
                <th colspan="15" style="border: none;"><h1>Female Working Days For The Year </h1></th>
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
                <th style="width: 20%;">Name Of The Employess</th>
                <th style="width: 6%;"><?php echo "Jan- $y1";  ?></th>
                <th style="width: 6%;"><?php echo "Feb- $y1";  ?></th>
                <th style="width: 6%;"><?php echo "Mar- $y1";  ?></th>
                <th style="width: 6%;"><?php echo "Apr- $y1";  ?></th>
                <th style="width: 6%;"><?php echo "May- $y1";  ?></th>
                <th style="width: 6%;"><?php echo "Jun- $y1";  ?></th>
                <th style="width: 6%;"><?php echo "Jul- $y1";  ?></th>
                <th style="width: 6%;"><?php echo "Agu- $y1";  ?></th>
                <th style="width: 6%;"><?php echo "Sep- $y1";  ?></th>
                <th style="width: 6%;"><?php echo "Oct- $y1";  ?></th>
                <th style="width: 6%;"><?php echo "Nov- $y1";  ?></th>
                <th style="width: 6%;"><?php echo "Dec- $y1";  ?></th>
                <th style="width: 6%;"><b>Total</b></th>

            </tr>
        </thead>
        <tbody>
             <?php
              $facworkingdays='0';

                 $Status=$_SESSION["status"];

                 $no=1;
                 $mct=0;
                 $gtotal=0;
                 $rowtotal2=0;
             //$result1=mysql_query("select a.*,b.sex as sex from db_monthlywage a,db_employeemaster b where a.id=b.id and a.month1='$myear' and a.CompanyName='$company_name'");
               $i=0;
/*                  $result1=mysql_query("select a.Name1 as Name from db_monthlywage a,db_employeemaster b where a.id=b.id and b.Sex='F'");
                  $numrows=mysql_num_rows($result1);
                  if($numrows>0)
                  {
                       while($row=mysql_fetch_array($result1))
                       {
                          $cname =$row['Name'];
*/
                 if($branch=="")
                 {
                    $result=mysql_query("select  Name,id from db_employeemaster where  sex='F' and CompanyName='$company_name' and Status='$Status' order by id");
                 }
                 else
                 {
                   //echo ("select  Name,id from db_employeemaster where  sex='F' and CompanyName='$company_name' and BranchName='$branch' order by Name"); 
                    $result=mysql_query("select  Name,id from db_employeemaster where  sex='F' and CompanyName='$company_name' and BranchName='$branch' and Status='$Status' order by id");
                 }
                        while($row=mysql_fetch_array($result))
                        {

                                        $name=$row['Name'];
                                        $id=$row['id'];

                            static $hhh=0;

                             $m=01;
                             $j=0;
                            $rowtotal=0;
                           for($i=0;$i<12;$i++)
                           {

                              $mstart=$year."-".$m."-01";
                              $myear=date('m/Y',strtotime($mstart));
                              $yy=date('y',strtotime($mstart));
                              $mname=date('M',strtotime($mstart));

                          //-------------------------------------
                              $result8=mysql_query("select * from db_monthlywage where Name1='$name' and month1='$myear' ");
                               $numrows8=mysql_num_rows($result8);

                                 if($numrows8>0)
                                   {
                                      $result2=mysql_query("select  sum(a.Present) as Present from db_monthlywage a,db_employeemaster b where  a.id=b.id and a.month1='$myear' and b.sex='F' and a.Name1='$name' ");
                                       // echo "select  a.Present from db_monthlywage a,db_employeemaster b where a.id=b.id and a.month1='$myear' and b.sex='F' and a.Name1='$name'  ";
                                      //  echo "<br>";
                                       // echo "select a.Present from db_monthlywage a,db_employeemaster b where a.id=b.id and a.month1='$myear'  and a.Name1='$cname'";
                                       $numrows1=mysql_num_rows($result2);

                                       if($numrows1>0)
                                          {

                                            $row1=mysql_fetch_array($result2);

                                               $rowtotal=$rowtotal+$row1['Present'];
                                               $data[$j]['value']=$row1['Present'];
                                              //$data[$j]['total']=$data[$j]['total'] + $row1['Present'];
                                               //$data[$j]['name']=$row1['Name1'];

                                              // echo $data[$j]['value'];


                                            }
                                 }
                             //----------------------------------------------------------------------
                               /* $result2=mysql_query("select  a.Present from db_monthlywage a,db_employeemaster b where a.id=b.id and a.month1='$myear' and b.sex='F' and a.Name1='$name'  ");
                               // echo "select  a.Present from db_monthlywage a,db_employeemaster b where a.id=b.id and a.month1='$myear' and b.sex='F' and a.Name1='$name'  ";
                              //  echo "<br>";
                               // echo "select a.Present from db_monthlywage a,db_employeemaster b where a.id=b.id and a.month1='$myear'  and a.Name1='$cname'";
                               $numrows1=mysql_num_rows($result2);

                                 if($numrows1>0)
                                    {

                                      while($row1=mysql_fetch_array($result2))
                                      {

                                         $data[$j]['value']=$row1['Present'];

                                         $data[$j]['total']=$data[$j]['total'] + $row1['Present'];
                                         //$data[$j]['name']=$row1['Name1'];
                                         $j++;
                                        // echo $data[$j]['value'];


                                      }
                                    }  */

                                  $j++;

                             $m=$m+1;
                           }
                              /* if($data[0]['value']!="" && $data[1]['value']!="" && $data[2]['value']!="" && $data[3]['value']!="" && $data[4]['value']!="" && $data[5]['value']!="" && $data[6]['value']!="" && $data[7]['value']!="" && $data[8]['value']!="" && $data[9]['value']!="" && $data[10]['value']!="" && $data[11]['value']!="")
                                {
                                  if($data[0]['value']!=0 && $data[1]['value']!=0 && $data[2]['value']!=0 && $data[3]['value']!=0 && $data[4]['value']!=0 && $data[5]['value']!=0 && $data[6]['value']!=0 && $data[7]['value']!=0 && $data[8]['value']!=0 && $data[9]['value']!=0 && $data[10]['value']!=0 && $data[11]['value']!=0)
                                  {*/

                                   $rowtotal2=0;

                                    for($mt=0;$mt<12;$mt++)
                                    {
                                       $rowtotal2+=$data[$mt]['value'];
                                    }
                           ?>

                                        <tr  border="1"  style="text-align: right;">
                                          <td style="text-align: center;"><?php echo $no; ?></td>
                                          <td style="text-align: left;"><?php echo $name;?></td>
                                          <td><?php echo number_format($data[0]['value'],2); ?></td>
                                          <td><?php echo number_format($data[1]['value'],2);  ?></td>
                                          <td><?php echo number_format($data[2]['value'],2); ?></td>
                                          <td><?php echo number_format($data[3]['value'],2); ?></td>
                                          <td><?php echo number_format($data[4]['value'],2); ?></td>
                                          <td><?php echo number_format($data[5]['value'],2); ?></td>
                                          <td><?php echo number_format($data[6]['value'],2); ?></td>
                                          <td><?php echo number_format($data[7]['value'],2); ?></td>
                                          <td><?php echo number_format($data[8]['value'],2); ?></td>
                                          <td><?php echo number_format($data[9]['value'],2); ?></td>
                                          <td><?php echo number_format($data[10]['value'],2); ?></td>
                                          <td><?php echo number_format($data[11]['value'],2);?></td>
                                          <!--<td><?php echo $rowtotal;?></td> -->
                                          <td><?php echo number_format($rowtotal2,2);?></td>


                                      </tr>
                                       <?php


                                    $data[0]['coltotal']+=$data[0]['value'];
                                    $data[1]['coltotal']+=$data[1]['value'];
                                    $data[2]['coltotal']+=$data[2]['value'];
                                    $data[3]['coltotal']+=$data[3]['value'];
                                    $data[4]['coltotal']+=$data[4]['value'];
                                    $data[5]['coltotal']+=$data[5]['value'];
                                    $data[6]['coltotal']+=$data[6]['value'];
                                    $data[7]['coltotal']+=$data[7]['value'];
                                    $data[8]['coltotal']+=$data[8]['value'];
                                    $data[9]['coltotal']+=$data[9]['value'];
                                    $data[10]['coltotal']+=$data[10]['value'];
                                    $data[11]['coltotal']+=$data[11]['value'];

                                    $data[0]['value']=0;
                                    $data[1]['value']=0;
                                    $data[2]['value']=0;
                                    $data[3]['value']=0;
                                    $data[4]['value']=0;
                                    $data[5]['value']=0;
                                    $data[6]['value']=0;
                                    $data[7]['value']=0;
                                    $data[8]['value']=0;
                                    $data[9]['value']=0;
                                    $data[10]['value']=0;
                                    $data[11]['value']=0;
                                    $no++;
                                    $gtotal+=$rowtotal2;

                                 /*     }
                                }*/


          }

                               /*   if($data[0]['value']!="" && $data[1]['value']!="" && $data[2]['value']!="" && $data[3]['value']!="" && $data[4]['value']!="" && $data[5]['value']!="" && $data[6]['value']!="" && $data[7]['value']!="" && $data[8]['value']!="" && $data[9]['value']!="" && $data[10]['value']!="" && $data[11]['value']!="")
                                {
                                  if($data[0]['value']!=0 && $data[1]['value']!=0 && $data[2]['value']!=0 && $data[3]['value']!=0 && $data[4]['value']!=0 && $data[5]['value']!=0 && $data[6]['value']!=0 && $data[7]['value']!=0 && $data[8]['value']!=0 && $data[9]['value']!=0 && $data[10]['value']!=0 && $data[11]['value']!=0)
                                  {*/
             ?>
                                 <tr  border="1" style="text-align: right;">
                                          <td colspan='2' style="text-align: right;"><b>Total</b></td>

                                          <td><?php echo number_format($data[0]['coltotal'],2); ?></td>
                                          <td><?php echo number_format($data[1]['coltotal'],2);  ?></td>
                                          <td><?php echo number_format($data[2]['coltotal'],2); ?></td>
                                          <td><?php echo number_format($data[3]['coltotal'],2); ?></td>
                                          <td><?php echo number_format($data[4]['coltotal'],2); ?></td>
                                          <td><?php echo number_format($data[5]['coltotal'],2); ?></td>
                                          <td><?php echo number_format($data[6]['coltotal'],2); ?></td>
                                          <td><?php echo number_format($data[7]['coltotal'],2); ?></td>
                                          <td><?php echo number_format($data[8]['coltotal'],2); ?></td>
                                          <td><?php echo number_format($data[9]['coltotal'],2); ?></td>
                                          <td><?php echo number_format($data[10]['coltotal'],2); ?></td>
                                          <td><?php echo number_format($data[11]['coltotal'],2);?></td>
                                          <td><?php echo number_format($gtotal,2);?></td>


                                      </tr>
                                      <?php
                                     /* }
                                      }*/
                                  ?>
         </tbody>
        </table>


    </center>
   </body>
   </html>
   <?php
   mysql_close($link2);
}
?>
