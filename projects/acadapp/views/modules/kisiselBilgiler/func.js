$('#frmContactInfos').on('submit',function (e){
    e.preventDefault();

    $.ajax({
        type: "post",
        url: "/views/modules/kisiselBilgiler/post.php",
        headers: {"fonksiyon":"updatePersonalInfos"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            // $('#mdlAddArticleAuthor').modal('toggle');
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