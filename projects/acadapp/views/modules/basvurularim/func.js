
function unsubmitApplication(applicationId){
    swal({
        title: "Başvuruyu Geri Çekmek Üzeresiniz!",
        text: 'Yaptığınız başvuruyu geri çekmek üzeresiniz. Geri çekmek istediğinize emin misiniz?',
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Vazgeç',
        confirmButtonText: 'Evet, Geri Çek'
    }).then((result) => {
        if (result.value) {
            $.ajax({
                type: "post",
                url: "/views/modules/basvurularim/post.php",
                headers: {"fonksiyon":"unsubmitApplication"},
                data: {
                    'applicationId' : applicationId,
                },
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