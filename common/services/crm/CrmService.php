<?php

declare(strict_types=1);

namespace common\services\crm;

use common\components\PhoneNormalizerInterface;
use yii\base\Component;

class CrmService extends Component
{
    public function __construct(
        public readonly PhoneNormalizerInterface $phones,
        $config = [],
    ) {
        parent::__construct($config);
    }
}
