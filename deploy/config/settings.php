<?php

$releaseName = date('YmdHis');
$laravelDir = '.';
$repository = 'git@bitbucket.org:ebolution/rusticaltravel-backend-api.git';
$sharedDirs = [
    '{{laravel_dir}}/storage/logs',
];
$sharedFiles = [
    '{{laravel_dir}}/.env',
    '{{laravel_dir}}/auth.json'
];
$phpBinaryPath = '';
$phpFpmPath = '';
$assetsPath = '{{deploy_path}}/assets';
$isCloud = false;
$gitTty = false;
$keepReleases = 3;
$deployMode = 'production';
$resetCron = false;
$environments = ['preprod','production','staging'];
$composerOptions = '{{composer_action}} --verbose --prefer-dist --no-progress --no-interaction --no-dev --optimize-autoloader';


