<?php
if(!isset($_SESSION))
{
    session_start();
    //ob_start();
}
$company_name=$_SESSION['COMPANY_NAME'];
$month=$_SESSION['MONTH'];
$year=$_SESSION['YEAR'];

include('dbconnection.php');
//******Askarali 08-Jan-2015
//Wants to Check All records and Update.
$sql1=mysql_query("select * from db_employeemaster");
$rows=mysql_num_rows($sql1);
if($rows>1)
{
  while($res1=mysql_fetch_array($sql1))
  {
            $id=$res1['id'];
            $egno=$res1['Employee_Gratuityno'];
            echo $egno."==";
            $egno=explode("/",$egno);
            if($egno[1]!='-' and $egno[1]!='' and $egno[1]!='0')
            {
            //echo $id."<<<RESULT>>>=".$egno[1];
              $q=mysql_query("update db_employeemaster set gno=".$egno[1]." where id='$id'");
              if($q)
              {
                echo "SUCCESS<br/>";
              }
              else
              {
                 echo "UPDATION FAILED-> update db_employeemaster set gno=".$egno[1]." where id='$id'<br/>";
              }
            }
            echo "<br/>";
  }//END OF while($res1=mysql_fetch_array($sql1))
  echo "success";
}
else
{
  echo "No Records Found To Update";
}
//***End of code- Askarali

?>