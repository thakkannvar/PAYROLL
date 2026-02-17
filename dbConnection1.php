<?php


  $link = mysql_connect('localhost','root','',false,196608);
  //$link = mysql_connect('192.168.1.98','lokaccess','a',false,196608);


	if(!$link)
	{
		die('Failed to connect to server: ' . mysql_error());
	}
    $db = mysql_select_db('payroll2014');
	if(!$db)
	{
		die("Unable to select database");
	}
?>