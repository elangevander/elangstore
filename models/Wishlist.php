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

    public static function Cari($strSeacrhKeywoard, $intIdKosumen)
    {

        $listWord = explode(" ", $strSeacrhKeywoard,);

        /**
         * listHasil menampung hasil-hasil query
         * 
         */
        
        $listHasil = array();

        foreach ($listWord as $strKeywoard) {
            // esekusi query
            $where = "";
            $params = array();
            if ($strKeywoard) {
                $where .= "
                    wishlist.idPelanggan = :idkonsumen AND
                    (
                        barang.nama like :filter1 OR
                        barang.deskripsi like :filter OR
                        Merk.nama like :filter2 OR
                        Kategori.nama like :filter3
                    )
                    ";
                $params[":filter"] = "%$strKeywoard%";
                $params[":filter1"] = "%$strKeywoard%";
                $params[":filter2"] = "%$strKeywoard%";
                $params[":filter3"] = "%$strKeywoard%";
                $params[":idkonsumen"] = $intIdKosumen;
            }


            $where = ($where != "" ? " where " : "") . $where;

            $hasil = Yii::$app->db->createCommand(
                "select
            barang.*,
            Merk.nama as nama_merk,
            Kategori.nama as nama_kategori
          from
            barang
            inner join wishlist on wishlist.idBarang = barang.id
            inner join Merk on Merk.id = barang.idmerk
            inner join Kategori on Kategori.ID = barang.idKategori
            inner join Produsen on Produsen.id = Merk.idprodusen
          $where            
          ",
                $params
            )->queryAll();
            //kumpulkan hasilnya

            foreach($hasil as $item)
            {
                $listHasil[] = $item;
            }
            
        }

        // kompilasi hasilnya 
        $listHasilAkhir = array();
        foreach($listHasil as $itemHasil){
            $listHasilAkhir[$itemHasil["ID"]] = array(
                "nama_barang" => $itemHasil["nama"],
                "nama_merk" => $itemHasil["nama_merk"],
                "nama_kategori" => $itemHasil["nama_kategori"],
                "image_name" => $itemHasil["image_name"],
                "ID" => $itemHasil["ID"],
                "deskripsi" => $itemHasil["deskripsi"],
            );
        }

        // kembalikan hasilnya
        return $listHasilAkhir;
    }
}
