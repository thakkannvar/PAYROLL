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
    <title>OT-LT Report</title>

    <?include("menubar.php");?>
     <?include("dbconnection.php");?>            
<script type="text/javascript" src="js/otltreport.js">
    
function allfun()
{
        var all = document.getElementById('all').checked;
        var select = document.getElementById('select').checked;
        if(all==true)
        {
            select==false;
        }
        else 
        {
            all==false;
        }
}
</script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<input type="hidden" id="emphiddenid" value="<?php echo $row1['id'] ?>" >
<div class="container">
<div class="well well-small"><h5>OT-LT Report</h5></div>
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
                    <div class="span2">
                        <label>
                             <input  class="span1" type="radio" id="all"  name="allselect" onclick="allfun();">
                             All
                        </label>
                     </div>
                <div class="span5">
                <label>
                <input  class="span1" type="radio"  id="select" name="allselect" onclick="allfun();">Select Employee
                </label>
                </div>
                <div class="span5">

                <input type="text" id='locateid1' name='locateid1' onfocus="getsubcode('locateid1','otltreport_ajax.php?oper=getsubcode','selectcompanyname');" onkeydown="focustolocate(event);" style="width:280px;" />

                        <div class="control-group" id='locatesearchid' name='locatesearchid'  onkeypress="focustopreview(event);">
                        <select size="6"  id="selectcompanyname" name='selectcompanyname' onchange="setfield(this.value);" style="width:300px;">
                        <?
                            echo"select * from db_employeemaster where CompanyName='$company_name' and Status='$user' and empleft<>'1' order by Name";
                             $row=mysql_query("select * from db_employeemaster where CompanyName='$company_name' and Status='$user' and empleft<>'1' order by Name");
                             while($row1=mysql_fetch_array($row)){
                         ?>
                       <option value="<? echo $row1['id'] ?>"><? echo $row1['Name'] ?>--<? echo $row1['id'] ?></option>
                         <? } ?>
                       </select>


                </div>
                <div class="aclear"></div>
                    </div>

           
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width:160px;">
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
