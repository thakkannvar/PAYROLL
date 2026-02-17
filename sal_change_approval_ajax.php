<?php
     $oper=$_REQUEST['oper'];
     $salary=$_REQUEST['salary'];
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
        $user = $_SESSION["status"];
        $status=$_SESSION["status"];
        $year=$_SESSION['YEAR'];
        if($year=="")
        {
          $year = $_REQUEST["compyear"];
        }

         include('dbconnection.php');

         if($_SESSION["status"]=='PMT')
         {
            $db = mysql_select_db('payroll'.$year);
         }
         else
         {
            $db = mysql_select_db('payroll'.$year.'_tmp');
         }
if($oper=='pass_sal')
{
   $id=$_GET["id"];
   $sqldel=mysql_query("delete from db_empsalary_log where id='$id'");
   if(!$sqldel)
   {
      echo "Not Passed!";
   }
   else
   {
     echo "Passed Successfully.";
   }
}

if($oper=='old_sal')
{

?>
 <div   id="browse" style="width:-moz-max-content;width:100%">
    <!--                                                            -->
<table class="table table-hover table-striped table-bordered table-responsive" width="50%">

          <?php
                //$id1=['$emp_id'];
                $emp_id=$_GET['id'];
                //echo"select emp_id,Name,Designation,BranchName,JoinDate,Department,Basic,DA,Attendance_Allowance,Special_Allowance,Medical_Allowance,Other_Allowance,modifydate from db_empsalary_log where CompanyName='$company_name' and emp_id='$emp_id' order by emp_id desc";
                //echo("select id as emp_id,Name,Designation,BranchName,JoinDate,Department,Basic,DA,Attendance_Allowance,Special_Allowance,Medical_Allowance,Other_Allowance,modifydate from db_employeemaster_log where CompanyName='$company_name' and id='$emp_id' order by id desc");
            $sqlall=mysql_query("select emp_id as emp_id,Name,Designation,BranchName,JoinDate,Department,Basic,DA,Attendance_Allowance,Special_Allowance,Medical_Allowance,Other_Allowance,modifydate from db_employeemaster_log where CompanyName='$company_name' and emp_id='$emp_id' order by id desc limit 1");
                   $pre_id="";
                   while($rowsall=mysql_fetch_array($sqlall))
                   {
                     //echo "id";
                     $id=$rowsall["id"];
                     $emp_id=$rowsall["emp_id"];
                     $Name=$rowsall["Name"];
                     $BranchName=$rowsall["BranchName"];
                     $Designation=$rowsall["Designation"];
                     $Department=$rowsall["Department"];

                     $JoinDate=$rowsall["JoinDate"];
                     if($JoinDate!="")
                     {
                         $JoinDate=date('d-M-Y',strtotime($JoinDate));
                     }
                     $TimeSheet=$rowsall["TimeSheet"];
                     //$Qualification=$rowsall["Qualification"];
                     $Basic=$rowsall["Basic"];
                     $DA=$rowsall["DA"];
                     $Attendance_Allowance=$rowsall["Attendance_Allowance"];
                     $Production_Allowance=$rowsall["Production_Allowance"];
                     $Conv_Allowance=$rowsall["Conv_Allowance"];
                     $Tea_Allowance=$rowsall["Tea_Allowance"];
                     $Special_Allowance=$rowsall["Special_Allowance"];
                     $Medical_Allowance=$rowsall["Medical_Allowance"];
                     $Other_Allowance=$rowsall["Other_Allowance"];

                     $modifydate=$rowsall["modifydate"];
                     if($modifydate!="")
                     {
                         $modifydate=date('d-M-Y',strtotime($modifydate));
                     }


            ?>
                       <tr>
                          <td style="text-align: center;width: 6%;"><?php echo $emp_id; ?></td>
                          <td style="width: 6%;"><?php echo $Name; ?></td>
                          <td style="width: 10%;"><?php echo $BranchName; ?></td>
                          <td style="width: 8%;"><?php echo $Designation; ?></td>
                          <td style="text-align: center;width: 8%;"><?php echo $JoinDate; ?></td>
                          <td style="width: 6%;"><?php echo $TimeSheet; ?></td>
                          <td style="text-align: right;width: 6%;"><?php echo $Basic; ?></td>
                          <td style="text-align: right;width: 6%;"><?php echo $DA; ?></td>
                          <td style="text-align: right;width: 6%;"><?php echo $Attendance_Allowance; ?></td>
                          <td style="text-align: right;width: 6%;"><?php echo $Production_Allowance; ?></td>
                          <td style="text-align: right;width: 6%;"><?php echo $Conv_Allowance; ?></td>
                          <td style="text-align: right;width: 6%;"><?php echo $Special_Allowance; ?></td>
                          <td style="text-align: right;width: 6%;"><?php echo $Medical_Allowance; ?></td>
                          <td style="text-align: right;width: 6%;"><?php echo $Other_Allowance; ?></td>
                          <td style="text-align: right;width: 6%;"><?php echo $modifydate; ?></td>
                      </tr>

                   <?php
                 }
                   ?>
          </table>

             <td style="width:100%;">
<input type="button" id="OK" name="OK" class="btn btn-primary" onClick="okfun()" value="OK" style="margin-left:50%"/>
           </td>
               </div>
          <?php

    }

if($oper=='loadchangedsal')
{
?>
<!-- <div  class="locateclass" id="browse" style="margin-left:-12px;">
--><table class="table table-hover table-striped table-bordered table-responsive" width="100%">

<!--  <tr>
      <td colspan="16" style="padding: 11px;">&nbsp;</td>
  </tr>-->
          <?php
  //echo"select * from db_employeemaster  where CompanyName='$company_name' and id in (select emp_id from db_empsalary_log where CompanyName='$company_name') order by id desc";
                $sqlall=mysql_query("select * from db_employeemaster  where CompanyName='$company_name' and id in (select emp_id from db_empsalary_log where CompanyName='$company_name') order by id desc");
                   $pre_id="";
                   while($rowsall=mysql_fetch_array($sqlall))
                   {
                     $id=$rowsall["id"];
                     $emp_id=$rowsall["id"];
                     $Name=$rowsall["Name"];
                     $BranchName=$rowsall["BranchName"];
                     $Designation=$rowsall["Designation"];
                     $JoinDate=$rowsall["JoinDate"];
                     if($JoinDate!="")
                     {
                         $JoinDate=date('d-M-Y',strtotime($JoinDate));
                     }
                     $TimeSheet=$rowsall["TimeSheet"];
                     //$Qualification=$rowsall["Qualification"];
                     $Basic=$rowsall["Basic"];
                     $DA=$rowsall["DA"];
                     $Attendance_Allowance=$rowsall["Attendance_Allowance"];
                     $Production_Allowance=$rowsall["Production_Allowance"];
                     $Conv_Allowance=$rowsall["Conv_Allowance"];
                     $Tea_Allowance=$rowsall["Tea_Allowance"];
                     $Special_Allowance=$rowsall["Special_Allowance"];
                     $Medical_Allowance=$rowsall["Medical_Allowance"];
                     $Other_Allowance=$rowsall["Other_Allowance"];

                     $modifydate=$rowsall["modifydate"];
                     if($modifydate!="")
                     {
                         $modifydate=date('d-M-Y',strtotime($modifydate));
                     }

            ?>
                       <tr>
                          <td style="text-align: center;width: 4%;"><?php echo $emp_id; ?></td>
                          <td style="width: 10%;"><?php echo $Name; ?></td>
                          <td style="width: 11%;"><?php echo $BranchName; ?></td>
                          <td style="width: 9%;"><?php echo $Designation; ?></td>
                          <td style="text-align: center;width: 6%;"><?php echo $JoinDate; ?></td>
                          <td style="width: 5%;"><?php echo $TimeSheet; ?></td>

                          <td style="text-align: right;width: 7%;"><?php echo $Basic; ?></td>
                          <td style="text-align: right;width: 5%;"><?php echo $DA; ?></td>
                          <td style="text-align: right;width: 4%;"><?php echo $Attendance_Allowance; ?></td>
                          <td style="text-align: right;width: 4%;"><?php echo $Production_Allowance; ?></td>
                          <td style="text-align: right;width: 4%;"><?php echo $Conv_Allowance; ?></td>
                          <td style="text-align: right;width: 4%;"><?php echo $Tea_Allowance; ?></td>
                          <td style="text-align: right;width: 4%;"><?php echo $Medical_Allowance; ?></td>
                          <td style="text-align: right;width: 4%;"><?php echo $Other_Allowance; ?></td>
                          <td style="text-align: right;width: 7%;"><?php echo $modifydate; ?></td>
                          <td style="border-right: 1px solid #333;width: 5%;">
                            <input type="button" id="pass_emp_sal" name="pass_emp_sal" value="Pass" onclick="pass_sal('<?php echo $id; ?>')"  class="btn-info" />
                          </td>
                       <td style="border-right: 1px solid #333;width: 5%;">
                            <input type="button" id="old_emp_sal" name="old_emp_sal" value="Old" onclick="old_sal('<?php echo $id; ?>')" class="btn-info" />
                          </td>
             <!-- <div  class="locateclass" id='old_emp_sal' name="old_emp_sal"  style='display:none' onclick="old_sal('<?php echo $id; ?>');">
             </div> -->
                        <!--  <td style="border-right: 1px solid #333;width: 5%;">
                            <input type="button" id="old_sal" name="old_sal" value="Old" onclick="div_show()" class="btn-info" />
                          </td>-->
                      </tr>

                     <?php
                   }


                     ?>
          </table>

<?php
  }
 ?>
