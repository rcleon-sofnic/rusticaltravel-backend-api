<?php
// @codingStandardsIgnoreFile

namespace Deployer;

set('bin/php', '/usr/bin/php');

// Remote Servers
host('production')
    ->hostname('10.110.67.2')
    ->user('nutandme')
    ->set('deploy_path', '/var/www/vhosts/nutandme.com/web')
    ->set('bin/php', '/usr/bin/php')
    ->set('php-fpm-path', '/etc/init.d/php7.4-fpm')
    ->set('branch', 'master')
    ->roles('phpfpm');
