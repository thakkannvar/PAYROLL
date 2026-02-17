<?php
if(!isset($_SESSION))
    {
        session_start();
        //ob_start();
    }
    // $company_name=$_SESSION['COMPANY_NAME'];
    // $user = $_SESSION["status"];
   
    include('dbconnection.php');

 ?>
<style type="text/css">
    tr th{
        border-right: 1px solid;
        border-bottom: 1px solid;
        border-top: 1px solid;
    }
    tr td{
        border-right: 1px solid;
        border-bottom: 1px solid;
        text-align: center;
    }
</style>
                          <table width="60%" style="margin: 0 auto;empty-cells: show;" cellpadding="4px" cellspacing="0">
     <thead>
      <tr>
        <th colspan="5"  style="border:none;font-size: 30px;"><b>Credit Leave Report<b></th>
      </tr>
        <tr>
            <th style="border-left: 1px solid;">ID</th>
            <th>Name</th>
            <th>Branch</th>
            <th>Total Present</th>
           
            <th>Credit PL</th>
          <!--   <th>Enjoyed PL</th>
            <th>Balance PL</th> -->
           
            <th>Credit CL</th>
            <!-- <th>Enjoyed CL</th>
            <th>Balance CL</th> -->
        </tr>
     </thead>
    <?

          $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        //echo $year."$$";
        $user = $_SESSION["status"];
        $empid = $_REQUEST["empid"];
        $branch = $_REQUEST["branch"];
        $str1="";
          if($branch!="")
          {
             $str1=" and b.BranchName='$branch'";
          }
        // $fdate = $_REQUEST["fdate"];
        // $tdate = $_REQUEST["tdate"];
        // $branch = $_REQUEST["branch"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        //$num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
        $month1='01/'.$year;
        $month12=$month_in_num."/".$year;

        $monthsql=$month_in_num."/".$year;



    //echo "select distinct(id) as id from db_monthlywage where companyname = '$company_name' and month1>='$month1'  and month1<= '$month12' order by id";
        if($empid==0)
        {
          $str3 = mysql_query("select distinct(a.id) as id from db_monthlywage a,db_employeemaster b where a.companyname = '$company_name' and a.month1>='$month1' $str1 and a.month1<= '$month12' and a.id=b.id and b.Status='$user' order by id");
          // echo("select distinct(a.id) as id from db_monthlywage a,db_employeemaster b where a.companyname = '$company_name' and a.month1>='$month1' $str1 and a.month1<= '$month12' and a.id=b.id and b.Status='$user' order by id");
        }
        else
        {
            $str3 = mysql_query("select b.id from db_employeemaster b where b.CompanyName = '$company_name'  $str1 and b.id='$empid' and b.Status='$user'");
            //echo("select b.id from db_employeemaster b where a.companyname = '$company_name'  $str1 and b.id='$empid' and b.Status='$user'");
          
        }
   // echo("select distinct(a.id) as id from db_monthlywage a,db_employeemaster b where a.companyname = '$company_name' and a.month1>='$month1'  and a.month1<= '$month12' and a.id=b.id and b.Status='$user' order by id");
    $num1=mysql_num_rows($str3);
      if($num1>0)
      {
      while($row1=mysql_fetch_array($str3))
      {
        $id=$row1['id'];
        $L1 = "-"; $L2 = "-"; $L3 = "-"; $L4 = "-"; $L5 = "-"; $L6 = "-"; $L7 = "-"; $L8 = "-"; $L9 = "-"; $L10 = "-";
        $L11 = "-"; $L12 = "-"; $L13 = "-";

       

        $CL1 = 0; $CL2 = 0; $CL3 = 0; $CL4 = 0; $CL5 = 0; $CL6 = 0; $CL7 = 0; $CL8 = 0; $CL9 = 0; $CL10 = 0; $CL11 = 0; $CL12 = 0;
        $EL1 = 0; $EL2 = 0; $EL3 = 0; $EL4 = 0; $EL5 = 0; $EL6 = 0; $EL7 = 0; $EL8 = 0; $EL9 = 0; $EL10 = 0; $EL11 = 0; $EL12 = 0;

        $jan1 = 0; $feb1 = 0; $mar1 = 0;
        $jan2 = 0; $feb2 = 0; $mar2 = 0;
        $jan3 = 0; $feb3 = 0; $mar3 = 0;

        $apr = 0; $may = 0; $jun = 0; $jul = 0; $aug = 0; $sept = 0; $oct = 0; $nov = 0; $dec = 0;
        $apr1 = 0; $may1 = 0; $jun1 = 0; $jul1 = 0; $aug1 = 0; $sept1 = 0; $oct1 = 0; $nov1 = 0; $dec1 = 0;
        $apr2 = 0; $may2 = 0; $jun2 = 0; $jul2 = 0; $aug2 = 0; $sept2 = 0; $oct2 = 0; $nov2 = 0; $dec2 = 0;
        $apr3 = 0; $may3 = 0; $jun3 = 0; $jul3 = 0; $aug3 = 0; $sept3 = 0; $oct3 = 0; $nov3 = 0; $dec3 = 0;

        //echo"select Working,Holiday,absent,leave1,month,name  from monthlychildattend where id='$id' and month>='$month1' and month <= '$month12' order by month";
        $str4 = mysql_query("select Working,Holiday,absent,leave1,month,name  from monthlychildattend where id='$id' and month>='$month1' and month <= '$month12' order by month");
         $num2=mysql_num_rows($str4);
      if($num2 > 0)
      {
      while($row2=mysql_fetch_array($str4))
      {
           $name=$row2['name'];
           $montha = $row2['month'];
          // echo $row2['month']."-----";
                if($row2['month'] == "01/".$year)
                {
                    $jan = $row2['Working'];   //Present
                    $jan1 =$row2['Holiday'];   //Holiday
                    $jan2 = $row2['absent'];   //Absent
                    $jan3 = $row2['leave1'];   //Leave
                   //

                    $str10 = mysql_query("select * from monthlychildattend where id='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1; $i<=31;$i++)
                        {
                         if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            if(($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "CL/2"))
                            {
                              $CL1=$CL1+0.5;
                            }
                            else
                            {
                            $L1 = $L1.",".($i)."/2";
                            }
                            
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                               if(($row3['D'.$i] == "CL"))
                                  {
                                  $CL1=$CL1+1;
                                  }
                                  else
                                  {
                                  $L1 = $L1.",".($i);
                                  }
                        }

                        }
                   }

                }


                if($row2['month'] == '02/'.$year)
                {
                    $feb = $row2['Working'];   ///Present
                    $feb1 =$row2['Holiday'];  //Holiday
                    $feb2 = $row2['absent'];  //Absent
                    $feb3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];
                     $str10 =mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1; $i<=31;$i++)
                      {
                      if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            if(($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "CL/2"))
                            {
                              $CL2=$CL2+0.5;
                            }
                            else
                            {
                            $L2 = $L2.",".($i)."/2";
                            } 
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                if(($row3['D'.$i] == "CL"))
                                  {
                                  $CL2=$CL2+1;
                                  }
                                  else
                                  {
                                  $L2 = $L2.",".($i);
                                  }
                        }

                        }
                    }

                }

                 if($row2['month'] == '03/'.$year)
                {
                    $mar = $row2['Working'];   ///Present
                    $mar1 =$row2['Holiday'];  //Holiday
                    $mar2 = $row2['absent'];  //Absent
                    $mar3 = $row2['leave1'];   //Leave
                  //  $month12 = $row2['month'];

                    $str10 = mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1; $i<=31;$i++)
                         {
                        if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            if(($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "CL/2"))
                            {
                              $CL3=$CL3+0.5;
                            }
                            else
                            {
                            $L3 = $L3.",".($i)."/2";
                            }

                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                 if(($row3['D'.$i] == "CL"))
                                  {
                                  $CL3=$CL3+1;
                                  }
                                  else
                                  {
                                  $L3 = $L3.",".($i);
                                  }

                        }


                        }
                   }

                }

                 if($row2['month'] == '04/'.$year)
                {
                    $apr = $row2['Working'];   ///Present
                    $apr1 =$row2['Holiday'];  //Holiday
                    $apr2 = $row2['absent'];  //Absent
                    $apr3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 =mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        For ($i = 1; $i<=31;$i++)
                         {
                       if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            if(($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "CL/2"))
                            {
                              $CL4=$CL4+0.5;
                            }
                            else
                            {
                            $L4 = $L4.",".($i)."/2";
                            }
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                if(($row3['D'.$i] == "CL"))
                                  {
                                  $CL4=$CL4+1;
                                  }
                                  else
                                  {
                                  $L4 = $L4.",".($i);
                                  }
                        }


                        }
                   }

                }

                if($row2['month'] == '05/'.$year)
                {
                    $may = $row2['Working'];   ///Present
                    $may1 =$row2['Holiday'];  //Holiday
                    $may2 = $row2['absent'];  //Absent
                    $may3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 =mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1; $i<=31;$i++)
                      {
                        if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            if(($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "CL/2"))
                            {
                              $CL5=$CL5+0.5;
                            }
                            else
                            {
                            $L5 = $L5.",".($i)."/2";
                            }
                        } 
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                if(($row3['D'.$i] == "CL"))
                                  {
                                  $CL5=$CL5+1;
                                  }
                                  else
                                  {
                                  $L5 = $L5.",".($i);
                                  }
                        }


                        }
                   }

                }

                if($row2['month'] == '06/'.$year)
                {
                    $jun = $row2['Working'];   ///Present
                    $jun1 =$row2['Holiday'];  //Holiday
                    $jun2 = $row2['absent'];  //Absent
                    $jun3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 = mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for($i = 1;$i<=31;$i++)
                         {

                      if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            if(($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "CL/2"))
                            {
                              $CL6=$CL6+0.5;
                            }
                            else
                            {
                            $L6 = $L6.",".($i)."/2";
                            }
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                if(($row3['D'.$i] == "CL"))
                                  {
                                  $CL6=$CL6+1;
                                  }
                                  else
                                  {
                                  $L6 = $L6.",".($i);
                                  }
                        }

                        }
                   }

                }

               if($row2['month'] == '07/'.$year)
                {
                    $jul = $row2['Working'];   ///Present
                    $jul1 =$row2['Holiday'];  //Holiday
                    $jul2 = $row2['absent'];  //Absent
                    $jul3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 =mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1;$i<=31;$i++)
                      {
                    if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            if(($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "CL/2"))
                            {
                              $CL7=$CL7+0.5;
                            }
                            else
                            {
                            $L7 = $L7.",".($i)."/2";
                            }
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                if(($row3['D'.$i] == "CL"))
                                  {
                                  $CL7=$CL7+1;
                                  }
                                  else
                                  {
                                  $L7 = $L7.",".($i);
                                  }
                        }

                        }
                    }

                }

                    if($row2['month'] == '08/'.$year)
                {
                    $aug = $row2['Working'];   ///Present
                    $aug1 =$row2['Holiday'];  //Holiday
                    $aug2 = $row2['absent'];  //Absent
                    $aug3 = $row2['leave1'];   //Leave
                    //$month12 = $row2['month'];

                    $str10 = mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                    $num3=mysql_num_rows($str10);
                    $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1;$i<=31;$i++)
                        {
                              if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            if(($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "CL/2"))
                            {
                              $CL8=$CL8+0.5;
                            }
                            else
                            {
                            $L8 = $L8.",".($i)."/2";
                            }
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                if(($row3['D'.$i] == "CL"))
                                  {
                                  $CL8=$CL8+1;
                                  }
                                  else
                                  {
                                  $L8 = $L8.",".($i);
                                  }
                        }

                        }
                   }

                }

                      if($row2['month'] == '09/'.$year)
                {
                    $sept = $row2['Working'];   ///Present
                    $sept1 =$row2['Holiday'];  //Holiday
                    $sept2 = $row2['absent'];  //Absent
                    $sept3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 = mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1;$i<=31;$i++)
                      {
                            if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            if(($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "CL/2"))
                            {
                              $CL9=$CL9+0.5;
                            }
                            else
                            {
                            $L9 = $L9.",".($i)."/2";
                            }
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                 if(($row3['D'.$i] == "CL"))
                                  {
                                  $CL9=$CL9+1;
                                  }
                                  else
                                  {
                                  $L9 = $L9.",".($i);
                                  }
                        }


                        }
                   }

                }

                      if($row2['month'] == '10/'.$year)
                {
                    $oct = $row2['Working'];   ///Present
                    $oct1 =$row2['Holiday'];  //Holiday
                    $oct2 = $row2['absent'];  //Absent
                    $oct3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 =mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1;$i<=31;$i++)
                         {
                     if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                             if(($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "CL/2"))
                            {
                              $CL10=$CL10+0.5;
                            }
                            else
                            {
                            $L10 = $L10.",".($i)."/2";
                            }
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                 if(($row3['D'.$i] == "CL"))
                                  {
                                  $CL10=$CL10+1;
                                  }
                                  else
                                  {  
                                  $L10 = $L10.",".($i);
                                  }
                        }


                     }
                   }

                }

                 if($row2['month'] == '11/'.$year)
                {
                    $nov = $row2['Working'];   ///Present
                    $nov1 =$row2['Holiday'];  //Holiday
                    $nov2 = $row2['absent'];  //Absent
                    $nov3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 = mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1;$i<=31;$i++)
                         {
                        if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            if(($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "CL/2"))
                            {
                              $CL11=$CL11+0.5;
                            }
                            else
                            {
                            $L11 = $L11.",".($i)."/2";
                            }
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                 if(($row3['D'.$i] == "CL"))
                                  {
                                  $CL11=$CL11+1;
                                  }
                                  else
                                  {

                                  $L11 = $L11.",".($i);
                                  }
                        }


                        }
                   }

                }

                 if($row2['month'] == '12/'.$year)
                {
                    $dec = $row2['Working'];   ///Present
                    $dec1 =$row2['Holiday'];  //Holiday
                    $dec2 = $row2['absent'];  //Absent
                    $dec3 = $row2['leave1'];   //Leave

                    $str10 =mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1;$i<=31;$i++)
                       {
                         if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            if(($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "CL/2"))
                            {
                              $CL12=$CL12+0.5;
                            }
                            else
                            {
                            $L12 = $L12.",".($i)."/2";
                            }
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                if(($row3['D'.$i] == "CL"))
                                  {
                                  $CL12=$CL12+1;
                                  }
                                  else
                                  {
                                  $L12 = $L12.",".($i);
                                  }
                        }

                        }
                   }

                }







              }
              }



        //-----------Calculating for Last Year---------------


        $Presents = 0; $Absents = 0; $Holiday = 0; $leaves = 0; $Weeklyoff = 0;

        //Call Previous_Year(MSal.Fields(0))
       //
 // This Module is to count From Prev Year Jan to Mar data




$PastYear = $year - 1;


/*  $link = mysql_connect('localhost','root','',false,196608);
  if($link)
 {
   $db = mysql_select_db("payroll".$PastYear);

 }
 else
 {
   echo "Connection Failed";
 }*/

 

 include('dbconnection.php');
        //----------------------------------------------------
       //------------Fetch OpenPL,CreditPL from EmployeeMaster------------

        $Credit_PL = 0; $Open_PL = 0;
        $Credit_CL = 0; $Open_CL = 0;


        $str11=mysql_query("select OpeningPL,CreditPL,Status,OpeningCL,CreditCL,JoinDate,LeftDate,BranchName from db_employeemaster where id='$id' and Status='$user'");
      //  echo("select OpeningPL,CreditPL,Status,OpeningCL,CreditCL,JoinDate,LeftDate from db_employeemaster where id='$id' and Status='$user'")."<br>";
       $num11=mysql_num_rows($str11);
      if($num11 > 0)
      {
      $row11=mysql_fetch_array($str11);
            $joinyear = date(Y,strtotime($row11['JoinDate']));
            //$joinyear=date($row11['JoinDate'])
            $Credit_PL =$row11['CreditPL'];
            $Open_PL =$row11['OpeningPL'];
            $Credit_CL =$row11['OpeningCL'];
            $Open_CL =$row11['CreditCL'];
            $BranchName =$row11['BranchName'];

        //-----------------------------------------------------------------
        //----------------Check For Eligibility----------------------------

        $TotalPresent = 0; $Credit = 0; $FactoryPresent = 0; $Days = 0;$CreditCl= 0;
        $FactoryPresentJAN = 0; $FactoryPresentFEB = 0; $FactoryPresentMAR = 0; $FactoryPresentAPR = 0; $FactoryPresentMAY = 0; $FactoryPresentJUN = 0; $FactoryPresentJUL = 0; $FactoryPresentAUG = 0; $FactoryPresentSEP = 0; $FactoryPresentOCT = 0; $FactoryPresentNOV = 0; $FactoryPresentDEC = 0;
        $TotalPresent = $jan + $feb + $mar + $apr + $may + $jun + $jul + $aug + $sept + $oct + $nov + $dec;
        $FactoryPresentJAN = $jan + $jan1 + $jan2 + $jan3;
        $FactoryPresentFEB = $feb + $feb1 + $feb2 + $feb3;
        $FactoryPresentMAR = $mar + $mar1 + $mar2 + $mar3;

        $FactoryPresentAPR = $apr + $apr1 + $apr2 + $apr3;
        $FactoryPresentMAY = $may + $may1 + $may2 + $may3;
        $FactoryPresentJUN = $jun + $jun1 + $jun2 + $jun3;

        $FactoryPresentJUL = $jul + $jul1 + $jul2 + $jul3;
        $FactoryPresentAUG = $aug + $aug1 + $aug2 + $aug3;
        $FactoryPresentSEP = $sept + $sept1 + $sept2 + $sept;

        $FactoryPresentOCT = $oct + $oct1 + $oct2 + $oct3;
        $FactoryPresentNOV = $nov + $nov1 + $nov2 + $nov3;
        $FactoryPresentDEC = $dec + $dec1 + $dec2 + $dec3;

        $FactoryPresent = $FactoryPresentJAN + $FactoryPresentFEB + $FactoryPresentMAR + $FactoryPresentAPR + $FactoryPresentMAY + $FactoryPresentJUN + $FactoryPresentJUL + $FactoryPresentAUG + $FactoryPresentSEP + $FactoryPresentOCT + $FactoryPresentNOV + $FactoryPresentDEC;

        if($row11['Status'] == $user)
        {
           if($row11['JoinDate'] != "")
           {
              if($joinyear < $year)
              {
                    if ($TotalPresent >= 240)
                    {
                        $Credit = round((($TotalPresent) / 20),0) ;
                    }
                    else if ($TotalPresent < 240)
                    {
                        if (($TotalPresent + 10) >= 240)
                        {
                            $Credit = round($TotalPresent / 20);
                        }
                        else if (($TotalPresent + 10) < 240)
                        {
                            $Credit = round($TotalPresent / 20);
                        }

                    }
              }
                else if ($joinyear == $year)
                {
                    if ($row11['LeftDate'] == "")
                    {
                        if($TotalPresent >= 240)
                        {
                            $Credit = round($TotalPresent / 20);
                        }
                        else if ($TotalPresent < 240)
                        {
                            If (($TotalPresent + 10) >= 240)
                            {
                                $Credit =round($TotalPresent / 20);
                            }
                            else if ((($TotalPresent) + 10) < 240)
                            {
                                $Credit = round($TotalPresent / 20);
                            }

                        }

                      }
                     }
                   }
                    else
                    {
                         $lefmonth = date(m,strtotime($row11['leftDate']));
                        if ($lefmonth <= 11)
                       {
                         //--------Put 2-3rd formula------------
                            $Days = round(($FactoryPresent) * (2 / 3));

                            if ($TotalPresent >= $Days)
                            {
                                $Credit = round(($TotalPresent) / 20);
                            }
                            else if ($TotalPresent < $Days)
                            {
                                $Credit = 0;
                            }

                        }
                        else
                        {
                            $Credit = round(($TotalPresent) / 20);
                        }

                   }

                   //causal leaves-------------------------
                
                           if ($TotalPresent >= 240)
                            {
                            $CreditCl ="3" ;
                            }
                            else if ($TotalPresent >= 160)
                            {
                            $CreditCl ="2" ;
                            }
                            else if ($TotalPresent >= 80)
                            {
                            $CreditCl ="1" ;
                            }
                            else if ($TotalPresent < 80)
                            {
                            $CreditCl = 0;
                            }
               }
            }

 //echo("Insert into form14 values('$id','$name','$jan','$feb','$mar','$apr','$may','$jun','$jul','$aug','$sept','$oct','$nov','$dec','$jan1','$feb1','$mar1','$apr1','$may1','$jun1','$jul1','$aug1','$sept1','$oct1','$nov1','$dec1','$jan2','$feb2','$mar2','$apr2','$may2','$jun2','$jul2','$aug2','$sept2','$oct2','$nov2','$dec2','$jan3','$feb3','$mar3','$apr3','$may3','$jun3','$jul3','$aug3','$sept3','$oct3','$nov3','$dec3','$L1','$L2','$L3','$L4','$L5','$L6 ','$L7','$L8','$L9','$L10 ','$L11 ','$L12 ','$CL1','$CL2','$CL3','$CL4','$CL5','$CL6 ','$CL7','$CL8','$CL9','$CL10 ','$CL11 ','$CL12 ', '$Presents' , '$Holiday' , '$Absents' , '$leaves' , '$Credit_PL' , '$Open_PL' ,'$Credit_CL','$Open_CL', '$TotalPresent' , '$Credit' ,'$CreditCl' )");
             ?>
     <tbody>
         <tr>
             <td style="border-left: 1px solid;"><?php echo $id;?></td>
             <td style="text-align: left;"><?php echo $name;?></td>
             <td style="text-align: left;"><?php echo $BranchName;?></td>
             <td><?php echo $TotalPresent;?></td>
            
             <td><?php echo $Credit;?></td>
             <!-- <td><?php echo $EnjoyedPL;?></td>
             <td><?php echo $BalancePL;?></td> -->
            
             <td><?php echo $CreditCl;?></td>
            <!--  <td><?php echo $EnjoyedCL;?></td>
             <td><?php echo $BalanceCL;?></td> -->
         </tr>
     
                         <?
         
            $L1 = ""; $L2 = ""; $L3 = ""; $L4 = ""; $L5 = ""; $L6 = ""; $L7 = ""; $L8 = ""; $L9 = ""; $L10 = ""; $L11 = ""; $L12 = "";
              $CL1 = 0; $CL2 = 0; $CL3 = 0; $CL4 = 0; $CL5 = 0; $CL6 = 0; $CL7 = 0; $CL8 = 0; $CL9 = 0; $CL10 = 0; $CL11 = 0; $CL12 = 0;
            




       }
       }






?>
