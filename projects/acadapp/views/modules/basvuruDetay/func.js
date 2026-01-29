
function deleteApplicationItemFromApplication(applicationItemId, uafUserId){
    swal({
        title: "Kriteri silmek üzeresiniz!",
        text: 'Seçtiğiniz kriteri başvurunuzdan silmek istediğinize emin misiniz?',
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

function submitApplication(applicationId){
    var applicationScore = parseInt($('span.totalScore b').html());
    if(applicationScore < 100)
        var warningMessage = 'Toplam başvuru puanınız atama için gerekli minimum puanın altındadır. Yinede devam etmek istiyor musunuz?';
    else
        var warningMessage = 'Başvurunuz tamamlanarak kriter komisyonuna sunulacaktır. Devam etmek istiyor musunuz?';

    swal({
        title: "Başvurunuzu tamamlamak üzeresiniz!",
        text: warningMessage,
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Vazgeç',
        confirmButtonText: 'Evet, Devam et'
    }).then((result) => {
        if (result.value) {
            $.ajax({
                type: "post",
                url: "/views/modules/basvuruDetay/post.php",
                headers: {"fonksiyon":"submitApplication"},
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
                            window.location = window.origin+'/basvurularim';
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