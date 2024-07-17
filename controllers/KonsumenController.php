<?php

namespace app\controllers;
use Yii;
use yii\helpers\Json;
use app\models\Barang;

use Yii;
use yii\helpers\Json;
use app\models\Barang;

class KonsumenController extends \yii\web\Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionCariBarang()
    {
        $strSearchKeyword = Yii::$app->request->get("keyword");

        $hasilPencarian = Barang::Cari($strSearchKeyword);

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
}
    