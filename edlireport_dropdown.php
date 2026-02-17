<?php
     include('dbconnection.php');
     $oper=$_REQUEST['oper'];
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
        $user = $_SESSION["status"];
        $dtyear=date("Y");

      function age($day, $month, $year)
      {
       $year2  = date("Y") - $year;
       $year_diff=$year2-$dtyear;
       return $year_diff;
      }

      $yr1=$_SESSION['YEAR'];  //2015
      $yr2=$yr1-1;
      $yr4="01-10-".$yr2;
      $yr3="30-09-".$yr1;
      $yr2=$yr2."-10-01";
      $yr1=$yr1."-09-30";

if($oper=='branchdropdown')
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
            echo"$head|$head\n";
          }
}
else if($oper=='loaddiv')
{
  $flag=$_REQUEST['flag'];
  $branchname=$_REQUEST['branchname'];
  $i=1;
  if($flag == 0)
  {
    //echo("select * from db_employeemaster where BranchName='$branchname' and Status='$user'  and CompanyName='$company_name' and ((leftdate between '$yr2' and '$yr1')  OR leftdate='0000-00-00' OR leftdate IS NULL) ORDER BY SUBSTRING(Employee_Gratuityno,LENGTH(Employee_Gratuityno)-2,LENGTH(Employee_Gratuityno))");
    $sql1=mysql_query("select * from db_employeemaster where BranchName='$branchname' and Status='$user'  and CompanyName='$company_name' and ((leftdate between '$yr2' and '$yr1')  OR leftdate='0000-00-00' OR leftdate IS NULL) ORDER BY SUBSTRING(Employee_Gratuityno,LENGTH(Employee_Gratuityno)-2,LENGTH(Employee_Gratuityno))");
    while($row1=mysql_fetch_array($sql1))
    {
        $Employee_Gratuityno=$row1['Employee_Gratuityno'];
        $id=$row1['id'];
        $Name=$row1['Name'];
        $gno=$row1['GNO'];
        $Father_Husband_Name=$row1['Father_Husband_Name'];
        $Designation=$row1['Designation'];
        $JoinDate=$row1['JoinDate'];
        $BirthDate=$row1['BirthDate'];
        $remark=$row1['edliremark'];

        //AGE CALCULATE
         $D=date('d',strtotime($BirthDate));
         $M=date('m',strtotime($BirthDate));
         $Y=date('Y',strtotime($BirthDate));
         $age=age($D,$M,$Y);

        $JoinDate=date('d/m/Y',strtotime($JoinDate));
        $BirthDate=date('d/m/Y',strtotime($BirthDate));
        $Basic=$row1['Basic'];
        $DA=$row1['DA'];
        $salary= $Basic + $DA;

        $leftdt=date('d/m/Y',strtotime($row1['LeftDate']));


        if($leftdt=='01/01/1970')
        {
          $leftdt=0;
        }
    echo"
    <tr>
        <td style=\"display:none;\" id='empid_$i'> $id</td>
        <td title='sl no.'> $i</td>
        <td title='Gratuity Policy No.'> $Employee_Gratuityno</td>
        <td title='lic_id.'> $gno</td>
        <td title='Name of Employee'> $Name</td>
        <td title='Present salary'> $salary</td>
        <td title='Emp Id'> $id</td>
        <td title='Date of Birth'> $BirthDate</td>
        <td title='Date of Join'> $JoinDate</td>
        <td title='Date of Retirement'> $leftdt</td>
        <td title='Remark'><input type='text' id='txtrmk_$i' value='$remark'/></td>
    </tr>";
     $i++;
     $totsal=$totsal+$salary;
    }
    echo "
    <tr>
      <td id='totalrows' style=\"display:none;\">$i</td>
      <td colspan=\"4\" title='Total'>Total</td>
      <td > $totsal</td>
      <td colspan=\"5\"> </td>
    </tr>";
    //echo $firsttr."".$secondtr;
  }
  else if($flag == 1)
  {
    $sql1=mysql_query("select * from db_employeemaster where CompanyName='$company_name'  and ((leftdate between '$yr2' and '$yr1')  OR leftdate='0000-00-00' OR leftdate IS NULL) ORDER BY SUBSTRING(Employee_Gratuityno,LENGTH(Employee_Gratuityno)-2,LENGTH(Employee_Gratuityno))");
    while($row1=mysql_fetch_array($sql1))
    {
        $Employee_Gratuityno=$row1['Employee_Gratuityno'];
        $Name=$row1['Name'];
        $id=$row1['id'];
        $gno=$row1['GNO'];
        $Father_Husband_Name=$row1['Father_Husband_Name'];
        $Designation=$row1['Designation'];
        $JoinDate=$row1['JoinDate'];
        $BirthDate=$row1['BirthDate'];
        $remark=$row1['edliremark'];

        //AGE CALCULATE
         $D=date('d',strtotime($BirthDate));
         $M=date('m',strtotime($BirthDate));
         $Y=date('Y',strtotime($BirthDate));
         $age=age($D,$M,$Y);

        $JoinDate=date('d/m/Y',strtotime($JoinDate));
        $BirthDate=date('d/m/Y',strtotime($BirthDate));
        $Basic=$row1['Basic'];
        $DA=$row1['DA'];
        $salary= $Basic + $DA;

        $leftdt=date('d/m/Y',strtotime($row1['LeftDate']));


        if($leftdt=='01/01/1970')
        {
          $leftdt=0;
        }
    echo "
    <tr>
        <td style=\"display:none;\" id='empid_$i'> $id</td>
        <td title='sl no.'> $i</td>
        <td title='Gratuity Policy No.'> $Employee_Gratuityno</td>
        <td title='lic_id.'> $gno</td>
        <td title='Name of Employee'> $Name</td>
        <td title='Present salary'> $salary</td>
        <td title='Emp Id'> $id</td>
        <td title='Date of Birth'> $BirthDate</td>
        <td title='Date of Join'> $JoinDate</td>
        <td title='Date of Retirement'> $leftdt</td>
        <td title='Remark'><input type='text' id='txtrmk_$i' value='$remark'/></td>
    </tr>";
     $i++;
     $totsal=$totsal+$salary;
    }
    echo "
    <tr>
      <td id='totalrows' style=\"display:none;\">$i</td>
      <td colspan=\"4\" title='Total'>Total</td>
      <td > $totsal</td>
      <td colspan=\"5\"> </td>
    </tr>";
  }
}
else if ($oper=='savedivdetails') 
{
  //ALTER TABLE db_employeemaster ADD COLUMN gratuityremark VARCHAR(100) NULL ,ADD COLUMN edliremark VARCHAR(100) NULL ;
  $sno=$_REQUEST['sno'];
  $id=$_REQUEST['id'];
  $txtremark=$_REQUEST['txtremark'];

  //echo ("SELECT id,name from db_employeemaster where id='$id' and edliremark is not NULL AND edliremark<>'$txtremark');";
  $checkremarkssql=mysql_query("SELECT id,name from db_employeemaster where id='$id' and edliremark<>'$txtremark';");
  $checkremarkrows=mysql_num_rows($checkremarkssql);
  if($checkremarkrows>0)
  {
    $checkremarkrowsql=mysql_fetch_array($checkremarkssql);
    $name=$checkremarkrowsql['name'];

    //echo ("ALTER TABLE db_employeemaster set edliremark='$txtremark' where id='$id';");
    $addremarkssql=mysql_query("UPDATE db_employeemaster set edliremark='$txtremark' where id='$id';");
    $addremarkssql1=mysql_query("INSERT INTO db_employeemaster_log(emp_id,name,edliremark) values('$id','$name','$txtremark');");
    if($addremarkssql)
    {
      echo "<$$$>";
      echo ++$sno;
    }
    else
    {
      echo "<$$$>";
      echo $name;
    }
  }
  else 
  {
    echo "<$$$>";
    echo ++$sno;
  }
}
?>