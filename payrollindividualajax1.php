<?php
if(!isset($_SESSION))
{
session_start();
//ob_start();
}
     include('dbconnection.php');
     //include('paging.php');
  ?>
                        <style>
                        .break
                        {
                           page-break-before: always;

                        }
                  		.tblview td{
							/*border-bottom:1px solid #333; */

                            empty-cells:show;
						}
                        .tbborder td
                        {
                         /* border-top: 1px solid #333;  */
                        }
                         .aln
                         {
                                  margin:0 auto;
                                  width:1800px;

                         }
                         #dataTable tr td
                        {
                             padding-left: 2px;
                             font-size:12px;
                             font-family:verdana;
                        }
                        #dataTable tr th
                        {
                             font-size:12px;
                             font-family:verdana;
                        }
					</style>
                    <script type="text/javascript" src="js/payrollindividual.js"></script>
     <?

    $company_name=$_SESSION['COMPANY_NAME'];

     $month=$_SESSION['MONTH'];
    $yr=$_SESSION['YEAR'];

    if($month=='January')
    {
      $month=1;
    }
    else if($month=='February')
    {
      $month=2;
    }
    else if($month=='March')
    {
      $month=3;
    }
    else if($month=='April')
    {
      $month=4;
    }
    else if($month=='May')
    {
      $month=5;
    }
    else if($month=='June')
    {
      $month=6;
    }
    else if($month=='July')
    {
      $month=7;
    }
    else if($month=='August')
    {
      $month=8;
    }
    else if($month=='September')
    {
      $month=9;
    }
    else if($month=='October')
    {
      $month=10;
    }
    else if($month=='November')
    {
      $month=11;
    }
    else if($month=='December')
    {
      $month=12;
    }

    if(intval($month)<4)
    {
        $yr=intval($yr);
        $yr--;
    }

    $mon4="04/".$yr;
    $mon5="05/".$yr;
    $mon6="06/".$yr;
    $mon7="07/".$yr;
    $mon8="08/".$yr;
    $mon9="09/".$yr;
    $mon10="10/".$yr;
    $mon11="11/".$yr;
    $mon12="12/".$yr;
    $pyr=$yr;

    $yr++;
    $mon1="01/".$yr;
    $mon2="02/".$yr;
    $mon3="03/".$yr;

    $fyrs=$pyr."-".$yr;

    $qaddress=mysql_query("SELECT address FROM db_companymaster WHERE companyname='$company_name'");
    $rw12=mysql_fetch_array($qaddress);
    $cmpadd=$rw12['address'];

$oper=$_REQUEST['oper'];

if($oper=='saveclick')
{
  $basicsal=$_REQUEST['basicsal'];
  $sbasic=$_REQUEST['sbasic'];
  $exgratia=$_REQUEST['exgratia'];
  $bonus=$_REQUEST['bonus'];
  $allowances=$_REQUEST['allowances'];
  $conallow=$_REQUEST['conallow'];
  $medallowselect=$_REQUEST['medallowselect'];
  $medallow=$_REQUEST['medallow'];
  $attachbills=$_REQUEST['attachbills'];
  $annualvalue=$_REQUEST['annualvalue'];
  $housingloan=$_REQUEST['housingloan'];
  $cortax=$_REQUEST['cortax'];
  $infrmint=$_REQUEST['infrmint'];
  $less=$_REQUEST['less'];
  $proftax1=$_REQUEST['proftax1'];
  $profund=$_REQUEST['profund'];
  $licprem=$_REQUEST['licprem'];
  $tata=$_REQUEST['tata'];
  $licfund=$_REQUEST['licfund'];
  $paychild=$_REQUEST['paychild'];
  $repayloan=$_REQUEST['repayloan'];
  $medinsu1=$_REQUEST['medinsu1'];
  $medinsu2=$_REQUEST['medinsu2'];
  $houseloan1=$_REQUEST['houseloan1'];
  $deductincome=$_REQUEST['deductincome'];
  $taxpaid=$_REQUEST['taxpaid'];
  $empid=$_REQUEST['empid'];
  $empname=$_REQUEST['empname'];

  $del=mysql_query("delete from db_individualincometax where empid='$empid' and years='$fyrs'");

  $incomesalary=$basicsal+$sbasic+$exgratia+$bonus;                 //income from salary
  $totalallow=$allowances-$conallow-$medallow;
  $annualvalue50=$annualvalue*0.5;
  $annualvalue30=$annualvalue50*0.3;
  $netannualvalue=$annualvalue50-$annualvalue30;
  $corporation=$cortax*0.5;
  $otherincome=$infrmint-$less;                                             //other income
  $uc80c=$profund+$licprem+$tata+$licfund+$paychild+$repayloan;
  $housingloan50=$housingloan*0.5;
  $incomehousepro=$netannualvalue+$corporation-$housingloan50;                   //income from house property puna flat

  $grosstotalincom=$incomesalary+$totalallow+$incomehousepro+$otherincome;      //grosstotalincome

  if($uc80c>100000)
  {
    $uc80c=100000;
  }

  $totalincome=$proftax1+$uc80c+$medinsu2+$houseloan1;
  $totalincome=$grosstotalincom-$totalincome;                                          //total income

  if($totalincome>$deductincome)
  {
     $nettaxableincome=$totalincome-$deductincome;                                     //net taxable income
  }
  else
  {
    $nettaxableincome=0;
  }

  if($nettaxableincome>=300000)
  {
    $next10=300000;
  }
  else
  {
    $next10=$nettaxableincome;
  }

  $next10_1=$next10*0.1;

  if($nettaxableincome>=1000000)
  {
    $next20=500000;
  }
  else
  {
    $next20=$nettaxableincome-$next10;
  }

  $next20_1=$next20*0.2;

  if($nettaxableincome>=1000000)
  {
    $next30=($nettaxableincome-$next10-$next20);
  }
  else
  {
    $next30=0;
  }

  $next30_1=$next20*0.3;

  $incometax=$next10_1+$next20_1+$next30_1;                                     //income tax

  if($totalincome>=1000000)
  {
     $surcharge=$incometax*0.1;
  }
  else
  {
    $surcharge=0;
  }

  $incometax_surcharge=$incometax+$surcharge;                                     //income tax and surcharge

  if($incometax_surcharge>=2000)
  {
   $deduct=2000;
  }
  else
  {
    $deduct=$incometax_surcharge;
  }

  $netincometax=$incometax_surcharge-$deduct;                                      //net income tax

  $educess=$netincometax*0.02;                                                     //   EDUCATION CESS

  $second_highercess=$netincometax*0.01;                                            // SECONDARY & HIGHER EDUCATION CESS

  $nettaxpayin=$netincometax+$educess+$second_highercess;                               // NET TAX PAYABLE ON INCOME

  $balance=$nettaxpayin-$taxpaid;

     ?>
     <table width="800px" cellspacing='0' cellpadding='0px' id="dataTable" style="empty-cells:show;table-layout:fixed;border:1px solid; margin: 0px auto; ">
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
    <tr><td colspan="7" align="center" style="font-size: 17px; border-top: solid 1px;"><b><?php echo $company_name ;?></b></td></tr>
     <tr><td colspan="7" align="center" style="font-size: 13px; border-bottom: solid 1px;"><?php echo $cmpadd;?></td></tr>
     <tr><td colspan="7" align="center" style="font-size: 13px;"><b><?php echo $empname ;?></b></td></tr>
     <tr><td colspan="7" align="center" style="font-size: 13px;"><b>Income Tax from Salary for Assessment Year <?php echo $fyrs ;?></b></td></tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>INCOME FROM SALARY</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($incomesalary, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">BASIC SALARY</td>
     <td align="right" width="9%" style="width:100%; font-size: 13px;"><?php echo number_format($basicsal, 2) ;?></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">ADD:LEAVE ENCASHMENT</td>
     <td align="right" width="9%" style="width:100%; font-size: 13px;"><?php echo number_format($sbasic, 2) ;?></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">ADD:EXGRATIA</td>
     <td align="right" width="9%" style="width:100%; font-size: 13px;"><?php echo number_format($exgratia, 2)  ;?></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">ADD:BONUS</td>
     <td align="right" width="9%" style="width:100%; font-size: 13px;"><?php echo number_format($bonus, 2) ;?></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>ALLOWANCES</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="right" width="9%" style="width:100%; font-size: 13px;"><b><?php echo number_format($totalallow, 2) ;?></b></td>
     </tr>
      <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">Allowances</td>
     <td align="right" width="9%" style="width:100%; font-size: 13px;"><?php echo number_format($allowances, 2) ;?></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">Less: Conveyance allowance</td>
     <td align="right" width="9%" style="width:100%; font-size: 13px;"><?php echo number_format($conallow, 2) ;?></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="4" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Medical Allowance</td>
     <td align="center" width="9%" style="width:100%; font-size: 13px;"><?php echo $medallowselect;?></td>
     <td align="right" width="9%" style="width:100%; font-size: 13px;"><?php echo number_format($medallow, 2) ;?></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Attach Bills</td>
     <td align="right" width="9%" style="width:100%; font-size: 13px;"><?php echo number_format($attachbills, 2) ;?></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
      <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>INCOME FROM HOUSE PROPERTY - PUNA FLAT</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($incomehousepro, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;">Annual Value</td>
     <td align="right" width="9%" style="width:100%; font-size: 13px;"><?php echo number_format($annualvalue, 2) ;?></td>
     <td align="center" width="9%" style="width:100%;">50%</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($annualvalue50, 2) ;?></td>
     </tr>
     <tr>
     <td colspan="4" align="left" width="9%" style="width:100%; font-size: 13px;">less repairs@30%</td>
     <td align="center" width="9%" style="width:100%;"></td>
     <td align="right" width="9%" style="width:100%;">-<?php echo number_format($annualvalue30, 2) ;?></td>
     </tr>
     <tr>
     <td colspan="4" align="left" width="9%" style="width:100%; font-size: 13px;">Net annual value</td>
     <td align="center" width="9%" style="width:100%;"></td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($netannualvalue, 2) ;?></td>
     </tr>
      <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;">Less : Interest on Housing Ln</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($housingloan, 2) ;?></td>
     <td align="center" width="9%" style="width:100%;">50%</td>
     <td align="right" width="9%" style="width:100%;">-<?php echo number_format($housingloan50, 2) ;?></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;">Less : Corporation Tax 12-13</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($cortax, 2) ;?></td>
     <td align="center" width="9%" style="width:100%;">50%</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($corporation, 2) ;?></td>
     </tr>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>OTHER INCOME</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($otherincome, 2) ;?></b></td>
     </tr>
      <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">Income from Interest</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($infrmint, 2) ;?></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">Less : </td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($less, 2) ;?></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="6" align="center" style="font-size: 13px;"><b>GROSS TOTAL INCOME</b></td>
      <td align="right" width="9%" style="width:100%; border-top: solid 1px;"><b><?php echo number_format($grosstotalincom, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>LESS : U/s 16(iii)</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;1)&nbsp;&nbsp;Professional Tax</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($proftax1, 2) ;?></td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($proftax1, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>LESS : U/s 80C</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;1)&nbsp;&nbsp;Provident Fund</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($profund, 2) ;?></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;2)&nbsp;&nbsp;LIC premium</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($licprem, 2) ;?></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;3)&nbsp;&nbsp;Tata AIG Invest Assure - II</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($tata, 2) ;?></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;4)&nbsp;&nbsp;LIC Mutual Fund</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($licfund, 2) ;?></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;5)&nbsp;&nbsp;Payment of tutuion fees of childrens</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($paychild, 2) ;?></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;6)&nbsp;&nbsp;Repayment of Principal amount of Housing Loan SCB</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($repayloan, 2) ;?></td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($uc80c, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>LESS : U/s 80D</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;1)&nbsp;&nbsp;Mediclaim Insurance Premium</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($medinsu1, 2) ;?></td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($medinsu2, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Maximum Rs.10,000/- & 15000 for senior citizens</td>
     <td align="right" width="9%" style="width:100%;"></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>LESS : U/s 24</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;1)&nbsp;&nbsp;Housing Loan Interest SCB</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($houseloan1, 2) ;?></td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($houseloan1, 2) ;?></b></td>
     </tr>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
      <tr>
     <td colspan="6" align="center" style="font-size: 13px;"><b>TOTAL INCOME</b></td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($totalincome, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;1)&nbsp;&nbsp;Deduct first from income</td>
     <td align="right" width="9%" style="width:100%;"></td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($deductincome, 2) ;?></td>
     </tr>
     <tr>
     <td colspan="6" align="center" style="font-size: 13px;"><b>NET TAXABLE INCOME</b></td>
     <td align="right" width="9%" style="width:100%; border-bottom: solid 1px; border-top: solid 1px;"><b><?php echo number_format($nettaxableincome, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>INCOME TAX</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="2" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;1)&nbsp;&nbsp;Next @</td>
     <td align="center" width="9%" style="width:100%;">10%</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($next10, 2) ;?></td>
     <td colspan="3" align="right" width="9%" style="width:100%;"><?php echo number_format($next10_1, 2) ;?></td>
     </tr>
     <tr>
     <td colspan="2" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;2)&nbsp;&nbsp;Next @</td>
     <td align="center" width="9%" style="width:100%;">20%</td>
     <td align="right" width="9%" style="width:100%;"><?php echo number_format($next20, 2) ;?></td>
     <td colspan="3" align="right" width="9%" style="width:100%;"><?php echo number_format($next20_1, 2) ;?></td>
     </tr>
     <tr>
     <td colspan="2" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;3)&nbsp;&nbsp;Balance @</td>
     <td align="center" width="9%" style="width:100%;">30%</td>
      <td align="right" width="9%" style="width:100%;"><?php echo number_format($next30, 2) ;?></td>
     <td colspan="3" align="right" width="9%" style="width:100%;"><?php echo number_format($next30_1, 2) ;?></td>
     </tr>
     <tr>
     <td colspan="6" align="right" width="9%" style="width:100%; font-size: 13px;">INCOME TAX</td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($incometax, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="6" align="left" width="9%" style="width:100%; font-size: 13px;"><b>SURCHARGE</b></td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($surcharge, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="6" align="right" width="9%" style="width:100%; font-size: 13px;">INCOME TAX + SURCHARGE</td>
     <td align="right" width="9%" style="width:100%; border-top: solid 1px;"><b><?php echo number_format($incometax_surcharge, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="2" align="left" width="9%" style="width:100%; font-size: 13px;">Deductable U/s 87A </td>
     <td colspan="4" align="left" width="9%" style="width:100%; font-size: 8px;">(Rs.2,000 or 100% whichever is less whose Income < 5 lakhs)</td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($deduct, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="6" align="right" width="9%" style="width:100%; font-size: 13px;">NET INCOME TAX</td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($netincometax, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="6" align="left" width="9%" style="width:100%; font-size: 13px;"><b>EDUCATION CESS</b></td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($educess, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="6" align="left" width="9%" style="width:100%; font-size: 13px;"><b>SECONDARY & HIGHER EDUCATION CESS</b></td>
     <td align="right" width="9%" style="width:100%;"><b><?php echo number_format($second_highercess, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="6" align="center" width="9%" style="width:100%; font-size: 13px;"><b>NET TAX PAYABLE ON INCOME</b></td>
     <td align="right" width="9%" style="width:100%; border-bottom: solid 1px;"><b><?php echo number_format($nettaxpayin, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="6" align="center" width="9%" style="width:100%; font-size: 13px;"><b>INCOME TAX PAID</b></td>
     <td align="right" width="9%" style="width:100%; border-bottom: solid 1px;"><b><?php echo number_format($taxpaid, 2) ;?></b></td>
     </tr>
     <tr>
     <td colspan="6" align="center" width="9%" style="width:100%; font-size: 13px;"><b>BALANCE</b></td>
     <td align="right" width="9%" style="width:100%; border-bottom: solid 1px;"><b><?php echo number_format($balance, 2) ;?></b></td>
     </tr>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr>
     <td colspan="5" align="center" width="9%" style="width:100%; font-size: 13px;"></td>
     <td colspan="2" align="center" width="9%" style="width:100%;">Signature</td>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>

     </tr>
     <tr>
     </tr>

     </table>
    <?php
    //echo"insert into db_individualincometax values('$empid','$empname','$basicsal','$sbasic','$exgratia','$bonus','$incomesalary','$totalallow','$allowances','$conallow','$medallowselect','$medallow','$attachbills','$incomehousepro','$annualvalue','$annualvalue30','$netannualvalue','$housingloan','$cortax','$otherincome','$infrmint','$less','$grosstotalincom','$proftax1','$profund','$licprem','$tata','$licfund','$paychild','$repayloan','$medinsu1','$medinsu2','$houseloan1','$totalincome','$deductincome','$taxpaid')";
       $q=mysql_query("insert into db_individualincometax values('$empid','$empname','$basicsal','$sbasic','$exgratia','$bonus','$incomesalary','$totalallow','$allowances','$conallow','$medallowselect','$medallow','$attachbills','$incomehousepro','$annualvalue','$annualvalue30','$netannualvalue','$housingloan','$cortax','$otherincome','$infrmint','$less','$grosstotalincom','$proftax1','$profund','$licprem','$tata','$licfund','$paychild','$repayloan','$medinsu1','$medinsu2','$houseloan1','$totalincome','$deductincome','$taxpaid','$fyrs')");

      }

    ?>