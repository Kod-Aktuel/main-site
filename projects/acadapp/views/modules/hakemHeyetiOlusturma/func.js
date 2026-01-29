
$('#frmSearchAuthorFromYoksis').on('submit',function (e){
    e.preventDefault();

    $.ajax({
        type: "post",
        url: "/views/modules/hakemHeyetiOlusturma/post.php",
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

function addUserToRefereeCommittee(title, nameSurname, department, mail){
    var staffId = $('select[name=slcStaffs]').val();
    if(staffId == ''){
        swal(
            'Dikkat',
            'Lütfen ilan seçimi yapınız!',
            'warning'
        )
        return;
    }

    $.ajax({
        type: "post",
        url: "/views/modules/hakemHeyetiOlusturma/post.php",
        headers: {"fonksiyon":"addUserToRefereeCommittee"},
        data: {
            'title' : title,
            'nameSurname' : nameSurname,
            'department' : department,
            'mail' : mail,
            'staffId' : staffId,
        },
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == 'success'){
                $("#indicatorLoader").css("display","none");
                $('.staffRefereeCommittee table tbody').append(resp.data);
                $('.staffRefereeCommittee').css('display','block');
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

$('select[name=slcStaffs]').change(function (){
    $.ajax({
        type: "post",
        url: "/views/modules/hakemHeyetiOlusturma/post.php",
        headers: {"fonksiyon":"getStaffRefereeCommitteer"},
        data: {
            'staffId' : $(this).val(),
        },
        dataType: "json",
        beforeSend: function(){
            $("#indicatorLoader").css("display","block");
        },
        success: function(resp){
            if(resp.type == 'success'){
                $("#indicatorLoader").css("display","none");
                if(resp.data != ''){
                    $('.staffRefereeCommittee table tbody').append(resp.data);
                    $('.staffRefereeCommittee').css('display','block');
                }else{
                    $('.staffRefereeCommittee table tbody').html('');
                    $('.staffRefereeCommittee').css('display','none');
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