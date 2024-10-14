<div class="container">
    <div class="row justify-content-md-center">
        <div class="col col-lg-12">
        <input type="hidden" name="_csrf" value="<?=Yii::$app->request->getCsrfToken()?>" />
          <div class="row gridListBarang">
            <?php
              foreach ($listResult as $itemresult) {

                $strImage = "images/products/" . $itemresult['image_name'];
                $strNamaBarang = $itemresult['nama_barang'];
                $strMerk = $itemresult['nama_merk'];
                $strKategori = $itemresult['nama_kategori'];
                $strProdusen = "nama produsen";
                $strHarga = "123";
                // $intID = $itemresult['ID'];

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
                              onclick='event.preventDefault; Konsumen_WishList({$itemresult['ID']});'>
                              <i class='far fa-heart'></i>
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


          <table id="listBarang" class="cell-border hover compact row-border stripe order-column">
            <thead>
              <th>Kategori</th>
              <th>Merk</th>
              <th>Nama</th>
              <th>Deskripsi</th>
            </thead>
            <tbody>
              <?php
                foreach ($listResult as $itemresult) {
                    $strKategori = $itemresult['nama_kategori'];
                    $strMerk = $itemresult['nama_merk'];
                    $strNama = $itemresult['nama_barang'];
                    $strDeskripsi = $itemresult['deskripsi'];
                echo "
                    <tr>
                        <td>$strKategori</td>
                        <td>$strMerk</td>
                        <td>$strNama</td>
                        <td>$strDeskripsi</td>
                    </tr>
                ";
                }
              ?>
            </tbody>
          </table>

        </div>
    </div>
</div>

<div class="template" style="display: none;">

  <div class="col-md-4 gridItemBarang">
    <div class="card mb-4 product-wap rounded-0">
        <div class="card rounded-0">
            <img class="card-img rounded-0 img-fluid" src="assets/img/shop_01.jpg">
            <div class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                <ul class="list-unstyled">
                    <li><a class="btn btn-success text-white" href="shop-single.html"><i class="far fa-heart"></i></a></li>
                    <li><a class="btn btn-success text-white mt-2" href="shop-single.html"><i class="far fa-eye"></i></a></li>
                    <li><a class="btn btn-success text-white mt-2" href="shop-single.html"><i class="fas fa-cart-plus"></i></a></li>
                </ul>
            </div>
        </div>
        <div class="card-body">
            <a href="shop-single.html" class="h3 text-decoration-none">Oupidatat non</a>
            <ul class="w-100 list-unstyled d-flex justify-content-between mb-0">
                <li>M/L/X/XL</li>
                <li class="pt-2">
                    <span class="product-color-dot color-dot-red float-left rounded-circle ml-1"></span>
                    <span class="product-color-dot color-dot-blue float-left rounded-circle ml-1"></span>
                    <span class="product-color-dot color-dot-black float-left rounded-circle ml-1"></span>
                    <span class="product-color-dot color-dot-light float-left rounded-circle ml-1"></span>
                    <span class="product-color-dot color-dot-green float-left rounded-circle ml-1"></span>
                </li>
            </ul>
            <ul class="list-unstyled d-flex justify-content-center mb-1">
                <li>
                    <i class="text-warning fa fa-star"></i>
                    <i class="text-warning fa fa-star"></i>
                    <i class="text-warning fa fa-star"></i>
                    <i class="text-muted fa fa-star"></i>
                    <i class="text-muted fa fa-star"></i>
                </li>
            </ul>
            <p class="text-center mb-0">$250.00</p>
        </div>
    </div>
  </div>

</div>

<script>
    let table = new DataTable("#listBarang");
</script>