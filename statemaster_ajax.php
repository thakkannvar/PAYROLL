<?php
     include('dbconnection.php');
     $oper=$_REQUEST['oper'];
    if($oper=="adddetails")
    {
        $sql2=mysql_query("select MAX(stateid) as stateid from db_statemaster");
         if(mysql_num_rows($sql2)==1)
         {
            $row2=mysql_fetch_array($sql2);
            $Sno=$row2['stateid']+1;
            echo $Sno;
         }
    }
    if($oper=="setfield")
    {
     $state=$_REQUEST['state'];
     $sql1=mysql_query("select * from db_statemaster where statename='$state'");
     if(mysql_num_rows($sql1)==1)
     {
        $row1=mysql_fetch_array($sql1);
        $stateid=$row1['stateid'];
        $statename=$row1['statename'];
        echo $stateid."--".$statename;
     }

    }
    if($oper=="savedetails")
    {
     $modifybit=$_REQUEST['modifybit'];
     if($modifybit==0)
     {
     $stateid=$_REQUEST['stateid'];
     $statename=$_REQUEST['statename'];
     $sql3=mysql_query("insert into db_statemaster(stateid,statename)values('$stateid','$statename')");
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
     $stateid=$_REQUEST['stateid'];
     $statename=$_REQUEST['statename'];
     $sql4=mysql_query("update db_statemaster set statename='$statename' where stateid='$stateid'");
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