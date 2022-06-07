<?php
// @codingStandardsIgnoreFile

namespace Deployer;

set('bin/php', '/opt/plesk/php/8.1/bin/php');
set('composer_options', '{{composer_action}} --verbose --prefer-dist --no-progress --no-interaction --no-dev --optimize-autoloader');

// Remote Servers
host('staging')
    ->hostname('82.223.103.35')
    ->user('rusticalapistaging')
    ->set('deploy_path', '/var/www/vhosts/rusticaltravelapi.staging.ebolution.com/web')
    ->set('bin/php', '/opt/plesk/php/8.1/bin/php')
    ->set('php-fpm-path', 'plesk-php81-fpm')
    ->set('branch', 'develop')
    ->roles('phpfpm-plesk');
