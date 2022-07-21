<?php
namespace Deployer;

require 'recipe/laravel.php';
require 'config/settings-loader.php';

// Project name
set('application', 'Rustical Travel Backend API');

// Shared files/dirs between deploys
add('shared_files', []);
add('shared_dirs', []);

set('allow_anonymous_stats', false);

/* Overrides */
set('bin/composer', function () {
    run("cd {{release_path}} && curl -sS https://getcomposer.org/installer | {{bin/php}}");
    $composer = '{{bin/php}} {{release_path}}/composer.phar';

    return $composer;
});

// Hosts
foreach ($environments as $environment) {
    require_once 'environments' . DIRECTORY_SEPARATOR . $environment . '.php';
}

// Tasks
task('deploy', [
    'deploy:info',
    'deploy:prepare',
    'deploy:lock',
    'deploy:release',
    'deploy:update_code',
    'deploy:shared',
    'deploy:vendors',
    'artisan:migrate',
    'deploy:writable',
    'deploy:symlink',
    'deploy:unlock',
    'cleanup',
]);
task('build', function () {
    run('cd {{release_path}} && build');
});

// [Optional] if deploy fails automatically unlock.
after('deploy:failed', 'deploy:unlock');

// Migrate database before symlink new release.

// before('deploy:symlink', 'artisan:migrate');

