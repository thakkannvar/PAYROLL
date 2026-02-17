<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
$year=$_SESSION['YEAR'];
         $user = $_SESSION["status"];
        //echo $_SESSION["username"];
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Select Company</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/selectcompany.js"></script>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">


<div class="container">

<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5><?echo $_SESSION['COMPANY_NAME'];?></h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
 <style>
        .aclear
        {
           clear:both;
        }
        tr:hover
           {
                    background-color:#C4E1FF;
           }
        /*.popup
        {
          	position:absolute;
            border: 1px solid #ccc;
            border-radius:6px 6px 6px 6px;
            background-color:#FFFFFF;
          	padding:2px;
          	color:#0568A1;
          	text-decoration:none;
          	width: 200px;
          	overflow: auto;
          	text-align:center;
            display:none;
        }*/
 </style>


<div class="marketing">
<div class="hero-unit">
<div class="well">

     <input type="hidden" id="modify_deleteid" value='0'>
     <input type="hidden" id="save_modifybit" value='1'>

      <input type="hidden" id="modifyclkbit" value='0'>
      <input type="hidden" id="deleteclkbit" value='0'>

<div class="row-fluid">
    <div class="span10 offset1">
        <div class="span6">
            <div class="control-group">
<!--                <div class="span5"><label>Select Company</label></div>
                <div class="span5">
                <select size="5" class="select-list" id="selectt">
                <?

                $row=mysql_query("select * from db_companymaster");
                while($row1=mysql_fetch_array($row)){
                ?>
                <option value="<? echo $row1['companyname'] ?>"><? echo $row1['companyname'] ?></option>
                <? } ?>
                </select>
               </div>
               <div class="aclear"></div>-->
             </div>
        </div>

        <div class="span6">
              <div class="control-group">
<!--                <div class="span5"><label>Password</label></div>
                <div class="span5">
                    <input  type="password" id="password" name='password' placeholder="Password">
                </div>
                <div class="aclear"></div>
            </div>
            <div class="control-group">
                <div class="span5"><label>Confirm Password</label></div>
                <div class="span5">
                    <input  type="password"  id="confirm" name='confirm'  placeholder="Password">

                </div>
                <div class="aclear"></div>-->
            </div>
        </div>
   </div>
</div>
<div style="width:70%;height:150px;overflow:auto;margin-left:170px;">
           <table cellpadding="0" cellspacing="0" style="margin-left:20px auto;width:100%;border:solid 1px;font-family:verdana;font-size:12px;empty-cells: show;">
            <thead>
           <tr><th colspan='7'><u>Retirement List</u></th>
               </tr>
                <tr bgcolor="#dododo">

                <th style="text-align: center;border-bottom: 1px solid;border-right: 1px solid;"><b>Name</b></th>
                <!-- <th  style="text-align: center;border-bottom: 1px solid;border-right: 1px solid;"><b>Gender</b></th> -->
                <th  style="text-align: center;border-bottom: 1px solid;border-right: 1px solid;"><b>Branch</b></th>
                <th  style="text-align: center;border-bottom: 1px solid;border-right: 1px solid;"><b>Designation</b></th>
                <th style="text-align: center;border-bottom: 1px solid;border-right: 1px solid;"><b>Birth Date</b></th>
                <!-- <td style="text-align: center;border-bottom: 1px solid;border-right: 1px solid;"><b>Date of Joining</b></td>
                <td  style="text-align: center;border-bottom: 1px solid;border-right: 1px solid;"><b>Address</b></td> -->
                </tr>
            </thead>
            <tbody >
            <?php


                      $strcurdate='';
                    for($i=0; $i<=7; $i++)
                    {
                      $strcurdate1= date('Y-m-d', strtotime($currentdate. ' + '.$i.' days'));
                      //echo"jj=$strcurdate1";
                      if($strcurdate=='')
                      {
                        $strcurdate.="'".date('m-d', strtotime($strcurdate1))."'";
                      }
                      else
                      {
                         $strcurdate.=","."'".date('m-d', strtotime($strcurdate1))."'";
                      }

                    }

                   $q11 = mysql_query("SELECT ABS(DATEDIFF(BirthDate,CURRENT_TIMESTAMP())/ 365.25) AS AgeYearsDecimal,BirthDate,name,id,BranchName,designation FROM db_employeemaster where Status='$user' and ((YEAR(LeftDate)>='$year') OR EmpLeft=0) HAVING ABS(DATEDIFF(BirthDate,CURRENT_TIMESTAMP())/ 365.25) >=57.9192 AND ABS(DATEDIFF(BirthDate,CURRENT_TIMESTAMP())/ 365.25)<58.0014" );
                     $query1_rows=mysql_num_rows($q11);
                    while($sql1=mysql_fetch_array($q11))
                    {
                        $name=$sql1['name'];
                        $id=$sql1['id'];
                         $BranchName=$sql1['BranchName'];
                         $birthdate=$sql1['BirthDate'];
                         $birthdate=date('d-M-Y',strtotime($birthdate));
                          $joindate=$sql1['joindate'];
                         $joindate=date('d-m-Y',strtotime($joindate));


                         $edept=$sql1['edept'];

                         $designation=$sql1['designation'];
                         $address=$sql1['address'];
                         $sex=$sql1['sex'];
                         if(date('d-m-Y',strtotime($birthdate))==date('d-m-Y'))
                         {
                             $clasy="class='dingdong'";
                         }
                         else
                         {
                           $clasy="";
                         }
                      // echo"kk=$sex";
                             ?>
                              <tr <?php echo $clasy; ?> >

                              <td title='Name' style="border-bottom: 1px solid;border-right: 1px solid;padding-left: 3px;padding-top: 3px;text-align:left"><?php echo $name; ?></td>
                              <!-- <td title='Gender' style="border-bottom: 1px solid;border-right: 1px solid;padding-left: 3px;padding-top: 3px;text-align:center"><?php echo $sex; ?></td> -->
                              <td title='Department' style="border-bottom: 1px solid;border-right: 1px solid;padding-left: 3px;padding-top: 3px;text-align:left;word-break:break-all;"><?php echo $BranchName; ?></td>
                              <td title='Designation' style="border-bottom: 1px solid;border-right: 1px solid;padding-left: 3px;padding-top: 3px;text-align:left"><?php echo $designation; ?></td>
                              <td title='Birth Date' style="border-bottom: 1px solid;border-right: 1px solid;padding-left: 3px;padding-top: 3px;text-align:center"><?php echo $birthdate; ?></td>
                    <!--           <td title='Join Date' style="border-bottom: 1px solid;border-right: 1px solid;padding-left: 3px;padding-top: 3px;text-align:left"><?php echo $joindate; ?></td>
                              <td title='Address' style="border-bottom: 1px solid;border-right: 1px solid;padding-left: 3px;padding-top: 3px;text-align:left"><?php echo $address; ?></td> -->
                              </tr>
                              <?php
                     }
                // }
              ?>
                </tbody>
            </table>
            </div>


<div class="aclear">
    <hr>
</div>


</div>
<!--  <div class="btn-toolbar" id="btn1">
        <div id="new" class="btn btn-primary" onclick="login();">Login</div>
        <div id="close" class="btn btn-primary" onclick="window.location.href='homepage.php';">Close</div>
  </div>
  <div class="btn-toolbar" id="btn2" style="display: none">
        <div id="new" class="btn btn-primary" onclick="window.location.href='companyhome.php';">Ok</div>
        <div id="close" class="btn btn-primary" onclick="window.location.href='homepage.php';">Close</div>
  </div>-->
</div>
</div>

<?
include("footer.php");

include('dbconnection.php');
$company_name=$_SESSION['COMPANY_NAME'];
$user=$_SESSION["username"];
$status=$_SESSION["status"];
$year=$_SESSION['YEAR'];
$yr=(int)$year;     

//This condition become true when payroll 2016 or above  database is connected!
if(($user=="APD" || $user=="APD1") && $yr>=2016)
{

  $sqlall=mysql_query("select * from db_empsalary_log  where CompanyName='$company_name'");
  $rownum4=mysql_num_rows($sqlall);
  if($rownum4>0)
  {
    ?>
    <script>
           window.location.href="sal_change_approval.php";
    </script>

    <?php
  }

}

?>
</div>

</body>
</html>


