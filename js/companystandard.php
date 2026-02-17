<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Company Standards Deduction</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/companystandard.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Company Standards Deduction</h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
 <style>
        .aclear
        {
           clear:both;
        }
 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">

             <input type="hidden" id="modifybit" value='0'>

            <div class="row-fluid">
              <div class="span12">
               <div class='span2'>
               <div class="control-group">
                       <select size="23"  id="selectbranch" onchange="setfield(this.value);" style="width: 260px;">
                        <?
                             $row=mysql_query("select * from db_companystandards where CompanyName='$company_name'");
                             while($row1=mysql_fetch_array($row)){
                         ?>
                       <option value='<? echo $row1['Branch']."--".$row1['Sno'] ?>'><? echo $row1['Branch'] ?>---<? echo date('d-m-Y',strtotime($row1['fdate'])) ?></option>
                         <? } ?>
                       </select>
              </div>
              </div>

               <div class='span9 offset1'>
                   <div class="control-group">
                        <div class="span2"><label>Serial No.</label></div>
                        <div class="span1">
                            <div>
                           <input id="serial" name="serial" type="text" class="textcombo-medium" disabled="disabled">
                            </div>
                       </div>
                        <div class="span1"><label>Company</label></div>
                        <div class="span2">
                            <div>
                     <input  type="text" id="company" disabled="disabled" onfocus="loadcompany('company','companystandard_ajax.php?oper=companydropdown','company1');">
                            </div>
                            <div>
                            <i class="icon-search"></i>
                            </div>
                        </div>
                        <div class="span2"><label>Branch</label></div>
                        <div class="span2">
                            <div>
                     <input  type="text" id="branch" disabled="disabled" onfocus="loadbranch('branch','companystandard_ajax.php?oper=branchdropdown','branch1');">
                            </div>
                            <div>
                            <i class="icon-search"></i>
                            </div>
                     </div>
                     <div class="aclear"></div>
                     <hr>
                    </div>
                    <h6>Employee's Deduction</h6>
                     <div class="aclear"></div>



                   <div class="control-group">
                        <div class="span2"><label>Provident Fund (%)</label></div>
                        <div class="span2">
                            <div>
                            <input id="pf" name="pf" type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                        <div class="span4"><label>Provident Fund Slab Amount</label></div>
                        <div class="span2">
                            <div>
                            <input id="pfslabamt" name="pfslabamt"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>

                   <div class="control-group">
                        <div class="span2"><label>ESI (%)</label></div>
                        <div class="span2">
                            <div>
                            <input id="esi" name="esi"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                       <div class="span4"><label>ESI Slab Amount</label></div>
                        <div class="span2">
                            <div>
                            <input id="esislabamt" name="esislabamt"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                     <div class="aclear"></div>
                     <hr>
                    </div>
                     <h6>Employer's Deduction</h6>
                    <div class="aclear"></div>

                   <div class="control-group">
                        <div class="span2"><label>PF A/C No.1 (%)</label></div>
                        <div class="span2">
                            <div>
                            <input id="pfacno1" name="pfacno1"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                        <div class="span4"><label>Admin A/C No.2 (%)</label></div>
                        <div class="span2">
                            <div>
                            <input id="adminacno2" name="adminacno2"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>

                   <div class="control-group">
                        <div class="span2"><label>FPF A/C No.10 (%)</label></div>
                        <div class="span2">
                            <div>
                            <input id="fpfacno10" name="fpfacno10"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                        <div class="span4"><label>INSP A/C No.21 (%)</label></div>
                        <div class="span2">
                            <div>
                            <input id="inspacno21" name="inspacno21"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>

                   <div class="control-group">
                        <div class="span2"><label>ESI-1 (%)</label></div>
                        <div class="span2">
                            <div>
                            <input id="esi1" name="esi1"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                        <div class="span4"><label>EDLI A/C No.22 (%)</label></div>
                        <div class="span2">
                            <div>
                            <input id="edliacno22" name="edliacno22"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>

                   <div class="control-group">
                        <div class="span2"><label>Gratuity (%)</label></div>
                        <div class="span2">
                            <div>
                            <input id="gratuity" name="gratuity"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                        <div class="span4"><label>Bonus(%)</label></div>
                        <div class="span2">
                            <div>
                            <input id="bonus" name="bonus"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>

                   <div class="control-group">
                        <div class="span2"><label>EDLI Amt (%)</label></div>
                        <div class="span2">
                            <div>
                            <input id="edliamt" name="edliamt"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                        <div class="span4"><label>EDLI Balance (%)</label></div>
                        <div class="span2">
                            <div>
                            <input id="edlibalance" name="edlibalance"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>

                   <div class="control-group">
                        <div class="span2"><label>EDLI Ch Date (%)</label></div>
                        <div class="span3">
                            <div>
                            <input  type="text" id=edlidate disabled="disabled">
                            <a href="javascript:NewCal('edlidate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a>
                            </div>
                        </div>

                        <div class="span3"><label>EDLI Bal Amt Ch Date (%)</label></div>
                        <div class="span2">
                        <div>
                        <input  type="text" id=edlibaldate disabled="disabled">
                        <a href="javascript:NewCal('edlibaldate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a>
                        </div>
                        </div>
                    </div>
                    <div class="aclear"></div>

                   <div class="control-group">
                        <div class="span2"><label>Over Time</label></div>
                        <div class="span2">
                            <div>
                            <input id="overtime" name="overtime"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                        <div class="span4"><label>Late Hours</label></div>
                        <div class="span2">
                            <div>
                            <input id="latehours" name="latehours"  type="text" class="textcombo-long" disabled="disabled">
                            </div>
                        </div>
                    </div>
                     <div class="aclear"></div>
                     <div class="control-group">
                        <div class="span2"><label>From Date</label></div>
                        <div class="span2">
                            <div>
                             <input  type="text" id="fdate" name="fdate" disabled="disabled">
                            <a href="javascript:NewCal('fdate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a>
                            </div>
                        </div>
                        <div class="span4"><label>To Date</label></div>
                        <div class="span2">
                            <div>
                             <input  type="text" id="tdate" name="tdate" disabled="disabled">
                             <a href="javascript:NewCal('tdate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>
              </div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center">

               <input type="button" id="new" name="new" class="btn btn-primary" onClick="adddetails();" value="Add New"/>
               <input type="button" id="save" name="save" class="btn" onClick="savedetails();" value="Save" disabled="disabled"/>
               <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editdetails();" value="Edit"/>
               <input type="button" id="cancel" name="cancel" class="btn" onClick="window.location.href='companystandard.php';" value="Cancel" disabled="disabled"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
