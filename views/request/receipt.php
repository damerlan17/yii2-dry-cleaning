<?php

use yii\helpers\Html;

/** @var app\models\Request $model */

$client = $model->user;

$fio = $client
    ? trim($client->surname . ' ' . $client->name . ' ' . $client->patronium)
    : 'Не указан';

$received = date('d.m.Y H:i', strtotime($model->recived_at));
$completed = date('d.m.Y H:i', strtotime($model->completed_at));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Квитанция № <?= Html::encode($model->id) ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #000;
            background: #fff;
            max-width: 760px;
            margin: 30px auto;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }

        th, td {
            border: 1px solid #444;
            padding: 12px;
            text-align: left;
            overflow-wrap: anywhere;
        }

        th {
            width: 35%;
        }

        .signatures {
            margin-top: 45px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
                padding: 0;
                max-width: none;
            }
        }

        @page {
            size: A4;
            margin: 20mm;
        }
    </style>
</head>
<body>

<div class="no-print">
    <button type="button" onclick="window.print()">Печать</button>

    <?= Html::a('Вернуться к заявке', [
        'view',
        'id' => $model->id,
    ]) ?>
</div>

<h1>Химчистка</h1>
<h2>Квитанция по заявке № <?= Html::encode($model->id) ?></h2>

<table>
    <tr>
        <th>ФИО клиента</th>
        <td><?= Html::encode($fio) ?></td>
    </tr>
    <tr>
        <th>Телефон</th>
        <td><?= Html::encode($client?->phone ?? '') ?></td>
    </tr>
    <tr>
        <th>Описание изделия</th>
        <td><?= nl2br(Html::encode($model->description)) ?></td>
    </tr>
    <tr>
        <th>Услуга</th>
        <td><?= Html::encode($model->service?->name ?? '') ?></td>
    </tr>
    <tr>
        <th>Дата приёма</th>
        <td><?= Html::encode($received) ?></td>
    </tr>
    <tr>
        <th>Дата выполнения</th>
        <td><?= Html::encode($completed) ?></td>
    </tr>
    <tr>
        <th>Стоимость</th>
        <td>
            <?= number_format((float) $model->cost, 2, ',', ' ') ?> руб.
        </td>
    </tr>
</table>

<div class="signatures">
    <p>Исполнитель: ____________________</p>
    <p>Клиент: ____________________</p>
</div>

</body>
</html>
