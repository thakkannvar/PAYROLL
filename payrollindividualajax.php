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
     ////////govind done for form14  leave register code
       //PMT click

    $company_name=$_SESSION['COMPANY_NAME'];
    $user = $_SESSION["status"];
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

    if($oper=='editdetails')
    {
        $employeeid=$_REQUEST['employeeid'];

     $qindincometax=mysql_query("select * from db_individualincometax where empid='$employeeid' and years='$fyrs'");
     $n=mysql_num_rows($qindincometax);

      $qbasic=mysql_query("select SUM(basic + da)AS sbasic from db_monthlywage where id='$employeeid' and month1 in ('$mon4','$mon5','$mon6','$mon7','$mon8','$mon9','$mon10','$mon11','$mon12','$mon1','$mon2','$mon3')");
     $r=mysql_fetch_array($qbasic);
     $sbasic=$r['sbasic'];

     $qallow=mysql_query("SELECT NAME,Total_Allowance FROM db_employeemaster WHERE id='$employeeid' and Status='$user'");
     $ro=mysql_fetch_array($qallow);
     $ename=$ro['NAME'];
     $allow=$ro['Total_Allowance'];

     $qsproftax=mysql_query("select sum(proftax)as sproftax from db_monthlywage where id='$employeeid'  and month1 in ('$mon4','$mon5','$mon6','$mon7','$mon8','$mon9','$mon10','$mon11','$mon12','$mon1','$mon2','$mon3')");
     $row00=mysql_fetch_array($qsproftax);
     $sproftax=$row00['sproftax'];

     $qspf=mysql_query("select sum(pf)as spf from db_monthlywage where id='$employeeid'  and month1 in ('$mon4','$mon5','$mon6','$mon7','$mon8','$mon9','$mon10','$mon11','$mon12','$mon1','$mon2','$mon3')");
     $row1=mysql_fetch_array($qspf);
     $spf=$row1['spf'];

     $qsDed_Lic=mysql_query("select sum(Ded_Lic)as sDed_Lic from db_monthlywage where id='$employeeid'  and month1 in ('$mon4','$mon5','$mon6','$mon7','$mon8','$mon9','$mon10','$mon11','$mon12','$mon1','$mon2','$mon3')");
     $row12=mysql_fetch_array($qsDed_Lic);
     $sDed_Lic=$row12['sDed_Lic'];

       while($row=mysql_fetch_array($qindincometax))
       {
         $ename=$row['empname'];
         $leaveencashment=$row['leaveencashment'];
         $exgratia=$row['exgratia'];
         $bonus=$row['bonus'];
         $incomefromsalary=$row['incomefromsalary'];
         $totalallowances=$row['totalallowances'];
         $conveyanceallowances=$row['conveyanceallowances'];
         $medallowanceselect=$row['medallowanceselect'];
         $medallowances=$row['medallowances'];
         $attachbills=$row['attachbills'];
         $incomehouseproperty=$row['incomehouseproperty'];
         $annualvalue=$row['annualvalue'];
         $lessrepairs=$row['lessrepairs'];
         $netannualvalue=$row['netannualvalue'];
         $interestonhouse=$row['interestonhouse'];
         $corporationtax=$row['corporationtax'];
         $otherincome=$row['otherincome'];
         $incomefrominterest=$row['incomefrominterest'];
         $less=$row['less'];
         $grosstotalincome=$row['grosstotalincome'];
         $tata=$row['tata'];
         $licmutualfund=$row['licmutualfund'];
         $tutuionfeesofchild=$row['tutuionfeesofchild'];
         $principalamtofhomeln=$row['principalamtofhomeln'];
         $mediclaiminsurance1=$row['mediclaiminsurance1'];
         $mediclaiminsurance2=$row['mediclaiminsurance2'];
         $housinglninterestscb=$row['housinglninterestscb'];
         $totalincome=$row['totalincome'];
         $deductfirstfromincome=$row['deductfirstfromincome'];
         $incometaxpaid=$row['incometaxpaid'];
       }

     ?>
     <table width="800px" cellspacing='0' cellpadding='0px' id="dataTable" style="empty-cells:show;table-layout:fixed;border:1px solid; margin: 0px auto; ">
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr><td colspan="7" align="center" style="font-size: 17px; border-top: solid 1px;"><b><?php echo $company_name ;?></b></td></tr>
     <tr><td colspan="7" align="center" style="font-size: 13px; border-bottom: solid 1px;"><?php echo $cmpadd;?></td></tr>
     <tr><td colspan="7" align="center" style="font-size: 13px;"><b><?php echo $ename ;?></b></td></tr>
     <tr><td colspan="7" align="center" style="font-size: 13px;"><b>Income Tax from Salary for Assessment Year <?php echo $fyrs;?></b></td></tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>INCOME FROM SALARY</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">BASIC SALARY</td>
     <td align="right" width="9%" style="width:100%; font-size: 13px;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="basicsal" value="<?php echo $sbasic ;?>"/></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">ADD:LEAVE ENCASHMENT</td>
     <td><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="sbasic" value="<?php echo $leaveencashment ;?>"/></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">ADD:EXGRATIA</td>
     <td><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="exgratia" value="<?php echo $exgratia ;?>"/></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">ADD:BONUS</td>
     <td><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="bonus" value="<?php echo $bonus ;?>"/></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>ALLOWANCES</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
      <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">Allowances</td>
     <td align="right" width="9%" style="width:100%; font-size: 13px;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="allowances" value="<?php echo $allow ;?>"/></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">Less: Conveyance allowance</td>
     <td><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="conallow" value="<?php echo $conveyanceallowances ;?>"/></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="4" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Medical Allowance</td>
     <td><select type="text" style="width:100%; font-size: 13px; text-align: left;" id="medallowselect">
     <?if($medallowanceselect=='YES')
                            {                ?>
                                       <option value="YES">YES</option>
                                       <option value="NO">NO</option>
                                       <option value="-1">SELECT</option>

                           <?
                                 }
                                 ?>
                                 <?if($medallowanceselect=='NO')
                            {                ?>
                                       <option value="NO">NO</option>
                                       <option value="YES">YES</option>
                                       <option value="-1">SELECT</option>

                           <?
                                 }
                                 ?>
                                  <?if($medallowanceselect=='-1')
                            {                ?>
                                       <option value="-1">SELECT</option>
                                       <option value="YES">YES</option>
                                       <option value="NO">NO</option>
                               <?
                                 }
                                 if($medallowanceselect=='')
                                 {
                                   ?>
                                     <option value="-1">SELECT</option>
                                     <option value="YES">YES</option>
                                     <option value="NO">NO</option>
                                 <?php
                                 }
                                 ?>

     </select></td>
     <td><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="medallow" value="<?php echo $medallowances ;?>"/></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Attach Bills</td>
     <td><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="attachbills" value="<?php echo $attachbills ;?>"/></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
      <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>INCOME FROM HOUSE PROPERTY - PUNA FLAT</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;">Annual Value</td>
     <td><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="annualvalue" value="<?php echo $annualvalue ;?>"/></td>
     <td align="center" width="9%" style="width:100%;">50%</td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="4" align="left" width="9%" style="width:100%; font-size: 13px;">less repairs@30%</td>
     <td align="center" width="9%" style="width:100%;"></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="4" align="left" width="9%" style="width:100%; font-size: 13px;">Net annual value</td>
     <td align="center" width="9%" style="width:100%;"></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
      <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;">Less : Interest on Housing Ln</td>
     <td><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="housingloan" value="<?php echo $interestonhouse ;?>"/></td>
     <td align="center" width="9%" style="width:100%;">50%</td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;">Less : Corporation Tax 12-13</td>
     <td><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="cortax" value="<?php echo $corporationtax ;?>"/></td>
     <td align="center" width="9%" style="width:100%;">50%</td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>OTHER INCOME</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
      <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">Income from Interest</td>
     <td><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="infrmint" value="<?php echo $incomefrominterest ;?>"/></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">Less : </td>
     <td><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="less" value="<?php echo $less ;?>"/></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="6" align="center" style="font-size: 13px;"><b>GROSS TOTAL INCOME</b></td>
     <td align="center" width="9%" style="width:100%; border-top: solid 1px;"></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>LESS : U/s 16(iii)</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;1)&nbsp;&nbsp;Professional Tax</td>
     <td align="right" width="9%" style="width:100%;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="proftax1" value="<?php echo $sproftax ;?>"/></td>
     <td align="right" width="9%" style="width:100%;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="proftax2" value="<?php echo $sproftax ;?>"/></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>LESS : U/s 80C</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;1)&nbsp;&nbsp;Provident Fund</td>
     <td align="right" width="9%" style="width:100%;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="profund" value="<?php echo $spf ;?>"/></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;2)&nbsp;&nbsp;LIC premium</td>
     <td align="right" width="9%" style="width:100%;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="licprem" value="<?php echo $sDed_Lic ;?>"/></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;3)&nbsp;&nbsp;Tata AIG Invest Assure - II</td>
     <td align="right" width="9%" style="width:100%;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="tata" value="<?php echo $tata ;?>"/></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;4)&nbsp;&nbsp;LIC Mutual Fund</td>
     <td align="right" width="9%" style="width:100%;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="licfund" value="<?php echo $licmutualfund ;?>"/></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;5)&nbsp;&nbsp;Payment of tutuion fees of childrens</td>
     <td align="right" width="9%" style="width:100%;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="paychild" value="<?php echo $tutuionfeesofchild ;?>"/></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;6)&nbsp;&nbsp;Repayment of Principal amount of Housing Loan SCB</td>
     <td align="right" width="9%" style="width:100%;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="repayloan" value="<?php echo $principalamtofhomeln ;?>"/></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>LESS : U/s 80D</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;1)&nbsp;&nbsp;Mediclaim Insurance Premium</td>
     <td align="right" width="9%" style="width:100%;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="medinsu1" value="<?php echo $mediclaiminsurance1 ;?>"/></td>
     <td align="right" width="9%" style="width:100%;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="medinsu2" value="<?php echo $mediclaiminsurance2 ;?>"/></td>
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
     <td align="right" width="9%" style="width:100%;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="houseloan1" value="<?php echo $housinglninterestscb ;?>"/></td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
      <tr>
     <td colspan="6" align="center" style="font-size: 13px;"><b>TOTAL INCOME</b></td>
     <td align="center" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="5" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;1)&nbsp;&nbsp;Deduct first from income</td>
     <td align="right" width="9%" style="width:100%;"></td>
     <td align="right" width="9%" style="width:100%;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="deductincome" value="<?php echo $deductfirstfromincome ;?>"/></td>
     </tr>
     <tr>
     <td colspan="6" align="center" style="font-size: 13px;"><b>NET TAXABLE INCOME</b></td>
     <td align="center" width="9%" style="width:100%; border-bottom: solid 1px; border-top: solid 1px;"></td>
     </tr>
     <tr>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><b>INCOME TAX</b></td>
     <td colspan="3" align="center" width="9%" style="width:100%;"><b></b></td>
     <td align="center" width="9%" style="width:100%;"><b></b></td>
     </tr>
     <tr>
     <td colspan="2" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;1)&nbsp;&nbsp;Next @</td>
     <td align="center" width="9%" style="width:100%;">10%</td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="2" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;2)&nbsp;&nbsp;Next @</td>
     <td align="center" width="9%" style="width:100%;">20%</td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="2" align="left" width="9%" style="width:100%; font-size: 13px;">&nbsp;&nbsp;3)&nbsp;&nbsp;Balance @</td>
     <td align="center" width="9%" style="width:100%;">30%</td>
     <td align="right" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="6" align="right" width="9%" style="width:100%; font-size: 13px;">INCOME TAX</td>
     <td align="center" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="6" align="left" width="9%" style="width:100%; font-size: 13px;"><b>SURCHARGE</b></td>
     <td align="center" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="6" align="right" width="9%" style="width:100%; font-size: 13px;">INCOME TAX + SURCHARGE</td>
     <td align="center" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="2" align="left" width="9%" style="width:100%; font-size: 13px;">Deductable U/s 87A </td>
     <td colspan="4" align="left" width="9%" style="width:100%; font-size: 8px;">(Rs.2,000 or 100% whichever is less whose Income < 5 lakhs)</td>
     <td align="center" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="6" align="right" width="9%" style="width:100%; font-size: 13px;">NET INCOME TAX</td>
     <td align="center" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="6" align="left" width="9%" style="width:100%; font-size: 13px;"><b>EDUCATION CESS</b></td>
     <td align="center" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="6" align="left" width="9%" style="width:100%; font-size: 13px;"><b>SECONDARY & HIGHER EDUCATION CESS</b></td>
     <td align="center" width="9%" style="width:100%;"></td>
     </tr>
     <tr>
     <td colspan="6" align="center" width="9%" style="width:100%; font-size: 13px;"><b>NET TAX PAYABLE ON INCOME</b></td>
     <td align="center" width="9%" style="width:100%; border-bottom: solid 1px;"></td>
     </tr>
     <tr>
     <td colspan="6" align="center" width="9%" style="width:100%; font-size: 13px;"><b>INCOME TAX PAID</b></td>
     <td align="center" width="9%" style="width:100%; border-bottom: solid 1px;"><input type="text" style="width:100%; font-size: 13px; text-align: right;" id="taxpaid" value="<?php echo $incometaxpaid ;?>"/></td>
     </tr>
     <tr>
     <td colspan="6" align="center" width="9%" style="width:100%; font-size: 13px;"><b>BALANCE</b></td>
     <td align="center" width="9%" style="width:100%; border-bottom: solid 1px;"></td>
     </tr>
     <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>
     <tr>
     </tr>
     <tr><td colspan="7" style="border-top: solid 1px;">&nbsp;&nbsp;&nbsp;</td></tr>
     <tr>
     <td colspan="3" align="right" width="9%" style="width:100%; font-size: 13px;"><input type="button" id="save" name="save" class="btn btn-primary" onClick="saveclick();" value="Save"/></td>
     <td align="center" width="9%" style="width:100%;"></td>
     <td colspan="3" align="left" width="9%" style="width:100%; font-size: 13px;"><input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/></td>
     </tr>
      <tr><td>&nbsp;&nbsp;&nbsp;</td></tr>

     </table><input type="text" id="empid" value="<?php echo $employeeid ;?>" hidden/>
     <input type="text" id="empname" value="<?php echo $ename ;?>" hidden/>

    <?php

      }

    ?>