
function getCriteriaCommissionerReports(userApplicationId){
    $.ajax({
        type: "post",
        url: "/views/modules/hakemHeyeti/post.php",
        headers: {"fonksiyon":"getCriteriaCommissionerReports"},
        data: {'userApplicationId':userApplicationId},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                $('#mdlCriteriaCommissionerReports table tbody').html(resp.data);
                $('#mdlCriteriaCommissionerReports').modal('toggle');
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

function finalizeApplication(userApplicationId, finalizeType, userName){
    /*
    * Bu fonksiyona gelen parametreleri şifreli bir şekilde aldığımız için öncelikle post dosyasına gönderip
    * deşifreliyoruz. Böyle uyarı mesajımızda hem başvuru sahibinin adını hem de sonuçlandırma tipini (onaylandı veya
    * reddedildi) göstebiliyoruz.
    */
    var finalizeTypeDecrypted = '';
    var userNameDecrypted = '';
    $.ajax({
        type: "post",
        url: "/views/modules/hakemHeyeti/post.php",
        headers: {"fonksiyon":"decryptData"},
        data: {'finalizeType':finalizeType,'userName':userName},
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            console.log(resp);
            finalizeTypeDecrypted = resp.finalizeTypeDecrypted;
            userNameDecrypted = resp.userNameDecrypted;
        },
        error: function(xhr, ajaxOptions, thrownError){
            $("#indicatorLoader").css("display","none");
            console.log(xhr.status);
            console.log(thrownError);
        },
        complete: function (){
            $("#indicatorLoader").css("display","none");

            if(finalizeTypeDecrypted == 'Onayla'){
                var title = 'Başvuruyu onaylamak üzeresiniz';
                var text = userNameDecrypted + ' adlı kullanıcının başvurusunu onaylamak istediğinize emin misiniz?';
                var buttonText = 'Evet, Onayla';
            }else{
                var title = 'Başvuruyu reddetmek üzeresiniz';
                var text = userNameDecrypted + ' adlı kullanıcının başvurusunu reddetmek istediğinize emin misiniz?';
                var buttonText = 'Evet, Reddet';
            }

            swal({
                title: title,
                text: text,
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Vazgeç',
                confirmButtonText: buttonText
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        type: "post",
                        url: "/views/modules/hakemHeyeti/post.php",
                        headers: {"fonksiyon":"finalizeApplication"},
                        data: {'userApplicationId':userApplicationId,'finalizeType':finalizeType},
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
    });
}