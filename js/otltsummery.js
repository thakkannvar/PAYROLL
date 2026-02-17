function viewreport()
{

  var all = document.getElementById('all').checked;
  var selected = document.getElementById('select').checked;
  if(all == true)
  {
   flag=1;
   window.open("otltsummery_ajax.php?flag="+flag+"&empid="+0);
  }
  else if(selected == true)
  {
    flag=0;

    var selectcompanyname = document.getElementById('selectcompanyname').value;
    if(selectcompanyname == "")
    {
        alert("Please select the Employee");
        return false;
    }
     var empid= document.getElementById('emphiddenid').value;
     window.open("otltsummery_ajax.php?flag="+flag+"&empid="+empid);
  }

}
function setfield(employeeid)
{
document.getElementById('emphiddenid').value=employeeid;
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

function focustolocate(kevent)
{
  if(kevent.keyCode == 40)
  {
    document.getElementById('selectcompanyname').focus();
  }
}
function focustopreview(kevent)
{

  if(kevent.keyCode == 13)
  {
    document.getElementById('view').focus();
    }
}