<?php
    include('dbconnection.php');
    $currdate=date('Y-m-d');
	
	$emplyoeecheck=mysql_query("select id,CompanyName from db_employeemaster where leftdate is null OR leftdate='0000-00-00'");
	while($emplyoeecheckrow=mysql_fetch_array($emplyoeecheck))
	{
		$employee_id=$emplyoeecheckrow['id'];
		$companyname=$emplyoeecheckrow['CompanyName'];
		$sqllog=mysql_query("select max(id) as maxsno from db_empsalary_log");
	    $rowlog = mysql_fetch_array($sqllog);
	    $maxsnolog=$rowlog['maxsno']+1;
	    echo("insert into db_empsalary_log (id,emp_id,Name,Designation,Department,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,modifydate)select '$maxsnolog',id,Name,Designation,TimeSheet,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,'$currdate' from db_employeemaster where CompanyName='$companyname' and id='$employee_id'");
	    $sqlempbasic=mysql_query("insert into db_empsalary_log (id,emp_id,Name,Designation,Department,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,modifydate)select '$maxsnolog',id,Name,Designation,TimeSheet,CompanyName,BranchName,JoinDate,Basic,DA,Attendance_Allowance,Production_Allowance,Conv_Allowance,Special_Allowance,Tea_Allowance,Medical_Allowance,Other_Allowance,'$currdate' from db_employeemaster where CompanyName='$companyname' and id='$employee_id'");
	}
	if($sqlempbasic)
	{
		echo "Records Updated successfully";
	}
?>