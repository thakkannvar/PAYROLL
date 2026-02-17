<?php
     include('dbconnection.php');
     $companyname=$_REQUEST['companyname'];

    $oper=$_REQUEST['oper'];

if($oper=="setfield")
{
          $row=mysql_query("select * from db_companymaster where companyname='$companyname';");
          if(mysql_num_rows($row)==1)
          {
            $row1=mysql_fetch_array($row);
           /* $str="";*/
            $companyname=$row1['companyname'];
            $shortname=$row1['shortname'];
            $city=$row1['city'];
            $state=$row1['state'];
            $phoneno=$row1['phoneno'];
            $kst=$row1['kst'];
            $cst=$row1['cst'];
            $pfno=$row1['pfno'];
            $esino=$row1['esino'];
            $proftaxno=$row1['proftaxno'];
            $company_password=$row1['company_password'];
            $address=$row1['address'];
            $occupier=$row1['occupier'];
            $manager=$row1['manager'];


      /*      $pass=$row1['epassword'];
              $pwdLen = strlen($pass);
              	 $decr="";
              	 for($i=0;$i<$pwdLen;$i++)
              	 {
              	    $decr=$decr.chr(ord($pass{$i})-2);
              	 }
            $str.="$--$".$decr;*/
               $pwdLen = strlen($company_password);
              	 $decr="";
                  for($i=0;$i<$pwdLen;$i++)
              	{
                   $decr.=chr(ord($company_password[$i])-97);
                  }
            echo $companyname."<###>".$shortname."<###>".$city."<###>".$state."<###>".$phoneno."<###>".$kst."<###>".$cst."<###>".$pfno."<###>".$esino."<###>".$proftaxno."<###>".$decr."<###>".$address."<###>".$occupier."<###>".$manager;
           }
}
if($oper=="savedetails")
{
        $modflag=$_REQUEST['modflag'];
        if($modflag==0)
        {
        $compname=$_REQUEST['compname'];
        $address=$_REQUEST['address'];
        $shortname=$_REQUEST['shortname'];
        $city=$_REQUEST['city'];
        $state=$_REQUEST['state'];
        $phoneno=$_REQUEST['phoneno'];
        $kstno=$_REQUEST['kstno'];
        $cst=$_REQUEST['cst'];
        $pfno=$_REQUEST['pfno'];
        $esino=$_REQUEST['esino'];
        $proftaxno=$_REQUEST['proftaxno'];
        $password=$_REQUEST['password'];
        $occupier=$_REQUEST['occupier'];
        $manager=$_REQUEST['manager'];


                 $pwdLen = strlen($password);
              	 $decr="";
                  for($i=0;$i<$pwdLen;$i++)
              	{
                   $decr.=chr(ord($password[$i])+97);
                  }

         $sql1=mysql_query("insert into db_companymaster(companyname,shortname,city,state,phoneno,kst,cst,pfno,esino,proftaxno,company_password,address,occupier,manager)values('$compname','$shortname','$city','$state','$phoneno','$kstno','$cst','$pfno','$esino','$proftaxno','$decr','$address','$occupier','$manager')");

         if($sql1)
         {
           echo "Record saved successfully.";
         }
         else
         {
           echo "Could not save.";
         }
  }
  else
  {
        $compname=$_REQUEST['compname'];
        $address=$_REQUEST['address'];
        $shortname=$_REQUEST['shortname'];
        $city=$_REQUEST['city'];
        $state=$_REQUEST['state'];
        $phoneno=$_REQUEST['phoneno'];
        $kstno=$_REQUEST['kstno'];
        $cst=$_REQUEST['cst'];
        $pfno=$_REQUEST['pfno'];
        $esino=$_REQUEST['esino'];
        $proftaxno=$_REQUEST['proftaxno'];
        $password=$_REQUEST['password'];
        $occupier=$_REQUEST['occupier'];
        $manager=$_REQUEST['manager'];


                 $pwdLen = strlen($password);
              	 $decr="";
                  for($i=0;$i<$pwdLen;$i++)
              	{
                   $decr.=chr(ord($password[$i])+97);
                  }
   $sql2=mysql_query("update db_companymaster set shortname='$shortname',city='$city',state='$state',phoneno='$phoneno',kst='$kstno',cst='$cst',pfno='$pfno',esino='$esino',proftaxno='$proftaxno',company_password='$decr',address='$address',occupier='$occupier',manager='$manager' where companyname='$compname'");

         if($sql2)
         {
           echo "Record updated successfully.";
         }
         else
         {
           echo "Could not update.";
         }
  }
}

elseif($oper=='dropdown')
{

      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_statemaster WHERE statename LIKE '$q%'");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['stateid'];
            $head=$r['statename'];
            echo"$head|$id\n";
          }


}

?>