
$('#frmSearchAuthorFromYoksis').on('submit',function (e){
    e.preventDefault();

    $.ajax({
        type: "post",
        url: "/views/modules/kriterKomisyonuOlusturma/post.php",
        headers: {"fonksiyon":"searchAuthorFromYoksis"},
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        processData: false,
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            $("#indicatorLoader").css("display","none");
            $('.searchResult table tbody').html(resp.data);
            $('.searchResult').css('display','block');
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

function addUserToCriteriCommission(title, nameSurname, department, mail, elem){
    var facultyId = $('select[name=slcDepartment]').val();
    if(facultyId == ''){
        swal(
            'Dikkat',
            'Lütfen birim seçimi yapınız!',
            'warning'
        )
        return;
    }

    var comissionerType = $(elem).closest("tr").find('#commissionerType').val();
    if(comissionerType == ''){
        swal(
            'Dikkat',
            'Lütfen ilgili akademisyenin üyelik tipini seçiniz',
            'warning'
        )
        return;
    }

    $.ajax({
        type: "post",
        url: "/views/modules/kriterKomisyonuOlusturma/post.php",
        headers: {"fonksiyon":"addUserToCriteriCommission"},
        data: {
            'title' : title,
            'nameSurname' : nameSurname,
            'department' : department,
            'mail' : mail,
            'facultyId' : facultyId,
            'comissionerType' : comissionerType,
        },
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == 'success'){
                $("#indicatorLoader").css("display","none");
                $('.facultyCriteriaComissioner table tbody').append(resp.data);
                $('.facultyCriteriaComissioner').css('display','block');
            }else{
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

$('select[name=slcDepartment]').change(function (){
    $.ajax({
        type: "post",
        url: "/views/modules/kriterKomisyonuOlusturma/post.php",
        headers: {"fonksiyon":"getFacultyCriteriCommissioner"},
        data: {
            'facultyId' : $(this).val(),
        },
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == 'success'){
                $("#indicatorLoader").css("display","none");
                if(resp.data != ''){
                    $('.facultyCriteriaComissioner table tbody').html('');
                    $('.facultyCriteriaComissioner table tbody').append(resp.data);
                    $('.facultyCriteriaComissioner').css('display','block');
                }else{
                    $('.facultyCriteriaComissioner table tbody').html('');
                    $('.facultyCriteriaComissioner').css('display','none');
                }
            }else{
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