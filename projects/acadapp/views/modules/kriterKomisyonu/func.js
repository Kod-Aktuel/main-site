
function openMdlUploadFile(applicationId, userName, fileName, element){
    var button = $(element);
    $('#mdlUploadFile .alert-custom b').html(userName);
    $('#mdlUploadFile input[name=applicationId]').val(applicationId);
    $('#mdlUploadFile input[name=pastFile]').val(fileName);
    $('#mdlUploadFile input[name=fileName]').val(fileName);
    if(fileName != '')
        $('#mdlUploadFile a[name=btnShowFile]').attr('href','/files/criteriaCommissionerFiles/'+fileName);
    else
        $('#mdlUploadFile a[name=btnShowFile]').removeAttr('href');
    $('#mdlUploadFile a[name=btnDeleteFile]').attr('onclick','deleteFile("'+applicationId+'", "'+userName+'", "'+fileName+'")');
    $('#mdlUploadFile').modal('toggle');
}

$('#frmFileUpload').on('submit',function (e){
    e.preventDefault();
    if($('input[name=fileName]').val() == $('input[name=pastFile]').val() || $('input[name=fileName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/kriterKomisyonu/post.php",
        headers: {"fonksiyon":"updateFile"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            $('#mdlUploadFile').modal('toggle');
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
                    window.location = window.location.href;
                },1000);
            }else{
                $("#indicatorLoader").css("display","none");
                swal(
                    resp.title,
                    resp.info,
                    resp.type
                ).then(function (){
                    $('#mdlUploadFile').modal('toggle');
                })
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

function deleteFile(applicationId, userName, fileName){
    // var button = $(element);

    $('#mdlUploadFile').modal('toggle');
    swal({
        title: "Raporu silmek üzeresiniz!",
        text: '"'+userName+'" isimli akademisyenin başvurusuna ait yüklediğiniz raporu silmek istediğinize emin misiniz?',
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Vazgeç',
        confirmButtonText: 'Evet, Sil'
    }).then((result) => {
        if (result.value) {
            $.ajax({
                type: "post",
                url: "/views/modules/kriterKomisyonu/post.php",
                headers: {"fonksiyon":"deleteFile"},
                data: {'applicationId':applicationId,"fileName":fileName},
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
                            window.location = window.location.href;
                        },1000);
                    }else{
                        $("#indicatorLoader").css("display","none");
                        swal(
                            resp.title,
                            resp.info,
                            resp.type
                        )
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
        }else{
            $('#mdlUploadFile').modal('toggle');
        }
    });
}