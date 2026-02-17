<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
    include('dbconnection.php');

        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];

        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);

        $monthsql=$month_in_num."/".$year;


    $branch = $_GET['branch'];
    $empid = $_GET['empid'];
    $name = $_GET['name'];
    $numofdays = $_GET['numofdays'];
    $modifybit = $_GET['modifybit'];

      $countpresent=0;
      $countpl=0;
      $countpl1=0;
      $countcl=0;
      $countml=0;
      $BalancePLinsert=0;
      $BalanceCLinsert=0;
      $BalanceMLinsert=0;
      $countabsent=0;
      $counthol=0;
      $countleave=0;
      $countwo=0;
      $countoswo=0;
      $BalancePLhalfpl=0;

      $totalot=0;
      $totalltd=0;
      $totallts=0;

    $checkrecord=mysql_query("select * from db_monthlyattendance where id='$empid' and Month='$monthsql'");
    $numcheck=mysql_num_rows($checkrecord);
    if($numcheck > 0) //for updating record
    {
              for($i=1;$i<=$numofdays;$i++)
              {
              $x="status_{$i}";
              $status=$_GET[$x];

              $y="ot_{$i}";
              $ot=$_GET[$y];
                 //code for converting 60 percentile to 100%
                       $intot=(int)$ot/1;
                       $modot=$ot-$intot;
                      $othrs= ($modot*100)/60;
                      $ot_data=(float)$intot+$othrs;

                      //echo (float)$intot;
                 //(int)$ot/1+(ot-((int)ot/1)*100)/100


              $z="ltd_{$i}";
              $ltd=$_GET[$z];
                 //code for converting 60 percentile to 100%
                       $intltd=(int)$ltd/1;
                       $modltd=$ltd-$intltd;
                      $ltdhrs= ($modltd*100)/60;
                      $ltd_data=(float)$intltd+$ltdhrs;

              $a="lts_{$i}";
              $lts=$_GET[$a];
                 //code for converting 60 percentile to 100%
                       $intlts=(int)$lts/1;
                       $modlts=$lts-$intlts;
                      $ltshrs= ($modlts*100)/60;
                      $lts_data=(float)$intlts+$ltshrs;

              $b="oswo_{$i}";
              $oswo=$_GET[$b];
             // echo $oswo." ".$status."<br>";
                if($status == "Present" )
                {
                  $countpresent = $countpresent + 1;
                  $statuschild="P";
                }
                if($status == "TOUR" )
                {
                  $countpresent = $countpresent + 1;
                  $statuschild="T";
                }
                if($status == "PL")
                {
                  $countpl1 = $countpl1 + 1;
                  $statuschild="PL";
                }
                if($status == "CL")
                {
                  $countcl = $countcl + 1;
                  $statuschild="CL";
                }
                if($status == "PL" || $status == "CL")
                {
                  $countpl = $countpl + 1;
                  //$statuschild="PL";
                }
                if($status == "ML")
                {
                  $countml = $countml + 1;
                  $statuschild="ML";
                }
                if($oswo == "H-PL")
                {
                  $countoswo = $countoswo + 0.50;
                  $countpresent = $countpresent + 0.50;

                  $statuschild="PL/2";
                }

                if($status == "Holiday")
                {
                  $counthol = $counthol + 1;
                  $statuschild="Hol.";
                }
                  if($status == "Hol.")
                {
                  $counthol = $counthol + 1;
                  $statuschild="Hol.";
                }

                if($status == "W.O.")
                {
                  $countwo = $countwo + 1;
                  $statuschild="W.O.";
                }
                if($status == "Absent")
                {
                  $countabsent = $countabsent + 1;
                  $statuschild="Abs.";
                }
                if($status == "UPL")
                {
                  $countabsent = $countabsent + 1;
                  $statuschild="UPL";
                }
                if($oswo == "H-UPL")
                {
                   $countabsent=$countabsent+0.5;
                    $countpresent = $countpresent + 0.50;
                  $statuschild="UPL/2";
                }

                if($status=="AdjWork" && $oswo=="Hol.")
                {
                   $counthol = $counthol + 1;
                   $statuschild="Hol.";
                }
                   if($status=="AdjWork" && $oswo=="W.O.")
                {
                   $countwo = $countwo + 1;
                  $statuschild="W.O.";
                }
                 if($status=="AdjLeave")
                {
                    $countpresent = $countpresent + 1;
                     $statuschild="P";
                }
              //echo "update db_monthlyattendance set status='$status',OT='$ot',LT_Double='$ltd',LT_Single='$lts',Other_Status='$oswo',BranchName='$branch',OT_Data='$ot_data',LTDouble_Data='$ltd_data',LTSingle_Data='$lts_data' where ID='$empid' and Company='$company_name' and Month='$monthsql' and date1='$i'";
              $sql1=mysql_query("update db_monthlyattendance set status='$status',OT='$ot',LT_Double='$ltd',LT_Single='$lts',Other_Status='$oswo',BranchName='$branch',OT_Data='$ot_data',LTDouble_Data='$ltd_data',LTSingle_Data='$lts_data' where ID='$empid' and Company='$company_name' and Month='$monthsql' and date1='$i'");

               $sqlupdate=mysql_query("update monthlychildattend set D$i='$statuschild' where ID='$empid' and CompanyName='$company_name' and Month='$monthsql'");

            $totalot=$totalot + $ot_data;
            $totalltd=$totalltd + $ltd;
            $totallts=$totallts + $lts;


                    /* if($status == "AdjWork")
                    {
                        $todaydate=$i.'-'.$month.'-'.$year;
                         $todaydate=date('Y-m-d',strtotime($todaydate));
                        $checkajdw=mysql_query("select AdjWork from db_adjustmentwork where id='$empid' and AdjWork='$todaydate'");
                        $checknumrows=mysql_num_rows($checkajdw);
                        if($checknumrows==0)
                        {
                            $sql11=mysql_query("select max(sno) as maxsno from db_adjustmentwork");
                            $row=mysql_fetch_array($sql11);
                            $maxsno=$row['maxsno']+1;
                           // echo ("insert into db_adjustmentwork(sno,id,AdjWork) values ('$maxsno','$empid','$todaydate')");
                            $sql12=mysql_query("insert into db_adjustmentwork(sno,id,AdjWork) values ('$maxsno','$empid','$todaydate')");
                        }
                    }*/

             }
              $countplandhalf=$countpl + $countoswo;
              $countpl1=$countpl1 + $countoswo;
              $total=$countpresent+$counthol+$countplandhalf+$countwo+$countabsent;
              //echo "update monthlychildattend set Working='$countpresent',Holiday='$counthol',Leave1='$countpl',WeeklyOff='$countwo',Absent='$countabsent',Total='$total' where CompanyName='$company_name' and Month='$monthsql' and ID='$empid'";
              $sqlchldupdate=mysql_query("update monthlychildattend set Working='$countpresent',Holiday='$counthol',Leave1='$countplandhalf',WeeklyOff='$countwo',Absent='$countabsent',Total='$total',PL_leave='$countpl1',CL_leave='$countcl' where CompanyName='$company_name' and Month='$monthsql' and ID='$empid'");

              //echo"update db_monthlywage set OTWorkedHrs='$totalot',LTDoubleHrs='$totalltd',LTSingleHrs='$totallts',present='$countpresent',Holiday='$counthol',Leave1='$countplandhalf',WeeklyOff='$countwo',Absent='$countabsent' where id='$empid' and CompanyName='$company_name' and month1='$monthsql'";

                $sqlmonthlywageupdate=mysql_query("update db_monthlywage set OTWorkedHrs='$totalot',LTDoubleHrs='$totalltd',LTSingleHrs='$totallts',present='$countpresent',Holiday='$counthol',Leave1='$countplandhalf',WeeklyOff='$countwo',Absent='$countabsent' where id='$empid' and CompanyName='$company_name' and month1='$monthsql'");
                $sqlemp=mysql_query("select * from db_employeemaster where id='$empid'");

                $rowemp=mysql_fetch_array($sqlemp);
                $OpeningPL=$rowemp['OpeningPL'];
                $CreditPL=$rowemp['CreditPL'];
                $EnjoyedPL=$rowemp['EnjoyedPL'];
                $BalancePL= ($OpeningPL + $CreditPL) - $EnjoyedPL;
                //echo $BalancePL;

                $OpeningCL=$rowemp['OpeningCL'];
                $CreditCL=$rowemp['CreditCL'];
                $EnjoyedCL=$rowemp['EnjoyedCL'];
                $BalanceCL= ($OpeningCL + $CreditCL) - $EnjoyedCL;
               if($BalanceCL > $countcl)
                {
                  $BalanceCLinsert=$BalanceCL - $countcl;
                  $sqlins=mysql_query("update db_employeemaster set BalancecL='$BalanceCLinsert' where id='$empid'");
                }

                $OpeningML=$rowemp['OpeningML'];
                $CreditML=$rowemp['CreditML'];
                $EnjoyedML=$rowemp['EnjoyedML'];
                $BalanceML= ($OpeningML + $CreditML) - $EnjoyedML;
               if($BalanceML > $countml)
                {
                  $BalanceMLinsert=$BalanceML - $countml;
                  $sqlins=mysql_query("update db_employeemaster set BalancecL='$BalanceMLinsert' where id='$empid'");
                }

               if($BalancePL > $countpl)
                {
                  $BalancePLinsert=$BalancePL - ($countpl + $countoswo);
                  $sqlins=mysql_query("update db_employeemaster set BalancePL='$BalancePLinsert' where id='$empid'");
                 /*?>
                 <script>
                 var idsave=<? echo $empid;?>;
                 var monthsqlsave=<? echo $monthsql;?>;
               window.location.href="monthlyattendance.php?&idsave="+idsave+"&monthsqlsave="+monthsqlsave+"&savebit="+1;
               //window.open("monthlyattendance.php?&idsave="+idsave+"&monthsqlsave="+monthsqlsave+"&savebit="+1);

               document.getElementById('next').focus();
                 </script>
                 <?
                }
                else
                {
                  ?>
                  <script>
                  // alert("There is no PL Balance");
                    var idsave=<? echo $empid;?>;
                 var monthsqlsave=<? echo $monthsql;?>;
                 window.location.href="monthlyattendance.php?&idsave="+idsave+"&monthsqlsave="+monthsqlsave+"&savebit="+1;

                  </script>
                  <?*/


                }
               /* if($presuffix == "suffix")
                {
                    $sql11=mysql_query("select max(sno) as maxsno from db_adjustmentwork");
                    $row=mysql_fetch_array($sql11);
                    $maxsno=$row['maxsno']+1;

                    $sql12=mysql_query("insert into db_adjustmentwork(sno,id,AdjWork) values ('$maxsno','$empid','$todaydate')");
                }*/
                ?>
                 <script>
                    alert("Record Updated Successfully.")
                    window.close();
                 </script>
                 <?php
    }
    else //for new saving record
    {            $checkflag=0;
                for($i=1;$i<=$numofdays;$i++)
                {
                $x="status_{$i}";
                $status=$_GET[$x];

                $y="ot_{$i}";
                $ot=$_GET[$y];
                   //code for converting 60 percentile to 100%
                         $intot=(int)$ot/1;
                         $modot=$ot-$intot;
                        $othrs= ($modot*100)/60;
                        $ot_data=(float)$intot+$othrs;

                $z="ltd_{$i}";
                $ltd=$_GET[$z];
                   //code for converting 60 percentile to 100%
                         $intltd=(int)$ltd/1;
                         $modltd=$ltd-$intltd;
                        $ltdhrs= ($modltd*100)/60;
                        $ltd_data=(float)$intltd+$ltdhrs;

                $a="lts_{$i}";
                $lts=$_GET[$a];
                   //code for converting 60 percentile to 100%
                         $intlts=(int)$lts/1;
                         $modlts=$lts-$intlts;
                        $ltshrs= ($modlts*100)/60;
                        $lts_data=(float)$intlts+$ltshrs;

                $b="oswo_{$i}";
                $oswo=$_GET[$b];

                if($status == "Present")
                {
                  $countpresent = $countpresent + 1;
                  $statuschild="P";
                }
                   if($status == "TOUR" )
                {
                  $countpresent = $countpresent + 1;
                  $statuschild="T";
                }
                if($status == "Absent")
                {
                  $countabsent = $countabsent + 1;
                  $statuschild="Abs.";
                }
                if($status == "UPL")
                {
                  $countabsent = $countabsent + 1;
                  $statuschild="UPL";
                }
                if($status == "Holiday")
                {
                  $counthol = $counthol + 1;
                  $statuschild="Hol.";
                }

                 if($status == "Hol.")
                {
                  $counthol = $counthol + 1;
                  $statuschild="Hol.";
                }
              /*  if($status == "Hol.")
                {
                  $counthol = $counthol + 1;
                  $statuschild="Hol.";
                }*/
                if($status == "UPL")
                {
                  $countleave = $countleave + 1;
                  $statuschild="UPL";
                }
                if($status == "W.O.")
                {
                  $countwo = $countwo + 1;
                  $statuschild="W.O.";
                }
                if($status == "PL")
                {
                  $countpl1 = $countpl1 + 1;
                  $statuschild="PL";
                }
                if($status == "CL")
                {
                  $countcl = $countcl + 1;
                  $statuschild="CL";
                }
                if($status == "PL" || $status == "CL")
                {
                  $countpl = $countpl+1;
                }
                if($status == "ML")
                {
                  $countml = $countml + 1;
                  $statuschild="ML";
                }
                if($oswo == "H-PL")
                {
                  $countoswo = $countoswo + 0.50;
                  $countpresent = $countpresent + 0.50;
                  $countpl = $countpl + 0.5;
                  $statuschild="PL/2";
                }
                if($oswo == "H-UPL")
                {
                  $countabsent=$countabsent+0.5;
                  $countpresent = $countpresent + 0.50;
                  $statuschild="UPL/2";
                }
                if($status=="AdjWork" && $oswo=="Hol.")
                {
                   $counthol = $counthol + 1;
                   $statuschild="Hol.";
                }
                   if($status=="AdjWork" && $oswo=="W.O.")
                {
                   $countwo = $countwo + 1;
                  $statuschild="W.O.";
                }
                 if($status=="AdjLeave")
                {
                    $countpresent = $countpresent + 1;
                     $statuschild="P";
                }
                //echo"insert into db_monthlyattendance(date1,status,OT,LT_Double,LT_Single,Other_Status,Company,BranchName,Month,ID,name,OT_Data,LTDouble_Data,LTSingle_Data) values ('$i','$status','$ot','$ltd','$lts','$oswo','$company_name','$branch','$monthsql','$empid','$name','$ot_data','$ltd_data','$lts_data')";
                $sql1=mysql_query("insert into db_monthlyattendance(date1,status,OT,LT_Double,LT_Single,Other_Status,Company,BranchName,Month,ID,name,OT_Data,LTDouble_Data,LTSingle_Data) values ('$i','$status','$ot','$ltd','$lts','$oswo','$company_name','$branch','$monthsql','$empid','$name','$ot_data','$ltd_data','$lts_data')");

                 $sqlmonthlywageupdate=mysql_query("update db_monthlywage set OTWorkedHrs='$ot',LTDoubleHrs='$ltd',LTSingleHrs='$lts' where id='$empid' and CompanyName='$company_name' and month1='$monthsql'");
                if($checkflag == 0)
                {
                    $sqlfirstinsert=mysql_query("insert into monthlychildattend(ID,CompanyName,BranchName,Name,Month,D1)values('$empid','$company_name','$branch','$name','$monthsql','$statuschild')");
                    if($sqlfirstinsert)
                    {
                      $checkflag=1;
                    }
                }
                else
                {
                  $sqlupdate=mysql_query("update monthlychildattend set D$i='$statuschild' where ID='$empid' and CompanyName='$company_name' and Month='$monthsql'");
                }
                  $totalot=$totalot + $ot_data;
                  $totalltd=$totalltd + $ltd;
                  $totallts=$totallts + $lts;

                 /*  if($status=="AdjWork" && ($oswo=="Hol."||$oswo=="W.O.") )
                  {
                      $sql11=mysql_query("select max(sno) as maxsno from db_adjustmentwork");
                      $row=mysql_fetch_array($sql11);
                      $maxsno=$row['maxsno']+1;

                      $sql12=mysql_query("insert into db_adjustmentwork(sno,id,AdjWork) values ('$maxsno','$empid','$todaydate')");
                  }*/


                 /* if($status == "AdjWork")
                  {
                      $todaydate=$i.'-'.$month.'-'.$year;
                      $todaydate=date('Y-m-d',strtotime($todaydate));
                      $sql11=mysql_query("select max(sno) as maxsno from db_adjustmentwork");
                      $row=mysql_fetch_array($sql11);
                      $maxsno=$row['maxsno']+1;
                      //echo ("insert into db_adjustmentwork(sno,id,AdjWork) values ('$maxsno','$empid','$todaydate')");
                      $sql12=mysql_query("insert into db_adjustmentwork(sno,id,AdjWork) values ('$maxsno','$empid','$todaydate')");
                  }*/
                }

                //echo"update db_monthlywage set OTWorkedHrs='$totalot',LTDoubleHrs='$totalltd',LTSingleHrs='$totallts',present='$countpresent',Holiday='$counthol',Leave1='$countpl',WeeklyOff='$countwo',Absent='$countabsent' where id='$empid' and CompanyName='$company_name' and month1='$monthsql'";
                $sqlmonthlywageupdate=mysql_query("update db_monthlywage set OTWorkedHrs='$totalot',LTDoubleHrs='$totalltd',LTSingleHrs='$totallts',present='$countpresent',Holiday='$counthol',Leave1='$countpl',WeeklyOff='$countwo',Absent='$countabsent' where id='$empid' and CompanyName='$company_name' and month1='$monthsql'");
                $total=$countpresent+$counthol+$countpl+$countwo+$countabsent+$countcl;
                $sqlchldup=mysql_query("update monthlychildattend set Working='$countpresent',Holiday='$counthol',Leave1='$countpl',WeeklyOff='$countwo',Absent='$countabsent',Total='$total',PL_leave='$countpl1',CL_leave='$countcl' where ID='$empid' and CompanyName='$company_name' and Month='$monthsql'");

               

                $sqlemp=mysql_query("select * from db_employeemaster where id='$empid'");
                $rowemp=mysql_fetch_array($sqlemp);
                $OpeningPL=$rowemp['OpeningPL'];
                $CreditPL=$rowemp['CreditPL'];
                $EnjoyedPL=$rowemp['EnjoyedPL'];
                $BalancePL= ($OpeningPL + $CreditPL) - $EnjoyedPL;
                //echo $BalancePL;

                $OpeningCL=$rowemp['OpeningCL'];
                $CreditCL=$rowemp['CreditCL'];
                $EnjoyedCL=$rowemp['EnjoyedCL'];
                $BalanceCL= ($OpeningCL + $CreditCL) - $EnjoyedCL;
               if($BalanceCL > $countcl)
                {
                $BalanceCLinsert=$BalanceCL - $countcl;
                  $sqlins=mysql_query("update db_employeemaster set BalancecL='$BalanceCLinsert' where id='$empid'");
                }

                $OpeningML=$rowemp['OpeningML'];
                $CreditML=$rowemp['CreditML'];
                $EnjoyedML=$rowemp['EnjoyedML'];
                $BalanceML= ($OpeningML + $CreditML) - $EnjoyedML;
               if($BalanceML > $countml)
                {
                $BalanceMLinsert=$BalanceML - $countml;
                  $sqlins=mysql_query("update db_employeemaster set BalancecL='$BalanceMLinsert' where id='$empid'");
                }


               if($BalancePL > $countpl)
                {

                  $BalancePLinsert=$BalancePL - ($countpl);
                  $sqlins=mysql_query("update db_employeemaster set BalancePL='$BalancePLinsert' where id='$empid'");
               /*  ?>
                 <script>
                 var idsave=<? echo $empid;?>;
                 var monthsqlsave=<? echo $monthsql;?>;
                 window.location.href="monthlyattendance.php?&idsave="+idsave+"&monthsqlsave="+monthsqlsave+"&savebit="+1;
                   document.getElementById('next').focus();
                 </script>
                 <?
                }
                else
                {
                  ?>
                  <script>
                  // alert("There is no PL Balance");
                  var idsave=<? echo $empid;?>;
                 var monthsqlsave=<? echo $monthsql;?>;
                 window.location.href="monthlyattendance.php?&idsave="+idsave+"&monthsqlsave="+monthsqlsave+"&savebit="+1;
                  </script>
                  <?*/

                }



                 ?>
                 <script>
                    alert("Record Saved Successfully.")
                    window.close();
                 </script>
                 <?php
   }

?>