
function closeMdlDatabaseRecords(){
    $('#mdlDatabaseRecords').modal('toggle');
    $('#mdlCriteria').modal('toggle');
}

function openMdlCriteria(categoryCode, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getAllCriteria"},
        data: {
            'categoryCode' : categoryCode,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlCriteria #accordion').html(resp.data);
                $('#mdlCriteria .modal-title').html(resp.modalTitle);

                for (var i=1; i < resp.dataTableCount; i++){
                    $('#dataTable'+i).DataTable({
                        language: {
                            "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                        }
                    });
                }

                $('#mdlCriteria').modal('toggle');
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

function getUserAdminExperience(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserAdminExperience"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserCourses(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserCourses"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserMembership(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserMembership"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserCertificate(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserCertificate"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserAwards(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserAwards"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserBooks(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserBooks"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserArticles(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserArticles"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserProceedings(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserProceedings"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserEditorships(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserEditorships"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserRefereeings(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserRefereeings"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserPatents(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserPatents"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserArtisticActivity(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserArtisticActivity"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserThesis(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserThesis"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserProjects(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserProjects"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserNonAcademicExperience(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserNonAcademicExperience"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function getUserArticlesRefCounts(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserArticlesRefCounts"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlDatabaseRecords .modal-title').html(resp.modalTitle);
                $('#mdlDatabaseRecords .panel-body').html(resp.data);
                $('#dataTableDBRecords').DataTable({
                    language: {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Turkish.json"
                    }
                });
                $('#mdlDatabaseRecords').modal('toggle');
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

function fileUploadToActivity(criteriaId, applicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserFile"},
        data: {
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#dataTableDBRecords').remove();
            $('#mdlCriteria').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $('#mdlUploadFile input[name=criteriaId]').val(criteriaId);
                $('#mdlUploadFile input[name=applicationId]').val(applicationId);
                $('#mdlUploadFile input[name=fileName]').val(resp.fileName);
                $('#mdlUploadFile').modal('toggle');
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

function closeMdlUploadFile(){
    $('#mdlCriteria').modal('toggle');
    $('#mdlUploadFile').modal('toggle');
}

$('#frmFile').on('submit',function (e){
    e.preventDefault();
    if($('input[name=fileName]').val() == $('input[name=pastFile]').val() || $('input[name=fileName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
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
                $('#mdlUploadFile a[name=btnShowFile]').attr('href','https://ap.atauni.edu.tr/files/criteriaFile/'+resp.fileName);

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

function addRelationRecordToDB(databaseRecordId, databaseTableName, criteriaId, applicationId, elem){
    var button = $(elem);
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"addRelationRecordToDB"},
        data: {
            'databaseRecordId' : databaseRecordId,
            'databaseTableName' : databaseTableName,
            'criteriaId' : criteriaId,
            'applicationId' : applicationId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#mdlDatabaseRecords').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                button.html('<i class="fa fa-check"></i> Eklendi')
                button.removeClass('btn-custom');
                button.addClass('btn-success');
                button.removeAttr('onclick');
                $('#mdlDatabaseRecords').modal('toggle');
            }else{
                $("#indicatorLoader").css("display","none");
                swal(
                    resp.title,
                    resp.info,
                    resp.type
                ).then(function (){
                    $('#mdlDatabaseRecords').modal('toggle');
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
