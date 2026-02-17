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
    <title>salary difference Report</title>

    <?include("menubar.php");?>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>salary difference Report</h5></div>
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
              <div class="span2">
              <label style="float: left;">From &nbsp;Year &nbsp;</label>
                 <select style="width: 100px;" id="year" name="year">
                 <option value="-1">Select</option>
                 <?php
                   $year=date('Y');


                   for($i=2010;$i<=2021;$i++)
                   {

                        $year1=$year;
                         ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                         <?php
                         $year5++;
                        $subyear5++;
                   }
                 ?>
                 </select>
</div>
<div class="span2">
                 <label style="float: left;">
                 Month &nbsp;&nbsp;</label>
                 <select style="width: 80px;" id="month" name="month">
                 <option value="-1">Select</option>
                 <?php
                   $month=date('m');


                   for($i=1;$i<=12;$i++)
                   {

                        $month1=$month;
                         ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                         <?php
                         $month5++;
                        $submonth5++;
                   }
                 ?>
                 </select>

</div>
        <div class="span2">
          <label style="float: left;">To &nbsp;Year &nbsp;&nbsp;</label>
          <select style="width: 100px;" id="year1" name="year1">
          <option value="-1">Select</option>
          <?php
           $year=date('Y');


           for($i=2010;$i<=2021;$i++)
           {

                $year1=$year;
                 ?>
                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                 <?php
                 $year5++;
                $subyear5++;
           }
          ?>
          </select>
        </div>
<div class="span2">
                 <label style="float: left;">
                 Month &nbsp;&nbsp;</label>
                 <select style="width: 80px;" id="month1" name="month1">
                 <option value="-1">Select</option>
                 <?php
                   $month=date('m');


                   for($i=1;$i<=12;$i++)
                   {

                        $month1=$month;
                         ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                         <?php
                         $month5++;
                        $submonth5++;
                   }
                 ?>
                 </select>

</div>
                 <?php
                   $cyear=date('Y');
                   $cmonth=date('m');
                   if($cmonth<4)
                   {
                     $cyear=$cyear-1;
                   }
                   $csubyear=substr($cyear+1,2,4);
                   $currentyear=$cyear."-".$csubyear;
                 ?>

                <!-- <input type="text" name="year" id="year" value="<?php echo date('d-m-Y'); ?>" />   -->

      
   <div class="aclear"></div>

            <div class="span12">
              <div class="span2">&nbsp;</div>
              <div class="span3">
                <div class="span1">
                  <label>Branch </label>
                </div>
                <div class="span2">
                  <div>
                    <input  type="text" id="branch" onclick="checkuncheck('branch')" onfocus="load('branch','salarydiffajax.php?oper=branchdropdown','branch');" >
                    <i class="icon-search"></i>
                  </div>
                </div>
              </div>
              <div class="span1" style="padding-top: 10px;">
                <input type="checkbox" name="allchk" id="allchk" style="float: right;" onclick="checkuncheck('allchk')" checked />
              </div>
              <div class="span1" style="text-align: left;"><label for="allchk">All Branch</label></div>
            </div>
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
         <script type="text/javascript" src="js/salarydiff.js"></script>
          <script>
            $('#year').val('<?php echo $currentyear; ?>');
          </script>
        </body>
        </html>
