<?php

$link = mysql_connect('localhost','root','',false,196608);

	if(!$link)
	{
		die('Failed to connect to server: ' . mysql_error());
	}
    else
    {
      echo "connect";
    }

 $sqll=mysql_query("select Credit_ToNExtYear,id from payroll2018_tmp.form14");
 if($sqll)
 {
    while($row=mysql_fetch_array($sqll))
    {
      $cr=$row['Credit_ToNExtYear'];
      $id=$row['id'];

      $sql11=mysql_query("update payroll2019_tmp.db_employeemaster set CreditPL='$cr' where id='$id'")  ;
      echo "update payroll2019_tmp.db_employeemaster set CreditPL='$cr' where id='$id'";
    }

 }

 ?>