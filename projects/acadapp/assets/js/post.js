function kaydet(formId,url,swalAciklama) {
    swal({
        title: "Dikkat",
        text: swalAciklama,
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-success",
        cancelButtonText: 'Vazgeç',
        confirmButtonText: 'Evet',
    }, function (isConfirm) {
        if (isConfirm) {
            $("#indicatorLoader").css("display","block");
            $.ajax({
                url: window.location.origin+'/'+url,
                type: "POST",
                data: $('#'+formId).serialize(),
                dataType: "json",
                success: function(resp){
                    if(resp.tip == 'success'){
                        $("#indicatorLoader").css("display","none");
                        swal(
                            resp.baslik,
                            resp.mesaj,
                            resp.tip
                        )
                        window.location.reload('true');
                    }
                    else{
                        $("#indicatorLoader").css("display","none");
                        swal(
                            resp.baslik,
                            resp.mesaj,
                            resp.tip
                        )
                    }
                },
                error: function(resp){
                    $("#indicatorLoader").css("display","none");
                }
            });
        }
    });
}

function sil(url,swalAciklama,dbKayitId) {
    swal({
        title: "Dikkat",
        text: swalAciklama,
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-success",
        cancelButtonText: 'Vazgeç',
        confirmButtonText: 'Evet',
    }, function (isConfirm) {
        if (isConfirm) {
            $("#indicatorLoader").css("display","block");
            $.ajax({
                url: window.location.origin+'/'+url,
                type: "POST",
                data: {'id':dbKayitId,'_token':$('input[name=_token]').val()},
                dataType: "json",
                success: function(resp){
                    if(resp.tip == 'success'){
                        swal(
                            resp.baslik,
                            resp.mesaj,
                            resp.tip
                        )
                        window.location.reload('true');
                        $("#indicatorLoader").css("display","none");
                    }
                    else{
                        $("#indicatorLoader").css("display","none");
                        $.each(resp,function(key,value){
                            swal(
                                'Hata',
                                value[0],
                                'warning'
                            )
                            return;
                        })
                    }
                },
                error: function(resp){
                    $("#indicatorLoader").css("display","block");
                }
            });
        }
    });
}

function durumGuncelle(url,swalAciklama,dbKayitId,urlAfterSuccess = null) {
    swal({
        title: "Dikkat",
        text: swalAciklama,
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-success",
        cancelButtonText: 'Vazgeç',
        confirmButtonText: 'Evet',
    }, function (isConfirm) {
        if (isConfirm) {
            $("#indicatorLoader").css("display","block");
            $.ajax({
                url: window.location.origin+'/'+url,
                type: "POST",
                data: {'id':dbKayitId, '_token':$('input[name=_token]').val()},
                dataType: "json",
                success: function(resp){
                    if(resp.tip == 'success'){
                        $("#indicatorLoader").css("display","none");
                        swal(
                            resp.baslik,
                            resp.mesaj,
                            resp.tip
                        )
                        if(urlAfterSuccess)
                            window.location = window.location.origin+'/'+urlAfterSuccess;
                        else
                            window.location.reload('true');
                    }
                    else{
                        $.each(resp,function(key,value){
                            swal(
                                'Hata',
                                value[0],
                                'warning'
                            )
                            return;
                        })
                        $("#indicatorLoader").css("display","none");
                    }

                },
                error: function(resp){
                    $("#indicatorLoader").css("display","block");
                }
            });
        }
    });
}

function getir(modalId,formId,url,kolonlar,dbKayitId,ozelFonk = null) {
    $("#indicatorLoader").css("display","block");
    $.ajax({
        url: window.location.origin+'/'+url,
        type: "POST",
        data: {'id':dbKayitId,'_token':$('input[name=_token]').val()},
        dataType: "json",
        success: function(resp){
            $.each(resp,function (key,value){
                $('#'+key).val(value);
            });

            if(resp.getir_envanter_detay){
                getir_envanter_detay(resp.getir_envanter_detay);
            }

            $('#'+modalId).modal('toggle');
            $("#indicatorLoader").css("display","none");
        },
        error: function(resp){
            $("#indicatorLoader").css("display","none");
            swal(
                resp.baslik,
                resp.mesaj,
                resp.tip
            )
        }
    });
}

function detayGetir(modalId,tableId,url,dbKayitId) {
    $("#indicatorLoader").css("display","block");
    $.ajax({
        url: window.location.origin+'/'+url,
        type: "POST",
        data: {'id':dbKayitId,'_token':$('input[name=_token]').val()},
        dataType: "json",
        success: function(resp){
            $("#indicatorLoader").css("display","none");
            $('#'+tableId).html(resp.data);
            $('#'+modalId).modal('toggle');
        },
        error: function(resp){
            $("#indicatorLoader").css("display","none");
            swal(
                resp.baslik,
                resp.mesaj,
                resp.tip
            )
        }
    });
}

