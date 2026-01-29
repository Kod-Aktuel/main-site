
$.ajax({
    type: "post",
    url: "/views/modules/ales/post.php",
    headers: {"fonksiyon":"getAllScoresFromDB"},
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

function openMdlUpdateExam(examId, element){
    var button = $(element);

    $.ajax({
        type: "post",
        url: "/views/modules/ales/post.php",
        headers: {"fonksiyon":"getExamInfo"},
        data: {
            'examId':examId,
        },
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $('#mdlAddManualScore input[name=examId]').val(resp.examId);
                $('#mdlAddManualScore input[name=examYear]').val(resp.examYear);
                $('#mdlAddManualScore select[name=examPeriod]').val(resp.examPeriod);
                $('#mdlAddManualScore input[name=examDate]').val(resp.examDate);
                $('#mdlAddManualScore input[name=examScoreSay]').val(resp.examScoreSay);
                $('#mdlAddManualScore input[name=examScoreSoz]').val(resp.examScoreSoz);
                $('#mdlAddManualScore input[name=examScoreEa]').val(resp.examScoreEa);
                $('#mdlAddManualScore').modal('toggle');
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
            // console.log(xhr.status);
            // console.log(thrownError);
        },
        complete: function(){
            $("#indicatorLoader").css("display","none");
        }
    });
}

function getAllScoresFromWebService(){
    $.ajax({
        type: "post",
        url: "/views/modules/ales/post.php",
        headers: {"fonksiyon":"getAllScoresFromWebService"},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            // console.log(resp);
            if(resp.type == "success"){
                console.log(resp.returnData);
                $("#indicatorLoader").css("display","none");
                $('#mdlScoresFromWebService tbody').html(resp.returnData);
                $('#mdlScoresFromWebService').modal('toggle');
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
            console.log('sad');
            $("#indicatorLoader").css("display","none");
            // console.log(xhr.status);
            // console.log(thrownError);
        },
        complete: function(){
            $("#indicatorLoader").css("display","none");
        }
    });
}

function saveScoreToDB(examName, examDate, examYear, examScoreSay, examScoreSoz, examScoreEa, element){
    var button = $(element);

    $.ajax({
        type: "post",
        url: "/views/modules/ales/post.php",
        headers: {"fonksiyon":"saveScoreToDB"},
        data: {
            'examName':examName,
            'examDate':examDate,
            'examYear':examYear,
            'examScoreSay':examScoreSay,
            'examScoreSoz':examScoreSoz,
            'examScoreEa':examScoreEa,
        },
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                button.html('<i class="fa fa-check"></i> Eklendi');
                button.removeAttr('onclick');
            }else{
                $("#indicatorLoader").css("display","none");
                $('#mdlScoresFromWebService').modal('toggle');
                swal(
                    resp.title,
                    resp.info,
                    resp.type
                ).then(function (){
                    $('#mdlScoresFromWebService').modal('toggle');
                });
            }
        },
        error: function(xhr, ajaxOptions, thrownError){
            $("#indicatorLoader").css("display","none");
            // console.log(xhr.status);
            // console.log(thrownError);
        },
        complete: function(){
            $("#indicatorLoader").css("display","none");
        }
    });
}

function openMdlUploadFile(examId, examName, examFile, element){
    var button = $(element);
    $('#mdlUploadFile .alert-custom b').html(examName);
    $('#mdlUploadFile input[name=examId]').val(examId);
    $('#mdlUploadFile input[name=pastExamFile]').val(examFile);
    $('#mdlUploadFile input[name=examFileName]').val(examFile);
    if(examFile != '')
        $('#mdlUploadFile a[name=btnShowExamFile]').attr('href','https://atama.atauni.edu.tr/files/examFiles/'+examFile);
    else
        $('#mdlUploadFile a[name=btnShowExamFile]').removeAttr('href');
    $('#mdlUploadFile a[name=btnDeleteExamFile]').attr('onclick','deleteFile("'+examId+'", "'+examName+'", "'+examFile+'")');
    $('#mdlUploadFile').modal('toggle');
}

$('#frmExamFile').on('submit',function (e){
    e.preventDefault();
    if($('input[name=examFileName]').val() == $('input[name=pastExamFile]').val() || $('input[name=examFileName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/ales/post.php",
        headers: {"fonksiyon":"updateExamFile"},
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
                $('#mdlUploadFile input[name=pastExamFile]').val(resp.fileName);
                $('#mdlUploadFile input[name=examFileName]').val(resp.fileName);
                $('#mdlUploadFile a[name=btnShowExamFile]').attr('href','https://atama.atauni.edu.tr/files/examFiles/'+resp.fileName);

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

function deleteFile(examId, examName, examFile){
    // var button = $(element);

    $('#mdlUploadFile').modal('toggle');
    swal({
        title: "Sınav sonuç belgesini silmek üzeresiniz!",
        text: '"'+examName+'" adlı sınavınızın sınav sonuç belgesini silmek istediğinize emin misiniz?',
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
                url: "/views/modules/ales/post.php",
                headers: {"fonksiyon":"deleteFile"},
                data: {'examId':examId,"fileName":examFile},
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

function deleteScores(examId, examName, element){
    var button = $(element);

    swal({
        title: "Sınav kaydını silmek üzeresiniz!",
        text: '"'+examName+'" adlı sınavınızı sistem üzerinden silmek istediğinize emin misiniz?',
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
                url: "/views/modules/ales/post.php",
                headers: {"fonksiyon":"deleteExam"},
                data: {'examId':examId},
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

function openAddManualScore(){
    $('#mdlAddManualScore').modal('toggle');
}

$('#frmAddManualScore').on('submit',function (e){
    e.preventDefault();

    $.ajax({
        type: "post",
        url: "/views/modules/ales/post.php",
        headers: {"fonksiyon":"addManualScore"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            $('#mdlAddManualScore').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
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
                    $('#mdlAddManualScore').modal('toggle');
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
