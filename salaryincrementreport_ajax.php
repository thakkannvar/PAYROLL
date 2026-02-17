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

        $checkbit=$_REQUEST['checkbit'];
        if($checkbit=='desgnwise')
        {
          $orderbit='order by a.Designation';
          $orderbit1='Designation';
        }
        else if($checkbit=='categwise')
        {
          $orderbit='order by b.Category';
          $orderbit1='Category';
        }
        else if($checkbit=='grpwise')
        {
          $orderbit='order by b.Group1';
          $orderbit1='Group1';
        }
        else if($checkbit=='yrwise')
        {
          $orderbit='order by YEAR(a.modifydate)';
          $orderbit1='YEAR';
        }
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
      <tr>
        <th colspan="7" align="center" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;"><?php echo $company_name; ?></th>
      </tr>
      <tr>
        <th colspan="7" align="center" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;"><?php echo"Salary Increment History for branch: ".$branch; ?></th>
      </tr>
      <tr>
        <th align="center" style="border-left: 1px solid;border-top: 1px solid;">Sl. No.</th>
        <th align="center" style="border-left: 1px solid;border-top: 1px solid;">Employee Id</th>
        <th align="center" style="border-left: 1px solid;border-top: 1px solid;">Name</th>
        <th align="center" style="border-left: 1px solid;border-top: 1px solid;">Designation</th>
        <th align="center" style="border-left: 1px solid;border-top: 1px solid;">Present Salary</th>
        <th align="center" style="border-left: 1px solid;border-top: 1px solid;">Increment amount</th>
        <th align="center" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;">Changed date</th>
      </tr>
     </thead>
     <tbody>
     <?php
     $i=0;
    // echo("SELECT DISTINCT(emp_id),a.Name,a.Designation,a.modifydate,b.Group1,b.Category from db_empsalary_log a, db_employeemaster b where a.emp_id=b.id and a.CompanyName='$company_name' and a.BranchName='$branch' $orderbit;");
     $sqlcheck=mysql_query("SELECT  DISTINCT(emp_id),a.Name,a.Designation,a.modifydate,b.Group1,b.Category,a.totalincrement from db_empsalary_log a, db_employeemaster b where a.emp_id=b.id and a.CompanyName='$company_name' and a.BranchName='$branch' $orderbit;");
     while($sqlcheckrow=mysql_fetch_array($sqlcheck))
     {
       $i++;
       $empid=$sqlcheckrow['emp_id'];
       $empgroup=$sqlcheckrow['Group1'];
       $empcategory=$sqlcheckrow['Category'];
       $name=$sqlcheckrow['Name'];
       $designation=$sqlcheckrow['Designation'];
       $increment=$sqlcheckrow['totalincrement'];
       $modifydate1=$sqlcheckrow['modifydate'];
       $modifydate=date('d-M-Y',strtotime($modifydate1));
       $modifyyear=date('Y',strtotime($modifydate1));

       $sqlpresentsalary=mysql_query("Select (Basic+DA+Other_Allowance) as presentsalary from db_empsalary_log where CompanyName='$company_name' and emp_id='$empid' order by modifydate desc limit 1");
       // $sqlpresentsalary=mysql_query("SELECT (a.Basic+a.DA) AS presentsalary,b.Group1,b.Category FROM db_empsalary_log a, db_employeemaster b WHERE a.emp_id=b.id AND a.emp_id='$empid' ORDER BY a.modifydate DESC LIMIT 1");
       $sqlpresentsalaryrow=mysql_fetch_array($sqlpresentsalary);
       $presentsalary=$sqlpresentsalaryrow['presentsalary'];
        if($prevdesignation!=$designation && $orderbit1=='Designation')
        {
     ?>
        <tr>
            <td colspan="7" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;"><b><?php echo $designation; ?></b></td>
        </tr>
     <?php
        }
        else if($prevmodifyyear!=$modifyyear && $orderbit1=='YEAR')
        {
          ?>
        <tr>
            <td colspan="7" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;"><b><?php echo $modifyyear; ?></b></td>
        </tr>
     <?php
        }
        else if($prevempgroup!=$empgroup && $orderbit1=='Group1')
        {
          ?>
        <tr>
            <td colspan="7" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;"><b><?php echo $empgroup; ?></b></td>
        </tr>
     <?php
        }
        else if($prevempcategory!=$empcategory && $orderbit1=='Category')
        {
          ?>
        <tr>
            <td colspan="7" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;"><b><?php echo $empcategory; ?></b></td>
        </tr>
     <?php
        }
     ?>
        <tr>
            <td align="center" style="border-left: 1px solid;border-top: 1px solid;"><?php echo $i; ?></td>
            <td align="center" style="border-left: 1px solid;border-top: 1px solid;"><a href="view_present_salary_report.php?empid=<?php echo $empid; ?>&modifydate=<?php echo $modifydate; ?>"><?php echo $empid; ?></a></td>
            <td align="left" style="border-left: 1px solid;border-top: 1px solid;"><?php echo $name; ?></td>
            <td align="left" style="border-left: 1px solid;border-top: 1px solid;"><?php echo $designation; ?></td>
            <td align="right" style="border-left: 1px solid;border-top: 1px solid;"><?php echo $presentsalary; ?></td>
            <td align="right" style="border-left: 1px solid;border-top: 1px solid;"><?php echo $increment; ?></td>
            <td align="center" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;"><?php echo $modifydate; ?></td>
        </tr>
     <?php
          $prevdesignation=$designation;
          $prevmodifyyear=$modifyyear;
          $prevempgroup=$empgroup;
          $prevempcategory=$empcategory;
     }
     ?>
     <tr>
         <td colspan="7" style="border-left: 1px solid;border-right: 1px solid;border-top: 1px solid;"></td>
     </tr>
     </tbody>
    </table>
<?php
}
?>