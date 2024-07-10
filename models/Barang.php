<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "barang".
 *
 * @property int $ID
 * @property string $nama
 * @property string $deskripsi
 * @property int $idKategori
 * @property int $harga
 * @property int $stock
 * @property int $idmerk
 */
class Barang extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'barang';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama', 'deskripsi', 'idKategori', 'harga', 'stock', 'idmerk'], 'required'],
            [['idKategori', 'harga', 'stock', 'idmerk'], 'integer'],
            [['nama'], 'string', 'max' => 100],
            [['deskripsi'], 'string', 'max' => 500],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'ID' => 'ID',
            'nama' => 'Nama',
            'deskripsi' => 'Deskripsi',
            'idKategori' => 'Id Kategori',
            'harga' => 'Harga',
            'stock' => 'Stock',
            'idmerk' => 'Idmerk',
        ];
    }

    /**
     * Melakukan pencarian field nama berdasarkan strKataCari.
     * 
     * Pencarian menggunakan format 
     */
    public static function Cari($strKataCari)
    {
        $hasil = Barang::find()
        ->where(
            "nama like :filter",
            array(
                ":filter" => "%" . $strKataCari . "%",
            )
        )
        ->orderBy("nama")
        ->all();

        return $hasil;
    }
}
