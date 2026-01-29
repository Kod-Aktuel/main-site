
$('#frmLogin').on('submit',function(e){
    e.preventDefault();

    $.ajax({
        type: "post",
        url: "/login/post.php",
        headers: {"fonksiyon":"login"},
        data: $(this).serialize(),
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            console.log(resp);
            if(resp.type == "success"){
                $("#indicatorLoader").css("display","none");
                window.location = window.location.href;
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
});

$('#frmRegister').on('submit',function(e){
    e.preventDefault();

    $.ajax({
        type: "post",
        url: "/login/post.php",
        headers: {"fonksiyon":"register"},
        data: $(this).serialize(),
        dataType: "json",
        beforeSend: function(){
            $('#mdlRegister').modal('toggle');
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
                    $('#mdlRegister').modal('toggle');
                });
            }
        },
        error: function(xhr, ajaxOptions, thrownError){
            $('#mdlRegister').modal('toggle');
            $("#indicatorLoader").css("display","none");
            console.log(xhr.status);
            console.log(thrownError);
        },
        complete: function(){
            $("#indicatorLoader").css("display","none");
        }
    });
});