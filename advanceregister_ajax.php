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
                $name=$_REQUEST['name'];
                 //$grpid=$_REQUEST['grpid'];
                $q = strtolower($_GET["q"]);
                   if($q==' ')
                 {
                    $q='';
                 }
                     $q=trim($q);
                    // echo "select * from db_advanceregisterentry WHERE voucherno like '%$q%'  ORDER BY voucherno";
                     $query = mysql_query("select * from db_advanceregisterentry WHERE voucherno like '%$q%' and employeename='$name' ORDER BY voucherno ");        // LIMIT 0, 15
                     $n = mysql_num_rows($query);


            if($n>0)
            {
                while($r=mysql_fetch_array($query))
                 {
                     //$str="";
                            $voucherno=$r['voucherno'];
                            $amount=$row['amount'];
                            $ded=$row['monthlyded'];
                            echo $voucherno."\n";
                          //  echo $amount."--".$ded;

                 }
             }
             else
             {
               echo "No Records Found";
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

              $amount=$row['amount'];
              $ded=$row['monthlyded'];

            }
          }
            echo $amount."--".$ded;

        }