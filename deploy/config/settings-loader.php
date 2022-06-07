<?php

namespace Deployer;

require 'settings.php';

set('release_name', $releaseName);
set('laravel_dir', $laravelDir);
set('repository', $repository);
set('shared_dirs', $sharedDirs);
set('override_shared_dirs', $overrideSharedDirs);
set('shared_files', $sharedFiles);
set('bin/php', $phpBinaryPath);
set('php-fpm-path', $phpFpmPath);
set('assets_path', $assetsPath);
set('deploy_mode', 'production');
set('is_cloud', $isCloud);
set('git_tty', $gitTty);
set('keep_releases', $keepReleases);
set('deploy_mode', $deployMode);
set('composer_options', $composerOptions);
localhost('build');