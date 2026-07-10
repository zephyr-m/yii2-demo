<?php

declare(strict_types=1);

namespace common\fixtures;

use common\models\Lead;
use yii\test\ActiveFixture;

class LeadFixture extends ActiveFixture
{
    public $modelClass = Lead::class;
    public $dataFile = __DIR__ . '/data/lead.php';
}
