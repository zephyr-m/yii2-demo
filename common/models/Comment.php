<?php

declare(strict_types=1);

namespace common\models;

use common\models\query\CommentQuery;
use Yii;

/**
 * This is the model class for table "comment".
 *
 * @property int $id
 * @property int|null $lead_id
 * @property int|null $order_id
 * @property string $text
 * @property int $created_at
 * @property int $updated_at
 * @property int|null $deleted_at
 *
 * @property Lead $lead
 * @property Order $order
 */
class Comment extends ParentActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%comment}}';
    }

    public static function find(): CommentQuery
    {
        return new CommentQuery(static::class);
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['lead_id', 'order_id', 'deleted_at'], 'default', 'value' => null],
            [['lead_id', 'order_id', 'created_at', 'updated_at', 'deleted_at'], 'integer'],
            [['text'], 'required'],
            [['text'], 'string'],
            [['lead_id'], 'exist', 'skipOnError' => true, 'targetClass' => Lead::class, 'targetAttribute' => ['lead_id' => 'id']],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'lead_id' => 'Lead ID',
            'order_id' => 'Order ID',
            'text' => 'Text',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'deleted_at' => 'Deleted At',
        ];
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

    /**
     * Gets query for [[Order]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

}
