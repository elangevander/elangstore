<?php

namespace app\controllers;

use Yii;
use yii\db\BaseActiveRecord;
use yii\db\ActiveRecord;
use yii\helpers\Json;
use yii\web\Cookie;
use app\models\Barang;
use app\models\Kategori;
use app\models\Produsen;
use app\models\Merk;
use app\models\Wishlist;

use function PHPUnit\Framework\isNull;

class KonsumenController extends \yii\web\Controller
{
  public function actionIndex()
  {
    return $this->render('index');
  }

  public function actionCariBarang()
  {
    $strSearchKeyword = Yii::$app->request->get("keyword");
    $intidProdusen = Yii::$app->request->get("idprodusen");
    $intidMerk = Yii::$app->request->get("idmerk");
    $intidKategori = Yii::$app->request->get("idkategori");

    $hasilPencarian = Barang::Cari($strSearchKeyword, $intidProdusen, $intidMerk, $intidKategori);

    $html = $this->renderPartial(
      "vlist_caribarang",
      array(
        "listResult" => $hasilPencarian
      )
    );

    return Json::encode(
      array(
        "html" => $html,
      )
    );
  }

  public function actionCariWishlist()
  {
    $strSearchKeyword = Yii::$app->request->post("keywishlist");

    $intIdUser = Yii::$app->request->cookies["idUser"]->value;

    $hasilPencarian = Wishlist::Cari($strSearchKeyword, $intIdUser);

    $this->layout = 'layout-zay-konsumen';

    return $this->render(
      "vlist_cariwishlist",
      array(
        "listResult" => $hasilPencarian
      )
    );
  }

  private function CaraDua($idmerk)
  {
  }

  // Mengambil daftar kategori berdasarkan idmerk yang dipilih
  public function actionGetFilterKategori()
  {
    $idmerk = Yii::$app->request->get("idmerk");

    // cara 1:
    // 2 tahap. tahap 1 : ambil daftar barang; tahap 2: ambil daftar kategori

    $listKategori = $this->CaraSatu($idmerk);

    // cara 2:
    // 1 tahap. 1 sql statement untuk mengambil daftar kategori

    // $listKategori = $this->CaraDua($idmerk);

    return Json::encode(
      array(
        "listKategori" => $listKategori,
      )
    );
  }

  private function CaraSatu($idmerk)
  {
    $listBarang = Yii::$app->db->createCommand(
      "
            select
            *
            from
                barang
            where
                idmerk = :idmerk
        ",
      array(
        ":idmerk" => $idmerk
      )
    )
      ->queryAll();

    $hasil = array();
    foreach ($listBarang as $itemBarang) {
      $idKategori = $itemBarang['idKategori'];

      $dataKategori = Kategori::findOne($idKategori);

      $hasil[$idKategori] = array(
        "text" => $dataKategori['nama'],
        "id" => $dataKategori['ID']
      );

      return $hasil;
    }
  }

  //Mengambil daftar produsen. 
  public function actionGetProdusen()
  {
    $list = Produsen::find()->all();

    $listProdusen = array();
    foreach ($list as $item) {
      $listProdusen[] = array(
        "text" => $item['nama'],
        "val" => $item['id']
      );
    }

    return Json::encode(
      array(
        "listProdusen" => $listProdusen
      )
    );
  }

  public function actionGetFilterMerk()
  {
    $idprodusen = Yii::$app->request->get("idprodusen");

    $listMerk = $this->ListMerk($idprodusen);

    return Json::encode(
      array(
        "listMerk" => $listMerk,
      )
    );
  }

  private function ListMerk($idprodusen)
  {
    $list = Merk::find()->where(
      "idprodusen= :idprodusen",
      array(
        ":idprodusen" => $idprodusen
      )
    )
      ->all();

    return $list;
  }
  public function actionWishlistDelete($idbarang)
  {
    $idUser = Yii::$app->request->cookies["idUser"]->value;

    Wishlist::deleteAll(['idPelanggan' => $idUser, 'idBarang' => $idbarang]);


  }

  //Menambahkan suatu barang ke dalam Wish List Kosumen. 
  public function actionWishList($idbarang)
  {
    $cookie = Yii::$app->request->cookies["idUser"];

    $validwish = null;

    if( is_null($cookie) == false )
    {
      $validwish = true;
      $isAdd = true;
      $idUser = $cookie->value;

      $test = Wishlist::find()->where(['idPelanggan' => $idUser, 'idBarang' => $idbarang])->one();

      if($test == false)
      {
        $wishlist = new Wishlist();
        $wishlist['idPelanggan'] = $idUser;
        $wishlist['idBarang'] = $idbarang;
        $wishlist->save();

        $isAdd = true;
      }
      else
      {
        Wishlist::deleteAll(['idPelanggan' => $idUser, 'idBarang' => $idbarang]);

        $isAdd = false;
      }

      // if(isNull($listWishlist = Wishlist::find()->all()) == true)
      // {
      //   $wishlist = new Wishlist;
      //   $wishlist['idPelanggan'] = $idUser;
      //   $wishlist['idBarang'] = $idbarang;
      //   $wishlist->save();

        
      // }
      // else
      // {
      //   $listWishlist = Wishlist::find()->all();

      //   foreach($listWishlist as $item)
      //   {
      //     $UserId = $item['idPelanggan'];
      //     $BarangId = $item['idBarang'];
      //     if($UserId == $idUser && $BarangId == $idbarang)
      //     {
      //       // $barang = Wishlist::find()->where(['idPelanggan' => $idUser, 'idBarang' => $idbarang])->one();
      //       // $barang->delete();
  
      //       Wishlist::deleteAll(['idPelanggan' => $idUser, 'idBarang' => $idbarang]);
            
  
            
            
      //     }else
      //     {
      //       $wishlist = new Wishlist;
      //       $wishlist['idPelanggan'] = $idUser;
      //       $wishlist['idBarang'] = $idbarang;
      //       $wishlist->save();       
      //     }
      //   }
        


      // }




      // foreach($listWishlist as $item)
      // {
      //   $wishlist = array(
      //     $item['idPelanggan'] => $item['idBarang'],
          
      //   );

        // if($wishlist)
        // {}
    }      
    else
    {
      $validwish = false;
    }

    return Json::encode(
      array(
        "validwish" => $validwish,
        "isAdd" => $isAdd,
        
      )
      );
  }


  public function actionKonsumen()
  {
    $command = Yii::$app->request->get("command");

    if( ($command == "") == true )
    {
      $command = Yii::$app->request->post("command");
    }

    Yii::info(
      "command = $command"
    );

    if($command == "openwishlist")
    {
      $html = $this->OpenWishList();

      return Json::encode(
        array(
            'html'=> $html,
        )
    );

    }

    if($command == "openwishlistview")
    {
      $html = $this->OpenWishListView();

      return Json::encode(
        array(
            'html'=> $html,
        )
    );

    }
  }
  private function OpenWishList()
  {
    return $this->renderPartial(
      'v_list_wishlist',
      array(
        "status" => "ok"
      )
  );
  }

  private function OpenWishListView()
  {
    $cookies = Yii::$app->request->cookies["idUser"];
    $idUser = $cookies->value;

    $listWishList = Wishlist::find()->where(['idPelanggan' => $idUser])->all();

    return $this->renderPartial(
      'v_list_wishlist_view',
      array(
        "status" => "ok",
        "listWishList" => $listWishList,
      )
  );
  }

  public function actionOpenListBarang()
  {
    
    $listBarang = Barang::find()->all();

    $this->layout = 'layout-zay-konsumen';
    

    return $this->render(
      'v_list_barang_konsumen',
      array(
        "status" => "ok",
        "listBarang" => $listBarang,
        
      )
      );
  }


}
