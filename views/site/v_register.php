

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

<script src="js/form.js"></script>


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