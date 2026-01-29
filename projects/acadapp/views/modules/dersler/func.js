
$.ajax({
    type: "post",
    url: "/views/modules/dersler/post.php",
    headers: {"fonksiyon":"getAllCoursesFromDB"},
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

function openMdlUpdateCourseCredit(cId){
    $.ajax({
        type: "post",
        url: "/views/modules/dersler/post.php",
        headers: {"fonksiyon":"getCourseCredit"},
        data: {'cId':cId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlUpdateCourseCredit input[name=cId]').val(cId);
                $('#mdlUpdateCourseCredit input[name=cCredit]').val(resp.cCredit);
                $('#mdlUpdateCourseCredit').modal('toggle');
            }else{
                $("#indicatorLoader").css("display","none");
                swal(
                    resp.title,
                    resp.info,
                    resp.type
                ).then(function (){
                    $('#mdlUpdateCourseCredit').modal('toggle');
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

$('#frmUpdateCourseCredit').on('submit',function (e){
    e.preventDefault();
    $.ajax({
        type: "post",
        url: "/views/modules/dersler/post.php",
        headers: {"fonksiyon":"updateCourseCredit"},
        data: $(this).serialize(),
        dataType: "json",
        beforeSend: function(){
            $('#mdlUpdateCourseCredit').modal('toggle');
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
                    $('#mdlUpdateCourseCredit').modal('toggle');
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

function getAllCoursesFromWebService(){
    $.ajax({
        type: "post",
        url: "/views/modules/dersler/post.php",
        headers: {"fonksiyon":"getAllCoursesFromWebService"},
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
                url: "/views/modules/dersler/post.php",
                headers: {"fonksiyon":"deleteRecord"},
                data: {'recordId':recordId,'deleteConfirm':false},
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
                                    url: "/views/modules/dersler/post.php",
                                    headers: {"fonksiyon":"deleteRecord"},
                                    data: {'recordId':recordId,'deleteConfirm':true},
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