<?php
set_time_limit(0);
	    if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
     include('dbconnection.php');
     include('paging.php');

     ?>
      <style>
      .break
      {
         page-break-before: always;

      }

      </style>
     <?
     ////////govind done for form14  leave register code
       //PMT click

        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
        $month1='01/'.$year;
        $month12='12/'.$year;

        $monthsql=$month_in_num."/".$year;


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
        $result3=mysql_query("Select * from db_employeemaster where companyname='$company_name' and Name like '$term%' and Status='$user' order by Name asc");
        $n=mysql_num_rows($result3);
        $str="<select size='10' class='select-list' id='selectemp' name='selectemp'  style='width:300px;'>";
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
    else if($oper=='viewhistory')
    {
       $employeeid=$_REQUEST["employeeid"];
       $all=$_REQUEST["all"];

      $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
      $row2=mysql_fetch_array($sql2);
      $address=$row2['address'];
        ?>
        <style type="text/css">
           .header {
             text-align: right;
           }
           .result{
             text-align: left;
             font-weight: bold;
           }
           .myclass{
             text-align: right;
             border-right: 1px dotted #333;
             height: 23px;
           }
           .myclass1
           {
             page-break-after: always;
           }
           *{
             font-family: Verdana;
             font-size: 12px;
           }
           tr td{
             border-left: 1px solid;
             border-bottom: 1px solid;
             padding-left: 2px;
           }
            tr:hover{
                    background-color:#C4E1FF;
           }
      </style>
     <table width=820px align='center' cellpadding=0px border=0 cellspacing=0 style='empty-cells:show;'>
      <thead>
        <tr>
        <td colspan="15"  style="border: none;empty-cells:show;" cellpadding=0px border=0 cellspacing=0>
            <table width="100%;">
               <tr>
                    <td colspan=15 align='center' style="font-size: 14px;border: none;font-size: 20px;">Employee Details Reoprt</td>
               </tr>
               <tr>
                  <td class='header' style="border: none;">Name of the Establishment: &nbsp;</td>


                  <td colspan='13' style="border: none;"><b><?php echo $_SESSION['COMPANY_NAME'];?> </b> </td>

                  <td style="border: none;">Report Date: <?php echo date("d-M-Y"); ?></td>
              </tr>
              <tr>

                  <td style="border: none;">&nbsp;&nbsp;</td>
                  <td  colspan="14" style="border: none;"><?php echo  $address;?></td>
              </tr>
            </table>
        </td>
        </tr>
          <tr>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">SL No</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;" >ID</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Employee Name</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Branch Name</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Basic+DA</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 2px solid #333;text-align: center;font-weight: bold;">Month/Year</td>
        </tr>
        </thead>
          <tbody>
          <?php

                $currentyear=(int)$year;
                $oldyear=2014;
                $length=$currentyear-$oldyear;
                $dbname="payroll";
                $sql="";
                $slno=1;
                for($i=0;$i<=$length;$i++)
                {
                    $db=$dbname."".$oldyear."_tmp";
                    if($all==0)
                    {
                      $sql="SELECT id,name1,branchname,basic+da as basicda,(SELECT month1 FROM ".$db.".db_monthlywage a WHERE a.id=db_monthlywage.id AND a.basic=db_monthlywage.basic AND a.da=db_monthlywage.da ORDER BY month1 LIMIT 1) AS monthyear FROM ".$db.".db_monthlywage where id='$employeeid'  GROUP BY id,NAME1,branchname,basic+da ORDER BY id,month1";
                    }
                    else
                    {
                       $sql="SELECT id,name1,branchname,basic+da as basicda,(SELECT month1 FROM ".$db.".db_monthlywage a WHERE a.id=db_monthlywage.id AND a.basic=db_monthlywage.basic AND a.da=db_monthlywage.da ORDER BY month1 LIMIT 1) AS monthyear FROM ".$db.".db_monthlywage  GROUP BY id,NAME1,branchname,basic+da ORDER BY id,month1";
                    }
                    //$result=mysql_query("SELECT id,name1,branchname,basic+da as basicda ,(SELECT month1 FROM payroll2016.db_monthlywage a WHERE a.id=db_monthlywage.id AND a.basic=db_monthlywage.basic AND a.da=db_monthlywage.da ORDER BY month1 LIMIT 1) AS monthyear FROM payroll2016.db_monthlywage where id='$employeeid'  GROUP BY id,NAME1,branchname,basic+da ORDER BY id,month1");
                    $result=mysql_query($sql);

                      while($row=mysql_fetch_array($result))
                      {
                          $id=$row["id"];
                          $name1=$row["name1"];
                          $branchname=$row["branchname"];
                          $basicda=$row["basicda"];
                          $monthyear=$row["monthyear"];
                          ?>
                            <tr>
                                <td><?php echo $slno; ?></td>
                                <td><?php echo $id; ?></td>
                                <td><?php echo $name1; ?></td>
                                <td><?php echo $branchname; ?></td>
                                <td style="text-align: right;"><?php echo $basicda; ?></td>
                                <td style="border-right: 1px solid;text-align: center;"><?php echo $monthyear; ?></td>


                            </tr>
                          <?php
                        $slno++;
                      }

                   $oldyear++;
                }
          ?>
          </tbody>
   </table>
          <?php
    }


?>