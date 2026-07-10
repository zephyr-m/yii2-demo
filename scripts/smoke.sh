#!/usr/bin/env sh
set -eu

cd "$(dirname "$0")/.."

echo "lint"
docker compose exec -T frontend php -l /app/common/models/ParentActiveRecord.php
docker compose exec -T frontend php -l /app/common/models/query/ParentActiveQuery.php
docker compose exec -T frontend php -l /app/common/models/query/ClientQuery.php
docker compose exec -T frontend php -l /app/common/models/Client.php
docker compose exec -T frontend php -l /app/backend/controllers/ParentController.php
docker compose exec -T frontend php -l /app/backend/controllers/ClientController.php
docker compose exec -T frontend php -l /app/backend/models/ClientSearch.php
docker compose exec -T frontend php -l /app/common/fixtures/ClientFixture.php
docker compose exec -T frontend php -l /app/common/fixtures/data/client.php

echo "model"
docker compose exec -T frontend php -r 'require "/app/vendor/autoload.php"; require "/app/vendor/yiisoft/yii2/Yii.php"; require "/app/common/config/bootstrap.php"; require "/app/console/config/bootstrap.php"; $config=yii\helpers\ArrayHelper::merge(require "/app/common/config/main.php", require "/app/common/config/main-local.php", require "/app/console/config/main.php", require "/app/console/config/main-local.php"); new yii\console\Application($config); $tx=Yii::$app->db->beginTransaction(); $m=new common\models\Client(); $m->name=" Smoke Test "; $m->phone="+70000000999"; $m->save(); $id=$m->id; $ok=common\models\Client::findActive($id) !== null; $ok=$ok && (bool)($m->created_at && $m->updated_at); $m->softDelete(); $ok=$ok && common\models\Client::findActive($id) === null; $ok=$ok && $m->name === "Smoke Test"; $tx->rollBack(); if (!$ok) { fwrite(STDERR, "client model smoke failed\n"); exit(1); } echo "client model ok\n";'

echo "routes"
docker compose exec -T backend php -r '$headers=get_headers("http://127.0.0.1/site/login"); if (!str_contains($headers[0], "200")) { fwrite(STDERR, "backend login route failed\n"); exit(1); } echo "backend login ok\n";'
docker compose exec -T backend php -r '$headers=get_headers("http://127.0.0.1/client/index"); if (!str_contains($headers[0], "302")) { fwrite(STDERR, "client access route failed\n"); exit(1); } echo "client access ok\n";'

echo "data"
docker compose exec -T frontend php -r 'require "/app/vendor/autoload.php"; require "/app/vendor/yiisoft/yii2/Yii.php"; require "/app/common/config/bootstrap.php"; require "/app/console/config/bootstrap.php"; $config=yii\helpers\ArrayHelper::merge(require "/app/common/config/main.php", require "/app/common/config/main-local.php", require "/app/console/config/main.php", require "/app/console/config/main-local.php"); new yii\console\Application($config); $count=common\models\Client::find()->active()->count(); if ((int)$count < 5) { fwrite(STDERR, "client fixtures missing\n"); exit(1); } echo "clients: ".$count."\n";'

echo "smoke ok"
