<?php
     include('dbconnection.php');
	if(!isset($_SESSION))
	{
				session_start();
                //ob_start();
    }
    $company_name=$_SESSION['COMPANY_NAME'];

    $sql3=mysql_query("delete from db_advanceregister where CompanyName='$company_name'");
    $sql1=mysql_query("select * from db_employeemaster where (MONTH(LeftDate)>='$month' and (YEAR(LeftDate)>='$year') OR EmpLeft=0) and CompanyName='$company_name' and Status='PMT' order by Name");
    $num1=mysql_num_rows($sql1);



      if($sql3)
      {
           for($i=1;$i<=$num1;$i++)
           {
             $empid=$_POST['textempid_'.$i];
             $name=$_POST['textname_'.$i];
             $deduction=$_POST['textdeduction_'.$i];
             $openingbalance=$_POST['textopnbal_'.$i];
             $voucherno=$_POST['voucherno_'.$i];
             $advamount=$_POST['advamount_'.$i];
             $dedamount=$_POST['textmdeduction_'.$i];
             $sql4=mysql_query("insert into db_advanceregister(id,Name,CompanyName,OpeningBalance,Deduction, voucherno,advamount,dedamount) values ('$empid','$name','$company_name','$openingbalance','$deduction','$voucherno','$advamount','$dedamount')");
            }

     }


             if($sql4)
              {
               ?>
               <script>
                 alert("Record saved successfully.");
                 window.location.href="advanceregister.php";
               </script>
               <?
              }
              else
              {
               ?>
               <script>
               alert("Could not save record.");
              window.location.href="advanceregister.php";
               </script>
               <?
              }
?>