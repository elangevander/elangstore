<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "toko".
 *
 * @property int $ID
 * @property int $idPedagang
 * @property string $nama
 * @property string $deskripsi
 * @property string $alamat
 * @property int $noHandphone
 * @property string $email
 */
class Toko extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'toko';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idPedagang', 'nama', 'deskripsi', 'alamat', 'noHandphone', 'email'], 'required'],
            [['idPedagang', 'noHandphone'], 'integer'],
            [['nama', 'alamat', 'email'], 'string', 'max' => 100],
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
            'idPedagang' => 'Id Pedagang',
            'nama' => 'Nama',
            'deskripsi' => 'Deskripsi',
            'alamat' => 'Alamat',
            'noHandphone' => 'No Handphone',
            'email' => 'Email',
        ];
    }
}
