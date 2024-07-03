<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "Merk".
 *
 * @property int $id
 * @property string $nama
 * @property string $idprodusen
 */
class Merk extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Merk';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama', 'idprodusen'], 'required'],
            [['nama', 'idprodusen'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama' => 'Nama',
            'idprodusen' => 'Idprodusen',
        ];
    }
}
