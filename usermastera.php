<?php
     include('dbConnection.php');
     include('dbConnection1.php');
     $oper=$_REQUEST['oper'];
    if($oper=="adddetails")
    {
         $sql2=mysql_query("select MAX(userid) as userid from secr");
         if(mysql_num_rows($sql2)==1)
         {
            $row2=mysql_fetch_array($sql2);
            $uno=$row2['userid']+1;
            echo $uno;
         }
    }
    if($oper=="setfield")
    {
     $usertype=$_REQUEST['usertype'];
     //echo "select * from db_usermaster where username='$usertype'";
     $sql1=mysql_query("select * from secr where username='$usertype'");
     if(mysql_num_rows($sql1)>0)
     {
        $row1=mysql_fetch_array($sql1);
        $userid=$row1['userid'];
        $usertype=$row1['utype'];
        $username=$row1['username'];
        $userpwd=$row1['password'];
        //$section=$row1['section'];
        echo $userid."--".$usertype."--".$username."--".$userpwd;
     }

    }
    if($oper=="savedetails")
    {
     $modifybit=$_REQUEST['modifybit'];
      $txtloc=$_REQUEST['txtloc'];
           $txtloc=str_replace("hashcode","#",$txtloc);
           $txtloc=str_replace("ampersand","&",$txtloc);
           $txtloc=str_replace("percentsign","%",$txtloc);
           $userid=$_REQUEST['userid'];
           $usertype=$_REQUEST['usertype'];
           $usertype=str_replace("hashcode","#",$usertype);
           $usertype=str_replace("ampersand","&",$usertype);
           $usertype=str_replace("percentsign","%",$usertype);
           $usertype=trim($usertype);
           $username=$_REQUEST['username'];
           $username=str_replace("hashcode","#",$username);
           $username=str_replace("ampersand","&",$username);
           $username=str_replace("percentsign","%",$username);
           $username=trim($username);
           $userpwd=$_REQUEST['userpwd'];
           $userpwd=str_replace("hashcode","#",$userpwd);
           $userpwd=str_replace("ampersand","&",$userpwd);
           $userpwd=str_replace("percentsign","%",$userpwd);
           $userpwd=trim($userpwd);
     if($modifybit==0)
     {
           $rs=mysql_query("Select * from secr where  username='$username'");
           if(mysql_num_rows($rs)<1)
           {
              // echo"insert into db_shiftmaster(shiftid,shiftname,timein,timeout)values('$shiftid','$shiftname','$timein','$timeout')";
               $sql3=mysql_query("insert into secr(userid,username,user,password,utype)values('$userid','$username','$username','$userpwd','$usertype')");
               if($sql3)
               {
                 echo "Record saved successfully.";
               }
               else
               {
                 echo "Could not save record.";
               }
           }
           else
           {
             echo "Record Present.";
           }
     }
     else if($modifybit==1)
     {
           //$userid=$_REQUEST['userid'];
          // $usertype=$_REQUEST['usertype'];
          // $usertype=str_replace("hashcode","#",$usertype);
          // $usertype=str_replace("ampersand","&",$usertype);
          // $usertype=str_replace("percentsign","%",$usertype);
         //  $usertype=trim($usertype);
           $sql4=mysql_query("update secr set utype='$usertype',username='$username',password='$userpwd',user='$username' where userid='$userid'");
           if($sql4)
           {
             echo "Record updated successfully.";
           }
           else
           {
             echo "Could not update record.";
           }
     }
    }
/*    if($oper=="moulding")
    {
        ?>
        <select style="width:200px;" id="username" name="username">
          <?php
          $rs1=mysql_query("Select Name from db_employeemaster where TimeSheet='Moulding'");
          $n1=mysql_num_rows($rs1);
          if($n1>0)
          {
            while($row1=mysql_fetch_array($rs1))
            {
                 echo "<option value='".$row1['Name']."'>".$row1['Name']."</option>";
            }
          }
          ?>

        </select>
        <?php
    }
    if($oper=="tufting")
    {
        ?>
        <select style="width:200px;" id="username" name="username">
          <?php
          $rs1=mysql_query("Select Name from db_employeemaster where TimeSheet='Tufting'");
          $n1=mysql_num_rows($rs1);
          if($n1>0)
          {
            while($row1=mysql_fetch_array($rs1))
            {
                 echo "<option value='".$row1['Name']."'>".$row1['Name']."</option>";
            }
          }
          ?>

        </select>
        <?php
    }
    if($oper=="packing")
    {
        ?>
        <select style="width:200px;" id="username" name="username">
          <?php
          $rs1=mysql_query("Select Name from db_employeemaster where TimeSheet='Packing'");
          $n1=mysql_num_rows($rs1);
          if($n1>0)
          {
            while($row1=mysql_fetch_array($rs1))
            {
                 echo "<option value='".$row1['Name']."'>".$row1['Name']."</option>";
            }
          }
          ?>

        </select>
        <?php
    }
    if($oper=="padprinting")
    {
        ?>
        <select style="width:200px;" id="username" name="username">
          <?php
          $rs1=mysql_query("Select Name from db_employeemaster where TimeSheet='Pad Printing'");
          $n1=mysql_num_rows($rs1);
          if($n1>0)
          {
            while($row1=mysql_fetch_array($rs1))
            {
                 echo "<option value='".$row1['Name']."'>".$row1['Name']."</option>";
            }
          }
          ?>

        </select>
        <?php
    }*/

    if($oper=="getusername")
    {
           $q = strtolower($_GET["q"]);
           $usertype = $_GET["usertype"];
          if($q==' ')
          {
              $q='';
          }
          $q=trim($q);
          $rs1=mysql_query("Select Name from db_employeemaster where TimeSheet='$usertype' and Name like '%$q%'");
          $n1=mysql_num_rows($rs1);
          if($n1>0)
          {
            while($row1=mysql_fetch_array($rs1))
            {

               echo $row1['Name']."\n";
               //  echo "<option value='".$row1['Name']."'>".$row1['Name']."</option>";
            }
          }
           echo $usertype."\n";
          /*$rs2=mysql_query("Select TimeSheetName from db_timesheet where CompanyName='$company_name'");
          $n2=mysql_num_rows($rs1);
          if($n2>0)
          {
            while($row2=mysql_fetch_array($rs2))
            {

             // echo "<option value='".$row1['TimeSheetName']."'>".$row1['TimeSheetName']."</option>";
            }
          }*/

    }
    if($oper=="getlocation")
    {
           $q = strtolower($_GET["q"]);
           $usertype = $_GET["usertype"];
          if($q==' ')
          {
              $q='';
          }
          $q=trim($q);
          //echo("Select section from db_sectionmaster where timesheet='$usertype' and section like '%$q%'");
          $rs1=mysql_query("Select section from db_sectionmaster where timesheet='$usertype' and section like '%$q%'");
          $n1=mysql_num_rows($rs1);
          if($n1>0)
          {
            while($row1=mysql_fetch_array($rs1))
            {

               echo $row1['section']."\n";
            }
          }


    }

?>