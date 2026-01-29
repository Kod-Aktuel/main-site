
function updateUserYOKId(userYokId, title, nameSurname, department, field){
    $('#mdlUpdateUserYokId').modal('toggle');
    swal({
        title: "YÖKSİS Eşitlemesi Yapılmak Üzere!",
        text: 'Aşağıdaki bilgilerin size ait olduğunu onaylıyor musunuz? '+title+' - '+nameSurname+' - '+department+' - '+field,
        type: "warning",
        showCancelButton: true,
        closeOnClickOutside: false,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Vazgeç',
        confirmButtonText: 'Evet, Onaylıyorum'
    }).then((result) => {
        if (result.value) {
            $.ajax({
                type: "post",
                url: "/views/modules/anaSayfa/post.php",
                headers: {"fonksiyon":"updateUserYOKId"},
                data: {'userYokId':userYokId},
                dataType: "json",
                beforeSend: function(){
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
                            $('#mdlUpdateUserYokId').modal('toggle');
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