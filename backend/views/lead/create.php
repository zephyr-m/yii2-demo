<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Lead $model */

$this->title = Yii::t('app', 'Create Lead');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Leads'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lead-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
