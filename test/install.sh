#!/bin/bash
# install.sh <humhub folder> <address>: fills a new HumHub with people, a space and the module, for the browser test.
# The database is named in HUMHUB_DB and HUMHUB_DB_PASS.
set -e
here=$(cd "$(dirname "$0")" && pwd)
cd "$1/protected"
cat > config/dynamic.php <<P
<?php return ['components' => ['db' => ['class' => 'yii\db\Connection', 'dsn' => '$HUMHUB_DB', 'username' => 'root', 'password' => '$HUMHUB_DB_PASS', 'charset' => 'utf8mb4']]];
P
cat > config/common.php <<'P'
<?php return ['components' => ['urlManager' => ['showScriptName' => false, 'enablePrettyUrl' => true]]];
P
cat > config/console.php <<P
<?php require_once '$here/SeedController.php'; return ['controllerMap' => ['seed' => SeedController::class, 'installer' => humhub\modules\installer\commands\InstallController::class]];
P
php yii installer/install-db --interactive=0 | tail -1
php yii installer/write-site-config "Example Network" network@example.com
php yii installer/set-base-url "$2"
php yii installer/create-admin-account admin admin@example.com Test-password-1
for who in editor member; do
  php yii user/create $who $who@example.com Example ${who^}
  php yii user/set-password $who Test-password-1
done
php yii module/enable automatio
php yii seed
