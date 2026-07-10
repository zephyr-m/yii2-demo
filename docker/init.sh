#!/usr/bin/env sh
set -eu

cd /app

if [ ! -f vendor/autoload.php ]; then
    composer install --prefer-dist --no-interaction
fi

if [ ! -f frontend/web/index.php ] || [ ! -f backend/web/index.php ] || [ ! -f yii ]; then
    php /app/init --env=Development --overwrite=All
fi

php -r '
$path = "/app/common/config/main-local.php";
$config = file_get_contents($path);
$config = str_replace(
    [
        "mysql:host=localhost;dbname=yii2advanced",
        "\047username\047 => \047root\047",
        "\047password\047 => \047\047",
    ],
    [
        "mysql:host=mysql;dbname=yii2advanced",
        "\047username\047 => \047yii2advanced\047",
        "\047password\047 => \047secret\047",
    ],
    $config
);
file_put_contents($path, $config);
'

php /app/yii migrate --interactive=0

php -r '
require "/app/vendor/autoload.php";
require "/app/vendor/yiisoft/yii2/Yii.php";
require "/app/common/config/bootstrap.php";
require "/app/console/config/bootstrap.php";

use common\models\User;

$config = yii\helpers\ArrayHelper::merge(
    require "/app/common/config/main.php",
    require "/app/common/config/main-local.php",
    require "/app/console/config/main.php",
    require "/app/console/config/main-local.php"
);
new yii\console\Application($config);

$user = User::findOne(["username" => "admin"]);
if ($user === null) {
    $user = new User();
    $user->username = "admin";
    $user->email = "admin@example.com";
    $user->status = User::STATUS_ACTIVE;
    $user->setPassword("admin");
    $user->generateAuthKey();
    $user->generateEmailVerificationToken();
    $user->save(false);
}
'
