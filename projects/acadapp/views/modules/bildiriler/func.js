
$.ajax({
    type: "post",
    url: "/views/modules/bildiriler/post.php",
    headers: {"fonksiyon":"getAllProceedingsFromDB"},
    dataType: "json",
    beforeSend: function(){
        $("#indicatorLoader").css("display","block");
    },
    success: function(resp){
        if(resp[0].type == "success"){
            $("#indicatorLoader").css("display","none");
            var datatable = $("#dataTable").DataTable();
            datatable.clear();
            $.each(resp[0].info,function(key,value){
                datatable.row.add(value).draw(false);
            });
        }else{
            swal(
                resp[0].title,
                resp[0].info,
                resp[0].type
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

function getAllProceedingsFromWebService(){
    $.ajax({
        type: "post",
        url: "/views/modules/bildiriler/post.php",
        headers: {"fonksiyon":"getAllProceedingsFromWebService"},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp[0].type == "success"){
                $("#indicatorLoader").css("display","none");
                swal(
                    resp[0].title,
                    resp[0].info,
                    resp[0].type
                ).then(function (){
                    window.location = window.location.href;
                })
            }else{
                swal(
                    resp[0].title,
                    resp[0].info,
                    resp[0].type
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

function openMdlUploadFile(recordId, recordName, recordFile, recordParticipationFile, element){
    var button = $(element);
    $('#mdlUploadFile .alert-custom b').html(recordName);
    $('#mdlUploadFile #frmFileUpload input[name=recordId]').val(recordId);
    $('#mdlUploadFile #frmFileUpload input[name=pastFile]').val(recordFile);
    $('#mdlUploadFile #frmFileUpload input[name=fileName]').val(recordFile);
    $('#mdlUploadFile #frmParticipationFileUpload input[name=recordId]').val(recordId);
    $('#mdlUploadFile #frmParticipationFileUpload input[name=pastFile]').val(recordParticipationFile);
    $('#mdlUploadFile #frmParticipationFileUpload input[name=fileName]').val(recordParticipationFile);
    if(recordFile != ''){
        $('#mdlUploadFile #frmFileUpload a[name=btnShowFile]').attr('href','https://atama.atauni.edu.tr/files/proceedingFiles/'+recordFile);
        $('#mdlUploadFile #frmParticipationFileUpload a[name=btnShowFile]').attr('href','https://atama.atauni.edu.tr/files/proceedingFiles/'+recordParticipationFile);
    }
    else{
        $('#mdlUploadFile #frmFileUpload a[name=btnShowFile]').removeAttr('href');
        $('#mdlUploadFile #frmParticipationFileUpload a[name=btnShowFile]').removeAttr('href');
    }
    $('#mdlUploadFile #frmFileUpload a[name=btnDeleteFile]').attr('onclick','deleteFile("pFile", "'+recordId+'", "'+recordName+'", "'+recordFile+'")');
    $('#mdlUploadFile #frmParticipationFileUpload a[name=btnDeleteFile]').attr('onclick','deleteFile("pParticipationFile", "'+recordId+'", "'+recordName+'", "'+recordParticipationFile+'")');
    $('#mdlUploadFile').modal('toggle');
}

$('#frmFileUpload').on('submit',function (e){
    e.preventDefault();
    if($('#frmFileUpload input[name=fileName]').val() == $('#frmFileUpload input[name=pastFile]').val() || $('#frmFileUpload input[name=fileName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/bildiriler/post.php",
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

$('#frmParticipationFileUpload').on('submit',function (e){
    e.preventDefault();
    if($('#frmParticipationFileUpload input[name=fileName]').val() == $('#frmParticipationFileUpload input[name=pastFile]').val() || $('#frmParticipationFileUpload input[name=fileName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/bildiriler/post.php",
        headers: {"fonksiyon":"updateParticipationFile"},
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

function deleteFile(recordFileType, recordId, recordName, recordFile){
    // var button = $(element);

    $('#mdlUploadFile').modal('toggle');

    if(recordFileType == 'pFile')
        var errorText = '"'+recordName+'" adlı kaydınızın tam metin / özet dosyasını silmek istediğinize emin misiniz?';
    else if(recordFileType == 'pParticipationFile')
        var errorText = '"'+recordName+'" adlı kaydınızın katılım belgesini silmek istediğinize emin misiniz?';

    swal({
        title: "Dosya silmek üzeresiniz!",
        text: errorText,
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
                url: "/views/modules/bildiriler/post.php",
                headers: {"fonksiyon":"deleteFile"},
                data: {'recordId':recordId,"recordFile":recordFile,"recordFileType":recordFileType},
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

function openMdlAuthors(articleId){
    // var button = $(element);

    $.ajax({
        type: "post",
        url: "/views/modules/bildiriler/post.php",
        headers: {"fonksiyon":"getArticleAuthors"},
        data: {'articleId':articleId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp[0].type == "success"){
                // $('#mdlAuthors table tbody').html('');
                $("#indicatorLoader").css("display","none");
                // $('#mdlAuthors .alert b').html(articleName);
                $('#mdlAuthors input[name=articleId]').val(articleId);
                $('#mdlAuthors button[name=addArticleAuthor]').attr('onclick','openMdlAddArticleAuthor("'+articleId+'")');
                $('#mdlAuthors #table tbody').html(resp[0].data);
                $('#mdlAuthors .ulArticleAuthor').html(resp[0].authorNames);
                $('#frmArticleAuthors button[type=submit]').css('display','none');
                $('#mdlAuthors').modal('toggle');
            }else{
                $("#indicatorLoader").css("display","none");
                swal(
                    resp[0].title,
                    resp[0].info,
                    resp[0].type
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

function openMdlAddArticleAuthor(articleId){
    $.ajax({
        type: "post",
        url: "/views/modules/bildiriler/post.php",
        headers: {"fonksiyon":"getSuggestedAuthors"},
        data: {'articleId':articleId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp[0].type == "success"){
                // $('#mdlAuthors table tbody').html('');
                $("#indicatorLoader").css("display","none");

                $('#mdlAuthors').modal('toggle');
                $('#mdlAddArticleAuthor #tableSuggest tbody').html(resp[0].data);
                $('#mdlAddArticleAuthor input[name=articleId]').val(articleId);
                $('#closeMdlAddArticleAuthor').attr('onclick','closeMdlAddArticleAuthor("'+articleId+'")');
                $('#mdlAddArticleAuthor .authorWarning').css('display','none');
                $('#mdlAddArticleAuthor #table').css('display','none');
                $('#frmSearchAuthorFromYoksis input[name=searchWord]').val('');
                $('#mdlAddArticleAuthor').modal('toggle');
            }else{
                $("#indicatorLoader").css("display","none");
                swal(
                    resp[0].title,
                    resp[0].info,
                    resp[0].type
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

function closeMdlAddArticleAuthor(articleId){
    $.ajax({
        type: "post",
        url: "/views/modules/bildiriler/post.php",
        headers: {"fonksiyon":"getArticleAuthors"},
        data: {'articleId':articleId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp[0].type == "success"){
                $('#mdlAddArticleAuthor').modal('toggle');
                $("#indicatorLoader").css("display","none");
                // $('#mdlAuthors .alert b').html(articleName);
                $('#mdlAuthors input[name=articleId]').val(articleId);
                $('#mdlAuthors button[name=addArticleAuthor]').attr('onclick','openMdlAddArticleAuthor("'+articleId+'")');
                $('#mdlAuthors table tbody').html(resp[0].data);
                $('#mdlAuthors').modal('toggle');
            }else{
                $("#indicatorLoader").css("display","none");
                swal(
                    resp[0].title,
                    resp[0].info,
                    resp[0].type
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
    // $('#mdlAuthors').modal('toggle');
}

$('#frmSearchAuthorFromYoksis').on('submit',function (e){
    e.preventDefault();

    var articleId = $('#frmSearchAuthorFromYoksis input[name=articleId]').val();
    $.ajax({
        type: "post",
        url: "/views/modules/bildiriler/post.php",
        headers: {"fonksiyon":"searchAuthorFromYoksis"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            // $('#mdlAddArticleAuthor').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp[0].type == "success"){
                // $("#indicatorLoader").css("display","none");
                // $('#mdlAddArticleAuthor #table tbody').html(resp[0].data);
                // $('#mdlAddArticleAuthor #table').css('display','block');
                if(resp[0].data){
                    $("#indicatorLoader").css("display","none");
                    $('#mdlAddArticleAuthor .authorWarning').css('display','none');
                    $('#mdlAddArticleAuthor #table tbody').html(resp[0].data);
                    $('#mdlAddArticleAuthor #table').css('display','block');
                }else{
                    $("#indicatorLoader").css("display","none");
                    $('#mdlAddArticleAuthor #table').css('display','none');
                    $('#mdlAddArticleAuthor .authorWarning button[name=openMdlAddManualAuthor]').attr('onclick','openMdlAddManualAuthor("'+articleId+'")');
                    $('#mdlAddArticleAuthor .authorWarning').css('display','block');
                }
            }else{
                $("#indicatorLoader").css("display","none");
                swal(
                    resp[0].title,
                    resp[0].info,
                    resp[0].type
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

function addArticleAuthorToDB(articleId, key, unvan, adSoyad, birim, baslik, eposta, adres, element){
    var button = $(element);

    $.ajax({
        type: "post",
        url: "/views/modules/bildiriler/post.php",
        headers: {"fonksiyon":"addArticleAuthorToDB"},
        data: {
            'articleId':articleId,
            'authorTitle':unvan,
            'authorNameSurname':adSoyad,
            'authorDepart':birim,
            'authorField':baslik,
            'authorMail':eposta,
            'authorYokId':adres,
        },
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp[0].type == "success"){
                $("#indicatorLoader").css("display","none");
                button.closest('td').append('<span class="badge badge-round badge-success"> <i class="fa fa-check"></i> Eklendi</span>');
                button.remove();
            }else{
                $("#indicatorLoader").css("display","none");
                $('#mdlAddArticleAuthor').modal('toggle');
                swal(
                    resp[0].title,
                    resp[0].info,
                    resp[0].type
                ).then(function (){
                    $('#mdlAddArticleAuthor').modal('toggle');
                });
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

function addSuggestedArticleAuthorToDB(articleId, key, unvan, adSoyad, birim, baslik, eposta, adres, element){
    var button = $(element);

    $.ajax({
        type: "post",
        url: "/views/modules/bildiriler/post.php",
        headers: {"fonksiyon":"addArticleAuthorToDB"},
        data: {
            'articleId':articleId,
            'authorTitle':unvan,
            'authorNameSurname':adSoyad,
            'authorDepart':birim,
            'authorField':baslik,
            'authorMail':eposta,
            'authorYokId':adres,
        },
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp[0].type == "success"){
                $("#indicatorLoader").css("display","none");
                button.closest('td').append('<span class="badge badge-round badge-success"> <i class="fa fa-check"></i> Eklendi</span>');
                button.remove();
            }else{
                $("#indicatorLoader").css("display","none");
                $('#mdlAddArticleAuthor').modal('toggle');
                swal(
                    resp[0].title,
                    resp[0].info,
                    resp[0].type
                ).then(function (){
                    $('#mdlAddArticleAuthor').modal('toggle');
                });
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

function deleteArticleAuthor(articleId, authorId, authorNameSurname){

    $('#mdlAuthors').modal('toggle');
    swal({
        title: "Yazarı silmek üzeresiniz!",
        text: '"'+authorNameSurname+'" adlı yazarı bu yayından silmek istediğinize emin misiniz?',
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
                url: "/views/modules/bildiriler/post.php",
                headers: {"fonksiyon":"deleteArticleAuthor"},
                data: {'articleId':articleId, 'authorId':authorId},
                dataType: "json",
                beforeSend: function(){
                    $("#indicatorLoader").css("display","block");
                },
                success: function(resp){
                    if(resp[0].type == "success"){
                        openMdlAuthors(articleId);
                        // $("#indicatorLoader").css("display","none");
                        // $('#mdlAuthors').modal('toggle');
                        // swal(
                        //     resp[0].title,
                        //     resp[0].info,
                        //     resp[0].type
                        // )
                        // setTimeout(function (){
                        //
                        // },1500);
                    }else{
                        $("#indicatorLoader").css("display","none");
                        swal(
                            resp[0].title,
                            resp[0].info,
                            resp[0].type
                        ).then(function (){
                            $('#mdlAuthors').modal('toggle');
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
        }
    });
}

function deleteArticle(articleId, articleName, element){
    var button = $(element);

    swal({
        title: "Bildirinizi silmek üzeresiniz!",
        text: '"'+articleName+'" adlı bildirinizin silmek istediğinize emin misiniz?',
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
                url: "/views/modules/bildiriler/post.php",
                headers: {"fonksiyon":"deleteArticle"},
                data: {'articleId':articleId},
                dataType: "json",
                beforeSend: function(){
                    $("#indicatorLoader").css("display","block");
                },
                success: function(resp){
                    if(resp[0].type == "success"){
                        $("#indicatorLoader").css("display","none");
                        swal(
                            resp[0].title,
                            resp[0].info,
                            resp[0].type
                        )
                        setTimeout(function (){
                            window.location = window.location.href;
                        },1500);
                    }else{
                        $("#indicatorLoader").css("display","none");
                        swal(
                            resp[0].title,
                            resp[0].info,
                            resp[0].type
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

// mdlAuthors id'li modalda sortable işlemi tamamlandıktan sonra yapılacak işlem
$('#sortable').sortable({
    update: function () {
        $('#frmArticleAuthors button[type=submit]').css('display','block');
    }
});

$('#frmArticleAuthors').on('submit',function (e){
    e.preventDefault();

    var articleAuthors = [];
    $('#sortable tr').each(function (){
        articleAuthors.push($(this).find('td:nth-child(1) input').val());
    });

    $.ajax({
        type: "post",
        url: "/views/modules/bildiriler/post.php",
        headers: {"fonksiyon":"updateArticleAuthorsOrder"},
        data: {'articleAuthors':articleAuthors, 'articleId':$('#frmArticleAuthors input[name=articleId]').val()},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp[0].type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#frmArticleAuthors button[type=submit]').css('display','none');
            }else{
                $("#indicatorLoader").css("display","none");
                $('#mdlAuthors').modal('toggle');
                swal(
                    resp[0].title,
                    resp[0].info,
                    resp[0].type
                ).then(function (){
                    $('#mdlAuthors').modal('toggle');
                })
            }
        },
        error: function(xhr, ajaxOptions, thrownError){
            $("#indicatorLoader").css("display","none");
            $('#mdlAuthors').modal('toggle');
            console.log(xhr.status);
            console.log(thrownError);
        },
        complete: function(){
            $("#indicatorLoader").css("display","none");
        }
    });
});

function openMdlAddManualAuthor(articleId){
    $('#mdlAddArticleAuthor').modal('toggle');
    $('#mdlAddManualAuthor #frmAddManualAuthor input[name=articleId]').val(articleId);
    $('#mdlAddManualAuthor').modal('toggle');
}

function closeMdlAddManualAuthor(){
    $('#mdlAddManualAuthor').modal('toggle');
    $('#mdlAddArticleAuthor').modal('toggle');
}

$('#frmAddManualAuthor').on('submit',function (e){
    e.preventDefault();
    $.ajax({
        type: "post",
        url: "/views/modules/bildiriler/post.php",
        headers: {"fonksiyon":"addManualArticleAuthorToDB"},
        data: $(this).serialize(),
        dataType: "json",
        beforeSend: function(){
            $('#mdlAddManualAuthor').modal('toggle');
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
                    $('#mdlAddArticleAuthor').modal('toggle');
                });
            }else{
                $("#indicatorLoader").css("display","none");
                swal(
                    resp.title,
                    resp.info,
                    resp.type
                ).then(function (){
                    $('#mdlAddManualAuthor').modal('toggle');
                });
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