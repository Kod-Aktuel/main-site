
$.ajax({
    type: "post",
    url: "/views/modules/hakemlikler/post.php",
    headers: {"fonksiyon":"getAllRefereeingsFromDB"},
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

function getAllRefereeingsFromWebService(){
    $.ajax({
        type: "post",
        url: "/views/modules/hakemlikler/post.php",
        headers: {"fonksiyon":"getAllRefereeingsFromWebService"},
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

function openMdlUpdateRefereeing(rId, unitName, element){
    var button = $(element);

    $.ajax({
        type: "post",
        url: "/views/modules/hakemlikler/post.php",
        headers: {"fonksiyon":"getRefereeingInfos"},
        data: {'rId' : rId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            console.log(resp);
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");

                $('#mdlAddRefereeings input[name=rId]').val(rId);
                $('#mdlAddRefereeings input[name=rScope]').val(resp.rScope);
                $('#mdlAddRefereeings input[name=rType]').val(resp.rType);
                $('#mdlAddRefereeings input[name=rLanguage]').val(resp.rLanguage);
                $('#mdlAddRefereeings input[name=rCount]').val(resp.rCount);
                $('#mdlAddRefereeings input[name=rIndex]').val(resp.rIndex);
                $('#mdlAddRefereeings input[name=rPublishPlace]').val(resp.rPublishPlace);
                $('#mdlAddRefereeings input[name=rField]').val(resp.rField);
                $('#mdlAddRefereeings').modal('toggle');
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

$('#frmAddRefereeings').on('submit',function (e){
    e.preventDefault();

    $.ajax({
        type: "post",
        url: "/views/modules/hakemlikler/post.php",
        headers: {"fonksiyon":"addManualRefereeing"},
        dataType: "json",
        data: $(this).serialize(),
        beforeSend: function(){
            $('#mdlAddRefereeings').modal('toggle');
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
                ).then(function (){
                    $('#mdlAddRefereeings').modal('toggle');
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

function openMdlUploadFile(rId, rFile, element){
    var button = $(element);
    $('#mdlUploadFile input[name=rId]').val(rId);
    $('#mdlUploadFile input[name=pastFile]').val(rFile);
    $('#mdlUploadFile input[name=fileName]').val(rFile);
    if(rFile != '')
        $('#mdlUploadFile a[name=btnShowFile]').attr('href','https://atama.atauni.edu.tr/files/refereeingFiles/'+rFile);
    else
        $('#mdlUploadFile a[name=btnShowFile]').removeAttr('href');
    $('#mdlUploadFile a[name=btnDeleteFile]').attr('onclick','deleteFile("'+rId+'", "'+rFile+'")');
    $('#mdlUploadFile').modal('toggle');
}

$('#frmFile').on('submit',function (e){
    e.preventDefault();
    if($('input[name=fileName]').val() == $('input[name=pastFile]').val() || $('input[name=fileName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/hakemlikler/post.php",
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
                $('#mdlUploadFile input[name=pastFile]').val(resp.fileName);
                $('#mdlUploadFile input[name=fileName]').val(resp.fileName);
                $('#mdlUploadFile a[name=btnShowFile]').attr('href','https://atama.atauni.edu.tr/files/refereeingFiles/'+resp.fileName);
                swal(
                    resp.title,
                    resp.info,
                    resp.type
                ).then(function (){
                    $('#mdlUploadFile').modal('toggle');
                })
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

function deleteFile(rId, rFile){
    // var button = $(element);

    $('#mdlUploadFile').modal('toggle');
    swal({
        title: "Kanıtlayıcı belgeyi silmek üzeresiniz!",
        text: 'İlgili hakemlik kaydınızın kanıtlayıcı belgesini silmek istediğinize emin misiniz?',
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
                url: "/views/modules/hakemlikler/post.php",
                headers: {"fonksiyon":"deleteFile"},
                data: {'rId':rId,"fileName":rFile},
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
                url: "/views/modules/hakemlikler/post.php",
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