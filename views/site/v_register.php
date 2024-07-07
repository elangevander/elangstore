<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>jQuery UI Dialog - Default functionality</title>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <link rel="stylesheet" href="/web/assets/css/index.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <script>
        $(function() {
            $("#dialog-register").hide();
            $("#register").button().on("click", function() {
                $("#dialog-register").dialog({
                    height: 500,
                    width: 400,
                }).show();
                $("#dialog-login").dialog('close');
            })
        });
    </script>
</head>

<body>
    <div class="container">
        <div class="row justify-content-md-center">
            <div class="col col-lg-12">
                <div id="dialog-register" title="Register Page">
                    <form action="index.php?r=site/register-submit" method="POST">
                        <?php
                        use yii\helpers\Html;
                        echo Html::hiddenInput(
                            "_csrf",
                            Yii::$app->request->getCsrfToken()
                        );
                        ?>
                        <div class="mb-3">
                            <label class="form-label" for="">Username</label>
                            <input class="form-control" type="text" name="username" placeholder="Masukan Username">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="">Password</label>
                            <input id="passwordRegister" class="form-control" type="password" name="password" placeholder="Masukan Password">
                            <input type="checkbox" onclick="ShowPassword('passwordRegister')"> Show Password
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="">Nama</label>
                            <input class="form-control" type="text" name="name" placeholder="Masukan Nama Lengkap">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="">Email</label>
                            <input class="form-control" type="text" name="email" placeholder="Masukan Email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="">Alamat</label>
                            <input class="form-control" type="text" name="alamat" placeholder="Masukan Alamat">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="">Tipe User: </label>
                            <select name="tipeUser">
                                <option value="1">Pembeli</option>
                                <option value="2">Penjual</option>
                            </select>
                        </div>
                        <button class="btn-success" type="submit" name="login">Register</button>
                        <a href="#" id="login-btn">Login</a>
                    </form>
                </div>
            </div>
        </div>
    </div>



</body>
    <script src="js/form.js"></script>
</html>