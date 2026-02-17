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
            $q=trim($q);         */
            //echo "Select * from db_employeemaster where companyname='$company_name' and Name like '$term%' and Status='$user' order by Name";
            //echo ("Select * from db_employeemaster where companyname='$company_name' and Name like '$term%'  order by Name");
            $result3=mysql_query("Select * from db_employeemaster where companyname='$company_name' and Name like '$term%'  order by Name");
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
        $sql1=mysql_query("select * from db_employeemaster where id='$empid' and Status='$user' ");
        $row1=mysql_fetch_array($sql1);
        $Name=$row1['Name'];
        $Status=$row1['Status'];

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
     <tr><th colspan="6" align="center">OVER TIME REGISTER FOR THE MONTH : <?echo $month;?></th></tr>
     <tr><th colspan="6" align="center">EMPLOYEE CODE AND NAME : <?echo $empid;?> / <?echo $Status;?> / <?echo $Name;?></th></tr>
 <tr><td colspan="6">---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     <tr>
     <td align="center">DATE</td>
     <td align="center">OVER TIME</td>
     <td align="center">DATE</td>
     <td align="center">OVER TIME</td>
     <td align="center">DATE</td>
     <td align="center">OVER TIME</td>
     </tr>
 <tr><td colspan="6">---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>

 <?
 $totalotdata=0;
               //echo "select * from db_monthlyattendance where ID='$empid' and Month='$monthsql' and OT_Data > 0 order by date1";
  $sql2=mysql_query("select * from db_monthlyattendance where ID='$empid' and Month='$monthsql' and OT_Data > 0 order by date1");
  $num2=mysql_num_rows($sql2);
    $i=1;
  while($row2=mysql_fetch_array($sql2))
  {  
       $j=$i%3;
       if($j==1)
       {
           ?>
           <tr>
           <?
       }
               $daydate=$row2['date1'];
               $totaldate=$daydate."/".$month_in_num."/".$year;
               $OT_Data=$row2['OT_Data'];
               $totalotdata=$totalotdata+$OT_Data;
       ?>
       <td  align="center"><?echo $totaldate;?></td><td align="center"><?echo number_format($OT_Data,2);?></td>
       <?
      if($j==0)
      {
              ?>
                    </tr>
              <?
      }
      $i++;
  }
 $sql3=mysql_query("select distinct a.id,a.name,a.companyname,a.branchname,a.OT_Data,a.today_date,a.month,a.timesheet,b.Staff_Worker
                     from db_dailyattendance a, db_employeemaster b where a.id=b.id and month='$monthsql' and OT_Data>0 and a.id='$empid' and b.Status='$user' ");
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
               $Staff_Worker=$row3['Staff_Worker'];

               $totaldate=$daydate."/".$month_in_num."/".$year;
               $OT_Data=$row3['OT_Data'];
               $totalotdata=$totalotdata+$OT_Data;
       ?>
       <td  align="center"><?echo $totaldate;?></td>
       <td align="center"><?echo number_format($OT_Data,2);?></td>
       <?
      if($j==0)
      {
              ?>
                    </tr>
              <?
      }
      $i++;
  }


 ?>


     <tr><td colspan="6">--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
        <tr>
         <td>GRAND TOTAL</td><td align="left"><?echo number_format($totalotdata,2);?></td><td></td> <td></td> <td></td><td align="right"></td>
        </tr>
     <tr><td colspan="6">---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
     </thead>
     </table>

<?
}
?>