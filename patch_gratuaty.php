<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];

        //FILLING GRATUATY MUMBER IN Employee_gratuatyno table with number if not present

        $company_name=$_SESSION['COMPANY_NAME'];
        include('dbconnection.php');

         $year=$_SESSION['YEAR'];


         $sql=mysql_query("select * from db_employeemaster where companyname='ELEGANT OFFSET PRINTERS PVT.LTD.'");
         while($rs=mysql_fetch_array($sql))
         {
           $egno=$rs['Employee_Gratuityno'];
           $id=$rs['id'];
           $name=$rs['Name'];

           $gno=explode("/",$egno);
           if($gno[1]=="" && $gno[0]!="-")
           {
             $new_gno="503000253/".$gno[0];
             //echo "update db_employeemaster set Employee_Gratuityno='".$new_gno."' where companyname='ELEGANT OFFSET PRINTERS PVT.LTD.' and id='$id' and name='$name'";

             $sql1=mysql_query("update db_employeemaster set Employee_Gratuityno='".$new_gno."' where companyname='ELEGANT OFFSET PRINTERS PVT.LTD.' and id='$id' and name='$name'");

             if(!$sql1)
             {
               echo "UPDATION FAILED->> update db_employeemaster set Employee_Gratuityno='".$new_gno."' where companyname='ELEGANT OFFSET PRINTERS PVT.LTD.' and id='$id' and name='$name'";
             }
             //echo "503000252/".$gno[0]."<br/>";
              echo "<br/>";
           }
           else
           {

           }
         }



?>