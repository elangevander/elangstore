

<script>
    $(function() {
        $("#dialog-login").hide();
        $("#login").button().on("click", function() {
            $("#dialog-login").dialog();
        })
        $("#login-btn").button().on("click", function() {
            $("#dialog-login").dialog('open');
            $("#dialog-register").dialog('close');
        })
    });
</script>

<div id="dialog-login" title="Login Page">
    <form action="index.php?r=site/login-submit" method="POST">
        <?php
        use yii\helpers\Html;
        echo Html::hiddenInput(
            "_csrf",
            Yii::$app->request->getCsrfToken()
        );
        if (is_null($IsLoginValid) == false) {
            if ($IsLoginValid == true) {
                echo "Login is Valid";
            } else {
                echo "Login is not Valid";
            }
        }
        ?>
        <div class="mb-3">
            <label class="form-label" for="">Username</label>
            <input class="form-control" type="text" name="username" placeholder="Masukan Username">
        </div>
        <div class="mb-3">
            <label class="form-label" for="">Password</label>
            <input id="passwordLogin" class="form-control" type="password" name="password" placeholder="Masukan Password">
            <input type="checkbox" onclick="ShowPassword('passwordLogin');"> Show Password
        </div>
        <button class="btn-success" type="submit" name="login">Masuk</button>
        <a href="#" id="register">Create An Account</a>
    </form>
</div>