<h2>E-Posta Doğrulama</h2>
<p style="text-align: justify">E-Posta doğrulama hizmeti, sadece girdiğiniz e-posta adresinin format olarak doğru olup olmamasına bakmaz aynı zamanda gerçek bir e-posta hesabı olup olmadığını da kontrol eder.</p>
<div class="container padding-20">
    <form method="post">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">E-Posta Adresi</label>
            <input type="text" class="form-control">
            <small id="emailHelp" class="form-text text-muted">Kontrol edilen e-posta adresleri <b><u>kesinlikle kaydedilmemektedir.</u></b> </small>
        </div>
        <button type="submit" class="btn btn-primary">Kontrol Et</button>
    </form>
</div>

<?php

// Include library file
//require_once 'VerifyEmail.class.php';
/*
require_once 'classes/verifyEmail.php';
$mail = new verifyEmail();

$email = 'my.taskesenligil@atauni.edu.tr';

var_dump($mail->check($email));
var_dump($mail->isValid($email));
*/

require_once 'classes/verifyEmail.php';
// Initialize library class
$mail = new verifyEmail();

// Set the timeout value on stream
$mail->setStreamTimeoutWait(20);

// Set debug output mode
$mail->Debug= TRUE;
$mail->Debugoutput= 'html';

// Set email address for SMTP request
$mail->setEmailFrom('info@kodaktuel.com');

// Email to check
$email = 'm.y.taskesenligil@gmail.com';

// Check if email is valid and exist
if($mail->check($email)){
    echo 'Email &lt;'.$email.'&gt; is exist!';
}elseif(verifyEmail::validate($email)){
    echo 'Email &lt;'.$email.'&gt; is valid, but not exist!';
}else{
    echo 'Email &lt;'.$email.'&gt; is not valid and not exist!';
}

?>