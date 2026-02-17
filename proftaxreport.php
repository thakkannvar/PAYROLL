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
    <title>Profession Tax Summary</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/proftaxreport.js"></script>
<script>
function branchfun()
{
  document.getElementById('statediv').style.display="none";
 document.getElementById('branchdiv').style.display="block";
    document.getElementById('branch').focus();
}
function allfun()
{
  document.getElementById('statediv').style.display="none";
 document.getElementById('branchdiv').style.display="none";
}
function statefun()
{
  document.getElementById('statediv').style.display="block";
 document.getElementById('branchdiv').style.display="none";
    document.getElementById('state').focus();   
}
</script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Profession Tax Summary</h5></div>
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
               <div class='span12'>
               <div class="control-group">
                                    <div class="span4">
                                    <label>
                                         <input  class="span1" type="radio" id="branchwise" name="allselect" onclick="branchfun();">
                                         Branchwise
                                    </label>
                                   </div>
                                   <div class="span2">
                                    <label>
                                         <input  class="span1" type="radio" id="all" name="allselect" onclick="allfun();">
                                         All
                                    </label>
                                   </div>
                                   <div class="span3">
                                    <label>
                                         <input  class="span1" type="radio" id="statewise" name="allselect" onclick="statefun();">
                                         Statewise
                                    </label>
                                   </div>
              </div>
              </div>
                <div class="aclear"></div>

                <div class="span12">
                      <div class="control-group" id="branchdiv" style="display: none;">
                        <div class="span5"><label>Select Branch</label></div>
                        <div class="span2">
                            <div>
          <input  type="text" id="branch"  onfocus="loadbranch('branch','proftaxreport_ajax_dropdown.php?oper=branchdropdown','branch1');">
                            </div>
                            <div>
                            <i class="icon-search"></i>
                            </div>
                        </div>
                    </div>
                    <div class="control-group" id="statediv" style="display: none;">
                        <div class="span5"><label>Select State</label></div>
                        <div class="span2">
                            <div>
          <input  type="text" id="state"  onfocus="loadstate('state','proftaxreport_ajax_dropdown.php?oper=statedropdown','state1');">
                            </div>
                            <div>
                            <i class="icon-search"></i>
                            </div>
                        </div>
                    </div>
                     <div class="aclear"></div>
                </div>


            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width:180px;">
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
