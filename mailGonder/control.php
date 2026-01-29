<?php
include 'functions.php';
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=koda_mailler;charset=utf8", 'koda_admin', 's2ms10ik!');
} catch ( PDOException $e ){
    echo $e->getMessage();
}

$query = $db->prepare('select * from allEmail');
$query->execute();

$query2 = $db->prepare('select * from allEmail where emailSendStatus = 1');
$query2->execute();

$query3 = $db->prepare('select * from allEmail where emailSendStatus = 2');
$query3->execute();

$query4 = $db->prepare('select * from allEmail where emailUnsubscribe = 1');
$query4->execute();
?>
<div class="container" style="padding-top: 30px">
    <h5><b>Toplam E-Posta Sayısı : </b><?= $query->rowCount(); ?></h5>
    <h5><b>Toplam Gönderilen E-Posta Sayısı : </b><?= $query2->rowCount(); ?></h5>
    <h5><b>Toplam Gönderilemeyen E-Posta Sayısı : </b><?= $query3->rowCount(); ?></h5>
    <h5><b>Toplam Abonelikten Çıkanlar : </b><?= $query4->rowCount(); ?></h5>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>