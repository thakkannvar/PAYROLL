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
        $sql2=mysql_query("select MAX(ID) as ID from db_bankmaster");
         if(mysql_num_rows($sql2)==1)
         {
            $row2=mysql_fetch_array($sql2);
            $ID=$row2['ID']+1;
            echo $ID;
         }
    }
    if($oper=="setfield")
    {
     $bank=$_REQUEST['bank'];
     $sql1=mysql_query("select * from db_bankmaster where Name='$bank'");
     if(mysql_num_rows($sql1)==1)
     {
        $row1=mysql_fetch_array($sql1);
        $ID=$row1['ID'];
        $Name=$row1['Name'];
        echo $ID."--".$Name;
     }

    }
    if($oper=="savedetails")
    {
     $modifybit=$_REQUEST['modifybit'];
     if($modifybit==0)
     {
     $bankid=$_REQUEST['bankid'];
     $bankname=$_REQUEST['bankname'];
     $sql3=mysql_query("insert into db_bankmaster(ID,Name,CompanyName)values('$bankid','$bankname','$company_name')");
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
     $bankid=$_REQUEST['bankid'];
     $bankname=$_REQUEST['bankname'];
     //echo "update db_categorymaster set CategoryName='$categoryname' where Sno='$categoryid'";
     $sql4=mysql_query("update db_bankmaster set Name='$bankname' where ID='$bankid'");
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