<?php

namespace app\controllers;
use Yii;
use yii\helpers\Json;
use app\models\Barang;
use app\models\Kategori;
use app\models\Produsen;
use app\models\Merk;


class KonsumenController extends \yii\web\Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionCariBarang()
    {
        $strSearchKeyword = Yii::$app->request->get("keyword");
        $intIdProdusen = Yii::$app->request->get("idprodusen");
        $intIdMerk = Yii::$app->request->get("idmerk");
        $intIdKategori = Yii::$app->request->get("idkategori");

        $hasilPencarian = Barang::Cari(
          $strSearchKeyword,
          $intIdProdusen,
          $intIdMerk,
          $intIdKategori
        );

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

    /**
     * Mengambil daftar produsen.
     */
    public function actionGetProdusen()
    {
      $list = Produsen::find()->all();

      $listProdusen = array();
      foreach($list as $item)
      {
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

    /**
     * Mengambil daftar kategori berdasarkan idmerk yang dipilih.
     */
    public function actionGetFilterKategori()
    {
      $idmerk = Yii::$app->request->get("idmerk");

      // cara 1:
      // 2 tahap. tahap 1: ambil daftar barang; tahap 2: ambil daftar kategori
      $listKategori = $this->CaraSatu($idmerk);

      // vara 2:
      // 1 tahap. 1 sql statement untuk mengambil daftar kategori
      // $listKategori = $this->CaraDua($idmerk);

      return Json::encode(
        array(
          "listKategori" => $listKategori
        )
      );
    }

    /**
     * Mengambil daftar merk berdasarkan idprodusen yang dipilih.
     */
    public function actionGetFilterMerk()
    {
      $idprodusen = Yii::$app->request->get("idprodusen");

      $listMerk = $this->ListMerk($idprodusen);

      return Json::encode(
        array(
          "listMerk" => $listMerk
        )
      );
    }

    /**
     * Mengambil daftar merk berdasarkan idprodusen.
     */
    private function ListMerk($idprodusen)
    {
      $list = Merk::find()
        ->where(
          "idprodusen = :idprodusen", 
          array(
            ":idprodusen" => $idprodusen
          )
        )->all();

      return $list;
    }

    private function CaraSatu($idmerk)
    {
      $listBarang = Yii::$app->db->createCommand(
          "select 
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
      foreach($listBarang as $itemBarang)
      {
        $idKategori = $itemBarang['idKategori'];

        $dataKategori = Kategori::findOne($idKategori);

        $hasil[ $idKategori ] = array(
          "text" => $dataKategori['nama'],
          "id" => $dataKategori['ID'] 
        );

        return $hasil;
      }
    }

    private function CaraDua($idmerk)
    {

    }
}
    