<?php
     $oper=$_REQUEST['oper'];
     $salary=$_REQUEST['salary'];
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
        $user = $_SESSION["status"];

     include('dbconnection.php');


if($oper=='branchname')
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
if($oper=='designation')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_designationmaster WHERE Name LIKE '$q%' and CompanyName='$company_name' order by Name");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['Sno'];
            $head=$r['Name'];
            echo"$head\n";
          }

}
if($salary=="newsalary")
{

if($oper=='viewreport')
{
    $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
      $row2=mysql_fetch_array($sql2);
      $address=$row2['address'];

      /*$yr1=$_SESSION['YEAR'];  //2015

      $yr2=$yr1-1;
      $yr4="01-10-".$yr2;
      $yr3="30-09-".$yr1;
      $yr2=$yr2."-10-01";
      $yr1=$yr1."-09-30";*/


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
            tr:hover{
                    background-color:#C4E1FF;
           }
      </style>

<?

     $designation=$_REQUEST['designationname'];
     $flag=$_REQUEST['flag'];
     $branchname=$_REQUEST['branch'];
             ?>  <table width=820px align='center' cellpadding=0px border=0 cellspacing=0 style='empty-cells:show;'>

          <thead><tr><td colspan="15"  style="border: none;empty-cells:show;" cellpadding=0px border=0 cellspacing=0>
          <table width="100%;">
               <tr>
                    <td colspan=15 align='center' style="font-size: 14px;border: none;font-size: 20px;">Employee Details Reoprt</td>
               </tr>
               <tr>
                  <td class='header' style="border: none;">Name of the Establishment: &nbsp;</td>


                  <td colspan='13' style="border: none;"><b><?php echo $_SESSION['COMPANY_NAME'];?> </b> </td>

                  <td style="border: none;">Report Date: <?php echo date("d-M-Y"); ?></td>
              </tr>
              <tr>

                  <td style="border: none;">&nbsp;&nbsp;</td>
                  <td  colspan="14" style="border: none;"><?php echo  $address;?></td>
                 <!-- <?php if($branchname=="all")
                        { ?>
                    <td style="border: none;">&nbsp;</td>
                  <?php }
                        else
                        { ?>
                         <td style="border: none;">Branch Name : <?php echo $branchname; ?></td>
                    <?php } ?>-->
              </tr>
        </table>
        </td>
        </tr>
          <tr>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Id</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;" >Name</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Branch Name</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Designation</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Join Date</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Time Sheet</td>
            <!--<td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Qualification</td>-->
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Basic</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">DA</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Attendance Allowance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Production Allowance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Conv Allowance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Special Allowance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Medical Allowance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 2px solid #333;text-align: center;font-weight: bold;">Other Allowance</td>
        </tr>
        </thead>
          <tbody>
          <?php
          if($flag==1)
          {         $sqlall="";
                    $branchname=trim($branchname);
                    if($branchname!="")
                    {
                        $sqlall=mysql_query("select id, Name, BranchName, Designation, JoinDate, TimeSheet, Qualification, Basic, DA, Attendance_Allowance, Production_Allowance, Conv_Allowance, Special_Allowance, Tea_Allowance, Medical_Allowance, Other_Allowance from db_employeemaster  where (LeftDate is null or LeftDate='0000-00-00') and CompanyName='$company_name' and BranchName='$branchname' order by Designation,BranchName,Name");
                    }
                    else
                    {
                        $sqlall=mysql_query("select id, Name, BranchName, Designation, JoinDate, TimeSheet, Qualification, Basic, DA, Attendance_Allowance, Production_Allowance, Conv_Allowance, Special_Allowance, Tea_Allowance, Medical_Allowance, Other_Allowance from db_employeemaster  where (LeftDate is null or LeftDate='0000-00-00') and CompanyName='$company_name' order by Designation,BranchName,Name");
                    }

                     $Basic_total=0;
                     $DA_total=0;
                     $Attendance_Allowance_total=0;
                     $Production_Allowance_total=0;
                     $Conv_Allowance_total=0;
                     $Tea_Allowance_total=0;
                     $Special_Allowance_total=0;
                     $Medical_Allowance_total=0;
                     $Other_Allowance_total=0;

                   while($rowsall=mysql_fetch_array($sqlall))
                   {
                     $id=$rowsall["id"];
                     $Name=$rowsall["Name"];
                     $BranchName=$rowsall["BranchName"];
                     $Designation=$rowsall["Designation"];
                     $JoinDate=$rowsall["JoinDate"];
                     if($JoinDate!="")
                     {
                         $JoinDate=date('d-M-Y',strtotime($JoinDate));
                     }
                     $TimeSheet=$rowsall["TimeSheet"];
                     //$Qualification=$rowsall["Qualification"];
                     $Basic=$rowsall["Basic"];
                     $DA=$rowsall["DA"];
                     $Attendance_Allowance=$rowsall["Attendance_Allowance"];
                     $Production_Allowance=$rowsall["Production_Allowance"];
                     $Conv_Allowance=$rowsall["Conv_Allowance"];
                     $Tea_Allowance=$rowsall["Tea_Allowance"];
                     $Special_Allowance=$rowsall["Special_Allowance"];
                     $Medical_Allowance=$rowsall["Medical_Allowance"];
                     $Other_Allowance=$rowsall["Other_Allowance"];

                     $Basic_total+=$Basic;
                     $DA_total+=$DA;
                     $Attendance_Allowance_total+=$Attendance_Allowance;
                     $Production_Allowance_total+=$Production_Allowance;
                     $Tea_Allowance_total+=$Tea_Allowance;
                     $Special_Allowance_total+=$Special_Allowance;
                     $Medical_Allowance_total+=$Medical_Allowance;
                     $Other_Allowance_total+=$Other_Allowance;
                     ?>
                     <tr>
                        <td style="text-align: center;"><?php echo $id; ?></td>
                        <td><?php echo $Name; ?></td>
                        <td><?php echo $BranchName; ?></td>
                        <td><?php echo $Designation; ?></td>
                        <td style="text-align: center;"><?php echo $JoinDate; ?></td>
                        <td><?php echo $TimeSheet; ?></td>
                        <!--<td><?php echo $Qualification; ?></td>-->
                        <td style="text-align: right;"><?php echo $Basic; ?></td>
                        <td style="text-align: right;"><?php echo $DA; ?></td>
                        <td style="text-align: right;"><?php echo $Attendance_Allowance; ?></td>
                        <td style="text-align: right;"><?php echo $Production_Allowance; ?></td>
                        <td style="text-align: right;"><?php echo $Conv_Allowance; ?></td>
                        <td style="text-align: right;"><?php echo $Tea_Allowance; ?></td>
                        <td style="text-align: right;"><?php echo $Medical_Allowance; ?></td>
                        <td style="border-right: 1px solid #333;text-align: right;"><?php echo $Other_Allowance; ?></td>
                    </tr>
                     <?php
                     }
                     ?>
                     <tr>
                        <td style="text-align: right;" colspan="6"><b>Total</b></td>
                        <td style="text-align: right;"><b><?php echo number_format($Basic_total,2); ?></b></td>
                        <td style="text-align: right;"><b><?php echo number_format($DA_total,2); ?></b></td>
                        <td style="text-align: right;"><b><?php echo number_format($Attendance_Allowance_total,2); ?></b></td>
                        <td style="text-align: right;"><b><?php echo number_format($Production_Allowance_total,2); ?></b></td>
                        <td style="text-align: right;"><b><?php echo number_format($Tea_Allowance_total,2); ?></b></td>
                        <td style="text-align: right;"><b><?php echo number_format($Special_Allowance_total,2); ?></b></td>
                        <td style="text-align: right;"><b><?php echo number_format($Medical_Allowance_total,2); ?></b></td>
                        <td style="border-right: 1px solid #333;text-align: right;"><b><?php echo number_format($Other_Allowance_total,2); ?></b></td>
                     </tr>
                     <?php
           }
           else if($flag==0)
           {
                $sqlresult="";
                $branchname=trim($branchname);
                if($branchname!="")
                {
                    $sqlresult=mysql_query("select id, Name, BranchName, Designation, JoinDate, TimeSheet, Qualification, Basic, DA, Attendance_Allowance, Production_Allowance, Conv_Allowance, Special_Allowance, Tea_Allowance, Medical_Allowance, Other_Allowance from db_employeemaster  where (LeftDate is null or LeftDate='0000-00-00') and CompanyName='$company_name' and Designation='$designation' and BranchName='$branchname' order by Designation,BranchName,Name");
                }
                else
                {
                    $sqlresult=mysql_query("select id, Name, BranchName, Designation, JoinDate, TimeSheet, Qualification, Basic, DA, Attendance_Allowance, Production_Allowance, Conv_Allowance, Special_Allowance, Tea_Allowance, Medical_Allowance, Other_Allowance from db_employeemaster  where (LeftDate is null or LeftDate='0000-00-00') and CompanyName='$company_name' and Designation='$designation' order by Designation,BranchName,Name");
                }
                     $Basic_total=0;
                     $DA_total=0;
                     $Attendance_Allowance_total=0;
                     $Production_Allowance_total=0;
                     $Conv_Allowance_total=0;
                     $Tea_Allowance_total=0;
                     $Special_Allowance_total=0;
                     $Medical_Allowance_total=0;
                     $Other_Allowance_total=0;

                 while($rowsall=mysql_fetch_array($sqlresult))
                   {
                     $id=$rowsall["id"];
                     $Name=$rowsall["Name"];
                     $BranchName=$rowsall["BranchName"];
                     $Designation=$rowsall["Designation"];
                     $JoinDate=$rowsall["JoinDate"];
                     if($JoinDate!="")
                     {
                         $JoinDate=date('d-M-Y',strtotime($JoinDate));
                     }
                     $TimeSheet=$rowsall["TimeSheet"];
                     //$Qualification=$rowsall["Qualification"];
                     $Basic=$rowsall["Basic"];
                     $DA=$rowsall["DA"];
                     $Attendance_Allowance=$rowsall["Attendance_Allowance"];
                     $Production_Allowance=$rowsall["Production_Allowance"];
                     $Conv_Allowance=$rowsall["Conv_Allowance"];
                     $Tea_Allowance=$rowsall["Tea_Allowance"];
                     $Special_Allowance=$rowsall["Special_Allowance"];
                     $Medical_Allowance=$rowsall["Medical_Allowance"];
                     $Other_Allowance=$rowsall["Other_Allowance"];

                     $Basic_total+=$Basic;
                     $DA_total+=$DA;
                     $Attendance_Allowance_total+=$Attendance_Allowance;
                     $Production_Allowance_total+=$Production_Allowance;
                     $Tea_Allowance_total+=$Tea_Allowance;
                     $Special_Allowance_total+=$Special_Allowance;
                     $Medical_Allowance_total+=$Medical_Allowance;
                     $Other_Allowance_total+=$Other_Allowance;

                     ?>
                     <tr>
                        <td style="text-align: center;"><?php echo $id; ?></td>
                        <td ><?php echo $Name; ?></td>
                        <td><?php echo $BranchName; ?></td>
                        <td><?php echo $Designation; ?></td>
                        <td style="text-align: center;"><?php echo $JoinDate; ?></td>
                        <td><?php echo $TimeSheet; ?></td>
                        <!--<td><?php echo $Qualification; ?></td> -->
                        <td style="text-align: right;"><?php echo $Basic; ?></td>
                        <td style="text-align: right;"><?php echo $DA; ?></td>
                        <td style="text-align: right;"><?php echo $Attendance_Allowance; ?></td>
                        <td style="text-align: right;"><?php echo $Production_Allowance; ?></td>
                        <td style="text-align: right;"><?php echo $Conv_Allowance; ?></td>
                        <td style="text-align: right;"><?php echo $Tea_Allowance; ?></td>
                        <td style="text-align: right;"><?php echo $Medical_Allowance; ?></td>
                        <td style="border-right: 1px solid #333;text-align: right;"><?php echo $Other_Allowance; ?></td>
                    </tr>
                     <?php
                     }
                     ?>
                     <tr>
                        <td style="text-align: right;" colspan="6"><b>Total</b></td>
                        <td style="text-align: right;"><b><?php echo number_format($Basic_total,2); ?></b></td>
                        <td style="text-align: right;"><b><?php echo number_format($DA_total,2); ?></b></td>
                        <td style="text-align: right;"><b><?php echo number_format($Attendance_Allowance_total,2); ?></b></td>
                        <td style="text-align: right;"><b><?php echo number_format($Production_Allowance_total,2); ?></b></td>
                        <td style="text-align: right;"><b><?php echo number_format($Tea_Allowance_total,2); ?></b></td>
                        <td style="text-align: right;"><b><?php echo number_format($Special_Allowance_total,2); ?></b></td>
                        <td style="text-align: right;"><b><?php echo number_format($Medical_Allowance_total,2); ?></b></td>
                        <td style="border-right: 1px solid #333;text-align: right;"><b><?php echo number_format($Other_Allowance_total,2); ?></b></td>
                     </tr>
                     <?php
           }
                     ?>
          </tbody>
          </table>
<?php
    }
}
else if($salary=="oldsalary")
{
if($oper=='viewreport')
{
    $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
      $row2=mysql_fetch_array($sql2);
      $address=$row2['address'];

      /*$yr1=$_SESSION['YEAR'];  //2015

      $yr2=$yr1-1;
      $yr4="01-10-".$yr2;
      $yr3="30-09-".$yr1;
      $yr2=$yr2."-10-01";
      $yr1=$yr1."-09-30";*/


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
           tr:hover{
                    background-color:#C4E1FF;
           }
      </style>

<?

     $designation=$_REQUEST['designationname'];
     $flag=$_REQUEST['flag'];
     $branchname=$_REQUEST['branch'];
             ?>  <table width=820px align='center' cellpadding=0px border=0 cellspacing=0 style='empty-cells:show;'>

          <thead><tr><td colspan="15"  style="border: none;empty-cells:show;" cellpadding=0px border=0 cellspacing=0>
          <table width="100%;">
               <tr>
                    <td colspan=15 align='center' style="font-size: 14px;border: none;font-size: 20px;">Employee Details Reoprt</td>
               </tr>
               <tr>
                  <td class='header' style="border: none;">Name of the Establishment: &nbsp;</td>


                  <td colspan='13' style="border: none;"><b><?php echo $_SESSION['COMPANY_NAME'];?> </b> </td>

                  <td style="border: none;">Report Date: <?php echo date("d-M-Y"); ?></td>
              </tr>
              <tr>

                  <td style="border: none;">&nbsp;&nbsp;</td>
                  <td  colspan="14" style="border: none;"><?php echo  $address;?></td>
                 <!-- <?php if($branchname=="all")
                        { ?>
                    <td style="border: none;">&nbsp;</td>
                  <?php }
                        else
                        { ?>
                         <td style="border: none;">Branch Name : <?php echo $branchname; ?></td>
                    <?php } ?>-->
              </tr>
        </table>
        </td>
        </tr>
          <tr>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Id</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;" >Name</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Branch Name</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Designation</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Join Date</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Time Sheet</td>
            <!--<td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Qualification</td>-->
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Basic</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">DA</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Attendance Allowance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Production Allowance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Conv Allowance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Special Allowance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Medical Allowance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Other Allowance</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 2px solid #333;text-align: center;font-weight: bold;">Modify Date</td>
        </tr>
        </thead>
          <tbody>
          <?php
          if($flag==1)
          {         $sqlall="";
                    $branchname=trim($branchname);
                    if($branchname!="")
                    {
                        $sqlall=mysql_query("select emp_id, Name, BranchName, Designation, JoinDate, Department,  Basic, DA, Attendance_Allowance, Production_Allowance, Conv_Allowance, Special_Allowance, Tea_Allowance, Medical_Allowance, Other_Allowance,modifydate from db_employeemaster_log  where  CompanyName='$company_name' and BranchName='$branchname'  order by id desc");
                    }
                    else
                    {
                        $sqlall=mysql_query("select emp_id, Name, BranchName, Designation, JoinDate, Department, Basic, DA, Attendance_Allowance, Production_Allowance, Conv_Allowance, Special_Allowance, Tea_Allowance, Medical_Allowance, Other_Allowance,modifydate from db_employeemaster_log  where CompanyName='$company_name' order by id desc");
                    }
                    $pre_id="";
                   while($rowsall=mysql_fetch_array($sqlall))
                   {
                     $id=$rowsall["emp_id"];
                     $Name=$rowsall["Name"];
                     $BranchName=$rowsall["BranchName"];
                     $Designation=$rowsall["Designation"];
                     $JoinDate=$rowsall["JoinDate"];
                     if($JoinDate!="")
                     {
                         $JoinDate=date('d-M-Y',strtotime($JoinDate));
                     }
                     $TimeSheet=$rowsall["Department"];
                     //$Qualification=$rowsall["Qualification"];
                     $Basic=$rowsall["Basic"];
                     $DA=$rowsall["DA"];
                     $Attendance_Allowance=$rowsall["Attendance_Allowance"];
                     $Production_Allowance=$rowsall["Production_Allowance"];
                     $Conv_Allowance=$rowsall["Conv_Allowance"];
                     $Tea_Allowance=$rowsall["Tea_Allowance"];
                     $Special_Allowance=$rowsall["Special_Allowance"];
                     $Medical_Allowance=$rowsall["Medical_Allowance"];
                     $Other_Allowance=$rowsall["Other_Allowance"];

                     $modifydate=$rowsall["modifydate"];
                     if($modifydate!="")
                     {
                         $modifydate=date('d-M-Y',strtotime($modifydate));
                     }

                     if($pre_id=="")
                     {
                                              ?>
                       <tr>
                          <td style="text-align: center;"><?php echo $id; ?></td>
                          <td><?php echo $Name; ?></td>
                          <td><?php echo $BranchName; ?></td>
                          <td><?php echo $Designation; ?></td>
                          <td style="text-align: center;"><?php echo $JoinDate; ?></td>
                          <td><?php echo $TimeSheet; ?></td>
                          <!--<td><?php echo $Qualification; ?></td>-->
                          <td style="text-align: right;"><?php echo $Basic; ?></td>
                          <td style="text-align: right;"><?php echo $DA; ?></td>
                          <td style="text-align: right;"><?php echo $Attendance_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Production_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Conv_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Tea_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Medical_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Other_Allowance; ?></td>
                          <td style="border-right: 1px solid #333;text-align: right;"><?php echo $modifydate; ?></td>
                      </tr>
                       <?php
                     }
                     else if($pre_id!="" && $pre_id!=$id)
                     {
                       ?>
                       <tr>
                          <td style="text-align: center;"><?php echo $id; ?></td>
                          <td><?php echo $Name; ?></td>
                          <td><?php echo $BranchName; ?></td>
                          <td><?php echo $Designation; ?></td>
                          <td style="text-align: center;"><?php echo $JoinDate; ?></td>
                          <td><?php echo $TimeSheet; ?></td>
                          <!--<td><?php echo $Qualification; ?></td>-->
                          <td style="text-align: right;"><?php echo $Basic; ?></td>
                          <td style="text-align: right;"><?php echo $DA; ?></td>
                          <td style="text-align: right;"><?php echo $Attendance_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Production_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Conv_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Tea_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Medical_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Other_Allowance; ?></td>
                          <td style="border-right: 1px solid #333;text-align: right;"><?php echo $modifydate; ?></td>
                      </tr>
                       <?php
                     }
                     $pre_id=$id;
                   }
           }
           else if($flag==0)
           {
                $sqlresult="";
                $branchname=trim($branchname);
                if($branchname!="")
                {
                    $sqlresult=mysql_query("select emp_id, Name, BranchName, Designation, JoinDate, Department,  Basic, DA, Attendance_Allowance, Production_Allowance, Conv_Allowance, Special_Allowance, Tea_Allowance, Medical_Allowance, Other_Allowance from db_employeemaster_log  where CompanyName='$company_name' and Designation='$designation' and BranchName='$branchname'  order by id desc");
                }
                else
                {
                    $sqlresult=mysql_query("select emp_id, Name, BranchName, Designation, JoinDate, Department,  Basic, DA, Attendance_Allowance, Production_Allowance, Conv_Allowance, Special_Allowance, Tea_Allowance, Medical_Allowance, Other_Allowance from db_employeemaster_log  where CompanyName='$company_name' and Designation='$designation'  order by id desc");
                }
                $pre_id="";
                 while($rowsall=mysql_fetch_array($sqlresult))
                   {
                     $id=$rowsall["emp_id"];
                     $Name=$rowsall["Name"];
                     $BranchName=$rowsall["BranchName"];
                     $Designation=$rowsall["Designation"];
                     $JoinDate=$rowsall["JoinDate"];
                     if($JoinDate!="")
                     {
                         $JoinDate=date('d-M-Y',strtotime($JoinDate));
                     }
                     $TimeSheet=$rowsall["Department"];
                     //$Qualification=$rowsall["Qualification"];
                     $Basic=$rowsall["Basic"];
                     $DA=$rowsall["DA"];
                     $Attendance_Allowance=$rowsall["Attendance_Allowance"];
                     $Production_Allowance=$rowsall["Production_Allowance"];
                     $Conv_Allowance=$rowsall["Conv_Allowance"];
                     $Tea_Allowance=$rowsall["Tea_Allowance"];
                     $Special_Allowance=$rowsall["Special_Allowance"];
                     $Medical_Allowance=$rowsall["Medical_Allowance"];
                     $Other_Allowance=$rowsall["Other_Allowance"];

                     $modifydate=$rowsall["modifydate"];
                     if($modifydate!="")
                     {
                         $modifydate=date('d-M-Y',strtotime($modifydate));
                     }

                     if($pre_id=="")
                     {
                                              ?>
                       <tr>
                          <td style="text-align: center;"><?php echo $id; ?></td>
                          <td><?php echo $Name; ?></td>
                          <td><?php echo $BranchName; ?></td>
                          <td><?php echo $Designation; ?></td>
                          <td style="text-align: center;"><?php echo $JoinDate; ?></td>
                          <td><?php echo $TimeSheet; ?></td>
                          <!--<td><?php echo $Qualification; ?></td>-->
                          <td style="text-align: right;"><?php echo $Basic; ?></td>
                          <td style="text-align: right;"><?php echo $DA; ?></td>
                          <td style="text-align: right;"><?php echo $Attendance_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Production_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Conv_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Tea_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Medical_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Other_Allowance; ?></td>
                          <td style="border-right: 1px solid #333;text-align: right;"><?php echo $modifydate; ?></td>
                      </tr>
                       <?php
                     }
                     else if($pre_id!="" && $pre_id!=$id)
                     {
                       ?>
                       <tr>
                          <td style="text-align: center;"><?php echo $id; ?></td>
                          <td><?php echo $Name; ?></td>
                          <td><?php echo $BranchName; ?></td>
                          <td><?php echo $Designation; ?></td>
                          <td style="text-align: center;"><?php echo $JoinDate; ?></td>
                          <td><?php echo $TimeSheet; ?></td>
                          <!--<td><?php echo $Qualification; ?></td>-->
                          <td style="text-align: right;"><?php echo $Basic; ?></td>
                          <td style="text-align: right;"><?php echo $DA; ?></td>
                          <td style="text-align: right;"><?php echo $Attendance_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Production_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Conv_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Tea_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Medical_Allowance; ?></td>
                          <td style="text-align: right;"><?php echo $Other_Allowance; ?></td>
                          <td style="border-right: 1px solid #333;text-align: right;"><?php echo $modifydate; ?></td>
                      </tr>
                       <?php
                     }
                     $pre_id=$id;
                     }
           }
                     ?>
          </tbody>
          </table>
<?php
    }

}


 ?>
