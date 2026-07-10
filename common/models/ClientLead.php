<?php

declare(strict_types=1);

namespace common\models;

use common\models\query\ClientLeadQuery;
use Yii;

/**
 * This is the model class for table "client_lead".
 *
 * @property int $id
 * @property int $client_id
 * @property int $lead_id
 * @property int $created_at
 * @property int $updated_at
 * @property int|null $deleted_at
 *
 * @property Client $client
 * @property Lead $lead
 */
class ClientLead extends ParentActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%client_lead}}';
    }

    public static function find(): ClientLeadQuery
    {
        return new ClientLeadQuery(static::class);
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['deleted_at'], 'default', 'value' => null],
            [['client_id', 'lead_id'], 'required'],
            [['client_id', 'lead_id', 'created_at', 'updated_at', 'deleted_at'], 'integer'],
            [['client_id', 'lead_id'], 'unique', 'targetAttribute' => ['client_id', 'lead_id']],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::class, 'targetAttribute' => ['client_id' => 'id']],
            [['lead_id'], 'exist', 'skipOnError' => true, 'targetClass' => Lead::class, 'targetAttribute' => ['lead_id' => 'id']],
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
            'lead_id' => 'Lead ID',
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

    /**
     * Gets query for [[Lead]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLead()
    {
        return $this->hasOne(Lead::class, ['id' => 'lead_id']);
    }

}
