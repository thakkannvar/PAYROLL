<?php
     include('dbconnection.php');

	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
     $oper=$_REQUEST['oper'];
    if($oper=="setfield")
    {
     $selectproftax=$_REQUEST['selectproftax'];
     $sql12=mysql_query("delete from temp_proftaxmaster");
     $sql1=mysql_query("select * from db_proftaxmaster where BranchName='$selectproftax' order by BranchName");
     ?><table class="table">
     <tr><th>Branch Name</th>
     <th>Slab From</th>
     <th>Slab To</th>
     <th>Amount</th></tr><?
     $i=1;
     while($row1=mysql_fetch_array($sql1))
     {
        $BranchName=$row1['BranchName'];
        $Slabfrom=$row1['Slabfrom'];
        $Slabto=$row1['Slabto'];
        $Amount=$row1['Amount'];
        $statename=$row1['statename'];
        ?><tr onclick="assign('<?echo $i;?>','<?echo $BranchName;?>')">
        <td><?echo $BranchName;?></td>
        <td><?echo $Slabfrom;?></td>
        <td><?echo $Slabto;?></td>
        <td><?echo $Amount;?></td>
        </tr>
        <?

        $sqlinsert=mysql_query("insert into temp_proftaxmaster(BranchName,Slabfrom,Slabto,Amount,statename,setfieldbit)values('$BranchName','$Slabfrom','$Slabto','$Amount','$statename','1')");
         $i++;
     }
      ?></table> <?

    }
    if($oper=="adddetails")
    {
     $sql12=mysql_query("delete from temp_proftaxmaster");
    }
    else if($oper=="assign")
    {
      $i=$_REQUEST['i'];
     $branchname=$_REQUEST['branchname'];
      $j=1;
      $str="";
      $sql1=mysql_query("select * from db_proftaxmaster where BranchName='$branchname' order by BranchName");
      while($row1=mysql_fetch_array($sql1))
     {
       if($i==$j)
       {
        $BranchName=$row1['BranchName'];
        $Slabfrom=$row1['Slabfrom'];
        $Slabto=$row1['Slabto'];
        $Amount=$row1['Amount'];
        $statename=$row1['statename'];
        $str="$--$".$BranchName."$--$".$Slabfrom."$--$".$Slabto."$--$".$Amount."$--$".$statename;
        $sql3=mysql_query("delete from temp_proftaxmaster where BranchName='$BranchName' and Slabfrom='$Slabfrom' and Slabto='$Slabto' and amount='$Amount' and statename='$statename'");
       }

         $j++;
     }
     echo $str;
    }
    else if($oper=="displaytable")
    {
     $sql1=mysql_query("select * from temp_proftaxmaster order by BranchName");
     //echo "select * from temp_proftaxmaster order by BranchName";
     ?><table class="table">
     <tr><th>Branch Name</th>
     <th>Slab From</th>
     <th>Slab To</th>
     <th>Amount</th></tr><?
     $i=1;
     while($row1=mysql_fetch_array($sql1))
     {
        $BranchName=$row1['BranchName'];
        $Slabfrom=$row1['Slabfrom'];
        $Slabto=$row1['Slabto'];
        $Amount=$row1['Amount'];
        $statename=$row1['statename'];
        ?><tr onclick="assign('<?echo $i;?>','<?echo $BranchName;?>')">
        <td><?echo $BranchName;?></td>
        <td><?echo $Slabfrom;?></td>
        <td><?echo $Slabto;?></td>
        <td><?echo $Amount;?></td>
        </tr>
        <?

         $i++;
     }
      ?></table> <?
    }

    else if($oper=="addgrid")
    {
      $state=$_REQUEST['state'];
      $branch=$_REQUEST['branch'];
      $slabfrom=$_REQUEST['slabfrom'];
      $slabto=$_REQUEST['slabto'];
      $amount=$_REQUEST['amount'];


      //$sql5=mysql_query("CREATE TABLE temp_proftaxmaster( BranchName varchar(50) default NULL,Slabfrom decimal(10,0) default NULL,Slabto decimal(10,0) default NULL,Amount decimal(10,0) default NULL,statename varchar(255) default NULL)");
    $sql4=mysql_query("insert into temp_proftaxmaster(BranchName,Slabfrom,Slabto,Amount,statename) values('$branch','$slabfrom','$slabto','$amount','$state')");
     $sql6=mysql_query("select * from temp_proftaxmaster order by BranchName");
     ?><table class="table">
     <tr><th>Branch Name</th>
     <th>Slab From</th>
     <th>Slab To</th>
     <th>Amount</th></tr><?
     $i=1;
     while($row1=mysql_fetch_array($sql6))
     {
        $BranchName=$row1['BranchName'];
        $Slabfrom=$row1['Slabfrom'];
        $Slabto=$row1['Slabto'];
        $Amount=$row1['Amount'];
        $statename=$row1['statename'];
        ?><tr onclick="assign('<?echo $i;?>','<?echo $BranchName;?>')">
        <td><?echo $BranchName;?></td>
        <td><?echo $Slabfrom;?></td>
        <td><?echo $Slabto;?></td>
        <td><?echo $Amount;?></td>
        </tr>
        <?  $i++;
     }
      ?></table> <?

    }

elseif($oper=='branchdropdown')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_branchmaster WHERE Name LIKE '$q%' and CompanyName='$company_name'");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['Sno'];
            $head=$r['Name'];
            echo"$head|$id\n";
          }
}
elseif($oper=='statedropdown')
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

elseif($oper=='savedetails')
{
      $modifybit=$_REQUEST['modifybit'];
      if($modifybit == 0)
      {
         $sql6=mysql_query("select * from temp_proftaxmaster");
        while($row1=mysql_fetch_array($sql6))
        {
        $BranchName=$row1['BranchName'];
        $Slabfrom=$row1['Slabfrom'];
        $Slabto=$row1['Slabto'];
        $Amount=$row1['Amount'];
        $statename=$row1['statename'];


        $sql7=mysql_query("insert into db_proftaxmaster(BranchName,Slabfrom,Slabto,Amount,statename)values('$BranchName','$Slabfrom','$Slabto','$Amount','$statename')");

         }
      }
      else if($modifybit == 1)
      {
      $selectproftax=$_REQUEST['selectproftax'];
      $sqldelselbranch=mysql_query("delete from db_proftaxmaster where BranchName='$selectproftax'");

      $sql6=mysql_query("select * from temp_proftaxmaster");
        while($row1=mysql_fetch_array($sql6))
        {
        $BranchName=$row1['BranchName'];
        $Slabfrom=$row1['Slabfrom'];
        $Slabto=$row1['Slabto'];
        $Amount=$row1['Amount'];
        $statename=$row1['statename'];


        $sql7=mysql_query("insert into db_proftaxmaster(BranchName,Slabfrom,Slabto,Amount,statename)values('$BranchName','$Slabfrom','$Slabto','$Amount','$statename')");

         }
      }

    if($sql7)
     {
       $sql8=mysql_query("delete from temp_proftaxmaster");
       echo "Record saved successfully";
     }
     else
     {
       echo "Could not save record";
     }

}

?>