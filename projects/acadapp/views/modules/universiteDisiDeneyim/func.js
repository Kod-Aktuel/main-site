
$.ajax({
    type: "post",
    url: "/views/modules/universiteDisiDeneyim/post.php",
    headers: {"fonksiyon":"getAllNonAcademicExperiencesFromDB"},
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

function getAllNonAcademicExperiencesFromWebService(){
    $.ajax({
        type: "post",
        url: "/views/modules/universiteDisiDeneyim/post.php",
        headers: {"fonksiyon":"getAllNonAcademicExperiencesFromWebService"},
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
function openMdlUpdateNonAcademicExperience(aeYokId, unitName, element){
    var button = $(element);

    $.ajax({
        type: "post",
        url: "/views/modules/universiteDisiDeneyim/post.php",
        headers: {"fonksiyon":"getNonAcademicExperienceInfos"},
        data: {'bBookId' : bBookId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            console.log(resp);
            if(resp[0].type == "success"){
                $("#indicatorLoader").css("display","none");

                $('#mdlUpdateBook .alert b').html(unitName);
                $('#mdlUpdateBook input[name=bBookId]').val(bBookId);
                $('#mdlUpdateBook input[name=bName]').val(resp[0].info.bName);
                $('#mdlUpdateBook input[name=bType]').val(resp[0].info.bType);
                $('#mdlUpdateBook input[name=bContributionLevel]').val(resp[0].info.bContributionLevel);
                $('#mdlUpdateBook input[name=bSectionName]').val(resp[0].info.bSectionName);
                $('#mdlUpdateBook input[name=bEditors]').val(resp[0].info.bEditors);
                $('#mdlUpdateBook input[name=bPublisher]').val(resp[0].info.bPublisher);
                $('#mdlUpdateBook input[name=bPublishLang]').val(resp[0].info.bPublishLang);
                $('#mdlUpdateBook input[name=bYear]').val(resp[0].info.bYear);
                $('#mdlUpdateBook input[name=bScope]').val(resp[0].info.bScope);
                $('#mdlUpdateBook input[name=bISBN]').val(resp[0].info.bISBN);
                $('#mdlUpdateBook').modal('toggle');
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
                url: "/views/modules/universiteDisiDeneyim/post.php",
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