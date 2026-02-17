<?php
	    if(!isset($_SESSION))
		{
			 session_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];

?>
<script>
if(confirm("Are you sure to create new month"))
{
  var monthflag=1;
  window.location.href="newmonth_ajax.php?&monthflag="+monthflag;

}
else
{
  window.location.href="companyhome.php";
}
</script>
