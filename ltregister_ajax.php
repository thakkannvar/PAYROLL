<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

        $monthsql=$month_in_num."/".$year;
        include('dbconnection.php');
        include('paging.php');
        $empid=$_REQUEST['empid'];

        $oper=$_REQUEST['oper'];

        if($oper=='getsubcode')
        {
            $term = strip_tags(substr($_GET['searchit'],0, 100));
            $term = mysql_escape_string($term);
           /*$q = strtolower($_GET["q"]);
            if($q==" ")
            {
                $q="";
            }
            $q=trim($q);
            //echo "Select dwgno from db_mdrawingmaster where (upper(dwgno) Like '$q%' or lower(dwgno) like '$q%') order by dwgno";*/
            $result3=mysql_query("Select * from db_employeemaster where companyname='$company_name' and id ='$empid' order by Name");
            $n=mysql_num_rows($result3);
            $str="<select size='10' class='select-list'  id='selectcompanyname' name='selectcompanyname' onchange='setfield(this.value);' style='width:300px;'>";
            if($n>0)
            {
                while($rs=mysql_fetch_array($result3))
                {
                        $id=$rs['id'];
                        $name=$rs['Name'];
                        //echo "$name\n";
                        $str.="<option value='$id'>$name--$id</option>";
                }
            }
            else
            {
                //echo "No Records Found.";
                $str.="<option value='-1'>No Records Found.</option>";
            }
            $str.="</select>";
            echo "$str";
        }

        if($oper=='viewdetails')
        {
          $result3=mysql_query("Select * from db_employeemaster where companyname='$company_name' and id ='$empid' order by Name");
          while($rs=mysql_fetch_array($result3))
                {
                        $name=$rs['Name'];
                }
        $sq202=mysql_query("select * from db_companymaster where companyname='$company_name'");
        $row202=mysql_fetch_array($sq202);
        $address = $row202['address'];
?>
 <style type="text/css">
            tr:hover
           {
                    background-color:#C4E1FF;
           }

          </style>
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="6" align="center"> <?echo $company_name;?></th></tr>
     <tr><th colspan="6" align="center"> <?echo $address;?></th></tr>
     <tr><th colspan="6" align="center">LATE TIME REGISTER FOR THE MONTH : <?echo $month;?>/<?echo $year;?></th></tr>
     <tr><th colspan="6" align="center">EMPLOYEE CODE AND NAME <?echo $empid;name?> --- <?echo $name;?></th></tr>
 <tr><td colspan="6">--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     <tr>
     <td align="center">DATE</td>
     <td align="center">OVER TIME</td>
     <td align="center">DATE</td>
     <td align="center">OVER TIME</td>
     <td align="center">DATE</td>
     <td align="center">OVER TIME</td>
     </tr>
     <tr>
     <td></td>
     <td align="center">(D)   (S)</td>
     <td></td>
     <td align="center">(D)   (S)</td>
     <td></td>
     <td align="center">(D)   (S)</td>
     </tr>
 <tr><td colspan="6">--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>

 <?
 $totaldouble=0;
 $totalsingle=0;
 $grandtotal=0;
 //echo "select * from db_monthlyattendance where ID='$empid' and Month='$monthsql' and (LTSingle_Data > 0 or LTDouble_Data > 0) order by date1";
  $sql2=mysql_query("select * from db_monthlyattendance where ID='$empid' and Month='$monthsql' and (LTSingle_Data > 0 or LTDouble_Data > 0) order by date1");
  $num2=mysql_num_rows($sql2);
    $i=1;
  while($row2=mysql_fetch_array($sql2))
  {
   $j=$i%3;
       if($j==1)
       {
       ?>

       <tr>
       <?}
               $daydate=$row2['date1'];
               $totaldate=$daydate."/".$month_in_num."/".$year;
               $LTDouble_Data=$row2['LTDouble_Data'];
               $LTSingle_Data=$row2['LTSingle_Data'];
               $totaldouble=$totaldouble+$LTDouble_Data;
               $totalsingle=$totalsingle+$LTSingle_Data;

       ?>

       <td  align="center"><?echo $totaldate;?></td><td align="center"><?echo $LTDouble_Data;?>&nbsp;&nbsp;&nbsp;<?echo $LTSingle_Data;?></td>
      <?if($j==0)
          {
        ?>
       </tr>
       <?
           }
  $i++;}



   $sql3=mysql_query("select distinct a.id,a.name,a.companyname,a.branchname,a.LTDouble_Data,LTSingle_Data,a.today_date,a.month,a.timesheet,b.Staff_Worker
                     from db_dailyattendance a, db_employeemaster b where a.id=b.id and month='$monthsql' and (LTSingle_Data > 0 or LTDouble_Data > 0) and a.id='$empid' and b.Status='$user'");
  $num3=mysql_num_rows($sql3);
  $i=1;
  while($row3=mysql_fetch_array($sql3))
  {
       $j=$i%3;
       if($j==1)
       {
           ?>
                    <tr>
           <?
       }

               $daydate=$row3['today_date'];
               $totaldate=$daydate."/".$month_in_num."/".$year;
               $LTDouble_Data=$row3['LTDouble_Data'];
               $LTSingle_Data=$row3['LTSingle_Data'];
               $totaldouble=$totaldouble+$LTDouble_Data;
               $totalsingle=$totalsingle+$LTSingle_Data;
       ?>
       <td  align="center"><?echo $totaldate;?></td><td align="center"><?echo $LTDouble_Data;?>&nbsp;&nbsp;&nbsp;<?echo $LTSingle_Data;?></td>
       <?
      if($j==0)
      {
              ?>
                    </tr>
              <?
      }
      $i++;
  }
        $grandtotal=$totaldouble + $totalsingle;

 ?>

     <tr><td colspan="6">---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
        <tr>
         <td>GRAND TOTAL&nbsp;&nbsp;<?echo $grandtotal;?></td><td>LT DOUBLE DATA</td><td><?echo $totaldouble;?></td> <td>LT SINGLE DATA</td> <td><?echo $totalsingle;?></td><td align="right"></td>
        </tr>
     <tr><td colspan="6">---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     </thead>
     </table>

<?
}

?>