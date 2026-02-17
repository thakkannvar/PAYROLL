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
    <title>Form 7 Summary</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/form7esisummary.js"></script>
<style>
        .aclear
        {
           clear:both;
        }
 </style>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Form 7 Summary</h5></div>
 

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">
            <div class="row-fluid">
              <div class="span12">
                                    <div class="span4">
                                    <label>
                                         <input  class="span1" type="radio" id="pmt" name="allselect">
                                         PMT
                                    </label>
                                   </div>
                                   <div class="span2">
                                    <label>
                                         <input  class="span1" type="radio" id="branchwise" name="allselect">
                                         Branchwise
                                    </label>
                                   </div>
                                   <div class="span2"><div>
                        <input  type="text" id="branch"  onfocus="loadbranch('branch','proftaxreport_ajax.php?oper=branchdropdown','branch1');">
                            </div>
                            <div>
                            <i class="icon-search"></i>
                            </div>
                        </div>

            </div>    <div class="aclear"></div>
            <div class="span12">
                   <div class="control-group">
                       <div class="span5"><label>As On Date</label></div>
                       <div class="span2">
                        <input  type="date" id=asondate value="<?php echo date('Y-m-d')?>">
                        <!-- <a href="javascript:NewCal('asondate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a> -->
                       </div>
                       <div class="aclear"></div>
                    </div>
                    <div class="aclear"></div>
            </div>
        </div>

        </div>

                <div class="btn-toolbar" style="text-align: center;width:215px;">
               <input type="button" id="preview" name="preview" class="btn btn-primary" onClick="editdetails();" value="Preview"/>
               <input type="button" id="print" name="print" class="btn btn-primary" onClick="editdetails();" value="Print"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
