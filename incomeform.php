<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        $user = $_SESSION["status"];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=ISO-8859-1">
    <title>TDS Form</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/incomeform.js"></script>


</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>TDS Form</h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
        fieldset {
    background-color: #ffffff;
    border: 1px solid #cccccc;
    color: #003399;
    font-family: Verdana;
    font-size: 12px;
    font-weight: bold;
}
 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">
            <div class="row-fluid">
              <div class="span12">

                   <div class="control-group" style="padding-left:386px;">
                    <fieldset style="width:337px; height: 107px;padding:20px;">
                       <table>
                       <tr>
                       <td align="right"><input type="checkbox" id='indivisual_chkbox' name='indivisual_chkbox' onclick="enable_branch();"/> </td>
                       <td align="left" colspan="2">Indivisual</td>
                       <td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
                       <td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
                       <td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
                       
                       <td align="right" ><input type="checkbox" id='tds_summary_chkbox' name='tds_summary_chkbox'/></td>
                       <td align="left" colspan="2">To Summary</td>
                       <td>&nbsp;&nbsp;</td>
                       <td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
                       <td><input type="checkbox" id='month1' name='month1'/></td>
                       <td>To Month</td>
                       
                       </tr>
                       <table>
                    </fieldset>
                       <table>
                       <tr>
                       <td>&nbsp;&nbsp;</td>
                       <td colspan="8">
                            <input type="text" style="width:300px;" name="indivisual_textbox" id="indivisual_textbox" onfocus="loadbranch('indivisual_textbox','incomeformajax.php?oper=employees','employee');" disabled/>
                             <input type="hidden" id="employee" value=0/>
                            <i class="icon-search" style=' margin-left: 1px;'></i>
                       </td>



                       </tr>

                       <tr>
                       <td style="padding-top:18px;">Month</td>
                       <td><input  type="text" id="cdate"></td>

                       <td colspan="2" style="padding-left:50px;">Branch name</td>
                       <td colspan="2"><input type="text" id="branch_name" name="branch_name" onfocus="loadbranch('branch_name','incomeformajax.php?oper=branchdropdown','branchname');" />
                             <input type="hidden" id="branchname" value=0/>
                            <i class="icon-search" style=' margin-left: 1px;'></i>
                       </td>
                       <td><input type="checkbox" id='branch_all' name='branch_all' onclick="branch_all_fun()"/></td>
                       <td>All</td>
                       </tr>
                       <tr>
                       <td>&nbsp;&nbsp;</td>
                       <td>&nbsp;&nbsp;</td>
                       <!--<td colspan="2" style="padding-left:90px;padding-rigth:10px;">Status</td>     -->
                       <td colspan="2" hidden='hidden'>
                          <select type="text" id="status" name="status" style="width:126px;" />
                          <option value="-1">--Select--</option>
                          <option value='PMT'>PMT</option>
                          <option value='TMP'>TMP</option>
                          </select>
                       </td>
                       <td ><input type="checkbox" id='status_all' name='status_all' onclick="status_all_fun()" hidden='hidden'/></td>
                       <!--<td>All</td> -->
                       </tr>
                       </table>
                    </div>

            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width:225px;">
               <input type="button" id="view" name="view" class="btn btn-primary" onClick="incomeform_report();" value="View"/>
               <input type="button" id="cancel" name="cancel" class="btn btn-primary" onClick="window.location.href='incomeform.php';" value="Cancel"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
