<?php
  if(!isset($_SESSION))
    {
        session_start();
                //ob_start();
      }
        $company_name=$_SESSION['COMPANY_NAME'];
     include('dbconnection.php');
     $oper=$_REQUEST['oper'];
     $month=$_SESSION['MONTH'];
      $year=$_SESSION['YEAR'];
      $user = $_SESSION["status"];
//*****CODE FOR DROPDOWN****

    

if($oper=='branchdropdown')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select distinct(Name) from payroll$year.db_branchmaster WHERE Name LIKE '$q%' and CompanyName='$company_name'");
          while($r=mysql_fetch_array($query))
          {
            $head=$r['Name'];
            echo"$head|$head\n";
          }
}
if($oper=='employees')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from payroll$year.db_employeemaster WHERE Name LIKE '$q%' and CompanyName='$company_name' and empleft<>'1' and Status='$user' order by Name ");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['id'];
            $head=$r['Name'];
            echo"$id - $head\n";
          }
}
//*****END OF DROPDOWN CODE****

//***VIEW BUTTON FUNCTION FROM incomeform.php
if($oper=='reports')
{      //echo "<br> dddd".$month;
      ?>
      <style>
           .header {
             text-align: right;
           }
           .result{
             text-align: left;
             font-weight: bold;
           }
           .myclass{
             text-align: right;
             border-right: 1px dotted #333;
             height: 23px;
           }
           .myclass1
           {
             page-break-after: always;
           }
           *{
             font-family: Verdana;
             font-size: 12px;
           }

      </style>
      <?php

        $cdate=$_REQUEST['cdate'];

      //$cdate=date('d/Y',strtotime($cdate));
      echo $cdate."<br><br>";
      if($month=="April" || $month=="May" || $month=="June" || $month=="July" || $month=="August" || $month=="September" || $month=="October" || $month=="November" || $month=="December")
      {
           reportfromto($cdate,12,$year,01,03,$year+1);
      }
      if($month=="January" || $month=="February" || $month=="March")
      {
           reportfromto($cdate,03,$year,04,12,$year-1);
      }

} //end of if($oper=='reports')

?>

<?php
//Code for Report Grand Total
function TotalOfTheReport($TotalMonthlyWage,$TotalAdd_Arrears,$totalAdd_al_Allowances,$TotalOTAmount,$TotalNetAmt,$Totalpf,$Totalesi,$TotalProfTax,$TotalDed_LIC,$TotalDed_Advance,$TotalDed_Other,$TotalDed_TDS,$TotalTotalDeductions,$TotalNetAmtPaid)
  {
     ?>
     <!-- Grand Total -->
     <tr>
     <td  class="header" style="border-top: 1px solid #333;border-bottom: 1px solid #333;border-left: 1px dotted #333;border-right: 1px dotted #333;"><b>GRAND TOTAL</b></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalMonthlyWage,2);?></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalAdd_Arrears,2);?></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($totalAdd_al_Allowances,2);?></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalOTAmount,2);?></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalNetAmt,2);?></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($Totalpf,2);?></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($Totalesi,2);?></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalProfTax,2);?></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalDed_LIC,2);?></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalDed_Advance,2);?></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalDed_Other,2);?></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalDed_TDS,2);?></td>
     <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalTotalDeductions,2);?></td>
     <td style="text-align: right;font-weight: bold;border-top: 1px solid #333;border-bottom: 1px solid #333;border-right: 1px dotted #333;"><?php echo number_format($TotalNetAmtPaid,2);?></td>
     </tr>

     </table>
      </div>
     <div class="myclass1"></div>
     <?php

   }

function reportfromto($frm1,$to1,$yr1,$frm2,$to2,$yr2)
{



      $summary=$_REQUEST['summary'];

      $indivisual=$_REQUEST['indivisual'];
      if($indivisual!='')
      {
        $str=" id='$indivisual' ";
      }

      $branch_name=$_REQUEST['branch_name'];
      if($branch_name!='')
      {
        // $str=$str." BranchName='$branch_name' ";

        $str2=" and y.BranchName='$branch_name' ";
      }
      $branch_all=$_REQUEST['branch_all'];
      $status=$_REQUEST['status'];

      if($status!='' && $branch_name!='')
      {
        $str=$str." and Status='$user'";


      }
      else if($status!='')
      {
        $str=$str."Status='$user'";

      }

      $cdate=$_REQUEST['cdate'];
      $data=explode("/",$cdate);
      $newdate1=$data[1]."-".$data[0]."-01";
      $newdate=date('Y-m-d',strtotime($newdate1));
      //$status_all=$_REQUEST['status_all'];

      //$status_all=$user;

      //for address of company
      //echo "select * from payroll$yr1.db_companymaster where companyname='$company_name'";
      $sql2=mysql_query("select * from db_companymaster where companyname='".$_SESSION['COMPANY_NAME']."'");
      $row2=mysql_fetch_array($sql2);
      $address=$row2['address'];
      //****
      mysql_query("UPDATE db_employeemaster SET leftdate=NULL WHERE leftdate='0000-00-00' and Status='$user' ");
      //echo "select * from payroll$yr1.db_employeemaster where $str<br/>";
      if($branch_all==true)
      {  //echo "select * from db_employeemaster where ((leftdate>='$yr1-04-01' and leftdate<='$yr2-03-31') OR leftdate is NULL) and companyname='".$_SESSION['COMPANY_NAME']."' and Status='".$_SESSION['status']."'  ";
        $sql1=mysql_query("select * from db_employeemaster where  LeftDate is NULL and companyname='".$_SESSION['COMPANY_NAME']."' and Status='".$_SESSION['status']."' ");
      }
      else if($branch_all!=true)
      {  /*echo "select * from db_employeemaster where ((leftdate>='$yr1-04-01' and leftdate<='$yr2-03-31') OR leftdate is NULL) and companyname='".$_SESSION['COMPANY_NAME']."' and $str";*/
        $sql1=mysql_query("select * from db_employeemaster where (LeftDate is NULL OR LeftDate='0000-00-00' or LeftDate >= '$newdate') and companyname='".$_SESSION['COMPANY_NAME']."' AND Status='PMT'  $str order by id");

       // echo "select * from db_employeemaster where (LeftDate is NULL OR LeftDate='0000-00-00' or LeftDate >= '$newdate') and companyname='".$_SESSION['COMPANY_NAME']."' and Status='PMT'  $str order by id";

       
      }
        if($summary==true && $indivisual=='')
  {

      ?>

      <script type="text/javascript">
var tableToExcel = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--><meta http-equiv="content-type" content="text/plain; charset=UTF-8"/></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
    window.location.href = uri + base64(format(template, ctx))
  }
})()
</script>
       <div>

        <button id="btnExport" onclick="tableToExcel('table','table')">Export HTML Table</button>
       <table width=1380px align='center' cellpadding=0px border=0 cellspacing=0 style='empty-cells:show;' id="table">

          <thead>
             <tr><td colspan=15 align='center' style="font-size: 14px;">SALARY DETAILS FOR THE YEAR: <?php echo $yr2;?> - <?php echo $yr1;?></td></tr>
               <tr>
            <td colspan="2" class='header'>Name of the Establishment: &nbsp;</td>


            <td colspan='8'><b><?php echo $_SESSION['COMPANY_NAME'];?> </b> </td>

            <td colspan="5">Report Date: <?php echo date("d-M-Y"); ?></td>
            <!--<td colspan=""> <b></b></td>
            <td colspan="5"></td>-->
        </tr>
        <tr>
            <!--<td colspan="3">&nbsp;&nbsp;</td> -->
            <td>&nbsp;&nbsp;</td>
            <td>&nbsp;&nbsp;</td>
            <td  colspan="15"><?php echo  $address;?></td>
        </tr>
          <tr>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;border-left: 1px dotted #333;font-weight: bold;">Employee ID</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;" widht="50px;">Employee Name</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Basic + D.A. Salry</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Add Arrears</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Add all Allowances</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Add OT Amount</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Total Amount</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less P.F. Amt</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less E.S.I. Amt</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less P.T. Amt</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less LIC Amt</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less Advance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less Other ded</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less TDS ded</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Total Deduction</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Net Amount Paid</td>
        </tr>
        </thead>
          <tbody>
       <?php
       }
               if($summary==true && $indivisual!='')
  {

      ?>

       <div>
       <table width=1380px align='center' cellpadding=0px border=0 cellspacing=0 style='empty-cells:show;'>
          <thead>
             <tr><td colspan=15 align='center' style="font-size: 14px;"><b>SALARY DETAILS FOR THE YEAR: <?php echo $yr2;?> - <?php echo $yr1;?></b></td></tr>
              <tr>
            <td colspan="2" class='header'>Name of the Establishment: &nbsp;</td>


            <td colspan='8'><b><?php echo $_SESSION['COMPANY_NAME'];?> </b> </td>

            <td colspan="5">Report Date: <?php echo date("d-M-Y"); ?></td>
            <!--<td colspan=""> <b></b></td>
            <td colspan="5"></td>-->
        </tr>
        <tr>
            <!--<td colspan="3">&nbsp;&nbsp;</td> -->
            <td>&nbsp;&nbsp;</td>
            <td>&nbsp;&nbsp;</td>
            <td  colspan="15"><?php echo  $address;?></td>
        </tr>
          <tr>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;border-left: 1px dotted #333;font-weight: bold;">Employee ID</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;" widht="50px;">Employee Name</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Basic + D.A. Salry</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Add Arrears</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Add all Allowances</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Add OT Amount</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Total Amount</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less P.F. Amt</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less E.S.I. Amt</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less P.T. Amt</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less LIC Amt</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less Advance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less Other ded</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less TDS ded</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Total Deduction</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Net Amount Paid</td>
        </tr>
        </thead>
          <tbody>
       <?php
       }

      while($res1=mysql_fetch_array($sql1))
      {
      //$res1=mysql_fetch_array($sql1);
         $id=$res1['id'];
         if($id!='')
         {
           $indivisual=$id;
         }
         $emp_name=$res1['Name'];
         $BirthDate=$res1['BirthDate'];
         $BirthDate=date("d-M-Y",strtotime($BirthDate));
         $Designation=$res1['Designation'];
         $Department=$res1['TimeSheet'];
         $JoinDate=$res1['JoinDate'];
         $JoinDate=date("d-M-Y",strtotime($JoinDate));
         $BranchName=$res1['BranchName'];
         $LeftDate=$res1['LeftDate'];
         $Qualification=$res1['Qualification'];
         //Salary?
         $NomineeName=$res1['NomineeName'];
         $Nominee_BirthDate=$res1['Nominee_BirthDate'];
         $Nominee_BirthDate=date("d-M-Y",strtotime($Nominee_BirthDate));
         $Nominee_Relation=$res1['Nominee_Relation'];
         $Father_Husband_Name=$res1['Father_Husband_Name'];
         $Basic=$res1['Basic'];
         $DA=$res1['DA'];
  if($summary!=true)
 {
       ?>

      <div>
      <table width=1271px align='center' cellpadding=0px border=0 cellspacing=0 style='empty-cells:show;'>
      <thead>
        <tr><td colspan=15 align='center' style="font-size: 14px;"><b>SALARY DETAILS FOR THE YEAR: <?php echo $yr2;?> - <?php echo $yr1;?></b></td></tr>
        <tr>
            <td colspan="2" class='header'>Name of the Establishment: &nbsp;</td>


            <td colspan='8'><b><?php echo $_SESSION['COMPANY_NAME'];?> </b> </td>

            <td colspan="5">Report Date: <?php echo date("d-M-Y"); ?></td>
            <!--<td colspan=""> <b></b></td>
            <td colspan="5"></td>-->
        </tr>
        <tr>
            <!--<td colspan="3">&nbsp;&nbsp;</td> -->
            <td>&nbsp;&nbsp;</td>
            <td>&nbsp;&nbsp;</td>
            <td  colspan="15"><?php echo  $address;?></td>
        </tr>
        <tr>
            <td class="header" colspan="2">Employees's I.D.N: &nbsp; </td><td colspan="3" class="result"><?php echo $indivisual;?></td>
            <td class="header" colspan="2">Date Of Joining: &nbsp;</td><td colspan="3" class="result"><?php echo $JoinDate;?></td>
            <td class="header" colspan="2">Name Of Nominee: &nbsp;</td><td colspan="3" class="result"><?php echo $NomineeName;?></td>
        </tr>
        <tr>
            <td class="header" colspan="2">Name of Employee: &nbsp;</td><td colspan="3" class="result"><?php echo $emp_name;?></td>
            <td class="header" colspan="2">Branch Name: &nbsp;</td><td colspan="3" class="result"><?php echo $BranchName;?></td>
            <td class="header" colspan="2">Nominee Birthdate: &nbsp;</td><td colspan="3" class="result"><?php echo $Nominee_BirthDate;?></td>
        </tr>
        <tr>
            <td class="header" colspan="2">Date of Birth: &nbsp;</td><td colspan="3" class="result"><?php echo $BirthDate;?></td>
            <td class="header" colspan="2">Date of Leaving: &nbsp;</td><td colspan="3" class="result"><?php echo $LeftDate;?></td>
            <td class="header" colspan="2">Relation with Nominee: &nbsp;</td><td colspan="3" class="result"><?php echo $Nominee_Relation;?></td>
        </tr>
        <tr>
            <td class="header" colspan="2">Designation: &nbsp;</td><td colspan="3" class="result"><?php echo $Designation;?></td>
            <td class="header" colspan="2">Edu. & Qualification: &nbsp;</td><td colspan="3" class="result"><?php echo $Qualification;?></td>
            <td class="header" colspan="2">Father / Husband Name: &nbsp;</td><td colspan="3" class="result"><?php echo $Father_Husband_Name;?></td>
        </tr>
        <tr>
            <td class="header" colspan="2" style="border-bottom: 1px solid #333;">Department: &nbsp;</td>
            <td colspan="3" class="result" style="border-bottom: 1px solid #333;"><?php echo $Department;?></td>
            <td class="header" colspan="2" style="border-bottom: 1px solid #333;">Present Salary: &nbsp;</td>
            <td colspan="8" class="result" style="border-bottom: 1px solid #333;">Basic Rs. <?php echo $Basic;?> + D.A. Rs. <?php echo $DA;?> = Rs. <?php echo intVal($Basic+$DA,2);?></td>
        </tr>
        <tr>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;border-left: 1px dotted #333;font-weight: bold;">Month & Year</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Basic + D.A. Salry</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Add Arrears</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Add all Allowances</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Add OT Amount</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Total Amount</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less P.F. Amt</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less E.S.I. Amt</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less P.T. Amt</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less LIC Amt</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less Advance</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less Other ded</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Less TDS ded</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Total Deduction</td>
            <td  style="border-bottom: 1px solid #333;border-right: 1px dotted #333;text-align: center;font-weight: bold;">Net Amount Paid</td>
        </tr>

      </thead>
      <tbody>

      <?php
      //$m=date('m',strtotime($frm1));
     // $Y=date('Y',strtotime($year));

     /*if($yr1<$yr2)
     {
        //echo "indside if()1 "."payroll$yr2";
          if(mysql_select_db("payroll$yr2"))
          {
           $sql2=mysql_query("select y.month1,y.MonthlyWage,y.Add_Arrears,y.Add_AttenAllowance,y.Add_ProdAllowance,y.Add_ConvAllowance,y.Add_SpAllowance,
                y.Add_TeaAllowance,y.Add_MedAllowance,y.Add_OtherAllowance,y.Ded_Advance,y.Ded_Other,y.Ded_LIC,y.pf,y.esi,y.ProfTax,
                y.TotalAdditions,y.TotalDeductions,y.OTAmount,y.OTAmount-y.LTDoubleAmt-y.LTSingleAmt,y.NetPayment,y.Ded_TDS from payroll$yr2.db_employeemaster x,payroll$yr2.db_monthlywage y
                where x.id=y.id and y.id='$indivisual' and (y.month1)>='01/$yr2' and (y.month1)<='03/$yr2' order by (y.month1)");
                  $rows2=mysql_num_rows($sql2);
          }
          else
          {
              $rows2=0;
              //echo "indside if()1 "."payroll$yr2";
          }
     }*/
    /* else
     {     //echo "indside else()1 ";
           if(mysql_select_db("payroll$yr2"))
          {*/
          $sql2=mysql_query("select y.month1,y.MonthlyWage,y.Add_Arrears,y.Add_AttenAllowance,y.Add_ProdAllowance,y.Add_ConvAllowance,y.Add_SpAllowance,
                y.Add_TeaAllowance,y.Add_MedAllowance,y.Add_OtherAllowance,y.Ded_Advance,y.Ded_Other,y.Ded_LIC,y.pf,y.esi,y.ProfTax,
                y.TotalAdditions,y.TotalDeductions,y.OTAmount,y.OTAmount-y.LTDoubleAmt-y.LTSingleAmt,y.NetPayment,y.Ded_TDS from payroll$yr2.db_employeemaster x,payroll$yr2.db_monthlywage y
                where x.id=y.id and y.id='$indivisual' and (y.month1)='$frm1' $str2  order by e.id");
                  $rows2=mysql_num_rows($sql2);
         /* }
          else
          {
                $rows2=0;
                echo "indside if()1 "."payroll$yr2";
          }
     }*/

     //echo $rows2."<br/>";
        $TotalMonthlyWage=0;
        $TotalAdd_Arrears=0;
        $totalAdd_al_Allowances=0;
        $TotalOTAmount=0;
        $TotalNetAmt=0;
        $Totalpf=0;
        $Totalesi=0;
        $TotalProfTax=0;
        $TotalDed_LIC=0;
        $TotalDed_Advance=0;
        $TotalDed_Other=0;
        $TotalDed_TDS=0;
        $TotalTotalDeductions=0;
        $TotalNetAmtPaid=0;
     if($rows2>=1)
     {
     while($res2=mysql_fetch_array($sql2))
     {
       $month=$res2['month1'];
       $MonthlyWage=$res2['MonthlyWage'];
       $Add_Arrears=$res2['Add_Arrears'];
       $Add_al_Allowances=$res2['Add_AttenAllowance']+$res2['Add_ProdAllowance']+$res2['Add_ConvAllowance']+$res2['Add_SpAllowance']+$res2['Add_MedAllowance']+$res2['Add_OtherAllowance']+$res2['Add_TeaAllowance'];
       $OTAmount=$res2['OTAmount'];
       $TotalAmount=$MonthlyWage+$Add_Arrears+$Add_al_Allowances+$OTAmount;
       $pf=$res2['pf'];
       $esi=$res2['esi'];
       $ProfTax=$res2['ProfTax'];
       $Ded_LIC=$res2['Ded_LIC'];
       $Ded_Advance=$res2['Ded_Advance'];
       $Ded_Other=$res2['Ded_Other'];
       $Ded_TDS=$res2['Ded_TDS'];
       $TotalDeductions=$res2['TotalDeductions'];
       $NetPayment=$res2['NetPayment'];
     ?>

            <tr>
              <td class='myclass' style="border-left: 1px dotted #333;"><?php echo $month;?></td>
              <td class='myclass'><?php echo number_format($MonthlyWage,2);?></td>
              <td class='myclass'><?php echo number_format($Add_Arrears,2);?></td>
              <td class='myclass'><?php echo number_format($Add_al_Allowances,2);?></td>
              <td class='myclass'><?php echo number_format($OTAmount,2);?></td>
              <td class='myclass'><?php echo number_format($TotalAmount,2);?></td>
              <td class='myclass'><?php echo number_format($pf,2);?></td>
              <td class='myclass'><?php echo number_format($esi,2);?></td>
              <td class='myclass'><?php echo number_format($ProfTax,2);?></td>
              <td class='myclass'><?php echo number_format($Ded_LIC,2);?></td>
              <td class='myclass'><?php echo number_format($Ded_Advance,2);?></td>
              <td class='myclass'><?php echo number_format($Ded_Other,2);?></td>
              <td class='myclass'><?php echo number_format($Ded_TDS,2);?></td>
              <td class='myclass'><?php echo number_format($TotalDeductions,2);?></td>
              <td class='myclass'><?php echo number_format($NetPayment,2);?></td>
           </tr>
        <?php

        $TotalMonthlyWage=$TotalMonthlyWage+$MonthlyWage;
        $TotalAdd_Arrears=$TotalAdd_Arrears+$Add_Arrears;
        $totalAdd_al_Allowances=$totalAdd_al_Allowances+$Add_al_Allowances;
        $TotalOTAmount=$TotalOTAmount+$OTAmount;
        $TotalNetAmt=$TotalNetAmt+$TotalAmount;
        $Totalpf=$Totalpf+$pf;
        $Totalesi=$Totalesi+$esi;
        $TotalProfTax=$TotalProfTax+$ProfTax;
        $TotalDed_LIC=$TotalDed_LIC+$Ded_LIC;
        $TotalDed_Advance=$TotalDed_Advance+$Ded_Advance;
        $TotalDed_Other=$TotalDed_Other+$Ded_Other;
        $TotalDed_TDS=$TotalDed_TDS+$Ded_TDS;
        $TotalTotalDeductions=$TotalTotalDeductions+$TotalDeductions;
        $TotalNetAmtPaid=$TotalNetAmtPaid+$NetPayment;
     }
    }
  // mysql_select_db("payroll".$yr2);     //$link = mysql_connect('localhost','root','',false,196608);
   /* if($yr1>$yr2)
     {     // echo "indside if()2 ";
         if(mysql_select_db("payroll$yr1"))
          {
        $sql3=mysql_query("select y.month1,y.MonthlyWage,y.Add_Arrears,y.Add_AttenAllowance,y.Add_ProdAllowance,y.Add_ConvAllowance,y.Add_SpAllowance,
                y.Add_TeaAllowance,y.Add_MedAllowance,y.Add_OtherAllowance,y.Ded_Advance,y.Ded_Other,y.Ded_LIC,y.pf,y.esi,y.ProfTax,
                y.TotalAdditions,y.TotalDeductions,y.OTAmount,y.OTAmount-y.LTDoubleAmt-y.LTSingleAmt,y.NetPayment,y.Ded_TDS from payroll$yr1.db_employeemaster x,payroll$yr1.db_monthlywage y
          where x.id=y.id and y.id='$indivisual' and (y.month1)>='01/$yr1' and (y.month1)<='03/$yr1' order by (y.month1)");
          }
          else
          {

          }

     }*/
    /* else
     {       // echo "indside else()2 ";
          if(mysql_select_db("payroll$yr1"))
          {*/
       /* $sql3=mysql_query("select y.month1,y.MonthlyWage,y.Add_Arrears,y.Add_AttenAllowance,y.Add_ProdAllowance,y.Add_ConvAllowance,y.Add_SpAllowance,
                y.Add_TeaAllowance,y.Add_MedAllowance,y.Add_OtherAllowance,y.Ded_Advance,y.Ded_Other,y.Ded_LIC,y.pf,y.esi,y.ProfTax,
                y.TotalAdditions,y.TotalDeductions,y.OTAmount,y.OTAmount-y.LTDoubleAmt-y.LTSingleAmt,y.NetPayment,y.Ded_TDS from payroll$yr1.db_employeemaster x,payroll$yr1.db_monthlywage y
          where x.id=y.id and y.id='$indivisual' and (y.month1)='$cdate' and (y.month1)<='12/$yr1' order by (y.month1)");*/
         /* }
          else
          {

          }
     }*/
     $rows3=mysql_num_rows($sql3);
      //echo $rows3."<br/>";
     if($rows3>=1)
     {
     while($res2=mysql_fetch_array($sql3))
     {
       $month=$res2['month1'];
       $MonthlyWage=$res2['MonthlyWage'];
       $Add_Arrears=$res2['Add_Arrears'];
       $Add_al_Allowances=$res2['Add_AttenAllowance']+$res2['Add_ProdAllowance']+$res2['Add_ConvAllowance']+$res2['Add_SpAllowance']+$res2['Add_MedAllowance']+$res2['Add_OtherAllowance']+$res2['Add_TeaAllowance'];
       $OTAmount=$res2['OTAmount'];
       $TotalAmount=$MonthlyWage+$Add_Arrears+$Add_al_Allowances+$OTAmount;
       $pf=$res2['pf'];
       $esi=$res2['esi'];
       $ProfTax=$res2['ProfTax'];
       $Ded_LIC=$res2['Ded_LIC'];
       $Ded_Advance=$res2['Ded_Advance'];
       $Ded_Other=$res2['Ded_Other'];
       $Ded_TDS=$res2['Ded_TDS'];
       $TotalDeductions=$res2['TotalDeductions'];
       $NetPayment=$res2['NetPayment'];
     ?>

            <tr>
              <td class='myclass' style="border-left: 1px dotted #333;"><?php echo $month;?></td>
              <td class='myclass'><?php echo number_format($MonthlyWage,2);?></td>
              <td class='myclass'><?php echo number_format($Add_Arrears,2);?></td>
              <td class='myclass'><?php echo number_format($Add_al_Allowances,2);?></td>
              <td class='myclass'><?php echo number_format($OTAmount,2);?></td>
              <td class='myclass'><?php echo number_format($TotalAmount,2);?></td>
              <td class='myclass'><?php echo number_format($pf,2);?></td>
              <td class='myclass'><?php echo number_format($esi,2);?></td>
              <td class='myclass'><?php echo number_format($ProfTax,2);?></td>
              <td class='myclass'><?php echo number_format($Ded_LIC,2);?></td>
              <td class='myclass'><?php echo number_format($Ded_Advance,2);?></td>
              <td class='myclass'><?php echo number_format($Ded_Other,2);?></td>
              <td class='myclass'><?php echo number_format($Ded_TDS,2);?></td>
              <td class='myclass'><?php echo number_format($TotalDeductions,2);?></td>
              <td class='myclass'><?php echo number_format($NetPayment,2);?></td>
           </tr>
        <?php
        $TotalMonthlyWage=$TotalMonthlyWage+$MonthlyWage;
        $TotalAdd_Arrears=$TotalAdd_Arrears+$Add_Arrears;
        $totalAdd_al_Allowances=$totalAdd_al_Allowances+$Add_al_Allowances;
        $TotalOTAmount=$TotalOTAmount+$OTAmount;
        $TotalNetAmt=$TotalNetAmt+$TotalAmount;
        $Totalpf=$Totalpf+$pf;
        $Totalesi=$Totalesi+$esi;
        $TotalProfTax=$TotalProfTax+$ProfTax;
        $TotalDed_LIC=$TotalDed_LIC+$Ded_LIC;
        $TotalDed_Advance=$TotalDed_Advance+$Ded_Advance;
        $TotalDed_Other=$TotalDed_Other+$Ded_Other;
        $TotalDed_TDS=$TotalDed_TDS+$Ded_TDS;
        $TotalTotalDeductions=$TotalTotalDeductions+$TotalDeductions;
        $TotalNetAmtPaid=$TotalNetAmtPaid+$NetPayment;

     }
    }
     //Function call to display Report Grand Total
     TotalOfTheReport($TotalMonthlyWage,$TotalAdd_Arrears,$totalAdd_al_Allowances,$TotalOTAmount,$TotalNetAmt,$Totalpf,$Totalesi,$TotalProfTax,$TotalDed_LIC,$TotalDed_Advance,$TotalDed_Other,$TotalDed_TDS,$TotalTotalDeductions,$TotalNetAmtPaid);
  } // end of if($summary!=true)
  ?></tbody><?php


  if($summary==true && $indivisual!='')
  {
        $TotalMonthlyWage=0;
        $TotalAdd_Arrears=0;
        $totalAdd_al_Allowances=0;
        $TotalOTAmount=0;
        $TotalNetAmt=0;
        $Totalpf=0;
        $Totalesi=0;
        $TotalProfTax=0;
        $TotalDed_LIC=0;
        $TotalDed_Advance=0;
        $TotalDed_Other=0;
        $TotalDed_TDS=0;
        $TotalTotalDeductions=0;
        $TotalNetAmtPaid=0;
    /*if($yr1<$yr2)
    {
          if(mysql_select_db("payroll$yr1"))
          {
            //removed y.month1 field from querys
           $sql2=mysql_query("select sum(y.basic + y.da) as MonthlyWage,sum(y.Add_Arrears) as Add_Arrears,sum(y.Add_AttenAllowance) as Add_AttenAllowance,sum(y.Add_ProdAllowance) as Add_ProdAllowance,sum(y.Add_ConvAllowance) as Add_ConvAllowance,sum(y.Add_SpAllowance) as Add_SpAllowance,
                    sum(y.Add_TeaAllowance) as Add_TeaAllowance,sum(y.Add_MedAllowance) as Add_MedAllowance,sum(y.Add_OtherAllowance) as Add_OtherAllowance,sum(y.Ded_Advance) as Ded_Advance,sum(y.Ded_Other) as Ded_Other,sum(y.Ded_LIC) as Ded_LIC,sum(y.pf) as pf,sum(y.esi) as esi,sum(y.ProfTax) as ProfTax,
                    sum(y.TotalAdditions) as TotalAdditions,sum(y.TotalDeductions) as TotalDeductions,sum(y.OTAmount) as OTAmount,sum(y.NetPayment) as NetPayment,sum(y.Ded_TDS) as Ded_TDS,sum(grossamt) as grossamt from payroll$yr1.db_employeemaster x,payroll$yr1.db_monthlywage y
              where x.id=y.id and y.id='$indivisual' and (y.month1)>='04/$yr1' and (y.month1)<='12/$yr1' order by (y.month1)");

           
           }
           else
           {

           }
    }*/
    /*else
    {      if(mysql_select_db("payroll$yr1"))
          {*/
            //removed y.month1 field from querys
            $sql2=mysql_query("select sum(y.MonthlyWage) as MonthlyWage,sum(y.Add_Arrears) as Add_Arrears,sum(y.Add_AttenAllowance) as Add_AttenAllowance,sum(y.Add_ProdAllowance) as Add_ProdAllowance,sum(y.Add_ConvAllowance) as Add_ConvAllowance,sum(y.Add_SpAllowance) as Add_SpAllowance,
                    sum(y.Add_TeaAllowance) as Add_TeaAllowance,sum(y.Add_MedAllowance) as Add_MedAllowance,sum(y.Add_OtherAllowance) as Add_OtherAllowance,sum(y.Ded_Advance) as Ded_Advance,sum(y.Ded_Other) as Ded_Other,sum(y.Ded_LIC) as Ded_LIC,sum(y.pf) as pf,sum(y.esi) as esi,sum(y.ProfTax) as ProfTax,
                    sum(y.TotalAdditions) as TotalAdditions,sum(y.TotalDeductions) as TotalDeductions,sum(y.OTAmount) as OTAmount,sum(y.NetPayment) as NetPayment,sum(y.Ded_TDS) as Ded_TDS,sum(grossamt) as grossamt,sum(y.LTDoubleAmt + y.LTSingleAmt) as ltamt from payroll$yr1.db_employeemaster x,payroll$yr1.db_monthlywage y
              where x.id=y.id and y.id='$indivisual' and (y.month1)='$frm1' $str2  order by (y.month1)");

           /* echo "select sum(y.basic + y.da) as MonthlyWage,sum(y.Add_Arrears) as Add_Arrears,sum(y.Add_AttenAllowance) as Add_AttenAllowance,sum(y.Add_ProdAllowance) as Add_ProdAllowance,sum(y.Add_ConvAllowance) as Add_ConvAllowance,sum(y.Add_SpAllowance) as Add_SpAllowance,
                    sum(y.Add_TeaAllowance) as Add_TeaAllowance,sum(y.Add_MedAllowance) as Add_MedAllowance,sum(y.Add_OtherAllowance) as Add_OtherAllowance,sum(y.Ded_Advance) as Ded_Advance,sum(y.Ded_Other) as Ded_Other,sum(y.Ded_LIC) as Ded_LIC,sum(y.pf) as pf,sum(y.esi) as esi,sum(y.ProfTax) as ProfTax,
                    sum(y.TotalAdditions) as TotalAdditions,sum(y.TotalDeductions) as TotalDeductions,sum(y.OTAmount) as OTAmount,sum(y.NetPayment) as NetPayment,sum(y.Ded_TDS) as Ded_TDS,sum(grossamt) as grossamt from payroll$yr1.db_employeemaster x,payroll$yr1.db_monthlywage y
              where x.id=y.id and y.id='$indivisual' and (y.month1)='$frm1'  order by (y.month1)<br><br>";*/

           
          
          /*}
          else
          {

          }
    }*/
    $res3=mysql_fetch_array($sql2);
       $MonthlyWage=$res3['MonthlyWage'];
       $Add_Arrears=$res3['Add_Arrears'];

      // echo $Add_Arrears;
       $Add_al_Allowances=$res3['Add_AttenAllowance']+$res3['Add_ProdAllowance']+$res3['Add_ConvAllowance']+$res3['Add_SpAllowance']+$res3['Add_MedAllowance']+$res3['Add_OtherAllowance']+$res3['Add_TeaAllowance'];
        $ltamt=$res3['ltamt'];

       
        if($ltamt==""){ $ltamt=0; }
        $OTAmount=$res3['OTAmount']-$ltamt;
      // $TotalAmount=$MonthlyWage+$Add_Arrears+$Add_al_Allowances+$OTAmount;
       $TotalAmount=$res3['grossamt'] ;
       $pf=$res3['pf'];
       $esi=$res3['esi'];
       $ProfTax=$res3['ProfTax']; //Check ??????????????? PT amount is required
       $Ded_LIC=$res3['Ded_LIC'];
       $Ded_Advance=$res3['Ded_Advance'];
       $Ded_Other=$res3['Ded_Other'];
       $Ded_TDS=$res3['Ded_TDS'];
       $TotalDeductions=$res3['TotalDeductions'];
       $NetPayment=$res3['NetPayment'];

       $TotalMonthlyWage=$TotalMonthlyWage+$MonthlyWage;
        $TotalAdd_Arrears=$TotalAdd_Arrears+$Add_Arrears;
        $totalAdd_al_Allowances=$totalAdd_al_Allowances+$Add_al_Allowances;
        $TotalOTAmount=$TotalOTAmount+$OTAmount;
        $TotalNetAmt=$TotalNetAmt+$TotalAmount;
        $Totalpf=$Totalpf+$pf;
        $Totalesi=$Totalesi+$esi;
        $TotalProfTax=$TotalProfTax+$ProfTax;
        $TotalDed_LIC=$TotalDed_LIC+$Ded_LIC;
        $TotalDed_Advance=$TotalDed_Advance+$Ded_Advance;
        $TotalDed_Other=$TotalDed_Other+$Ded_Other;
        $TotalDed_TDS=$TotalDed_TDS+$Ded_TDS;
        $TotalTotalDeductions=$TotalTotalDeductions+$TotalDeductions;
        $TotalNetAmtPaid=$TotalNetAmtPaid+$NetPayment;
    /*if($yr1>$yr2)
     {
         if(mysql_select_db("payroll$yr2"))
          {
       //removed y.month1 field from querys
        $sql2=mysql_query("select sum(y.basic + y.da) as MonthlyWage,sum(y.Add_Arrears) as Add_Arrears,sum(y.Add_AttenAllowance) as Add_AttenAllowance,sum(y.Add_ProdAllowance) as Add_ProdAllowance,sum(y.Add_ConvAllowance) as Add_ConvAllowance,sum(y.Add_SpAllowance) as Add_SpAllowance,
                    sum(y.Add_TeaAllowance) as Add_TeaAllowance,sum(y.Add_MedAllowance) as Add_MedAllowance,sum(y.Add_OtherAllowance) as Add_OtherAllowance,sum(y.Ded_Advance) as Ded_Advance,sum(y.Ded_Other) as Ded_Other,sum(y.Ded_LIC) as Ded_LIC,sum(y.pf) as pf,sum(y.esi) as esi,sum(y.ProfTax) as ProfTax,
                    sum(y.TotalAdditions) as TotalAdditions,sum(y.TotalDeductions) as TotalDeductions,sum(y.OTAmount) as OTAmount,sum(y.NetPayment) as NetPayment,sum(y.Ded_TDS) as Ded_TDS,sum(grossamt) as grossamt from payroll$yr2.db_employeemaster x,payroll$yr2.db_monthlywage y
                where x.id=y.id and y.id='$indivisual' and (y.month1)>='04/$yr2' and (y.month1)<='12/$yr2' order by (y.month1)");
          }
          else
          {

          }
     }*/
     /*else
     {   if(mysql_select_db("payroll$yr2"))
          {
       //removed y.month1 field from querys
       $sql2=mysql_query("select sum(y.basic + y.da) as MonthlyWage,sum(y.Add_Arrears) as Add_Arrears,sum(y.Add_AttenAllowance) as Add_AttenAllowance,sum(y.Add_ProdAllowance) as Add_ProdAllowance,sum(y.Add_ConvAllowance) as Add_ConvAllowance,sum(y.Add_SpAllowance) as Add_SpAllowance,
                    sum(y.Add_TeaAllowance) as Add_TeaAllowance,sum(y.Add_MedAllowance) as Add_MedAllowance,sum(y.Add_OtherAllowance) as Add_OtherAllowance,sum(y.Ded_Advance) as Ded_Advance,sum(y.Ded_Other) as Ded_Other,sum(y.Ded_LIC) as Ded_LIC,sum(y.pf) as pf,sum(y.esi) as esi,sum(y.ProfTax) as ProfTax,
                    sum(y.TotalAdditions) as TotalAdditions,sum(y.TotalDeductions) as TotalDeductions,sum(y.OTAmount) as OTAmount,sum(y.NetPayment) as NetPayment,sum(y.Ded_TDS) as Ded_TDS,sum(grossamt) as grossamt from payroll$yr2.db_employeemaster x,payroll$yr2.db_monthlywage y
                where x.id=y.id and y.id='$indivisual' and (y.month1)>='01/$yr2' and (y.month1)<='03/$yr2' order by (y.month1)");
          }
          else
          {

          }
     }*/
     /*$res3=mysql_fetch_array($sql2);
       $MonthlyWage=$res3['MonthlyWage'];
       $Add_Arrears=$res3['Add_Arrears'];
       $Add_al_Allowances=$res3['Add_AttenAllowance']+$res3['Add_ProdAllowance']+$res3['Add_ConvAllowance']+$res3['Add_SpAllowance']+$res3['Add_MedAllowance']+$res3['Add_OtherAllowance']+$res3['Add_TeaAllowance'];
       $OTAmount=$res3['OTAmount'];
       //$TotalAmount=$MonthlyWage+$Add_Arrears+$Add_al_Allowances+$OTAmount;
       $TotalAmount=$res3['grossamt'] ;;
       $pf=$res3['pf'];
       $esi=$res3['esi'];
       $ProfTax=$res3['ProfTax']; //Check ??????????????? PT amount is required
       $Ded_LIC=$res3['Ded_LIC'];
       $Ded_Advance=$res3['Ded_Advance'];
       $Ded_Other=$res3['Ded_Other'];
       $Ded_TDS=$res3['Ded_TDS'];
       $TotalDeductions=$res3['TotalDeductions'];
       $NetPayment=$res3['NetPayment'];

        $TotalMonthlyWage=$TotalMonthlyWage+$MonthlyWage;
        $TotalAdd_Arrears=$TotalAdd_Arrears+$Add_Arrears;
        $totalAdd_al_Allowances=$totalAdd_al_Allowances+$Add_al_Allowances;
        $TotalOTAmount=$TotalOTAmount+$OTAmount;
        $TotalNetAmt=$TotalNetAmt+$TotalAmount;
        $Totalpf=$Totalpf+$pf;
        $Totalesi=$Totalesi+$esi;
        $TotalProfTax=$TotalProfTax+$ProfTax;
        $TotalDed_LIC=$TotalDed_LIC+$Ded_LIC;
        $TotalDed_Advance=$TotalDed_Advance+$Ded_Advance;
        $TotalDed_Other=$TotalDed_Other+$Ded_Other;
        $TotalDed_TDS=$TotalDed_TDS+$Ded_TDS;
        $TotalTotalDeductions=$TotalTotalDeductions+$TotalDeductions;
        $TotalNetAmtPaid=$TotalNetAmtPaid+$NetPayment;*/
    if($MonthlyWage>0)
    {
        //Grnad total
        $TotalMonthlyWage1=$TotalMonthlyWage1+$TotalMonthlyWage;
        $TotalAdd_Arrears1=$TotalAdd_Arrears1+$TotalAdd_Arrears;
        $totalAdd_al_Allowances1=$totalAdd_al_Allowances1+$totalAdd_al_Allowances;
        $TotalOTAmount1=$TotalOTAmount1+$TotalOTAmount;
        $TotalNetAmt1=$TotalNetAmt1+$TotalNetAmt;
        $Totalpf1=$Totalpf1+$Totalpf;
        $Totalesi1=$Totalesi1+$Totalesi;
        $TotalProfTax1=$TotalProfTax1+$TotalProfTax;
        $TotalDed_LIC1=$TotalDed_LIC1+$TotalDed_LIC;
        $TotalDed_Advance1=$TotalDed_Advance1+$TotalDed_Advance;
        $TotalDed_Other1=$TotalDed_Other1+$TotalDed_Other;
        $TotalDed_TDS1=$TotalDed_TDS1+$TotalDed_TDS;
        $TotalTotalDeductions1=$TotalTotalDeductions1+$TotalTotalDeductions;
        $TotalNetAmtPaid1=$TotalNetAmtPaid1+$TotalNetAmtPaid;

        


        ?>
           <tr>
             <td class="header" style="border-top: 1px solid #333;border-bottom: 1px solid #333;border-left: 1px dotted #333;border-right: 1px dotted #333;text-align: center;"><?php echo $indivisual;?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;border-right: 1px dotted #333;"><?php echo $emp_name;?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($TotalMonthlyWage,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($TotalAdd_Arrears,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($totalAdd_al_Allowances,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($TotalOTAmount,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($TotalNetAmt,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($Totalpf,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($Totalesi,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($TotalProfTax,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($TotalDed_LIC,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($TotalDed_Advance,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($TotalDed_Other,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($TotalDed_TDS,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;"><?php echo number_format($TotalTotalDeductions,2);?></td>
             <td style="text-align: right;border-top: 1px solid #333;border-bottom: 1px solid #333;border-right: 1px dotted #333;"><?php echo number_format($TotalNetAmtPaid,2);?></td>
          </tr>




        <?php

  }

  }// end of if($summary==true && $indivisual!='')
  } // end of while($res1=mysql_fetch_array($sql1))
    if($summary==true && $indivisual!='')
  {

    
  ?>
  </tbody>
          <tr>
             <td class="header" colspan="2" style="border-top: 1px solid #333;border-bottom: 1px solid #333;border-left: 1px dotted #333;border-right: 1px dotted #333;text-align: center;"><b>**TOTAL**</b></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalMonthlyWage1,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalAdd_Arrears1,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($totalAdd_al_Allowances1,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalOTAmount1,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalNetAmt1,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($Totalpf1,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($Totalesi1,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalProfTax1,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalDed_LIC1,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalDed_Advance1,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalDed_Other1,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalDed_TDS1,2);?></td>
             <td style="border-top: 1px solid #333;border-bottom: 1px solid #333;text-align: right;border-right: 1px dotted #333;font-weight: bold;"><?php echo number_format($TotalTotalDeductions1,2);?></td>
             <td style="text-align: right;font-weight: bold;border-top: 1px solid #333;border-bottom: 1px solid #333;border-right: 1px dotted #333;"><?php echo number_format($TotalNetAmtPaid1,2);?></td>
          </tr>
          </table>
          </div>

          <div class="myclass1"></div>
  <?php
  }
}   // end of function reportfromto($frm1,$to1,$yr1,$frm2,$to2,$yr2)

?>

</table>