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
        $sql2=mysql_query("select MAX(Sno) as Sno from db_designationmaster");
         if(mysql_num_rows($sql2)==1)
         {
            $row2=mysql_fetch_array($sql2);
            $Sno=$row2['Sno']+1;
            echo $Sno;
         }
    }
    if($oper=="setfield")
    {
     $designation=$_REQUEST['designation'];
    //echo "select * from db_designationmaster where Name='$designation' and CompanyName='$company_name'";
     $sql1=mysql_query("select * from db_designationmaster where Name='$designation' and CompanyName='$company_name'");
     if(mysql_num_rows($sql1)==1)
     {
        $row1=mysql_fetch_array($sql1);
        $Sno=$row1['Sno'];
        $Name=$row1['Name'];
        echo $Sno."--".$Name;
     }

    }
    if($oper=="savedetails")
    {
     $modifybit=$_REQUEST['modifybit'];
     if($modifybit==0)
     {
     $designationid=$_REQUEST['designationid'];
     $designationname=$_REQUEST['designationname'];
     $sql3=mysql_query("insert into db_designationmaster(Sno,Name,CompanyName)values('$designationid','$designationname','$company_name')");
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
     $designationid=$_REQUEST['designationid'];
     $designationname=$_REQUEST['designationname'];
     $sql4=mysql_query("update db_designationmaster set Name='$designationname' where Sno='$designationid'");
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