function viewhistory()
{
  var employeeid=document.getElementById('selectemp').value;
  var allemp=document.getElementById('allemp');
  var all=0;


  if(allemp.checked==true)
  {
     all=1;
  }
  else
  {
      if(employeeid == "")
      {
        alert("Please select the Employee");
        return false;
      }
  }
 window.open("empsal_history_ajax.php?oper=viewhistory&employeeid="+employeeid+"&all="+all);
}

function focustolocate(kevent)
{

  if(kevent.keyCode == 40)
  {
    document.getElementById('selectemp').focus();
  }

}
function focustopreview(kevent)
{

  if(kevent.keyCode == 13)
  {
    document.getElementById('preview').focus();
    }
}
function getsubcode(inputid,ajaxpage,resultid)    //view, hidden
{
    $(document).ready(function(){

        $('#'+inputid).keyup(function(event){
            event.preventDefault();
            search_ajax_way(inputid,ajaxpage);
        });

    });
}
function search_ajax_way(inputid,ajaxpage){
    $(".ac_results" ).show();
    var search_this=$('#'+inputid).val();
    $.get(ajaxpage, {searchit : search_this}, function(data){
        $(locatesearchid).html(data);
    })
}