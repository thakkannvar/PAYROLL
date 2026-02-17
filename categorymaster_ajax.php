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
        $sql2=mysql_query("select MAX(Sno) as Sno from db_categorymaster");
         if(mysql_num_rows($sql2)==1)
         {
            $row2=mysql_fetch_array($sql2);
            $Sno=$row2['Sno']+1;
            echo $Sno;
         }
    }
    if($oper=="setfield")
    {
     $category=$_REQUEST['category'];
     $sql1=mysql_query("select * from db_categorymaster where CategoryName='$category' and CompanyName='$company_name'");
     if(mysql_num_rows($sql1)==1)
     {
        $row1=mysql_fetch_array($sql1);
        $Sno=$row1['Sno'];
        $CategoryName=$row1['CategoryName'];
        echo $Sno."--".$CategoryName;
     }

    }
    if($oper=="savedetails")
    {
     $modifybit=$_REQUEST['modifybit'];
     if($modifybit==0)
     {
     $categoryid=$_REQUEST['categoryid'];
     $categoryname=$_REQUEST['categoryname'];
     $sql3=mysql_query("insert into db_categorymaster(Sno,CategoryName,CompanyName)values('$categoryid','$categoryname','$company_name')");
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
     $categoryid=$_REQUEST['categoryid'];
     $categoryname=$_REQUEST['categoryname'];
     //echo "update db_categorymaster set CategoryName='$categoryname' where Sno='$categoryid'";
     $sql4=mysql_query("update db_categorymaster set CategoryName='$categoryname' where Sno='$categoryid'");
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