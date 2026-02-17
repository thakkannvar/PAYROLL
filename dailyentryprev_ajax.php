<?php
    if(!isset($_SESSION))
        {
          session_start();
        }
     $oper = $_REQUEST["oper"];
        $company_name=$_SESSION['COMPANY_NAME'];
     include('dbconnection.php');
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
if($oper=="setdate")
{
       $datemonth = $_REQUEST["datemonth"];
      $monthselect=date('M',strtotime($datemonth));
      $yearselect=date('Y',strtotime($datemonth));

      $monthpiece=substr($month,0,3);


       if($monthselect==$monthpiece && $yearselect==$year)
       {
         echo "1"."<###>".$datemonth;
       }
       else
       {
         echo "Please verify month and year selected.";
       }
}

if($oper=="updatetable")
{
       $datemonth = $_REQUEST["datemonth"];

      $datemonthsql=date('Y-m-d',strtotime($datemonth));

      $datemonth=date('m/d/Y',strtotime($datemonth));
            $todaydate=date('d',strtotime($datemonthsql));
            $todaymonth=date('m',strtotime($datemonthsql));
            $todayyear=date('Y',strtotime($datemonthsql));
            $month=$todaymonth."/".$todayyear;


          $sql6=mysql_query("select * from db_dailyattendance where Today_Date='$todaydate' and Month='$month'");
          $num=mysql_num_rows($sql6);
          if($num>0)
          {
           echo "1"."--".$datemonth;
          }
          else
          {
            echo $datemonthsql;
                    $conn=odbc_connect('erp','','RamaChandra');
                    if (!$conn)
                      {exit("Connection Failed: " . $conn);}
                      $first=0;
                    $sql="SELECT * FROM log where LogDate = #$datemonth# order by LogID,LogTime";
                    $rs=odbc_exec($conn,$sql);
                    if (!$rs)
                      {exit("Error in SQL");}
                       $i=1;
                      while (odbc_fetch_row($rs))
                      {
                      $SrNo=odbc_result($rs,"SrNo");
                      $LogID=odbc_result($rs,"LogID");
                      $LogDate=odbc_result($rs,"LogDate");
                      $LogTime=odbc_result($rs,"LogTime");
                       //$LogTime=time('h:i:s',strtotime($LogTime));
                      //echo $SrNo."--".$LogTime."--".$LogID."--".$LogDate."<br/>";


                      $sql21=mysql_query("select * from db_employeemaster where id='$LogID'");
                      $totaltime=0;
                      while($row4=mysql_fetch_array($sql21))
                      {

                       $BranchName=$row4['BranchName'];
                       $Name=$row4['Name'];
                       $Status=$row4['Status'];
                       $TimeSheet=$row4['TimeSheet'];
                        $Staff_Worker=$row4['Staff_Worker'];  
                       $CreditCL=$row4['CreditCL'];
                       $OpeningCL=$row4['OpeningCL'];
                       $EnjoyedCL=$row4['EnjoyedCL'];
                       $BalanceCL=$CreditCL+$OpeningCL-$EnjoyedCL;

                       $CreditPL=$row4['CreditPL'];
                       $OpeningPL=$row4['OpeningPL'];
                       $EnjoyedPL=$row4['EnjoyedPL'];
                       $BalancePL=$CreditPL+$OpeningPL-$EnjoyedPL;

                       $CreditML=$row4['CreditML'];
                       $OpeningML=$row4['OpeningML'];
                       $EnjoyedML=$row4['EnjoyedML'];
                       $BalanceML=$CreditML+$OpeningML-$EnjoyedML;

                       if($first!=$LogID)
                         {
                           $i=1;
                         $sql1=mysql_query("insert into db_dailyattendance(ID,Name,BranchName,CompanyName,Status,TimeSheet,BalancePL,BalanceCL,BalanceML,In1,Today_Date,Month) values ('$LogID',
                         '$Name','$BranchName','$company_name','$Status','$TimeSheet','$BalancePL','$BalanceCL','$BalanceML','$LogTime','$todaydate','$month')");
                         $In1=$LogTime;
                         }
                         if($i==2)
                         {
                           $sql2=mysql_query("update db_dailyattendance set Out1='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $Out1=$LogTime;

                         $datein1piece=substr($In1,11,8);
                         $dateout1piece=substr($Out1,11,8);
                         $firstdiff=gmdate("H:i:s", strtotime($dateout1piece) - strtotime($datein1piece));
                         $totaltime=$firstdiff;
                         //echo $firstdiff;
                         }
                         if($i==3)
                         {
                           $sql3=mysql_query("update db_dailyattendance set In2='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $In2=$LogTime;
                         }
                         if($i==4)
                         {
                           $sql4=mysql_query("update db_dailyattendance set Out2='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $Out2=$LogTime;

                         $datein2piece=substr($In2,11,8);
                         $dateout2piece=substr($Out2,11,8);
                         $seconddiff=gmdate("H:i:s", strtotime($dateout2piece) - strtotime($datein2piece));

                         $secs = strtotime($seconddiff)-strtotime("00:00:00");
                        $totaltime = date("H:i:s",strtotime($totaltime)+$secs);
                         }
                         if($i==5)
                         {
                           $sql5=mysql_query("update db_dailyattendance set In3='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $In3=$LogTime;
                         }
                         if($i==6)
                         {
                           $sql6=mysql_query("update db_dailyattendance set Out3='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $Out3=$LogTime;

                         $datein3piece=substr($In3,11,8);
                         $dateout3piece=substr($Out3,11,8);
                         $thirddiff=gmdate("H:i:s", strtotime($dateout3piece) - strtotime($datein3piece));

                         $secs = strtotime($thirddiff)-strtotime("00:00:00");
                        $totaltime = date("H:i:s",strtotime($totaltime)+$secs);
                         }
                         if($i==7)
                         {
                           $sql7=mysql_query("update db_dailyattendance set In4='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $In4=$LogTime;
                         }
                         if($i==8)
                         {
                           $sql8=mysql_query("update db_dailyattendance set Out4='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $Out4=$LogTime;

                         $datein4piece=substr($In4,11,8);
                         $dateout4piece=substr($Out4,11,8);
                         $fourthdiff=gmdate("H:i:s", strtotime($dateout4piece) - strtotime($datein4piece));

                         $secs = strtotime($fourthdiff)-strtotime("00:00:00");
                        $totaltime = date("H:i:s",strtotime($totaltime)+$secs);
                         }

                         if($In1!="" && $Out1!="" && $In2!="" && $Out2!="")
                         {
                          $todaystatus="Present";
                         }
                         if($In3!="" && $Out3!="" && $In4!="" && $Out4!="")
                         {
                          $todaystatus="Present";
                         }
                         if($In1=="" && $Out1=="" && $In2=="" && $Out2=="")
                         {
                          $todaystatus="Absent";
                         }
                         if($In3=="" && $Out3=="" && $In4=="" && $Out4=="")
                         {
                          $todaystatus="Absent";
                         }
                         if($In1!="" || $In3!="")
                         {
                          $todaystatus="Half-Day";
                         }

                         $j=$i%2;
                         if($j==0)
                         {


                          $hms = date('h.i',strtotime($totaltime));
                          if($hms>8.00)
                          {
                           $ot=$hms-8.00;
                            $hmsdata = explode(":",$totaltime);
                            $otdata=($hmsdata[0] + ($hmsdata[1]/60));
                            $otdata=$otdata-8.00;
                          }
                          if($hms<8.00)
                          {
                           $lt=8.00-$hms;
                            $hmsltdata = explode(":",$totaltime);
                            $ltdata=($hmsltdata[0] + ($hmsltdata[1]/60));
                            $ltdata=8.00-$ltdata;
                          }
                          $sql11=mysql_query("update db_dailyattendance set TotalWorking='$hms',OT='$ot',OT_Data='$otdata',LT_Single='$lt',LTSingle_Data='$ltdata' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         }


                         $sql9=mysql_query("update db_dailyattendance set Today_Status='$todaystatus' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");

                         $i++;
                        $first=$LogID;
                      }

                      }//end of while of access database
                    odbc_close($conn);
          }
}
if($oper=="updatetable2")
{
                    $dateup = $_REQUEST["dateup"];
                    $dateupsql=date('Y-m-d',strtotime($dateup));
                    echo $dateupsql;
                   $todaydate=date('d',strtotime($dateupsql));
                   $todaymonth=date('m',strtotime($dateupsql));
                   $todayyear=date('Y',strtotime($dateupsql));
                   $month=$todaymonth."/".$todayyear;


                    $conn=odbc_connect('erp','','RamaChandra');
                    if (!$conn)
                      {exit("Connection Failed: " . $conn);}
                      $first=0;
                    $sql="SELECT * FROM log where LogDate = #$dateup# order by LogID,LogTime";
                    $rs=odbc_exec($conn,$sql);
                    if (!$rs)
                      {exit("Error in SQL");}
                       $i=1;
                      while (odbc_fetch_row($rs))
                      {
                      $SrNo=odbc_result($rs,"SrNo");
                      $LogID=odbc_result($rs,"LogID");
                      $LogDate=odbc_result($rs,"LogDate");
                      $LogTime=odbc_result($rs,"LogTime");
                       //$LogTime=time('h:i:s',strtotime($LogTime));
                      //echo $SrNo."--".$LogTime."--".$LogID."--".$LogDate."<br/>";

                      $sql21=mysql_query("select * from db_employeemaster where id='$LogID'");
                      $totaltime=0;
                      while($row4=mysql_fetch_array($sql21))
                      {
                       $BranchName=$row4['BranchName'];
                       $Name=$row4['Name'];
                       $Status=$row4['Status'];
                       $TimeSheet=$row4['TimeSheet'];

                       $CreditCL=$row4['CreditCL'];
                       $OpeningCL=$row4['OpeningCL'];
                       $EnjoyedCL=$row4['EnjoyedCL'];
                       $BalanceCL=$CreditCL+$OpeningCL-$EnjoyedCL;

                       $CreditPL=$row4['CreditPL'];
                       $OpeningPL=$row4['OpeningPL'];
                       $EnjoyedPL=$row4['EnjoyedPL'];
                       $BalancePL=$CreditPL+$OpeningPL-$EnjoyedPL;

                       $CreditML=$row4['CreditML'];
                       $OpeningML=$row4['OpeningML'];
                       $EnjoyedML=$row4['EnjoyedML'];
                       $BalanceML=$CreditML+$OpeningML-$EnjoyedML;

                       if($first!=$LogID)
                         {
                           $i=1;
                         $sql1=mysql_query("update db_dailyattendance set In1='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $In1=$LogTime;
                         }
                         if($i==2)
                         {
                           $sql2=mysql_query("update db_dailyattendance set Out1='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $Out1=$LogTime;

                         $datein1piece=substr($In1,11,8);
                         $dateout1piece=substr($Out1,11,8);
                         $firstdiff=gmdate("H:i:s", strtotime($dateout1piece) - strtotime($datein1piece));
                         $totaltime=$firstdiff;
                         //echo $firstdiff;
                         }
                         if($i==3)
                         {
                           $sql3=mysql_query("update db_dailyattendance set In2='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $In2=$LogTime;
                         }
                         if($i==4)
                         {
                           $sql4=mysql_query("update db_dailyattendance set Out2='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $Out2=$LogTime;

                         $datein2piece=substr($In2,11,8);
                         $dateout2piece=substr($Out2,11,8);
                         $seconddiff=gmdate("H:i:s", strtotime($dateout2piece) - strtotime($datein2piece));

                         $secs = strtotime($seconddiff)-strtotime("00:00:00");
                        $totaltime = date("H:i:s",strtotime($totaltime)+$secs);
                         }
                         if($i==5)
                         {
                           $sql5=mysql_query("update db_dailyattendance set In3='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $In3=$LogTime;
                         }
                         if($i==6)
                         {
                           $sql6=mysql_query("update db_dailyattendance set Out3='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $Out3=$LogTime;

                         $datein3piece=substr($In3,11,8);
                         $dateout3piece=substr($Out3,11,8);
                         $thirddiff=gmdate("H:i:s", strtotime($dateout3piece) - strtotime($datein3piece));

                         $secs = strtotime($thirddiff)-strtotime("00:00:00");
                        $totaltime = date("H:i:s",strtotime($totaltime)+$secs);
                         }
                         if($i==7)
                         {
                           $sql7=mysql_query("update db_dailyattendance set In4='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $In4=$LogTime;
                         }
                         if($i==8)
                         {
                           $sql8=mysql_query("update db_dailyattendance set Out4='$LogTime' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         $Out4=$LogTime;

                         $datein4piece=substr($In4,11,8);
                         $dateout4piece=substr($Out4,11,8);
                         $fourthdiff=gmdate("H:i:s", strtotime($dateout4piece) - strtotime($datein4piece));

                         $secs = strtotime($fourthdiff)-strtotime("00:00:00");
                        $totaltime = date("H:i:s",strtotime($totaltime)+$secs);
                         }


                         if($In1!="" && $Out1!="" && $In2!="" && $Out2!="")
                         {
                          $todaystatus="Present";
                         }
                         if($In3!="" && $Out3!="" && $In4!="" && $Out4!="")
                         {
                          $todaystatus="Present";
                         }
                         if($In1=="" && $Out1=="" && $In2=="" && $Out2=="")
                         {
                          $todaystatus="Absent";
                         }
                         if($In3=="" && $Out3=="" && $In4=="" && $Out4=="")
                         {
                          $todaystatus="Absent";
                         }
                         if($In1!="" || $In3!="")
                         {
                          $todaystatus="Half-Day";
                         }

                         $j=$i%2;
                         if($j==0)
                         {


                          $hms = date('h.i',strtotime($totaltime));
                          if($hms>8.00)
                          {
                           $ot=$hms-8.00;
                            $hmsdata = explode(":",$totaltime);
                            $otdata=($hmsdata[0] + ($hmsdata[1]/60));
                            $otdata=$otdata-8.00;
                          }
                          if($hms<8.00)
                          {
                           $lt=8.00-$hms;
                            $hmsltdata = explode(":",$totaltime);
                            $ltdata=($hmsltdata[0] + ($hmsltdata[1]/60));
                            $ltdata=8.00-$ltdata;
                          }
                          $sql11=mysql_query("update db_dailyattendance set TotalWorking='$hms',OT='$ot',OT_Data='$otdata',LT_Single='$lt',LTSingle_Data='$ltdata' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");
                         }


                         $sql9=mysql_query("update db_dailyattendance set Today_Status='$todaystatus' where ID='$LogID' and Today_Date='$todaydate' and Month='$month'");


                         $i++;
                        $first=$LogID;
                      }

                      }//end of while of access database
                    odbc_close($conn);
}
?>