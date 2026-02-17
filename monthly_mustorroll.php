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
    <title>Monthly Mustor Roll</title>

    <?include("menubar.php");?>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Monthly Mustor Roll</h5></div>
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
              <div>&nbsp;</div>
              <div style="margin-left: 12%;" class="span3">
                <label style="float: left;">
                 From Month &nbsp;&nbsp;</label>
                 <select style="width: 150px;" id="fmonth" name="fmonth">
                 <option value="-1">Select</option>
                  <?php 
                                for( $m=1; $m<=12;$m++ ) 
                                { 
                                  $month_label = date('F', mktime(0, 0, 0, $m, 1));
                                  ?>
                                  <option value="<?php echo $m; ?>"><?php echo $month_label; ?></option>
                                  <?php 
                                } 
                              ?>
                 </select>
                
                <!-- <input type="text" name="year" id="year" value="<?php echo date('d-m-Y'); ?>" />   -->
              </div>
              <div class="span3">
                <label style="float: left;">
                 To Month &nbsp;&nbsp;</label>
                 <select style="width: 150px;" id="tmonth" name="tmonth">
                 <option value="-1">Select</option>
                  <?php 
                                for( $m=1; $m<=12;$m++ ) 
                                { 
                                  $month_label = date('F', mktime(0, 0, 0, $m, 1));
                                  ?>
                                  <option value="<?php echo $m; ?>"><?php echo $month_label; ?></option>
                                  <?php 
                                } 
                              ?>
                 </select>
                
                <!-- <input type="text" name="year" id="year" value="<?php echo date('d-m-Y'); ?>" />   -->
              </div>
                <div style="margin-left: -5%;" class="span2">
                                    <label>
                                      Select Employee
                                    </label>
                                   </div>
              <div class="span2">
               <input  type="text" id="emp" onclick="load('emp','monthly_mustorroll_ajax.php?oper=empdropdown','emphideid');">
               <input type="hidden" id="emphideid" value=0/>
                            <div>
                            <i class="icon-search"></i>
                            </div>
                </div>

            </div>
            <div class="aclear"></div>
        </div>
        <div class="row-fluid">
        <div class="span12">
        <div class="span6">&nbsp;</div>
        <!--<label style="float: left;">
                 State&nbsp;&nbsp;</label>
              <div class="span2">
                <div>
                   <input  type="text" id="statename"  onfocus="load('statename','annualreturnsajax.php?oper=statedropdown','statename');">
                </div>
                <div>
                  <i class="icon-search" style="margin-left: 1px;"></i>
                </div>
              </div>-->
        

        </div>
        </div>
           <div class="aclear"><br /></div>
        </div>

        <div class="btn-toolbar" style="text-align: center;width:150px;">
          <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewreport();" value="View"/>
          <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
        </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
         <script type="text/javascript" src="js/monthly_mustorroll.js"></script>
          <script>
            $('#year').val('<?php echo $currentyear; ?>');
          </script>
        </body>
        </html>
