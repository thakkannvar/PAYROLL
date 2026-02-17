<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $month_in_short=date("M", $date2);
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

        $monthsql=$month_in_num."/".$year;
        $displaymonth=$month_in_short."-".$year;
        include('dbconnection.php');
?>
<style>
        

          tr:hover
           {
                    background-color:#C4E1FF;
           }
 </style>

<script type="text/javascript">
   var tmp;
function strip(html) {
  tmp = document.createElement("DIV");
  tmp.innerHTML = html;
  console.log(tmp.innerText);
  console.log(tmp.textContent);
  
  return tmp.textContent || tmp.innerText || "";
}

var tableToExcel = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,',
    template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>',
    base64 = function(s) {
      return window.btoa(unescape(encodeURIComponent(s)))
    },
    format = function(s, c) {
      return s.replace(/{(\w+)}/g, function(m, p) {
        return c[p];
      })
    }
  return function(table, name, filename) {
    if (!table.nodeType) 
      table = $('#'+table).clone();
    
      var hyperLinks = table.find('a');
    for (i = 0; i < hyperLinks.length; i++) {
           
          var sp1 = document.createElement("span");
          var sp1_content = document.createTextNode($(hyperLinks[i]).text());
          sp1.appendChild(sp1_content);
          var sp2 = hyperLinks[i];
          var parentDiv = sp2.parentNode;
          parentDiv.replaceChild(sp1, sp2);
      }

      var ctx = {
        worksheet: name || 'Worksheet',
        table: table[0].innerHTML
      }
    

    document.getElementById("dlink").href = uri + base64(format(template, ctx));
    document.getElementById("dlink").download = filename;
    document.getElementById("dlink").click();

  }
})()
</script>
<script type="text/javascript" src="js/jquery.min.js"></script>
<?php
        include('paging.php');
        include('moneyformatindia.php');
        $sql1=mysql_query("select * from db_companymaster where companyname='$company_name';");
        $row1=mysql_fetch_array($sql1);
        $address=$row1['address'];
        
        $branch=$_REQUEST['branch'];
        if($branch=='')
        {
            $str='';
            $companyname1=$company_name;
        }
        else
        {
            $str="and BranchName='$branch'";
            $companyname1=$company_name." ($branch BRANCH)";
        }
?>
<div>
<a id="dlink" style="display:none;"></a>

    <input type="button" onclick="tableToExcel('alltable','name', 'misreport.xls')" value="Export to Excel" >
    <!-- <input type="button" id="btnExport" value="Export to Pdf" /> -->
</div>
     <table width="960px;" style="margin: 1 auto;" cellpadding="0" cellspacing="0" id="alltable" name="alltable">
     <thead>
     <tr><th colspan="5" align="center" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;"> <?echo $companyname1;?></th></tr>
     <tr><th colspan="5" align="center" style="border-left: 1px solid;border-right: 1px solid;"> <?echo $address;?></th></tr>
     <tr><th colspan="5" align="center" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;">SALARY JV FOR THE MONTH OF <?echo $displaymonth;?></th></tr>
 	 <tr><td colspan="5"></td></tr>
     <tr>
	     <th align="center" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;border-top: 1px solid;">S.No</th>
	     <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Date</th>
	     <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Particulars</th>
	     <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Debit</th>
	     <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Credit</th>
     </tr>
     </thead>
     <tbody>
     <?php
        $wagessql=mysql_query("SELECT sum(GrossAmt) as tgrossamt,sum(pf) as tpf,sum(esi) as tesi,sum(ProfTax) as tproftax,sum(Ded_TDS) as tded_tds,sum(Ded_LIC) as tded_lic,sum(Ded_advance) as tded_advance,sum(Ded_otherpmtdeduct) as tDed_otherpmtdeduct,sum(Ded_mobcharges) as tDed_mobcharges,sum(Ded_loandeductamt) as tDed_loandeductamt,sum(Ded_tiffindeductamt) as tDed_tiffindeductamt from db_monthlywage where month1='$monthsql' and companyname='$company_name' $str;");
        $wagessqlrow=mysql_fetch_array($wagessql);
        $tgrossamt=$wagessqlrow['tgrossamt'];
        $tpf=$wagessqlrow['tpf'];
        $tesi=$wagessqlrow['tesi'];
        $tproftax=$wagessqlrow['tproftax'];
        $tded_tds=$wagessqlrow['tded_tds'];
        $tded_lic=$wagessqlrow['tded_lic'];
        $tded_advance=$wagessqlrow['tded_advance'];
        $tDed_otherpmtdeduct=$wagessqlrow['tDed_otherpmtdeduct'];
        $tDed_mobcharges=$wagessqlrow['tDed_mobcharges'];
        $tDed_loandeductamt=$wagessqlrow['tDed_loandeductamt'];
        $tDed_tiffindeductamt=$wagessqlrow['tDed_tiffindeductamt'];
     ?>
     	<tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;">1.</td>
            <td style="text-align: center; border-top: 1px solid;border-right: 1px solid;"><?php echo date("t-m-Y", strtotime("1-".$displaymonth)); ?></td>
            <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><b><?php echo "Salary & Wages A/c"; ?></b></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo $tgrossamt; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
     	</tr>
        <tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"></td>
            <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"><?php echo date("t-m-Y", strtotime("1-".$displaymonth)); ?></td>
            <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><b><?php echo "Provident Fund Payable"; ?></b></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo $tpf; ?></td>
        </tr>
        <tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"></td>
            <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"><?php echo date("t-m-Y", strtotime("1-".$displaymonth)); ?></td>
            <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><b><?php echo "E.S.I.C. Payable"; ?></b></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo $tesi; ?></td>
        </tr>
        <tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"></td>
            <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"><?php echo date("t-m-Y", strtotime("1-".$displaymonth)); ?></td>
            <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><b><?php echo "Professional Tax Payable"; ?></b></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo $tproftax; ?></td>
        </tr>
        <tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"></td>
            <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"><?php echo date("t-m-Y", strtotime("1-".$displaymonth)); ?></td>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"><b><?php echo "TDS"; ?></b></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo $tded_tds; ?></td>
        </tr>
        <tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"></td>
            <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"><?php echo date("t-m-Y", strtotime("1-".$displaymonth)); ?></td>
            <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><b><?php echo "LIC Salary Saving"; ?></b></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo $tded_lic; ?></td>
        </tr>
        <tr><td colspan="5" style="border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;">&nbsp;</td></tr>
        <tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;">2.</td>
            <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"><?php echo date("t-m-Y", strtotime("1-".$displaymonth)); ?></td>
            <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><b><?php echo "Advance Deducted"; ?></b></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
        </tr>
        <?php
            $advancesql=mysql_query("SELECT Name1,Ded_advance from db_monthlywage where month1='$monthsql' and Ded_advance<>0 and companyname='$company_name' $str;");
            while($advancesqlrow=mysql_fetch_array($advancesql))
            {
                $eaname=$advancesqlrow['Name1'];
                $advance=$advancesqlrow['Ded_advance'];
                $tadvance+=$advance;
                ?>
                <tr>
                    <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"></td>
                    <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"></td>
                    <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><?php echo $eaname; ?></td>
                    <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
                    <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo $advance; ?></td>
                </tr>
                <?php
            }
        ?>
        <tr><td colspan="5" style="border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;">&nbsp;</td></tr>
        <tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;">3.</td>
            <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"><?php echo date("t-m-Y", strtotime("1-".$displaymonth)); ?></td>
            <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><b><?php echo "Other Payment Deducted"; ?></b></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
        </tr>
        <?php
            $advancesql=mysql_query("SELECT Name1,Ded_otherpmtdeduct from db_monthlywage where month1='$monthsql' and Ded_otherpmtdeduct<>0 and companyname='$company_name' $str;");
            while($advancesqlrow=mysql_fetch_array($advancesql))
            {
                $eoname=$advancesqlrow['Name1'];
                $otherdeduction=$advancesqlrow['Ded_otherpmtdeduct'];
                $totherdeduction+=$otherdeduction;
                ?>
                <tr>
                    <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"></td>
                    <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"></td>
                    <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><?php echo $eoname; ?></td>
                    <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
                    <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo $otherdeduction; ?></td>
                </tr>
                <?php
            }
        ?>
        <tr><td colspan="5" style="border-top: 1px solid;border-right: 1px solid;border-left: 1px solid;">&nbsp;</td></tr>
        <tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;">4.</td>
            <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"><?php echo date("t-m-Y", strtotime("1-".$displaymonth)); ?></td>
            <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><b><?php echo "Mobile Charges Deducted"; ?></b></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo $a; ?></td>
        </tr>
        <?php
            $advancesql=mysql_query("SELECT Name1,Ded_mobcharges from db_monthlywage where month1='$monthsql' and Ded_mobcharges<>0 and companyname='$company_name' $str;");
            while($advancesqlrow=mysql_fetch_array($advancesql))
            {
                $embname=$advancesqlrow['Name1'];
                $mobilechargesdeduction=$advancesqlrow['Ded_mobcharges'];
                $tmobilechargesdeduction+=$mobilechargesdeduction;
                ?>
                <tr>
                    <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"></td>
                    <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"></td>
                    <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><?php echo $embname; ?></td>
                    <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
                    <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo $mobilechargesdeduction; ?></td>
                </tr>
                <?php
            }
        ?>
        <tr><td colspan="5" style="border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;">&nbsp;</td></tr>
        <tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;">5.</td>
            <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"><?php echo date("t-m-Y", strtotime("1-".$displaymonth)); ?></td>
            <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><b><?php echo "Society/Bank Loan deducted"; ?></b></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
        </tr>
        <?php
            $advancesql=mysql_query("SELECT Name1,Ded_loandeductamt from db_monthlywage where month1='$monthsql' and Ded_loandeductamt<>0 and companyname='$company_name' $str;");
            while($advancesqlrow=mysql_fetch_array($advancesql))
            {
                $elname=$advancesqlrow['Name1'];
                $loandeduction=$advancesqlrow['Ded_loandeductamt'];
                $tloandeduction+=$loandeduction;
                ?>
                <tr>
                    <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"></td>
                    <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"></td>
                    <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><?php echo $elname; ?></td>
                    <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
                    <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo $loandeduction; ?></td>
                </tr>
                <?php
            }
        ?>
        <tr><td colspan="5" style="border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;">&nbsp;</td></tr>
        <tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;">6.</td>
            <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;border-top: 1px solid;border-right: 1px solid;"><?php echo date("t-m-Y", strtotime("1-".$displaymonth)); ?></td>
            <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><b><?php echo "Tiffen deducted"; ?></b></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
        </tr>
        <?php
            $advancesql=mysql_query("SELECT Name1,Ded_tiffindeductamt from db_monthlywage where month1='$monthsql' and Ded_tiffindeductamt<>0 and companyname='$company_name' $str;");
            while($advancesqlrow=mysql_fetch_array($advancesql))
            {
                $etname=$advancesqlrow['Name1'];
                $tiffindeduction=$advancesqlrow['Ded_tiffindeductamt'];
                $ttiffindeduction+=$tiffindeduction;
                ?>
                <tr>
                    <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"></td>
                    <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"></td>
                    <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><?php echo $etname; ?></td>
                    <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
                    <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo $tiffindeduction; ?></td>
                </tr>
                <?php
            }
    $totalotdata=$tgrossamt-($tded_advance+$tDed_otherpmtdeduct+$tDed_mobcharges+$tDed_loandeductamt+$tDed_tiffindeductamt+$tpf+$tesi+$tproftax+$tded_tds+$tded_lic);
    if($totalotdata<0)
    {
        $totalotdata=0;
    }
    $tgrossamtmatch=$totalotdata+($tded_advance+$tDed_otherpmtdeduct+$tDed_mobcharges+$tDed_loandeductamt+$tDed_tiffindeductamt+$tpf+$tesi+$tproftax+$tded_tds+$tded_lic);
        ?>
        <tr><td colspan="5" style="border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;">&nbsp;</td></tr>
        <tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;">7.</td>
            <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"><?php echo date("t-m-Y", strtotime("1-".$displaymonth)); ?></td>
            <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><b><?php echo "Salary Cheque Amount"; ?></b></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
        </tr>
        <tr>
            <td style="text-align: left;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"></td>
            <td style="text-align: center;border-top: 1px solid;border-right: 1px solid;"></td>
            <td style="text-align: left;border-top: 1px solid;border-right: 1px solid;"><?php echo "Salary Paid by Cheque"; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo ""; ?></td>
            <td style="text-align: right;border-top: 1px solid;border-right: 1px solid;"><?php echo number_format($totalotdata, 2,".","");; ?></td>
        </tr>
     </tbody>
     <!-- <tfoot> -->
        <tr>
         <td colspan="3" style="text-align: right;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;border-bottom: 1px solid;"><b>GRAND TOTAL</b></td>
         <td align="right" style="border-top: 1px solid;border-right: 1px solid;border-bottom: 1px solid;"><b><?echo formatInIndianStyle($tgrossamt);?></b></td>
         <td align="right" style="border-top: 1px solid;border-right: 1px solid;border-bottom: 1px solid;"><b><?echo formatInIndianStyle($tgrossamtmatch);?></b></td>
        </tr>
     <!-- </tfoot> -->
    </table>

<?php
?>