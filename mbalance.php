<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $todaydate=date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Current Leave Balance</title>

    <?include("menubar.php");?>
</head>
<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Current Leave Balance</h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
 </style>
 <script type="text/javascript">
   function view() 
   {
      var date =document.getElementById('todate').value;
      if(date=='')
      {
        alert("Please select To date!!");
        return false;
      }
      window.open("balance.php?todate1="+date);
   }
 </script>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">
            <div class="row-fluid">
              <div class="span8" id="selectdiv">
               <div class="span3"><label>As on date</label></div>
               <div class="span2">
               <input type="date" name="todate" id="todate" value="<?php echo $todaydate; ?>">
              
               </div>
            </div>

            <div style="display: none" id="branchdiv">
            <div class="span5"><label>Select Branch</label></div>
                <div class="span5">
                       <select size="6"  id="branch">
                        <?
                             $row=mysql_query("select * from db_branchmaster where CompanyName='$company_name'");
                             while($row1=mysql_fetch_array($row)){
                         ?>
                       <option value="<? echo $row1['Name'] ?>"><? echo $row1['Name'] ?></option>
                         <? } ?>
                       </select>

                </div>
                </div>
                <div class="aclear"></div>

        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center" id="btndiv">
               <input type="button" id="view" name="view" class="btn btn-primary" onClick="view();" value="View"/>
             
               <!-- <input type="button" id="branchbtn" name="branchbtn" class="btn btn-primary" onClick="showbranch();" value="Branch"/> -->
               <input type="button" id="return" name="return" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Return"/>
                </div>     <div class="aclear"></div>

                <div class="btn-toolbar" style="text-align: center;display: none;" id="btnbranchdiv">
               <input type="button" id="perbranch" name="perbranch" class="btn btn-primary" onClick="perbranch();" value="View"/>
               <!--<input type="button" id="perbranch" name="perbranch" class="btn btn-primary" onClick="perbranch();" value="Permanent"/>
               <input type="button" id="tempbranch" name="tempbranch" class="btn btn-primary" onClick="tempbranch();" value="Temporary"/>
               <input type="button" id="allbranch" name="allbranch" class="btn btn-primary" onClick="allbranch();" value="All"/>-->
               <input type="button" id="return" name="return" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Return"/>
                </div>     <div class="aclear"></div>

        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
