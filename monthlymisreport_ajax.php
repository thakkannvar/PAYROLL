<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        
       // $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $fnyear=$year+1;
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
<style type="text/css">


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
$oper=$_REQUEST['oper'];
if($oper=='checkbranch')
{
    $companynameforbranch=$_REQUEST['companyname'];
    $row=mysql_query("select * from db_branchmaster where CompanyName='$companynameforbranch'");
    while($row1=mysql_fetch_array($row))
    {
        $bnchname=$row1['Name'];
       echo "<$$$>".$bnchname;
    }
}
else
{
        include('paging.php');
        $dbpmt = 'payroll'.$year.$imporblank;
        $dbtmp = 'payroll'.$year.'_tmp';
        include('moneyformatindia.php');
        $sql1=mysql_query("select * from db_companymaster where companyname='$company_name';");
        $row1=mysql_fetch_array($sql1);
        $address=$row1['address'];
        
        $company_name=$_REQUEST['selectcompany'];
        $branch=$_REQUEST['branch'];
        if($branch=='' || $branch=='1' && $company_name=='')
        {
            $str='';
            $companyname1="(IMP + EOP) of ALL BRANCHES";
        }
        else if($company_name!='' && $branch=='')
        {
            $str="and CompanyName='$company_name'";
            $companyname1=$company_name;
        }
        else if($company_name=='' && $branch!='')
        {
            $str="and BranchName='$branch'";
            $companyname1="(IMP + EOP) of $branch branch";
        }
        else
        {
            $str="and CompanyName='$company_name' and BranchName='$branch'";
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
<!--      <tr><th colspan="12" align="center" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;"> <?echo $companyname1;?></th></tr>
     <tr><th colspan="12" align="center" style="border-left: 1px solid;border-right: 1px solid;"> <?echo $address;?></th></tr> -->
    <?php 
    if($branch!=1)
    {
    ?>
     <tr><th colspan="14" align="center" rowspan="2" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;font-size: 18px;">SALARY AND WAGES EXPS.  STATEMENT  FOR THE YEAR <?echo $year." - ".$fnyear;?></th></tr>
     <tr></tr>
    <?php 
    }
    else
    {
    ?>
     <tr><th colspan="7" align="center" rowspan="2" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;font-size: 18px;">SALARY AND WAGES EXPS.  STATEMENT  FOR THE YEAR <?echo $year." - ".$fnyear;?></th></tr>
     <tr></tr>
    <?php
    }
    ?>
     <tr>
	       <th align="center" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;border-top: 1px solid;">S.</th>
	       <th align="center" rowspan="2" style="border-right: 1px solid;border-top: 1px solid;"><?php echo"   Year   ";?></th>
	       <th align="center" rowspan="2" style="border-right: 1px solid;border-top: 1px solid;">Billing sales</th>
	       <th align="center" rowspan="2" style="border-right: 1px solid;border-top: 1px solid;">No. of Emp.</th>
	       <th align="center" colspan="3" style="border-right: 1px solid;border-top: 1px solid;"><?php echo $companyname1."  "; ?>PMT</th>
         <?php
         if($branch!=1)
         {
         ?>
         <th align="center" rowspan="2" style="border-right: 1px solid;border-top: 1px solid;">No. of Emp.</th>
         <th align="center" colspan="3" style="border-right: 1px solid;border-top: 1px solid;"><?php echo $companyname1."  "; ?>TMP</th>
         <th align="center" colspan="3" style="border-right: 1px solid;border-top: 1px solid;">Grand Total</th>
         <?php
         } 
         ?>
     </tr>
     <tr>
         <th align="center" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;border-top: 1px solid;">No.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Basic Sal.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">O.T.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Total</th>
         <?php
         if($branch!=1)
         {
         ?>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Basic Sal.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">O.T.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Total</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Basic Sal.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">O.T.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Total</th>
         <?php 
         }
         ?>
     </tr>
     <tr>
         <th align="center" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;border-top: 1px solid;">S.</th>
         <th align="center" rowspan="2" style="border-right: 1px solid;border-top: 1px solid;"><?php echo"   Month   ";?></th>
         <th align="center" rowspan="2" style="border-right: 1px solid;border-top: 1px solid;">Billing sales</th>
         <th align="center" rowspan="2" style="border-right: 1px solid;border-top: 1px solid;">No. of Emp.</th>
         <th align="center" colspan="3" style="border-right: 1px solid;border-top: 1px solid;"><?php echo $companyname1."  "; ?>PMT</th>
         <?php
         if($branch!=1)
         {
         ?>
         <th align="center" rowspan="2" style="border-right: 1px solid;border-top: 1px solid;">No. of Emp.</th>
         <th align="center" colspan="3" style="border-right: 1px solid;border-top: 1px solid;"><?php echo $companyname1."  "; ?>TMP</th>
         <th align="center" colspan="3" style="border-right: 1px solid;border-top: 1px solid;">Grand Total</th>
         <?php 
         }
         ?>
     </tr>
     <tr>
         <th align="center" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;border-top: 1px solid;">No.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Basic Sal.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">O.T.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Total</th>
         <?php
         if($branch!=1)
         {
         ?>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Basic Sal.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">O.T.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Total</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Basic Sal.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">O.T.</th>
         <th align="center" style="border-right: 1px solid;border-top: 1px solid;">Total</th>
         <?php 
         }
         ?>
     </tr>
     </thead>
     <tbody>
     <?php
        $date = $year.'-04-01';
        $end_date = $fnyear.'-03-31';
        $sno=0;
        while (strtotime($date) <= strtotime($end_date)) 
        {
            $sno++;
            $dfdate=date("M-Y", strtotime($date));
            $dfmonthyear=date("m/Y", strtotime($date));
            $dfmonth=date("m",strtotime($date));
            $dfyear=date("Y",strtotime($date));
            /// PMT employees calculation 
            //echo("SELECT COUNT(id) as employeecnt,SUM(Basic+da) AS basicamt,SUM(OTAmount) AS otamt FROM $dbpmt.db_monthlywage WHERE month1='$dfmonthyear' $str;");
            $employeesql=mysql_query("SELECT COUNT(id) as employeecnt,SUM(GrossAmt) AS grossamt,SUM(OTAmount) AS otamt FROM $dbpmt.db_monthlywage WHERE month1='$dfmonthyear' $str;");
            $employeesqlcheck=mysql_num_rows($employeesql);
            if($employeesqlcheck>0)
            {
                $employeesqlrow=mysql_fetch_array($employeesql);
                $employeecntpmt=$employeesqlrow['employeecnt'];
                //$basicamtpmt=$employeesqlrow['basicamt'];
                $otamtpmt=$employeesqlrow['otamt'];
                $totalamtpmt=$employeesqlrow['grossamt'];
                $basicamtpmt=$totalamtpmt-$otamtpmt;
            }
            else
            {
                $employeecntpmt='';
                $basicamtpmt='';
                $otamtpmt='';
                $totalamtpmt='';
            }
            /// PMT employees calculation end

            /// TMP employees calculation 
            $employeesql1=mysql_query("SELECT COUNT(id) as employeecnt,SUM(GrossAmt) AS grossamt,SUM(OTAmount) AS otamt FROM $dbtmp.db_monthlywage WHERE month1='$dfmonthyear' $str;");
            if($employeesqlcheck1=mysql_num_rows($employeesql1)>0)
            {
                $employeesqlrow1=mysql_fetch_array($employeesql1);
                $employeecnttmp=$employeesqlrow1['employeecnt'];
                //$basicamttmp=$employeesqlrow1['basicamt'];
                $otamttmp=$employeesqlrow1['otamt'];
                $totalamttmp=$employeesqlrow1['grossamt'];
                $basicamttmp=$totalamttmp-$otamttmp;
            }
            else
            {
                $employeecnttmp='';
                $basicamttmp='';
                $otamttmp='';
                $totalamttmp='';
            }
            /// TMP employees calculation end
            $totalempcnt=$employeecntpmt+$employeecnttmp;
            $totalbasicamt=$basicamtpmt+$basicamttmp;
            $totalotamt=$otamtpmt+$otamttmp;
            $totalbasicotamt=$totalbasicamt+$totalotamt;
            ?>
            <tr>
                <td style="text-align: right;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;"><?php echo $sno;?></td>
                <td style="text-align: center;border-right: 1px solid; border-top: 1px solid;"><?php echo $dfdate;?></td>
                <td style="text-align: left;border-right: 1px solid; border-top: 1px solid;"><?php echo "";?></td>
                <td style="text-align: right;border-right: 1px solid; border-top: 1px solid;"><?php echo $employeecntpmt;?></td>
                <td style="text-align: right;border-right: 1px solid; border-top: 1px solid;"><?php echo formatInIndianStyle($basicamtpmt);?></td>
                <td style="text-align: right;border-right: 1px solid; border-top: 1px solid;"><?php echo formatInIndianStyle($otamtpmt);?></td>
                <td style="text-align: right;border-right: 1px solid; border-top: 1px solid;"><b><?php echo formatInIndianStyle($totalamtpmt);?></b></td>
                <?php
                if($branch!=1)
                {
                ?>
                <td style="text-align: left;border-right: 1px solid; border-top: 1px solid;"><?php echo $employeecnttmp;?></td>
                <td style="text-align: right;border-right: 1px solid; border-top: 1px solid;"><?php echo formatInIndianStyle($basicamttmp);?></td>
                <td style="text-align: right;border-right: 1px solid; border-top: 1px solid;"><?php echo formatInIndianStyle($otamttmp);?></td>
                <td style="text-align: right;border-right: 1px solid; border-top: 1px solid;"><b><?php echo formatInIndianStyle($totalamttmp);?></b></td>
                <td style="text-align: right;border-right: 1px solid; border-top: 1px solid;"><b><?php echo formatInIndianStyle($totalbasicamt);?></b></td>
                <td style="text-align: right;border-right: 1px solid; border-top: 1px solid;"><b><?php echo formatInIndianStyle($totalotamt);?></b></td>
                <td style="text-align: right;border-right: 1px solid; border-top: 1px solid;"><b><?php echo formatInIndianStyle($totalbasicotamt);?></b></td>
                <?php 
                }
                ?>
            </tr>
            <?php
            $gtbasicamtpmt+=$basicamtpmt;
            $gtotamtpmt+=$otamtpmt;
            $gtbasicamttmp+=$basicamttmp;
            $gtotamttmp+=$otamttmp;
            $date = date ("Y-m-d", strtotime("+1 month", strtotime($date)));
        }
        $gttotalamtpmt=$gtbasicamtpmt+$gtotamtpmt;
        $gttotalamttmp=$gtbasicamttmp+$gtotamttmp;
        $gttotalbasicamt=$gtbasicamtpmt+$gtbasicamttmp;
        $gttotalotamt=$gtotamtpmt+$gtotamttmp;
        $gttotalbasicotamt=$gttotalbasicamt+$gttotalotamt;
     ?>
     </tbody>
     <!-- <tfoot> -->
        <tr>
         <td colspan="4" style="text-align: right;border-left: 1px solid;border-right: 1px solid; border-top: 1px solid;border-bottom: 1px solid;"><b>GRAND TOTAL</b></td>
         <td align="right" style="border-top: 1px solid;border-right: 1px solid;border-bottom: 1px solid;"><?echo formatInIndianStyle($gtbasicamtpmt);?></td>
         <td align="right" style="border-top: 1px solid;border-right: 1px solid;border-bottom: 1px solid;"><?echo formatInIndianStyle($gtotamtpmt);?></td>
         <td align="right" style="border-top: 1px solid;border-right: 1px solid;border-bottom: 1px solid;"><b><?echo formatInIndianStyle($gttotalamtpmt);?></b></td>
         <?php 
         if($branch!=1)
         {
         ?>
         <td align="right" style="border-top: 1px solid;border-right: 1px solid;border-bottom: 1px solid;"><?echo "";?></td>
         <td align="right" style="border-top: 1px solid;border-right: 1px solid;border-bottom: 1px solid;"><?echo formatInIndianStyle($gtbasicamttmp);?></td>
         <td align="right" style="border-top: 1px solid;border-right: 1px solid;border-bottom: 1px solid;"><?echo formatInIndianStyle($gtotamttmp);?></td>
         <td align="right" style="border-top: 1px solid;border-right: 1px solid;border-bottom: 1px solid;"><b><?echo formatInIndianStyle($gttotalamttmp);?></b></td>
         <td align="right" style="border-top: 1px solid;border-right: 1px solid;border-bottom: 1px solid;"><b><?echo formatInIndianStyle($gttotalbasicamt);?></b></td>
         <td align="right" style="border-top: 1px solid;border-right: 1px solid;border-bottom: 1px solid;"><b><?echo formatInIndianStyle($gttotalotamt);?></b></td>
         <td align="right" style="border-top: 1px solid;border-right: 1px solid;border-bottom: 1px solid;"><b><?echo formatInIndianStyle($gttotalbasicotamt);?></b></td>
         <?php 
         }
         ?>
        </tr>
     <!-- </tfoot> -->
    </table>

<?php
}
?>