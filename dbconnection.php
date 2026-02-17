<?php
 if(!isset($_SESSION))
        {
          session_start();
        }
$imporblank='';

  if($_SESSION["status"]=='PMT')
  {
   // $link = mysql_connect('192.168.1.98','lokaccess','a',false,196608);
     $link = mysql_connect('localhost','root','',false,196608);
      //echo "Server";
  }
  else if($_SESSION["status"]=='TMP')
  {
 //$link = mysql_connect('192.168.1.98','lokaccess','a',false,196608);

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

        //$db = mysql_select_db('payroll2014');
        if($_SESSION["status"]=='PMT')
        {
            $db = mysql_select_db('payroll2014'.$imporblank);
        }
        else
        {
           $db = mysql_select_db('payroll2014_tmp');
        }
    }
    else
    {
        if($_SESSION["status"]=='PMT')
        {
        $db = mysql_select_db('payroll'.$year.$imporblank);
        }
        else
        {
        $db = mysql_select_db('payroll'.$year.'_tmp'); 
        }
    }

	if(!$db)
	{

		die("Unable to select database1".$year);
	}
?>