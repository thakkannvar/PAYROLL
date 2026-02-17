<?php
		if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
	
        include('dbconnection.php');
        $query_emp="select distinct(emp_id) from db_empsalary_log order by emp_id";
        $res_emp=mysql_query($query_emp);
        echo "<div style='text-align:center'><table align=center><thead><tr>";
        echo "<th>Emp_id</th> <th colspan='3'>   Date</th>  <th>increment</th></tr></thead><tbody>"."<br>";
        while($emp_row=mysql_fetch_array($res_emp))
        {
	        $empid=$emp_row['emp_id'];

	        $q="select * from db_empsalary_log where emp_id='$empid' order by modifydate desc";
	        $res=mysql_query($q);
	        $sal=array();
	        $date=array();
	        $j=0;
	    	while($row=mysql_fetch_array($res))
	    	{
	    		$sal[$j]=$row['DA']+$row['Basic']+$row['Attendance_Allowance']+$row['Production_Allowance']+$row['Conv_Allowance']+$row['Special_Allowance']+$row['Tea_Allowance']+$row['Medical_Allowance']+$row['Other_Allowance'];
	    		$date[$j]=$row['modifydate'];
	    		$j++;
	    	}
	    	$max=$j;
	    	//$u_q="";
	    	for($j=0;$j<$max;$j++)
	    	{
	    		echo "<tr>";
	    		if($j==$max-1)
	    		{
	    			$eedate=$date[$j];
	    			echo "<td>".$empid."</td><td colspan='2'>".$date[$j]."</td><td align=center colspan='2'>"."0</td >";
	    			$u_q="update db_empsalary_log set totalincrement='0' where emp_id='$empid' and modifydate='$eedate'";
	    		}
	    		
	    		else
	    		{
	    			echo "<td>".$empid."</td><td colspan='2'>".$date[$j]."</td><td align=center colspan='2'>";
	    			echo $sal[$j]-$sal[$j+1]."</td>";
	    			$eedate=$date[$j];
	    			$inc=$sal[$j]-$sal[$j+1];
	    			$u_q="update db_empsalary_log set totalincrement='$inc' where emp_id='$empid' and modifydate='$eedate'";
	    		}
	    		echo "</tr>";
	    		$rec=mysql_query($u_q);
	    	}
	    	
    	}
    	if($rec)
    	{

    		echo "Records saved";
    	}
    	else
    	{
    		echo "failed";
    	}
    	echo "</tbody></table></div>";
    	//echo $max;
?>