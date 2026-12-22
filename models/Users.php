<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property string $login
 * @property string $email
 * @property int $role
 * @property string $phone
 * @property string $name
 * @property string $surname
 * @property string $patronium
 * @property string $password
 */
class Users extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public $passwordRepeat;

    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['role'], 'default', 'value' => 0],
            [['login', 'email', 'phone', 'name', 'surname', 'patronium', 'password'], 'required'],
            [['role'], 'integer'],
            [['login', 'email', 'name', 'surname', 'patronium', 'password'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 20],
            [['login'], 'unique'],
            ['email', 'email'],

            ['password', 'string', 'min' => 8, 'max' => 64,
                'on' => 'register'],

            ['passwordRepeat', 'required', 'on' => 'register'],

            ['passwordRepeat', 'compare',
                'compareAttribute' => 'password',
                'message' => 'Пароли не совпадают.',
                'on' => 'register'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'login' => 'Login',
            'email' => 'Email',
            'role' => 'Role',
            'phone' => 'Phone',
            'name' => 'Name',
            'surname' => 'Surname',
            'patronium' => 'Patronium',
            'password' => 'Password',
        ];
    }

}
