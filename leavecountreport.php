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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Leave Count Report</title>

    <?include("menubar.php");?>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Leave Count Report</h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
 </style>
<script type="text/javascript" src="js/leavecountreport.js"></script>
<script type="text/javascript">
  
    function selectfun()
  {
         document.getElementById('emp').disabled=false;
  }
  function allfun()
  {
         document.getElementById('emp').disabled=true;
  }
 </script>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">

            <div class="row-fluid">
              <div class="span12">
              <div>&nbsp;</div>
              <div style="margin-left: -170px" class="control-group">
                                    <div class="span4">
                                    <label>
                                         <input  class="span1" type="radio" checked="checked" id="all" name="allselect" onclick="allfun();">
                                         All
                                    </label>
                                   </div>
                                   <div style="margin-left: -20px;" class="span2">
                                    <label>
                                         <input  class="span1" type="radio" id="selected" name="allselect" onclick="selectfun();">
                                         Selected
                                    </label>
                                   </div>
               <div class="span2">
               <input  type="text" id="emp" disabled="disabled" onclick="load('emp','payslip_ajax_dropdown.php?oper=empdropdown','emphideid');">
               <input type="hidden" id="emphideid" value=0/>
                            <div style="margin-right: 32px;">
                            <i class="icon-search"></i>
                            </div>
                </div>

                    </div>
             <div class="span3">
                <div class="span7">
                  <label>&nbsp;&nbsp;Branch </label>
                </div>
                <div class="span2">
                  <div>
              <input  type="text" style="margin-left: 10px;" id="branch" onclick="checkuncheck('branch')" onfocus="load('branch','salarydiffajax.php?oper=branchdropdown','branch');" >                    
  <input type="hidden" id="branchname" value=""/>
                    <i class="icon-search"></i>
                  </div>
                </div>
              </div>
               

            </div>

        <div class="btn-toolbar" style="text-align: center;width:150px;">
          <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewreport();" value="View"/>
          <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='overtimereport.php';" value="Close"/>
        </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <? include("footer.php"); ?>
         </div>
        <!--  <script type="text/javascript" src="js/overtimereport.js"></script> -->
          <script>
            $('#year').val('<?php echo $currentyear; ?>');
          </script>
        </body>
        </html>
