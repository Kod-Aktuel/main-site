<?php
include 'config.php';
include 'function.php';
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
        $query = $db->prepare('select * from allEmail');
        $query->execute();

        $query3 = $db->prepare('select * from allUniversitya where uniScanStatus in (1,3)');
        $query3->execute();
    ?>
    <div class="container" style="padding-top: 30px">
        <h5><b>Toplam Taranan Üniversite Sayısı : </b><?= $query3->rowCount(); ?></h5>
        <h5><b>Toplam E-Posta Sayısı : </b><?= $query->rowCount(); ?></h5>
        <table class="table table-bordered table-hover">
            <thead>
            <tr>
                <td>ID</td>
                <td>Üniversite</td>
                <td>Alınan E-Posta Sayısı</td>
                <td>Kaynak</td>
            </tr>
            </thead>
            <tbody>
            <?php
            $query2 = $db->prepare('SELECT au.id, uniName, COUNT(ae.id) as sayi, uniScanStatus FROM `allEmail` ae
                                                right join allUniversitya au on au.id = ae.uniId
                                                group by au.uniName');
            $query2->execute();

            foreach ($query2 as $row2):
                ?>
                <tr>
                    <td><?= $row2['id'] ?></td>
                    <td><?= $row2['uniName'] ?></td>
                    <td><?= $row2['sayi'] ?></td>
                    <td><?= $row2['uniScanStatus'] == 1 ? 'AVESİS' : ($row2['uniScanStatus'] == 3 ? 'YÖKSİS' : '---') ?></td>
                </tr>
            <?php
            endforeach;
            ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>