<?php

declare(strict_types=1);

namespace common\models\query;

use yii\db\ActiveQuery;

class ParentActiveQuery extends ActiveQuery
{
    public function active(): static
    {
        return $this->andWhere([$this->getPrimaryTableName() . '.deleted_at' => null]);
    }
}
