<?php
// @codingStandardsIgnoreFile

namespace Deployer;

set('bin/php', '/opt/plesk/php/8.1/bin/php');

// Remote Servers
host('staging')
    ->hostname('217.71.203.227')
    ->port(61022)
    ->user('rusticalapistaging')
    ->set('deploy_path', '/var/www/clients/client1/web8/web')
    ->set('bin/php', '/usr/bin/php8.1')
    ->set('php-fpm-path', '/etc/init.d/php8.1-fpm')
    ->set('branch', 'develop')
    ->set('writable_mode', 'chmod')
    ->roles('phpfpm');
