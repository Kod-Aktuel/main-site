
function closeMdlDatabaseRecords(){
    $('#mdlDatabaseRecords').modal('toggle');
    $('#mdlCriteria').modal('toggle');
}

function openMdlCriteria(categoryCode, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getAllCriteria"},
        data: {
            'categoryCode' : categoryCode,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserAdminExperience(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserAdminExperience"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserCourses(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserCourses"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserMembership(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserMembership"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserCertificate(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserCertificate"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserAwards(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserAwards"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserBooks(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserBooks"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserArticles(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserArticles"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserProceedings(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserProceedings"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserEditorships(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserEditorships"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserRefereeings(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserRefereeings"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserPatents(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserPatents"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserArtisticActivity(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserArtisticActivity"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserThesis(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserThesis"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserProjects(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserProjects"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserNonAcademicExperience(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserNonAcademicExperience"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserArticlesRefCounts(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserArticlesRefCounts"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function getUserLanguageExamScores(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserLanguageExamScores"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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

function fileUploadToActivity(criteriaId, userApplicationFormsId){
    $('#dataTableDBRecords').remove();
    $('#mdlCriteria').modal('toggle');
    $('#mdlUploadFile input[name=criteriaId]').val(criteriaId);
    $('#mdlUploadFile input[name=userApplicationFormsId]').val(userApplicationFormsId);
    $('#mdlUploadFile input[name=fileName]').val('');
    $('#mdlUploadFile').modal('toggle');
    // $.ajax({
    //     type: "post",
    //     url: "/views/modules/basvuru/post.php",
    //     headers: {"fonksiyon":"getUserFile"},
    //     data: {
    //         'criteriaId' : criteriaId,
    //         'userApplicationFormsId' : userApplicationFormsId,
    //     },
    //     dataType: "json",
    //     beforeSend: function(){
    //         $('#dataTableDBRecords').remove();
    //         $('#mdlCriteria').modal('toggle');
    //         $("#indicatorLoader").css("display","block");
    //     },
    //     success: function(resp){
    //         if(resp.type == "success"){
    //             $('#mdlUploadFile input[name=userApplicationFormsId]').val(userApplicationFormsId);
    //             $('#mdlUploadFile input[name=fileName]').val(resp.fileName);
    //         }else{
    //             $("#indicatorLoader").css("display","none");
    //             swal(
    //                 resp.title,
    //                 resp.info,
    //                 resp.type
    //             )
    //         }
    //     },
    //     error: function(xhr, ajaxOptions, thrownError){
    //         $("#indicatorLoader").css("display","none");
    //         console.log(xhr.status);
    //         console.log(thrownError);
    //     },
    //     complete: function(){
    //         $("#indicatorLoader").css("display","none");
    //     }
    // });
}

function fileUploadToActivityOld(criteriaId, userApplicationFormsId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"getUserFile"},
        data: {
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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
                $('#mdlUploadFile input[name=userApplicationFormsId]').val(userApplicationFormsId);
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

function uploadScholarFileAndCitationCount(criteriaId, userApplicationFormsId){
    $('#dataTableDBRecords').remove();
    $('#mdlCriteria').modal('toggle');
    $('#mdlUploadScholarFileAndCitationCount input[name=criteriaId]').val(criteriaId);
    $('#mdlUploadScholarFileAndCitationCount input[name=userApplicationFormsId]').val(userApplicationFormsId);
    $('#mdlUploadScholarFileAndCitationCount input[name=fileName]').val('');
    $('#mdlUploadScholarFileAndCitationCount').modal('toggle');
}

function uploadHIndexFileAndCount(criteriaId, userApplicationFormsId){
    $('#dataTableDBRecords').remove();
    $('#mdlCriteria').modal('toggle');
    $('#mdlUploadHIndexFileAndCount input[name=criteriaId]').val(criteriaId);
    $('#mdlUploadHIndexFileAndCount input[name=userApplicationFormsId]').val(userApplicationFormsId);
    $('#mdlUploadHIndexFileAndCount input[name=fileName]').val('');
    $('#mdlUploadHIndexFileAndCount').modal('toggle');
}

function closeMdlUploadFile(){
    $('#mdlUploadFile').modal('toggle');
    $('#mdlCriteria').modal('toggle');
}

function closeMdlScholarUploadFile(){
    $('#mdlUploadScholarFileAndCitationCount').modal('toggle');
    $('#mdlCriteria').modal('toggle');
}

function closeMdlHIndexUploadFile(){
    $('#mdlUploadHIndexFileAndCount').modal('toggle');
    $('#mdlCriteria').modal('toggle');
}

$('#frmFile').on('submit',function (e){
    e.preventDefault();
    if($('#frmFile input[name=fileName]').val() == $('#frmFile input[name=pastFile]').val() || $('#frmFile input[name=fileName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"updateFileNew"},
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
                $('#mdlUploadFile a[name=btnShowFile]').attr('href','/files/criteriaFile/'+resp.fileName);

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

$('#frmScholarFileAndCitationCount').on('submit',function (e){
    e.preventDefault();
    if($('#frmScholarFileAndCitationCount input[name=fileName]').val() == $('#frmScholarFileAndCitationCount input[name=pastFile]').val() || $('#frmScholarFileAndCitationCount input[name=fileName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"updateFileAndEnterCount"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            $('#mdlUploadScholarFileAndCitationCount').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlUploadScholarFileAndCitationCount input[name=pastFile]').val(resp.fileName);
                $('#mdlUploadScholarFileAndCitationCount input[name=fileName]').val(resp.fileName);
                $('#mdlUploadScholarFileAndCitationCount a[name=btnShowFile]').attr('href','/files/criteriaFile/'+resp.fileName);

                swal(
                    resp.title,
                    resp.info,
                    resp.type
                ).then(function (){
                    $('#mdlCriteria').modal('toggle');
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

$('#frmHIndexFileAndCount').on('submit',function (e){
    e.preventDefault();
    if($('#frmHIndexFileAndCount input[name=fileName]').val() == $('#frmHIndexFileAndCount input[name=pastFile]').val() || $('#frmHIndexFileAndCount input[name=fileName]').val() == '')
        return;

    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"updateFileAndEnterCount"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            $('#mdlUploadHIndexFileAndCount').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlUploadHIndexFileAndCount input[name=pastFile]').val(resp.fileName);
                $('#mdlUploadHIndexFileAndCount input[name=fileName]').val(resp.fileName);
                $('#mdlUploadHIndexFileAndCount a[name=btnShowFile]').attr('href','/files/criteriaFile/'+resp.fileName);

                swal(
                    resp.title,
                    resp.info,
                    resp.type
                ).then(function (){
                    $('#mdlCriteria').modal('toggle');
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

function deleteApplicationItemFromApplication(applicationItemId, uafUserId, elem){
    var button = $(elem);
    $.ajax({
        type: "post",
        url: "/views/modules/basvuruDetay/post.php",
        headers: {"fonksiyon":"deleteApplicationItemFromApplication"},
        data: {
            'applicationItemId' : applicationItemId,
            'uafUserId' : uafUserId,
        },
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                button.html('<i class="fa fa-plus"></i> Ekle')
                button.removeClass('btn-success');
                button.addClass('btn-custom');
                button.addAttr('onclick',"addRelationRecordToDB('\"+encrypt($item['aId']).'\\',\\''.encrypt('tArticles').'\\',\\''.$_POST['criteriaId'].'\\',\\''.$_POST['userApplicationFormsId'].'\\',this)");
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

function addRelationRecordToDB(databaseRecordId, databaseTableName, criteriaId, userApplicationFormsId, elem){
    var button = $(elem);
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"addRelationRecordToDB"},
        data: {
            'databaseRecordId' : databaseRecordId,
            'databaseTableName' : databaseTableName,
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
        },
        dataType: "json",
        beforeSend: function(){
            //$('#mdlDatabaseRecords').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                button.html('<i class="fa fa-check"></i> Eklendi')
                button.removeClass('btn-custom');
                button.addClass('btn-success');
                button.removeAttr('onclick');
                //$('#mdlDatabaseRecords').modal('toggle');
            }else{
                $("#indicatorLoader").css("display","none");
                swal(
                    resp.title,
                    resp.info,
                    resp.type
                ).then(function (){
                    //$('#mdlDatabaseRecords').modal('toggle');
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

function removeRelationRecordFromDB(databaseRecordId, databaseTableName, criteriaId, userApplicationFormsId, elem){
    var button = $(elem);
    button.html('<i class="fa fa-plus"></i> Ekle')
    button.addClass('btn-custom');
    button.removeClass('btn-danger');
    button.attr('onclick',"addRelationRecordToDB('"+databaseRecordId+"','"+databaseTableName+"','"+criteriaId+"','"+userApplicationFormsId+"',"+button+")");
    return;
    $.ajax({
        type: "post",
        url: "/views/modules/basvuru/post.php",
        headers: {"fonksiyon":"removeRelationRecordFromDB"},
        data: {
            'databaseRecordId' : databaseRecordId,
            'databaseTableName' : databaseTableName,
            'criteriaId' : criteriaId,
            'userApplicationFormsId' : userApplicationFormsId,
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
                button.Attr('onclick');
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
