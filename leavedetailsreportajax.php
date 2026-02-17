<?
  if(!isset($_SESSION))
		{
				session_start();
             
	    }

     include('dbconnection.php');
     include('paging.php');
$data = $_POST['hiddendata'];
echo $data;
$details  = explode('<$$$>', $data);
$reccount=$details[0];
$trdt=$details[1];
$companynm = $details[2];

for($k=0;$k<$reccount;$k++) {

	$empid = $_POST['empid_'.$k];
	$status = $_POST['status_'.$k];
	$remarks = $_POST['remarks_'.$k];

	$sql1 = mysql_query("select * from db_employeeleavedetails where trdate='$trdt' AND empid='$empid'");
	if(mysql_num_rows($sql1)>0) {

		$sql2 = mysql_query("update db_employeeleavedetails set remarks = '$remarks' where trdate='$trdt' AND empid='$empid'");
	}
	else {
		$sql2 = mysql_query("insert into db_employeeleavedetails(remarks,trdate,empid,status,companynm) values ('$remarks','$trdt','$empid','$status','$companynm') ");	
	}
	
}
if($sql2) {
		?>
				<script type="text/javascript">
					alert('Record Saved');
					window.location.href = 'leavedetailsstscr.php';
				</script>
		<?
	}
else {
		?>
				<script type="text/javascript">
					alert('Record NOT Saved');
					window.location.href = 'leavedetailsstscr.php';
				</script>
		<?
	}
?>