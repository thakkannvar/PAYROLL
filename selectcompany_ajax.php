<?php
    if(!isset($_SESSION))
        {
          session_start();
        }
        $company=$_SESSION['COMPANY_NAME'];
     $oper = $_REQUEST["oper"];
     include('dbconnection.php');
     $selectt=$_REQUEST['selectt'];
     //echo "selectt:".$selectt."-------";
     $password=$_REQUEST['password'];
     $confirm=$_REQUEST['confirm'];
          //echo "select * from db_companymaster where companyname='$selectt'";
          $row=mysql_query("select * from db_companymaster where companyname='$selectt'");
          if(mysql_num_rows($row)==1)
          {
            $row1=mysql_fetch_array($row);
            $company_password=$row1['company_password'];

                 $pwdLen = strlen($company_password);
              	 $decr=$company_password;
                 /* for($i=0;$i<$pwdLen;$i++)
              	  {
                   $decr.=chr(ord($company_password[$i])-97);
                  } */
            /* unset($_SESSION['COMPANY_NAME']);   */
             if($password == $decr)
             {
             $_SESSION['COMPANY_NAME']=$selectt;
             //echo $selectt;
               echo 1;
             }
             else
             {
               echo "You entered password is wrong";
             }
        }

		if($oper=="companyhome")
		{
		 $flag=0;
         $compyear = $_REQUEST["compyear"];
         $month = $_REQUEST["month"];

          //echo "select MonthName from db_month where companyname='$company'";
         $sql2=mysql_query("select MonthName from db_month where companyname='$company'");
         $num2=mysql_num_rows($sql2);
         if($num2 > 0)
         {
             while($row2=mysql_fetch_array($sql2))
             {
               $MonthName=$row2['MonthName'];
               if($MonthName == $month)
               {
                   $_SESSION['YEAR']=$compyear;
                   $_SESSION['MONTH']=$month;
                   $flag=1;
               }
             }
         }
          echo $flag;
        }

		if($oper=="setyear")
		{
         $setcompyear = $_REQUEST["setcompyear"];
         $setmonth = $_REQUEST["setmonth"];
          unset($_SESSION['YEAR']);
          unset($_SESSION['MONTH']);
         $_SESSION['YEAR']=$setcompyear;
         $_SESSION['MONTH']=$setmonth;
        }
		if($oper=="setmonth")
		{
         $setmonth = $_REQUEST["setmonth"];
          unset($_SESSION['MONTH']);
         $_SESSION['MONTH']=$setmonth;
        }
?>