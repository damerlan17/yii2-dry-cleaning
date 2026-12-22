<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "request".
 *
 * @property int $id
 * @property int $user_id
 * @property int $service_id
 * @property int $status_id
 * @property string $description
 * @property string $recived_at
 * @property float $cost
 * @property string|null $completed_at
 *
 * @property Service $service
 * @property Status $status
 * @property Users $user
 */
class Request extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'request';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['completed_at'], 'default', 'value' => null],
            [['user_id', 'service_id', 'status_id', 'description', 'recived_at', 'cost'], 'required'],
            [['user_id', 'service_id', 'status_id'], 'integer'],
            [['description'], 'string'],
            [['recived_at', 'completed_at'], 'safe'],
            [['cost'], 'number'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => Status::class, 'targetAttribute' => ['status_id' => 'id']],
            [['service_id'], 'exist', 'skipOnError' => true, 'targetClass' => Service::class, 'targetAttribute' => ['service_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Номер заявки',
            'user_id' => 'Пользователь',
            'service_id' => 'Услуга',
            'status_id' => 'Готовность',
            'description' => 'Об изделии',
            'recived_at' => 'Дата приема',
            'cost' => 'Стоимость',
            'completed_at' => 'Дата готовности',
        ];
    }

    /**
     * Gets query for [[Service]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getService()
    {
        return $this->hasOne(Service::class, ['id' => 'service_id']);
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(Status::class, ['id' => 'status_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

}
