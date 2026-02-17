<?php
     include('dbconnection.php');
     $oper=$_REQUEST['oper'];
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
if($oper=='banknamedropdown')
{

      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_bankmaster WHERE Name LIKE '$q%' and CompanyName='$company_name'");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['ID'];
            $head=$r['Name'];
            echo"$head|$id\n";
          }
}


?>