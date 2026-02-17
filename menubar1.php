<?php
/*	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }*/

?>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/bootstrap-responsive.css" rel="stylesheet">
    <link href="css/docs.css" rel="stylesheet">
    <link href="css/jquery.autocomplete.css" rel="stylesheet">
    <link href="js/google-code-prettify/prettify.css" rel="stylesheet">
 
    <?include("dbconnection1.php");?>


    </head>

    <div class="navbar navbar-inverse navbar-fixed-top">
      <div class="navbar-inner">
        <div class="container">
          <button type="button" class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>

           <a  style="float:right;margin-top:10px;" href="index.php"><span style="font-weight: lighter; font-size: 14px;color: #FF3333">&nbsp;<b>Logout</b></span> </a>
             <a style="float:right;margin-top:10px;color:#FFFFFF;text-decoration:none;" ><b><?php echo $_SESSION['COMPANY_NAME'];?></b>|</a>


          <div class="nav-collapse collapse">
            <ul class="nav">
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>Utility</b> <b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <li><a href="homepage.php">Change Company</a></li>
                    <li><a href="changeyear.php">Change Year</a></li>
                    <li><a href="changemonth.php">Change Month</a></li>
                   <li><a href="newmonth.php">New Month Creation</a></li>
                   <li><a href="newyearcreation.php">New Year Creation</a></li>
                   <li><a href="leaveadjust.php">Leave Adjustment</a></li>
                   <li ><a href="sal_upload_download.php">Salary Upload and Download</a></li>
                </ul>
              </li>
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>Master</b><b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <li><a href="employeemaster.php">Employee Master </a></li>
                    <li><a href="designationmaster.php">Designation Master </a></li>
                    <li><a href="statemaster.php">State Master </a></li>
                    <li><a href="branchmaster.php">Branch Master</a></li>
                    <li><a href="categorymaster.php">Category Master </a></li>
                    <li><a href="bankmaster.php">Bank Master</a></li>
                    <li><a href="timesheetmaster.php">Time sheet Master</a></li>
                    <li><a href="holidaymaster.php">Holiday Master</a></li>
                    <li><a href="professiontaxmaster.php">Profession Tax Master</a></li>
                    <li><a href="companymaster.php">Company Master</a></li>
                    <li><a href="companystandard.php">Company Standard Deductions</a></li>
                    <li><a href="usermaster.php">User Master</a></li>
                </ul>
              </li>
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>Updation</b><b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <li><a href="updatemonth.php">Data Updation Monthly</a></li>
                    <li><a href="leaveupdation.php">Leave Updation</a></li>
                </ul>
              </li>
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>Transaction</b><b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <li><a href="dailyentryprev.php">Daily Entry </a></li>
                    <li><a href="monthlyattendance.php">Monthly Attendance </a></li>
                    <li><a href="monthlydata.php">Monthly Data </a></li>
                    <li><a href="advanceregister.php">Advance Register </a></li>
                </ul>
              </li>
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>Reports 1</b><b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <li><a href="employeemustorroll.php">Employee Mustor Roll</a></li>
                    <li><a href="balance.php">CURRENT LEAVE BALANCE</a></li>
                    <li><a href="mustorroll.php">Mustor Roll</a></li>
                    <li><a href="payslip.php">Pay Slip</a></li>
                    <li><a href="payslipselection.php">Pay Slip Selection</a></li>
                    <li><a href="monthlywagereg.php">Monthly Wage Register</a></li>
                     <li><a href="monthlywagereg1.php">Monthly Wage Register 1</a></li>
                     <li><a href="monthlywagereg2.php">Monthly Wage Register 2</a></li>
                     <li><a href="monthlywagereg3.php">Monthly Wage Register 3</a></li>
                    <li><a href="bankstatement.php">Bank Statement</a></li>
                    <li><a href="leaveregister.php">Leave Register</a></li>
                    <li><a href="leaveregindividual.php">Leave Register Individual</a></li>
                    <li><a href="proftaxreport.php">Professional Tax Statement 1</a></li>
                    <li><a href="proftaxstmt.php">Professional Tax Statement 2</a></li>
                    <li><a href="pfcalculation.php">PF Calculation - Monthly</a></li>
                    <li><a href="esicalculation.php">ESI Calculation - Monthly</a></li>
                    <li><a href="pfstatement.php">PF Statement Monthly</a></li>
                    <li><a href="otstatement.php">OT Statement</a></li>
                    <li><a href="ltstatement.php">LT Statement</a></li>
                    <li><a href="otregister.php">OT Register</a></li>
                    <li><a href="ltregister.php">LT Register</a></li>
                    <li><a href="form6ayearly.php">Form6A - Yearly</a></li>
                </ul>
              </li>
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>Reports 2</b><b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <li><a href="form6areconcil.php">Form6A - Bank Reconcillation</a></li>
                    <li><a href="form3aall.php">Form3A All</a></li>
                    <li><a href="form3aselected.php">Form3A Selected</a></li>
                    <li><a href="form7esidetails.php">Form7 ESI Details</a></li>
                    <li><a href="form7esisummary.php">Form7 ESI Summary</a></li>
                    <li><a href="groupgratuity.php">Group Gratuity</a></li>
                    <li><a href="bonusreg.php">Bonus Register</a></li>
                    <li><a href="bonusstatement.php">Bonus Statement</a></li>
                    <li><a href="form12a.php">Form12a</a></li>
                    <li><a href="form7if.php">Form NO 7(IF)</a></li>
                    <li><a href="incomeform.php">Income Form</a></li>
                    <li><a href="bonusbankstatement.php">Bonus Bank Statement</a></li>
                    <!--<li><a href="wagereg15days.php">Wage Register(For 15 days)</a></li> -->
                    <!--<li><a href="empdetails1.php">Employee Details</a></li>-->
                    <!--<li><a href="empdetails2.php">Employee Details 2</a></li>-->
                    <li><a href="payrollindividual.php">Individual Income Tax Report</a></li>
                    <!--<li><a href="adjustment_work_report.php">Adjustment Work Report</a></li>
                    <li><a href="employee_details.php">Employee Details Report</a></li>
                    <li><a href="employee_salary.php">Employee Salary Report</a></li>
                    <li><a href="emp_sal_log.php">Employee Salary Log</a></li>-->
                </ul>
              </li>
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>Management</b><b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <li ><a href="instruction.php">Instruction Notes</a></li>

                    <li class="dropdown-submenu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Reports</a>
                         <ul class="dropdown-menu">
                            <li ><a href="adjustment_work_report.php">Adjustment Work Report</a></li>
                            <li><a href="employee_details.php">Employee Details Report</a></li>
                            <li><a href="employee_salary.php">Employee Salary Report</a></li>
                            <li><a href="emp_sal_log.php">Employee Salary Log</a></li>
                            <li><a href="empsal_history.php">Employee Salary History</a></li>
                            <!-- <li><a href="empmonthlyreport.php">Employees Monthly Report</a></li> -->
                         </ul>
                    </li>
                    <li class="dropdown-submenu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Financial Reports</a>
                         <ul class="dropdown-menu">
                            <li ><a href="inouttimereport.php">In-Out time Report</a></li>
                            <li ><a href="salwagesexps.php">Salary and Wages Expenses Report</a></li>
                            <li ><a href="totwagesexp.php">Total Salary and Wages Expenses Report</a></li>
                            <li ><a href="incometax_sal.php">TDS Projection Summery</a></li>
                            <li><a href="annualreturns.php">Annual Returns Report</a></li>
                            <li><a href="femaleworkingday.php">Female Working Day Report</a></li>
                            <li><a href="hyearret.php">Half Yearly Returns</a></li>
                            <li><a href="formno21.php">Form No. 21 Half Yearly Returns</a></li>
                         </ul>
                    </li>

                </ul>
              </li>
<!--              <li class="">
                <a href="index.php">Exit</a>
              </li>-->
            </ul>
          </div>
        </div>
      </div>
    </div>


    </html>