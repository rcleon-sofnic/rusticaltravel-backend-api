<?php
/**
 * @category  Ebolution
 * @package   Ebolution/Magento2Deployer
 * @author    Manuel GARCÍA <manuel.garcia@ebolution.com>
 * @copyright 2021 Avanzed Cloud Develop, SL
 * @license   https://www.ebolution.com Proprietary
 */

$releaseName = date('YmdHis');
$laravelDir = '.';
$repository = 'git@bitbucket.org:ebolution/rusticaltravel-backend-api.git';
$sharedDirs = [
    '{{laravel_dir}}/pub/media',
    '{{laravel_dir}}/var',
    '{{laravel_dir}}/pub/sitemap',
    '{{laravel_dir}}/pub/wp',
    '{{laravel_dir}}/pub/pe/experience'
];
$sharedFiles = [
    '{{laravel_dir}}/.env',
    '{{laravel_dir}}/auth.json',

];
$phpBinaryPath = '';
$phpFpmPath = '';
$assetsPath = '{{deploy_path}}/assets';
$staticDeployOptions = '-f --jobs=8 ';
$isCloud = false;
$gitTty = false;
$keepReleases = 3;
$deployMode = 'production';
$resetCron = false;
$environments = ['preprod','production','staging'];
