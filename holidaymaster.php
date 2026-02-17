<?php
  if(!isset($_SESSION))
  {
    session_start();
    //ob_start();
  }

  include('dbconnection.php');
  //echo $_SESSION["username"];
  $company_name=$_SESSION['COMPANY_NAME'];
  $year=$_SESSION['YEAR'];


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Holiday Master</title>

  <?include("menubar.php");?>
  <script type="text/javascript" src="js/holidaymaster.js"></script>
  <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
    <table width="100%">
      <tr>
        <td align="left" width="80%"><h5>Holiday Master</h5></td>
        <td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
      </tr>
    </table>
</div>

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
            <div class="span8 offset2">

              <div class='span2'>
              <div class="control-group">
                    <select size="10"  id="selectholiday" onchange="setfield(this.value);">
                      <?
                        $rs1=mysql_query("select * from db_holidaymaster where Companyname='$company_name' order by Statename");

                        while($row1=mysql_fetch_array($rs1))
                        {
                          ?>
                          <option value="<? echo $row1['Desc1'] ?>"><? echo $row1['Statename'];  ?> -- <? echo $row1['Desc1'] ?></option>
                          <?
                        }
                      ?>
                    </select>
              </div>
              </div>

              <div class='span8'>

                <div class="control-group">
                <div class="span10"><label>Serial No.</label></div>
                <div class="span2">
                <div>
                      <input id="holidayid" name="holidayid"  type="text" disabled="disabled">
                </div>
                </div>
                </div>
                <div class="aclear"></div>

                <div class="control-group">
                <div class="span10"><label>Holiday Date</label></div>
                <div class="span2">
                    <input  type="Date" id=holidaydate disabled="disabled">
                    <!-- <a href="javascript:NewCal('holidaydate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a> -->
                </div>
                </div>
                <div class="aclear"></div>

                <div class="control-group">
                <div class="span10"><label>State</label></div>
                <div class="span2">
                <div>
                    <select style="width:140px;" id="statename" name="statename" disabled="disabled">
                        <option value=''>Select</option>
                          <?php
                            $rs2=mysql_query("Select * from payroll$year.db_statemaster order by statename");
                            while($row2=mysql_fetch_array($rs2))
                            {
                                ?>
                                <option value="<? echo $row2['statename'] ?>"><? echo $row2['statename'] ?></option>
                                <?
                            }
                          ?>
                    </select>
                </div>
                </div>
                </div>
                <div class="aclear"></div>

                <div class="control-group">
                <div class="span10"><label>Description</label></div>
                <div class="span2">
                <div>
                        <input id="description" name="description"  type="text" disabled="disabled">
                </div>
                </div>
                </div>
                <div class="aclear"></div>

            </div>
            </div>
            <div class="aclear"></div>
            </div>

            <div class="btn-toolbar" style="text-align: center">
              <input type="button" id="new" name="new" class="btn btn-primary" onClick="adddetails();" value="Add New"/>
              <input type="button" id="save" name="save" class="btn" onClick="savedetails();" value="Save" disabled="disabled"/>
              <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editdetails();" value="Edit"/>
              <input type="button" id="cancel" name="cancel" class="btn" onClick="window.location.href='holidaymaster.php';" value="Cancel" disabled="disabled"/>
              <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
            </div>
            <div class="aclear"></div>

</div>
<div class="aclear"></div>
</div>
<?include("footer.php");?>
</div>
</div>
</body>
</html>
