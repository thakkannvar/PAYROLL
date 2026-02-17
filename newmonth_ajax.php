<?php
	    if(!isset($_SESSION))
		{
			 session_start();
	    }
    include('dbconnection.php');
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $monthflag = $_REQUEST["monthflag"];
        $Nextmonth = date('M', strtotime($month . " +1 months"));
        if($Nextmonth == "Jan")
        {
           $Nextmonth="January";
           $Nextmonth1="01";
        }
        else if($Nextmonth == "Feb")
        {
           $Nextmonth="February";
           $Nextmonth1="02";
        }
        else if($Nextmonth == "Mar")
        {
           $Nextmonth="March";
           $Nextmonth1="03";
        }
        else if($Nextmonth == "Apr")
        {
           $Nextmonth="April";
           $Nextmonth1="04";
        }
        else if($Nextmonth == "May")
        {
           $Nextmonth="May";
           $Nextmonth1="05";
        }
        else if($Nextmonth == "Jun")
        {
           $Nextmonth="June";
           $Nextmonth1="06";
        }
        else if($Nextmonth == "Jul")
        {
           $Nextmonth="July";
           $Nextmonth1="07";
        }
        else if($Nextmonth == "Aug")
        {
           $Nextmonth="August";
           $Nextmonth1="08";
        }
        else if($Nextmonth == "Sep")
        {
           $Nextmonth="September";
           $Nextmonth1="09";
        }
        else if($Nextmonth == "Oct")
        {
           $Nextmonth="October";
           $Nextmonth1="10";
        }
        else if($Nextmonth == "Nov")
        {
           $Nextmonth="November";
           $Nextmonth1="11";
        }
        else if($Nextmonth == "Dec")
        {
           $Nextmonth="December";
           $Nextmonth1="12";
        }

        if($monthflag == 1)
        {
          $sqlmax=mysql_query("select max(sno) as sno from db_month where companyname='$company_name'");
          $row=mysql_fetch_array($sqlmax);
          $maxsno=$row['sno']+1;

        //echo "select * from db_month where MonthName='$Nextmonth' and companyname='$company_name' AND exist=1";
          $sqlchkmonth=mysql_query("select * from db_month where MonthName='$Nextmonth' and companyname='$company_name' AND exist=1");
         $numsqlchk=mysql_num_rows($sqlchkmonth);
        if($numsqlchk > 0)
        {

          ?>
            <script>
            spge = '<?php echo $Nextmonth ;?>';
            alert("New month is already created as "+spge);
            //window.location.href="companyhome.php";
            </script>
          <?
        }
        else
        {
          //echo "insert into db_month(sno,MonthName,Exist,companyname) values ('$maxsno','$Nextmonth','1','$company_name')";
          $sql=mysql_query("insert into db_month(sno,MonthName,Exist,companyname) values ('$maxsno','$Nextmonth','1','$company_name')");

      //----------------------------Updating Advance Register--------------------------


      $sql11=mysql_query("select * from db_advanceregister where companyname='$company_name'");
      $num11=mysql_num_rows($sql11);

        if($num11)
        {
           while ($row11=mysql_fetch_array($sql11))
           {
               $id=$row11['id'];
            $sql12=mysql_query("update db_advanceregister set OpeningBalance=OpeningBalance-deduction where companyname='$company_name' and id='$id'");
           }
        }
          //-------------------------------------------------------------------------------
      //--------------------------------updating DEductions(other,lic,rdamount,tds)-----------'
      $date2 = strtotime ($month);
      $month_in_num=$date2;
      $month_in_num=date("m", $month_in_num);
      $monthsql=$month_in_num."/".$year;
      $newmonth=$Nextmonth1."/".$year;
    //echo "select id,name,branchname,companyname,ded_other,ded_lic,ded_rdamount,ded_tds,staff_worker from db_monthlywage where month='$monthsql' and companyname='$company_name' order by id";
   $sql13 = mysql_query("select id,Name1,branchname,companyname,ded_other,ded_lic,ded_rdamount,ded_tds,staff_worker from db_monthlywage where month1='$monthsql' and companyname='$company_name' order by id");
   $num13=mysql_num_rows($sql13);
   if($num13 > 0)
   {
      while($row13=mysql_fetch_array($sql13))
      {
           //echo"hi";
           $id=$row13['id'];
           $Name=$row13['Name1'];
           $BranchName=$row13['branchname'];
           $ded_other=$row13['ded_other'];
           $ded_lic=$row13['ded_lic'];
           $ded_rdamount=$row13['ded_rdamount'];
           $ded_tds=$row13['ded_tds'];
           $staff_worker=$row13['staff_worker'];
           $sql14=mysql_query("select leftdate from db_employeemaster where id='$id'");
           $row14=mysql_fetch_array($sql14);
           $leftdate = $row14['leftdate'];
            //echo"govind".$BranchName;
           if($leftdate=='0000-00-00'|| $leftdate=="" || is_null($leftdate)||$leftdate=='1970-01-01')
           {

            $sql15=mysql_query("insert into db_monthlywage(id,name1,branchname,companyname,ded_other,ded_lic,ded_rdamount,ded_tds,month1,staff_worker,PaymentAdjust,DaysInMonth) values('$id','$Name','$BranchName','$company_name','$ded_other','$ded_lic','$ded_rdamount','$ded_tds','$newmonth','$staff_worker','0','0')");
           }
      }
   }

      //'------------------------------------------------------end--------------------------'
       //'----------Updating ESI Exemption in Employee Master------------
      If($Nextmonth == "April" || $Nextmonth == "October")
      {
       $sql16=mysql_query("select * from db_employeemaster where companyname='$company_name' order by id");
       $num16=mysql_num_rows($sql16);
       if($num16 > 0)
       {

       }
       else
       {
           while($row16=mysql_fetch_array($sql16))
           {
              $Basic=$row16['Basic'];
              $DA=$row16['DA'];
              $Attendance_Allowance=$row16['Attendance_Allowance'];
              $Production_Allowance=$row16['Production_Allowance'];
              $Conv_Allowance=$row16['Conv_Allowance'];
              $Special_Allowance=$row16['Special_Allowance'];
              $Tea_Allowance=$row16['Tea_Allowance'];
              $Medical_Allowance=$row16['Medical_Allowance'];
              $Other_Allowance=$row16['Other_Allowance'];
              $BranchName=$row16['BranchName'];
              $id=$row16['id'];
              $total=$Basic + $DA + $Attendance_Allowance + $Production_Allowance + $Conv_Allowance + $Special_Allowance + $Tea_Allowance + $Medical_Allowance + $Other_Allowance;

              $sql17=mysql_query("select PF_Slab from db_companystandards where CompanyName='$company_name' and Branch='$BranchName'");
            $num17=mysql_num_rows($sql17);
            if($num17 > 0)
            {
             $row17=mysql_fetch_array($sql17);
             $PF_Slab=$row17['PF_Slab'];
            }
            else
            {
             $PF_Slab=0;
            }
            if($total > $PF_Slab)
            {
             $sql18=mysql_query("update db_EmployeeMaster set ESI_Exemption='1' where id='$id'");

            }
           }
       }
     }

       }


          if($sql)
          {
            ?>
            <script>
            spge = '<?php echo $Nextmonth ;?>';
            alert("New month is created as "+spge);
            window.location.href="companyhome.php";
            </script>
            <?
          }

        }



?>