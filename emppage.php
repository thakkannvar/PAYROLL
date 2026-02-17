<?php
     if(!isset($_SESSION))
	{
		session_start();
	}
    header("Content-Type: text/html; charset=ISO-8859-1");
    include("dbconnPostgres.php");
    include("paging.php");
    $user=$_SESSION["impressions_username"];

?>
     <table width="960px;" style="margin: 0 auto; empty-cells:show;" cellpadding="0" cellspacing="0">
     <thead>
     <tr><th colspan="33" align="center">EMPLOYEE DETAILS</th></tr>
     <tr>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;border-left: 1px solid;">SI No.</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Name</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Date</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Details</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">Last </td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Name</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Date</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Details</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">Last </td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Name</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Date</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Details</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">Last Update</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Name</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Date</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Details</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">Last </td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Name</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Date</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Details</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">Last </td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Name</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Date</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Details</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">Last </td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Name</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Date</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Details</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">Last </td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Name</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;"> Date</td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">Appreciation </td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-top: 1px solid;">Last </td>
     </tr>
     </thead>
     <tbody>
<?
    $flag=$_REQUEST['flag'];
      $i=1;
    if($flag==0)
    {
     $sql1=mysql_query("select * from employeedetails");
     $num1=mysql_num_rows($sql1);
     while($row1=mysql_fetch_array($sql1))
     {
      $id=$row1['id'];
      $emp_name=$row1['emp_name'];
      $emp_code=$row1['emp_code'];
      $emp_desigid=$row1['emp_desigid'];
      $emp_dept=$row1['emp_dept'];
      $emp_plant=$row1['emp_plant'];
      $biodata_date=$row1['biodata_date'];
      $biodata_letter=$row1['biodata_letter'];
      $interview_date=$row1['interview_date'];
      $interview_letter=$row1['interview_letter'];
      $appoint_date=$row1['appoint_date'];
      $appoint_letter=$row1['appoint_letter'];
      $induc_date=$row1['induc_date'];
      $induc_letter=$row1['induc_letter'];
      $prob_date=$row1['prob_date'];
      $prob_letter=$row1['prob_letter'];
      $perm_date=$row1['perm_date'];
      $perm_letter=$row1['perm_letter'];
      $app_date=$row1['app_date'];
      $app_letter=$row1['app_letter'];
      $memo_date=$row1['memo_date'];
      $memo_letter=$row1['memo_letter'];
      $trans_date=$row1['trans_date'];
      $trans_letter=$row1['trans_letter'];
      $prom_date=$row1['prom_date'];
      $prom_letter=$row1['prom_letter'];
      $demo_date=$row1['demo_date'];
      $demo_letter=$row1['demo_letter'];
      $term_date=$row1['term_date'];
      $term_letter=$row1['term_letter'];
      $resig_date=$row1['resig_date'];
      $resig_letter=$row1['resig_letter'];
      $lastupdate=$row1['lastupdate'];
      $appreciation_date=date('d-m-Y',strtotime($appreciation_date));
      $lastupdate=date('d-m-Y',strtotime($lastupdate));

     ?>
     <tr>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-left: 1px solid;"><?echo $i;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $emp_name;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $emp_code;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $emp_desigid;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $emp_dept;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $emp_plant;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $biodata_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $biodata_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $interview_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $interview_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $appoint_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $appoint_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $induc_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $induc_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $prob_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $prob_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $perm_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $perm_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $app_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $app_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $memo_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $memo_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $trans_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $trans_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $prom_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $prom_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $demo_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $demo_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $term_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $term_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $resig_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $resig_letter;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $lastupdate;?></td>
     </tr>
     <?   $i++;
     }
    }
    else
    {
     $emphiddenid=$_REQUEST['emphiddenid'];
     $sql2=mysql_query("select * from employeedetails where id='$emphiddenid'");
     $num2=mysql_num_rows($sql2);
     while($row2=mysql_fetch_array($sql2))
     {
      $id=$row2['id'];
      $emp_name=$row2['emp_name'];
      $emp_code=$row2['emp_code'];
      $emp_desigid=$row2['emp_desigid'];
      $emp_dept=$row2['emp_dept'];
      $emp_plant=$row2['emp_plant'];
      $biodata_date=$row2['biodata_date'];
      $biodata_letter=$row2['biodata_letter'];
      $interview_date=$row2['interview_date'];
      $interview_letter=$row2['interview_letter'];
      $appoint_date=$row2['appoint_date'];
      $appoint_letter=$row2['appoint_letter'];
      $induc_date=$row2['induc_date'];
      $induc_letter=$row2['induc_letter'];
      $prob_date=$row2['prob_date'];
      $prob_letter=$row2['prob_letter'];
      $perm_date=$row2['perm_date'];
      $perm_letter=$row2['perm_letter'];
      $app_date=$row2['app_date'];
      $app_letter=$row2['app_letter'];
      $memo_date=$row2['memo_date'];
      $memo_letter=$row2['memo_letter'];
      $trans_date=$row2['trans_date'];
      $trans_letter=$row2['trans_letter'];
      $prom_date=$row2['prom_date'];
      $prom_letter=$row2['prom_letter'];
      $demo_date=$row2['demo_date'];
      $demo_letter=$row2['demo_letter'];
      $term_date=$row2['term_date'];
      $term_letter=$row2['term_letter'];
      $resig_date=$row2['resig_date'];
      $resig_letter=$row2['resig_letter'];
      $lastupdate=$row2['lastupdate'];
      $appreciation_date=date('d-m-Y',strtotime($appreciation_date));
      $lastupdate=date('d-m-Y',strtotime($lastupdate));

     ?>
     <tr>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;border-left: 1px solid;"><?echo $i;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $emp_name;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $appreciation_date;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $appreciation_details;?></td>
     <td align="center" style="border-bottom: 1px solid; border-right: 1px solid;"><?echo $lastupdate;?></td>
     </tr>
<?     $i++;
        }
    }
?>
    </tbody>
     </table>