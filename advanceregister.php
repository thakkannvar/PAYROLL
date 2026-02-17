<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
      ?>
     
      <?php
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Advance Register</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/advanceregister.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Advance Register</h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
 <style>
        .aclear
        {
           clear:both;
        }
        .textcombo70px
        {
    margin-right: 3px;
    width: 70px;
        }
   .scroll-table{
       height: 400px;
       overflow: auto;
       width: 615px;
    }
    tr:hover
           {
                    background-color:#C4E1FF;
           }

 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">

            <div class="row-fluid">
            <form action="advanceregister_save.php" method="post" id="formadvid">
              <div class="span12">

                   <div class="control-group">
                        <div class="span10 offset2">
                        <table border="1px;">
                         <tr>

                          <th width="65px;">ID</th>
                          <th width="270px;">Name</th>
                          <th width="81px;">Adv Vou No.</th>
                          <th width="82px;">Adv Amt</th>
                          <th width="82px;">Monthly Ded</th>
                          <th width="84px;">Opn Bal</th>
                          <th width="84px;">Deduction</th>
                         </tr>
                         </table>
                        <div class="scroll-table" style="width: 884px;">
                         <table border="1px;" style="height: 300px;">

                   <?
                   $i=1;
                  
                   $sql1=mysql_query("select * from payroll$year.db_employeemaster where (MONTH(LeftDate)>='$month' and (YEAR(LeftDate)>='$year') OR EmpLeft=0) and CompanyName='$company_name' and Status='$user' order by Name");
                   $num1=mysql_num_rows($sql1);
                   while($row1=mysql_fetch_array($sql1))
                   {
                    $id=$row1['id'];
                    $Name=$row1['Name'];

                    //echo "select OpeningBalance,Deduction from db_advanceregister where id='$id' and CompanyName='$company_name'";
                    $sql2=mysql_query("select OpeningBalance,Deduction from payroll$year.db_advanceregister where id='$id' and CompanyName='$company_name'");
                    $num2=mysql_num_rows($sql2);
                    $row2=mysql_fetch_array($sql2);
                    if($num2 <= 0)
                    {
                     $OpBal=0;
                     $Deduction=0;
                    }
                    else
                    {
                    $OpBal=$row2['OpeningBalance'];
                    $Deduction=$row2['Deduction'];
                    $OpBal = substr($OpBal, 0, strlen($OpBal) - 3);
                    $Deduction = substr($Deduction, 0, strlen($Deduction) - 3);
                    }

                    ?>
                    <input type="hidden" id="hid_row" name="hid_row"/>
                    <tr id="rowid<? echo $i;?>" onclick="setrow('<? echo $i;?>')">    <!-- onkeypress="onfocusrow('<?echo $i;?>','<?echo $num1;?>',event);"-->
                    <td>
                    <div id="arrow<?echo $i;?>"></div>
                    </td>

                    <td>
                    <input type="hidden" id="empid[]" name="empid[]" class="textcombo70px" value="<? echo $id;?>" readonly>
                    <input type="text" id="textempid_<?echo $i;?>" name="textempid_<?echo $i;?>" style="width: 50px;" class="textcombo70px" value="<? echo $id;?>" onkeypress="empidmove(<? echo $i;?>,event);" readonly>
                    </td>

                    <td>
                    <input type="hidden" id="name[]" name="name[]" style="width: 350px;" value="<? echo $Name;?>" readonly>
            <input type="text" id="textname_<?echo $i;?>" name="textname_<?echo $i;?>" style="width: 250px;"  value="<? echo $Name;?>" onkeypress="namemove(<? echo $i;?>,event);" readonly>
                    </td>

                    <td>
                    <input type="hidden" id="voucherno[]" name="voucherno[]" class="textcombo70px"  value="<? ?>" autocomplete="off">

                     <input type="text" id="voucherno_<?echo $i;?>" name="voucherno_<?echo $i;?>" style="width: 66px;" value="<? ?>"  onclick="getvoucherno('voucherno_<?echo $i;?>','advanceregister_ajax.php?oper=getvoucherno','voucherno_<?echo $i;?>','textname_<?echo $i;?>')" class="textcombo70px" autocomplete="off">
                    </td>

                    <td>
                    <input type="hidden" id="advamount[]" name="advamount[]" class="textcombo70px"  value="<? ?>" autocomplete="off">

                     <input type="text" id="advamount_<?echo $i;?>" name="advamount_<?echo $i;?>" style="width: 66px;" class="textcombo70px" autocomplete="off">
                    </td>

                    <td>
                    <input type="hidden" id="mdeduction[]" name="mdeduction[]" class="textcombo70px"  value="<? ?>" autocomplete="off">

                     <input type="text" id="textmdeduction_<?echo $i;?>" name="textmdeduction_<?echo $i;?>" style="width: 66px;" value="<? ?>" class="textcombo70px" autocomplete="off">
                    </td>

                    <td>
                    <input type="hidden" id="openingbalance[]" name="openingbalance[]" style="width: 100px;" class="textcombo70px" value="<? echo $OpBal;?>" autocomplete="off">

                    <input type="text" id="textopnbal_<?echo $i;?>" name="textopnbal_<?echo $i;?>" style="width: 66px;" value="<? echo $OpBal;?>"  class="textcombo70px" onkeypress="opnbalmove(<? echo $i;?>,event);" autocomplete="off"/>
                    </td>

                    <td>
                    <input type="hidden" id="deduction[]" name="deduction[]" class="textcombo70px"  value="<? echo $Deduction;?>" autocomplete="off">

                     <input type="text" id="textdeduction_<?echo $i;?>" name="textdeduction_<?echo $i;?>" style="width: 66px;" value="<? echo $Deduction;?>" onkeypress="deductionmove(<? echo $i;?>,event);" class="textcombo70px" autocomplete="off">
                    </td>


                    </tr>
                    <?php
                     $i++;
                   }
                   ?>

                   </table>
                   </div>
                        </div>
                    </div>
                    <div class="aclear"></div>
            </div>
            </form>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width:128px;">
               <input type="button" id="save" name="save" class="btn btn-primary1" onclick="formSubmit();" value="Save"/>
               <input type="button" id="exit" name="exit" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Exit"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
