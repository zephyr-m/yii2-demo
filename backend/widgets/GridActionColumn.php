<?php

declare(strict_types=1);

namespace backend\widgets;

use Yii;
use yii\grid\ActionColumn;
use yii\helpers\Html;

class GridActionColumn extends ActionColumn
{
    public $template = '<div class="d-grid gap-1">{view}{update}{delete}</div>';

    public function init(): void
    {
        $this->buttons = array_merge(
            [
                'view' => static fn ($url) => Html::a(Yii::t('app', 'View'), $url, [
                    'class' => 'btn btn-sm btn-success w-100',
                ]),
                'update' => static fn ($url) => Html::a(Yii::t('app', 'Update'), $url, [
                    'class' => 'btn btn-sm btn-primary w-100',
                ]),
                'delete' => static fn ($url) => Html::a(Yii::t('app', 'Delete'), $url, [
                    'class' => 'btn btn-sm btn-danger w-100',
                    'data' => [
                        'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                        'method' => 'post',
                    ],
                ]),
            ],
            $this->buttons,
        );

        parent::init();
    }
}
