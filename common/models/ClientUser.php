<?php

declare(strict_types=1);

namespace common\models;

use common\models\query\ClientUserQuery;
use Yii;

/**
 * This is the model class for table "client_user".
 *
 * @property int $id
 * @property int|null $client_id
 * @property string $login
 * @property string $password_hash
 * @property int $created_at
 * @property int $updated_at
 * @property int|null $deleted_at
 *
 * @property Client $client
 */
class ClientUser extends ParentActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%client_user}}';
    }

    public static function find(): ClientUserQuery
    {
        return new ClientUserQuery(static::class);
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['client_id', 'deleted_at'], 'default', 'value' => null],
            [['client_id', 'created_at', 'updated_at', 'deleted_at'], 'integer'],
            [['login', 'password_hash'], 'required'],
            [['login', 'password_hash'], 'string', 'max' => 255],
            [['login'], 'unique'],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::class, 'targetAttribute' => ['client_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'client_id' => 'Client ID',
            'login' => 'Login',
            'password_hash' => 'Password Hash',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'deleted_at' => 'Deleted At',
        ];
    }

    /**
     * Gets query for [[Client]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::class, ['id' => 'client_id']);
    }

}
