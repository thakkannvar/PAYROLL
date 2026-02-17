<?php
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }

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

    <?include("dbConnection.php");

    ?>


    </head>

    <div class="navbar navbar-inverse navbar-fixed-top">
      <div class="navbar-inner">
        <div class="container">
          <button type="button" class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>

           <a  style="float:right;margin-top:10px;" href="index.php"><span style="font-weight: lighter; font-size: 14px;color: #FF3333">&nbsp;Logout</span> </a>
             <a style="float:right;margin-top:10px;color:#FFFFFF;text-decoration:none;" >RK ASSOCIATES&nbsp;<span style="font-size:13px;color:#FFFFFF; font-weight:normal;">|&nbsp;<?echo $_SESSION["username"];?>&nbsp;|</span></a>


          <div class="nav-collapse collapse">
            <ul class="nav">
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">Utility <b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <li><a href="homepage.php">Change Company</a></li>
                </ul>
              </li>
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">Master<b class="caret"></b></a>
                <ul class="dropdown-menu">
                    <li><a href="order_f.php">Designation Master </a></li>
                    <li><a href="multibill_f.php">State Master </a></li>
                    <li><a href="invoice.php">Branch Master</a></li>
                    <li><a href="freightentry.php">Category Master </a></li>
                    <li><a href="orderCancel.php">Bank Master</a></li>
                    <li><a href="orderCancel.php">Time sheet Master</a></li>
                    <li><a href="orderCancel.php">Holiday Master</a></li>
                    <li><a href="orderCancel.php">Profession Tax Master</a></li>
                    <li><a href="companymaster.php">Company Master</a></li>
                    <li><a href="orderCancel.php">Company Standard Deductions</a></li>
                </ul>
              </li>

              <li class="">
                <a href="index.php">Exit</a>
              </li>


            </ul>
          </div>
        </div>
      </div>
    </div>

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap-transition.js"></script>
    <script src="js/bootstrap-alert.js"></script>
    <script src="js/bootstrap-modal.js"></script>
    <script src="js/bootstrap-dropdown.js"></script>
    <script src="js/bootstrap-scrollspy.js"></script>
    <script src="js/bootstrap-tab.js"></script>
    <script src="js/bootstrap-tooltip.js"></script>
    <script src="js/bootstrap-popover.js"></script>
    <script src="js/bootstrap-button.js"></script>
    <script src="js/bootstrap-collapse.js"></script>
    <script src="js/bootstrap-carousel.js"></script>
    <script src="js/bootstrap-typeahead.js"></script>

    </html>