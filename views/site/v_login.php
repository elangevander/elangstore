<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>jQuery UI Dialog - Default functionality</title>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <script>
        $(function() {
            $("#dialog-login").hide();
            $("#login").button().on("click", function(){
            $("#dialog-login").dialog();
        })
            $("#login-btn").button().on("click", function(){
            $("#dialog-login").dialog('open');
            $("#dialog-register").dialog('close');
        })
        });
    </script>
</head>

<body>

    <div id="dialog-login" title="Login Page">
    <form action="index.php?r=site/login-submit" method="POST">
        <?php
            use yii\helpers\Html;

            echo Html::hiddenInput(
                "_csrf",
                Yii::$app->request->getCsrfToken()
            );

            if(is_null($IsLoginValid) == false){
                if ($IsLoginValid == true){
                    echo "Login is Valid";
                }
                else{
                    echo "Login is not Valid";
                }
            }

        ?>
        <p>Username
        <input type="text" placeholder="username" name="username">
        <p>Password: 
        <input type="password" placeholder="password" name="password">
        <br>
        <br>
        <button type="submit" name="login">Masuk</button>
        <a href="#" id="register">Create An Account</a>
    </form>
    </div>




</body>

</html>