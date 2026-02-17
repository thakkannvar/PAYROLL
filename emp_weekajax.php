<?php
     $oper=$_REQUEST['oper'];
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
        $user = $_SESSION["status"];

     include('dbconnection.php');
if($oper=='branchdropdown')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_branchmaster WHERE Name LIKE '$q%' and CompanyName='$company_name' order by Name");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['Sno'];
            $head=$r['Name'];
            echo"$head\n";
          }

}
if($oper=='viewreport')
{
    $sql2=mysql_query("select * from db_companymaster where companyname='".$_SESSION['COMPANY_NAME']."'");
      $row2=mysql_fetch_array($sql2);
      $address=$row2['address'];
?>
  <style type="text/css">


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
           tr td{
             border-left: 1px solid;
             border-bottom: 1px solid;
             padding-left: 2px;
           }
           td{
             
             padding: 3px;
           }
           

      </style>
      
      <style type="text/css">


           tr:hover
           {
                    background-color:#C4E1FF;
           }

      </style>
      
      <script type="text/javascript">
function ExportToExcel(mytblId)
{
  var htmltable= document.getElementById(mytblId);
  var html = htmltable.outerHTML;
  // MS OFFICE 2003  : data:application/vnd.ms-excel
  // MS OFFICE 2007  : application/vnd.openxmlformats-officedocument.spreadsheetml.sheet
  // Open Office     :
  window.open('data:application/vnd.ms-excel,' + encodeURIComponent(html));
}
</script>

<?

     $flag=$_REQUEST['flag'];
     $branchname=$_REQUEST['branchname'];
     if($flag==1)
     {
      $address='All Branch';
     }
             ?>  
<input type="button" id="button" onclick="ExportToExcel('allocationtable', 'W3C Example Table')" value="Export to Excel">

             <table width=990px align='center' id='allocationtable' name='allocationtable' cellpadding=1px border=0 cellspacing=1px style='empty-cells:show;'>
          <thead>
                <tr><th colspan="12" align="center"><?php echo $company_name;?></th></tr>
                <tr><th colspan="12" align="center"><?php echo $address;?></th></tr>
                <tr><th colspan="12" align="center">Employee WeeklyOff Details</th></tr>
          <tr>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Id</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: left;font-weight: bold;" >Name</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 2px solid #333;text-align: center;font-weight: bold;">WeeklyOff</td>
            <!-- <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Join Date</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Date Of Birth</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">UAN No.</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">PF No.</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Gratuity No.</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Basic</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">DA</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Total Allowance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 2px solid #333;text-align: center;font-weight: bold;">Current Leave Balance</td> -->
        </tr>
        </thead>
          <tbody>
          <?php
          if($flag==1)
          {         
                    $tmpbr='';
                   $sqlall=mysql_query("select * from db_employeemaster  where (LeftDate is null or LeftDate='0000-00-00') and CompanyName='$company_name' order by BranchName,id ");
                   while($rowsall=mysql_fetch_array($sqlall))
                   {
                     $id=$rowsall["id"];
                     $Name=$rowsall["Name"];
                     $WeeklyOff=$rowsall["WeeklyOff"];
                     $BranchName=$rowsall["BranchName"];
                     // $BranchName=$rowsall["BranchName"];
                     // $Designation=$rowsall["Designation"];
                     // $JoinDate=$rowsall["JoinDate"];
                     // if($JoinDate!="")
                     // {
                     //     $JoinDate=date('d-M-Y',strtotime($JoinDate));
                     // }
                     // $TimeSheet=$rowsall["TimeSheet"];
                     // $dob=$rowsall["BirthDate"];
                     // if($dob!="")
                     // {
                     //     $dob=date('d-M-Y',strtotime($dob));
                     // }
                     // $uanno=$rowsall["uan"];
                     // $pfno=$rowsall["Employee_PFno"];
                     // $grautino=$rowsall["Employee_Gratuityno"];

                     // $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
                     // $row21=mysql_fetch_array($sql21);

                     // $EnjoyedPL=$row21['EnjoyedPL'];
                     // $OpeningPL=$rowsall['OpeningPL'];
                     // $CreditPL=$rowsall['CreditPL'];
                     // $BalancePL=$OpeningPL+$CreditPL-$EnjoyedPL;
                     // //echo "<br>OpeningPL=".$OpeningPL." $CreditPL=".$CreditPL." EnjoyedPL=".$EnjoyedPL;

                     // $sql212=mysql_query("SELECT * FROM db_empsalary_log WHERE emp_id='$id' AND companyname='$company_name' ORDER BY  modifydate DESC LIMIT 1");
                     // $row212=mysql_fetch_array($sql212);
                     // $Basic=$row212["Basic"];
                     // $DA=$row212["DA"];

                     // $Attendance_Allowance=$row212["Attendance_Allowance"];
                     // $Production_Allowance=$row212["Production_Allowance"];
                     // $Conv_Allowance=$row212["Conv_Allowance"];
                     // $Tea_Allowance=$row212["Tea_Allowance"];
                     // $Special_Allowance=$row212["Special_Allowance"];
                     // $Medical_Allowance=$row212["Medical_Allowance"];
                     // $Other_Allowance=$row212["Other_Allowance"];
                     // $totalallow=$Attendance_Allowance+$Production_Allowance+$Conv_Allowance+$Tea_Allowance+$Special_Allowance+$Medical_Allowance+$Other_Allowance;
                     if($BranchName!=$tmpbr)
                     {
                        ?>
                        <tr>
                        <td style="text-align: left;border-right: 1px solid #333;" colspan="3"><b><?php echo $BranchName; ?></b></td>
                       </tr>
                        <?php
                        $tmpbr=$BranchName;
                     }
                     
                     ?>
                     <tr>
                        <td style="text-align: center;"><?php echo $id; ?></td>
                        <td><?php echo $Name; ?></td>
                        <td style="border-right: 1px solid #333;text-align: left;" ><?php echo $WeeklyOff; ?></td>
                        <!-- <td><?php echo $BranchName; ?></td>
                        <td style="text-align: center;"><?php echo $JoinDate; ?></td>
                        <td style="text-align: center;"><?php echo $dob; ?></td>
                        <td><?php echo $uanno; ?></td>
                        <td><?php echo $pfno; ?></td>
                        <td><?php echo $grautino; ?></td>
                        <td style="text-align: right;"><?php echo $Basic; ?></td>
                        <td style="text-align: right;"><?php echo $DA; ?></td>
                        <td style="text-align: right;"><?php echo $totalallow; ?></td>
                        <td style="border-right: 1px solid #333;text-align: right;"><?php echo $BalancePL; ?></td> -->
                    </tr>
                     <?php
                     }
           }
           else if($flag==0)
           {     
                 $sqlall=mysql_query("select * from db_employeemaster  where (LeftDate is null or LeftDate='0000-00-00') and CompanyName='$company_name' and BranchName='$branchname'  order by id");
                   while($rowsall=mysql_fetch_array($sqlall))
                   {
                     $id=$rowsall["id"];
                     $Name=$rowsall["Name"];
                     $WeeklyOff=$rowsall["WeeklyOff"];
                     // $BranchName=$rowsall["BranchName"];
                     // $Designation=$rowsall["Designation"];
                     // $JoinDate=$rowsall["JoinDate"];
                     // if($JoinDate!="")
                     // {
                     //     $JoinDate=date('d-M-Y',strtotime($JoinDate));
                     // }
                     // $TimeSheet=$rowsall["TimeSheet"];
                     // $dob=$rowsall["BirthDate"];
                     // if($dob!="")
                     // {
                     //     $dob=date('d-M-Y',strtotime($dob));
                     // }
                     // $uanno=$rowsall["uan"];
                     // $pfno=$rowsall["Employee_PFno"];
                     // $grautino=$rowsall["Employee_Gratuityno"];
                     // $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id =$id and companyname='$company_name'");
                     // $row21=mysql_fetch_array($sql21);

                     // $EnjoyedPL=$row21['EnjoyedPL'];
                     // $OpeningPL=$rowsall['OpeningPL'];
                     // $CreditPL=$rowsall['CreditPL'];
                     // $BalancePL=$OpeningPL+$CreditPL-$EnjoyedPL;
                     // //echo "<br>OpeningPL=".$OpeningPL." $CreditPL=".$CreditPL." EnjoyedPL=".$EnjoyedPL;
                     //  $sql212=mysql_query("SELECT * FROM db_empsalary_log WHERE emp_id='$id' AND companyname='$company_name' ORDER BY  modifydate DESC LIMIT 1");
                     // $row212=mysql_fetch_array($sql212);
                     // $Basic=$row212["Basic"];
                     // $DA=$row212["DA"];
                     
                     // $Attendance_Allowance=$row212["Attendance_Allowance"];
                     // $Production_Allowance=$row212["Production_Allowance"];
                     // $Conv_Allowance=$row212["Conv_Allowance"];
                     // $Tea_Allowance=$row212["Tea_Allowance"];
                     // $Special_Allowance=$row212["Special_Allowance"];
                     // $Medical_Allowance=$row212["Medical_Allowance"];
                     // $Other_Allowance=$row212["Other_Allowance"];
                     // $totalallow=$Attendance_Allowance+$Production_Allowance+$Conv_Allowance+$Tea_Allowance+$Special_Allowance+$Medical_Allowance+$Other_Allowance;
                     ?>
                     <tr>
                        <td style="text-align: center;"><?php echo $id; ?></td>
                        <td><?php echo $Name; ?></td>
                        <td style="border-right: 1px solid #333;text-align: left;" ><?php echo $WeeklyOff; ?></td>
                        <!-- <td><?php echo $BranchName; ?></td>
                        <td style="text-align: center;"><?php echo $JoinDate; ?></td>
                        <td style="text-align: center;"><?php echo $dob; ?></td>
                        <td><?php echo $uanno; ?></td>
                        <td><?php echo $pfno; ?></td>
                        <td><?php echo $grautino; ?></td>
                        <td style="text-align: right;"><?php echo $Basic; ?></td>
                        <td style="text-align: right;"><?php echo $DA; ?></td>
                        <td style="text-align: right;"><?php echo $totalallow; ?></td>
                        <td style="border-right: 1px solid #333;text-align: right;"><?php echo $BalancePL; ?></td> -->
                    </tr>
                     <?php
                     }
           }
                     ?>
          </tbody>
          </table>
<?php } ?>
