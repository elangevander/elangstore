<div class="container">
  <div class="row justify-content-md-center">
    <div class="col col-lg-12">
      <div class="text-center">
        <h1>
          <marquee>WishList!</marquee>
        </h1>
      </div>
      <form action="index.php?r=konsumen/cari-wishlist" method="POST">
        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->getCsrfToken() ?>" />
        <div class="input-group">
          <input type="text" class="form-control" name="keywishlist" placeholder="Search ...">
          <button class="btn-success" type="submit" name="wishlist">Find!</button>
        </div>
      </form>
      <br>
      <div class="row gridListBarang">
        <?php

        use app\models\Wishlist;
        use app\models\Barang;
        use yii\helpers\Html;

        $cookies = Yii::$app->request->cookies["idUser"];
        $idUser = $cookies->value;

        if (is_null($listWishList) == true) {
          echo "
                        <div class='text-center'>
                            <h1>
                                Anda Belum Mempunyai WishList!
                            </h1>
                        </div>
                    ";
        } else {
          foreach ($listWishList as $itemWish) {
            $idBarang = $itemWish['idBarang'];

            $BarangWish = Barang::find()->where(['ID' => $idBarang])->all();
            foreach ($BarangWish as $Wish) {
              $strImage = "images/products/" . $Wish['image_name'];
              $strNamaBarang = $Wish['nama'];
              $strMerk = $Wish['idmerk'];
              $strKategori = $Wish['idKategori'];
              $strProdusen = "nama produsen";
              $strHarga = "123";
              $intID = $Wish['ID'];
            }
            echo "
                      <div class='col-md-4 gridItemBarang'>
                        <div class='card mb-4 product-wap rounded-0'>
                          <div class='card rounded-0'>
                            <img class='card-img rounded-0 img-fluid' src='$strImage'>
                            <div class='card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center'>
                              <ul class='list-unstyled'>
                                <li>
                                  <a
                                    class='btn btn-success text-white' 
                                    onclick='event.preventDefault; Wishlist_Check({$intID});'>
                                    <i class='fas fa-heart'></i>
                                  </a>
                                </li>
                                <li><a class='btn btn-success text-white mt-2' href='shop-single.html'><i class='far fa-eye'></i></a></li>
                                <li><a class='btn btn-success text-white mt-2' href='shop-single.html'><i class='fas fa-cart-plus'></i></a></li>
                              </ul>
                            </div>
                          </div>
                          <div class='card-body'>
                            <a href='shop-single.html' class='h3 text-decoration-none'>$strNamaBarang</a>
                            <ul class='w-100 list-unstyled d-flex justify-content-between mb-0'>
                              <li>M/L/X/XL</li>
                              <li class='pt-2'>
                                <span class='product-color-dot color-dot-red float-left rounded-circle ml-1'></span>
                                <span class='product-color-dot color-dot-blue float-left rounded-circle ml-1'></span>
                                <span class='product-color-dot color-dot-black float-left rounded-circle ml-1'></span>
                                <span class='product-color-dot color-dot-light float-left rounded-circle ml-1'></span>
                                <span class='product-color-dot color-dot-green float-left rounded-circle ml-1'></span>
                              </li>
                            </ul>
                            <ul class='list-unstyled d-flex justify-content-center mb-1'>
                              <li>
                                <i class='text-warning fa fa-star'></i>
                                <i class='text-warning fa fa-star'></i>
                                <i class='text-warning fa fa-star'></i>
                                <i class='text-muted fa fa-star'></i>
                                <i class='text-muted fa fa-star'></i>
                              </li>
                            </ul>
                            <p class='text-center mb-0'>$strHarga</p>
                          </div>
                        </div>
                      </div>
                    ";
          }
        }
        ?>
      </div>
      <div class="dialog-confirm" title="Delete this items?">
        <p>
          <span class="ui-icon ui-icon-alert" style="float:left; margin:12px 12px 20px 0;"></span>
            These items will be permanently deleted and cannot be recovered. Are you sure?
        </p>
      </div>
      </div>
    </div>
  </div>
</div>
<script src="js/konsumen.js"></script>

<script>
  $(".dialog-confirm").hide();
</script>
