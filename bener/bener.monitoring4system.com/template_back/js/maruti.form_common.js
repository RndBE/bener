
$(document).ready(function(){
	
	$('input[type=checkbox],input[type=radio],input[type=file]').uniform();
	
	$('select').select2();
    $('.colorpicker').colorpicker();
    $('.datepicker').datepicker();
    $('.bulan').datepicker({
              format: 'yyyy-mm',
                viewMode: "months",
                minViewMode: "months",
                autoClose: true
    });
     $('.tgl').datepicker({
              locale: 'ru' ,
              format: 'yyyy-mm-dd',
              autoClose: true
    });

     $('.tahun').datepicker({
              format: "yyyy ",
                viewMode: "years",
                minViewMode: "years",
                 autoClose: true
    });
});
