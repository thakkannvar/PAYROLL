<?php
    include("dbconnection.php");
    $oper=$_REQUEST['oper'];
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $month1=date('m',strtotime($month));
        $monthsql=$month1."/".$year;

        //to calculate no of days in month
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

    if($oper=='updateall')
    {
      $sMonth = "";
      $sql1=mysql_query("select sno from db_month where companyname='$company_name' order by sno");
      $num1=mysql_num_rows($sql1);
      if($num1 <= 0)
      {
       echo "No Month Created or Available to Calculate......";
      }
      else
      {
        $k=$num_of_days;
        $sMonth = $monthsql;
      }
      $sql2=mysql_query("Select * from db_employeemaster where CompanyName='$company_name' order by id");
      while($row12=mysql_fetch_array($sql2))
      {    
        $id=$row12['id'];
        $iPL = 0;
        $iCL = 0;
        $iML = 0;
        //echo "Select * from monthlychildattend where Month='$monthsql' and id='$id'";
        $sql3=mysql_query("Select * from monthlychildattend where Month='$monthsql' and id='$id'");
        $num3=mysql_num_rows($sql3);
        if($num3 > 0)
        {                $row3=mysql_fetch_array($sql3);
                        for($i=1;$i<=$num_of_days;$i++)
                        {
                             if ($row3['D'.$i]=="PL")
                             {
                                $iPL = $iPL + 1;
                             }
                             elseif($row3['D'.$i]=="H-PL" || $row3['D'.$i]=="PL/2")
                             {
                                $iPL = $iPL + 0.5;
                             }
                             if($row3['D'.$i]=="CL")
                             {
                                 $iCL = $iCL + 1;
                             }
                             if($row3['D'.$i]=="H-CL" || $row3['D'.$i]=="CL/2")
                             {
                                  $iCL = $iCL + 0.5;
                             }
                             if($row3['D'.$i]=="ML")
                             {
                                $iML = $iML + 1;
                             }
                             else if($row3['D'.$i]=="H-ML" || $row3['D'.$i]=="ML/2")
                             {
                                 $iML = $iML + 0.5;
                             }
                        }
            $sql5=mysql_query("select * from db_employeemaster where id='$id'");
            $row5=mysql_fetch_array($sql5);
            $EnjoyedPL =$row5['EnjoyedPL'];
            $EnjoyedCL =$row5['EnjoyedCL'];
            $EnjoyedML =$row5['EnjoyedML'];

            $EnjoyedPL = $EnjoyedPL + $iPL;
            $EnjoyedCL = $EnjoyedCL + $iCL;
            $EnjoyedML = $EnjoyedML + $iML;

        /*    echo "update db_employeemaster set EnjoyedPL='$EnjoyedPL',EnjoyedCL='$EnjoyedCL',EnjoyedML='$EnjoyedML' where id='$id'";*/
            $sql4=mysql_query("update db_employeemaster set EnjoyedPL='$EnjoyedPL',EnjoyedCL='$EnjoyedCL',EnjoyedML='$EnjoyedML' where id='$id'");

        }

      }
            if($sql4)
            {
             echo "Leave Updation Process Completed";
            }
            else
            {
             echo "Could not update";
            }
    }
?>