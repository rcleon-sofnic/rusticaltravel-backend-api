<?php
// @codingStandardsIgnoreFile

namespace Deployer;

set('bin/php', '/opt/plesk/php/7.4/bin/php');

// Remote Servers
host('preprod')
    ->hostname('185.22.92.110')
    ->port(20866)
    ->user('nutandme')
    ->set('deploy_path', '/var/www/vhosts/pre.nutandme.com/web')
    ->set('bin/php', '/usr/bin/php')
    ->set('php-fpm-path', '/etc/init.d/php7.4-fpm')
    ->set('branch', 'preprod')
    ->roles('phpfpm');
