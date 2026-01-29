
$.ajax({
    type: "post",
    url: "/views/modules/arastirmaSertifika/post.php",
    headers: {"fonksiyon":"getAllResearchAndCertificateFromDB"},
    dataType: "json",
    beforeSend: function(){
        $("#indicatorLoader").css("display","block");
    },
    success: function(resp){
        if(resp.type == "success"){
            $("#indicatorLoader").css("display","none");
            var datatable = $("#dataTable").DataTable();
            datatable.clear();
            $.each(resp.info,function(key,value){
                datatable.row.add(value).draw(false);
            });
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

function getAllResearchAndCertificateFromWebService(){
    $.ajax({
        type: "post",
        url: "/views/modules/arastirmaSertifika/post.php",
        headers: {"fonksiyon":"getAllResearchAndCertificateFromWebService"},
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
                ).then(function (){
                    window.location = window.location.href;
                })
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
}

function deleteRecord(recordId, recordName, element){
    var button = $(element);

    swal({
        title: "Kaydınızı silmek üzeresiniz!",
        text: '"'+recordName+'" adlı kaydı silmek istediğinize emin misiniz?',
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
                url: "/views/modules/arastirmaSertifika/post.php",
                headers: {"fonksiyon":"deleteRecord"},
                data: {'recordId':recordId},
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
                        },1500);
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
        }
    });
}

function openMdlUploadFile(recordId, recordName, recordFile, element){
    var button = $(element);
    $('#mdlUploadFile .alert-custom b').html(recordName);
    $('#mdlUploadFile input[name=recordId]').val(recordId);
    $('#mdlUploadFile input[name=pastFile]').val(recordFile);
    $('#mdlUploadFile input[name=fileName]').val(recordFile);
    if(recordFile != '')
        $('#mdlUploadFile a[name=btnShowFile]').attr('href','https://atama.atauni.edu.tr/files/certificateFiles/'+recordFile);
    else
        $('#mdlUploadFile a[name=btnShowFile]').removeAttr('href');
    $('#mdlUploadFile a[name=btnDeleteFile]').attr('onclick','deleteFile("'+recordId+'", "'+recordName+'", "'+recordFile+'")');
    $('#mdlUploadFile').modal('toggle');
}

$('#frmFileUpload').on('submit',function (e){
    e.preventDefault();
    if($('input[name=fileName]').val() == $('input[name=pastFile]').val() || $('input[name=fileName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/arastirmaSertifika/post.php",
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
});

function deleteFile(recordId, recordName, recordFile){
    // var button = $(element);

    $('#mdlUploadFile').modal('toggle');
    swal({
        title: "Dosya silmek üzeresiniz!",
        text: '"'+recordName+'" adlı kaydınızın kanıtlayıcı belgesini silmek istediğinize emin misiniz?',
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
                url: "/views/modules/arastirmaSertifika/post.php",
                headers: {"fonksiyon":"deleteFile"},
                data: {'recordId':recordId,"recordFile":recordFile},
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
                        },1500);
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