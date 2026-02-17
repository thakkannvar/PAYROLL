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
    <title>Monthly Data</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/monthlydata.js"></script>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar" onload="toprecord();">


<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Monthly Data</h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
 <style>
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
               /* border-width: 1px;  */
              width: 420px;
              border-top-left-radius: 5px;
              border-top-right-radius: 5px;
              border-bottom-left-radius: 5px;
              border-bottom-right-radius: 5px;
                    /*  border:1px ;    */

                     /* border-style: groove; */

              padding: 10px;
                     /* margin-bottom: 6px;    */
             /* opacity: 0.9; */
              color: #000;
              background-color: #cccccc;
              position: absolute;
                    /* background-color:  #E5E5E5;   */
                  /*  border-color:#808080;    */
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
           /* border-width: 1px;  */
          width: 350px;
          border-top-left-radius: 5px;
          border-top-right-radius: 5px;
          border-bottom-left-radius: 5px;
          border-bottom-right-radius: 5px;
                /*  border:1px ;    */

                 /* border-style: groove; */

          padding: 10px;
          /* margin-bottom: 6px;    */
          /* opacity: 0.9; */
          color: #000;
          background-color: #cccccc;
          position: absolute;
          /* background-color:  #E5E5E5;   */
          /*  border-color:#808080;    */
          border: 2px solid #006666;
          margin-left:80px;
          margin-top:-40px;
          height: auto;
        }
 </style>
<?
        if($user == "pmt" || $user == "PMT")
        {
         ?>
         <input type="hidden" id="hidden_status" value="PMT">
         <?
       $sql1=mysql_query("select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,m.Basic,m.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.ded_dec,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions,m.Holiday  from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='PMT' order by m.id");
        }
        else
        {
         ?>
         <input type="hidden" id="hidden_status" value="TMP">
         <?
       //echo "select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,e.Basic,e.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.Ded_RDAmount,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions,m.Holiday from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' order by m.id";
       $sql1=mysql_query("select e.BranchName,e.id,e.Name,m.DaysInMonth,e.Staff_Worker,m.Basic,m.DA,e.BalancePL,e.BalanceML,e.BalanceCL,m.Present,m.Absent,m.WeeklyOFF,m.Add_Arrears,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.AdvOpeningBalance,m.Ded_Advance,m.Ded_Other,m.Ded_LIC,m.pf,m.esi,m.ded_dec,m.Ded_TDS,m.ProfTax,m.paymentadjust,m.OTWorkedHrs,m.OTAmount,m.LTDoubleHrs,m.LTDoubleAmt,m.LTSingleHrs,m.LTSingleAmt,m.GrossAmt,m.NetPayment,m.TotalAdditions,m.TotalDeductions,m.Holiday from db_employeemaster e,db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='$user' order by m.id");
        }

       $row1=mysql_fetch_array($sql1);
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
       $AdvOpeningBalance=$row1['AdvOpeningBalance'];
       $Ded_Advance=$row1['Ded_Advance'];
       $Ded_Other=$row1['Ded_Other'];
       $Ded_LIC=$row1['Ded_LIC'];
       $pf=$row1['pf'];
       $esi=$row1['esi'];
       $Ded_RDAmount=$row1['ded_dec'];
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
                             </div>

                          <div class="span4" style='border:1px solid;padding: 5px;'>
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
                        /*if($pertemp == "p" || $pertemp == "P")
                        {
                         //echo "select e.Name,e.id from db_employeemaster e,db_monthlywage m where e.id=m.id and m.month1='$monthsql' and e.Status='PMT' order by m.id";
                       $sql2=mysql_query("select e.Name,e.id from payroll$year.db_employeemaster e,payroll$year.db_monthlywage m where e.CompanyName='$company_name' and e.id=m.id and m.month1='$monthsql' and e.Status='PMT' order by e.Name");
                          while($row2=mysql_fetch_array($sql2)){
                        ?>
                        <option value="<? echo $row2['id'] ?>"><? echo $row2['Name'] ?>--<? echo $row2['id'] ?></option>
                        <?
                       }
                       }
                       else
                       {*/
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
           <!-- other deductions pop up div -->
           <div  class="bor1" id='deductionsdiv' style='display:none'>
           <span id='closediv' onclick='closeotherdeductions();' >x</span>
                   <div class="control-group">
                       <div class="span2"><label>Other</label></div>
                       <div class="span1">
                           <input  type="text"  id="otherpmtdeduct" onkeyup="focustonext(event,this.id);" onkeypress="return isnum(event);" value="<?echo $otherpayments; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span2"><label>Staff Qtr Rent</label></div>
                       <div class="span1">
                           <input  type="text"  id="mobcharges" onkeyup="focustonext(event,this.id);" onkeypress="return isnum(event);" value="<?echo $mobiecharges; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span2"><label>Loan</label></div>
                       <div class="span1">
                           <input  type="text"  id="loandeductamt" onkeyup="focustonext(event,this.id);" onkeypress="return isnum(event);"  value="<?echo $loandeduction; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                   <div class="control-group">
                       <div class="span2"><label>Tiffin</label></div>
                       <div class="span1">
                           <input  type="text"  id="tiffindeductamt" onkeyup="focustonext(event,this.id);" onkeypress="return isnum(event);"  value="<?echo $tiffindeduction; ?>" disabled="disabled" class="textcombo-medium">
                       </div>
                       <div class="aclear"></div>
                   </div>
                       <div class="aclear"></div>
           </div>
                   <!-- <div class="control-group">
                   <div id="closededuction" class="btn btn-primary" onClick="closeotherdeductions();">Ok</div>
                   <div class="aclear"></div>
                   </div> -->
           <!-- other deductions pop up div end -->

                <hr />
                <div id="login2" class="row-fluid">
                <div class="span11 offset1">
                <div>
                   <div class="span3">
                                   <fieldset>
                                   <div class="span10">
                                   <label><h6>ADDITIONS</h6></label>
                                   </div>
                                   </fieldset>
                                   <div class="span5"><label>Total Arrears</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="arrears" name="arrears" onkeypress="return isnumeric(event);" onblur="return addarrear();" type="text" class="textcombo" value="<?echo $Add_Arrears; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                    <div class="aclear"></div>
                                    <div class="span6"><label>Arrears Exc. P.F.</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="arrears_2" name="arrears_2"  type="text" class="textcombo" value="<?echo $new_arrears; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                    <div class="aclear"></div>
                                    <div class="span5"><label>Attn. Alown</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="attnalown" name="attnalown"  type="text" class="textcombo" value="<?echo $Add_AttenAllowance; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                      <div class="aclear"></div>
                                     <div class="aclear"></div>
                                    <div class="span5"><label>Prod. Alown</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="prodalown" name="prodalown"  type="text" class="textcombo" value="<?echo $Add_ProdAllowance; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span5"><label>Conv. Alown</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="convalown" name="convalown"  type="text" class="textcombo" value="<?echo $Add_ConvAllowance; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span5"><label>Sp. Alown</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="spalown" name="spalown"  type="text" class="textcombo" value="<?echo $Add_SpAllowance; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                    <div class="span5"><label>Tea. Alown</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="teaalown" name="teaalown"  type="text" class="textcombo" value="<?echo $Add_TeaAllowance; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                      <div class="span5"><label>Medical. Alown</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="medicalalown" name="medicalalown"  type="text" class="textcombo" value="<?echo $Add_MedAllowance; ?>" disabled="disabled" >
                                       </div>
                                    </div>
                                       <div class="span5"><label>Other. Alown</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="otheralown" name="otheralown"  type="text" class="textcombo" value="<?echo $Add_OtherAllowance; ?>" disabled="disabled">
                                       </div>
                                    </div>
                   </div>
                   <div class="span4">
                                   <fieldset>
                                   <div class="span10">
                                   <label><h6>DEDUCTIONS</h6></label>
                                   </div>
                                   </fieldset>
                                   <div class="span6"><label>Advance Op.Balance</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="advopbal" name="advopbal"  type="text" class="textcombo" value="<?echo $AdvOpeningBalance; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span6"><label>Advance Deduction</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="advdeduction" name="advdeduction" onkeypress="return isnumadvdeduction(event);" onblur="return advancededuction();"  type="text" class="textcombo" value="<?echo $Ded_Advance; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span6"><label><input type="button" class="btn btn-primary" id="otherdeductionbtn" onclick="openotherdeduction();" value="Other Deduction"/></label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="otherdeduction"  name="otherdeduction" onkeypress="return isnumotherdeduction(event);" onblur="return otherdeductions();" type="text" class="textcombo" value="<?echo $Ded_Other; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span6"><label>LIC Deduction</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="licdeduction" name="licdeduction" onkeypress="return isnumlic(event);" onblur="return licdeductions();" type="text" class="textcombo" value="<?echo $Ded_LIC; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span6"><label>Prof Fund(PF)</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="pf" name="pf"  type="text" class="textcombo" value="<?echo $pf; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span6"><label>ESI</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="esi" name="esi"  type="text" class="textcombo" value="<?echo $esi; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span6"><label>SWF</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="rdamount" name="rdamount" onkeypress="return isnumrdamt(event);" onblur="return rddeduction();" type="text" class="textcombo" value="<?echo $Ded_RDAmount; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span6"><label>Other ESI Deduction</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="tdsdeduction" name="tdsdeduction" onkeypress="return isnumtds(event);" onblur="return tdsdeductions();" type="text" class="textcombo" value="<?echo $Ded_TDS; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span6"><label>Prof.Tax</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="proftax" name="proftax"  type="text" class="textcombo" value="<?echo $ProfTax; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                      <div class="span6"><label>Payment Adjustment</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="paymentadjustment" name="paymentadjustment" onkeypress="return isnumpay(event);" type="text" class="textcombo" value="<?echo $paymentadjust; ?>" disabled="disabled">
                                       </div>
                                    </div>
                   </div>
                   <div class="span4">
                                   <fieldset>
                                   <div class="span4">
                                   <label></label>
                                   </div>
                                   </fieldset>
                                   <div class="span5"><label>OT Worked</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="otworked" name="otworked"  type="text" class="textcombo" value="<?echo $OTWorkedHrs; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                    <div class="aclear"></div>
                                    <div class="span5"><label>OT Amount</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="otamount" name="otamount"  type="text" class="textcombo" value="<?echo $OTAmount; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                      <div class="aclear"></div>
                                     <div class="aclear"></div>
                                    <div class="span5"><label>Late Double Hrs</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="latedoublehrs" name="latedoublehrs"  type="text" class="textcombo" value="<?echo $LTDoubleHrs; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span5"><label>Late Double Amt</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="latedoubleamount" name="latedoubleamount"  type="text" class="textcombo" value="<?echo $LTDoubleAmt; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span5"><label>Late Single Hrs</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="latesinglehrs" name="latesinglehrs"  type="text" class="textcombo" value="<?echo $LTSingleHrs; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                    <div class="span6"><label>Late Single Amount</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="latesingleamount" name="latesingleamount"  type="text" class="textcombo" value="<?echo $LTSingleAmt; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                      <div class="span5"><label>Gross Amount</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="grossamount" name="grossamount"  type="text" class="textcombo" value="<?echo $GrossAmt; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                       <div class="span5"><label>Net Payment</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="netpayment" name="netpayment"  type="text" class="textcombo" value="<?echo $NetPayment; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span5"><label>Total Addition</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="totaladdition" name="totaladdition"  type="text" class="textcombo" value="<?echo $TotalAdditions; ?>" disabled="disabled">
                                       </div>
                                    </div>
                                     <div class="span5"><label>Total Deduction</label></div>
                                    <div class="span2">
                                       <div>
                                             <input id="totaldeduction" name="totaldeduction"  type="text" class="textcombo" value="<?echo $TotalDeductions; ?>" disabled="disabled">
                                       </div>
                                    </div>
                   </div>
                </div>
                </div>
                </div>
        </div>
          <div id="btn1" class="btn-toolbar" style="width: 625px;">
               <input type="button" id="top" name="top" class="btn btn-primary" onClick="toprecord();" value="Top"/>
               <input type="button" id="bottom" name="bottom" class="btn btn-primary" onClick="bottomrecord();" value="Bottom"/>
               <input type="button" id="previous" name="previous" class="btn btn-primary" onClick="previousrecord();" value="Previous"/>
               <input type="button" id="next" name="next" class="btn btn-primary" onClick="nextrecord();" value="Next"/>
               <input type="button" id="save" name="save" class="btn" onClick="savedetails();" value="Save" disabled="disabled"/>
               <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editdetails();" value="Edit"/>
               <input type="button" id="cancel" name="cancel" class="btn btn-primary" onClick="window.location.href='monthlydata.php';" value="Cancel"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
               <input type="button" id="locate" name="locate" class="btn btn-primary" onClick="locate();" value="Locate"/>
           </div>      <div class="aclear"></div>

        </div>
        </div>

        <?include("footer.php");?>
        </div>
        <!-- <script type="text/javascript">
         toprecord();
         </script>-->
        </body>
        </html>


