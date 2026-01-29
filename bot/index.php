<?php

include 'config.php';
include 'function.php';

$uniName = 'KTÜ';
$uniUrl = 'https://www.hacettepe.edu.tr';
$shortUrl = '.hacettepe.edu.tr';

//echo urlControl('https://www.facebook.com/bayburtedutr');
//$data = run($uniUrl, $uniName, $shortUrl, 1);
//var_dump($uniAllLinks);
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>

<div class="" style="margin-top: 20px">
    <div class="row">
        <div class="col-lg-3" style="border:1px solid #ddd; padding: 20px 50px; margin-bottom: 50px">
            <form id="uniInfo" method="post" >
                <div class="row">
                    <div class="form-group col-md-12">
                        <label for="">Üniversite Adı</label>
                        <input type="text" class="form-control" placeholder="" name="uniName">
                    </div>
                    <div class="form-group col-md-12">
                        <label for="">Üniversite Link</label>
                        <input type="text" class="form-control" placeholder="" name="uniUrl">
                    </div>
                    <div class="form-group col-md-12z">
                        <label for="">Kısa Link</label>
                        <input type="text" class="form-control" placeholder="" name="shortUrl">
                    </div>

                    <button class="btn btn-dark" id="frmButton" type="submit" style="margin-top: 20px">Tara</button>
                </div>
            </form>
        </div>
        <div class="col-lg-9" style="border:1px solid #ddd; padding: 20px 50px; margin-bottom: 50px">
            <h5 id="uniName">Üniversite : <span></span></h5>
            <h5 id="status">Durum : <span></span></h5>
            <h5 id="firstPageLinkCount">İlk Sayfa Link Sayısı : <span></span></h5>
            <h5 id="totalLinkCount">Toplam Link Sayısı : <span></span></h5>
            <table id="links" class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>#</th>
                    <th>URL</th>
                    <th>Taranma Durumu</th>
                </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>


    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
<script>
    /**/
    $('#uniInfo').on('submit',function (e){
        e.preventDefault();
        $.ajax({
            url: "post.php",
            headers: {"fonksiyon":"getWebsiteLinks"},
            type: "POST",
            dataType: "json",
            data: $(this).serialize(),
            beforeSend: function (){
                $('#frmButton').attr('disabled',true).html('Taranıyor...');
                $('#uniName span').html($('input[name=uniName]').val());
                $('#status span').html('Veri hazırlanıyor...');
                $('#links tbody').html('');
            },
            success: function(result){
                if(result.type == 'success'){
                    $('#status span').html('Tamamlandı').css('color','green');
                    $.each(result.data, function (key,value){
                        $('#links tbody').append('<tr><td>'+(key+1)+'</td><td>'+value+'</td><td><span style="color:orange">Bekliyor</span></td></tr>');
                    })
                    $('#firstPageLinkCount span').html(result.data.length);
                    $('#totalLinkCount span').html(result.data.length);

                    /*
                    $.each($('#links tr'),function (key, value){
                        if($(this).find('td:eq(2)').find('span').html() == 'Bekliyor')
                            await getLinkFromOtherPage($(this).find('td:eq(1)').html(), key);
                    })
                    */
                }else{
                    $('#status span').html('Başarısız oldu').css('color','red');
                }
            },
            error: function(){
                console.log('ÖLÜMCÜL HATA');
            },
            complete: function() {
                $('#frmButton').attr('disabled',false).html('Tara');
                getLinkFromOtherPage(1);
            },
        });
    });

    function getLinkFromOtherPage(id){
        console.log('ikinci fonksiyon çalıştı - id:'+id);
        var url = $('#links').find('tr:eq('+id+')').find('td:eq(1)').html();
        var span = $('#links').find('tr:eq('+id+')').find('td:eq(2)').find('span');
        var scannedLinkCount = parseInt($('#totalLinkCount span').html());

        $.ajax({
            url: "post.php",
            headers: {"fonksiyon":"getLinkFromOtherPage"},
            type: "POST",
            dataType: "json",
            data: {
                'url' : url,
                'uniName' : $('input[name=uniName]').val(),
                'shortUrl' : $('input[name=shortUrl]').val(),
            },
            beforeSend: function (){
                span.html('Taranıyor...').css('color','black');
            },
            success: function(result){
                if(result.type == 'success'){
                    $.each(result.data, function (key,value){
                        $('#links tbody').append('<tr><td>'+id+'.'+(key+1)+'</td><td>'+value+'</td><td><span style="color:orange">Bekliyor</span></td></tr>');
                    })
                    $('#totalLinkCount span').html(scannedLinkCount + result.data.length);

                }else{
                    $('#status span').html('Başarısız oldu').css('color','red');
                }
            },
            error: function(){
                console.log('ÖLÜMCÜL HATA 2 - id:'+id);
            },
            complete: function() {
                span.html('Tarandı').css('color','green');

                if($('#links').find('tr:eq('+parseInt(id+1)+')').length){
                    getLinkFromOtherPage(parseInt(id+1));
                }else{
                    console.log('---------- TÜM TARAMA TAMAMLANDI ----------')
                }
            },
        });
    }
</script>
</body>
</html>
