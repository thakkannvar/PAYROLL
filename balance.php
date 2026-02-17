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
        $todate=$_REQUEST['todate1'];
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

    // echo "select * from db_companymaster where city='$branch'";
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
     <tr><th colspan="6" align="center"><?php echo $company_name;?></th></tr>
     <tr><th colspan="6" align="center"><?php echo $address;?></th></tr>
     <tr><th colspan="6" align="center"><h1>CURRENT LEAVE BALANCE</h1></th></tr>
     <tr><td colspan="6" align="center">AS ON Date : <? echo $day;?> /<? echo $month;?> / <? echo $year;?></td></tr>
     <!-- <tr><td colspan="6" align="left">Branch : <?php echo $branch ;?> &nbsp;&nbsp;&nbsp; <?php echo "PF NO: KN/HBL/".$pfno ;?> &nbsp;&nbsp;&nbsp; <?php echo  "ESI NO: ".$esino ;?></td></tr> -->
     <tr>
     <td style="border: 1px solid;width: 50px;"><b>ID</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Name</b></td>

     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b>Balance PL</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b>Balance CL</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b>Basic+DA</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b>Per Day(Basic+DA)</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b>Encashment</b></td>

     </tr>
     </thead>
     <tbody>

      <?


      //echo("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID  and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' order by e.id");
      $sql1=mysql_query("select * from db_employeemaster  where (LeftDate is null or LeftDate='0000-00-00' or LeftDate>='$todate') and CompanyName='$company_name' and Status='$user' order by BranchName,id");
      //echo "select * from db_employeemaster  where  CompanyName='$company_name' and Status='$user' order by id";
      $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
        $tempbranch='';
      while($row1=mysql_fetch_array($sql1))
      {


       $OpeningPL=$row1['OpeningPL'];
       $OpeningCL=$row1['OpeningCL'];
       /*$OpeningML=$row1['OpeningML'];
       $OpeningCL=$row1['OpeningCL'];*/
       $CreditPL=$row1['CreditPL'];
       $CreditCL=$row1['CreditCL'];
       $BranchName=$row1['BranchName'];
        $id=$row1['id'];

      // echo ("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id ='$id' and Month<'$monthsql' and companyname='$company_name'<br>");
       $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id ='$id' and SUBSTRING(MONTH,1,2) < SUBSTRING('$monthsql',1,2) and companyname='$company_name'");


       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];
        $sql212=mysql_query("SELECT *  FROM  monthlychildattend WHERE id ='$id' and Month='$monthsql' and companyname='$company_name'");
       // echo("SELECT *  FROM  monthlychildattend WHERE id ='$id' and Month='$monthsql' and companyname='$company_name'<br>");
       $row2121=mysql_fetch_array($sql212);
       $pl=0;
       $day=date("d",strtotime($todate));
       for($i=1;$i<=$day;$i++)
       {
          //$i=str_pad($i,2,'0',STR_PAD_LEFT);
          if($row2121['D'.$i]=='PL')
          {
            $pl++;
          }
      if($row2121['D'.$i]=='PL/2')
          {
            $pl+=0.5;
          }
       }
       if($pl!=0)
       {
        $EnjoyedPL+=$pl;
       }
       //echo $EnjoyedPL."--".$pl."<br>";

      //echo("SELECT Basic,DA FROM db_empsalary_log WHERE emp_id='$id' AND companyname='$company_name' and modifydate<=$todate  ORDER BY  modifydate DESC LIMIT 1<br>");
      $sql212=mysql_query("SELECT Basic,DA FROM db_empsalary_log WHERE emp_id='$id' AND companyname='$company_name' and modifydate<='$todate'  ORDER BY  modifydate DESC LIMIT 1");
     $row212=mysql_fetch_array($sql212);
     $Basic=$row212["Basic"];
     $DA=$row212["DA"];
        $total=$Basic+$DA;
        $perday=$total/26;

       $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;
//echo $BalancePL."=".$OpeningPL."+".$CreditPL." - ".$EnjoyedPL."---".$id."<br/>";
       if($BalancePL>0)
       {
          $encash=$perday*$BalancePL;
       }
       else
       {
          $encash=0;
       }


       //Bal_PL and Bal_CL
        $sql21=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  payroll$year.monthlychildattend WHERE id ='$id' and SUBSTRING(MONTH,1,2) <= SUBSTRING('$monthsql',1,2) and companyname='$company_name'");

       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];

       //CODE FOR LEAVE
       //echo " $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;  <br/>";
        $BalancePL1=$OpeningPL + $CreditPL - $EnjoyedPL;

         $sql212=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  payroll$year.monthlychildattend WHERE id ='$id' and SUBSTRING(MONTH,1,2) <= SUBSTRING('$monthsql',1,2) and companyname='$company_name'");


       $row212=mysql_fetch_array($sql212);
       $EnjoyedCL=$row212['EnjoyedCL'];
        $BalanceCL1=$OpeningCL + $CreditCL - $EnjoyedCL;
       //$BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

       if(trim($tempbranch)!=trim($BranchName))
       {
        ?>
          <tr>
            <td colspan="6" style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;"><b><?php echo $BranchName?><b></td>
          </tr>        
        <?php
        $tempbranch=$BranchName;
       }
      ?>
     <tr>
     <td  style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;"><?echo $row1['id'];?></td>
     <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $row1['Name'];?></td>


       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $BalancePL1; ?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo $BalanceCL1; ?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo number_format($total,0,".",""); ?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo number_format($perday,0,".",""); ?></td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;"><?echo number_format($encash,0,".",""); ?></td>

     </tr>
      <?
      }

      }

    ?>
     </tbody>
     </table>
     <?


     ?>