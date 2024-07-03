<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "user".
 *
 * @property int $ID
 * @property string $Name
 * @property string $Alamat
 * @property string $Email
 * @property string $Username
 * @property string $Password
 * @property int $TipeUser 1 = Pelanggan; 2 = Pedagang
 */
class User extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['Name', 'Alamat', 'Email', 'Username', 'Password', 'TipeUser'], 'required'],
            [['TipeUser'], 'integer'],
            [['Name', 'Email', 'Username', 'Password'], 'string', 'max' => 100],
            [['Alamat'], 'string', 'max' => 300],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'ID' => 'ID',
            'Name' => 'Name',
            'Alamat' => 'Alamat',
            'Email' => 'Email',
            'Username' => 'Username',
            'Password' => 'Password',
            'TipeUser' => 'Tipe User',
        ];
    }
}
