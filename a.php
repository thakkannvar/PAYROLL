       if(($modifybit == 0 && $substatus == "H-PL")||($modifybit == 0 && $todaystatus == "Half-Day"))
       {
         $halfday=mysql_query("select * from db_employeemaster where id='$empid'");
         $halfrow=mysql_fetch_array($halfday);
         $BalancePL=$halfrow['BalancePL'];
         $BalancePL=$BalancePL-0.5;
         $updatehalf=mysql_query("update db_employeemaster set BalancePL='$BalancePL' where id='$empid'");
       }
       if($todaystatus == "PL")
       {
         $halfday=mysql_query("select * from db_employeemaster where id='$empid'");
         $halfrow=mysql_fetch_array($halfday);
         $BalancePL=$halfrow['BalancePL'];
         $BalancePL=$BalancePL-1.0;
         $updatepl=mysql_query("update db_employeemaster set BalancePL='$BalancePL' where id='$empid'");
       }
       if($modifybit=="1")
       {
             if($todaystatus == "Present")
             {
               //echo "select * from db_dailyattendance where ID='$empid' and Today_Date='$todaydate1' and Month='$month' and Today_Status='Half-Day'";
               $chechdailyattn=mysql_query("select * from db_dailyattendance where ID='$empid' and Today_Date='$todaydate1' and Month='$month' and Today_Status='halfday'");
               $numchechdailyattn=mysql_num_rows($chechdailyattn);
               if($numchechdailyattn > 0)
               {
               $rowcheck=mysql_fetch_array($chechdailyattn);
               $BalancePL=$rowcheck['BalancePL'];
               $BalancePL=$BalancePL + 0.5;
                $updatepresent=mysql_query("update db_employeemaster set BalancePL='$BalancePL' where id='$empid'");
                $updatepresentdaily=mysql_query("update db_dailyattendance set BalancePL='$BalancePL' where ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
                $flagupdatedaily=1;
               }
             }
             if($todaystatus == "Present")
             {
               //echo "select * from db_dailyattendance where ID='$empid' and Today_Date='$todaydate1' and Month='$month' and Today_Status='Half-Day'";
               $chechdailyattn=mysql_query("select * from db_dailyattendance where ID='$empid' and Today_Date='$todaydate1' and Month='$month' and Today_Status='PL'");
               $numchechdailyattn=mysql_num_rows($chechdailyattn);
               if($numchechdailyattn > 0)
               {
               $rowcheck=mysql_fetch_array($chechdailyattn);
               $BalancePL=$rowcheck['BalancePL'];
               $BalancePL=$BalancePL + 1.0;
                $updatepresent=mysql_query("update db_employeemaster set BalancePL='$BalancePL' where id='$empid'");
                $updatepresentdaily=mysql_query("update db_dailyattendance set BalancePL='$BalancePL' where ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
                $flagupdatedaily=1;
               }
             }
       //code for converting 60 percentile to 100%
             $intlatehours=(int)$latehours/1;
             $modlatehours=$latehours-$intlatehours;
            $lthrs= ($modlatehours*100)/60;
            $latehrs=(float)$intlatehours+$lthrs;

       //code for converting 60 percentile to 100%
             $intothours=(int)$overtime/1;
             $modothours=$overtime-$intothours;
            $othrs= ($modothours*100)/60;
            $overtime_data=(float)$intothours+$othrs;
            if($singledouble == "double")
            {
              $sql10=mysql_query("update db_dailyattendance set TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',LT_Double='$latehours',LTDouble_Data='$latehrs',OT='$overtime',OT_Data='$overtime_data',Other_Status='$wohol' where ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
            }
            else
            {
              $sql10=mysql_query("update db_dailyattendance set TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',LT_Single='$latehours',LTSingle_Data='$latehrs',OT='$overtime',OT_Data='$overtime_data',Other_Status='$wohol' where ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
            }

       }
       else
       {
       //code for converting 60 percentile to 100%
             $intlatehours=(int)$latehours/1;
             $modlatehours=$latehours-$intlatehours;
            $lthrs= ($modlatehours*100)/60;
            $latehrs=(float)$intlatehours+$lthrs;

       //code for converting 60 percentile to 100%
             $intothours=(int)$overtime/1;
             $modothours=$overtime-$intothours;
            $othrs= ($modothours*100)/60;
            $overtime_data=(float)$intothours+$othrs;

         if($singledouble == "double")
         {
                $sqlcheckdaily=mysql_query("select * from db_dailyattendance where ID='$empid' and CompanyName='$company_name' and Month='$month' and Today_Date='$todaydate1'");
                $sqlnumcheck=mysql_num_rows($sqlcheckdaily);
                if($sqlnumcheck > 0)
                {
                $sql10up=mysql_query("update db_dailyattendance set Name='$name',BranchName='$branch',Status='$status',TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',Month='$month',BalancePL='$BalancePL',LT_Double='$latehours',LTDouble_Data='$latehrs',OT='$overtime',OT_Data='$overtime_data',Other_Status='$wohol' where ID='$empid' and CompanyName='$company_name' and Today_Date='$todaydate1'");
                }
                else
                {
      $sql10=mysql_query("insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,Today_Date,Month,BalancePL,LT_Double,LTDouble_Data,OT,OT_Data,Other_Status) values
          ('$empid','$name','$branch','$company_name','$status','$timesheet','$todaystatus','$timein1','$timeout1','$timein2','$timeout2','$timein3','$timeout3','$timein4','$timeout4','$totalwork','$todaydate1','$month','$BalancePL','$latehours','$latehrs','$overtime','$overtime_data','$wohol')");
                }
         }
         else
         {
                $sqlcheckdaily=mysql_query("select * from db_dailyattendance where ID='$empid' and CompanyName='$company_name' and Month='$month' and Today_Date='$todaydate1'");
                $sqlnumcheck=mysql_num_rows($sqlcheckdaily);
                if($sqlnumcheck > 0)
                {
                $sql10up=mysql_query("update db_dailyattendance set Name='$name',BranchName='$branch',Status='$status',TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',Month='$month',BalancePL='$BalancePL',LT_Single='$latehours',LTSingle_Data='$latehrs',OT='$overtime',OT_Data='$overtime_data',Other_Status='$wohol' where ID='$empid' and CompanyName='$company_name' and Today_Date='$todaydate1'");
                }
                else
                {
                $sql10=mysql_query("insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,Today_Date,Month,BalancePL,LT_Single,LTSingle_Data,OT,OT_Data,Other_Status) values
                    ('$empid','$name','$branch','$company_name','$status','$timesheet','$todaystatus','$timein1','$timeout1','$timein2','$timeout2','$timein3','$timeout3','$timein4','$timeout4','$totalwork','$todaydate1','$month','$BalancePL','$latehours','$latehrs','$overtime','$overtime_data','$wohol')");
                }

         }
       }
       $a=0;
    //echo "select * from db_dailyattendance where ID='$empid' and CompanyName='$company_name' and Month='$month' order by ID";
    $sqldaily=mysql_query("select * from db_dailyattendance where ID='$empid' and CompanyName='$company_name' and Month='$month' order by ID");
    $sqlnum=mysql_num_rows($sqldaily);
    if($sqlnum > 0)
    {
     while($sqlrow=mysql_fetch_array($sqldaily))
     {
        $Today_Date=$sqlrow['Today_Date'];
        $Today_Status=$sqlrow['Today_Status'];
        $Other_Status=$sqlrow['Other_Status'];
         if($Today_Date == "1")
         {
              if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
              {
               $D1=$Other_Status;
              }
              else if($Today_Status == "Present" && $Other_Status == "--Nill--")
              {
                $D1="P";
              }
              else if($Today_Status == "Absent")
              {
               $D1="A";
              }
              else if($Today_Status == "AdjL.")
              {
               $D1="P";
              }
              else if($Today_Status == "AdjW.")
              {
               $D1=$Other_Status;
              }
              else if($Today_Status == "W.O.")
              {
               $D1="W.O.";
              }
              else if($Today_Status == "Hol.")
              {
               $D1="Hol.";
              }
              else if($Today_Status == "PL")
              {
               $D1="PL";
              }
              else if($Today_Status == "ML")
              {
               $D1="ML";
              }
              else if($Today_Status == "CL")
              {
               $D1="CL";
              }
              else if($Today_Status == "Half-Day")
              {
                if($Other_Status == "H-UPL")
                {
                 $D1="P/2";
                }
                else if($Other_Status == "H-PL")
                {
                 $D1="PL/2";
                }
                else if($Other_Status == "H-CL")
                {
                 $D1="CL/2";
                }
                else if($Other_Status == "H-ML")
                {
                 $D1="ML/2";
                }
              }
              else if($Today_Status == "TOUR")
              {
               $D1="T";
              }
              else if($Today_Status == "UPL")
              {
               $D1=$Today_Status;
              }
         }
         if($Today_Date == "2")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D2=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D2="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D2="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D2="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D2=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D2="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D2="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D2="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D2="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D2="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D2="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D2="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D2="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D2="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D2="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D2=$Today_Status;
                   }
         }
         if($Today_Date == "3")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D3=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D3="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D3="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D3="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D3=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D3="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D3="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D3="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D3="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D3="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D3="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D3="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D3="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D3="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D3="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D3=$Today_Status;
                   }
         }
         if($Today_Date == "4")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D4=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D4="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D4="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D4="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D4=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D4="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D4="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D4="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D4="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D4="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D4="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D4="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D4="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D4="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D4="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D4=$Today_Status;
                   }
         }
         if($Today_Date == "5")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D5=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D5="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D5="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D5="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D5=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D5="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D5="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D5="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D5="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D5="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D5="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D5="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D5="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D5="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D5="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D5=$Today_Status;
                   }
         }
         if($Today_Date == "6")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D6=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D6="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D6="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D6="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D6=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D6="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D6="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D6="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D6="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D6="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D6="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D6="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D6="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D6="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D6="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D6=$Today_Status;
                   }
         }
         if($Today_Date == "7")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D7=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D7="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D7="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D7="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D7=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D7="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D7="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D7="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D7="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D7="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D7="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D7="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D7="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D7="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D7="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D7=$Today_Status;
                   }
         }
         if($Today_Date == "8")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D8=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D8="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D8="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D8="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D8=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D8="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D8="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D8="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D8="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D8="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D8="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D8="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D8="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D8="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D8="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D8=$Today_Status;
                   }
         }
         if($Today_Date == "9")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D9=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D9="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D9="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D9="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D9=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D9="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D9="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D9="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D9="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D9="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D9="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D9="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D9="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D9="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D9="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D9=$Today_Status;
                   }
         }
         if($Today_Date == "10")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D10=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D10="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D10="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D10="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D10=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D10="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D10="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D10="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D10="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D10="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D10="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D10="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D10="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D10="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D10="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D10=$Today_Status;
                   }
         }
         if($Today_Date == "11")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D11=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D11="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D11="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D11="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D11=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D11="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D11="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D11="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D11="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D11="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D11="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D11="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D11="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D11="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D11="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D11=$Today_Status;
                   }
         }
         if($Today_Date == "12")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D12=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D12="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D12="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D12="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D12=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D12="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D12="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D12="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D12="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D12="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D12="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D12="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D12="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D12="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D12="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D12=$Today_Status;
                   }
         }
         if($Today_Date == "13")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D13=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D13="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D13="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D13="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D13=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D13="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D13="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D13="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D13="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D13="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D13="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D13="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D13="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D13="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D13="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D13=$Today_Status;
                   }
         }
         if($Today_Date == "14")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D14=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D14="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D14="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D14="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D14=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D14="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D14="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D14="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D14="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D14="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D14="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D14="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D14="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D14="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D14="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D14=$Today_Status;
                   }
         }
         if($Today_Date == "15")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D15=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D15="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D15="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D15="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D15=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D15="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D15="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D15="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D15="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D15="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D15="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D15="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D15="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D15="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D15="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D15=$Today_Status;
                   }
         }
         if($Today_Date == "16")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D16=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D16="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D16="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D16="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D16=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D16="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D16="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D16="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D16="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D16="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D16="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D16="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D16="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D16="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D16="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D16=$Today_Status;
                   }
         }
         if($Today_Date == "17")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D17=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D17="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D17="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D17="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D17=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D17="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D17="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D17="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D17="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D17="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D17="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D17="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D17="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D17="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D17="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D17=$Today_Status;
                   }
         }
         if($Today_Date == "18")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D18=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D18="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D18="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D18="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D18=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D18="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D18="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D18="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D18="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D18="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D18="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D18="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D18="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D18="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D18="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D18=$Today_Status;
                   }
         }
         if($Today_Date == "19")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D19=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D19="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D19="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D19="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D19=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D19="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D19="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D19="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D19="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D19="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D19="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D19="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D19="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D19="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D19="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D19=$Today_Status;
                   }
         }
         if($Today_Date == "20")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D20=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D20="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D20="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D20="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D20=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D20="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D20="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D20="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D20="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D20="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D20="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D20="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D20="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D20="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D20="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D20=$Today_Status;
                   }
         }
         if($Today_Date == "21")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D21=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D21="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D21="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D21="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D21=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D21="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D21="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D21="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D21="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D21="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D21="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D21="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D21="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D21="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D21="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D21=$Today_Status;
                   }
         }
         if($Today_Date == "22")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D22=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D22="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D22="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D22="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D22=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D22="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D22="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D22="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D22="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D22="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D22="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D22="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D22="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D22="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D22="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D22=$Today_Status;
                   }
         }
         if($Today_Date == "23")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D23=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D23="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D23="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D23="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D23=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D23="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D23="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D23="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D23="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D23="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D23="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D23="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D23="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D23="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D23="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D23=$Today_Status;
                   }
         }
         if($Today_Date == "24")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D24=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D24="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D24="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D24="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D24=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D24="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D24="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D24="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D24="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D24="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D24="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D24="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D24="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D24="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D24="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D24=$Today_Status;
                   }
         }
         if($Today_Date == "25")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D25=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D25="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D25="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D25="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D25=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D25="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D25="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D25="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D25="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D25="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D25="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D25="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D25="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D25="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D25="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D25=$Today_Status;
                   }
         }
         if($Today_Date == "26")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D26=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D26="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D26="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D26="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D26=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D26="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D26="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D26="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D26="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D26="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D26="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D26="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D26="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D26="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D26="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D26=$Today_Status;
                   }
         }
         if($Today_Date == "27")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D27=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D27="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D27="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D27="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D27=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D27="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D27="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D27="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D27="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D27="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D27="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D27="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D27="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D27="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D27="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D27=$Today_Status;
                   }
         }
         if($Today_Date == "28")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D28=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D28="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D28="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D28="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D28=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D28="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D28="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D28="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D28="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D28="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D28="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D28="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D28="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D28="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D28="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D28=$Today_Status;
                   }
         }
         if($Today_Date == "29")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D29=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D29="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D29="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D29="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D29=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D29="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D29="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D29="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D29="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D29="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D29="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D29="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D29="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D29="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D29="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D29=$Today_Status;
                   }
         }
         if($Today_Date == "30")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D30=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D30="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D30="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D30="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D30=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D30="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D30="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D30="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D30="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D30="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D30="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D30="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D30="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D30="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D30="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D30=$Today_Status;
                   }
         }
         if($Today_Date == "31")
         {
                   if($Today_Status == "Present" && ($Other_Status == "W.O." || $Other_Status == "Hol."))
                   {
                    $D31=$Other_Status;
                   }
                   else if($Today_Status == "Present" && $Other_Status == "--Nill--")
                   {
                     $D31="P";
                   }
                   else if($Today_Status == "Absent")
                   {
                    $D31="A";
                   }
                   else if($Today_Status == "AdjL.")
                   {
                    $D31="P";
                   }
                   else if($Today_Status == "AdjW.")
                   {
                    $D31=$Other_Status;
                   }
                   else if($Today_Status == "W.O.")
                   {
                    $D31="W.O.";
                   }
                   else if($Today_Status == "Hol.")
                   {
                    $D31="Hol.";
                   }
                   else if($Today_Status == "PL")
                   {
                    $D31="PL";
                   }
                   else if($Today_Status == "ML")
                   {
                    $D31="ML";
                   }
                   else if($Today_Status == "CL")
                   {
                    $D31="CL";
                   }
                   else if($Today_Status == "Half-Day")
                   {
                     if($Other_Status == "H-UPL")
                     {
                      $D31="P/2";
                     }
                     else if($Other_Status == "H-PL")
                     {
                      $D31="PL/2";
                     }
                     else if($Other_Status == "H-CL")
                     {
                      $D31="CL/2";
                     }
                     else if($Other_Status == "H-ML")
                     {
                      $D31="ML/2";
                     }
                   }
                   else if($Today_Status == "TOUR")
                   {
                    $D31="T";
                   }
                   else if($Today_Status == "UPL")
                   {
                    $D31=$Today_Status;
                   }
         }

         if($Today_Status == "Present" && $Other_Status == "W.O.")
         {
          $d=$d + 1;
         }
         if($Today_Status == "Present" && $Other_Status == "--Nill--")
         {
          $a=$a+1;
         }
         if($Today_Status == "Present" && $Other_Status == "Hol.")
         {
          $b=$b+1;
         }
         if($Today_Status == "AdjW." && $Other_Status == "W.O.")
         {
          $d=$d+1;
         }
         if($Today_Status == "Hol." && $Other_Status == "Hol.")
         {
          $b=$b+1;
         }
         if($Today_Status == "Absent" && $Other_Status == "UPL")
         {
          $e=$e+1;
         }
         if($Today_Status == "PL" || $Today_Status == "CL" || $Today_Status == "ML")
         {
          $c=$c + 1;
         }
         if($Today_Status == "Half-Day")
         {
            if($Other_Status == "H-PL")
            {
              $a=$a+0.5;
              $c=$c+0.5;
            }
            if($Other_Status == "H-UPL")
            {
              $a=$a+0.5;
              $e=$e+0.5;
            }
            if($Other_Status == "H-CL")
            {
              $a=$a+0.5;
              $c=$c+0.5;
            }
            if($Other_Status == "H-UCL")
            {
              $a=$a+0.5;
              $e=$e+0.5;
            }
            if($Other_Status == "H-ML")
            {
              $a=$a+0.5;
              $c=$c+0.5;
            }
            if($Other_Status == "H-UML")
            {
              $a=$a+0.5;
              $e=$e+0.5;
            }
         }
         if($Today_Status == "TOUR")
         {
          $a=$a + 1;
         }
         if($Today_Status == "AdjL.")
         {
          $a=$a + 1;
         }
     }
    }
    $f=$a + $b + $c + $d + $e;
   /* $f=$a + $b + $c + $e;  */

    $sqldel=mysql_query("delete from monthlychildattend where CompanyName='$company_name' and ID='$empid' and Month='$month'");
   /* if($empid == 1025)
    {
echo "insert into monthlychildattend (ID,Name,BranchName,CompanyName,Month,D1,D2,D3,D4,D5,D6,D7,D8,D9,D10,D11,D12,D13,D14,D15,D16,D17,D18,D19,D20,D21,D22,D23,D24,D25,D26,D27,D28,D29,D30,D31,Working,Holiday,Leave1,WeeklyOff,Absent,Total) values('$empid','$name','$branch','$company_name','$month','$D1','$D2','$D3','$D4','$D5','$D6','$D7','$D8','$D9','$D10','$D11','$D12','$D13','$D14','$D15','$D16','$D17','$D18','$D19','$D20','$D21','$D22','$D23','$D24','$D25','$D26','$D27','$D28','$D29','$D30','$D31','$a','$b','$c','$d','$e','$f')";
    }*/
    $sqlinsert=mysql_query("insert into monthlychildattend (ID,Name,BranchName,CompanyName,Month,D1,D2,D3,D4,D5,D6,D7,D8,D9,D10,D11,D12,D13,D14,D15,D16,D17,D18,D19,D20,D21,D22,D23,D24,D25,D26,D27,D28,D29,D30,D31,Working,Holiday,Leave1,WeeklyOff,Absent,Total) values('$empid','$name','$branch','$company_name','$month','$D1','$D2','$D3','$D4','$D5','$D6','$D7','$D8','$D9','$D10','$D11','$D12','$D13','$D14','$D15','$D16','$D17','$D18','$D19','$D20','$D21','$D22','$D23','$D24','$D25','$D26','$D27','$D28','$D29','$D30','$D31','$a','$b','$c','$d','$e','$f')");

//for saving in monthlywage
 $OTHoursWorked = 0;
$LTDoubleHours = 0;
$LTSingleHours = 0;
$basic = 0;
$da = 0;
    $sqlmonth=mysql_query("select add_arrears,ded_other,ded_lic,ded_rdamount,ded_tds,ded_advance from db_monthlywage where id ='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'");
     $rowwage=mysql_fetch_array($sqlmonth);
     $add_arrears=$rowwage['add_arrears'];
     $ded_other=$rowwage['ded_other'];
     $ded_lic=$rowwage['ded_lic'];
     $ded_rdamount=$rowwage['ded_rdamount'];
     $ded_tds=$rowwage['ded_tds'];
     $ded_advance=$rowwage['ded_advance'];

     $sqlcheck=mysql_query("select ID from db_dailyattendance where CompanyName='$company_name',Today_Date='$todaydate1',Month='$month'");
     $numcheck=mysql_num_rows($sqlcheck);
     if($numcheck < 0)
     {
       $res=1;
     }
     else
     {
       $res=2;
     }

     if($res == 1)
     {
     $sqlemp=mysql_query("select basic,da,Staff_Worker from db_employeeMaster where id='$empid' and BranchName='$branch' and CompanyName='$company_name'");
     $rowemp=mysql_fetch_array($sqlemp);
     $basic = 0;
     $da= 0;
     $Staff_Worker=$rowemp['Staff_Worker'];
     $basic=$rowemp['basic'];
     $da=$rowemp['da'];

     $sqldaily=mysql_query("select sum(OT_Data) as otwork,sum(LTDouble_Data) as ltwork,sum(LTSingle_Data) as ltsingle from db_DailyAttendance where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'");
    $rowdaily=mysql_fetch_array($sqldaily);
    $OTHoursWorked =$rowdaily['otwork'];
    $LTDoubleHours =$rowdaily['ltwork'];
    $LTSingleHours =$rowdaily['ltsingle'];

    $sqlmonthlychild=mysql_query("select Working,Absent,Leave,WeeklyOff,holiday from MonthlyChildAttend where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and  Month='$month'");
    $rowmonthlychild=mysql_fetch_array($sqlmonthlychild);
    $Weekly = $rowmonthlychild['WeeklyOff'];
    $leave  = $rowmonthlychild['Leave'];
    $Absent  = $rowmonthlychild['Absent'];
    $Present  = $rowmonthlychild['Working'];
    $holy  = $rowmonthlychild['holiday'];

    $sqlmonthup = mysql_query("update DB_MonthlyWage set Name='$name',BranchName='$branch',CompanyName='$company_name',month='$month',DaysInMonth='$num_of_days',Staff_Worker='$Staff_Worker',Basic='$basic',DA='$da',AdvOpeningBalance='0',Ded_Advance='0',Ded_Other='0',Ded_LIC='0',pf='0',esi='0',Ded_RDAmount='0',Ded_TDS='0',ProfTax='0',TotalAdditions='0',TotalDeductions='0',OTWorkedHrs='$OTHoursWorked',OTAmount='0',LTDoubleHrs='$LTDoubleHours',LTDoubleAmt='0',LTSingleHrs='$LTSingleHours',LTSingleAmt='0',GrossAmt='0',NetPayment='0',Balance_PL='$BalancePL',Balance_CL='$balancecl',Balance_ML='$balanceml',Present='$Present',Absent='$Absent',leave1='$leave',WeeklyOFF='$Weekly',Holiday='$holy' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'");
     }
     else if($res == 2)
     {
      $sqlemp=mysql_query("select basic,da,Staff_Worker from db_employeeMaster where id='$empid' and BranchName='$branch' and CompanyName='$company_name'");
      $rowsqlemp=mysql_fetch_array($sqlemp);
      $basic = 0;
      $da = 0;

      $sqldaily=mysql_query("select sum(OT_Data) as otdata,sum(LTDouble_Data) as ltdata,sum(LTSingle_Data) as ltsingle from db_DailyAttendance where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'");
$rowdaily=mysql_fetch_array($sqldaily);
    $OTHoursWorked =$rowdaily['otdata'];
    $LTDoubleHours =$rowdaily['ltdata'];
    $LTSingleHours =$rowdaily['ltsingle'];

    $sqlchild=mysql_query("select Working,Absent,Leave,WeeklyOff,holiday from MonthlyChildAttend where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and Month='$month'");
    $rowchild=mysql_fetch_array($sqlchild);
    $Weekly = $rowchild['WeeklyOff'];
    $leave  = $rowchild['Leave'];
    $Absent  = $rowchild['Absent'];
    $Present  = $rowchild['Working'];
    $holy  = $rowchild['holiday'];

    $sqlmonthdelete=mysql_query("delete from DB_MonthlyWage  where id ='$empid' and CompanyName='$company_name' and month1='$month'");

    $sqlup=mysql_query("update DB_MonthlyWage set Name='$name',BranchName='$branch',CompanyName='$company_name',month='$month',DaysInMonth='$num_of_days',Staff_Worker='$Staff_Worker',Basic='$basic',DA='$da',AdvOpeningBalance='0',Ded_Advance='0',Ded_Other='0',Ded_LIC='0',pf='0',esi='0',Ded_RDAmount='0',Ded_TDS='0',ProfTax='0',TotalAdditions='0',TotalDeductions='0',OTWorkedHrs='$OTHoursWorked',OTAmount='0',LTDoubleHrs='$LTDoubleHours',LTDoubleAmt='0',LTSingleHrs='$LTSingleHours',LTSingleAmt='0',GrossAmt='0',NetPayment='0',Balance_PL='$BalancePL',Balance_CL='$balancecl',Balance_ML='$balanceml',Present='$Present',Absent='$Absent',leave1='$leave',WeeklyOFF='$Weekly',Holiday='$holy' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'");

     }

     $sqlupdate=mysql_query("update db_monthlywage set Add_Arrears='$add_arrears',Ded_Other='$ded_other',Ded_LIC='$ded_lic',Ded_RDAmount='$ded_rdamount',Ded_TDS='$ded_tds',Ded_Advance='$ded_advance' where id='$empid' and BranchName='$branch' and CompanyName='$company_name' and month1='$month'");

//end of saving in monthlywage
/*    if($singledouble=="double")
    {
       //code for converting 60 percentile to 100%
             $intlatehours=(int)$latehours/1;
             $modlatehours=$latehours-$intlatehours;
            $lthrs= ($modlatehours*100)/60;
            $latehrs=(float)$intlatehours+$lthrs;

       $sql13=mysql_query("update db_dailyattendance set LT_Double='$latehours',LTDouble_Data='$latehrs' where TimeSheet='$timesheet' and ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
    }*/


/*       $sql10=mysql_query("update db_dailyattendance set TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',OT='$overtime',Remarks='$remarks',Other_Status='$substatus',Suffix_Prefix='$presuffix' where TimeSheet='$timesheet' and ID='$empid' and Today_Date='$todaydate1' and Month='$month'");   */
  //insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,OT,OT_Data,LT_Double,LTDouble_Data,LT_Single,LTSingle_Data,BalancePL,BalanceCL,BalanceML,Today_Date,Other_Status,Month,Remarks,Suffix_Prefix) values
     /*  if($flagupdatedaily == 1)
       {
         $sql10=mysql_query("update db_dailyattendance set TimeSheet='$timesheet',Today_Status='$todaystatus',In1='$timein1',Out1='$timeout1',In2='$timein2',Out2='$timeout2',In3='$timein3',Out3='$timeout3',In4='$timein4',Out4='$timeout4',TotalWorking='$totalwork',OT='$overtime',BalancePL='$BalancePL' where ID='$empid' and Today_Date='$todaydate1' and Month='$month'");
       }
       else
       {
$sql10=mysql_query("insert into db_dailyattendance (ID,Name,BranchName,CompanyName,Status,TimeSheet,Today_Status,In1,Out1,In2,Out2,In3,Out3,In4,Out4,TotalWorking,Today_Date,Month,BalancePL) values
    ('$empid','$name','$branch','$company_name','$status','$timesheet','$todaystatus','$timein1','$timeout1','$timein2','$timeout2','$timein3','$timeout3','$timein4','$timeout4','$totalwork','$todaydate1','$month','$BalancePL')");
       }*/


    if($presuffix == "suffix")
    {
    $sql11=mysql_query("select max(sno) as maxsno from db_adjustmentwork");
    $row=mysql_fetch_array($sql11);
    $maxsno=$row['maxsno']+1;

    $sql12=mysql_query("insert into db_adjustmentwork(sno,id,AdjWork,AdjL) values ('$maxsno','$empid','$todaydate','1')");
    }
    echo $todaydate."<###>".$BalancePL;