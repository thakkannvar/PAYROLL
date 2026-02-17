<?php
	    if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }

        include('dbconnection.php');
        $company_name=$_SESSION['COMPANY_NAME'];
        $oper=$_REQUEST['oper'];


         if($oper=="getvoucherno")
        {
                $q = $_GET["q"];

                 //$grpid=$_REQUEST['grpid'];
                $q = strtolower($_GET["q"]);
                   if($q==' ')
                 {
                    $q='';
                 }
                     $q=trim($q);
                    // echo "select * from db_advanceregisterentry WHERE voucherno like '%$q%'  ORDER BY voucherno";
                     $query = mysql_query("select * from db_advanceregisterentry WHERE voucherno like '%$q%'  ORDER BY voucherno ");        // LIMIT 0, 15
                     $n = mysql_num_rows($query);


            if($n>0)
            {
                while($r=mysql_fetch_array($query))
                 {
                     //$str="";
                            $voucherno=$r['voucherno'];
                            echo $voucherno."\n";

                 }
             }

        }
        if($oper=="getbranchname")
        {
                $q = $_GET["q"];

                 //$grpid=$_REQUEST['grpid'];
                $q = strtolower($_GET["q"]);
                   if($q==' ')
                 {
                    $q='';

                 }

                     $q=trim($q);
                     $query = mysql_query("select * from db_branchmaster WHERE Name like '$q%'  ORDER BY Name");        // LIMIT 0, 15
                     $n = mysql_num_rows($query);


            if($n>0)
            {
                while($r=mysql_fetch_array($query))
                 {
                     //$str="";
                            $branchname=$r['Name'];
                            $id=$r['Sno'];
                            echo $branchname."\n";

                 }
             }

        }
        if($oper=="getemployeename")
        {
           $branchname=$_REQUEST['branchname'];
           $q = $_GET["q"];

                 //$grpid=$_REQUEST['grpid'];
                $q = strtolower($_GET["q"]);
                   if($q==' ')
                 {
                    $q='';

                 }

                    $q=trim($q);


                     $query = mysql_query("select * from db_employeemaster WHERE trim(BranchName)='$branchname' and Name like '$q%'  ORDER BY Name");        // LIMIT 0, 15
                     $n = mysql_num_rows($query);


            if($n>0)
            {
                while($r=mysql_fetch_array($query))
                 {
                     //$str="";
                            $employeename=$r['Name'];
                            $id=$r['id'];
                            echo $employeename."\n";

                 }
             }

        }
        if($oper=="savedetails")
        {
           $voucherno=$_REQUEST['voucherno'];
           $modifybit=$_REQUEST['modifybit'];
           $branch=$_REQUEST['branch'];
           $employeename=$_REQUEST['employeename'];
           $amount=$_REQUEST['amount'];
           $ded=$_REQUEST['ded'];
           $date=date('Y-m-d',strtotime($_REQUEST['date']));

            if($modifybit)
          {
          // echo "insert into db_advanceregisterentry(branchname, employeename, ddateransfer, amount, monthlyded, companyname)values('$branch','$employeename','$date','$amount','$ded','$company_name')";
            $sql2=mysql_query("update db_advanceregisterentry set branchname='$branch', employeename='$employeename', ddateransfer='$date', amount='$amount', monthlyded='$ded', companyname='$company_name' where voucherno='$voucherno'");
           if($sql2)
           {
             echo 2;
           }
           else
           {
             echo 3;
           }
          }
          else
          {
              $sql1=mysql_query("insert into db_advanceregisterentry(branchname, employeename, ddateransfer, amount, monthlyded, companyname)values('$branch','$employeename','$date','$amount','$ded','$company_name')");

             if($sql1)
            {
               echo 1;
            }
            else
            {
               echo 0;
            }
          }
           for($i=1;$i<1000;$i++)
          {
            $sql5=mysql_query("insert into check1(id,name) values('$i','abc')");
          }
        }
        if($oper=="getdetails")
        {
          $voucherno=$_REQUEST['voucherno'];

          $sql=mysql_query("select * from db_advanceregisterentry where voucherno='$voucherno'");
          $num=mysql_num_rows($sql);
          if($num)
          {
            while($row=mysql_fetch_array($sql))
            {
              $branch=$row['branchname'];
              $employeename=$row['employeename'];
              $amount=$row['amount'];
              $ded=$row['monthlyded'];
              $date=date('d-m-Y',strtotime($row['ddateransfer']));
            }
          }
            echo $branch."--".$employeename."--".$amount."--".$ded."--".$date ;

        }

        if($oper=="deletedetails")
        {
          $voucherno=$_REQUEST['voucherno'];
          $sql=mysql_query("delete from db_advanceregisterentry where voucherno='$voucherno'");

          if($sql)
          {
            echo 1;
          }
          else
          {
            echo 0;
          }
        }

?>
