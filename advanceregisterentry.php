<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
?>
<!DOCTYPE html>
<?
	if((isset($_SESSION["username"])) && $_SESSION["username"]!="")
{   ?>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Company Master</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
       <?include("menubar.php");?>

<body data-spy="scroll" data-target=".bs-docs-sidebar">

<div class="container">

<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Advance Register Entry</h5></td>
<td><h5><?echo $_SESSION['MONTH'];?>  <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
<style>
    .aclear {
        clear: both;
    }
     .popup
        {
          	position:absolute;
           	/*background-color: #ffffff;  */
            border: 1px solid #ccc;
           /* border: 1px solid rgba(0, 0, 0, 0.2);   */
            background-color:#F0F0F0;
          	padding:2px;
          	color:#0568A1;
          	text-decoration:none;
          	font-size:10px;
          	width: 200px;
          	overflow: auto;
          	text-align:center;
        }


</style>
 <input type="hidden" name="modflag" id="modflag" value="0"/>
 <input type="hidden" name="flag" id="flag" value="0"/>


<div class="marketing">
<div class="hero-unit">
<div class="well">
<input type="hidden" id="modifybit" value='0'>
 <input type="hidden" id="deleteclkbit" value='0'>
<div class="row-fluid">
 <div class="span10 offset1">

        <div class="span6 ">


                   <div class="control-group">

                    <div class="span5"><label>Advance Voucher No.</label></div>
                    <div class="span5">
                    <?
                        $sql=mysql_query("select max(voucherno) as maxid from db_advanceregisterentry");
                        $num=mysql_num_rows($sql);
                        if($num>0)
                        {
                          $row=mysql_fetch_array($sql);
                          $maxid=$row['maxid']+1;
                        }
                    ?>
                    <input type="hidden" name="maxid"  id="maxid"  value='<? echo $maxid;?>'/>
                    <input type="text" name='txtVoucherNo' id='txtVoucherNo' onclick="getvoucherno('txtVoucherNo','advanceregisterentry_ajax.php?oper=getvoucherno','txtVoucherNo')" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                    <div class="control-group">
                    <div class="span5"><label>Branch</label></div>
                    <div class="span5">
                    <input type="text" name='txtBranch' id='txtBranch' onclick="getbranchname('txtBranch','advanceregisterentry_ajax.php?oper=getbranchname','txtBranch')" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                    <div class="control-group">
                    <div class="span5"><label>Employee Name</label></div>
                    <div class="span5">
                    <input type="text" name='txtEmployeeName' id='txtEmployeeName' onclick="getemployeename('txtEmployeeName','advanceregisterentry_ajax.php?oper=getemployeename','txtEmployeeName')" disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span5"><label>Date of Transfer</label></div>
                    <div class="span4">
                     <input id="txtDateofTransfer"  name="txtDateofTransfer" type="text" disabled="disabled" value="<?echo date('d-m-Y')?>"  autocomplete="off">
                       <a href="javascript:NewCal('txtDateofTransfer','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a>
                    </div>
                    <div class="aclear"></div>
                    </div>
                    <!--- onclick="load('state','companymaster_ajax.php?oper=dropdown','grpid')" -->

                   <div class="control-group">
                    <div class="span5"><label>Adv Amount</label></div>
                    <div class="span5">
                    <input type="text" name='txtAdvAmount' id='txtAdvAmount' disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>

                   <div class="control-group">
                    <div class="span5"><label>Monthly Deduction</label></div>
                    <div class="span5">
                    <input type="text" name='txtMonthlyded' id='txtMonthlyded' disabled/>
                    </div>
                    <div class="aclear"></div>
                    </div>
        </div>
    </div>
</div>
<div class="aclear"></div>

</div>
               <div class="btn-toolbar" style="width: 600px;">
               <input type="button" id="addnew" name="addnew" class="btn btn-primary" onClick="adddetails();" value="New"/>
               <input type="button" id="save" name="save" class="btn" onClick="savedetails();" value="Save" disabled="disabled"/>
               <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editdetails();" value="Edit"/>
               <input type="button" id="delete" name="delete" class="btn" onClick="deletefunc();" value="Delete" disabled="disabled"/>
               <input type="button" id="search" name="search" class="btn btn-primary" onClick="search();" value="Search"/>
               <input type="button" id="cancel" name="cancel" class="btn" onClick="window.location.href='advanceregisterentry.php';" value="Cancel" disabled="disabled"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onclick="window.location.href='companyhome.php';" value="Close"/>
               </div>
               <div class="aclear"></div>

</div>
</div>

  <?include("footer.php");?>
</div>


<!-- Analytics
================================================== -->
<script type="text/javascript" src="js/advanceregisterentry.js"></script>
</body>
</html> <?
}
else
{   ?>
      <script> window.location.href='index.php';    </script>

      <?
}
  ?>

