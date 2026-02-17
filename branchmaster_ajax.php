<?php
	    if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
     include('dbconnection.php');
     $oper=$_REQUEST['oper'];
    if($oper=="adddetails")
    {
        $sql2=mysql_query("select MAX(Sno) as Sno from db_branchmaster");
         if(mysql_num_rows($sql2)==1)
         {
            $row2=mysql_fetch_array($sql2);
            $Sno=$row2['Sno']+1;
            echo $Sno;
         }
    }
    if($oper=="setfield")
    {
     $branch=$_REQUEST['branch'];
     $sql1=mysql_query("select * from db_branchmaster where Name='$branch' and CompanyName='$company_name'");
     if(mysql_num_rows($sql1)==1)
     {
        $row1=mysql_fetch_array($sql1);
        $Sno=$row1['Sno'];
        $Name=$row1['Name'];
        $ShortName=$row1['ShortName'];
        echo $Sno."--".$Name."--".$ShortName;
     }

    }
    if($oper=="savedetails")
    {
     $modifybit=$_REQUEST['modifybit'];
     if($modifybit==0)
     {
     $branchid=$_REQUEST['branchid'];
     $branchname=$_REQUEST['branchname'];
     $shortname=$_REQUEST['shortname'];
     $sql3=mysql_query("insert into db_branchmaster(Sno,Name,ShortName,CompanyName)values('$branchid','$branchname','$shortname','$company_name')");
     if($sql3)
     {
       echo "Record saved successfully.";
     }
     else
     {
       echo "Could not save record.";
     }
     }
     else if($modifybit==1)
     {
     $branchid=$_REQUEST['branchid'];
     $branchname=$_REQUEST['branchname'];
     $shortname=$_REQUEST['shortname'];
     $sql4=mysql_query("update db_branchmaster set Name='$branchname',ShortName='$shortname' where Sno='$branchid'");
     if($sql4)
     {
       echo "Record updated successfully.";
     }
     else
     {
       echo "Could not update record.";
     }
     }
    }
?>