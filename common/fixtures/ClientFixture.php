<?php

declare(strict_types=1);

namespace common\fixtures;

use common\models\Client;
use yii\test\ActiveFixture;

class ClientFixture extends ActiveFixture
{
    public $modelClass = Client::class;
    public $dataFile = __DIR__ . '/data/client.php';
}
