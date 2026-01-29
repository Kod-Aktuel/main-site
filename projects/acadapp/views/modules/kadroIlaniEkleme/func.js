CKEDITOR.replace( 'asRequirement' );

$('select[name=asFacultyObsId]').change(function (){
    var asFacultyObsId = $(this).val();

    $.ajax({
        type: "post",
        url: "/views/modules/kadroIlaniEkleme/post.php",
        headers: {"fonksiyon":"getABDObsId"},
        data: {'asFacultyObsId' : asFacultyObsId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $('select[name=asABDObsId]')
                    .find('option')
                    .remove()
                    .append($('<option>', {
                        value: '',
                        text : 'Seçim Yapınız'
                    }));
                $.each(resp.data, function (i, item) {
                    $('select[name=asABDObsId]').append($('<option>', {
                        value: item.id,
                        text : item.name
                    }));
                });
                $("#indicatorLoader").css("display","none");
            }else{
                swal(
                    resp.title,
                    resp.info,
                    resp.type
                )
                $("#indicatorLoader").css("display","none");
            }
        },
        error: function(xhr, ajaxOptions, thrownError){
            $("#indicatorLoader").css("display","none");
            console.log(xhr.status);
            console.log(thrownError);
        },
        complete: function(){
            $("#indicatorLoader").css("display","none");
        }
    });
})

$('#frmAddNewStaff').on('submit',function (e){
    e.preventDefault();

    var formData = new FormData(this);
    formData.append('asRequirement',CKEDITOR.instances['asRequirement'].getData());

    $.ajax({
        type: "post",
        url: "/views/modules/kadroIlaniEkleme/post.php",
        headers: {"fonksiyon":"addNewStaff"},
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                swal(
                    resp.title,
                    resp.info,
                    resp.type
                )
                setTimeout(function (){
                    window.location = window.origin+'/kadroIlanlari';
                },1000);
            }else{
                swal(
                    resp.title,
                    resp.info,
                    resp.type
                )
                $("#indicatorLoader").css("display","none");
            }
        },
        error: function(xhr, ajaxOptions, thrownError){
            $("#indicatorLoader").css("display","none");
            console.log(xhr.status);
            console.log(thrownError);
        },
        complete: function(){
            $("#indicatorLoader").css("display","none");
        }
    });
});
