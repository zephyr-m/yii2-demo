<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "client".
 *
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property string|null $note
 * @property int $created_at
 * @property int $updated_at
 * @property int|null $deleted_at
 *
 * @property ClientLead[] $clientLeads
 * @property ClientUser[] $clientUsers
 * @property Lead[] $leads
 * @property Order[] $orders
 */
class Client extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'client';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['note', 'deleted_at'], 'default', 'value' => null],
            [['name', 'phone', 'created_at', 'updated_at'], 'required'],
            [['note'], 'string'],
            [['created_at', 'updated_at', 'deleted_at'], 'integer'],
            [['name', 'phone'], 'string', 'max' => 255],
            [['phone'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'phone' => 'Phone',
            'note' => 'Note',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'deleted_at' => 'Deleted At',
        ];
    }

    /**
     * Gets query for [[ClientLeads]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClientLeads()
    {
        return $this->hasMany(ClientLead::class, ['client_id' => 'id']);
    }

    /**
     * Gets query for [[ClientUsers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClientUsers()
    {
        return $this->hasMany(ClientUser::class, ['client_id' => 'id']);
    }

    /**
     * Gets query for [[Leads]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLeads()
    {
        return $this->hasMany(Lead::class, ['id' => 'lead_id'])->viaTable('client_lead', ['client_id' => 'id']);
    }

    /**
     * Gets query for [[Orders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Order::class, ['client_id' => 'id']);
    }

}
