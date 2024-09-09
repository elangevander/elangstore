<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Wishlist".
 *
 * @property int $idPelanggan
 * @property int $idBarang
 */
class Wishlist extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Wishlist';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idPelanggan', 'idBarang'], 'required'],
            [['idPelanggan', 'idBarang'], 'integer'],
            [['idPelanggan', 'idBarang'], 'unique', 'targetAttribute' => ['idPelanggan', 'idBarang']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idPelanggan' => 'Id Pelanggan',
            'idBarang' => 'Id Barang',
        ];
    }
}
