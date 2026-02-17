<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Select Company</title>

    <?include("menubar.php");?>
<script type="text/javascript">
function FocusOnInput()
{
     document.getElementById("compyear").focus();
}
</script>
<script type="text/javascript" src="js/selectcompany.js"></script>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar" onload="FocusOnInput()">


<div class="container">

<div class="well well-small">
<table style="width: 485px">
<tr>
<td style="text-align: right">Select the year to work</td>
<td style="text-align: right">Month Selection</td>
</tr>
</table>
</div>
 <style>
        .aclear
        {
           clear:both;
        }
        /*.popup
        {
          	position:absolute;
            border: 1px solid #ccc;
            border-radius:6px 6px 6px 6px;
            background-color:#FFFFFF;
          	padding:2px;
          	color:#0568A1;
          	text-decoration:none;
          	width: 200px;
          	overflow: auto;
          	text-align:center;
            display:none;
        }*/
        .select-month {
  width: 100px;   /* 220px */
  background-color: #ffffff;
  border: 1px solid #cccccc;
}
 </style>


<div class="marketing">
<div class="hero-unit">
<div class="well">

<input type="hidden" id="hidecompanyname" value='0'>

<div class="row-fluid">
    <div class="span10 offset1">
        <div class="span6">
           <div class="control-group">
                <div class="span1"><!--<label>Select the year to work</label>--></div>
                <div class="span10" >
                <select size="12"  class="select-list" id="compyear" onkeyup="focustomonth(event);">
                <?
                $date=$_SESSION['TIMESET'];
                $date=date("Y-m-d",strtotime($date));
                $year=date("Y",strtotime($date));
                $month=date("m",strtotime($date));
                $company=$_SESSION['COMPANY_NAME'];

                //echo "select year,companyname from newyearfile where year='$year' and companyname='$company'";
                $sql2=mysql_query("select year,companyname from newyearfile where year='$year' and companyname='$company'");

                echo("select year,companyname from newyearfile where year='$year' and companyname='$company'");
                $n2=mysql_num_rows($sql2);
                if($n2==0)
                {
                 // $sql4=mysql_query("insert into newyearfile(year,companyname) values('$year','$company')");
                }
                $row8=mysql_query("select * from newyearfile where companyname='$company'");
                  echo("select * from newyearfile where companyname='$company'");
                while($row7=mysql_fetch_array($row8))
                {
                     $company_year=$row7['year'];
                      $company_name=$row7['companyname'];
                        ?>
                        <option value="<? echo $company_year; ?>"><? echo $company_name."--".$company_year; ?></option>
                        <?
                }
                ?>
                  </select>
               </div>
                        <div class="aclear"></div>
             </div>
        </div>
        <div class="span6">
            <div class="control-group">
                <div class="span5"><!--<label>Month Selection</label>--></div>
                <div class="span5">
                <select size="12" class="select-month" id="month" onkeyup="focustobutton(event);">
                <option value="January">January</option>
                <option value="February">February</option>
                <option value="March">March</option>
                <option value="April">April</option>
                <option value="May">May</option>
                <option value="June">June</option>
                <option value="July">July</option>
                <option value="August">August</option>
                <option value="September">September</option>
                <option value="October">October</option>
                <option value="November">November</option>
                <option value="December">December</option>
                </select>
               </div>
                                       <div class="aclear"></div>
             </div>
        </div>

   </div>
</div>
<div class="aclear">
    <hr>
</div>
</div>
<div class="btn-toolbar" style="width: 134px;">
        <input type="button" id="new" class="btn btn-primary" onclick="companyhome();" value="Ok"/>
        <input type="button" id="close" class="btn btn-primary" onclick="window.location.href='homepage.php';" value="Close">
</div>    <div class="aclear"></div>
</div>
</div>

<?include("footer.php");?>
</div>

</body>
</html>