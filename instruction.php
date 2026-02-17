<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        $status = $_SESSION["status"];
?>
<!DOCTYPE html>
<html lang="en">
    <head>
      <meta charset="utf-8">
      <title>Instruction Notes</title>
      <?include("menubar.php");?>
        <script type="text/javascript" src="js/instruction.js"></script>
    </head>

    <body data-spy="scroll" data-target=".bs-docs-sidebar">
      <div class="container">
      <div class="well well-small"><h5>Instruction Notes</h5><h5 style="float:right;"><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5> </div>

 <style>
        .aclear
        {
           clear:both;
        }
        .table-hover tbody tr:hover td, .table-hover tbody tr:hover th
        {
            background-color: #E8FFFF;
        }

 </style>
    <form id="form1" method="post">
    <div class="marketing">
        <div class="hero-unit">
            <div class="well">
                <div class="span12">
                    <div class="control-group">
                        <div class="span2"><label><b>SELECT EMPLOYEE</b></label></div>
                            <div class="span2">
                                <input type="text" id='locateid1' name='locateid1' onfocus="getsubcode('locateid1','otregister_ajax.php?oper=getsubcode','selectcompanyname');" onkeydown="focustolocate(event);" style="width:280px;" />
                                    <div class="control-group" id='locatesearchid' name='locatesearchid' onkeypress="focustopreview(event);">
                                    <select size="6"  id="selectcompanyname" name="selectcompanyname" style="width:300px;">
                                        <?
                                          $row=mysql_query("select * from db_employeemaster where CompanyName='$company_name'  order by Name");
                                          while($row1=mysql_fetch_array($row)){
                                        ?>
                                        <option value="<? echo $row1['Name'] ?>" ><? echo $row1['Name'] ?>--<? echo $row1['Name'] ?></option>
                                        <? } ?>
                                    </select>
                                   </div>
                                    <div class="aclear"></div>
                            </div>
                        </div>
                    </div>
                </br>  </br>
<div class="row" >
    <div class="col-md-12" style="text-align: center;margin: 10px 0px 10px 180px;">
        </br></br>
            <div class="form-group">
                <span style="float: left;"> NOTE &nbsp;</span><textarea class="form-control" rows="5" style="width: 60%" id="txtnote" name="txtnote"></textarea>
            </div>
    </div>
</div>
        <div class="aclear"></div>
        <div class="btn-toolbar" style="text-align: left;width: 220px;">
               <input type="button" id="addins" name="addins" class="btn btn-primary" onClick="addinstruction();" value="Add"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
        </div>
        <div class="aclear"></div>

        <div class="row" style="border: 1px solid;margin: 10px 0px 10px 180px;border-radius: 10px;overflow: auto;width: 786px;">
             <div class="col-md-12">
              <table class="table" style="border: none;width: 786px;">
                    <tr class="info"  >
                        <td  style="border: none;width: 5%;text-align: center;">Sl No</td>
                        <td  style="border: none;width: 10%;text-align: center;">User</td>
                        <td  style="border: none;width: 10%;text-align: center;" >Date</td>
                        <td  style="border: none;width: 20%;text-align: center;" >Personal</td>
                        <td  style="border: none;width: 30%;text-align: center;">Notes</td>
                    </tr>
              </table>
            </div>
                <div class="col-md-12"  style="height: 250px;width: 100%;overflow:auto;background-color: #FFFFFF;"  id="instruction_table">
                </div>
            <div class="aclear"></div>
        </div>
        </div>

<!--        <div class="btn-toolbar" style="text-align: center;width:150px;">
          <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewreport();" value="View"/>
          <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
        </div>-->
        <div class="aclear"></div>
        </div>
             <div class="aclear"></div>
        </div>
        </form>
          <?
           include("footer.php");?>
          <script>
                loadinstruction();
          </script>
         </div>
    </body>
</html>
