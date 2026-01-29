
function insertNewUserApplicationToDB(staffId,applicationFormId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuruListe/post.php",
        headers: {"fonksiyon":"insertNewUserApplicationToDB"},
        data: {
            'staffId' : staffId,
            'applicationFormId' : applicationFormId,
        },
        dataType: "json",
        beforeSend: function(){
            $('#mdlApplicationForms').modal('toggle');
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                swal(
                    resp.title,
                    resp.info,
                    resp.type
                ).then(() => {
                    window.location = window.location.href;
                })
            }else{
                $("#indicatorLoader").css("display","none");
                swal(
                    resp.title,
                    resp.info,
                    resp.type
                ).then(function (){
                    $('#mdlApplicationForms').modal('toggle');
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

function openMdlApplicationForms(staffId){
    $.ajax({
        type: "post",
        url: "/views/modules/basvuruListe/post.php",
        headers: {"fonksiyon":"getUserApplicationForms"},
        data: {
            'staffId' : staffId,
        },
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlApplicationForms #tblApplicationForms tbody').html(resp.data);
                $('#mdlApplicationForms').modal('toggle');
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

