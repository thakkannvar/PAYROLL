<?php
    if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        set_time_limit(0);
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
        $datesql=$year."-".$month_in_num."-"."01";
    //echo "flag".$branch;
     ?>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Monthly Bonus Report</title>

            <style>
      tr:hover { background: #66FFFF; }
      .bordertopright
      {
       border-top: 1px solid;
       border-right: 1px solid;
       font-size: 12px;
       text-align: left;
       height: 18pt;
      }
      .bordertopright1
      {
       border-top: 1px solid;
       border-right: 1px solid;
       font-size: 12px;
       text-align: right;
      }
      .bordertopright2
      {
       border-top: 1px solid;
       border-right: 1px solid;
       font-size: 12px;
       text-align: right;
       width: 70px;
      }
      .firstcell
      {
        border-top:1px solid;
        border-left:1px solid;
        border-right:1px solid;
      }
      .maintable
      {
         width:auto;
         margin:auto 0;
         font-family:Calibri;
         font-size=12px;
         empty-cells:show;
      }
      .maintable td
      {
        font-size:12px;
        padding:0px;
      }
       .allborder1
    {
     border: none;
     padding: 0px;
    }
     .allborder
    {
     border: 1px dotted;
     font-size: 10px;
     padding: 0px;
     height: 15pt;
    }

      </style>
      </head>
      <?php
           include('dbconnection.php');
     include('paging.php');
      ?>
<table class='maintable' border=0 cellspacing=0  id="table2" style="border:solid 1px;margin:0 auto">
  <thead>
      <tr>
          <th class='allborder1' colspan="7" style="text-align: center;"><h1><? echo $company_name;?></h1></th>
      </tr>
      <tr>
          <th class='allborder1' colspan="7" style="text-align: center;"><h2><?php echo "Bonus Report for the Month ".$month;?></h2></th>
      </tr>
      <tr>
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Sno</th>
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Employee Id</th>
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Name</th>
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Branch</th>
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Monthly wage</th>
          <th class='allborder1' style="border-top: 1px dotted;border-right: 1px dotted;">Prof. Tax</th>
          <th class='allborder1' style="border-top: 1px dotted;">Bonus Amount</th>
      </tr>
  </thead>
  <tbody>
<?php
        $i=0;
        $sqlmonthwage=mysql_query("SELECT * from db_monthlywage where month1='$month_in_num/$year' and GrossAmt<>0 and CompanyName='$company_name' order by BranchName;");
        while($sqlmonthwagerow=mysql_fetch_array($sqlmonthwage))
        {
          $i++;
          $id=$sqlmonthwagerow['id'];
          $empname=$sqlmonthwagerow['Name1'];
          
          $grossamount=$sqlmonthwagerow['GrossAmt'];
          $basic=$sqlmonthwagerow['Basic'];
          $da=$sqlmonthwagerow['da'];
          $basicda=$basic+$da;

          $proftax=$sqlmonthwagerow['ProfTax'];
          $branchname=$sqlmonthwagerow['BranchName'];

          $MonthlyWage=$sqlmonthwagerow['MonthlyWage'];
          $Add_Arrears=$sqlmonthwagerow['Add_Arrears'];
          $rates=$Add_Arrears + $MonthlyWage;

          $sql_select=mysql_query("select Bonus from db_companystandards where CompanyName='$company_name'");
          $no=mysql_num_rows($sql_select);
          if($no>0)
          {
            $row12=mysql_fetch_array($sql_select);
            $bonus=$row12['Bonus'];
          }
          $monthlybonus=round(($rates/100)*$bonus);
          if($prevbranch!=$branchname)
          {
            if($i>1)
            {
              ?>
              <tr>
                <td class='allborder1' colspan="4" style="text-align: left;border-top: 1px dotted;"><b>Total</b> </td>
                <td class='allborder1' title="Monthly wage" style="text-align: right;border-top: 1px dotted;border-right: 1px dotted;"><?php echo $ratestot ?></td>
                <td class='allborder1' title="Prof. Tax" style="text-align: right;border-top: 1px dotted;border-right: 1px dotted;"><?php echo $proftaxtot; ?></td>
                <td class='allborder1' title="<?php echo $monthlywage."/".$bonus."%";?>" style="text-align: right;border-top: 1px dotted;"><?php echo number_format($monthlybonustot,2,".",""); ?></td>
              </tr>
               <tr>
                <td class='allborder1' colspan="7" style="text-align: left;border-top: 1px dotted;">&nbsp;</td>
                </tr>
              <?php
              $ratestot=0;
              $proftaxtot=0;
              $monthlybonustot=0;
            }
          ?>
          <tr>
            <td class='allborder1' colspan="7" style="text-align: left;border-top: 1px dotted;"><b><?php echo $branchname; ?></b></td>
          </tr>
          <?php
          }
          ?>
          <tr>
            <td class='allborder1' title="Sno" style="text-align: right;border-top: 1px dotted;border-right: 1px dotted;"><?php echo $i; ?></td>
            <td class='allborder1' title="Employee Id" style="text-align: center;border-top: 1px dotted;border-right: 1px dotted;"><?php echo $id; ?></td>
            <td class='allborder1' title="Name" style="border-top: 1px dotted;border-right: 1px dotted;"><?php echo $empname; ?></td>
            <td class='allborder1' title="Branch" style="border-top: 1px dotted;border-right: 1px dotted;"><?php echo $branchname; ?></td>
            <td class='allborder1' title="Monthly wage" style="text-align: right;border-top: 1px dotted;border-right: 1px dotted;"><?php echo $rates ?></td>
            <td class='allborder1' title="Prof. Tax" style="text-align: right;border-top: 1px dotted;border-right: 1px dotted;"><?php echo $proftax; ?></td>
            <td class='allborder1' title="<?php echo $monthlywage."/".$bonus."%";?>" style="text-align: right;border-top: 1px dotted;"><?php echo number_format($monthlybonus,2,".",""); ?></td>
          </tr>
          <?php
          $ratestot+=$rates;
          $proftaxtot+=$proftax;
          $monthlybonustot+=$monthlybonus;
          $prevbranch=$branchname;
        }
        ?>
        <tr>
                <td class='allborder1' colspan="4" style="text-align: left;border-top: 1px dotted;"><b>Total</b> </td>
                <td class='allborder1' title="Monthly wage" style="text-align: right;border-top: 1px dotted;border-right: 1px dotted;"><?php echo $ratestot ?></td>
                <td class='allborder1' title="Prof. Tax" style="text-align: right;border-top: 1px dotted;border-right: 1px dotted;"><?php echo $proftaxtot; ?></td>
                <td class='allborder1' title="<?php echo $monthlywage."/".$bonus."%";?>" style="text-align: right;border-top: 1px dotted;"><?php echo number_format($monthlybonustot,2,".",""); ?></td>
              </tr>
               <tr>
                <td class='allborder1' colspan="7" style="text-align: left;border-top: 1px dotted;">&nbsp;</td>
                </tr>
?>
  </tbody>
</table>
</html>
