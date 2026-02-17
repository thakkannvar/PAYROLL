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
    <title>Out Pass Report</title>

    <?include("menubar.php");?>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Out Pass Report</h5></div>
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
           <!--   <div class="span3">&nbsp;</div>-->
              <div class="span2">
              &nbsp;
              </div>
               <div class="span2"><label>From Date</label></div>
                       <div class="span2">
                        <input  type="text" id=fromdate>
                        <a href="javascript:NewCal('fromdate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a>
                       </div>

         <div class="span2"><label>To Date</label></div>
                       <div class="span2">
                        <input  type="text" id=todate>
                        <a href="javascript:NewCal('todate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a>
                       </div>

       

      
   <div class="aclear"></div>

            <div class="span12">
              <div class="span2">&nbsp;</div>
              <div class="span3">
                <div class="span7">
                  <label>&nbsp;&nbsp;Employee </label>
                </div>
                <div class="span2">
                  <div>
              <input  type="text" style="margin-left: 10px;" id="employee"  onfocus="load('employee','outpassreport_ajax.php?oper=employee','employee');" >                    
                    <i class="icon-search"></i>
                  </div>
                </div>
              </div>
            
             
</div>
           
        

        </div>
           <div class="aclear"><br /></div>
        </div>

        <div class="btn-toolbar" style="text-align: center;width:150px;">
          <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewreport();" value="View"/>
          <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='outpassreport.php';" value="Close"/>
        </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <? include("footer.php"); ?>
         </div>
         <script type="text/javascript" src="js/outpassreport.js"></script>
          <script>
            $('#year').val('<?php echo $currentyear; ?>');
          </script>
        </body>
        </html>
