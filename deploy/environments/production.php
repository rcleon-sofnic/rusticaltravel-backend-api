<?php
// @codingStandardsIgnoreFile

namespace Deployer;

// Remote Servers
host('production')
    ->hostname('27.0.175.182')
    ->port(61022)
    ->user('rusticaltravel_api')
    ->set('deploy_path', '/var/www/clients/client1/web3/web')
    ->set('bin/php', '/usr/bin/php8.1')
    ->set('php-fpm-path', '/etc/init.d/php8.1-fpm')
    ->set('branch', 'production')
    ->set('writable_mode', 'chmod')
    ->roles('phpfpm');

