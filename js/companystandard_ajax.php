<?php
     include('dbconnection.php');
     $oper=$_REQUEST['oper'];
	if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
        $company_name=$_SESSION['COMPANY_NAME'];

if($oper=="setfield")
{
     $branch=$_REQUEST['branch'];
     $id=$_REQUEST['id'];
     //echo "select * from db_companystandards where Branch='$branch'";
     $sql1=mysql_query("select * from db_companystandards where Branch='$branch' and Sno='$id' and CompanyName='$company_name'");
     if(mysql_num_rows($sql1)==1)
     {
        $row1=mysql_fetch_array($sql1);
        $Sno=$row1['Sno'];
        $CompanyName=$row1['CompanyName'];
        $Branch=$row1['Branch'];
        $PF=$row1['PF'];
        $ESI=$row1['ESI'];
        $PFSlab=$row1['PF_Slab'];
        $ESI_Slab=$row1['ESI_Slab'];
        $PF_Acc1=$row1['PF_Acc1'];
        $PF_Acc10=$row1['PF_Acc10'];
        $ESI_Acc1=$row1['ESI_Acc1'];
        $Gratuity=$row1['Gratuity'];
        $ADMN_Acc2=$row1['ADMN_Acc2'];
        $EDLI_AC=$row1['EDLI_AC'];
        $INSP_Acc21=$row1['INSP_Acc21'];
        $Bonus=$row1['Bonus'];
        $OverTime=$row1['OverTime'];
        $LateHours=$row1['LateHours'];
        $edli=$row1['edli'];
        $edlichdate=$row1['edlichdate'];
        $edlichdate=date('d-m-Y',strtotime($edlichdate));
        $edlibalance=$row1['edlibalance'];
        $edlibalamtchdate=$row1['edlibalamtchdate'];
        $edlibalamtchdate=date('d-m-Y',strtotime($edlibalamtchdate));
        $fdate=$row1['fdate'];
        $fdate=date('d-m-Y',strtotime($fdate));
        $tdate=$row1['tdate'];
        $tdate=date('d-m-Y',strtotime($tdate));

        echo $Sno."--".$CompanyName."--".$Branch."--".$PF."--".$ESI."--".$PFSlab."--".$ESI_Slab."--".$PF_Acc1."--".$PF_Acc10."--".$ESI_Acc1."--".$Gratuity."--".$ADMN_Acc2."--".$EDLI_AC."--".$INSP_Acc21."--".$Bonus."--".$OverTime."--".$LateHours."--".$edli."--".$edlichdate."--".$edlibalance."--".$edlibalamtchdate."--".$fdate."--".$tdate;
     }

}
elseif($oper=='adddetails')
{
        $sql2=mysql_query("select MAX(Sno) as Sno from db_companystandards");
         if(mysql_num_rows($sql2)==1)
         {
            $row2=mysql_fetch_array($sql2);
            $Sno=$row2['Sno']+1;
            echo $Sno;
         }
}
if($oper=="savedetails")
{
     $modifybit=$_REQUEST['modifybit'];
     if($modifybit==0)
     {
     	
     $fdate=$_REQUEST['fdate'];
     $fdate=date('Y-m-d',strtotime($fdate));
     $tdate=$_REQUEST['tdate'];
     $tdate=date('Y-m-d',strtotime($tdate));
     $serial=$_REQUEST['serial'];
     $company=$_REQUEST['company'];
     $branch=$_REQUEST['branch'];
     $pf=$_REQUEST['pf'];
     $esi=$_REQUEST['esi'];
     $pfslabamt=$_REQUEST['pfslabamt'];
     $esislabamt=$_REQUEST['esislabamt'];
     $pfacno1=$_REQUEST['pfacno1'];
     $fpfacno10=$_REQUEST['fpfacno10'];
     $esi1=$_REQUEST['esi1'];
     $gratuity=$_REQUEST['gratuity'];
     $edliamt=$_REQUEST['edliamt'];
     $edlidate=$_REQUEST['edlidate'];
     $edlidate1=date('Y-m-d',strtotime($edlidate));
     $overtime=$_REQUEST['overtime'];
     $adminacno2=$_REQUEST['adminacno2'];
     $inspacno21=$_REQUEST['inspacno21'];
     $edliacno22=$_REQUEST['edliacno22'];
     $bonus=$_REQUEST['bonus'];
     $edlibalance=$_REQUEST['edlibalance'];
     $edlibaldate=$_REQUEST['edlibaldate'];
     $edlibaldate1=date('Y-m-d',strtotime($edlibaldate));
     $latehours=$_REQUEST['latehours'];
     $fdate=$_REQUEST['fdate'];
     $fdate1=date('Y-m-d',strtotime($fdate));
     $tdate=$_REQUEST['tdate'];
     $tdate1=date('Y-m-d',strtotime($tdate));
         //echo "insert into db_companystandards(Sno,CompanyName,Branch,PF,ESI,PF_Slab,ESI_Slab,PF_Acc1,PF_Acc10,ESI_Acc1,Gratuity,ADMN_Acc2,EDLI_AC,INSP_Acc21,Bonus,OverTime,LateHours,edli,edlichdate,edlibalance,edlibalamtchdate) values ('$serial','$company','$branch','$pf','$esi','$pfslabamt','$esislabamt','$pfacno1','$fpfacno10','$esi1','$gratuity','$adminacno2','$edliacno22','$inspacno21','$bonus','$overtime','$latehours','$edliamt','$edlidate1','$edlibalance','$edlibaldate1')";
         $sql4=mysql_query("insert into db_companystandards(Sno,CompanyName,Branch,PF,ESI,PF_Slab,ESI_Slab,PF_Acc1,PF_Acc10,ESI_Acc1,Gratuity,ADMN_Acc2,EDLI_AC,INSP_Acc21,Bonus,OverTime,LateHours,edli,edlichdate,edlibalance,edlibalamtchdate,fdate,tdate) values ('$serial','$company','$branch','$pf','$esi','$pfslabamt','$esislabamt','$pfacno1','$fpfacno10','$esi1','$gratuity','$adminacno2','$edliacno22','$inspacno21','$bonus','$overtime','$latehours','$edliamt','$edlidate1','$edlibalance','$edlibaldate1')");
         if($sql4)
         {
           echo "Record inserted successfully.";
         }
         else
         {
           echo "Could not insert record.";
         }

     }
     else
     {
     $serial=$_REQUEST['serial'];
     $company=$_REQUEST['company'];
     $branch=$_REQUEST['branch'];
     $pf=$_REQUEST['pf'];
     $esi=$_REQUEST['esi'];
     $pfslabamt=$_REQUEST['pfslabamt'];
     $esislabamt=$_REQUEST['esislabamt'];
     $pfacno1=$_REQUEST['pfacno1'];
     $fpfacno10=$_REQUEST['fpfacno10'];
     $esi1=$_REQUEST['esi1'];
     $gratuity=$_REQUEST['gratuity'];
     $edliamt=$_REQUEST['edliamt'];
     $edlidate=$_REQUEST['edlidate'];
     $edlidate1=date('Y-m-d',strtotime($edlidate));
     $overtime=$_REQUEST['overtime'];
     $adminacno2=$_REQUEST['adminacno2'];
     $inspacno21=$_REQUEST['inspacno21'];
     $edliacno22=$_REQUEST['edliacno22'];
     $bonus=$_REQUEST['bonus'];
     $edlibalance=$_REQUEST['edlibalance'];
     $edlibaldate=$_REQUEST['edlibaldate'];
     $edlibaldate1=date('Y-m-d',strtotime($edlibaldate));
     $latehours=$_REQUEST['latehours'];
     $fdate=$_REQUEST['fdate'];
     $fdate=date('Y-m-d',strtotime($fdate));
     $tdate=$_REQUEST['tdate'];
     $tdate=date('Y-m-d',strtotime($tdate));

     $sql5=mysql_query("update db_companystandards set PF='$pf',ESI='$esi',PF_Slab='$pfslabamt',ESI_Slab='$esislabamt',PF_Acc1='$pfacno1',PF_Acc10='$fpfacno10',ESI_Acc1='$esi1',Gratuity='$gratuity',ADMN_Acc2='$adminacno2',EDLI_AC='$edliacno22',INSP_Acc21='$inspacno21',Bonus='$bonus',OverTime='$overtime',LateHours='$latehours',edli='$edliamt',edlichdate='$edlidate1',edlibalance='$edlibalance',edlibalamtchdate='$edlibaldate1',fdate='$fdate',tdate='$tdate' where CompanyName='$company' and Sno='$serial' and Branch='$branch'");
     if($sql5)
     {
       echo "Record updated successfully.";
     }
     else
     {
       echo "Could not update record.";
     }
     }

}
elseif($oper=='companydropdown')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_companymaster WHERE companyname LIKE '$q%'");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['companyname'];
            $head=$r['companyname'];
            echo"$head|$id\n";
          }
}
elseif($oper=='branchdropdown')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_branchmaster WHERE Name LIKE '$q%'");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['Sno'];
            $head=$r['Name'];
            echo"$head|$id\n";
          }
}
?>