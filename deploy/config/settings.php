<?php

$releaseName = date('YmdHis');
$laravelDir = '.';
$repository = 'git@bitbucket.org:ebolution/rusticaltravel-backend-api.git';
$sharedDirs = [
    '{{laravel_dir}}/storage/logs',
    '{{laravel_dir}}/_pdfs'
];
$sharedFiles = [
    '{{laravel_dir}}/.env'
];
$phpBinaryPath = '/opt/plesk/php/8.1/bin/php';
$phpFpmPath = '';
$assetsPath = '{{deploy_path}}/assets';
$isCloud = false;
$gitTty = false;
$keepReleases = 3;
$deployMode = 'production';
$resetCron = false;
$environments = ['preprod','production','staging'];
$composerOptions = '{{composer_action}} --verbose --no-interaction';


