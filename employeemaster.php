<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        include('dbconnection.php');
        $company_name=$_SESSION['COMPANY_NAME'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        //echo $user;
?>
<!DOCTYPE html>
<?

if((isset($_SESSION["username"])) && $_SESSION["username"]!="")
{

     ?>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Employee Master</title>

    <?include("menubar.php");?>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">


<div class="container">

<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Employee Master</h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
 <style>
        .aclear
        {
           clear:both;
        }
.textcombosmall 
{
    margin-right: 3px;
    width: 30px;
}
        .bor1
        {
               /* border-width: 1px;  */
              width: 220px;
              border-top-left-radius: 5px;
              border-top-right-radius: 5px;
              border-bottom-left-radius: 5px;
              border-bottom-right-radius: 5px;
                    /*  border:1px ;    */

                     /* border-style: groove; */

              padding: 10px;
                     /* margin-bottom: 6px;    */
             /* opacity: 0.9; */
              color: #000;
              background-color: #cccccc;
              position: absolute;
                    /* background-color:  #E5E5E5;   */
                  /*  border-color:#808080;    */
              border: 2px solid #006666;

              margin-left:80px;
              margin-top:-40px;
              height: auto;
        }
        .locateclass
        {
               /* border-width: 1px;  */
              width: 420px;
              border-top-left-radius: 5px;
              border-top-right-radius: 5px;
              border-bottom-left-radius: 5px;
              border-bottom-right-radius: 5px;
                    /*  border:1px ;    */

                     /* border-style: groove; */

              padding: 10px;
                     /* margin-bottom: 6px;    */
             /* opacity: 0.9; */
              color: #000;
              background-color: #cccccc;
              position: absolute;
                    /* background-color:  #E5E5E5;   */
                  /*  border-color:#808080;    */
              border: 2px solid #006666;

              margin-left:350px;
              margin-top:-180px;
              height: auto;
        }
        #closediv 
        {
          float:right;
          display:inline-block;
          padding:1px 1px;
          background: #ccc;
          color: red;
          cursor:pointer;
        }
 </style>
<?
       //echo "select * from  payroll$year.db_employeemaster where companyname='$company_name' and Status='$user' order by id";
       $sql1=mysql_query("select * from  payroll$year.db_employeemaster where companyname='$company_name' and Status='$user' order by id");
       $row1=mysql_fetch_array($sql1);
       $sno=$row1['sno'];
       //echo "SSno".$sno;
       $Status=$row1['Status'];
       $id=$row1['id'];
       $Name=$row1['Name'];
       $Father_Husband_Name=$row1['Father_Husband_Name'];
       $Nominee_Relation=$row1['Nominee_Relation'];
       $NomineeName=$row1['NomineeName'];
       $emp_tmp_pmt=$row1['emp_tmp_pmt'];
       $Nominee_BirthDate1=$row1['Nominee_BirthDate'];
       if($Nominee_BirthDate1=='1970-01-01')
       {
         $Nominee_BirthDate="";
       }
       else
       {
       $Nominee_BirthDate=date('Y-m-d',strtotime($Nominee_BirthDate1));
       }
       $Address=$row1['Address'];
       $Sex=$row1['Sex'];
       $City=$row1['City'];
       $State=$row1['State'];
       $PhoneNo=$row1['PhoneNo'];
       $Qualification=$row1['Qualification'];
       $Basic=$row1['Basic'];
       $DA=$row1['DA'];
       $WeeklyOff=$row1['WeeklyOff'];
       $Designation=$row1['Designation'];
       $Category=$row1['Category'];
       $Group=$row1['Group1'];
       $BirthDate1=$row1['BirthDate'];
       if($BirthDate1 == "1970-01-01")
       // $BirthDate=date('d-m-Y',strtotime($BirthDate1));
       {
         $BirthDate="";
       }
       else
       {
       $BirthDate=date('Y-m-d',strtotime($BirthDate1));
       }
       $JoinDate1=$row1['JoinDate'];
       if($JoinDate1 == "1970-01-01")
       {
         $JoinDate="";
       }
       else
       {
       $JoinDate=date('Y-m-d',strtotime($JoinDate1));
       }
       $LeftDate1=$row1['LeftDate'];
       $LeftDate1=date('Y-m-d',strtotime($LeftDate1));
       //$LeftDate1=date('d-m-Y',strtotime($LeftDate1));
       if($LeftDate1=='1970-01-01')
       {
         $LeftDate="";
       }
      /* else if($LeftDate1=='')
       {
          $LeftDate1='';
       }
       else
       {
       $LeftDate=date('d-m-Y',strtotime($LeftDate1));
       }*/
       $Employee_PFno=$row1['Employee_PFno'];
       $Employee_ESIno=$row1['Employee_ESIno'];
       $Employee_Gratuityno=$row1['Employee_Gratuityno'];
       $BankName=$row1['BankName'];
       $Bank_AccountNo=$row1['Bank_AccountNo'];
       $BranchName=$row1['BranchName'];
       $CompanyName=$row1['CompanyName'];
       $TimeSheet=$row1['TimeSheet'];
       $OpeningPL=$row1['OpeningPL'];
       $OpeningML=$row1['OpeningML'];
       $OpeningCL=$row1['OpeningCL'];
       $CreditPL=$row1['CreditPL'];
       $CreditML=$row1['CreditML'];
       $CreditCL=$row1['CreditCL'];
       $sql21=mysql_query("SELECT SUM(PL_leave) as EnjoyedPL FROM  payroll$year.monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];

       //CODE FOR LEAVE
       //echo " $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;  <br/>";
        $BalancePL=$OpeningPL + $CreditPL - $EnjoyedPL;

         $sql212=mysql_query("SELECT SUM(CL_leave) as EnjoyedCL FROM  payroll$year.monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row212=mysql_fetch_array($sql212);
       $EnjoyedCL=$row212['EnjoyedCL'];
        $BalanceCL=$OpeningCL + $CreditCL - $EnjoyedCL;

       


       //$EnjoyedPL=$row1['EnjoyedPL'];
       $EnjoyedML=$row1['EnjoyedML'];
       //$EnjoyedCL=$row1['EnjoyedCL'];
       //$BalancePL=$row1['BalancePL'];
       $BalanceML=$row1['BalanceML'];
       //$BalanceCL=$row1['BalanceCL'];


        $sql2121=mysql_query("SELECT SUM(VL_leave) as EnjoyedVL FROM  payroll$year.monthlychildattend WHERE id ='$id' and companyname='$company_name'");
       $row2121=mysql_fetch_array($sql2121);
       $EnjoyedVL=$row2121['EnjoyedVL'];
        $BalanceML=$OpeningML + $CreditML - $EnjoyedVL;

       $EmpLeft=$row1['EmpLeft'];
       $ESI_Exemption=$row1['ESI_Exemption'];

       if($ESI_Exemption=1)
       {
        $esinew='Unexempted ESI Deduction';
       }
       else
       {
        $esinew='Exempted ESI Deduction';
       }
       $Attendence_Type=$row1['Attendence_Type'];
       $Staff_Worker=$row1['Staff_Worker'];
       $Attendance_Allowance=$row1['Attendance_Allowance'];
       $Production_Allowance=$row1['Production_Allowance'];
       $Conv_Allowance=$row1['Conv_Allowance'];
       $Special_Allowance=$row1['Special_Allowance'];
       $Tea_Allowance=$row1['Tea_Allowance'];
       $Medical_Allowance=$row1['Medical_Allowance'];
       $Other_Allowance=$row1['Other_Allowance'];
       $totalallowance=$row1['Total_Allowance'];
       //$totalallowance=$Attendance_Allowance + $Production_Allowance + $Conv_Allowance + $Special_Allowance + $Tea_Allowance + $Medical_Allowance + $Other_Allowance;
       $PFExempt=$row1['PFExempt'];
       $GNO=$row1['GNO'];
       $Dispensary=$row1['Dispensary'];
       $leftdt=$row1['leftdt'];

       $uan=$row1['uan'];
       $aadhar=$row1['aadhar'];
       $bankbranch=$row1['bankbranch'];
       $ifsccode=$row1['ifsccode'];
       $panno=$row1['panno'];
?>
<div class="marketing">
<div class="hero-unit">
<div class="well">

     <input type="hidden" id="modify_deleteid" value='0'>
     <input type="hidden" id="save_modifybit" value='1'>

      <input type="hidden" id="modifyclkbit" value='0'>
      <input type="hidden" id="deleteclkbit" value='0'>
      <input type="hidden" id="todayshiddendate" value="<?echo date("d-m-Y")?>">
      <input type="hidden" id="deletebit" value='0'>
     <input type="hidden" id="company_name" value='<?echo $company_name;?>' >
      <input type="hidden" id="modifybit" value='0'>
      <input type="hidden" id="emphiddenid" value="<?php echo $row1['id'] ?>" >
<div class="row-fluid">
    <div class="span12" style="padding: 10px;">
        <div class="span4">
            <div class="control-group">
                <div class="span6"><label>Status</label></div>
                <div class="span3">
                     <select class="selectcombo" id="status" disabled="disabled" onchange="createemployeeid();" onkeypress="focustobranch(event);">
                        <option id="statusoption" value="<?echo $Status;?>"><?echo $Status;?></option>
                        <option value="-1">select</option>
                        <option value="<?echo $user;?>"><?echo $user;?></option>
                        <!--<option value="PMT">PMT</option>
                        <option value="TMP">TMP</option>-->
                    </select>
                </div>
             <div class="aclear"></div>
            </div>
            <div class="control-group">
                <div class="span6"><label>Employee ID</label></div>
                <div class="span3">
                    <input  type="text" id="employee_id" value="<?echo $id; ?>" >
                </div>
                <div class="aclear"></div>
            </div>

            <div class="control-group">
            <div class="span6"><label>Name</label></div>
            <div class="span5">
            <input  type="text" id="name" value="<?echo $Name; ?>" onkeypress="focustoaddress(event);" disabled="disabled">
            </div>

            <div class="aclear"></div>
            </div>

            <div class="control-group">
            <div class="span6"><label>Address</label></div>
            <div class="span6">
            <? $Address=htmlspecialchars($Address);
            ?>
            <textarea id="address" name="address" disabled="disabled" style="height: 0 auto;width: 0auto" onkeypress="focustoattndancetype(event);"><?echo $Address;?></textarea>
            </div>
            <div class="aclear"></div>
            </div>



</div>
<div class="span4">
 <div class="control-group">
                 <div class="span5"><label>Branch</label></div>
                <div class="span4">
               <input  type="text" id="branch" value="<?echo $BranchName; ?>" disabled="disabled" style="width:147px;" onkeypress="focustotimesheet(event);" onfocus="load('branch','employeemaster_ajax.php?oper=branchdropdown','branch1');">
                       <div>
                       <i class="icon-search"></i>
                       </div>
                </div>
                <div class="aclear"></div>
 </div>

 <div class="control-group">
                <div class="span5"><label>Time Sheet</label></div>
                <div class="span2">
            <input  type="text" id="timesheet" value="<?echo $TimeSheet; ?>" disabled="disabled" style="width:147px;" onkeypress="focustoname(event);" onfocus="loadtimesheet('timesheet','employeemaster_ajax.php?oper=timesheetdropdown','timesheet1');">
                       <div>
                       <i class="icon-search"></i>
                       </div>
                </div>
                <div class="aclear"></div>
</div>
 <div class="control-group">
                  <div class="span5"><label>PF Deduction</label></div>
            <div class="span3">
            <select class="selectcombo" id="pf_deduct"  onkeypress="focustosex(event);"  >
                    <option id="pf_deduct_option" value="<?echo $emp_tmp_pmt; ?>"><?echo $emp_tmp_pmt; ?></option>
                    <option value="-1">select</option>
                    <option value="Payable Salary">Payable Salary</option>
                    <option value="Basic+DA">Basic+DA</option>
            </select>
            </div>
                <div class="aclear"></div>
</div>
 <div class="control-group">
                  <div class="span5"><label>Attendance Type</label></div>
            <div class="span3">
            <select class="selectcombo" id="attendance_type" disabled="disabled" onkeypress="focustosex(event);"  >
                    <option id="attendance_type_option" value="<?echo $Attendence_Type; ?>"><?echo $Attendence_Type; ?></option>
                    <option value="-1">select</option>
                    <option value="DAILY">DAILY</option>
                    <option value="MONTHLY">MONTHLY</option>
            </select>
            </div>
                <div class="aclear"></div>
</div>

            <div class="control-group">
                <div class="span1"><label>Sex</label></div>
                <div class="span5">
                 <div class="row-fluid">
                        <label>
                             <input  class="span1" type="radio" onkeypress="focustostaffwork(event);" disabled="disabled" value="0" name="active_inactivebit" id="female" <? if($Sex == "F") { ?>  checked="checked" <? }?>>
                             Female
                             </label>

                             <label class="">
                              <input  class="span1" type="radio" onkeypress="focustostaffwork(event);" disabled="disabled" value="1" name="active_inactivebit" id="male" <? if($Sex == "M") { ?>  checked="checked" <? }?>>
                              Male
                              </label>
                 </div>
                </div>
            </div>
 <div class="control-group">
                <div class="span5"><label>Staff/Worker</label></div>
            <div class="span3">
            <input  type="text" id="staffworker" value="<?echo $Staff_Worker; ?>" disabled="disabled" onkeypress="checkstaffworker(this.value,event);" class="textcombosmall">
            </div>
                <div class="aclear"></div>
</div>
</div>


<div class="span3" style="border:solid 1px;padding:1px;">
<table>
<th>
<td>CL</td>
<td>VL</td>
<td>PL</td>
</th>
<tr>
<td>Opening</td>
<td><input  type="text"  id="openingpl" value="<?echo $OpeningPL; ?>" onkeypress="focustoopeningML(event);" disabled="disabled" class="textcombo-medium"></td>
<td><input  type="text"  id="openingml" value="<?echo $OpeningML; ?>" onkeypress="focustoopeningCL(event);" disabled="disabled" class="textcombo-medium"></td>
<td><input  type="text"  id="openingcl" value="<?echo $OpeningCL; ?>" onkeypress="focustocreditedPL(event);" disabled="disabled" class="textcombo-medium"></td>
</tr>
<tr>
<td>Credited</td>
<td><input  type="text"  id="creditedpl" value="<?echo $CreditPL; ?>" onkeypress="focustocreditedML(event);" disabled="disabled" class="textcombo-medium"></td>
<td><input  type="text"  id="creditedml" value="<?echo $CreditML; ?>" onkeypress="focustocreditedCL(event);" disabled="disabled" class="textcombo-medium"></td>
<td><input  type="text"  id="creditedcl" value="<?echo $CreditCL; ?>" onkeypress="focustoenjoyedPL(event);" disabled="disabled" class="textcombo-medium"></td>
</tr>
<tr>
<td>Enjoyed</td>
<td><input  type="text"  id="enjoyedpl" value="<?echo $EnjoyedPL; ?>" onkeypress="focustoenjoyedML(event);" disabled="disabled" class="textcombo-medium"></td>
<td><input  type="text"  id="enjoyedml" value="<?echo $EnjoyedVL; ?>" onkeypress="focustoenjoyedCL(event);" disabled="disabled" class="textcombo-medium"></td>
<td><input  type="text"  id="enjoyedcl" value="<?echo $EnjoyedCL; ?>" disabled="disabled" class="textcombo-medium" onkeypress="focustouan(event);"></td>
</tr>
<tr>
<td>Balance</td>
<td><input  type="text"  id="balancepl" value="<?echo $BalancePL; ?>" disabled="disabled" class="textcombo-medium"></td>
<td><input  type="text"  id="balanceml" value="<?echo $BalanceML; ?>" disabled="disabled" class="textcombo-medium"></td>
<td><input  type="text"  id="balancecl" value="<?echo $BalanceCL; ?>" disabled="disabled" class="textcombo-medium"></td>
</tr>
</table>
</div>
</div>
</div>


<div class="aclear">
</div>
<div class="row-fluid">
               <div class="span12">
                <div  class="span6">
                     <div class="control-group">
                        <div class="span4"><label>City</label></div>
                        <div class="span5">
                             <input  type="text" id="city" value="<?echo $City; ?>" onkeypress="focustostate(event);" disabled="disabled">
                        </div>
                        <div class="aclear"></div>
                    </div>
                    <div class="control-group">
                        <div class="span4"><label>State</label></div>
                        <div class="span5">
                            <input  type="text" id="state" value="<?echo $State; ?>" onkeypress="focustophoneno(event);" disabled="disabled">
                        </div>
                        <div class="aclear"></div>
                    </div>
                    <div class="control-group">
                        <div class="span4"><label>Phone No.</label></div>
                        <div class="span5">
                           <!-- <input  type="text" id="phoneno" id="defaultPopup">    -->
                            <input  type="text" id="phoneno" value="<?echo $PhoneNo; ?>" onkeypress="focustoqualification(event);" disabled="disabled">
                   <!-- Date: <input type="text" id="datepicker">     -->
                          <!--  <input type="text" class="{minDate: new Date()}"/>       -->
                        </div>
                        <div class="aclear"></div>
                    </div>
                    <div class="control-group">
                        <div class="span4"><label>Qualification</label></div>
                        <div class="span5">
                            <input  type="text" id="qualification" value="<?echo $Qualification; ?>" onkeypress="focustobasic(event);" disabled="disabled">
                        </div>
                        <div class="aclear"></div>
                    </div>
                    <div class="control-group">
                        <div class="span4"><label>Basic</label></div>
                        <div class="span5">
                            <input  type="text" id="basic" value="<?echo $Basic; ?>" onkeypress="checkbasic(event);" disabled="disabled">
                        </div>
                        <div class="aclear"></div>
                    </div>
                    <div class="control-group">
                        <div class="span4"><label>DA</label></div>
                        <div class="span5">
                             <input  id="da" type="text" value="<?echo $DA; ?>" onkeypress="checkda(event);" disabled="disabled">
                        </div>
                        <div class="aclear"></div>
                    </div>
                    <div class="control-group">
                    <div class="span4">
                    <input type="button" class="btn btn-primary" id="allown" onkeypress="allowance(event);" onclick="allowance(event);" value="Allowances">
                    </div>
                        <div class="span5">
                             <input  id="totalallowance" type="text" value="<?echo $totalallowance;?>"  disabled="disabled">
                        </div>

                       <!-- <div class="span2"><label>Allowances</label></div>-->
                        <div class="aclear"></div>
                    </div>
                    <div class="control-group">
                        <div class="span4"><label>Weekly Off</label></div>
                        <div class="span5">
                          <select class="selectcombo" id="weeklyoff" onkeypress="focustodesignation(event);" disabled="disabled" style="width: 140px;">
                              <option id="weeklyoff_option" value="<?echo $WeeklyOff; ?>"><?echo $WeeklyOff; ?></option>
                              <option value="-1"></option>
                              <option value="SUNDAY">SUNDAY</option>
                              <option value="MONDAY">MONDAY</option>
                              <option value="TUESDAY">TUESDAY</option>
                              <option value="WEDNESDAY">WEDNESDAY</option>
                              <option value="THURSDAY">THURSDAY</option>
                              <option value="FRIDAY">FRIDAY</option>
                              <option value="SATURDAY">SATURDAY</option>
                          </select>
                        </div>
                        <div class="aclear"></div>
                    </div>
                    <div class="control-group">
                        <div class="span4"><label>Designation</label></div>
                        <div class="span2">
                    <input  type="text" id="designation" onkeypress="focustocategory(event);" value="<?echo $Designation; ?>" disabled="disabled" style="width:147px;" onfocus="loaddesignation('designation','employeemaster_ajax.php?oper=designationdropdown','designation1');">
                       <div>
                       <i class="icon-search"></i>
                       </div>
                        </div>
                        <div class="aclear"></div>
                    </div>
                    <div class="control-group">
                        <div class="span4"><label>Category</label></div>
                        <div class="span4">
                <input  type="text" id="category" onkeypress="focustogroup(event);" value="<?echo $Category; ?>" disabled="disabled" style="width:147px;" onfocus="loadcategory('category','employeemaster_ajax.php?oper=categorydropdown','category1');">
                       <div>
                       <i class="icon-search"></i>
                       </div>
                        </div>
                         <div class="aclear"></div>
                    </div>
                    <div class="control-group">
                        <div class="span4"><label>Group</label></div>
                        <div class="span4">
                          <select class="selectcombo" id="group" onkeypress="focustojoindate(event);" disabled="disabled" style="width: 100px;">
                              <option id="group_option" value="<?echo $Group; ?>"><?echo $Group; ?></option>
                              <option value="-1"></option>
                              <option value="A">A</option>
                              <option value="B">B</option>
                              <option value="C">C</option>
                              <option value="D">D</option>
                              <option value="E">E</option>
                          </select>
                        </div>

                        <div class="span2"><label>Join Date</label></div>
                       <div class="span1">
                    <input  type="date" id=joindate onkeypress="focustobirthdate(event);" disabled="disabled" value="<?echo $JoinDate; ?>">
                     <!-- <a href="javascript:NewCal('joindate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a> -->
                       </div>
                       <div class="aclear"></div>


                    </div>
                </div>

             <!--   allowance pop up div    -->
               <div  class="bor1" id='allowancediv' style='display:none'>
                    <span id='closediv' onclick='closeallowancediv();'>x</span>
                   <div class="control-group">
                       <div class="span5"><label>Atten.Allown.</label></div>
                       <div class="span5">
                           <input  type="text"  id="attenallown" onkeypress="focustoprod(event);" value="<?echo $Attendance_Allowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span5"><label>Prod.Allown.</label></div>
                       <div class="span5">
                           <input  type="text"  id="prodallown" onkeypress="focustoconv(event);" value="<?echo $Production_Allowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span5"><label>Conv.Allown.</label></div>
                       <div class="span5">
                           <input  type="text"  id="convallown" onkeypress="focustosp(event);" value="<?echo $Conv_Allowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span5"><label>HRA Allown.</label></div>
                       <div class="span5">
                           <input  type="text"  id="spallown" onkeypress="focustotea(event);" value="<?echo $Special_Allowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span5"><label>Tea.Allown.</label></div>
                       <div class="span5">
                           <input  type="text"  id="teaallown" onkeypress="focustomedical(event);" value="<?echo $Tea_Allowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span5"><label>Medical.Allown.</label></div>
                       <div class="span5">
                           <input  type="text"  id="medicalallown" onkeypress="focustoother(event);" value="<?echo $Medical_Allowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span5"><label>Other.Allown.</label></div>
                       <div class="span5">
                           <input  type="text"  id="otherallown" onkeypress="focustoweeklyoff(event);" value="<?echo $Other_Allowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                  <!-- <div class="control-group">
                   <div id="loadallowance" class="btn btn-primary" onClick="loadallowance();">Ok</div>
                   <div class="aclear"></div>
                   </div>-->
                   </div>

          <!-- locate pop up div  -->
           <div  class="locateclass" id='locatediv' style='display:none'>
           <input type="text" id='locateid1' name='locateid1' onfocus="getsubcode('locateid1','employeemaster_ajax.php?oper=getsubcode','locateid');" onkeydown="focustolocate(event);" style="width:400px;" />
                   <div class="control-group" id='locatesearchid' name='locatesearchid'>
                      <select size="10" class="select-list" id="locateid" style="width:420px;" onkeydown="loadlocate(event);" onchange="setfield(this.value);">
                    <?
                        //echo "select * from  db_employeemaster where companyname='$company_name' and Status='$user' order by id";
                        $I=0;
                          $sql2=mysql_query("select * from  db_employeemaster where companyname='$company_name' and Status='$user' order by id");
                           while($row2=mysql_fetch_array($sql2))
                           {  $I=$I+1;
                    ?>
                        <option value="<? echo $row2['id'] ?>"><? echo $row2['Name'] ?>--<? echo $row2['id'] ?></option>

                <? }
                   ?>
                      </select>
                   <div class="aclear"></div>
                   </div>
                   <div class="control-group">
            <!--      <div id="loadlocate" class="btn btn-primary" onClick="loadlocate();">Ok</div> -->
                   <div class="aclear"></div>
                   </div>
           </div>
               <div  class="span6">
                   <div class="control-group">
                       <div class="span4"><label>Birth Date</label></div>
                       <div class="span5">
           <input  type="date" id=birthdate onkeypress="focustofathername(event);" disabled="disabled" value="<?echo $BirthDate; ?>">
                   <!--   <a href="javascript:NewCal('birthdate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a> -->
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span4"><label>Left Date</label></div>
                       <div class="span5">
                        <input  type="text" id="leftdate" disabled="disabled" placeholder=" mm / dd / yyyy " onfocus="(this.type='date')"
        onblur="(this.type='text')" value="<?echo $LeftDate; ?>">
                       <!--  <a href="javascript:NewCal('leftdate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a> -->
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span4"><label>Father / Husband Name</label></div>
                       <div class="span5">
                           <input  type="text" id="fathername" onkeypress="focustonomineerel(event);" value="<?echo $Father_Husband_Name; ?>" disabled="disabled">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span4"><label>Nominee Relation</label></div>
                       <div class="span5">
                           <input type="text" id="nomineerelation" onkeypress="focustonomineename(event);" value="<?echo $Nominee_Relation; ?>" disabled="disabled">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span4"><label>Nominee Name</label></div>
                       <div class="span5">
                           <input  type="text" id="nomineename" onkeypress="focustonomineebday(event);" value="<?echo $NomineeName; ?>" disabled="disabled">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span4"><label>Nominee Birth Date</label></div>
                       <div class="span5">
                        <input  type="date" id=nomineebirthdate onkeypress="focustopfno(event);" disabled="disabled" value="<?echo $Nominee_BirthDate; ?>">
                        <!-- <a href="javascript:NewCal('nomineebirthdate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a> -->
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span4"><label>PF No.</label></div>
                       <div class="span3">
                           <input  type="text" id="pfno" onkeypress="focustoesino(event);" value="<?echo $Employee_PFno; ?>" disabled="disabled">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span4"><label>ESI No.</label></div>
                       <div class="span3">
                           <input  type="text" id="esino" onkeypress="focustodispensary(event);"  value="<?echo $Employee_ESIno; ?>" disabled="disabled">
                       </div>

                       <div class="aclear"></div>
                   </div>
                                  <div class="control-group">
                        <div class="span4"><label>Unexempted/Exempted ESI</label></div>
                        <div class="span5">
                          <select class="selectcombo" id="unexm_esi" disabled="disabled" style="width: 200px;" >
                             <option id="unexm_esi_option" value="<?echo $ESI_Exemption; ?>"><?echo $esinew; ?></option>
                              <option value="-1"></option>
                              <option value="0">Exempted ESI Deduction</option>
                              <option value="1">Unexempted ESI Deduction</option>
                          </select>
                        </div>
                        <div class="aclear"></div>
                    </div>
                   <div class="control-group" style="width:500px;">
                       <div class="span4"><label>Gratuity No.</label></div>

                       <div class="span3">
                           <input  type="text" style="width:180px;" id="gratuityno" onkeypress="focustobankname(event);"  value="<?echo $GNO; ?>" disabled="disabled" >
                           <div class="span1"><label>Dispensary</label></div>
                           <input  type="text" style="width:90px;" id="dispensary" onkeypress="focustogratuityno(event);"  value="<?echo $Dispensary; ?>" disabled="disabled">
                       </div>

                       <div class="aclear"></div>
                     </div>







                    <div class="control-group">
                       <div class="span4"><label>Bank Name</label></div>
                       <div class="span2">
        <input  type="text" id="bankname" onkeypress="focustoaccno(event);" style="width: 270px;" value="<?echo $BankName; ?>" disabled="disabled" onfocus="loadbankname('bankname','employeemaster_ajax.php?oper=banknamedropdown','bankname1');">
                       <div>
                       <i class="icon-search"></i>
                       </div>
                       </div>
                        <div class="aclear"></div>
                   </div>
                    <div class="control-group">
                       <div class="span4"><label>Account No.</label></div>
                       <div class="span2">
                           <input  type="text" onkeypress="focustoopeningpl(event);" style="width: 150px;" id="accountno" value="<?echo $Bank_AccountNo; ?>" disabled="disabled" class="textcombo">
                       </div>
                        <div class="aclear"></div>
                   </div>
               </div>

           </div>

           </div>
           <div class="row-fluid">
                <div  class="span12">
                <div  class="span6">
                       <div class="span4"  style="float left"><label>Employee UAN No.</label></div>
                       <div class="span2"  style="float left">
                        <input  type="text" id="uan" name="uan" onkeypress="focustoaadhar(event);" style="width: 150px;" value="<?echo $uan; ?>" disabled="disabled">
                       <div>

                       </div>
                       </div>
                        <div class="aclear"></div>
                  </div>


                 <div  class="span6">
                       <div class="span4" style="float left"><label> Aadhar Card No.</label></div>
                       <div class="span2"  style="float left">
                        <input  type="text" id="aadhar" name="aadhar" onkeypress="focustobankbranch(event);" style="width: 150px;" value="<?echo $aadhar; ?>" disabled="disabled">
                       <div>

                       </div>
                       </div>
                        <div class="aclear"></div>
                </div>
             </div>
           </div>
             <div class="row-fluid">
                <div  class="span12">
                 <div  class="span6">
                       <div class="span4"  style="float left"><label>Bank Branch.</label></div>
                       <div class="span2"  style="float left">
                        <input  type="text" id="bankbranch" name="bankbranch" onkeypress="focustoifsccode(event);" style="width: 150px;" value="<?echo $bankbranch ; ?>" disabled="disabled">
                       <div>

                       </div>
                       </div>
                        <div class="aclear"></div>
                  </div>

                <div  class="span6">
                       <div class="span4" style="float left"><label> IFSC Code.</label></div>
                       <div class="span2"  style="float left">
                        <input  type="text" id="ifsc" name="ifsc" onkeypress="setfocussave(event);" style="width: 150px;" value="<?echo $ifsccode; ?>" disabled="disabled">
                       <div>

                       </div>
                       </div>
                        <div class="aclear"></div>
                </div>
            </div>
           </div>
          <div class="row-fluid">
              <div  class="span12">
                <div  class="span6">
                       <div class="span4" style="float left"><label> PAN NO. </label></div>
                       <div class="span2"  style="float left">
                        <input  type="text" id="panno" name="panno" onkeypress="setfocussave(event);" style="width: 150px;" value="<?echo $panno; ?>" disabled="disabled">
                       <div>

                       </div>
                       </div>
                        <div class="aclear"></div>
                </div>
              </div>
          </div>
<div class="aclear">
    <hr>
</div>




  <div class="aclear"></div>
                              <!--  style="width: 840px;"-->
</div>
<div class="btn-toolbar" style="width: 850px;">
               <input type="button" id="top" name="top" class="btn btn-primary" onClick="toprecord();" value="Top"/>
               <input type="button" id="next" name="next" class="btn btn-primary" onClick="nextrecord();" value="Next"/>
               <input type="button" id="previous" name="previous" class="btn btn-primary" onClick="previousrecord();" value="Previous"/>
               <input type="button" id="bottom" name="bottom" class="btn btn-primary" onClick="bottomrecord();" value="Bottom"/>
               <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editdetails();" value="Edit"/>
               <input type="button" id="addnew" name="addnew" class="btn btn-primary" onClick="addnew();" value="Add New"/>
               <input type="button" id="save" name="save" class="btn btn-primary1" onClick="savedetails();" value="Save" disabled="disabled"/>
               <input type="button" id="delete" name="delete" class="btn btn-primary2" onClick="deletedetails();" value="Delete"/>
               <input type="button" id="locate" name="locate" class="btn btn-primary" onClick="locate();" value="Locate"/>
               <input type="button" id="return" name="return" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Return"/>
               <input type="button" id="cancel" name="cancel" class="btn btn-primary" onClick="window.location.href='employeemaster.php';" value="Cancel"/>
</div>    <div class="aclear"></div>

</div>
</div>

<?include("footer.php");?>
</div>
      <script src="js/employeemaster.js"></script>
</body>
</html>
<?
}
else
{   ?>
      <script> window.location.href='index.php';    </script>

      <?
}
  ?>

