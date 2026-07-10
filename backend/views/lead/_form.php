<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Lead $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="lead-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'manager_id')->dropDownList($model::managerLabels(), ['prompt' => Yii::t('app', 'Not assigned')]) ?>

    <?= $form->field($model, 'status')->dropDownList($model::statusLabels()) ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
