<?php
  if(!isset($_SESSION))
    {
        session_start();
        //ob_start();
    }
    $company_name=$_SESSION['COMPANY_NAME'];
    $user = $_SESSION["status"];
    $month1='01/2024';
    include('dbconnection.php');

     $str3 = mysql_query("select distinct(a.id) as id from db_monthlywage a,db_employeemaster b where a.companyname = '$company_name' and a.month1='$month1' and a.id=b.id and b.Status='$user' order by id");
   // echo("select distinct(a.id) as id from db_monthlywage a,db_employeemaster b where a.companyname = '$company_name' and a.month1='$month1' and a.id=b.id and b.Status='$user' order by id")."<br>";
      $num1=mysql_num_rows($str3);
      if($num1>0)
      {
      while($row1=mysql_fetch_array($str3))
      {
        $empid=$row1['id'];
       // echo "<br>";
                           // echo $empid."-----";
        
        $L1 = "-"; $L2 = "-"; $L3 = "-"; $L4 = "-"; $L5 = "-"; $L6 = "-"; $L7 = "-"; $L8 = "-"; $L9 = "-"; $L10 = "-";
        $L11 = "-"; $L12 = "-"; $L13 = "-";

       

        $CL1 = 0; $CL2 = 0; $CL3 = 0; $CL4 = 0; $CL5 = 0; $CL6 = 0; $CL7 = 0; $CL8 = 0; $CL9 = 0; $CL10 = 0; $CL11 = 0; $CL12 = 0;

     // $str4 = mysql_query("select * from monthlychildattend where id='$empid' month = '$month1'");
     //  $num2=mysql_num_rows($str4);
     //  if($num2 > 0)
     //  {
     //  while($row2=mysql_fetch_array($str4))
     //  {
     //       $name=$row2['name'];
     //       $montha = $row2['month'];
     //      // echo $row2['month']."-----";
     //        echo $row2['name']."<br>";
                  
                    $str10 = mysql_query("select * from monthlychildattend where id='$empid' AND month='$month1'");
                  // echo("select * from monthlychildattend where id='$empid' AND month='$month1'")."<br>";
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
                            $L1 = $L1+0.5;;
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
                                  $L1 = $L1+1;
                                  }
                        }
                     //  echo $row3['D'.$i]."-----".$L1."==".$CL1."<br>";
                  
                        }
                         //echo"<br>";
                         echo("Update monthlychildattend set  PL_leave='$L1',CL_leave='$CL1' where ID='$empid'")."<br>";
                         $sqlinsert=mysql_query("Update monthlychildattend set  PL_leave='$L1',CL_leave='$CL1' where ID='$empid'");
 $L1 = "-"; $L2 = "-"; $L3 = "-"; $L4 = "-"; $L5 = "-"; $L6 = "-"; $L7 = "-"; $L8 = "-"; $L9 = "-"; $L10 = "-";
        $L11 = "-"; $L12 = "-"; $L13 = "-";

       

        $CL1 = 0; $CL2 = 0; $CL3 = 0; $CL4 = 0; $CL5 = 0; $CL6 = 0; $CL7 = 0; $CL8 = 0; $CL9 = 0; $CL10 = 0; $CL11 = 0; $CL12 = 0;
                   }

                

// $sqlinsert=mysql_query("insert into monthlychildattend (ID,Name,BranchName,CompanyName,Month,D1,D2,D3,D4,D5,D6,D7,D8,D9,D10,D11,D12,D13,D14,D15,D16,D17,D18,D19,D20,D21,D22,D23,D24,D25,D26,D27,D28,D29,D30,D31,Working,Holiday,Leave1,WeeklyOff,Absent,Total,PL_leave,CL_leave) values('$empid','$name','$branch','$company_name','$month','$D1','$D2','$D3','$D4','$D5','$D6','$D7','$D8','$D9','$D10','$D11','$D12','$D13','$D14','$D15','$D16','$D17','$D18','$D19','$D20','$D21','$D22','$D23','$D24','$D25','$D26','$D27','$D28','$D29','$D30','$D31','$a','$b','$c','$d','$e','$f','$g','$h')");









            }
        }