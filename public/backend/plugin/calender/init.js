

$( ".dateTime" ).each(function( index ) {
    $('#dateTime'+$( this ).data('id')+'').MdPersianDateTimePicker({
        targetTextSelector: '#inputDateTime'+$( this ).data('id')+'',
        toDate: true,
        groupId: 'rangeSelector'+$( this ).data('id')+'',
        placement: 'top',
        englishNumber : true,
        enableTimePicker: true,
        dateFormat: 'yyyy-MM-dd',
        textFormat: 'yyyy-MM-dd',
    });
});
$('#dateTime1').MdPersianDateTimePicker({
    targetTextSelector: '#inputDateTime1',
    toDate: true,
    groupId: 'rangeSelector1',
    placement: 'top',
    englishNumber : true,
    enableTimePicker: false,
    dateFormat: 'yyyy-MM-dd',
    textFormat: 'yyyy-MM-dd',
});
$('#dateTime2').MdPersianDateTimePicker({
    targetTextSelector: '#inputDateTime2',
    toDate: true,
    groupId: 'rangeSelector1',
    placement: 'top',
    englishNumber : true,
    enableTimePicker: false,
    dateFormat: 'yyyy-MM-dd',
    textFormat: 'yyyy-MM-dd',
});

$('#date1').MdPersianDateTimePicker({
    targetTextSelector: '#inputDate1',
    toDate: true,
    groupId: 'rangeSelector1',
    placement: 'top',
    englishNumber : true,
    enableTimePicker: false,
    dateFormat: 'yyyy-MM-dd',
    textFormat: 'yyyy-MM-dd',
});
$('#date2').MdPersianDateTimePicker({
    targetTextSelector: '#inputDate2',
    toDate: true,
    groupId: 'rangeSelector1',
    placement: 'top',
    englishNumber : true,
    enableTimePicker: false,
    dateFormat: 'yyyy-MM-dd',
    textFormat: 'yyyy-MM-dd',
});
