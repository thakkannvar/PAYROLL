<?php
set_time_limit(0);
if(!isset($_SESSION))
{
    session_start();
}
include('dbconnection.php');

$company_name=$_SESSION['COMPANY_NAME'];
$month=$_SESSION['MONTH'];
//$year=$_SESSION['YEAR'];
$user = $_SESSION["status"];


$oper=$_REQUEST['oper'];



if($oper=='getemp')
{
  $q=strtoupper($_REQUEST["q"]);
  if($q==" ")
  {
    $q=trim($q);
  }
  $result3=mysql_query("Select * from db_employeemaster where companyname='$company_name' and upper(Name) like '$q%' and Status='$user' order by Name asc");
  $n=mysql_num_rows($result3);
  if($n>0)
  {
      while($rs=mysql_fetch_array($result3))
      {
              $id=$rs['id'];
              $name=$rs['Name'];
              echo "$name|$id\n";
      }
  }
  else
  {
    echo "No record";
  }

}
else if($oper=='viewreprot')
{

  $employee=$_REQUEST["emp"];
  $emp_id=$_REQUEST["emp_id"];
  $year22=$_REQUEST["year"];
  $grpname=$_REQUEST["grpname"];

  $fmyear=substr($year22,0,4);
  $fmyea=intval($fmyear);
  $tmyear=$fmyear+1;

  $fmyear2="04/".$fmyear;
  $tmyear2="03/".$tmyear;

  $Basic=0;
  $Ded_LIC=0;
  $pf=0;
  $ProfTax=0;
   if($_SESSION["status"]=='PMT')
  {
      $link1 = mysql_connect('localhost','root','',false,196608);
  }
  else if($_SESSION["status"]=='TMP')
  {
      $link1 = mysql_connect('localhost','root','',false,196608);
  }
  if($_SESSION["status"]=='PMT')
  {
     $db1 = mysql_select_db('payroll'.$fmyear);
  }
  else
  {
     $db1 = mysql_select_db('payroll'.$fmyear.'_tmp');
  }
  if($db1)
  {
   //echo ("SELECT SUM(Basic+da) as basic,SUM(ded_lic) as lic,SUM(pf) as pf,SUM(proftax) as proftax FROM db_monthlywage WHERE id='$emp_id' and CompanyName='$company_name' and month1>='$fmyear2'<br>");
    $result=mysql_query("SELECT SUM(Basic+da) as basic,SUM(ded_lic) as lic,SUM(pf) as pf,SUM(proftax) as proftax FROM db_monthlywage WHERE id='$emp_id' and CompanyName='$company_name' and month1>='$fmyear2'",$link1);
    while($row=mysql_fetch_array($result))
    {
        $Basic+=$row["basic"];
        $Ded_LIC+=$row["lic"];
        $pf+=$row["pf"];
        $ProfTax+=$row["proftax"];

    }
    //echo "<br>$Basic=$Ded_LIC=$pf=$ProfTax";
   /* $sql1=mysql_query("SELECT DATABASE() AS dbb;",$link1);
      $row3=mysql_fetch_array($sql1);
      echo "<br>".$row3["dbb"];*/
  }
  mysql_close($link1);

  if($_SESSION["status"]=='PMT')
  {
      $link2 = mysql_connect('localhost','root','',false,196608);
  }
  else if($_SESSION["status"]=='TMP')
  {
      $link2 = mysql_connect('localhost','root','',false,196608);
  }
  if($_SESSION["status"]=='PMT')
  {
     $db2 = mysql_select_db('payroll'.$tmyear);
  }
  else
  {
     $db2 = mysql_select_db('payroll'.$tmyear.'_tmp');
  }
  if($db2)
  {
   //echo ("SELECT SUM(Basic+da) as basic,SUM(ded_lic) as lic,SUM(pf) as pf,SUM(proftax) as proftax FROM db_monthlywage WHERE id='$emp_id' and CompanyName='$company_name' and month1<='$tmyear2'<br>");
    $result2=mysql_query("SELECT SUM(Basic+da) as basic,SUM(ded_lic) as lic,SUM(pf) as pf,SUM(proftax) as proftax FROM db_monthlywage WHERE id='$emp_id' and CompanyName='$company_name' and month1<='$tmyear2'",$link2);
    while($row2=mysql_fetch_array($result2))
    {
        $Basic+=$row2["basic"];
        $Ded_LIC+=$row2["lic"];
        $pf+=$row2["pf"];
        $ProfTax+=$row2["proftax"];

    }
   // echo "<br>$Basic=$Ded_LIC=$pf=$ProfTax";
    /*$sql1=mysql_query("SELECT DATABASE() AS dbb;",$link2);
    $row3=mysql_fetch_array($sql1);
    echo "<br>".$row3["dbb"];*/
  }
  mysql_close($link2);


  ?>

  <html>
    <head>
        <title>TDS Projection Summary</title>
        <style>
            table{
              font-family: Verdana;
              font-size: 9pt;
            }
            input[type="text"]{
              border: none;
              width: 100%;
              height: 100%;
              text-align: right;
            }
            input:focus{
                background-color: #D0E8E8;
            }
            tr:hover,tr:hover td input{
              background-color: #FFEED5;
            }
            @media print {
              button,input[type="button"]{
                display: none;
              }

            }

        </style>
    </head>
    <body>
    <form id="form1" method="post">
    <input type="hidden" id="modifyflag" name="modifyflag" value="0" >
    <input type="hidden" id="grpname" name="grpname" value="<?php echo $grpname; ?>" >
    <input type="hidden" id="empid" name="empid" value="<?php echo $emp_id; ?>" >
    <input type="hidden" id="empname" name="empname" value="<?php echo $employee; ?>" >
    <input type="hidden" id="fyear" name="fyear" value="<?php echo $year22; ?>" >
    <?php
     include('dbconnection.php');
    // echo ("select * from db_tdsprojection where empid='$emp_id' and fyear='$year22' and companyname='$company_name'");
    $result4=mysql_query("select * from db_tdsprojection where empid='$emp_id' and fyear='$year22' and companyname='$company_name'");
    $numrow=mysql_num_rows($result4);
    if($numrow>0)
    {
      ?>
      <script>
        document.getElementById("modifyflag").value=1;
      </script>
      <?php
      $row4=mysql_fetch_array($result4);

      $leaveencash=$row4["leaveencash"];
      $bonus=$row4["bonus"];
      $allownaces=$row4["allownaces"];
      $allownaces2=$row4["allownaces2"];
      $conveyallownace=$row4["conveyallownace"];
      $medallowgrp=$row4["medallowgrp"];
      $medallownace=$row4["medallownace"];
      $attachbills=$row4["attachbills"];
      $otherincome=$row4["otherincome"];
      $incomefromint=$row4["incomefromint"];
      $lessother=$row4["lessother"];
      $grossincome=$row4["grossincome"];
     // $proftaxtot=$row4["proftaxtot"];
      //$proftax=$row4["proftax"];
      //$pf=$row4["pf"];
      //$licpremium=$row4["licpremium"];
      $tataaig=$row4["tataaig"];
      $donation=$row4["donation"];
      $tutionfees=$row4["tutionfees"];
      $housingloan=$row4["housingloan"];
      $totalus80c=$row4["totalus80c"];
      $mediclaimip=$row4["mediclaimip"];
      $houseloanint=$row4["houseloanint"];
      $totalincome=$row4["totalincome"];
      $deductincome=$row4["deductincome"];
      $nettaxablei=$row4["nettaxablei"];
      $itper1=$row4["itper1"];
      $itper2=$row4["itper2"];
      $itper3=$row4["itper3"];
      $it1=$row4["it1"];
      $it2=$row4["it2"];
      $it3=$row4["it3"];
      $next10=$row4["next10"];
      $next20=$row4["next20"];
      $balance30=$row4["balance30"];
      $incometax=$row4["incometax"];
      $surcharge=$row4["surcharge"];
      $itsurcharge=$row4["itsurcharge"];
      $deductable87a=$row4["deductable87a"];
      $netincometax=$row4["netincometax"];
      $educationcess=$row4["educationcess"];
      $highereducess=$row4["highereducess"];
      $nettaxpay=$row4["nettaxpay"];
      $itpaid=$row4["itpaid"];
      $balance=$row4["balance"];

    }
    ?>
    <center>
        <table border="1px" style="border-collapse: collapse;width: 786px;">
            <thead>
                <tr>
                    <td colspan="7" style="text-align: center;color: #996699;"><b><?php echo strtoupper($grpname); ?></b></td>
                </tr>
                <tr>
                    <td colspan="7" style="text-align: center;color: #0099CC;font-size: 16pt"><b><?php echo $company_name; ?></b></td>
                </tr>

            </thead>
            <tbody>
                <tr>
                    <td colspan="7" style="text-align: center;color: #009999;"><b><?php echo $employee; ?></b></td>
                </tr>
                <tr>
                    <td colspan="7" style="text-align: center;color: red;"><b>Income Tax from Salary for Assessment Year : <?php echo $year22; ?></b></td>
                </tr>
                <tr>
                    <td colspan="6"><b>INCOME FROM SALARY</b></td>
                    <td><input type="text" id="income" name="income" value="<?php ?>"/></td>
                </tr>
                <tr>
                    <td colspan="5">BASIC SALARY</td>
                    <td><input type="text" id="basic" name="basic" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo round($Basic,2); ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="5">LEAVE ENCASHMENT</td>
                    <td><input type="text" id="leaveencash" name="leaveencash" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $leaveencash; ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="5">BONUS</td>
                    <td><input type="text" id="bonus" name="bonus" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $bonus; ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="6"><b>ALLOWANCES</b></td>
                    <td><input type="text" id="allownaces" name="allownaces" value="<?php echo $allownaces; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="5">ALLOWANCES</td>
                    <td><input type="text" id="allownaces2" name="allownaces2" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $allownaces2; ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="5">CONVEYANCE ALLOWANCE</td>
                    <td><input type="text" id="conveyallownace" name="conveyallownace" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $conveyallownace; ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="4">MEDICAL ALLOWANCE</td>
                    <td>
                        <input type="radio" id="yes" name="medallowgrp" value="yes" onclick="calincome()"/>YES&nbsp;
                        <input type="radio" id="no" name="medallowgrp" value="no" onclick="calincome()" checked/>NO
                    </td>
                    <td><input type="text" id="medallownace" name="medallownace" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $medallownace; ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="5">ATTACH BILLS</td>
                    <td><input type="text" id="attachbills" name="attachbills" value="<?php echo $attachbills; ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="6"><b>OTHER INCOME</b></td>
                    <td><input type="text" id="otherincome" name="otherincome" value="<?php echo $otherincome; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="5">INCOME FROM INTEREST</td>
                    <td><input type="text" id="incomefromint" name="incomefromint" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $incomefromint; ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="5">LESS</td>
                    <td><input type="text" id="less" name="less" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $lessother; ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="6" style="text-align: center;"><b>GROSS TOTAL INCOME</b></td>
                    <td><input type="text" id="grossincome" name="grossincome" value="<?php echo $grossincome; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="7"><b>U/s 16(iii)</b></td>
                </tr>
                <tr>
                    <td colspan="5">PROFESSIONAL TAX</td>
                    <td><input type="text" id="professionaltax1" name="professionaltax1" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo round($ProfTax,2); ?>"/></td>
                    <td><input type="text" id="professionaltax2" name="professionaltax2" value="<?php echo round($ProfTax,2); ?>"/></td>
                </tr>
                <tr>
                    <td colspan="7"><b>U/s 80C</b></td>
                </tr>
                <tr>
                    <td style="text-align: center;">1)</td>
                    <td colspan="4">PROVIDENT FUND</td>
                    <td><input type="text" id="providentfund" name="providentfund" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo round($pf,2); ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align: center;">2)</td>
                    <td colspan="4">LIC PREMIUM</td>
                    <td><input type="text" id="licpremium" name="licpremium" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo round($Ded_LIC,2); ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align: center;">3)</td>
                    <td colspan="4">TATA AIG INVEST ASSURE-II</td>
                    <td><input type="text" id="tataaig" name="tataaig" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $tataaig; ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align: center;">4)</td>
                    <td colspan="4">DONATION</td>
                    <td><input type="text" id="donation" name="donation" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $donation; ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align: center;">5)</td>
                    <td colspan="4">PAYMENT OF TUTION FEES OF CHILDRENS</td>
                    <td><input type="text" id="tutionfees" name="tutionfees" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $tutionfees; ?>"/></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align: center;">6)</td>
                    <td colspan="4">REPAYMENT OF PRINCIPAL AMMOUNT OF HOUSING LOAN</td>
                    <td><input type="text" id="housingloan" name="housingloan" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $housingloan; ?>"/></td>
                    <td><input type="text" id="totalus80c" name="totalus80c" value="<?php echo $totalus80c; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="7"><b>U/s 80D</b></td>
                </tr>
                <tr>
                    <td style="text-align: center;">1)</td>
                    <td colspan="5">MEDICLAIM INSURANCE PREMIUM<BR />MAXIMUM Rs. 10,000 & 15,000 FOR SENIOR CITIZENS</td>
                    <td><input type="text" id="mediclaimip" name="mediclaimip" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $mediclaimip; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="7"><b>U/s 24</b></td>
                </tr>
                <tr>
                    <td style="text-align: center;">1)</td>
                    <td colspan="5">HOUSING LOAN INTEREST</td>
                    <td><input type="text" id="houseloanint" name="houseloanint" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $houseloanint; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="6" style="text-align: center;"><b>TOTAL INCOME</b></td>
                    <td><input type="text" id="totalincome" name="totalincome" value="<?php echo $totalincome; ?>"/></td>
                </tr>
                <tr>
                    <td style="text-align: center;">1)</td>
                    <td colspan="5">DEDUCT FIRST FROM INCOME</td>
                    <td><input type="text" id="deductincome" name="deductincome" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $deductincome; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="6" style="text-align: center;"><b>NET TAXABLE INCOME</b></td>
                    <td><input type="text" id="nettaxablei" name="nettaxablei" value="<?php echo $nettaxablei ?>"/></td>
                </tr>
                <tr>
                    <td colspan="7"><b>INCOME TAX</b></td>
                </tr>
                <tr>
                    <td style="text-align: center;">1)</td>
                    <td colspan="3">NEXT @</td>
                    <td ><input type="text" id="itper1" name="itper1" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" style="width: 95%;" value="10"/>%</td>
                    <td><input type="text" id="it1" name="it1" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $it1; ?>"/></td>
                    <td><input type="text" id="next10" name="next10" value="<?php echo $next10; ?>"/></td>
                </tr>
                <tr>
                    <td style="text-align: center;">1)</td>
                    <td colspan="3">NEXT @</td>
                    <td><input type="text" id="itper2" name="itper2" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" style="width: 95%;" value="20"/>%</td>
                    <td><input type="text" id="it2" name="it2" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $it2; ?>"/></td>
                    <td><input type="text" id="next20" name="next20" value="<?php echo $next20; ?>"/></td>
                </tr>
                <tr>
                    <td style="text-align: center;">1)</td>
                    <td colspan="3">BALANCE @</td>
                    <td><input type="text" id="itper3" name="itper3" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" style="width: 95%;" value="30"/>%</td>
                    <td><input type="text" id="it3" name="it3" onkeyup="calincome()" onkeypress="return ValidateAlpha(event);" value="<?php echo $it3; ?>"/></td>
                    <td><input type="text" id="balance30" name="balance30" value="<?php echo $balance30; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="6" style="text-align: right;">INCOME TAX</td>
                    <td><input type="text" id="incometax" name="incometax" value="<?php echo $incometax; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="6"><b>SURCHARGE</b></td>
                    <td><input type="text" id="surcharge" name="surcharge" value="<?php echo $surcharge; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="6" style="text-align: right;">INCOME TAX + SURCHARGE</td>
                    <td><input type="text" id="itsurcharge" name="itsurcharge" value="<?php echo $itsurcharge; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="6"><b>DEDUCTABLE U/s 87A</b>(Rs. 2,000 or 100% whichever is less whose <b>income &lt; 5 lakhs</b> )</td>
                    <td><input type="text" id="deductable87a" name="deductable87a" value="<?php echo $deductable87a; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="6" style="text-align: right;"> NET INCOME TAX</td>
                    <td><input type="text" id="netincometax" name="netincometax" value="<?php echo $netincometax; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="6"><b>EDUCATION CESS</b></td>
                    <td><input type="text" id="educationcess" name="educationcess" value="<?php echo $educationcess; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="6"><b>SECONDARY & HIGHER EDUCATION CESS</b></td>
                    <td><input type="text" id="highereducess" name="highereducess" value="<?php echo $highereducess; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="6" style="text-align: center;color: red;"><b>NET TAX PAYBLE ON INCOME</b></td>
                    <td><input type="text" id="nettaxpay" name="nettaxpay" value="<?php echo $nettaxpay; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="6" style="text-align: center;color: #009999;"><b>INCOME TAX PAID</b></td>
                    <td><input type="text" id="itpaid" name="itpaid" value="<?php echo $itpaid; ?>"/></td>
                </tr>
                <tr>
                    <td colspan="6" style="text-align: center;color: #0000FF;"><b>BALANCE</b></td>
                    <td><input type="text" id="balance" name="balance" value="<?php echo $balance; ?>"/></td>
                </tr>
            </tbody>
        </table>
        <div>
            <button id="save" name="save" value="Save" onclick="savetds()">SAVE</button>
        </div>
    </center>
    </form>
    <?php
        if($medallowgrp!="")
        {
          if($medallowgrp=="yes")
          {
            ?>
              <script>
                        document.getElementById("yes").checked=true;
              </script>
            <?php
          }

        }
        if($itper1!="")
        {
          ?>
              <script>
                document.getElementById("itper1").checked="<?php echo $itper1; ?>";
              </script>
            <?php
        }
        if($itper2!="")
        {
          ?>
              <script>
                document.getElementById("itper1").checked="<?php echo $itper2; ?>";
              </script>
            <?php
        }
        if($itper3!="")
        {
          ?>
              <script>
                document.getElementById("itper1").checked="<?php echo $itper3; ?>";
              </script>
            <?php
        }
    ?>
    <script type="text/javascript" src="js/incometax_sal.js"></script>
    <script>
        calincome();
    </script>
    </body>
  </html>
  <?php

}


?>