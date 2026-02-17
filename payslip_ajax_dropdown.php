<?php
     include('dbconnection.php');

    $oper=$_REQUEST['oper'];
  	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	  }
    $company_name=$_SESSION['COMPANY_NAME'];
    $user = $_SESSION['status'];
    $month=$_SESSION['MONTH'];
    $year=$_SESSION['YEAR'];

if($oper=='empdropdown')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_employeemaster WHERE Name LIKE '$q%' and CompanyName='$company_name' and Status='$user' and (MONTH(LeftDate)>='$month' and YEAR(LeftDate)>='$year') OR EmpLeft=0 order by name");
      while($r=mysql_fetch_array($query))
      {
        $sno=$r['Sno'];
        $head=$r['Name'];
        $id=$r['id'];
        echo"$head ---- $id|$id\n";
      }
}
?>