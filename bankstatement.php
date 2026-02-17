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
    <title>Bank Statement</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/bankstatement.js"></script>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Bank Statement</h5></div>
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
               <div class='span6'>
                   <div class="control-group">
                        <div class="span6"><label>Company Name</label></div>
                        <div class="span2">
                            <div>
                            <input id="companyname" name="companyname"  disabled="disabled" style="width: 225px;" type="text" value="<?echo $company_name;?>">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>
                      <div class="control-group">
                        <div class="span6"><label>Enter Cheque No.</label></div>
                        <div class="span2">
                            <div>
                            <input id="chequeno" name="chequeno"  type="text">
                            </div>
                        </div>
                    </div>
                     <div class="aclear"></div>
              </div>

               <div class='span6'>
                   <div class="control-group">
                        <div class="span3"><label>Select Bank Name</label></div>
                        <div class="span2">
                            <div>
     <input  type="text" id="bankname" onfocus="loadbankname('bankname','employeemaster_ajax.php?oper=banknamedropdown','bankname1');">
                            </div>
                            <div>
                            <i class="icon-search"></i>
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>
                      <div class="control-group">
                        <div class="span3"><label>Date</label></div>
                        <div class="span2">
                            <div>
                    <input  type="Date" id=statementdate>
                     <!-- <a href="javascript:NewCal('statementdate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a> -->
                     </div>
                        </div>
                    </div>
                     <div class="aclear"></div>
              </div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width: 160px;">
               <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewreport();" value="View"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
