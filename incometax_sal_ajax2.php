<?php
set_time_limit(0);
if(!isset($_SESSION))
{
    session_start();
}
include('dbconnection.php');

$company_name=$_SESSION['COMPANY_NAME'];
$month=$_SESSION['MONTH'];
$year=$_SESSION['YEAR'];
$user = $_SESSION["status"];

$grpname=$_REQUEST["grpname"];
$empid=$_REQUEST["empid"];
$empname=$_REQUEST["empname"];
$fyear=$_REQUEST["fyear"];
$income=$_REQUEST["income"];
$basic=$_REQUEST["basic"];
$leaveencash=$_REQUEST["leaveencash"];
$bonus=$_REQUEST["bonus"];
$allownaces=$_REQUEST["allownaces"];
$allownaces2=$_REQUEST["allownaces2"];
$conveyallownace=$_REQUEST["conveyallownace"];
$medallowgrp=$_REQUEST["medallowgrp"];
$medallownace=$_REQUEST["medallownace"];
$attachbills=$_REQUEST["attachbills"];
$otherincome=$_REQUEST["otherincome"];
$incomefromint=$_REQUEST["incomefromint"];
$less=$_REQUEST["less"];
$grossincome=$_REQUEST["grossincome"];
$professionaltax1=$_REQUEST["professionaltax1"];
$professionaltax2=$_REQUEST["professionaltax2"];
$providentfund=$_REQUEST["providentfund"];
$licpremium=$_REQUEST["licpremium"];
$tataaig=$_REQUEST["tataaig"];
$donation=$_REQUEST["donation"];
$tutionfees=$_REQUEST["tutionfees"];
$housingloan=$_REQUEST["housingloan"];
$totalus80c=$_REQUEST["totalus80c"];
$mediclaimip=$_REQUEST["mediclaimip"];
$houseloanint=$_REQUEST["houseloanint"];
$totalincome=$_REQUEST["totalincome"];

$deductincome=$_REQUEST["deductincome"];
$nettaxablei=$_REQUEST["nettaxablei"];

$itper1=$_REQUEST["itper1"];
$itper2=$_REQUEST["itper2"];
$itper3=$_REQUEST["itper3"];

$it1=$_REQUEST["it1"];
$it2=$_REQUEST["it2"];
$it3=$_REQUEST["it3"];

$next10=$_REQUEST["next10"];
$next20=$_REQUEST["next20"];
$balance30=$_REQUEST["balance30"];

$incometax=$_REQUEST["incometax"];
$surcharge=$_REQUEST["surcharge"];
$itsurcharge=$_REQUEST["itsurcharge"];

$deductable87a=$_REQUEST["deductable87a"];
$netincometax=$_REQUEST["netincometax"];
$educationcess=$_REQUEST["educationcess"];
$highereducess=$_REQUEST["highereducess"];
$nettaxpay=$_REQUEST["nettaxpay"];
$itpaid=$_REQUEST["itpaid"];
$balance=$_REQUEST["balance"];

$modifydate=date('Y-m-d');
$modifyflag=$_REQUEST["modifyflag"];

if($modifyflag==0)
{

  $result1=mysql_query("insert into  db_tdsprojection (empid,empname,grpname,fyear,income,basic,leaveencash,bonus,allownaces,allownaces2,conveyallownace,medallowgrp,medallownace,attachbills,otherincome,incomefromint,lessother,grossincome,proftaxtot,proftax,pf,
                        licpremium,tataaig,donation,tutionfees,housingloan,totalus80c,mediclaimip,houseloanint,totalincome,deductincome,nettaxablei,itper1,itper2,itper3,it1,it2,it3,next10,next20,balance30,incometax,surcharge,itsurcharge,deductable87a,netincometax,
                        educationcess,highereducess,nettaxpay,itpaid,balance,companyname,modifydate)
                        values('$empid','$empname','$grpname','$fyear','$income','$basic','$leaveencash','$bonus','$allownaces','$allownaces2','$conveyallownace','$medallowgrp','$medallownace','$attachbills','$otherincome','$incomefromint','$less','$grossincome','$professionaltax1','$professionaltax2','$providentfund',
                        '$licpremium','$tataaig','$donation','$tutionfees','$housingloan','$totalus80c','$mediclaimip','$houseloanint','$totalincome','$deductincome','$nettaxablei','$itper1','$itper2','$itper3','$it1','$it2','$it3','$next10','$next20','$balance30','$incometax','$surcharge','$itsurcharge','$deductable87a','$netincometax',
                        '$educationcess','$highereducess','$nettaxpay','$itpaid','$balance','$company_name','$modifydate')");
}
else
{
   $result1=mysql_query("update db_tdsprojection set grpname='$grpname',fyear='$fyear',income='$income',basic='$basic',leaveencash='$leaveencash',bonus='$bonus',allownaces='$allownaces',allownaces2='$allownaces2',conveyallownace='$conveyallownace',medallowgrp='$medallowgrp',medallownace='$medallownace',attachbills='$attachbills',otherincome='$otherincome',incomefromint='$incomefromint',lessother='$less',grossincome='$grossincome',proftaxtot='$professionaltax1',proftax='$professionaltax2',pf='$providentfund',
                        licpremium='$licpremium',tataaig='$tataaig',donation='$donation',tutionfees='$tutionfees',housingloan='$housingloan',totalus80c='$totalus80c',mediclaimip='$mediclaimip',houseloanint='$houseloanint',totalincome='$totalincome',deductincome='$deductincome',nettaxablei='$nettaxablei',itper1='$itper1',itper2='$itper2',itper3='$itper3',it1='$it1',it2='$it2',it3='$it3',next10='$next10',next20='$next20',balance30='$balance30',incometax='$incometax',surcharge='$surcharge',itsurcharge='$itsurcharge',deductable87a='$deductable87a',netincometax='$netincometax',
                        educationcess='$educationcess',highereducess='$highereducess',nettaxpay='$nettaxpay',itpaid='$itpaid',balance='$balance'
                        where empid='$empid' and fyear='$fyear' and companyname='$company_name'");
}

 if(!$result1)
 {
   ?>
    <script>
        alert("Record not saved!");
        window.location.href="incometax_sal_ajax.php?oper=viewreprot&emp=<?php echo $empname ?>&year=<?php echo $fyear ?>&emp_id=<?php echo $empid ?>&grpname=<?php echo $grpname ?>";
    </script>
   <?php
 }
 else
 {
   ?>
    <script>
        alert("Record Saved successfully");
        window.location.href="incometax_sal_ajax.php?oper=viewreprot&emp=<?php echo $empname ?>&year=<?php echo $fyear ?>&emp_id=<?php echo $empid ?>&grpname=<?php echo $grpname ?>";
    </script>
   <?php
 }

?>