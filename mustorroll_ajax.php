<?php
if(!isset($_SESSION)) {
    session_start();
    //ob_start();
}
?>
<style type="text/css">
     tr:hover {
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
$month_in_num=date("m", $month_in_num);
$num_of_days =date('t',strtotime('01-'.$month.''.$year));

// count sundays of the month
$sundays = 0;
for($d=1; $d<=$num_of_days; $d++){
    $ts = strtotime($d."-".$month."-".$year);
    if(date("w", $ts) == 0){ // 0 = Sunday
        $sundays++;
    }
}
$working_days = $num_of_days - $sundays;

$monthsql=$month_in_num."/".$year;
set_time_limit(0);
include('dbconnection.php');
include('paging.php');
$PMTMP=$_REQUEST['PMTMP'];
$branch=$_REQUEST['branch'];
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
<tr><th colspan="37" align="center"><?php echo $company_name;?></th></tr>
<tr><th colspan="37" align="center"><?php echo $address;?></th></tr>
<tr><th colspan="37" align="center"><h1>MUSTER ROLL</h1></th></tr>
<tr><td colspan="37" align="center">For the month : <? echo $month;?> / <? echo $year;?></td></tr>
<tr><td colspan="36" align="left">Branch : <?php echo $branch ;?> &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; </td><td colspan="1" align="right">Page No.</td></tr>
<tr>
<td style="border: 1px solid;width: 50px;"><b>Sr No.</b></td>
<td style="border: 1px solid;width: 50px;"><b>ID</b></td>
<td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Name</b></td>
<? for($i=1;$i<=$num_of_days;$i++) { ?>
    <td align="center" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b><?echo $i;?></b></td>
<? } ?>
<td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Working Days</b></td>
<td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b>Working</b></td>
<td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Leave</b></td>
<td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Holiday</b></td>
<td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Weekly Off</b></td>
<td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Total</b></td>
</tr>
</thead>
<tbody>

<?
if($flag==0)
{
  $sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID  and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' and m.BranchName=e.BranchName order by e.id");

  $num1=mysql_num_rows($sql1);
  if($num1 > 0)
  {
    $col_working_days=0; $col1=0; $col2=0; $col3=0; $col4=0; $col_total=0;
    $m=1;
    while($row1=mysql_fetch_array($sql1))
    {
    ?>
   <tr>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;"><?echo $m;?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;"><?echo $row1['id'];?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Name'];?></td>
    <? for($j=1;$j<=$num_of_days;$j++) { ?>
      <td align="center"  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1[''.$j];?></td>
    <? } 
      $pph=$row1['Working']+$row1['Holiday']+$row1['CL_leave'];

      // echo $pph;


    ?>
<!-- ?> -->
    <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?php echo $working_days; ?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $pph; ?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Leave1'];?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Holiday'];?></td>
    <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['WeeklyOff'];?></td>
    <?
          $dbtotal=$row1['Working']+ $row1['Leave1']+$row1['Holiday']+$row1['WeeklyOff'];
          $dbtotal=number_format((float)$dbtotal, 2, '.', '');
    ?>
    <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $dbtotal;?></td>
   </tr>
    <?
    // accumulate totals
    $col_working_days += $working_days;
    $col1 += $row1['Working'];
    $col2 += $row1['Leave1'];
    $col3 += $row1['Holiday'];
    $col4 += $row1['WeeklyOff'];
    $col_total += $dbtotal;

    $m++;
    }
      ?>
           <tr>
             <td colspan="<?php echo 3+$i?>" style="border-right: 1px solid;border-left: 1px solid; border-bottom: 1px solid;"><b>**GRAND TOTAL**</b></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><b><?echo $col_working_days;?></b></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><b><?echo $col1;?></b></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><b><?echo $col2;?></b></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><b><?echo $col3;?></b></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><b><?echo $col4;?></b></td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;"><b><?echo $col_total;?></b></td>
           </tr>
      <?php
  }
  else
  {
   echo "Records not found";
  }
}
else
{
  // second part (flag != 0)
  $sh=$_REQUEST['sh'];
  if($sh==1)
  {
      $sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user'
      and m.BranchName=e.BranchName   order by e.id");
  }
  else
  {
         $sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user'
         and m.BranchName=e.BranchName order by e.id");
     
  }

$num1=mysql_num_rows($sql1);
if($num1 > 0)
{
  $col_working_days=0; $col1=0; $col2=0; $col3=0; $col4=0; $col_total=0;
  $m=1;
  while($row1=mysql_fetch_array($sql1))
  {
  ?>
 <tr style="height: 34px;">
   <td style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;"><?echo $m;?></td>
   <td style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;"><?echo $row1['id'];?></td>
   <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Name'];?></td>
<?php 
$p_count  = 0; // counter for "P"
$cl_count = 0; // counter for "CL"
$cl1_count = 0; // counter for "CL"
$pl1_count = 0; // counter for "CL"
$a_count = 0; // counter for "CL"
$ml_count = 0; // counter for "CL"
$pl12_count = 0; // counter for "CL"
$ml1_count = 0; // counter for "CL"

for ($j = 1; $j <= $num_of_days; $j++) { 
    $val = $row1['D' . $j];

    // Convert PL → CL
    if ($val == "PL") {
        $val = "CL";
    }

    // count P
    if ($val == "P") {
        $p_count++;
    }
    if ($val == "T") {
        $t_count++;
    }
    // if ($val == "ML") {
    //     $ml_count++;
    // }
if ($val == "A") {
        $a_count++;
    }
    // count CL
    if ($val == "CL") {
        $cl_count++;
    }
    if ($val == "CL/2") 
    {
    $cl1_count += 0.5; // adds 0.5
    } 

   if ($val == "VL") {
        $ml_count++;
    }
    if ($val == "VL/2") {
    $ml1_count += 0.5; // adds 0.5
}
   if ($val == "PL/2") {
    $pl1_count += 0.5; // adds 0.5
}
  if ($val == "P/2") {
    $pl12_count += 0.5; // adds 0.5
}

?>
    <td align="center" style="border-right:1px solid; border-bottom:1px solid;">
        <?php echo $val; ?>
    </td>
<?php 
} 

// after the loop, you can use:



    //    echo $a_count."<br>";       


 $ww=$row1['Working']+$cl_count+$cl1_count+$cl2_count+$cl21_count;
 $hh=$row1['Holiday'];
 $PL_leave=$row1['PL_leave'];
 $CL_leave=$row1['CL_leave'];
 $VL_leave=$row1['VL_leave'];
 $yy=$ww+$hh+$PL_leave;
 $vv=$cl1_count+$pl1_count;
$SS=$a_count+$cl1_count+$pl12_count+$ml1_count;
 // echo $PL_leave."<br>";       


 $TT=$row1['Absent']-$SS;
 ?>
  <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?php echo $working_days ?></td>
  <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $p_count+$cl_count+$cl1_count+$t_count+$ml_count+$ml1_count+$pl12_count;?></td>
  <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $SS;?></td>
  <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Holiday'];?></td>
  <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['WeeklyOff'];?></td>
<td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $p_count+$row1['Holiday']+$row1['WeeklyOff']+$cl_count
+$cl1_count+$SS+$t_count+$ml_count+$pl12_count+$ml1_count;


   $col_working_days += $working_days;
   $col1 += $p_count+$cl_count+$cl1_count+$t_count+$ml_count+$ml1_count;
   $col2 += $SS;
   $col3 += $row1['Holiday'];
   $col4 += $row1['WeeklyOff'];

   $col_total += ($p_count+$row1['Holiday']+$row1['WeeklyOff']+$cl_count+$cl1_count+$SS+$t_count+$ml_count+$ml1_count);
   $m++;
  }   
    ?>
     <tr>
  <td style="border:1px solid;" colspan="2"></td>
  <td style="border:1px solid;"><b>**GRAND TOTAL**</b></td>

  <?php for($j=1;$j<=$num_of_days;$j++) { ?>
      <td style="border:1px solid;"></td>
  <?php } ?>

  <td style="border:1px solid;"><b><?php echo $col_working_days; ?></b></td>
  <td style="border:1px solid;"><b><?php echo $col1; ?></b></td>
  <td style="border:1px solid;"><b><?php echo $col2; ?></b></td>
  <td style="border:1px solid;"><b><?php echo $col3; ?></b></td>
  <td style="border:1px solid;"><b><?php echo $col4; ?></b></td>
  <td style="border:1px solid;"><b><?php echo $col_total; ?></b></td>
</tr>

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
<?
?>
