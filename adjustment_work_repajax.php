<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
      ?>
      <style type="text/css">


           tr:hover
           {
                    background-color:#C4E1FF;
           }

      </style>
      <?php
        $company_name=$_SESSION['COMPANY_NAME'];
     include('dbconnection.php');
     $oper=$_REQUEST['oper'];
     $month=$_SESSION['MONTH'];
      $year=$_SESSION['YEAR'];
      $user = $_SESSION["status"];

     $sql2=mysql_query("select * from db_companymaster where companyname='".$_SESSION['COMPANY_NAME']."'");
      $row2=mysql_fetch_array($sql2);
      $address=$row2['address'];


if($oper=='reports')
{
  $adjustment=$_POST["adjustment"];
      ?>

      <style>
           .header {
             text-align: right;
           }
           .result{
             text-align: left;
             font-weight: bold;
           }
           .myclass{
             text-align: right;
             border-right: 1px dotted #333;
             height: 23px;
           }
           .myclass1
           {
             page-break-after: always;
           }
           *{
             font-family: Verdana;
             font-size: 12px;
           }
           tr td{
             border-left: 1px solid;
             border-bottom: 1px solid;
             padding-left: 2px;
           }

      </style>

       <table width=820px align='center' cellpadding=0px border=0 cellspacing=0 style='empty-cells:show;'>

          <thead><tr><td colspan="8"  style="border: none;empty-cells:show;" cellpadding=0px border=0 cellspacing=0>
          <table width="100%;">
               <tr> <?php

                         if($adjustment=="pending_adj")
                        {

                     ?>
                            <td colspan=8 align='center' style="font-size: 14px;border: none;font-size: 20px;">Pending For Adjustment Reoprt</td>
               <?php     }
                        else if($adjustment=="adj_work")
                        {
                    ?>    <td colspan=8 align='center' style="font-size: 14px;border: none;font-size: 20px;">Adjusted Work Reoprt</td>
               <?php     }
                        else if($adjustment=="all")
                        {
                    ?>     <td colspan=8 align='center' style="font-size: 14px;border: none;font-size: 20px;">Adjustment Work Reoprt</td>
               <?php     } ?>
               </tr>
               <tr>
                  <td class='header' style="border: none;">Name of the Establishment: &nbsp;</td>


                  <td colspan='5' style="border: none;"><b><?php echo $_SESSION['COMPANY_NAME'];?> </b> </td>

                  <td style="border: none;">Report Date: <?php echo date("d-M-Y"); ?></td>
              </tr>
              <tr>

                  <td style="border: none;">&nbsp;&nbsp;</td>
                  <td  colspan="7" style="border: none;"><?php echo  $address;?></td>
              </tr>
        </table>
        </td>
        </tr>
          <tr>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Id</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;" >Name</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Branch Name</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Designation</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Join Date</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Time Sheet</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;text-align: center;font-weight: bold;">Work Done</td>
            <td  style="border-bottom: 2px solid #333;border-top: 2px solid #333;border-right: 2px solid #333;text-align: center;font-weight: bold;">Adjust Done</td>
        </tr>
        </thead>
          <tbody>
          <?php


                $id=$Name=$BranchName=$Designation=$JointDate=$TimeSheet=$workdone=$adjustdone="";
                if($adjustment=="pending_adj")
                {
                   $sqlall=mysql_query("select a.id, Name, BranchName, Designation, JoinDate, TimeSheet, AdjWork as workdone, AdjL as adjustdone from db_adjustmentwork a, db_employeemaster b where a.id=b.id and AdjL is null and  CompanyName='$company_name' order by TimeSheet, Name");
                   while($rowsall=mysql_fetch_array($sqlall))
                   {
                     $id=$rowsall["id"];
                     $Name=$rowsall["Name"];
                     $BranchName=$rowsall["BranchName"];
                     $Designation=$rowsall["Designation"];
                     $JoinDate=$rowsall["JoinDate"];
                      if($JoinDate!="")
                      {
                         $JoinDate=date('d-M-Y',strtotime($JoinDate));
                      }
                     $TimeSheet=$rowsall["TimeSheet"];
                     $workdone=$rowsall["workdone"];
                     if($workdone!="")
                     {
                         $workdone=date('d-M-Y',strtotime($workdone));
                     }
                     $adjustdone=$rowsall["adjustdone"];
                     if($adjustdone!="")
                     {
                         $adjustdone=date('d-M-Y',strtotime($adjustdone));
                     }
                     ?>
                     <tr>
                        <td style="text-align: center;"><?php echo $id; ?></td>
                        <td><?php echo $Name; ?></td>
                        <td><?php echo $BranchName; ?></td>
                        <td><?php echo $Designation; ?></td>
                        <td style="text-align: center;"><?php echo $JoinDate; ?></td>
                        <td><?php echo $TimeSheet; ?></td>
                        <td style="text-align: center;"><?php echo $workdone; ?></td>
                        <td style="border-right: 1px solid #333;text-align: center;"><?php echo $adjustdone; ?></td>
                    </tr>
                     <?php
                   }
                }
                else if($adjustment=="adj_work")
                {
                    $sqlall=mysql_query("select a.id, Name, BranchName, Designation, JoinDate, TimeSheet, AdjWork as workdone, AdjL as adjustdone from db_adjustmentwork a, db_employeemaster b where a.id=b.id and AdjL is not null and  CompanyName='$company_name' order by TimeSheet, Name");
                   while($rowsall=mysql_fetch_array($sqlall))
                   {
                     $id=$rowsall["id"];
                     $Name=$rowsall["Name"];
                     $BranchName=$rowsall["BranchName"];
                     $Designation=$rowsall["Designation"];
                     $JoinDate=$rowsall["JoinDate"];
                      if($JoinDate!="")
                      {
                         $JoinDate=date('d-M-Y',strtotime($JoinDate));
                      }
                     $TimeSheet=$rowsall["TimeSheet"];
                     $workdone=$rowsall["workdone"];
                     if($workdone!="")
                     {
                         $workdone=date('d-M-Y',strtotime($workdone));
                     }
                     $adjustdone=$rowsall["adjustdone"];
                     if($adjustdone!="")
                     {
                         $adjustdone=date('d-M-Y',strtotime($adjustdone));
                     }
                     ?>
                     <tr>
                        <td style="text-align: center;"><?php echo $id; ?></td>
                        <td><?php echo $Name; ?></td>
                        <td><?php echo $BranchName; ?></td>
                        <td><?php echo $Designation; ?></td>
                        <td style="text-align: center;"><?php echo $JoinDate; ?></td>
                        <td><?php echo $TimeSheet; ?></td>
                        <td style="text-align: center;"><?php echo $workdone; ?></td>
                        <td style="border-right: 1px solid #333;text-align: center;"><?php echo $adjustdone; ?></td>
                    </tr>
                     <?php
                   }
                }
                else if($adjustment=="all")
                {   //echo "select a.id,b.Name,b.BranchName,b.Designation,b.JointDate,b.TimeSheet,a.AdjWork as workdone, a.AdjL as adjustdone from db_adjustmentwork a, db_employeemaster b where a.id=b.id and b.CompanyName='$company_name' order by b.TimeSheet, b.Name";
                   $sqlall=mysql_query("select a.id,b.Name,b.BranchName,b.Designation,b.JoinDate,b.TimeSheet,a.AdjWork as workdone, a.AdjL as adjustdone from db_adjustmentwork a, db_employeemaster b where a.id=b.id and b.CompanyName='$company_name' order by b.TimeSheet, b.Name");
                   //$numall=mysql_num_rows($sqlall);
                   while($rowsall=mysql_fetch_array($sqlall))
                   {
                     $id=$rowsall["id"];
                     $Name=$rowsall["Name"];
                     $BranchName=$rowsall["BranchName"];
                     $Designation=$rowsall["Designation"];
                     $JoinDate=$rowsall["JoinDate"];
                      if($JoinDate!="")
                      {
                         $JoinDate=date('d-M-Y',strtotime($JoinDate));
                      }
                     $TimeSheet=$rowsall["TimeSheet"];
                     $workdone=$rowsall["workdone"];
                     if($workdone!="")
                     {
                         $workdone=date('d-M-Y',strtotime($workdone));
                     }
                     $adjustdone=$rowsall["adjustdone"];
                     if($adjustdone!="")
                     {
                         $adjustdone=date('d-M-Y',strtotime($adjustdone));
                     }
                     ?>
                     <tr>
                        <td style="text-align: center;"><?php echo $id; ?></td>
                        <td><?php echo $Name; ?></td>
                        <td><?php echo $BranchName; ?></td>
                        <td><?php echo $Designation; ?></td>
                        <td style="text-align: center;"><?php echo $JoinDate; ?></td>
                        <td><?php echo $TimeSheet; ?></td>
                        <td style="text-align: center;"><?php echo $workdone; ?></td>
                        <td style="border-right: 1px solid #333;text-align: center;"><?php echo $adjustdone; ?></td>
                    </tr>
                     <?php
                   }
                }
          ?>


          </tbody>
       </table>

<?php
}
?>