<?php
namespace Deployer;

require 'recipe/laravel.php';
require 'config/settings.php';

// Project name
set('application', 'Rustical Travel Backend API');

// Project repository
set('repository', 'git@bitbucket.org:ebolution/rusticaltravel-backend-api.git');

// [Optional] Allocate tty for git clone. Default value is false.
set('git_tty', true); 

// Shared files/dirs between deploys 
add('shared_files', []);
add('shared_dirs', []);

// Writable dirs by web server 
add('writable_dirs', []);
set('allow_anonymous_stats', false);

// Hosts
foreach ($environments as $environment) {
    require_once 'environments' . DIRECTORY_SEPARATOR . $environment . '.php';
}
    
// Tasks

task('build', function () {
    run('cd {{release_path}} && build');
});

// [Optional] if deploy fails automatically unlock.
after('deploy:failed', 'deploy:unlock');

// Migrate database before symlink new release.

before('deploy:symlink', 'artisan:migrate');

