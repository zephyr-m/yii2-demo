<?php

declare(strict_types=1);

namespace common\models;

use common\models\query\ClientQuery;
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
class Client extends ParentActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%client}}';
    }

    public static function find(): ClientQuery
    {
        return new ClientQuery(static::class);
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['note', 'deleted_at'], 'default', 'value' => null],
            [['name', 'phone'], 'required'],
            [['name', 'phone'], 'trim'],
            [['note'], 'string'],
            [['created_at', 'updated_at', 'deleted_at'], 'integer'],
            [['name', 'phone'], 'string', 'max' => 255],
            [['phone'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Name'),
            'phone' => Yii::t('app', 'Phone'),
            'note' => Yii::t('app', 'Note'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'deleted_at' => Yii::t('app', 'Deleted At'),
        ];
    }

    public static function findActive(int $id): self|null
    {
        return self::find()
            ->active()
            ->andWhere([self::tableName() . '.id' => $id])
            ->one();
    }

    /**
     * Gets query for [[ClientLeads]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClientLeads(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ClientLead::class, ['client_id' => 'id']);
    }

    /**
     * Gets query for [[ClientUsers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClientUsers(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ClientUser::class, ['client_id' => 'id']);
    }

    /**
     * Gets query for [[Leads]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLeads(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Lead::class, ['id' => 'lead_id'])->viaTable('client_lead', ['client_id' => 'id']);
    }

    /**
     * Gets query for [[Orders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrders(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Order::class, ['client_id' => 'id']);
    }
}
