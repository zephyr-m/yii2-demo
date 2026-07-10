#!/usr/bin/env sh
set -eu

cd "$(dirname "$0")/.."

echo "lint"
docker compose exec -T frontend php -l /app/common/components/PhoneNormalizerInterface.php
docker compose exec -T frontend php -l /app/common/components/PhoneNormalizer.php
docker compose exec -T frontend php -l /app/common/services/crm/CrmService.php
docker compose exec -T frontend php -l /app/common/models/ParentActiveRecord.php
docker compose exec -T frontend php -l /app/common/models/query/ParentActiveQuery.php
docker compose exec -T frontend php -l /app/common/models/query/ClientQuery.php
docker compose exec -T frontend php -l /app/common/models/query/LeadQuery.php
docker compose exec -T frontend php -l /app/common/models/query/ClientLeadQuery.php
docker compose exec -T frontend php -l /app/common/models/query/OrderQuery.php
docker compose exec -T frontend php -l /app/common/models/query/CommentQuery.php
docker compose exec -T frontend php -l /app/common/models/query/ClientUserQuery.php
docker compose exec -T frontend php -l /app/common/models/Client.php
docker compose exec -T frontend php -l /app/common/models/Lead.php
docker compose exec -T frontend php -l /app/common/models/ClientLead.php
docker compose exec -T frontend php -l /app/common/models/Order.php
docker compose exec -T frontend php -l /app/common/models/Comment.php
docker compose exec -T frontend php -l /app/common/models/ClientUser.php
docker compose exec -T frontend php -l /app/backend/controllers/ParentController.php
docker compose exec -T frontend php -l /app/backend/controllers/ClientController.php
docker compose exec -T frontend php -l /app/backend/controllers/LeadController.php
docker compose exec -T frontend php -l /app/backend/models/ClientSearch.php
docker compose exec -T frontend php -l /app/backend/models/LeadSearch.php
docker compose exec -T frontend php -l /app/common/fixtures/ClientFixture.php
docker compose exec -T frontend php -l /app/common/fixtures/data/client.php
docker compose exec -T frontend php -l /app/common/fixtures/LeadFixture.php
docker compose exec -T frontend php -l /app/common/fixtures/data/lead.php

echo "model"
docker compose exec -T frontend php -r 'require "/app/vendor/autoload.php"; require "/app/vendor/yiisoft/yii2/Yii.php"; require "/app/common/config/bootstrap.php"; require "/app/console/config/bootstrap.php"; $config=yii\helpers\ArrayHelper::merge(require "/app/common/config/main.php", require "/app/common/config/main-local.php", require "/app/console/config/main.php", require "/app/console/config/main-local.php"); new yii\console\Application($config); $ok=Yii::$app->crm instanceof common\services\crm\CrmService; $ok=$ok && Yii::$app->crm->phones instanceof common\components\PhoneNormalizerInterface; $ok=$ok && Yii::$app->crm->phones->normalize("8 701 222-33-44") === "+77012223344"; if (!$ok) { fwrite(STDERR, "crm service smoke failed\n"); exit(1); } echo "crm service ok\n";'
docker compose exec -T frontend php -r 'require "/app/vendor/autoload.php"; require "/app/vendor/yiisoft/yii2/Yii.php"; require "/app/common/config/bootstrap.php"; require "/app/console/config/bootstrap.php"; $config=yii\helpers\ArrayHelper::merge(require "/app/common/config/main.php", require "/app/common/config/main-local.php", require "/app/console/config/main.php", require "/app/console/config/main-local.php"); new yii\console\Application($config); $tx=Yii::$app->db->beginTransaction(); $m=new common\models\Client(); $m->name=" Smoke Test "; $m->phone="8 (700) 000-09-99"; $m->save(); $id=$m->id; $ok=common\models\Client::findActive($id) !== null; $ok=$ok && (bool)($m->created_at && $m->updated_at); $ok=$ok && $m->phone === "+77000000999"; $m->softDelete(); $ok=$ok && common\models\Client::findActive($id) === null; $ok=$ok && $m->name === "Smoke Test"; $tx->rollBack(); if (!$ok) { fwrite(STDERR, "client model smoke failed\n"); exit(1); } echo "client model ok\n";'
docker compose exec -T frontend php -r 'require "/app/vendor/autoload.php"; require "/app/vendor/yiisoft/yii2/Yii.php"; require "/app/common/config/bootstrap.php"; require "/app/console/config/bootstrap.php"; $config=yii\helpers\ArrayHelper::merge(require "/app/common/config/main.php", require "/app/common/config/main-local.php", require "/app/console/config/main.php", require "/app/console/config/main-local.php"); new yii\console\Application($config); $tx=Yii::$app->db->beginTransaction(); $m=new common\models\Lead(); $m->save(); $id=$m->id; $ok=common\models\Lead::findActive($id) !== null; $ok=$ok && (bool)($m->created_at && $m->updated_at); $m->softDelete(); $ok=$ok && common\models\Lead::findActive($id) === null; $tx->rollBack(); if (!$ok) { fwrite(STDERR, "lead model smoke failed\n"); exit(1); } echo "lead model ok\n";'

echo "routes"
docker compose exec -T backend php -r '$headers=get_headers("http://127.0.0.1/site/login"); if (!str_contains($headers[0], "200")) { fwrite(STDERR, "backend login route failed\n"); exit(1); } echo "backend login ok\n";'
docker compose exec -T backend php -r '$headers=get_headers("http://127.0.0.1/client/index"); if (!str_contains($headers[0], "302")) { fwrite(STDERR, "client access route failed\n"); exit(1); } echo "client access ok\n";'
docker compose exec -T backend php -r '$headers=get_headers("http://127.0.0.1/lead/index"); if (!str_contains($headers[0], "302")) { fwrite(STDERR, "lead access route failed\n"); exit(1); } echo "lead access ok\n";'

echo "data"
docker compose exec -T frontend php -r 'require "/app/vendor/autoload.php"; require "/app/vendor/yiisoft/yii2/Yii.php"; require "/app/common/config/bootstrap.php"; require "/app/console/config/bootstrap.php"; $config=yii\helpers\ArrayHelper::merge(require "/app/common/config/main.php", require "/app/common/config/main-local.php", require "/app/console/config/main.php", require "/app/console/config/main-local.php"); new yii\console\Application($config); $count=common\models\Client::find()->active()->count(); if ((int)$count < 5) { fwrite(STDERR, "client fixtures missing\n"); exit(1); } echo "clients: ".$count."\n";'
docker compose exec -T frontend php -r 'require "/app/vendor/autoload.php"; require "/app/vendor/yiisoft/yii2/Yii.php"; require "/app/common/config/bootstrap.php"; require "/app/console/config/bootstrap.php"; $config=yii\helpers\ArrayHelper::merge(require "/app/common/config/main.php", require "/app/common/config/main-local.php", require "/app/console/config/main.php", require "/app/console/config/main-local.php"); new yii\console\Application($config); $count=common\models\Lead::find()->active()->count(); if ((int)$count < 10) { fwrite(STDERR, "lead fixtures missing\n"); exit(1); } echo "leads: ".$count."\n";'

echo "smoke ok"
