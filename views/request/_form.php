<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Users;
use app\models\Service;
use app\models\Status;

$isAdmin = !Yii::$app->user->isGuest
    && (int) Yii::$app->user->identity->role === 1;
?>
<div class="request-form">
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->errorSummary($model) ?>

    <?php if ($isAdmin): ?>
        <?= $form->field($model, 'user_id')->dropDownList(
            ArrayHelper::map(Users::find()->all(), 'id', 'login'),
            ['prompt' => 'Выберите пользователя']
        )->label('Пользователь') ?>
    <?php endif; ?>

    <?= $form->field($model, 'service_id')->dropDownList(
        ArrayHelper::map(Service::find()->all(), 'id', 'name'),
        ['prompt' => 'Выберите услугу']
    )->label('Услуга') ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?php if ($isAdmin): ?>
        <?= $form->field($model, 'status_id')->dropDownList(
            ArrayHelper::map(Status::find()->all(), 'id', 'name'),
            ['prompt' => 'Выберите статус']
        )->label('Статус') ?>
        <?= $form->field($model, 'recived_at')->textInput([
            'placeholder' => '2026-12-22 19:30:00',
        ]) ?>
        <?= $form->field($model, 'cost')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'completed_at')->textInput([
            'placeholder' => '2026-12-22 19:30:00',
        ]) ?>
    <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>