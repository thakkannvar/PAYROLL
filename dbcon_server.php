<?php

   $conserver = mysql_connect('192.168.0.3','root','',false,196608) or die('Failed to connect to server: ' . mysql_error());
   if($conserver)
   {
     $dbserver = mysql_select_db('payroll_updown') or die("Unable to select database!");
   }

?>