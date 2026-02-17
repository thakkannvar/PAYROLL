<?php require_once 'common/layout_header.php';
        include("dbconnection.php"); ?>

        
        <div class="content-wrapper" style="height: auto">
<style type="text/css">
  th{
    font-size: 14px;
  }
</style>
        <!-- Header main name     -->
        <!-- <section class="content-header">
            <h1>Calibration Master</h1>
        </section> -->

        <!-- main content started -->
        <section class="content">
              <form name='formid' id='formid' method="POST" enctype="multipart/form-data" ><!-- tab header -->
                     <div class="box box-info">
                      <div class="box-header with-border">
                        <h3 class="box-title">Daily Failure Report<small></small></h3>
                        <div class="box-tools pull-right">
                          <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"> <i class="fa fa-minus"></i></button>
                          <!--<button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove"> <i class="fa fa-times"></i></button>-->
                        </div>
                      </div>
                      <div class="box-body"><!-- information started -->

<div class="row margin-bottom">




  <div class="col-md-2 col-xs-12">
<label class="control-label">From Date</label><input class="form-control datepicker"  id='fromdate' name="fromdate"  >



</div>

  <div class="col-md-2 col-xs-12">
<label class="control-label">To Date</label><input class="form-control datepicker"  id='todate' name="todate"  >



</div>









</div><!-- information started -->

  


<input type="hidden" name="modbit" id="modbit">
<div class="col-lg-3 col-md-6 col-xs-12">
</div><div class="col-lg-3 col-md-6 col-xs-12">
</div><div class="col-lg-3 col-md-6 col-xs-12">
</div></div></div>


<div class="box box-info">
                      <div class="box-header with-border">
                        <h3 class="box-title"><small></small></h3>
                                                    
                      </div>
                      <div class="box-body">

<div class="row">
                        <div class="col-xs-12">
                       
                            <div class="box-body">
                              <table class="table table-hover" >
                               <tr>
                               <th style='text-align:center; width: 03%;'>Department</th>
                               <th style='text-align:center; width: 03%;'>No Of Lines</th>
                               <th style='text-align:center; width: 03%;'>No of Lines Completed</th>
                               <th style='text-align:center; width: 03%;'>Percentage</th>
                              
                              
                               
                               </tr> 
                               <tr >
                                 <td colspan="4">
          
                                   <table class="table table-hover" id="inwardMH" name="inwardMH"></table>
                                 </td>
                               </tr>
                               
                             </table>
                              
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>

<button type="button"  class="btn btn-success"        id='load' name="load" >Load</button>

<button type="button"  class="btn btn-success"        id='export' name="export" >Export</button>
<button type="button"  class="btn btn-success"        id='view' name="view" >View Graph</button>

<button type="button"  class="btn btn-success"          id='cancel' name="cancel"  >Cancel</button>
<button type="button"  class="btn btn-success"          id='close' name="close"  >Close</button>
<br></form>
        </section>
        </div>
        <script src="js/dailyact.js"></script>
        <?php require_once 'common/layout_footer.php'; ?>
