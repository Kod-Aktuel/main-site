
$.ajax({
    type: "post",
    url: "/views/modules/makaleler/post.php",
    headers: {"fonksiyon":"getAllDocumentsFromDB"},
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

function getAllDocumentsFromWebService(){
    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"getAllDocumentsFromWebService"},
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
                // var datatable = $("#dataTable2").DataTable();
                // datatable.clear();
                // $.each(resp[0].info,function(key,value){
                //     datatable.row.add(value).draw(false);
                // });
                // $('#mdlArticle').modal('toggle');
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

function openMdlUploadFile(articleId, articleName, element){
    var button = $(element);

    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"getArticleFiles"},
        data: {'articleId' : articleId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp[0].type == "success"){
                $("#indicatorLoader").css("display","none");

                console.log(resp);
                $('#mdlUploadFile .alert-custom b').html(articleName);
                $('#mdlUploadFile input[name=articleId]').val(articleId);

                $('#mdlUploadFile input[name=pastArticleFile]').val(resp[0].aFile);
                $('#mdlUploadFile input[name=pastArticleCover]').val(resp[0].aCoverFile);
                $('#mdlUploadFile input[name=pastArticleRefList]').val(resp[0].aRefListFile);
                $('#mdlUploadFile input[name=articleFileName]').val(resp[0].aFile);
                $('#mdlUploadFile input[name=articleCoverName]').val(resp[0].aCoverFile);
                $('#mdlUploadFile input[name=articleRefersListName]').val(resp[0].aRefListFile);
                $('#mdlUploadFile a[name=btnShowArticleFile]').attr('href',resp[0].fileUrl+resp[0].aFile);
                $('#mdlUploadFile a[name=btnShowArticleCover]').attr('href',resp[0].fileUrl+resp[0].aCoverFile);
                $('#mdlUploadFile a[name=btnShowArticleRefList]').attr('href',resp[0].fileUrl+resp[0].aRefListFile);
                $('#mdlUploadFile a[name=btnDeleteArticleFile]').attr('onclick','deleteFile("'+articleId+'", "'+resp[0].aFile+'", "articleFile")');
                $('#mdlUploadFile a[name=btnDeleteArticleCover]').attr('onclick','deleteFile("'+articleId+'", "'+resp[0].aCoverFile+'", "articleCover")');
                $('#mdlUploadFile a[name=btnDeleteArticleRefList]').attr('onclick','deleteFile("'+articleId+'", "'+resp[0].aRefListFile+'", "articleRefList")');
                $('#mdlUploadFile').modal('toggle');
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

function deleteFile(articleId, fileName, fileType){
    if(fileName == "")
        return;

    $('#mdlUploadFile').modal('toggle');
    swal({
        title: "Dosya Silme",
        text: "Seçtiğiniz dosyayı silmek istediğinize emin misiniz?",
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
                url: "/views/modules/makaleler/post.php",
                headers: {"fonksiyon":"deleteFile"},
                data: {'articleId':articleId, 'fileName':fileName, 'fileType':fileType},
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
        }else{
            $('#mdlUploadFile').modal('toggle');
        }
    });
}

function openMdlUpdateArticle(articleId, articleName, element){
    var button = $(element);

    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"getArticleInfos"},
        data: {'articleId' : articleId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp[0].type == "success"){
                $("#indicatorLoader").css("display","none");

                $('#mdlUpdateArticle .alert b').html(articleName);
                $('#mdlUpdateArticle input[name=articleId]').val(articleId);
                $('#mdlUpdateArticle input[name=aName]').val(resp[0].info.aName);
                $('#mdlUpdateArticle input[name=aDate]').val(resp[0].info.aDate);
                $('#mdlUpdateArticle input[name=aLang]').val(resp[0].info.aLang);
                $('#mdlUpdateArticle input[name=aJournal]').val(resp[0].info.aJournal);
                $('#mdlUpdateArticle input[name=aIssn]').val(resp[0].info.aIssn);
                $('#mdlUpdateArticle input[name=aDoi]').val(resp[0].info.aDoi);
                $('#mdlUpdateArticle input[name=aUrl]').val(resp[0].info.aUrl);
                $('#mdlUpdateArticle input[name=aType]').val(resp[0].info.aType);
                $('#mdlUpdateArticle').modal('toggle');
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

$('#frmUploadFile').on('submit',function (e){
    e.preventDefault();
    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"uploadFile"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            $('#mdlUploadFile').modal('toggle');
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
});

$('#frmUploadExcelFile').on('submit',function (e){
    e.preventDefault();
    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"uploadExcelFile"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            $('#mdlUploadExcelFile').modal('toggle');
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
                    $('#mdlUploadExcelFile').modal('toggle');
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

$('#frmUpdateArticle').on('submit',function (e){
    e.preventDefault();
    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"updateArticle"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            $('#mdlUpdateArticle').modal('toggle');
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
            $('#mdlUpdateArticle').modal('toggle');
            console.log(xhr.status);
            console.log(thrownError);
        },
        complete: function(){
            $("#indicatorLoader").css("display","none");
        }
    });
});

function addArticleToDB(articleId, element){
    var button = $(element);
    button.html('<i class="fa fa-check"></i> Eklendi');
    button.removeClass('btn-custom');
    button.addClass('btn-success');
    //button.html('<i class="fa fa-signal"></i> Ekleniyor...');
    return;
    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"getAllDocumentsFromWebService"},
        data: {'articleId' : articleId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp[0].type == "success"){
                $("#indicatorLoader").css("display","none");

                var datatable = $("#dataTable2").DataTable();
                datatable.clear();
                $.each(resp[0].info,function(key,value){
                    datatable.row.add(value).draw(false);
                });
                $('#mdlArticle').modal('toggle');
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

$('#frmArticleFile').on('submit',function (e){
    e.preventDefault();
    if($('input[name=articleFileName]').val() == $('input[name=pastArticleFile]').val() || $('input[name=articleFileName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"updateArticleFile"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            $('#mdlUploadFile').modal('toggle');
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
                    $('#mdlUploadFile').modal('toggle');
                })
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

$('#frmArticleCover').on('submit',function (e){
    e.preventDefault();
    if($('input[name=articleCoverName]').val() == $('input[name=pastArticleCover]').val() || $('input[name=articleCoverName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"updateArticleCover"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            $('#mdlUploadFile').modal('toggle');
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
                    $('#mdlUploadFile').modal('toggle');
                })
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

$('#frmArticleRefersList').on('submit',function (e){
    e.preventDefault();
    if($('input[name=articleRefersListName]').val() == $('input[name=pastArticleRefList]').val() || $('input[name=articleRefersListName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"updateArticleRefList"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            $('#mdlUploadFile').modal('toggle');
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
                    $('#mdlUploadFile').modal('toggle');
                })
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

function openMdlReferer(articleId, articleName, element){
    var button = $(element);

    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"getArticleReferer"},
        data: {'articleId' : articleId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp[0].type == "success"){
                $("#indicatorLoader").css("display","none");

                $('#mdlReferer .alert b').html(articleName);
                $('#mdlReferer input[name=articleId]').val(articleId);
                $('#mdlReferer input[name=aRefCountSCIbefore]').val(resp[0].aRefCountSCIbefore);
                $('#mdlReferer input[name=aRefCountSCIafter]').val(resp[0].aRefCountSCIafter);
                $('#mdlReferer input[name=aRefCountNotSCIbefore]').val(resp[0].aRefCountNotSCIbefore);
                $('#mdlReferer input[name=aRefCountNotSCIafter]').val(resp[0].aRefCountNotSCIafter);
                $('#mdlReferer input[name=aRefCountNationalJournalbefore]').val(resp[0].aRefCountNationalJournalbefore);
                $('#mdlReferer input[name=aRefCountNationalJournalafter]').val(resp[0].aRefCountNationalJournalafter);
                $('#mdlReferer').modal('toggle');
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

$('#frmReferer').on('submit',function (e){
    e.preventDefault();

    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"updateArticleReferer"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            $('#mdlReferer').modal('toggle');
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
                ).then(function (){
                    $('#mdlReferer').modal('toggle');
                })
            }
        },
        error: function(xhr, ajaxOptions, thrownError){
            $("#indicatorLoader").css("display","none");
            $('#mdlReferer').modal('toggle');
            console.log(xhr.status);
            console.log(thrownError);
        },
        complete: function(){
            $("#indicatorLoader").css("display","none");
        }
    });
});

function deleteArticle(articleId, articleName, element){
    var button = $(element);

    swal({
        title: "Yayınınızı silmek üzeresiniz!",
        text: '"'+articleName+'" adlı yayınınızı silmek istediğinize emin misiniz?',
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
                url: "/views/modules/makaleler/post.php",
                headers: {"fonksiyon":"deleteArticle"},
                data: {'articleId':articleId, 'deleteConfirm': false},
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
                        swal({
                            title: resp.title,
                            text: resp.info,
                            type: resp.type,
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            cancelButtonText: 'Vazgeç',
                            confirmButtonText: 'Evet, Sil'
                        }).then((result) => {
                            if (result.value) {
                                $.ajax({
                                    type: "post",
                                    url: "/views/modules/makaleler/post.php",
                                    headers: {"fonksiyon":"deleteArticle"},
                                    data: {'articleId':articleId, 'deleteConfirm':true},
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

function openMdlAuthors(articleId){
    // var button = $(element);

    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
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
        url: "/views/modules/makaleler/post.php",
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
                $('#mdlAddArticleAuthor input[name=searchWord]').val('');
                $('#mdlAddArticleAuthor #table tbody').html('');
                $('#mdlAddArticleAuthor #table').css('display','none');
                $('#closeMdlAddArticleAuthor').attr('onclick','closeMdlAddArticleAuthor("'+articleId+'")');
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
        url: "/views/modules/makaleler/post.php",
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
        url: "/views/modules/makaleler/post.php",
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
        url: "/views/modules/makaleler/post.php",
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
});

// $('#frmAddManualAuthor').on('submit',function (e){
//     e.preventDefault();
//     $.ajax({
//         type: "post",
//         url: "/views/modules/makaleler/post.php",
//         headers: {"fonksiyon":"addManualArticleAuthorToDB"},
//         data: $(this).serialize(),
//         dataType: "json",
//         beforeSend: function(){
//             $('#mdlAddManualAuthor').modal('toggle');
//             $("#indicatorLoader").css("display","block");
//         },
//         success: function(resp){
//             if(resp.type == "success"){
//                 $("#indicatorLoader").css("display","none");
//                 swal(
//                     resp.title,
//                     resp.info,
//                     resp.type
//                 ).then(function (){
//                     $('#mdlAddArticleAuthor').modal('toggle');
//                 });
//             }else{
//                 $("#indicatorLoader").css("display","none");
//                 swal(
//                     resp.title,
//                     resp.info,
//                     resp.type
//                 ).then(function (){
//                     $('#mdlAddArticleAuthor').modal('toggle');
//                 });
//             }
//         },
//         error: function(xhr, ajaxOptions, thrownError){
//             $("#indicatorLoader").css("display","none");
//             console.log(xhr.status);
//             console.log(thrownError);
//         },
//         complete: function(){
//             $("#indicatorLoader").css("display","none");
//         }
//     });
// });

function addArticleAuthorToDB(articleId, key, unvan, adSoyad, birim, baslik, eposta, adres, element){
    var button = $(element);
    var slcAuthorTypeId = $('#slcAuthorTypeId'+key).val();
    if(!slcAuthorTypeId){
        $('#mdlAddArticleAuthor').modal('toggle');
        swal(
            'Dikkat',
            'Yazar tipini boş bırakmamalısınız!',
            'warning'
        ).then(function (){
            $('#mdlAddArticleAuthor').modal('toggle');
        });
        return;
    }

    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"addArticleAuthorToDB"},
        data: {
                'articleId':articleId,
                'authorType':slcAuthorTypeId,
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
    var slcAuthorTypeId = $('#slcSuggestAuthorTypeId'+key).val();
    if(!slcAuthorTypeId){
        $('#mdlAddArticleAuthor').modal('toggle');
        swal(
            'Dikkat',
            'Yazar tipini boş bırakmamalısınız!',
            'warning'
        ).then(function (){
            $('#mdlAddArticleAuthor').modal('toggle');
        });
        return;
    }

    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"addArticleAuthorToDB"},
        data: {
                'articleId':articleId,
                'authorType':slcAuthorTypeId,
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

function addSuggestedArticleAuthorManualToDB(articleId, key, unvan, adSoyad, eposta, element){
    var button = $(element);
    var slcAuthorTypeId = $('#slcSuggestAuthorTypeId'+key).val();
    if(!slcAuthorTypeId){
        $('#mdlAddArticleAuthor').modal('toggle');
        swal(
            'Dikkat',
            'Yazar tipini boş bırakmamalısınız!',
            'warning'
        ).then(function (){
            $('#mdlAddArticleAuthor').modal('toggle');
        });
        return;
    }

    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
        headers: {"fonksiyon":"addManualArticleAuthorToDB"},
        data: {
                'articleId':articleId,
                'authorType':slcAuthorTypeId,
                'authorTitle':unvan,
                'authorNameSurname':adSoyad,
                'authorMail':eposta,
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
                url: "/views/modules/makaleler/post.php",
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
        var articleAuthor = [];
        articleAuthor.push($(this).find('td:nth-child(1) input[name=authorId]').val());
        articleAuthor.push($(this).find('td:nth-child(1) input[name=authorType]').val());
        articleAuthors.push(articleAuthor);
    });

    $.ajax({
        type: "post",
        url: "/views/modules/makaleler/post.php",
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