<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

abstract class ParentActiveRecord extends ActiveRecord
{
    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function softDelete(): bool
    {
        $this->deleted_at = time();

        return $this->save(false, ['deleted_at', 'updated_at']);
    }

    public static function findActive(int $id): static|null
    {
        return static::find()
            ->active()
            ->andWhere([static::tableName() . '.id' => $id])
            ->one();
    }
}
