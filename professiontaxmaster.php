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
    <title>Profession Tax Master</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/professiontaxmaster.js"></script>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Profession Tax Master</h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">

            <input type="hidden" id="modifybit" value="0" />

            <div class="row-fluid">
              <div class="span10 offset2">
               <div class='span2'>
               <div class="control-group">
                              <select size="20"  id="selectproftax" style="width: 150%;" onchange="setfield(this.value);">
                               <?
                                   $row=mysql_query("SELECT DISTINCT NAME AS BranchName FROM db_branchmaster where companyname='$company_name' order by name");
                                   while($row1=mysql_fetch_array($row)){
                               ?>
                               <option value="<? echo $row1['BranchName'] ?>"><? echo $row1['BranchName'] ?></option>
                               <? } ?>
                             </select>
              </div>
              </div>

               <div class='span8'>
                   <div class="control-group">
                        <div class="span4"><label>State</label></div>
                        <div class="span2">
                            <div>
         <input  type="text" id="state" disabled="disabled" onfocus="loadstate('state','professiontaxmaster_ajax.php?oper=statedropdown','state1');">
                            </div>
                            <div>
                            <i class="icon-search"></i>
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>

                   <div class="control-group">
                        <div class="span4"><label>Branch</label></div>
                        <div class="span2">
                            <div>
         <input  type="text" id="branch" disabled="disabled" onfocus="loadbranch('branch','professiontaxmaster_ajax.php?oper=branchdropdown','branch1');">
                            </div>
                            <div>
                            <i class="icon-search"></i>
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>

                      <div class="control-group">
                        <div class="span4"><label>Slab From</label></div>
                        <div class="span3">
                            <div>
                            <input id="slabfrom" name="slabfrom"  type="text" disabled="disabled" class="textcombo">
                            </div>
                        </div>
                    </div>
                     <div class="aclear"></div>

                      <div class="control-group">
                        <div class="span4"><label>Slab To</label></div>
                        <div class="span3">
                            <div>
                            <input id="slabto" name="slabto"  type="text" disabled="disabled" class="textcombo">
                            </div>
                        </div>
<!--                        <div class="span4">
                            <div>
                              <input type="button" id="removegrid" name="removegrid" class="btn btn-primary" onClick="removegrid();" value="Remove From Grid"/>
                            </div>
                        </div>-->
                    </div>
                     <div class="aclear"></div>

                      <div class="control-group">
                        <div class="span4"><label>Amount</label></div>
                        <div class="span3">
                            <div>
                            <input id="amount" name="amount"  type="text" disabled="disabled" class="textcombo">
                            </div>
                        </div>
                        <div class="span2">
                            <div>
                              <input type="button" id="addgrid" name="addgrid" class="btn btn-primary" onClick="addgrid();" value="Add To Grid"/>
                            </div>
                        </div>
                        <div class="span2">
                            <div>
                              <input type="button" id="remove" name="remove" class="btn btn-primary" onClick="removefromtextbox();" value="Remove"/>
                            </div>
                        </div>
                    </div>
                     <div class="aclear"></div>


                      <div class="control-group">
                        <div class="span2"><label></label></div>
                                            <div class="span10" id="griddiv" style='border:1px solid;height:160px;overflow:auto;'>
						                        <table width="100%" cellspacing=0 cellpadding=0 border=0 id="dataTable">
							                        <tr>

    						                        </tr>
                                                     <tr>
                                                      <td></td>
                                                      </tr>
						                        </table>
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
               <input type="button" id="cancel" name="cancel" class="btn" onClick="window.location.href='professiontaxmaster.php';" value="Cancel" disabled="disabled"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
