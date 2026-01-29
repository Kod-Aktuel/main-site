function openStaffReq(asId){
    $.ajax({
        type: "post",
        url: "/views/modules/kadroIlanlari/post.php",
        headers: {"fonksiyon":"getStaffReq"},
        data: {'asId' : asId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $('#mdlStaffReq p.facultyName').html(resp.facultyName);
                $('#mdlStaffReq p.abdName').html(resp.abdName);
                $('#mdlStaffReq p.staffTitle').html(resp.staffTitle);
                $('#mdlStaffReq p.staffReq').html(resp.staffReq);
                $("#indicatorLoader").css("display","none");
                $('#mdlStaffReq').modal('toggle');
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

function deleteStaff(asId){
    swal({
        title: "Kaydınızı silmek üzeresiniz!",
        text: "Seçtiğiniz ilanı silmek istediğinize emin misiniz?",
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
                url: "/views/modules/kadroIlanlari/post.php",
                headers: {"fonksiyon":"deleteStaff"},
                data: {'asId' : asId},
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
                        },1000);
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
    });
}