<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
        include('paging.php');
        include('dbconnection.php');
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $monthsql=$month_in_num."/".$year;

        $month1=date('m',strtotime($_REQUEST['date']));
        $year1=date('Y',strtotime($_REQUEST['date']));
        $datepicker_date=date('d-m-Y',strtotime($_REQUEST['date']));
        $mmyy=date('m/Y',strtotime($_REQUEST['date']));
        $PastYear = $year - 1;
        $db_name1="payroll".$PastYear;
        $month11="03/".$PastYear;
        $month112="12/".$PastYear;

        $month22="01/".$year1;
        $month221="03/".$year1;

        $march="01-03-".$PastYear;
        ?>
           <style>
         tr:hover { background: #EEEEEE; }
      .bordertopright
      {
       border-bottom: 1px solid;
       border-right: 1px solid;
       font-size: 12px;
       text-align: left;

      }
      .bordertopright1
      {
       border-bottom: 1px solid;
       border-right: 1px solid;
       font-size: 12px;
       text-align: right;
      }
      .bordertopright2
      {
       border-top: 1px solid;
       border-right: 1px solid;
       font-size: 12px;
       text-align: right;
       width: 70px;
      }
      .firstcell
      {
        border-top:1px solid;
        border-left:1px solid;
        border-right:1px solid;
      }
      .maintable
      {
         width:auto;
         margin:auto 0;
         font-family:Calibri;
         font-size=12px;
         empty-cells:show;
      }
      .maintable td
      {
        font-size:12px;
        padding:0px;
      }
       .allborder1
    {
     border: none;
     padding: 0px;
    }
     .allborder
    {
     border: 1px dotted;
     font-size: 12px;
     padding: 0px;
    }

         </style>

<?
//vaibhav start 19/8/2014
$sql=mysql_query("select pfno from db_companymaster where companyname=trim('$company_name')");
$row=mysql_fetch_array($sql);
$pf_no=$row['pfno'];

$sql1=mysql_query("delete from form6a");

$sql1=mysql_query ("select * from db_EmployeeMaster where companyname='$company_name' and Status='$user' order by id");
$num1=mysql_num_rows($sql1);
if($num1>0)
{
    while($row1=mysql_fetch_array($sql1))
   {
    $id=$row1['id'];
    $Employee_PFNO=$row1['Employee_PFno'];
    $name=$row1['Name'];
    $BranchName1=$row1['BranchName'];
    $Provident_Fund = 0;
    $Absent = 0;
    $TotalActualWage = 0;
    $TotalPF = 0;
    $PF1 = 0;
    $PF2 = 0;
    $NewActwage = 0;
    $TotalPF1 = 0;
    $TotalPF2 = 0;
    if ($month1 >= 1 && $month1 <=2)
    {
           //rsPF = $sql7
         //  echo "select MonthlyWage,Add_Arrears,basic,DA,month1,name1,BranchName,pf from db_monthlywage where id='$id' and month1>='$month11' and month1<='$month112'";
            $sql7=mysql_query("select MonthlyWage,Add_Arrears,basic,DA,month1,name1,BranchName,pf from db_monthlywage where id='$id' and month1>='$month11' and month1<='$month112'");
            $num7=mysql_num_rows($sql7);
        if($num7>0)
        {
            while($row7=mysql_fetch_array($sql7))
            {

                $basic = 0;
                $da = 0;
                $actwage = $row7['MonthlyWage'];
                $Arrears = $row7['Add_$Arrears'];
                $basic = $row7['basic'];
                $da = $row7['da'];
                $BranchName=$row7['BranchName'];
                $pf=$row7['pf'];

                 //Child
                $sql4=mysql_query("Select Absent from Monthlychildattend where ID='$id' and month='$month1'");
                $num4=mysql_num_rows($sql4);
                if($num4>0)
                {   $row4=mysql_fetch_array($sql4);
                    $Absent =$row4['Absent'];
                }
                    $GetPFSlab=GetPFSlab($company_name,$BranchName1);
                    $slab =$GetPFSlab;
                    $sal = $basic + $da ;

             if($sal > $slab)
             {
                    if ($Absent >= 1)
                {
                    $Perday = $sal / 26;
                    $AbsentValue = $Perday * $Absent;

                    $GetPFPercentage=GetPFPercentage($company_name,$BranchName1);
                    $Provident_Fund = round(($slab - $AbsentValue) * $GetPFPercentage / 100);
                    if($pf==$Provident_Fund)
                    {
                       $Newactwage = $slab - $AbsentValue;
                    }
                }
                else if($Absent==0)
                {
                     $Provident_Fund = 780;

                    if($pf==$Provident_Fund)
                    {
                        $Newactwage = $slab;
                    }

                }
            }

            else if($sal < $slab)
            {
                 $GetPFPercentage=GetPFPercentage($company_name,$BranchName1);
                 $Provident_Fund = round(($actwage + $Arrears) * $GetPFPercentage / 100);

                    if($pf==$Provident_Fund)
                    {
                        $Newactwage = $actwage + $Arrears;
                    }
            }
            else if($sal == $slab)
            {
                $GetPFPercentage=GetPFPercentage($company_name,$BranchName1);
                $Provident_Fund = round(($actwage * $GetPFPercentage) / 100);
                if($pf==$Provident_Fund)
                {
                  $Newactwage =$actwage;
                }
            }

                 $Getfpften=Getfpften($company_name,$BranchName1);
                 $PF1 = round($Newactwage * $Getfpften);
                 $PF2 = $PF2 + $pf - $PF1;
                 if ($ID == 1009)
                {
                        $PF2 = $PF2 + $pf;
                        $PF1 = 0;
                }
                 if ($id == 3209)
                {
                     $PF2 = $PF2 + $pf;
                     $PF1 = 0;
                }

                     $TotalActualWage = $TotalActualWage + $Newactwage;
                     $TotalPF = $TotalPF +$pf;

          }
       }


        $sql2=mysql_query("select MonthlyWage,Add_Arrears,basic,DA,month1,name1,BranchName,pf from db_monthlywage where id='$id' and month1>='$month22' and month1<='$mmyy'");
        $num2=mysql_num_rows($sql2);
        if($num2>0)
        {
          while($row3=mysql_fetch_array($sql2))
          {

                $basic = 0;
                $da = 0;
                $actwage = $row3['MonthlyWage'];
                $Arrears = $row3['Add_$Arrears'];
                $basic = $row3['$basic'];
                $da = $row3['da'];
                $BranchName=$row3['BranchName'];
                $pf=$row3['pf'];

                $sql4=mysql_query("Select Absent from Monthlychildattend where ID='$id' and month='$month1'");
                $num4=mysql_num_rows($sql4);
                if($num4>0)
                {   $row4=mysql_fetch_array($sql4);
                    $Absent =$row4['Absent'];
                }
                $GetPFSlab=GetPFSlab($company_name,$BranchName1);
                $slab =$GetPFSlab;
                $sal = $basic + $da;

                if($sal > $slab)
               {
                    if($Absent >= 1)
                    {
                        $Perday = $slab / 26;
                        $AbsentValue = $Perday *$Absent;
                        $GetPFPercentage=GetPFPercentage($company_name,$BranchName1);
                        $Provident_Fund = round(($slab - $AbsentValue) * $GetPFPercentage / 100);
                        if($pf==$Provident_Fund)
                        {
                            $Newactwage = $slab - $AbsentValue;
                        }
                     }

                    else if ($Absent = 0 )
                    {
                        $Provident_Fund = 780;
                        if($pf==$Provident_Fund)
                         {
                            $Newactwage = $slab;
                         }
                    }
                }

                else if ($sal < $slab)
                {
                      $GetPFPercentage=GetPFPercentage($company_name,$BranchName1);
                      $Provident_Fund = round(($actwage + $Arrears) * $GetPFPercentage / 100);

                    if($pf==$Provident_Fund)
                    {
                        $Newactwage = $actwage + $Arrears;
                    }

                }
                else if ($sal == $slab)
                {
                    $GetPFPercentage=GetPFPercentage($company_name,$BranchName1);
                    $Provident_Fund = round($actwage * $GetPFPercentage / 100);
                    if ($pf==$Provident_Fund)
                    {
                            $Newactwage = $actwage;
                    }

                }

                  $Getfpften=Getfpften($company_name,$BranchName1);
                  $PF1 = round($Newactwage * $Getfpften);
                  $PF2 = $PF2 + $pf - $PF1;

                if ($id == 1009)
                {
                     $PF2 = $PF2 + $pf;
                     $PF1 = 0;
                }

                if ($id == 3209)
                {
                    $PF2 = $PF2 + $pf;
                    $PF1 = 0;
                }

                $TotalActualWage = $TotalActualWage + $Newactwage;
                $TotalPF = $TotalPF + $pf;
                $TotalPF1 = $TotalPF1 + $PF1;
                $TotalPF2 = $TotalPF2 + $PF2;

          }
        }

          if($TotalPF > 0)
         {

            if (($Employee_PFNO== 19) && ($company_name == "IMPRESSIONS") || ($Employee_PFNO==277) && ($company_name = "ELEGANT OFFSET PRINTERS") )
            {
               $sql6= mysql_query("insert into form6a values('$id','$name','$BranchName1','$company_name','$TotalActualWage','$TotalPF','$Total$PF1','$TotalPF','$Employee_PFNO')") ;
            }

            else
            {
                $sql6= mysql_query("insert into form6a values('$id','$name','$BranchName1','$company_name','$TotalActualWage','$TotalPF','$TotalPF1','$PF2','$Employee_PFNO')") ;
            }

             /* if($sql6)
              {
                echo "record saved";
              }*/
         }
         //echo $TotalPF;

   }

    else
    {
        //echo "select MonthlyWage,Add_Arrears,basic,DA,month1,name1,BranchName,pf from db_monthlywage where id='$id' and month1>='$month221' and month1<='$mmyy'";
        $sql2=mysql_query("select MonthlyWage,Add_Arrears,basic,DA,month1,name1,BranchName,pf from db_monthlywage where id='$id' and month1>='$month221' and month1<='$mmyy'");

        $num2=mysql_num_rows($sql2);
        if($num2>0)
        {
          while($row3=mysql_fetch_array($sql2))
          {
                $basic = 0;
                $da = 0;
                $actwage = $row3['MonthlyWage'];
                $Arrears = $row3['Add_$Arrears'];
                $basic = $row3['$basic'];
                $da = $row3['da'];
                $BranchName=$row3['BranchName'];
                $pf=$row3['pf'];

                $sql4=mysql_query("Select Absent from Monthlychildattend where ID='$id' and month='$month1'");
                $num4=mysql_num_rows($sql4);
                if($num4>0)
                {   $row4=mysql_fetch_array($sql4);
                    $Absent =$row4['Absent'];
                }

                $GetPFSlab=GetPFSlab($company_name,$BranchName1);
               // echo  $GetPFSlab."----";
                $slab =$GetPFSlab;
                $sal = $basic + $da;

                if($sal > $slab)
               {
                    if($Absent >= 1)
                    {
                        $Perday = $slab / 26;
                        $AbsentValue = $Perday *$Absent;
                        $GetPFPercentage=GetPFPercentage($company_name,$BranchName1);
                        $Provident_Fund = round(($slab - $AbsentValue) * $GetPFPercentage / 100);
                        if($pf==$Provident_Fund)
                        {
                            $Newactwage = $slab - $AbsentValue;
                        }
                     }

                    else if ($Absent = 0 )
                    {
                        $Provident_Fund = 780;
                        if($pf==$Provident_Fund)
                         {
                            $Newactwage = $slab;
                         }
                    }
                }

                else if ($sal < $slab)
                {
                      $GetPFPercentage=GetPFPercentage($company_name,$BranchName1);
                      $Provident_Fund = round(($actwage + $Arrears) * $GetPFPercentage / 100);

                    if($pf==$Provident_Fund)
                    {
                        $Newactwage = $actwage + $Arrears;
                    }

                }
                else if ($sal == $slab)
                {
                    $GetPFPercentage=GetPFPercentage($company_name,$BranchName1);
                    $Provident_Fund = round(($actwage) * $GetPFPercentage / 100);
                    if ($pf==$Provident_Fund)
                    {
                            $Newactwage = $actwage;
                    }

                }
                  $Getfpften=Getfpften($company_name,$BranchName1);
                  $PF1 = round($Newactwage * $Getfpften);
                  $PF2 = $PF2 + $pf - $PF1;

                if ($id == 1009)
                {
                     $PF2 = $PF2 + $pf;
                     $PF1 = 0;
                }

                if ($id == 3209)
                {
                    $PF2 = $PF2 + $pf;
                    $PF1 = 0;
                }

                $TotalActualWage = $TotalActualWage + $Newactwage;
                $TotalPF = $TotalPF + $pf;
                $TotalPF1 = $TotalPF1 + $PF1;
                $TotalPF2 = $TotalPF2 + $PF2;

          }
        }

          if($TotalPF > 0)
         {

            if (($Employee_PFNO== 19) && ($company_name == "IMPRESSIONS") || ($Employee_PFNO==277) && ($company_name == "ELEGANT OFFSET PRINTERS"))
            {
              // echo "insert into form6a values('$id','$name','$BranchName1','$company_name','$TotalActualWage','$TotalPF','$TotalPF1','$TotalPF','$Employee_PFNO')";
               $sql6= mysql_query("insert into form6a values('$id','$name','$BranchName1','$company_name','$TotalActualWage','$TotalPF','$TotalPF1','$TotalPF','$Employee_PFNO')") ;
            }

            else
            {
               // echo "insert into form6a values('$id','$name','$BranchName1','$company_name','$TotalActualWage','$TotalPF','$TotalPF1','$PF2','$Employee_PFNO')";
                $sql6= mysql_query("insert into form6a values('$id','$name','$BranchName1','$company_name','$TotalActualWage','$TotalPF','$TotalPF1','$PF2','$Employee_PFNO')") ;
            }
              /* if($sql6)
              {
                echo "record saved";
              }*/

         }
        // echo $TotalPF;
     }
  }
}

//previous
//GetPFPercentage
function GetPFPercentage($company_name,$BranchName1)
{
        $sql9=mysql_query("Select PF From DB_CompanyStandards where CompanyName='$company_name' and Branch='$BranchName1'");
        $num9=mysql_num_rows($sql9);
        if($num9>0)
        {
            $row9=mysql_fetch_array($sql9);
            $pf=$row9['PF'];
            if($pf=="")
            {
                return 0;
            }
             else
            {
                return  $pf;
            }
        }
        else
        {
           // MsgBox "PF Percentage Not Found for Selected Company...", vbInformation, "PF Percentage Not Available"
           // GetPFPercentage = 0
           // Exit Function
           return 0;
        }
}

//

function Getfpften($company_name,$BranchName1)
{

       //
        $sql9=mysql_query("Select PF_ACC10 From DB_CompanyStandards where CompanyName='$company_name' and Branch='$BranchName1'");
        $num9=mysql_num_rows($sql9);
        if($num9>0)
        {
            $row9=mysql_fetch_array($sql9);
            $PF_ACC10=$row9['PF_ACC10'];
            if($pf=="")
            {
                return 0;
            }
             else
            {
                return  $PF_ACC10/100;
            }
        }
        else
        {
           // MsgBox "PF Percentage Not Found for Selected Company...", vbInformation, "PF Percentage Not Available"
           // GetPFPercentage = 0
           // Exit Function
           return 0;
        }
}

function GetPFSlab($company_name,$BranchName1)
{
   //rsPFSlab.Open
   //echo "Select PF_slab From DB_CompanyStandards where CompanyName='$company_name' and Branch='$BranchName1'";
   $sql10=mysql_query("Select PF_slab  From DB_CompanyStandards where CompanyName='$company_name' and Branch='$BranchName1'");
    $num10=mysql_num_rows($sql10);
        if($num10>0)
        {
            $row10=mysql_fetch_array($sql10);
            $PF_slab=$row10['PF_slab'];

            if($PF_slab=="")
            {
                return 0;
            }
             else
            {
                // echo $PF_slab."---";
                return  $PF_slab;
            }

        }
        else
        {
           // MsgBox "PF Percentage Not Found for Selected Company...", vbInformation, "PF Percentage Not Available"
           // GetPFPercentage = 0
           // Exit Function
            return 0;
        }
}

?>

<div>
     <!-- <h3 align="center" style="font-family: Times New Roman">SALES REGISTER FROM </h3>  -->
     <table class='maintable' border=0 cellspacing=0  id="table2" style="border:solid 1px;margin:0 auto">
     <thead>
     <tr>
     <th class='allborder1' colspan="10" style="text-align: center;">FORM 6A</th>
     </tr>
     <tr>
     <th class='allborder1' colspan="10" style="text-align: center;">THE EMPLOYEES PROVIDENT FUND SCHEME, 1952(Paragraph 43)</th>
     </tr>
     <tr>
     <th class='allborder1' colspan="10" style="text-align: center;">AND</th>
     </tr>
     <tr>
     <th class='allborder1' colspan="10" style="text-align: center;">THE EMPLOYEES PENSION SCHEME 1995 </th>
     </tr>
     <tr>
     <th class='allborder1' colspan="10" style="text-align: left;">[Paragraph 20(4)]</th>
     </tr>
     <tr>
     <th class='allborder1' colspan="10" style="text-align: left;">Annual Statement of Contribution For The Currency period from&nbsp;&nbsp;&nbsp;&nbsp;<? echo $march."    TO    ".$datepicker_date;?></th>
<!--     <th class='allborder1' colspan="2" style="text-align: center;"></th>
     <th class='allborder1' colspan="1" style="text-align: center;">To</th>
     <th class='allborder1' colspan="2" style="text-align: center;"><? echo $datepicker_date;?></th>-->
     </tr>
     <tr>
     <th class='allborder1' colspan="6" style="text-align: left;">Name & Address of Establishment:<? echo $company_name;?></th>

     <th class='allborder1' colspan="4" style="text-align: center;">Statutory rate of Contribution:12%</th>
     </tr>
     <tr>
     <th class='allborder1' colspan="5" style="text-align: left;">Code No.of Establishment: KN/HBL/<? echo $pf_no;?> </th>
     <th class='allborder1' colspan="5" style="text-align: left;"> No.of Member Voluntrily Contributing at higher rate: NIL  </th>
     </tr>
     <tr>
     <th class='allborder'>SL NO</th>
     <th class='allborder'>Account No</th>
     <th class='allborder' style="width: 250px;">Name of The Member</th>
     <th class='allborder' colspan="1"  style="width: 162px;">Wages allowance(any) & DA including cash value of food concession paid during the </th>
     <th class='allborder'  style="width: 112px;">Amount of worker's contributions deducted from the Wages</th>
     <th class='allborder'  style="width: 112px;">EPF Difference Between 12% & 8.33% </th>
     <th class='allborder'  style="">Pension Fund 8.33%</th>
     <th class='allborder'  style="">Total of col (6)&(7)</th>
     <th class='allborder'  style="">Refund of Advance</th>
     <th class='allborder'  style="width: 125px;">Rate of higher Voluntary Contribution (if any)</th>
     </tr>

  </thead>
           <?
                $sqlfinal=mysql_query("Select * from form6a");
                $num11=mysql_num_rows($sqlfinal);
                if($num11>0)
                {
                    $i=0;
                       $SumMonthlyWages=0;
                       $SumTotalPF=0;
                       $SumPF2=0;
                       $sumpension833=0;
                    while($row11=mysql_fetch_array($sqlfinal))
                    {
                       $i++;
                       $pfno=$row11['PFNO'];
                       $name=$row11['name'];
                       $MonthlyWages=$row11['MonthlyWages'];
                       $TotalPF=$row11['TotalPF'];
                       $PF2=$row11['PF2'];
                       $CompanyName=$row11['CompanyName'];
                       if(($pfno==19) && ($CompanyName=="IMPRESSIONS"))
                       {
                        $pension833=0;
                       }
                       else
                       {
                         $pension833=$TotalPF-$PF2;
                       }
                       $SumMonthlyWages=$SumMonthlyWages+$MonthlyWages;
                       $SumTotalPF=$SumTotalPF+$TotalPF;
                       $SumPF2=$SumPF2+$PF2;
                       $sumpension833=$sumpension833+$pension833;
            ?>
            <tr>
                       <td class='bordertopright' style="padding-left: 2px; "><? echo $i;?></td>
                       <td class='bordertopright' style="padding-left: 2px; "><? echo $pfno;?></td>
                       <td class='bordertopright' style="padding-left: 2px;width: 200px;"><? echo $name;?></td>
                       <td class='bordertopright1' colspan="1" style="padding-left: 2px;"><? echo $MonthlyWages;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $TotalPF;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $PF2;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $pension833;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $TotalPF;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;empty-cells: show;"></td>
                       <td class='bordertopright1' style="padding-left: 2px;empty-cells: show;"></td>


           </tr>
              <?
                   }
              }
              ?>
           <tr>

                       <td class='bordertopright' colspan="3" style="padding-left: 2px;width: 200px;">GRAND TOTAL</td>
                       <td class='bordertopright1' colspan="1" style="padding-left: 2px;"><? echo $SumMonthlyWages;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $SumTotalPF;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $SumPF2;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $sumpension833;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $SumTotalPF;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;empty-cells: show;"></td>
                       <td class='bordertopright1' style="padding-left: 2px;empty-cells: show;"></td>


           </tr>


  </table>

 </div>