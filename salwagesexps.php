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
    <title>Salary and Wages Expenses Report</title>

    <?include("menubar.php");?>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Salary and Wages Expenses Report</h5></div>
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
              <div class="span3">&nbsp;</div>
              <div class="span2">
                <label style="float: left;">
                 <b>Year</b> &nbsp;&nbsp;</label>
                 <select style="width: 80px;" id="year" name="year">
                 <option value="-1">Select</option>
                 <?php
                   $year=date('Y');
                   $subyear=substr($year+1,2,4);
                   $year5=$year-10;
                   $subyear5=$subyear-10;

                   for($i=0;$i<20;$i++)
                   {

                        $year1=$year5."-".$subyear5;
                         ?>
                            <option value="<?php echo $year1; ?>"><?php echo $year1; ?></option>
                         <?php
                         $year5++;
                        $subyear5++;
                   }
                 ?>
                 </select>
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
              </div>
              <div class="span6">
                <div> <label style="float: left;"> <b>Branch Name</b> &nbsp;&nbsp;</label>
                    <input  type="text" id="branch"  onfocus="loadbranch('branch','salwagesexps_ajax.php?oper=branchdropdown','branchname');" style="width: 256px;float: left;">
                    <input type="hidden" id="branchname" value=0/><i class="icon-search" style="margin: 0px 0px 0px 0px;float: left;"></i>
                 </div>
                 <div>

              </div>
              </div>

            </div>    <div class="aclear"></div>

        </div>
        <div class="row-fluid">
              <div class="span12">
              <div class="span4">
                <label>
                 <input  class="span1" type="checkbox" id="allbranch" name="allbranch" onclick="chk_check('allbranch');">
                    All Branch
                </label>
              </div>
               <div class="span2">
                <label>
                     <input  class="span1" type="checkbox" id="branchwise" name="branchwise" onclick="chk_check('branchwise');">
                     Branch
                </label>
               </div>
               <div class="span2">
                <label>
                     <input  class="span1" type="checkbox" id="allcomp" name="allcomp" onclick="chk_check('allcomp');">
                     All Companies
                </label>
               </div>


            </div>    <div class="aclear"></div>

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
         <script type="text/javascript" src="js/salwagesexps.js"></script>
          <script>
            $('#year').val('<?php echo $currentyear; ?>');
          </script>
        </body>
        </html>
