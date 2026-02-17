<?php
      if(!isset($_SESSION))
    {
        session_start();
                //ob_start();
      }
        $company_name=$_SESSION['COMPANY_NAME'];

        $month=$_SESSION['MONTH'];
       // echo  $month;
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ('01-'.$month.'-'.$year);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        //$num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
        $num_of_days =date('t',strtotime('01-'.$month.'-'.$year));
        // echo $monthsql;

     include('dbconnection.php');
     // include('paging.php');
     $PMTMP=$_REQUEST['PMTMP'];
     $branch=$_REQUEST['branch'];
     $flag=$_REQUEST['flag'];
     $oper=$_REQUEST['oper'];
     $sql201=mysql_query("select * from db_companymaster where city='$branch' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];


   $month=$_REQUEST["month"];
   $year=$_REQUEST["year"];
   $month1=$_REQUEST["month1"];
   $year1=$_REQUEST["year1"];
   $fromdate="01-".$month."-".$year;
   $todate="01-".$month1."-".$year1;
   $y1=substr($year,0,4);
   $suby1=substr($year,5,7);
   $y1=intval($y1);
   $y2=$y1+1;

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
     ?>
     <? $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
        $row2=mysql_fetch_array($sql2);


     
   

   
   $fromdate=date("01-m-Y",strtotime($fromdate));
   $todate=date("t-m-Y",strtotime($todate));
   // include('paging.php');
   
   
    if($oper=='viewreport')
    {
        
        // for($i=1;$i<=12;$i++)
        //echo $fromdate."--".$todate;
      if(strtotime($todate)<strtotime($fromdate))
      {
        ?>
        <script type="text/javascript">
          alert("Please Select Correct Year Month !");
          window.close();
        </script>
        <?php
      }
          $fromdate1=$fromdate;
          $dbcondt='';
          $branchsql='';
          if($branch!='')
          {
            $branchsql=" and e.BranchName='".$branch."'";
          }

        while(strtotime($fromdate1)<=strtotime($todate))
             {
              
              if($dbcondt!=date("Y",strtotime($fromdate1)))
              {
                 $dbcondt=date("Y",strtotime($fromdate1));
                 $link2 = mysql_connect('localhost','root','',false,196608);
                 if($_SESSION["status"]=='PMT')
                 {
                      $db = mysql_select_db('payroll'.$dbcondt);
                      // echo 'payroll'.$dbcondt."<br>";
                 }
                 else
                 {
                      $db = mysql_select_db('payroll'.$dbcondt.'_tmp');
                      //echo 'payroll'.$y1.'_tmp';
                 }
              }
              $month_in_num=date("m", strtotime($fromdate1));
              $yearsqlset=date("Y", strtotime($fromdate1));
              $yearsqlset=date("Y", strtotime($fromdate1));
              $monthsql=$month_in_num."/".$yearsqlset;
              $datesql=$yearsqlset."-".$month_in_num."-"."01";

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
                $monthshow=date("M",strtotime($fromdate1));
                $yearshow=date("Y",strtotime($fromdate1));
?>
 <body>
    <center>
        <table   style="width: 80%;font-family: Verdana;border-collapse: collapse;" cellpadding="2px" border="1">
        <thead >
            <tr style="border: none;">
                <th colspan="15" style="border: none;"><h1>Salary difference report </h1></th>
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
                
                  
          <tr><td colspan="24" align="center">For the month : <? echo $monthshow;?> / <? echo $yearshow;?></td></tr>
                  
                
           <tr  border="1">
                <th>EMPLOYEE NAME</th>
                <th >NO OF DAYS PRESENT</th>
                <th >GROSS SALARY</th>
                <th>Actual Wage</th>
                <th >PF Deduction</th>
                
            </tr>
        </thead>
        <?
                $sql1=mysql_query("select e.Name,m.Present,m.leave1,m.Holiday,m.GrossAmt,m.pf,m.Add_Arrears,m.MonthlyWage from  db_employeemaster e,db_monthlywage m  where e.CompanyName='$company_name' and m.month1='$monthsql' and e.Status='$user' and (e.leftdt IS NULL or e.leftdt >= '$datesql' or e.leftdt='0000-00-00') and e.id=m.id $branchsql order by e.id ");
                $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
      while($row1=mysql_fetch_array($sql1))
      {
         

       $MonthlyWage=$row1['MonthlyWage'];
       $rates=$Add_Arrears + $MonthlyWage;
       $Present=$row1['Present'];
       $leave1=$row1['leave1'];
       $Holiday=$row1['Holiday'];
       // $Weeklyoff=$row1['Weeklyoff'];
       $total_attendance=$Present+$leave1+$Holiday;//+$Weeklyoff commented as requested

      
        ?>
        <tr  border="1">
                <td ><? echo $row1['Name'];?> </td>
                <td ><? echo $total_attendance;?></td>
                <td><?echo $row1['GrossAmt'];?></td>
                <td ><?echo number_format($rates,2,".","");?></td>
                <td ><? echo $row1['pf'];?></td>
                
            </tr>
<?php
      }
    }
      ?>
      </table>
      <br>
      <br>
<?php
$fromdate1=date("d-m-Y",strtotime($fromdate1."+ 1 month"));
}
}
?>
