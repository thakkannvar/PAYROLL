<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        $user = $_SESSION["status"];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $month1=date('m',strtotime($month));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Half Yearly Returns</title>

    <?include("menubar.php");?>

    <style>
        .aclear
        {
           clear:both;
        }
 </style>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Half Yearly Returns</h5></div>
 

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">

            <div class="row-fluid">
              <div class="span12">
              <div class="span2">&nbsp;</div>
              <div class="span5">
                <label style="float: left;">
                 <b>Month</b> &nbsp;&nbsp;</label>
                 <select style="width: 150px;" id="sixmonth" name="sixmonth">
                 <option value="-1">Select</option>
                      <?php
                      $curm=$month1;
                      echo $curm;
                      if($curm<='6')
                      {
                        ?>
                         <option value="1--6">Jan-Jun</option>
                        <?php
                      }
                      else
                      {
                      ?>
                          <option value="7--12">Jul-Dec</option>
                      <?php
                      }

                      ?>
                 </select>
              </div>
              <div class="span5">
                <label style="float: left;">
                 <b>Year</b> &nbsp;&nbsp;</label>
                 <select style="width: 150px;" id="year" name="year">
                 <option value="-1">Select</option>
                 <?php
                   $year=2014;
                   $curyr=date('Y');
                   $curyr=intval($curyr);
                   $dif=$curyr-$year;
                   for($i=0;$i<=$dif;$i++)
                   {
                       ?>
                        <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                       <?php
                       $year=$year+1;
                   }
                 ?>
                 </select>
              </div>
            </div>
            <div class="row-fluid">
            <div class="span12">
            <div class="span2">&nbsp;</div>
                <div class="span1">
                 <label>Branch </label>
              </div>
              <div class="span2">
                <div>
                   <input  type="text" id="branch" onclick="checkuncheck('branch')" onfocus="loadbranch('branch','femaleworkingdayajax.php?oper=branchdropdown','branch');">
                </div>
                <div>
                  <i class="icon-search" style="margin-left: 1px;"></i>
                </div>
              </div>

            </div>
            </div>
            <div class="row-fluid">
            <div class="span3" style="padding-top: 10px;">
              <input type="checkbox" name="allchk" id="allchk" style="float: right;" onclick="checkuncheck('allchk')"/>
          </div>
          <div class="span1" style="text-align: left;"><label for="allchk">All Branch</label></div>
            </div>
            <div class="aclear"></div>

        </div>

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
         <?php
           $mn=date('m');
           $str1="1--6";
           if($mn<=6)
           {
             $str1="1--6";
           }
           else
           {
             $str1="7--12";
           }
         ?>
         <script type="text/javascript" src="js/hyearret.js"></script>
          <script>
            $('#year').val('<?php echo $curyr; ?>');
            $('#sixmonth').val('<?php echo $str1; ?>');
          </script>
        </body>
        </html>
