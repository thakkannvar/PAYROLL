<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $user = $_SESSION["username"];
?>
<html lang="en">
<head>
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/bootstrap-responsive.css" rel="stylesheet">
    <link href="css/docs.css" rel="stylesheet">
    <link href="css/jquery.autocomplete.css" rel="stylesheet">
    <link href="js/google-code-prettify/prettify.css" rel="stylesheet">
    <!--<link rel="apple-touch-icon-precomposed" sizes="144x144" href="ico/apple-touch-icon-144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="ico/apple-touch-icon-114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="ico/apple-touch-icon-72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="ico/apple-touch-icon-57-precomposed.png">-->
    <!--<link rel="shortcut icon" href="ico/favicon.png">-->

    <?include("dbConnection1.php");?>
<script type="text/javascript">
function FocusOnInput()
{
     document.getElementById("button2").focus();
}
</script>
<script type="text/javascript" src="js/homepage.js"></script>
    </head>

  <body onload="FocusOnInput()">
        <div>
        <table style="width: auto;border: solid 1px #000000;margin: 100px auto;">
        <tr><td>
  <input class="btn btn-primary btn-lg btn-block" id="button1" type="submit" style="width:300px;height:35px;" value="Create New Company" onkeypress="focustobutton1(event);" onclick="javascript:window.location.href='payrollmanager.php'"/>
        <div style="clear: both;"></div>   <br />
         <input class="btn btn-primary btn-lg btn-block" id="button2" type="submit" style="width:300px;height:35px;" value="Select Company" onkeypress="focustobutton2(event);" onclick="javascript:window.location.href='selectcompany.php'"/>
         <div style="clear: both;"></div>  <br />
          <input class="btn btn-primary btn-lg btn-block" id="button3" type="submit" style="width:300px;height:35px;" value="Company Modify Details" onkeypress="focustobutton3(event);"/>
          <div style="clear: both;"></div>     <br />
           <input class="btn btn-primary btn-lg btn-block" id="button4" type="submit" style="width:300px;height:35px;" value="Company Delete" onkeypress="focustobutton4(event);"/>
           <div style="clear: both;"></div>      <br />
            <input class="btn btn-primary btn-lg btn-block" id="button5" type="submit" style="width:300px;height:35px;" value="Exit" onclick="javascript:window.location.href='index.php'" onkeypress="focustobutton5(event);"/>
        <div style="clear: both;"></div>
        </td></tr>
        </table>
        </div>


    </div>

  </body>

</html>
