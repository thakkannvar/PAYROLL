<?php
     $oper=$_REQUEST['oper'];
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
        $user = $_SESSION["status"];
        $dtyear=date("Y");

      function age($day, $month, $year)
      {
       $year2  = date("Y") - $year;
       $year_diff=$year2-$dtyear;
       return $year_diff;
      }

      $yr1=$_SESSION['YEAR'];  //2015

      $yr2=$yr1-1;
      $yr4="01-10-".$yr2;
      $yr3="30-09-".$yr1;
      $yr2=$yr2."-10-01";
      $yr1=$yr1."-09-30";


?>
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
  <style type="text/css">
    .pagebreak {page-break-after: always;}
  </style>

<?
     include('paging.php');
     include('dbconnection.php');
     $flag=$_REQUEST['flag'];
     $branchname=$_REQUEST['branchname'];
     if($flag == 0)
     {
?>
<div>
<a id="dlink" style="display:none;"></a>
    <input type="button" onclick="tableToExcel('alltable','name', 'edligrauity.xls')" value="Export to Excel" >
</div> 
<div class="single_record">
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0" id="alltable">
     <thead>
     <tr><th colspan="12" align="center"><? echo $company_name;?></th></tr>
<?
     $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
     $row2=mysql_fetch_array($sql2);
     $address = $row2['address'];
?>
     <tr><td colspan="12" align="center"><? echo $address;?></td></tr>
     <tr><td colspan="3" align="left">Branch : <?echo $branchname;?></td><td align="left" colspan="7">Employee's Gratuity EDLI statement from : <?echo $yr4;?> To : <?echo $yr3;?></td></tr>
<tr><td colspan="12" style="border-top: 1px dotted;"></td></tr>
     </thead>
     <tbody>
     <tr>
     <td width="65px;" style='font-weight: bold'>SI No.</td>
     <td width="100px;" style='font-weight: bold'>G.Gratuity Policy No.</td>
     <td width="100px;" style='font-weight: bold'>lic_id.</td>
     <td width="155px;" style='font-weight: bold'>Name of Employee Address</td>
     <td width="76px;" style='font-weight: bold'>Present Salary</td>
     <td width="76px;" style='font-weight: bold'>Emp id</td>
     <td width="100px;" style='font-weight: bold'>Date of Birth</td>
     <td width="100px;" style='font-weight: bold'>Date of Join</td>
     <td width="100px;" style='font-weight: bold'>Date of Retirement</td>

     <!-- <td width="100px;" style='font-weight: bold'>Father/Husband Name</td> -->
     <td width="100px;" style='font-weight: bold'>Designation</td>


     <td width="42px;" style='font-weight: bold'>Age</td>
     <td width="65px;" style='font-weight: bold'>Remarks</td>

     </tr>
<tr><td colspan="12" style="border-top: 1px dotted;"></td></tr>
<?

$i=1;
//echo"select * from db_employeemaster where BranchName='$branchname' and status='PMT' and CompanyName='$company_name' and ((leftdate between '$yr2' and '$yr1')  OR leftdate='0000-00-00' OR leftdate IS NULL) order by gno";
$sql1=mysql_query("select * from db_employeemaster where BranchName='$branchname' and Status='$user'  and CompanyName='$company_name' and ((leftdate between '$yr2' and '$yr1')  OR leftdate='0000-00-00' OR leftdate IS NULL) ORDER BY SUBSTRING(Employee_Gratuityno,LENGTH(Employee_Gratuityno)-2,LENGTH(Employee_Gratuityno))");
while($row1=mysql_fetch_array($sql1))
{
    $Employee_Gratuityno=$row1['Employee_Gratuityno'];
    $Name=$row1['Name'];
    $gno=$row1['GNO'];
    $Father_Husband_Name=$row1['Father_Husband_Name'];
    $Designation=$row1['Designation'];
    $JoinDate=$row1['JoinDate'];
    $BirthDate=$row1['BirthDate'];
    $remarks=$row1['edliremark'];
    $empid=$row1['id'];

    //AGE CALCULATE
     $D=date('d',strtotime($BirthDate));
     $M=date('m',strtotime($BirthDate));
     $Y=date('Y',strtotime($BirthDate));
     $age=age($D,$M,$Y);

    $JoinDate=date('d/m/Y',strtotime($JoinDate));
    $BirthDate=date('d/m/Y',strtotime($BirthDate));
    $Basic=$row1['Basic'];
    $DA=$row1['DA'];
    $salary= $Basic + $DA;

    $leftdt=date('d/m/Y',strtotime($row1['LeftDate']));


    if($leftdt=='01/01/1970')
    {
      $leftdt=0;
    }


 ?>
<tr>
<td><?echo $i;?></td>
    <td><?echo $Employee_Gratuityno;?></td>
    <td><?echo $gno;?></td>
    <td><?echo $Name;?></td>
     <td><?echo $salary;?></td>
     <td><?echo $empid;?></td>
     <td><?echo $BirthDate;?></td>
     <td><?echo $JoinDate;?></td>
    <td><?echo $leftdt;?></td>
    <!-- <td><?echo $Father_Husband_Name;?></td> -->
    <td><?echo $Designation;?></td>
    <td><?echo $age;?></td>
    <td><?echo $remarks;?></td>
</tr>
<tr><td colspan="12" style="border-top: 1px dotted;"></td></tr>
 <?
 $i++;
 $totsal=$totsal+$salary;
}
?>
<tr>
    <td colspan="5">Total</td>
    <td ><?echo $totsal;?></td>
</tr>
<tr><td colspan="12" style="border-top: 1px dotted;"></td></tr>
</tbody>
</table>
</div>

 <?
 }
 else if($flag == 1)//for all branches
 {
?> <div class="single_record">
     <table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">

<?
     $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
     $row2=mysql_fetch_array($sql2);
     $address = $row2['address'];

     $sql3=mysql_query("select * from db_branchmaster where companyname='$company_name'");
     //$flg=0;
     while($row3=mysql_fetch_array($sql3))
     {
     $BranchName = $row3['Name'];
     }
     if($flg==1)
     {
      ?>
      <br class="pagebreak" />
      <?
     }
?>
     <thead>
     <tr><th colspan="12" align="center"><? echo $company_name;?></th></tr>
     <tr><td colspan="12" align="center"><? echo $address;?></td></tr>
     <tr>
       <!--<td colspan="3" align="left">Branch : <?echo $BranchName;?></td>  -->
       <td colspan="3" align="left">&nbsp;&nbsp;</td>
       <td align="left" colspan="7">Employee's Gratuity EDLI statement from : <?echo $yr4;?> To: <?echo $yr3;?></td>
     </tr>
<tr><td colspan="12" style="border-top: 1px dotted;"></td></tr>
     </thead>
     <tbody>
     <tr>
      <td width="65px;" style='font-weight: bold'>SI No.</td>
     <td width="100px;" style='font-weight: bold'>G.Gratuity Policy No.</td>
     <td width="100px;" style='font-weight: bold'>lic_id.</td>
     <td width="155px;" style='font-weight: bold'>Name of Employee Address</td>
     <td width="76px;" style='font-weight: bold'>Present Salary</td>
     <td width="76px;" style='font-weight: bold'>Emp id</td>
     <td width="100px;" style='font-weight: bold'>Date of Birth</td>
     <td width="100px;" style='font-weight: bold'>Date of Join</td>
     <td width="100px;" style='font-weight: bold'>Date of Retirement</td>

     <!-- <td width="100px;" style='font-weight: bold'>Father/Husband Name</td> -->
     <td width="100px;" style='font-weight: bold'>Designation</td>


     <td width="42px;" style='font-weight: bold'>Age</td>
     <td width="65px;" style='font-weight: bold'>Remarks</td>
     </tr>
<tr><td colspan="12" style="border-top: 1px dotted;"></td></tr>
<?
$i=1;
//echo "select * from db_employeemaster where CompanyName='$company_name' and status<>'TMP' and ((leftdate between '$yr2' and '$yr1')  OR leftdate='0000-00-00' OR leftdate IS NULL)";
//select * from db_employeemaster where BranchName='$branchname' and Status='$user'  and CompanyName='$company_name' and ((leftdate between '$yr2' and '$yr1')  OR leftdate='0000-00-00' OR leftdate IS NULL) order by gno
$sql1=mysql_query("select * from db_employeemaster where CompanyName='$company_name'  and ((leftdate between '$yr2' and '$yr1')  OR leftdate='0000-00-00' OR leftdate IS NULL) ORDER BY SUBSTRING(Employee_Gratuityno,LENGTH(Employee_Gratuityno)-2,LENGTH(Employee_Gratuityno))");
while($row1=mysql_fetch_array($sql1))
{
    $Employee_Gratuityno=$row1['Employee_Gratuityno'];
    $Name=$row1['Name'];
    $gno=$row1['GNO'];
    $Father_Husband_Name=$row1['Father_Husband_Name'];
    $Designation=$row1['Designation'];
    $JoinDate=$row1['JoinDate'];
    $BirthDate=$row1['BirthDate'];
    $remarks=$row1['edliremark'];
    $empid=$row1['id'];

     //AGE CALCULATE
     $D=date('d',strtotime($BirthDate));
     $M=date('m',strtotime($BirthDate));
     $Y=date('Y',strtotime($BirthDate));

     $age=age($D,$M,$Y);

    $JoinDate=date('d/m/Y',strtotime($JoinDate));
    $BirthDate=date('d/m/Y',strtotime($BirthDate));

    $Basic=$row1['Basic'];
    $DA=$row1['DA'];
    $leftdt=date('d/m/Y',strtotime($row1['LeftDate']));
    $salary= $Basic + $DA;

    if($leftdt=='01/01/1970')
    {
      $leftdt=0;
    }


 ?>
    <tr>
    <td><?echo $i;?></td>
    <td><?echo $Employee_Gratuityno;?></td>
    <td><?echo $gno;?></td>
    <td><?echo $Name;?></td>
     <td><?echo $salary;?></td>
     <td><?echo $empid;?></td>
     <td><?echo $BirthDate;?></td>
     <td><?echo $JoinDate;?></td>
    <td><?echo $leftdt;?></td>
    <!-- <td><?echo $Father_Husband_Name;?></td> -->
    <td><?echo $Designation;?></td>
    <td><?echo $age;?></td>
    <td><?echo $remarks;?></td>

    </tr>
<tr><td colspan="12" style="border-top: 1px dotted;"></td></tr>
 <?
 $totsal=$totsal+$salary;
 $i++;
}
 ?>
<tr>
    <td colspan="5">Total</td>
    <td ><?echo $totsal;?></td>
</tr>
<tr><td colspan="12" style="border-top: 1px dotted;"></td></tr>
 <?
 $flg=1;
//end of branchname
?>
</tbody>
</table>
</div>

 <?
 }
 ?>