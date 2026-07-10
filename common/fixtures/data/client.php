<?php

$faker = Faker\Factory::create('ru_RU');
$faker->seed(260710);

$time = time();
$clients = [];

for ($i = 1; $i <= 5; $i++) {
    $clients['client' . $i] = [
        'name' => $faker->name(),
        'phone' => '+7' . $faker->unique()->numerify('##########'),
        'note' => $faker->sentence(8),
        'created_at' => $time,
        'updated_at' => $time,
        'deleted_at' => null,
    ];
}

return $clients;
