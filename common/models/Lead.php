<?php

declare(strict_types=1);

namespace common\models;

use common\models\query\LeadQuery;
use Yii;

/**
 * This is the model class for table "lead".
 *
 * @property int $id
 * @property int|null $manager_id
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 * @property int|null $deleted_at
 *
 * @property ClientLead[] $clientLeads
 * @property Client[] $clients
 * @property Comment[] $comments
 * @property User $manager
 * @property Order $order
 */
class Lead extends ParentActiveRecord
{
    public const STATUS_NEW = 0;
    public const STATUS_IN_WORK = 1;
    public const STATUS_DONE = 2;
    public const STATUS_CANCELLED = 3;

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%lead}}';
    }

    public static function find(): LeadQuery
    {
        return new LeadQuery(static::class);
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['manager_id', 'deleted_at'], 'default', 'value' => null],
            [['status'], 'default', 'value' => self::STATUS_NEW],
            [['manager_id', 'status', 'created_at', 'updated_at', 'deleted_at'], 'integer'],
            ['status', 'in', 'range' => array_keys(self::statusLabels())],
            [['manager_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['manager_id' => 'id']],
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_NEW => Yii::t('app', 'New'),
            self::STATUS_IN_WORK => Yii::t('app', 'In work'),
            self::STATUS_DONE => Yii::t('app', 'Done'),
            self::STATUS_CANCELLED => Yii::t('app', 'Cancelled'),
        ];
    }

    public function getStatusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? (string) $this->status;
    }

    public static function managerLabels(): array
    {
        return User::find()
            ->select('username')
            ->indexBy('id')
            ->column();
    }

    public function getManagerName(): string
    {
        return $this->manager?->username ?? Yii::t('app', 'Not assigned');
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'manager_id' => Yii::t('app', 'Manager'),
            'status' => Yii::t('app', 'Status'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'deleted_at' => Yii::t('app', 'Deleted At'),
        ];
    }

    /**
     * Gets query for [[ClientLeads]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClientLeads()
    {
        return $this->hasMany(ClientLead::class, ['lead_id' => 'id']);
    }

    /**
     * Gets query for [[Clients]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClients()
    {
        return $this->hasMany(Client::class, ['id' => 'client_id'])->viaTable('client_lead', ['lead_id' => 'id']);
    }

    /**
     * Gets query for [[Comments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComments()
    {
        return $this->hasMany(Comment::class, ['lead_id' => 'id']);
    }

    /**
     * Gets query for [[Manager]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getManager()
    {
        return $this->hasOne(User::class, ['id' => 'manager_id']);
    }

    /**
     * Gets query for [[Order]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::class, ['lead_id' => 'id']);
    }

}
