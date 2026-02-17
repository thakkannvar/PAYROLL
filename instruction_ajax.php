<?php
$oper=$_REQUEST['oper'];
$salary=$_REQUEST['salary'];
if(!isset($_SESSION))
{
    session_start();

}
$company_name=$_SESSION['COMPANY_NAME'];
$username=$_SESSION["username"];
$status=$_SESSION["status"];
$year=$_SESSION['YEAR'];

include('dbconnection.php');

if
($oper=='getsubcode')
        {
            $term = strip_tags(substr($_GET['searchit'],0, 100));
            $term = mysql_escape_string($term);
           /*$q = strtolower($_GET["q"]);
            if($q==" ")
            {
                $q="";
            }
            $q=trim($q);         */
            //echo "Select * from db_employeemaster where companyname='$company_name' and Name like '$term%' and Status='$user' order by Name";
            $result3=mysql_query("Select * from db_employeemaster where companyname='$company_name' and Name like '$term%'  order by Name");
            $n=mysql_num_rows($result3);
            $str="<select size='10' class='select-list'  id='selectcompanyname' name='selectcompanyname' onchange='setfield(this.value);' style='width:300px;'>";
            if($n>0)
            {
                while($rs=mysql_fetch_array($result3))
                {
                        $id=$rs['id'];
                        $name=$rs['Name'];
                        //echo "$name\n";
                        $str.="<option value='$id'>$name--$id</option>";
                }
            }
            else
            {
                //echo "No Records Found.";
                $str.="<option value='-1'>No Records Found.</option>";
            }
            $str.="</select>";
            echo "$str";
        }
if($oper=='addinstruction')
{
   $txtnote=$_REQUEST["txtnote"];
   //echo $txtnote."\n";
   $date=date('Y-m-d');

   $sql1=mysql_query("select max(id) as maxsno from db_instruction_note");
   $row1 = mysql_fetch_array($sql1);
   $maxsno=$row1['maxsno']+1;

   $personal=$_REQUEST["selectcompanyname"];
   $sqlinsert=mysql_query("insert into db_instruction_note (id,user,curr_date,note,personal) values('$maxsno','$username','$date','$txtnote','$personal')");
   if(!$sqlinsert)
   {
     ?>
      <script>
              alert("Record insertion failed!");
              window.location.href="instruction.php";
      </script>
      <?php
   }
   else
   {
     ?>
      <script>
              alert("Record inserted Successfully.");
              window.location.href="instruction.php";
      </script>
      <?php
   }
}
if($oper=='loadinstruction')
{
?>
<table class="table table-hover  table-responsive"  width="100%" height="100%">

<!--  <tr>
      <td colspan="16" style="padding: 11px;">&nbsp;</td>
  </tr>-->
          <?php
                if($username=="admin")
                {
                   $sql2=mysql_query("select * from db_instruction_note  order by curr_date desc");
                    $slno=1;
                   while($rowsall=mysql_fetch_array($sql2))
                   {
                     $id=$rowsall["id"];
                     $usern=$rowsall["user"];
                     $note=$rowsall["note"];
                     $curr_date=$rowsall["curr_date"];

                     if($curr_date!="")
                     {
                         $curr_date=date('d-M-Y',strtotime($curr_date));
                     }
                     $personal=$rowsall["personal"];


                                              ?>

                       <tr>
                          <td style="text-align: center;width: 5%;"><?php echo $slno; ?></td>
                          <td style="width: 10%;text-align: center;"><?php echo $usern; ?></td>
                          <td style="width: 10%;text-align: center;"><?php echo $curr_date; ?></td>
                           <td style="width: 20%;text-align: center;"><?php echo $personal; ?></td>
                          <td style="width: 25%;"><pre style="background-color: #ABD6D6"><?php echo $note; ?></pre></td>

                      </tr>
                     <?php
                     $slno++;
                   }

                   $sql2=mysql_query("select * from db_instruction_note order by curr_date desc");
                   while($rowsall=mysql_fetch_array($sql2))
                   {
                     $id=$rowsall["id"];
                     $usern=$rowsall["user"];
                     $note=$rowsall["note"];
                     $curr_date=$rowsall["curr_date"];
                     if($curr_date!="")
                     {
                         $curr_date=date('d-M-Y',strtotime($curr_date));
                     }
                      $personal=$rowsall["personal"];
                                              ?>

                       <tr>
                          <td style="text-align: center;width: 5%;"><?php echo $slno; ?></td>
                          <td style="width: 10%;text-align: center;"><?php echo $usern; ?></td>
                          <td style="width: 10%;text-align: center;"><?php echo $curr_date; ?></td>
                            <td style="width: 20%;text-align: center;"><?php echo $personal; ?></td>
                          <td style="width: 25%;"><pre style="background-color: #ABD6D6"><?php echo $note; ?></pre></td>


                      </tr>
                     <?php
                     $slno++;
                   }
                }
                else
                {
                    //echo"select * from db_instruction_note where user='$username'  order by curr_date desc";
                    $sql2=mysql_query("select * from db_instruction_note where user='$username'  order by curr_date desc");
                     $slno=1;
                     $num=mysql_num_rows($sql2);
                     if($num>0)
                     {
                   while($rowsall=mysql_fetch_array($sql2))
                   {
                     $id=$rowsall["id"];
                     $usern=$rowsall["user"];
                     $note=$rowsall["note"];
                     $curr_date=$rowsall["curr_date"];
                     if($curr_date!="")
                     {
                         $curr_date=date('d-M-Y',strtotime($curr_date));
                     }
                      $personal=$rowsall["personal"];
                                              ?>

                       <tr>
                          <td style="text-align: center;width: 5%;"><?php echo $slno; ?></td>
                          <td style="width: 10%;text-align: center;"><?php echo $usern; ?></td>
                          <td style="width: 10%;text-align: center;"><?php echo $curr_date; ?></td>
                          <td style="width: 20%;text-align: center;"><?php echo $personal; ?></td>
                          <td style="width: 25%;"><pre style="background-color: #ABD6D6;border: none;"><?php echo $note; ?></pre></td>

                      </tr>
                     <?php
                     $slno++;
                   }
                  }
                }




                     ?>

          </table>
<?php
  }
 ?>
