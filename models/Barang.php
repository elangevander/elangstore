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
 * @property string $image_name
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
            [['deskripsi', 'image_name'], 'string', 'max' => 500],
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
            // 'image_name' => 'image_name',
        ];
    }

    /**
     * Melakukan pencarian field nama berdasarkan strKataCari.
     * 
     * Pencarian menggunakan format 
     */
    public static function Cari($strKataCari, $intIdProdusen, $intIdMerk, $intIdKategori)
    {
        // $hasil = Barang::find()
        // ->where(
        //     "nama like :filter OR
        //     deskripsi like :filter2",
        //     array(
        //         ":filter" => "%" . $strKataCari . "%",
        //         ":filter2" => "%" . $strKataCari . "%",
        //     )
        // )
        // ->orderBy("nama")
        // ->all();

        $where = "";
        $params = array();
        if( $strKataCari )
        {
          $where .= "
            (barang.nama like :filter1 OR
            barang.deskripsi like :filter OR
            Merk.nama like :filter2 OR
            Kategori.nama like :filter3)
          "; 
          $params[":filter"] = "%$strKataCari%";
          $params[":filter1"] = "%$strKataCari%";
          $params[":filter2"] = "%$strKataCari%";
          $params[":filter3"] = "%$strKataCari%";
        }

        if( $intIdProdusen > -1 )
        {
          $where .= ($where != "" ? " AND " : "") . "Produsen.id = :filter4";
          $params["filter4"] = $intIdProdusen;
        }

        if( $intIdMerk > -1 )
        {
          $where .= ($where != "" ? " AND " : "") . "Merk.id = :filter5";
          $params["filter5"] = $intIdMerk;
        }

        if( $intIdKategori > -1 )
        {
          $where .= ($where != "" ? " AND " : "") . "Kategori.ID = :filter6";
          $params["filter6"] = $intIdKategori;
        }

        $where = ($where != "" ? " where " : "") . $where;

        $hasil = Yii::$app->db->createCommand(
          "select
            barang.*,
            Merk.nama as nama_merk,
            Kategori.nama as nama_kategori
          from
            barang
            inner join Merk on Merk.id = barang.idmerk
            inner join Kategori on Kategori.ID = barang.idKategori
            inner join Produsen on Produsen.id = Merk.idprodusen
          $where            
          ",
          $params
        )->queryAll();

        return $hasil;
    }
}
