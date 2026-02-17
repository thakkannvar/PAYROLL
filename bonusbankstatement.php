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
    <title>Bonus Bank Statement</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/bonusbank.js"></script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Bonus Bank Statement</h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">
            <div class="row-fluid">
              <div class="span12">
                   <div class="control-group">
                       <div class="span2"><label>Company Name</label></div>
                       <div class="span2">
                        <input  type="text" id=current readonly="readonly" value="<?echo $company_name;?>">
                       </div>
                       <div class="span4"><label>Enter Cheque No.</label></div>
                       <div class="span2">
                        <input  type="text" id=cheque>
                       </div>
                       <div class="aclear"></div>
                    </div>
                   <div class="control-group">
                       <div class="span2"><label>Bank Name</label></div>
                       <div class="span2">
          <input  type="text" id="bankname" onfocus="loadbankname('bankname','bonusbank_ajax.php?oper=banknamedropdown','bankname1');">
                       </div>
                       <div class="span4"><label>Date</label></div>
                       <div class="span2">
                         <input  type="Date" id="reportdate">
                        <!-- <a href="javascript:NewCal('reportdate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a> -->
                       </div>
                       <div class="aclear"></div>
                    </div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width:225px;">
               <input type="button" id="preview" name="preview" class="btn btn-primary" onClick="viewreport();" value="Preview"/>
              <!-- <input type="button" id="print" name="print" class="btn btn-primary" onClick="editdetails();" value="Print"/>-->
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
