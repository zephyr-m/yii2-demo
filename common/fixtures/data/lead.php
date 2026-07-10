<?php

$managerId = \common\models\User::find()
    ->select('id')
    ->where(['username' => 'admin'])
    ->scalar() ?: null;

$time = time();
$leads = [];

for ($i = 1; $i <= 10; $i++) {
    $leads['lead' . $i] = [
        'manager_id' => $managerId,
        'status' => $i % 4,
        'created_at' => $time - ($i * 3600),
        'updated_at' => $time - ($i * 1800),
        'deleted_at' => null,
    ];
}

return $leads;
