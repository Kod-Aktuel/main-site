
function openMdlAcademicTitle(departmentAreaId){
    $('#mdlAcademicTitle input[name=daId]').val(departmentAreaId);
    $('#mdlAcademicTitle').modal('toggle');
}

$('#frmAcademicTitle').on('submit',function (e){
    e.preventDefault();

    window.location = window.location.origin + '/basvuru/' + $('#mdlAcademicTitle select[name=atId]').val() + '/' + $('#mdlAcademicTitle input[name=daId]').val();
});

function deleteApplicationForm(uafId, daName, atName, uafCreateDate){
    swal({
        title: "Başvuru formunu silmek üzeresiniz!",
        text: daName + ' alanında ' + atName + ' kadro tipi için ' + uafCreateDate + ' tarihinde oluşturduğunuz başvuru formunu silmek istediğinize emin misiniz?',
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
                url: "/views/modules/akademikBasvuru/post.php",
                headers: {"fonksiyon":"deleteApplicationForm"},
                data: {
                    'uafId' : uafId,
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