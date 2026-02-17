<?php  if(!isset($_SESSION))
        {
                session_start();
                //ob_start();
        }

?>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/bootstrap-responsive.css" rel="stylesheet">
    <link href="css/docs.css" rel="stylesheet">
    <link href="css/font.css" rel="stylesheet">
    <link href="css/jquery.autocomplete.css" rel="stylesheet">
    <link href="js/google-code-prettify/prettify.css" rel="stylesheet">

    <?php
    include("dbconnection.php");
    $username = $_SESSION["username"];
    $isAdmin = (strtoupper($username) == 'ADMIN' || strtoupper($username) == 'ADMINKNH');
    ?>

</head>

<div class="navbar navbar-inverse navbar-fixed-top">
  <div class="navbar-inner">
    <div class="container">
      <button type="button" class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
        <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
      </button>

      <a style="float:right;margin-top:10px;" href="index.php">
        <span style="font-weight: lighter; font-size: 14px;color: #FF3333">&nbsp;<b>Logout</b></span>
      </a>
      <a style="float:right;margin-top:10px;color:#FFFFFF;text-decoration:none;">
        <b><?php echo $_SESSION['COMPANY_NAME']; ?></b>|
      </a>

      <div class="nav-collapse collapse">
        <ul class="nav">

          <!-- Utility Always Visible -->
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>Utility</b> <b class="caret"></b></a>
            <ul class="dropdown-menu">
              <li><a href="homepage.php">Change Company</a></li>
              <li><a href="changeyear.php">Change Year</a></li>
              <li><a href="changemonth.php">Change Month</a></li>
              <li><a href="newmonth.php">New Month Creation</a></li>
              <li><a href="newyearcreation.php">New Year Creation</a></li>
              <li><a href="leaveadjust.php">Leave Adjustment</a></li>
              <li><a href="sal_upload_download.php">Salary Upload and Download</a></li>
            </ul>
          </li>

          <!-- Show Master only to ADMIN -->
          <?php if ($isAdmin) { ?>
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
          <?php } ?>

          <!-- Updation always shown -->
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>Updation</b><b class="caret"></b></a>
            <ul class="dropdown-menu">
              <li><a href="updatemonth.php">Data Updation Monthly</a></li>
              <li><a href="leaveupdation.php">Leave Updation</a></li>
              <li><a href="scriptemployee.php">CSV Updation</a></li>
            </ul>
          </li>

          <!-- Transaction -->
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>Transaction</b><b class="caret"></b></a>
            <ul class="dropdown-menu">
              <li><a href="dailyentryprev.php">Daily Entry </a></li>
               <li><a href="dailyentrynew.php">Daily Entry New</a></li>

              <li><a href="monthlydata.php">Monthly Data </a></li>
                            <li><a href="salaryincrement.php">Salary Increment Details</a></li>

              <?php if ($isAdmin || strtoupper($username) == 'USER1' || strtoupper($username) == 'USERT') { ?>
              <li><a href="dailyentrynew.php">Daily Entry New</a></li>
              <li><a href="outpassentry.php">Outpass Entry </a></li>
              <li><a href="monthlyattendance.php">Monthly Attendance </a></li>
              <li><a href="leavedetailsstscr.php">Leave Remarks</a></li>
              <?php } ?>
              <?php if ($isAdmin) { ?>
              <li><a href="advanceregister.php">Advance Register </a></li>
              <li><a href="salaryincrement.php">Salary Increment Details</a></li>
              <?php } ?>
            </ul>
          </li>

          <!-- Reports -->
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>Reports</b><b class="caret"></b></a>
            <ul class="dropdown-menu">
              <li><a href="employeemustorroll.php">Employee Mustor Roll</a></li>
              <li><a href="mustorroll.php">Mustor Roll</a></li>

              <?php if ($isAdmin) { ?>
              <li><a href="dailyentry_new_report.php">Daily Entry New</a></li>
              <li><a href="mbalance.php">CURRENT LEAVE BALANCE</a></li>
              <li><a href="overtimereport.php">Over Time Report</a></li>
              <li><a href="outpassreport.php">Out Pass Report</a></li>
              <li><a href="monthly_mustorroll.php">Mustor Roll year Wise</a></li>
              <?php } ?>

              <!-- Registers (only Monthly Wage Register shown to non-admin) -->
              <li class="dropdown-submenu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">Registers</a>
                <ul class="dropdown-menu">
                  <li><a href="monthlywagereg.php">Monthly Wage Register</a></li>
                                    <li><a href="salary_abstract.php">Abstract Main Report </a></li>

                  <li><a href="abstract_main.php">Abstract Report PF</a></li>
                  <?php if ($isAdmin) { ?>
                  <li><a href="monthlywagereg1.php">Monthly Wage Register 1</a></li>
                  <li><a href="monthlywagereg2.php">Monthly Wage Register 2</a></li>
                  <li><a href="monthlywagereg3.php">Monthly Wage Register 3</a></li>
                  <li><a href="leaveregister.php">Leave Register</a></li>
                  <li><a href="leaveregindividual.php">Leave Register Individual</a></li>
                  <li><a href="leave_vl_register.php">Leave VL Register</a></li>
                  <li><a href="leave_vlreg_individual.php">Leave Register VL Individual</a></li>
                  <li><a href="otregister.php">OT Register</a></li>
                  <li><a href="ltregister.php">LT Register</a></li>
                  <li><a href="bonusreg.php">Bonus Register</a></li>
                  <li><a href="companywagereg_ajax.php?branch=ALL&flag=0">Company Wage Register</a></li>
                  <li><a href="salaryregister.php">Salary Register </a></li>
                                    <li><a href="salary_abstract.php">Abstract Main Report </a></li>

                  <li><a href="abstract_main.php">Abstract Report PF</a></li>
                  <?php } ?>
                </ul>
              </li>

              <!-- Payslip -->
              <li class="dropdown-submenu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">Pay Slip</a>
                <ul class="dropdown-menu">
                  <li><a href="payslip.php">Pay Slip</a></li>
                  <?php if ($isAdmin) { ?>
                  <li><a href="payslipmail.php">Pay Slip Send Mail</a></li>
                  <li><a href="payslipselection.php">Pay Slip Selection</a></li>
                  <?php } ?>
                </ul>
              </li>


              <?php if (strtoupper($username) == 'ADMIN' || strtoupper($username) == 'ADMINKNH') { ?>
    <li class="dropdown-submenu">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Statement</a>
        <ul class="dropdown-menu">
            <li><a href="bankstatement.php">Bank Statement</a></li>
            <li><a href="proftaxreport.php">Professional Tax Statement 1</a></li>
            <li><a href="proftaxstmt.php">Professional Tax Statement 2</a></li>
            <li><a href="pfstatement.php">PF Statement Monthly</a></li>
            <li><a href="otstatement.php">OT Statement</a></li>
            <li><a href="ltstatement.php">LT Statement</a></li>   
            <li><a href="bonusstatement.php">Bonus Statement</a></li>
            <li><a href="bonusbankstatement.php">Bonus Bank Statement</a></li> 
        </ul>
    </li>
    <li><a href="pfcalculation.php">PF Calculation - Monthly</a></li>
    <li><a href="esicalculation.php">ESI Calculation - Monthly</a></li>
    <!-- <li><a href="form6ayearly.php">Form6A - Yearly</a></li> -->
    <li><a href="form7esisummary.php">Form7 ESI Summary</a></li>
    <li><a href="groupgratuity.php">Group Gratuity</a></li>
    <li><a href="edlireport.php">EDLI Gratuity</a></li>
    <li><a href="incomeform.php">Income Form</a></li>
    <li><a href="payrollindividual.php">Individual Income Tax Report</a></li>
    <li><a href="monthlyjvreport.php">Monthly JV Report</a></li>

    <li class="dropdown-submenu">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">MIS Reports</a>
        <ul class="dropdown-menu">
            <li><a href="monthlymisreport.php">Monthly MIS Report</a></li> 
            <li><a href="monthlymisreport_ajax.php?&branch=BELGAUM" target="_blank">Belgaum combined MIS Reports</a></li> 
            <li><a href="monthlymisreport_ajax.php?&branch=1" target="_blank">Gross Expense Reports</a></li> 
        </ul>
    </li>

    <li class="dropdown-submenu">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Other Reports</a>
        <ul class="dropdown-menu">
            <li><a href="salaryincrementreport.php">Salary increment Report</a></li>
            <li><a href="monthlybonusreport.php" target="_blank">Monthly Bonus Report</a></li>
            <li><a href="emp_set_det.php">Employee Settlement Details</a></li>
            <li><a href="emp_set_repo.php">Settlement report</a></li>
            <li><a href="otltreport.php">OT LT Report</a></li>
            <li><a href="otltsummery.php">OT LT Summery</a></li>
            <li><a href="salrep.php">Employee salary report</a></li>
            <li><a href="salarydiff.php">Salary Difference report</a></li>
            <li><a href="bankdetails.php">left Employee report</a></li>
        </ul>
    </li>

    <li><a href="leavecountreport.php">leave Earn report</a></li>
<?php } ?>

            </ul>
          </li>

          <!-- Management (only In-Out time Report if not admin) -->
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>Management</b><b class="caret"></b></a>
            <ul class="dropdown-menu">
              <?php if ($isAdmin) { ?>
              <li><a href="instruction.php">Instruction Notes</a></li>
              <li class="dropdown-submenu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">Reports</a>
                <ul class="dropdown-menu">
                  <li><a href="adjustment_work_report.php">Adjustment Work Report</a></li>
                  <li><a href="employee_details.php">Employee Details Report</a></li>
                  <li><a href="employee_salary.php">Employee Salary Report</a></li>
                  <li><a href="emp_sal_log.php">Employee Salary Log</a></li>
                  <li><a href="empsal_history.php">Employee Salary History</a></li>
                </ul>
              </li>
              <?php } ?>
              <li class="dropdown-submenu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">Financial Reports</a>
                <ul class="dropdown-menu">
                  <li><a href="inouttimereport.php">In-Out time Report</a></li>
                  <?php if ($isAdmin) { ?>
                  <li><a href="salwagesexps.php">Salary and Wages Expenses Report</a></li>
                  <li><a href="totwagesexp.php">Total Salary and Wages Expenses Report</a></li>
                  <li><a href="incometax_sal.php">TDS Projection Summery</a></li>
                  <li><a href="annualreturns.php">Annual Returns Report</a></li>
                  <li><a href="femaleworkingday.php">Female Working Day Report</a></li>
                  <li><a href="hyearret.php">Half Yearly Returns</a></li>
                  <li><a href="formno21.php">Form No. 21 Half Yearly Returns</a></li>
                  <?php } ?>
                </ul>
              </li>
            </ul>
          </li>

        </ul>
      </div>
    </div>
  </div>
</div>

</html>
