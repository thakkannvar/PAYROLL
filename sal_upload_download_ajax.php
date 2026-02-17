<?php
    if(!isset($_SESSION))
    {
      session_start();
    }
    set_time_limit(0);

     $oper = $_REQUEST["oper"];
        $company_name=$_SESSION['COMPANY_NAME'];
        include('dbconnection.php');
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];


if($oper=='branchdropdown')
{
     $company_name=$_SESSION['COMPANY_NAME'];
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_branchmaster WHERE lower(Name) LIKE lower('$q%')");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['Sno'];
            $head=$r['Name'];
            echo"$head|$id\n";
          }
}
else if($oper=="uploadatt")
{
     $todaymonth=date('m',strtotime($month));
     $todayyear=date('Y',strtotime($year));
     $monthyear=$todaymonth."/".$todayyear;
     $yearmonth=$todayyear."-".$todaymonth;

     $error=0;
     mysql_query("BEGIN");

//<--------------------------------upload db_adjustmentwork table----------------------------------------------------

     $result1=mysql_query("select * from db_adjustmentwork where AdjWork like '$yearmonth%'");
     if(!$result1)
     {
       $error=1;
     }
     $numrow1=mysql_num_rows($result1);
     if($numrow1>0)
     {
       include("dbcon_server.php");
       $slqserver1=mysql_query("select * from db_adjustmentwork where AdjWork like '$yearmonth%'");
        if(!$slqserver1)
        {
            $error=1;
        }
       $serverrow1=mysql_num_rows($slqserver1);
       if($serverrow1>0)
       {
           $sqlserver3=mysql_query("delete from db_adjustmentwork where AdjWork like '$yearmonth%' ");
           if(!$sqlserver3)
           {
             $error=1;
           }
       }

       include('dbconnection.php');
       while($row1=mysql_fetch_array($result1))
       {
           $sno=$row1["sno"];
           $id=$row1["id"];
           $AdjWork=$row1["AdjWork"];
           $AdjL=$row1["AdjL"];
           $sqlbranchname=mysql_query("select BranchName from db_employeemaster where id='$id'");
           if(!$sqlbranchname)
           {
              $error=1;
           }
           $rowbranch=mysql_fetch_array($sqlbranchname);
           $BranchName=$rowbranch["BranchName"];

           mysql_close($link);

           include("dbcon_server.php");
           $sqlserver2=mysql_query("insert into db_adjustmentwork (sno,id,AdjWork,AdjL,BranchName) values('$sno','$id','$AdjWork','$AdjL','$BranchName')");
            if(!$sqlserver2)
            {
                $error=1;
            }
            mysql_close($conserver);

           include('dbconnection.php');
      }
     }
//----------------------------------------------end------------------------------------------------------------->

//<--------------------------------------------upload db_dailyattendance table-----------------------------------------------------------------------
     $result2=mysql_query("select * from db_dailyattendance where Month='$monthyear'");
     if(!$result2)
      {
          $error=1;
      }
     $numrow2=mysql_num_rows($result2);
     if($numrow2>0)
     {
       include("dbcon_server.php");
       $slqserver4=mysql_query("select * from db_dailyattendance where Month='$monthyear'");
       if(!$slqserver4)
       {
          $error=1;
       }
       $serverrow2=mysql_num_rows($slqserver4);
       if($serverrow2>0)
       {
           $sqlserver5=mysql_query("delete from db_dailyattendance where Month='$monthyear' ");
           if(!$sqlserver5)
           {
             $error=1;
           }
       }

       include('dbconnection.php');
       while($row2=mysql_fetch_array($result2))
       {
           $ID=$row2["ID"];
           $Name=$row2["Name"];
           $BranchName=$row2["BranchName"];
           $CompanyName=$row2["CompanyName"];
           $Status=$row2["Status"];
           $TimeSheet=$row2["TimeSheet"];
           $Today_Status=$row2["Today_Status"];

           $In1=$row2["In1"];
           $Out1=$row2["Out1"];
           $In2=$row2["In2"];
           $Out2=$row2["Out2"];
           $In3=$row2["In3"];
           $Out3=$row2["Out3"];
           $In4=$row2["In4"];
           $Out4=$row2["Out4"];

           $TotalWorking=$row2["TotalWorking"];
           $OT=$row2["OT"];
           $OT_Data=$row2["OT_Data"];
           $LT_Double=$row2["LT_Double"];
           $LTDouble_Data=$row2["LTDouble_Data"];
           $LT_Single=$row2["LT_Single"];
           $LTSingle_Data=$row2["LTSingle_Data"];

           $BalancePL=$row2["BalancePL"];
           $BalanceCL=$row2["BalanceCL"];
           $BalanceML=$row2["BalanceML"];

           $Today_Date=$row2["Today_Date"];
           $Other_Status=$row2["Other_Status"];
           $Month=$row2["Month"];
           $Remarks=$row2["Remarks"];
           $Suffix_Prefix=$row2["Suffix_Prefix"];



           mysql_close($link);
           include("dbcon_server.php");

           $sqlserver6=mysql_query("insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,OT,OT_Data,LT_Double,LTDouble_Data,LT_Single,LTSingle_Data,BalancePL,BalanceCL,BalanceML,Today_Date,Other_Status,Month,Remarks,Suffix_Prefix)
                                     values('$ID','$Name','$BranchName','$CompanyName','$Status','$TimeSheet','$Today_Status','$In1','$Out1','$In2','$Out2','$In3','$Out3','$In4','$Out4','$TotalWorking','$OT','$OT_Data','$LT_Double','$LTDouble_Data','$LT_Single','$LTSingle_Data','$BalancePL','$BalanceCL','$BalanceML','$Today_Date','$Other_Status','$Month','$Remarks','$Suffix_Prefix')");
            if(!$sqlserver6)
            {
                $error=1;
            }
            mysql_close($conserver);
           include('dbconnection.php');
      }
     }

//--------------------------------------------end---------------------------------------------------------------------------->

//<--------------------------------------------upload db_monthlyattendance table-----------------------------------------------------------------------
     $result3=mysql_query("select * from db_monthlyattendance where Month='$monthyear'");
     if(!$result3)
     {
        $error=1;
     }
     $numrow3=mysql_num_rows($result3);
     if($numrow3>0)
     {
       include("dbcon_server.php");
       $slqserver7=mysql_query("select * from db_monthlyattendance where Month='$monthyear'");
       if(!$slqserver7)
        {
            $error=1;
        }
       $serverrow3=mysql_num_rows($slqserver7);
       if($serverrow3>0)
       {
           $sqlserver8=mysql_query("delete from db_monthlyattendance where Month='$monthyear' ");
           if(!$sqlserver8)
           {
             $error=1;
           }
       }

       include('dbconnection.php');
       while($row3=mysql_fetch_array($result3))
       {

           $date1=$row3["date1"];
           $status=$row3["status"];
           $OT=$row3["OT"];
           $LT_Double=$row3["LT_Double"];
           $LT_Single=$row3["LT_Single"];
           $Other_Status=$row3["Other_Status"];
           $Company=$row3["Company"];
           $BranchName=$row3["BranchName"];
           $Month=$row3["Month"];
           $ID=$row3["ID"];
           $name=$row3["name"];
           $OT_Data=$row3["OT_Data"];
           $LTDouble_Data=$row3["LTDouble_Data"];
           $LTSingle_Data=$row3["LTSingle_Data"];




           mysql_close($link);
           include("dbcon_server.php");

           $sqlserver9=mysql_query("insert into db_monthlyattendance (date1,status,OT,LT_Double,LT_Single,Other_Status,Company,BranchName,Month,ID,name,OT_Data,LTDouble_Data,LTSingle_Data)
                                     values('$date1','$status','$OT','$LT_Double','$LT_Single','$Other_Status','$Company','$BranchName','$Month','$ID','$name','$OT_Data','$LTDouble_Data','$LTSingle_Data')");
            if(!$sqlserver9)
            {
                $error=1;
            }
            mysql_close($conserver);
           include('dbconnection.php');
      }
     }

//--------------------------------------------end---------------------------------------------------------------------------->
//<--------------------------------------------upload monthlychildattend table-----------------------------------------------------------------------
     $result4=mysql_query("select * from monthlychildattend where Month='$monthyear'");
     if(!$result4)
      {
          $error=1;
      }
     $numrow4=mysql_num_rows($result4);
     if($numrow4>0)
     {
       include("dbcon_server.php");
       $slqserver10=mysql_query("select * from monthlychildattend where Month='$monthyear'");
       if(!$slqserver10)
       {
          $error=1;
       }
       $serverrow4=mysql_num_rows($slqserver10);
       if($serverrow4>0)
       {
           $sqlserver11=mysql_query("delete from monthlychildattend where Month='$monthyear' ");
           if(!$sqlserver11)
           {
             $error=1;
           }
       }

       include('dbconnection.php');
       while($row4=mysql_fetch_array($result4))
       {

           $ID=$row4["ID"];
           $Name=$row4["Name"];
           $BranchName=$row4["BranchName"];
           $CompanyName=$row4["CompanyName"];
           $Month=$row4["Month"];
           $D1=$row4["D1"];
           $D2=$row4["D2"];
           $D3=$row4["D3"];
           $D4=$row4["D4"];
           $D5=$row4["D5"];
           $D6=$row4["D6"];
           $D7=$row4["D7"];
           $D8=$row4["D8"];
           $D9=$row4["D9"];
           $D10=$row4["D10"];
           $D11=$row4["D11"];
           $D12=$row4["D12"];
           $D13=$row4["D13"];
           $D14=$row4["D14"];
           $D15=$row4["D15"];
           $D16=$row4["D16"];
           $D17=$row4["D17"];
           $D18=$row4["D18"];
           $D19=$row4["D19"];
           $D20=$row4["D20"];
           $D21=$row4["D21"];
           $D22=$row4["D22"];
           $D23=$row4["D23"];
           $D24=$row4["D24"];
           $D25=$row4["D25"];
           $D26=$row4["D26"];
           $D27=$row4["D27"];
           $D28=$row4["D28"];
           $D29=$row4["D29"];
           $D30=$row4["D30"];
           $D31=$row4["D31"];
           $Working=$row4["Working"];
           $Holiday=$row4["Holiday"];
           $Leave1=$row4["Leave1"];
           $WeeklyOff=$row4["WeeklyOff"];
           $Absent=$row4["Absent"];
           $Total=$row4["Total"];




           mysql_close($link);
           include("dbcon_server.php");

           $sqlserver12=mysql_query("insert into monthlychildattend (ID,Name,BranchName,CompanyName,Month,D1,D2,D3,D4,D5,D6,D7,D8,D9,D10,D11,D12,D13,D14,D15,
                                                    D16,D17,D18,D19,D20,D21,D22,D23,D24,D25,D26,D27,D28,D29,D30,D31,Working,Holiday,Leave1,WeeklyOff,Absent,Total)
                                     values('$ID','$Name','$BranchName','$CompanyName','$Month','$D1','$D2','$D3','$D4','$D5','$D6','$D7','$D8','$D9','$D10','$D11','$D12','$D13','$D14','$D15',
                                            '$D16','$D17','$D18','$D19','$D20','$D21','$D22','$D23','$D24','$D25','$D26','$D27','$D28','$D29','$D30','$D31','$Working','$Holiday','$Leave1','$WeeklyOff','$Absent','$Total')");
            if(!$sqlserver12)
            {
                $error=1;
            }
            mysql_close($conserver);
           include('dbconnection.php');
      }
     }

//--------------------------------------------end---------------------------------------------------------------------------->


     if($error==0)
     {
       mysql_query("COMMIT");
       echo "Uploaded Successfully.";
     }
     else
     {
       mysql_query("ROLLBACK");
       echo "Uploading failed!";
     }

}
else if($oper=="downloadatt")
{
    $datemonth = $_REQUEST["datemonth"];
    $branch = $_REQUEST["branch"];

    $todaydate=date('d',strtotime($datemonth));
    $todaymonth=date('m',strtotime($datemonth));
    $todayyear=date('Y',strtotime($datemonth));
    $monthyear=$todaymonth."/".$todayyear;
    $yearmonth=$todayyear."-".$todaymonth;

    $error=0;
      mysql_query("BEGIN");

//<--------------------------------Download db_adjustmentwork table----------------------------------------------------
     include("dbcon_server.php");
     $result1=mysql_query("select * from db_adjustmentwork where AdjWork like '$yearmonth%' and BranchName='$branch'");
     if(!$result1)
     {
        $error=1;
     }
     $numrow1=mysql_num_rows($result1);
     if($numrow1>0)
     {

       while($row1=mysql_fetch_array($result1))
       {
           $sno=$row1["sno"];
           $id=$row1["id"];
           $AdjWork=$row1["AdjWork"];
           $AdjL=$row1["AdjL"];

           mysql_close($conserver);

           include('dbconnection.php');
           $slqserver1=mysql_query("select * from db_adjustmentwork where AdjWork='$AdjWork' and sno='$sno' and id='$id'");
           if(!$slqserver1)
           {
              $error=1;
           }
           $serverrow1=mysql_num_rows($slqserver1);
           if($serverrow1>0)
           {

               $sqlserver3=mysql_query("delete from db_adjustmentwork where AdjWork='$AdjWork' and sno='$sno' and id='$id'");
               if(!$sqlserver3)
               {
                 $error=1;
               }
           }

           $sqlserver2=mysql_query("insert into db_adjustmentwork (sno,id,AdjWork,AdjL) values('$sno','$id','$AdjWork','$AdjL')");
            if(!$sqlserver2)
            {
                $error=1;
            }

            mysql_close($link);
          include("dbcon_server.php");
      }
     }
//----------------------------------------------end------------------------------------------------------------->

//<--------------------------------------------Download db_dailyattendance table-----------------------------------------------------------------------

     $result2=mysql_query("select * from db_dailyattendance where Month='$monthyear' and BranchName='$branch'");
     if(!$result2)
     {
        $error=1;
     }
     $numrow2=mysql_num_rows($result2);
     if($numrow2>0)
     {
          include('dbconnection.php');
           $slqserver4=mysql_query("select * from db_dailyattendance where Month='$monthyear' and BranchName='$branch'");
           if(!$slqserver4)
           {
            $error=1;
           }
           $serverrow2=mysql_num_rows($slqserver4);
           if($serverrow2>0)
           {
               $sqlserver5=mysql_query("delete from db_dailyattendance where Month='$monthyear' and BranchName='$branch'");
               if(!$sqlserver5)
               {
                 $error=1;
               }
           }
       include("dbcon_server.php");;
       while($row2=mysql_fetch_array($result2))
       {
           $ID=$row2["ID"];
           $Name=$row2["Name"];
           $BranchName=$row2["BranchName"];
           $CompanyName=$row2["CompanyName"];
           $Status=$row2["Status"];
           $TimeSheet=$row2["TimeSheet"];
           $Today_Status=$row2["Today_Status"];

           $In1=$row2["In1"];
           $Out1=$row2["Out1"];
           $In2=$row2["In2"];
           $Out2=$row2["Out2"];
           $In3=$row2["In3"];
           $Out3=$row2["Out3"];
           $In4=$row2["In4"];
           $Out4=$row2["Out4"];

           $TotalWorking=$row2["TotalWorking"];
           $OT=$row2["OT"];
           $OT_Data=$row2["OT_Data"];
           $LT_Double=$row2["LT_Double"];
           $LTDouble_Data=$row2["LTDouble_Data"];
           $LT_Single=$row2["LT_Single"];
           $LTSingle_Data=$row2["LTSingle_Data"];

           $BalancePL=$row2["BalancePL"];
           $BalanceCL=$row2["BalanceCL"];
           $BalanceML=$row2["BalanceML"];

           $Today_Date=$row2["Today_Date"];
           $Other_Status=$row2["Other_Status"];
           $Month=$row2["Month"];
           $Remarks=$row2["Remarks"];
           $Suffix_Prefix=$row2["Suffix_Prefix"];


            mysql_close($conserver);
           include('dbconnection.php');
          /* $slqserver4=mysql_query("select * from db_dailyattendance where Month='$monthyear' and BranchName='$branch' and ID='$ID' and Today_Date='$Today_Date'");
           if(!$slqserver4)
           {
            $error=1;
           }
           $serverrow2=mysql_num_rows($slqserver4);
           if($serverrow2>0)
           {
               $sqlserver5=mysql_query("delete from db_dailyattendance where Month='$monthyear' and BranchName='$branch' and ID='$ID' and Today_Date='$Today_Date'");
               if(!$sqlserver5)
               {
                 $error=1;
               }
           }*/

           $sqlserver6=mysql_query("insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,OT,OT_Data,LT_Double,LTDouble_Data,LT_Single,LTSingle_Data,BalancePL,BalanceCL,BalanceML,Today_Date,Other_Status,Month,Remarks,Suffix_Prefix)
                                     values('$ID','$Name','$BranchName','$CompanyName','$Status','$TimeSheet','$Today_Status','$In1','$Out1','$In2','$Out2','$In3','$Out3','$In4','$Out4','$TotalWorking','$OT','$OT_Data','$LT_Double','$LTDouble_Data','$LT_Single','$LTSingle_Data','$BalancePL','$BalanceCL','$BalanceML','$Today_Date','$Other_Status','$Month','$Remarks','$Suffix_Prefix')");
            if(!$sqlserver6)
            {
                $error=1;
            }

            mysql_close($link);
           include("dbcon_server.php");
      }
     }

//--------------------------------------------end---------------------------------------------------------------------------->

//<--------------------------------------------Download db_monthlyattendance table-----------------------------------------------------------------------

     $result3=mysql_query("select * from db_monthlyattendance where Month='$monthyear' and BranchName='$branch'");
     if(!$result3)
      {
          $error=1;
      }

     $numrow3=mysql_num_rows($result3);
     if($numrow3>0)
     {
       include('dbconnection.php');
       $slqserver7=mysql_query("select * from db_monthlyattendance where Month='$monthyear' and BranchName='$branch'");
       if(!$slqserver7)
       {
          $error=1;
       }
       $serverrow3=mysql_num_rows($slqserver7);
       if($serverrow3>0)
       {
           $sqlserver8=mysql_query("delete from db_monthlyattendance where Month='$monthyear'  and BranchName='$branch'");
           if(!$sqlserver8)
           {
             $error=1;
           }
       }

       include("dbcon_server.php");
       while($row3=mysql_fetch_array($result3))
       {

           $date1=$row3["date1"];
           $status=$row3["status"];
           $OT=$row3["OT"];
           $LT_Double=$row3["LT_Double"];
           $LT_Single=$row3["LT_Single"];
           $Other_Status=$row3["Other_Status"];
           $Company=$row3["Company"];
           $BranchName=$row3["BranchName"];
           $Month=$row3["Month"];
           $ID=$row3["ID"];
           $name=$row3["name"];
           $OT_Data=$row3["OT_Data"];
           $LTDouble_Data=$row3["LTDouble_Data"];
           $LTSingle_Data=$row3["LTSingle_Data"];

           mysql_close($conserver);
           include('dbconnection.php');
           $sqlserver9=mysql_query("insert into db_monthlyattendance (date1,status,OT,LT_Double,LT_Single,Other_Status,Company,BranchName,Month,ID,name,OT_Data,LTDouble_Data,LTSingle_Data)
                                     values('$date1','$status','$OT','$LT_Double','$LT_Single','$Other_Status','$Company','$BranchName','$Month','$ID','$name','$OT_Data','$LTDouble_Data','$LTSingle_Data')");
            if(!$sqlserver9)
            {
                $error=1;
            }
            mysql_close($link);
           include("dbcon_server.php");
      }
     }

//--------------------------------------------end---------------------------------------------------------------------------->
//<--------------------------------------------Download monthlychildattend table-----------------------------------------------------------------------

     $result4=mysql_query("select * from monthlychildattend where Month='$monthyear' and BranchName='$branch'");
     if(!$result4)
      {
          $error=1;
      }
     $numrow4=mysql_num_rows($result4);
     if($numrow4>0)
     {
       include('dbconnection.php');
       $slqserver10=mysql_query("select * from monthlychildattend where Month='$monthyear' and BranchName='$branch'");
       if(!$slqserver10)
       {
          $error=1;
       }
       $serverrow4=mysql_num_rows($slqserver10);
       if($serverrow4>0)
       {
           $sqlserver11=mysql_query("delete from monthlychildattend where Month='$monthyear'  and BranchName='$branch'");
           if(!$sqlserver11)
           {
             $error=1;
           }
       }

       include("dbcon_server.php");
       while($row4=mysql_fetch_array($result4))
       {

           $ID=$row4["ID"];
           $Name=$row4["Name"];
           $BranchName=$row4["BranchName"];
           $CompanyName=$row4["CompanyName"];
           $Month=$row4["Month"];
           $D1=$row4["D1"];
           $D2=$row4["D2"];
           $D3=$row4["D3"];
           $D4=$row4["D4"];
           $D5=$row4["D5"];
           $D6=$row4["D6"];
           $D7=$row4["D7"];
           $D8=$row4["D8"];
           $D9=$row4["D9"];
           $D10=$row4["D10"];
           $D11=$row4["D11"];
           $D12=$row4["D12"];
           $D13=$row4["D13"];
           $D14=$row4["D14"];
           $D15=$row4["D15"];
           $D16=$row4["D16"];
           $D17=$row4["D17"];
           $D18=$row4["D18"];
           $D19=$row4["D19"];
           $D20=$row4["D20"];
           $D21=$row4["D21"];
           $D22=$row4["D22"];
           $D23=$row4["D23"];
           $D24=$row4["D24"];
           $D25=$row4["D25"];
           $D26=$row4["D26"];
           $D27=$row4["D27"];
           $D28=$row4["D28"];
           $D29=$row4["D29"];
           $D30=$row4["D30"];
           $D31=$row4["D31"];
           $Working=$row4["Working"];
           $Holiday=$row4["Holiday"];
           $Leave1=$row4["Leave1"];
           $WeeklyOff=$row4["WeeklyOff"];
           $Absent=$row4["Absent"];
           $Total=$row4["Total"];

           mysql_close($conserver);
           include('dbconnection.php');
           $sqlserver12=mysql_query("insert into monthlychildattend (ID,Name,BranchName,CompanyName,Month,D1,D2,D3,D4,D5,D6,D7,D8,D9,D10,D11,D12,D13,D14,D15,
                                                    D16,D17,D18,D19,D20,D21,D22,D23,D24,D25,D26,D27,D28,D29,D30,D31,Working,Holiday,Leave1,WeeklyOff,Absent,Total)
                                     values('$ID','$Name','$BranchName','$CompanyName','$Month','$D1','$D2','$D3','$D4','$D5','$D6','$D7','$D8','$D9','$D10','$D11','$D12','$D13','$D14','$D15',
                                            '$D16','$D17','$D18','$D19','$D20','$D21','$D22','$D23','$D24','$D25','$D26','$D27','$D28','$D29','$D30','$D31','$Working','$Holiday','$Leave1','$WeeklyOff','$Absent','$Total')");
            if(!$sqlserver12)
            {
                $error=1;
            }
            mysql_close($link);
           include("dbcon_server.php");
      }
     }

//--------------------------------------------end---------------------------------------------------------------------------->

     include('dbconnection.php');
     if($error==0)
     {
       mysql_query("COMMIT");
       echo "Downloaded Successfully.";
     }
     else
     {
       mysql_query("ROLLBACK");
       echo "Downloading failed!";
     }
    mysql_close($link);
}
?>