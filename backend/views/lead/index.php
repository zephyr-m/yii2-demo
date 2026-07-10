<?php

use backend\widgets\GridActionColumn;
use common\models\Lead;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var backend\models\LeadSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Leads');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lead-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Create Lead'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => static function (Lead $model): array {
            return match ($model->status) {
                Lead::STATUS_IN_WORK => ['class' => 'table-warning'],
                Lead::STATUS_DONE => ['class' => 'table-success'],
                default => [],
            };
        },
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'manager_id',
                'filter' => $searchModel::managerLabels(),
                'value' => static fn ($model) => $model->getManagerName(),
            ],
            [
                'attribute' => 'status',
                'filter' => $searchModel::statusLabels(),
                'value' => static fn ($model) => $model->getStatusLabel(),
            ],
            [
                'attribute' => 'created_at',
                'format' => 'datetime',
            ],
            [
                'class' => GridActionColumn::class,
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
