<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $pertemp=$_REQUEST['pertemp'];  //temporary or permanent employee
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $month1=date('m',strtotime($month));
        $monthsql=$month1."/".$year;
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Salary Increment Details</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/salaryincrement.js"></script>


<style type="text/css">
tr:hover
{
        background-color:#C4E1FF;
}


 
 .aclear
 {
 clear:both;
 }
 .textcombo-medium{
 width:50px;
 margin-right: 3px;;
 }
 .textcombosmall 
 {
    margin-right: 3px;
    width: 30px;
 }
        .locateclass
        {
              width: 420px;
              border-top-left-radius: 5px;
              border-top-right-radius: 5px;
              border-bottom-left-radius: 5px;
              border-bottom-right-radius: 5px;
              padding: 10px;

              color: #000;
              background-color: #cccccc;
              position: absolute;
              border: 2px solid #006666;

              margin-left:350px;
              margin-top:-180px;
              height: auto;
        }
        .popup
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
        }
        #closediv 
        {
          float:right;
          display:inline-block;
          padding:1px 1px;
          background: #ccc;
          color: red;
          cursor:pointer;
        }
        .bor1
        {
          width: 320px;
          border-top-left-radius: 5px;
          border-top-right-radius: 5px;
          border-bottom-left-radius: 5px;
          border-bottom-right-radius: 5px;

          padding: 10px;
          color: #000;
          background-color: #cccccc;
          position: absolute;
          border: 2px solid #006666;
          margin-left:80px;
          margin-top:-40px;
          height: auto;
        }
         
 </style>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar" onload="toprecord();">


<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Salary Increment Details</h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>

<?
        if($user == "pmt" || $user == "PMT")
        {
         ?>
         <input type="hidden" id="hidden_status" value="PMT">
         <?
       $sql1=mysql_query("select e.JoinDate,e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,e.Basic,e.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions,m.Holiday  from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='PMT' order by m.id");
        }
        else
        {
         ?>
         <input type="hidden" id="hidden_status" value="TMP">
         <?
       //echo "select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,e.Basic,e.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions,m.Holiday from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' order by m.id";
       $sql1=mysql_query("select e.JoinDate,e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,e.Basic,e.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions,m.Holiday from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' order by m.id");
        }

       $row1=mysql_fetch_array($sql1);
       $jdate=date('d-m-Y',strtotime($row1['JoinDate']));
       $BranchName=$row1['BranchName'];
       $id=$row1['id'];
       $Name=$row1['Name'];
       $DaysInMonth=$row1['DaysInMonth'];
       $Staff_Worker=$row1['Staff_Worker'];
       $Basic=$row1['Basic'];
       $DA=$row1['DA'];
       $Present=$row1['Present'];
       $Absent=$row1['Absent'];
       $WeeklyOFF=$row1['WeeklyOFF'];
       $Balance_PL=$row1['BalancePL'];
       $Balance_ML=$row1['BalanceML'];
       $Balance_CL=$row1['BalanceCL'];
       $Add_Arrears=$row1['Add_Arrears'];
       $Add_AttenAllowance=$row1['Add_AttenAllowance'];
       $Add_ProdAllowance=$row1['Add_ProdAllowance'];
       $Add_ConvAllowance=$row1['Add_ConvAllowance'];
       $Add_SpAllowance=$row1['Add_SpAllowance'];
       $Add_TeaAllowance=$row1['Add_TeaAllowance'];
       $Add_MedAllowance=$row1['Add_MedAllowance'];
       $Add_OtherAllowance=$row1['Add_OtherAllowance'];
       $totalallowance=$Add_AttenAllowance+$Add_ProdAllowance+$Add_ConvAllowance+$Add_SpAllowance+$Add_TeaAllowance+$Add_MedAllowance+$Add_OtherAllowance;
       $AdvOpeningBalance=$row1['AdvOpeningBalance'];
       $Ded_Advance=$row1['Ded_Advance'];
       $Ded_Other=$row1['Ded_Other'];
       $Ded_LIC=$row1['Ded_LIC'];
       $pf=$row1['pf'];
       $esi=$row1['esi'];
       $Ded_RDAmount=$row1['Ded_RDAmount'];
       $Ded_TDS=$row1['Ded_TDS'];
       $ProfTax=$row1['ProfTax'];
       $paymentadjust=$row1['paymentadjust'];
       $OTWorkedHrs=$row1['OTWorkedHrs'];
       $OTAmount=$row1['OTAmount'];
       $LTDoubleHrs=$row1['LTDoubleHrs'];
       $LTDoubleAmt=$row1['LTDoubleAmt'];
       $LTSingleHrs=$row1['LTSingleHrs'];
       $LTSingleAmt=$row1['LTSingleAmt'];
       $GrossAmt=$row1['GrossAmt'];
       $NetPayment=$row1['NetPayment'];
       $TotalAdditions=$row1['TotalAdditions'];
       $TotalDeductions=$row1['TotalDeductions'];
       $holiday=$row1['Holiday'];
       $new_arrears=$row1['arrears'];
?>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">

              <input type="hidden" id="emphiddenid" value="<?php echo $row1['id'] ?>" >
              <div class="row-fluid" id="login1">
                <div class="span12">
                      <div class="span12">
                                <div class="span8">
                                    <div class="span3"><label>Branch Name</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="branchname" name="branchname"  type="text" disabled="disabled" value="<?echo $BranchName; ?>">
                                       </div>
                                    </div>
                                    <div class="span5"><label>Staff/Worker</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="staffworker" name="staffworker"  type="text" class="textcombosmall" value="<?echo $Staff_Worker; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="aclear"></div>
                                <div class="control-group">
                                     <div class="span3"><label>Employee ID</label></div>
                                     <div class="span8">
                                       <div>
                                             <input id="empid" name="empid" type="text" value="<?echo $id; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="aclear"></div>
                              </div>

                                <div class="control-group">
                                    <div class="span3"><label>Employee Name</label></div>
                                    <div class="span8">
                                       <div>
                                              <input id="empname" name="empname" style="width: 240px;"  type="text" value="<?echo $Name; ?>"  disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="aclear"></div>
                               </div>
                                 <div class="control-group">
                                    <div class="span3"><label>Days in Month</label></div>
                                   <div class="span8">
                                       <div>
                                            <input id="daysinmonth" name="daysinmonth"  type="text" value="<?echo $DaysInMonth; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="aclear"></div>
                               </div>
                               <div class="control-group">
                                     <div class="span3"><label>Basic Amount</label></div>
                                    <div class="span3">
                                       <div>
                                             <input id="basic" name="basic"  type="text" class="textcombo" value="<?echo $Basic; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                    <div class="span1"><label>DA</label></div>
                                    <div class="span1">
                                       <div>
                                             <input id="da" name="da"  type="text" class="textcombo" value="<?echo $DA; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                    
                               </div>
                               <div class="aclear"></div>
                               <div class="control-group">
                                  <div class="span3"><label><input type="button" class="btn btn-primary" id="allown" onkeypress="allowance(event);" onclick="allowance(event);" value="Allowances"></label>
                                  </div>
                                      <div class="span1">
                                           <input  id="totalallowance" type="text" class="textcombo" value="<?echo $totalallowance;?>"  disabled="disabled">
                                      </div>
                                    <div class="span3"><label>Gross</label></div>
                                    <div class="span1">
                                       <div>
                                             <input id="grossdips" name="grossdips"  type="text" class="textcombo" value="<?echo $totalallowance+$DA+$Basic; ?>" disabled="disabled">
                                       </div>
                                    </div>

                                    <div class="span3"><label>Joining Date</label></div>
                                    <div class="span1">
                                       <div>
                                             <input id="jdate" name="jdate"  type="text" class="textcombo" value="<?echo $jdate ?>" disabled="disabled">
                                       </div>
                                    </div>
                                      <div class="aclear"></div>
                                  </div>
                             </div>

                          <div class="span4" style='display: none;border:1px solid;padding: 5px;'>
                           <div class="control-group">
                          <div class="span4"><label>Leave Details</label></div>
                           <div class="aclear"></div>
                          </div>
                             <div class="control-group">
                             <div class="span2"><label>PL</label></div>
                             <div class="span1"><input  type="text"  id="pl"  class="textcombosmall" value="<?echo $Balance_PL; ?>" disabled="disabled"></div>
                             <div class="span2"><label>ML</label></div>
                             <div class="span1"><input  type="text"  id="ml"  class="textcombosmall" value="<?echo $Balance_ML; ?>" disabled="disabled"></div>
                             <div class="span2"><label>CL</label></div>
                             <div class="span1"><input  type="text"  id="cl"  class="textcombosmall" value="<?echo $Balance_CL; ?>" disabled="disabled"></div>
                               <div class="aclear"></div>
                             </div>

                             <div class="control-group">
                             <div class="span4"><label>Present</label></div>
                             <div class="span1"><input  type="text"  id="present"  class="textcombo" value="<?echo $Present; ?>" disabled="disabled"></div>
                                <div class="aclear"></div>
                             </div>

                             <div class="control-group">
                             <div class="span4"><label>Absent</label></div>
                             <div class="span1"><input  type="text"  id="absent"  class="textcombo" value="<?echo $Absent; ?>" disabled="disabled"></div>
                                <div class="aclear"></div>
                             </div>

                             <div class="control-group">
                             <div class="span4"><label>Weekly Off</label></div>
                             <div class="span1"><input  type="text"  id="weeklyholiday"  class="textcombo" value="<?echo $WeeklyOFF; ?>" disabled="disabled"></div>
                                <div class="aclear"></div>
                             </div>

                             <div class="control-group">
                             <div class="span4"><label>Holiday</label></div>
                             <div class="span1"><input  type="text"  id="txtholiday" name="txtholiday" class="textcombo" value="<?echo $holiday; ?>" disabled="disabled"></div>
                                <div class="aclear"></div>
                             </div>
                          </div> 

                     </div>
                     </div>

                </div>
          <!-- locate pop up div  -->
           <div  class="locateclass" id='locatediv' style='display:none' onkeypress="locatediv_close();">
           <input type="text" id='locateid1' name='locateid1' onfocus="getsubcode('locateid1','monthlydata_ajax.php?oper=getsubcode&pertemp=<?php echo $pertemp; ?>','locateid');" onkeydown="focustolocate(event);" style="width:400px;" onkeydown='loadlocate(event);'/>
                   <div class="control-group" id='locatesearchid' name='locatesearchid'>
                      <select size="10" class="select-list" id="locateid" style="width:420px;" onkeydown="loadlocate(event);" onchange="setfield(this.value);">
                    <?
                       $sql2=mysql_query("select e.Name,e.id from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql'  order by e.id");
                          while($row2=mysql_fetch_array($sql2)){
                        ?>
                        <option value="<? echo $row2['id'] ?>"><? echo $row2['Name'] ?>--<? echo $row2['id'] ?></option>
                        <?
                       }
                        // }
                   ?>
                      </select>
                   <div class="aclear"></div>
                   </div>
                   <div class="control-group">
             <!--     <div id="loadlocate" class="btn btn-primary" onClick="loadlocate();">Ok</div>-->
                   <div class="aclear"></div>
                   </div>
           </div>
           <!-- locate pop up div end -->

           <!--   allowance pop up div    -->
               <div  class="bor1" id='allowancediv' style='display:none'>
                    <span id='closediv' onclick='closeallowancediv();'>x</span>
                   <div class="control-group">
                       <div class="span1"><label>Atten.Allown.</label></div>
                       <div class="span2">
                           <input  type="text"  id="attenallown" onkeyup="focustonext(event,this.id);" onkeypress="return isnum(event);" value="<?echo $Add_AttenAllowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span1"><label>Prod.Allown.</label></div>
                       <div class="span2">
                           <input  type="text"  id="prodallown" onkeyup="focustonext(event,this.id);" onkeypress="return isnum(event);" value="<?echo $Add_ProdAllowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span1"><label>Conv.Allown.</label></div>
                       <div class="span2">
                           <input  type="text"  id="convallown" onkeyup="focustonext(event,this.id);" onkeypress="return isnum(event);" value="<?echo $Add_ConvAllowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span1"><label>HRA</label></div>
                       <div class="span2">
                           <input  type="text"  id="spallown" onkeyup="focustonext(event,this.id);" onkeypress="return isnum(event);" value="<?echo $Add_SpAllowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span1"><label>Tea.Allown.</label></div>
                       <div class="span2">
                           <input  type="text"  id="teaallown" onkeyup="focustonext(event,this.id);" onkeypress="return isnum(event);" value="<?echo $Add_TeaAllowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span1"><label>Medical.Allown.</label></div>
                       <div class="span2">
                           <input  type="text"  id="medicalallown" onkeyup="focustonext(event,this.id);" onkeypress="return isnum(event);" value="<?echo $Add_MedAllowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span1"><label>Other.Allown.</label></div>
                       <div class="span2">
                           <input  type="text"  id="otherallown" onkeyup="focustonext(event,this.id);" onkeypress="return isnum(event);" value="<?echo $Add_OtherAllowance; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
               </div>
          <!-- locate pop up div  -->
          <hr/>
          <!-- <div class="clear">&nbsp;&nbsp;</div> -->
          <div class="container">  
              <div class="table-responsive" style="overflow-y:auto; height: 250px;" >  
                   <table id="employee_data" class="table table-striped table-bordered">  
                        <thead>  
                             <tr>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;border-left: 1px solid;'>SI No.</th>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Name of Employee</th>
                                <!-- <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Date of Birth</th> -->
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Date of Join</th>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Basic</th>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>DA</th>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Atten. Allown.</th>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Prod. Allown.</th>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Conv. Allown.</th>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>HRA</th>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Tea. Allown.</th>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Medical. Allown.</th>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Other Allown.</th>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Increment.</th>
                                <th style='text-align: center;font-size: 12px;border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;'>Modify Date</th>
                             </tr>  
                        </thead> 
                        <tbody id="employeedetails">
                          <?php

                          ?>
                        </tbody>
                   </table>  
              </div>  
         </div>
          
          <div id="btn1" class="btn-toolbar" style="width: 750px;">
               <input type="button" id="top" name="top" class="btn btn-primary" onClick="toprecord();" value="Top"/>
               <input type="button" id="bottom" name="bottom" class="btn btn-primary" onClick="bottomrecord();" value="Bottom"/>
               <input type="button" id="previous" name="previous" class="btn btn-primary" onClick="previousrecord();" value="Previous"/>
               <input type="button" id="next" name="next" class="btn btn-primary" onClick="nextrecord();" value="Next"/>
               <input type="button" id="save" name="save" class="btn" onClick="savedetails();" value="Save" disabled="disabled"/>
               <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editdetails();" value="Edit"/>
               <input type="button" id="cancel" name="cancel" class="btn btn-primary" onClick="window.location.href='salaryincrement.php';" value="Cancel"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
               <input type="button" id="locate" name="locate" class="btn btn-primary" onClick="locate();" value="Locate"/>
               <input type="button" id="history" name="history" class="btn btn-primary" onClick="salaryhistory();" value="Load history"/>
          </div>      <div class="aclear"></div>

        </div>
        </div>
        </div>
        <?include("footer.php");?>
        </div>
        <!-- <script type="text/javascript">
         toprecord();
         </script>-->
        </body>
        </html>

