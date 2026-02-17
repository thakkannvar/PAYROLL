<?php
	if(!isset($_SESSION))
		{
				session_start();
	    }
        include('dbconnection.php');
        $empid=$_REQUEST['empid'];
        $dq="select max(modifydate) from db_empsalary_log where emp_id='$empid'";
        $re=mysql_query($dq);
        $ro=mysql_fetch_array($re); $dt=$ro[0];
        $q="select * from db_empsalary_log where emp_id='$empid' and modifydate='$dt'";
        $res=mysql_query($q);
    ?>
        <table>
     <thead>
      <tr>
     
        <th align="center" rowspan="3" style="border-left: 1px solid;border-top: 1px solid;">Employee Id</th>
        <th align="center" rowspan="3" style="border-left: 1px solid;border-top: 1px solid;">Employee Name</th>
        <th align="center" colspan="11 "  style="border-left: 1px solid;border-top: 1px solid;border-right: 1px solid">Present Salary</th>
        </tr>

        <tr>
        <th align="center" rowspan="2" style="border-left: 1px solid;border-top: 1px solid;">Basic</th>
        <th align="center" rowspan="2" style="border-left: 1px solid;border-top: 1px solid;">DA</th>
         <th align="center"  colspan="7" style="border-left: 1px solid;border-top: 1px solid;border-right: 1px solid;padding-right: 150px;">Allowances</th>
        </tr>

        <tr>
         <th align="center"  style="border-left: 1px solid;border-top: 1px solid;"> Attendance Allowance</th>
         <th align="center"  style="border-left: 1px solid;border-top: 1px solid;">Production Allowance</th>
         <th align="center"  style="border-left: 1px solid;border-top: 1px solid;">Conv_Allowance</th>
         <th align="center"  style="border-left: 1px solid;border-top: 1px solid;">Family Allowance</th>
         <th align="center"  style="border-left: 1px solid;border-top: 1px solid;">Tea_Allowance</th>
         <th align="center"  style="border-left: 1px solid;border-top: 1px solid;">Medical_Allowance</th>
         <th align="center"  style="border-left: 1px solid;border-top: 1px solid;border-right: 1px solid">Other_Allowance</th>
                
        </tr>
      </thead>
      <tbody>
            <?php  while($row=mysql_fetch_array($res))
        { ?>
          <tr>
              <td align="center"  style="border-left: 1px solid;border-top: 1px solid;border-bottom: 1px solid;"><?php echo $row['emp_id'];?> </td>
              <td align="center"  style="border-left: 1px solid;border-top: 1px solid;border-bottom: 1px solid;"><?php echo $row['Name'];?> </td>
              <td align="center"  style="border-left: 1px solid;border-top: 1px solid;border-bottom: 1px solid;"><?php echo $row['Basic'];?> </td>
              <td align="center"  style="border-left: 1px solid;border-top: 1px solid;border-bottom: 1px solid;"><?php echo $row['DA'];?> </td>
              <td align="center"  style="border-left: 1px solid;border-top: 1px solid;border-bottom: 1px solid;"><?php echo $row['Attendance_Allowance'];?> </td>
              <td align="center"  style="border-left: 1px solid;border-top: 1px solid;border-bottom: 1px solid;"><?php echo $row['Production_Allowance'];?> </td>
              <td align="center"  style="border-left: 1px solid;border-top: 1px solid;border-bottom: 1px solid;"><?php echo $row['Conv_Allowance'];?> </td>
              <td align="center"  style="border-left: 1px solid;border-top: 1px solid;border-bottom: 1px solid;"><?php echo $row['Special_Allowance'];?> </td>
              <td align="center"  style="border-left: 1px solid;border-top: 1px solid;border-bottom: 1px solid;"><?php echo $row['Tea_Allowance'];?> </td>
              <td align="center"  style="border-left: 1px solid;border-top: 1px solid;border-bottom: 1px solid;"><?php echo $row['Medical_Allowance'];?> </td>
              <td align="center"  style="border-left: 1px solid;border-top: 1px solid;border-bottom: 1px solid;border-right: 1px solid"><?php echo $row['Other_Allowance'];?> </td> 
      </tbody>
            <?php } ?>
      </table>
