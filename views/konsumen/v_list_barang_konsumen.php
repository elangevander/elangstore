<link rel="apple-touch-icon" href="assets/img/apple-icon.png">
<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/templatemo.css">
<link rel="stylesheet" href="assets/css/custom.css">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
<link rel="stylesheet" href="assets/css/fontawesome.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.css" />

<!-- Header -->
<!-- Close Header -->
<div class="container">
    <div class="row justify-content-md-center">
        <div class="col col-lg-12">

            <div class="row gridListBarang">
                <?php

                use app\models\Wishlist;

                $cookies = Yii::$app->request->cookies["idUser"];
                $idUser = $cookies->value;

                foreach ($listBarang as $itemresult) {

                    $strImage = "images/products/" . $itemresult['image_name'];
                    $strNamaBarang = $itemresult['nama'];
                    $strMerk = $itemresult['idmerk'];
                    $strKategori = $itemresult['idKategori'];
                    $strProdusen = "nama produsen";
                    $strHarga = "123";
                    $intID = $itemresult['ID'];

                    $wishlist = Wishlist::find()->where(['idPelanggan' => $idUser, 'idBarang' => $intID])->one();

                    if (is_null($wishlist) == true) {
                        $iconClass = "far";
                    } else {
                        $iconClass = "fas";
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
                                href='#' 
                                onclick='event.preventDefault; Konsumen_WishList({$itemresult['ID']}, event);'
                              >
                                <i class='{$iconClass} fa-heart'></i>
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


                ?>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/jquery-1.11.0.min.js"></script>
<script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/templatemo.js"></script>oke
<script src="assets/js/custom.js"></script>
<script src="assets/js/jquery.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://code.jquery.com/ui/1.13.3/jquery-ui.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
<script src="js/konsumen.js"></script>