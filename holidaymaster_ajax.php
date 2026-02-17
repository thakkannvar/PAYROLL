<?php

if(!isset($_SESSION))
{
  session_start();
  //ob_start();
}
$company_name=$_SESSION['COMPANY_NAME'];

include('dbconnection.php');
///include('dbconnection1.php');

$oper=$_REQUEST['oper'];

if($oper=="adddetails")
{
  $sql2=mysql_query("select MAX(Sno) as Sno from db_holidaymaster");
  if(mysql_num_rows($sql2)==1)
  {
    $row2=mysql_fetch_array($sql2);
    $Sno=$row2['Sno']+1;
    echo $Sno;
  }
}

if($oper=="setfield")
{
  $holiday=$_REQUEST['holiday'];
  $sql1=mysql_query("select * from db_holidaymaster where trim(upper(Desc1))=trim(upper('$holiday')) and Companyname='$company_name'  ");


  if(mysql_num_rows($sql1) >= 1)
  {
    $row1=mysql_fetch_array($sql1);
    $Sno=$row1['Sno'];
    $Holiday=$row1['Holiday'];
    $Holiday1=date('d-m-Y',strtotime($Holiday));
    $Desc=$row1['Desc1'];
    $Statename=$row1['Statename'];
    echo $Sno."--".$Holiday1."--".$Desc."--".$Statename;
  }
}

if($oper=="savedetails")
{
  $modifybit=$_REQUEST['modifybit'];
  if($modifybit==0)
  {
    $holidayid=$_REQUEST['holidayid'];
    $holidaydate=$_REQUEST['holidaydate'];
    $holidaydate1=date('Y-m-d',strtotime($holidaydate));
    $description=$_REQUEST['description'];
    $Statename=$_REQUEST['statename'];
    $sql3=mysql_query("insert into db_holidaymaster(Sno,Holiday,Desc1,Companyname,Statename)values('$holidayid','$holidaydate1','$description','$company_name','$Statename')");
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
    $holidayid=$_REQUEST['holidayid'];
    $holidaydate=$_REQUEST['holidaydate'];
    $holidaydate1=date('Y-m-d',strtotime($holidaydate));
    $description=$_REQUEST['description'];
    $Statename=$_REQUEST['statename'];
    $sql4=mysql_query("update db_holidaymaster set Holiday='$holidaydate1',Desc1='$description',Statename='$Statename' where Sno='$holidayid'");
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