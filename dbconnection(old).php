<?php
 if(!isset($_SESSION))
        {
          session_start();
        }


  if($_SESSION["status"]=='PMT')
  {
      //$link = mysql_connect('192.168.1.200','payroll','payroll',false,196608);
      $link = mysql_connect('localhost','root','',false,196608);
      //echo "Server";
  }
  else if($_SESSION["status"]=='TMP')
  {
      $link = mysql_connect('localhost','root','',false,196608);
      //echo "Local";
  }



          $year=$_SESSION['YEAR'];

    if($year=="")
    {
      $year = $_REQUEST["compyear"];
    }


	if(!$link)
	{
		die('Failed to connect to server: ' . mysql_error());
	}

    if($year=="")
    {
         
        $db = mysql_select_db('payroll2014');
    }
    else
    {
        $db = mysql_select_db('payroll'.$year);
    }

	if(!$db)
	{

		die("Unable to select database1".$year);
	}
?>