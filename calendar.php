<?php

<!--<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
<link rel="stylesheet" type="text/css" href="css/jquery.datepick.css">
<script type="text/javascript" src="js/jquery.datepick.js"></script>
<script>
  $('#defaultPopup,#defaultInline').datepick();

$('.disablePicker').toggle(function() {
        $(this).text('Enable').siblings('.hasDatepick').
            datepick('disable');
    },
    function() {
        $(this).text('Disable').siblings('.hasDatepick').
            datepick('enable');
    }
);

$('#removePicker').toggle(function() {
        $(this).text('Re-attach');
        $('#defaultPopup,#defaultInline').datepick('destroy');
    },
    function() {
        $(this).text('Remove');
        $('#defaultPopup,#defaultInline').datepick();
    });

</script>-->
<link rel="stylesheet" type="text/css" href="css/ion.calendar.css">
<script type="text/javascript" src="js/ion-calendar/ion.calendar.js"></script>
<script type="text/javascript" src="js/ion-calendar/ion.calendar.min.js"></script>
<script type="text/javascript" src="js/ion-calendar/moment.ja.js"></script>
<script type="text/javascript" src="js/ion-calendar/moment.min.js"></script>
<script type="text/javascript" src="js/ion-calendar/moment.ru.js"></script>
<script type="text/javascript" src="js/vendor/jquery-1.10.1.min.js"></script>

<script type="text/javascript">
$(function(){
$("#DatePicker1").ionDatePicker();
});
</script>
<script>

$(document).ready(function($) {
$(".date").each(function(){
$(this).ionDatePicker();
});
});
</script>


?>

   <input data-format="DD.MM.YYYY" data-lang="ru" data-sundayfirst="false" data-years="2014-2025" id="DatePicker1">                     