<?php
namespace Deployer;

require 'recipe/laravel.php';

set('application', 'laravel-deployer-demo');
set('repository', 'https://github.com/quicocolomina/laravel-deployer-demo.git');
set('git_tty', true);
set('keep_releases', 5);

add('shared_dirs', []);
add('shared_files', []);
add('writable_dirs', []);

host('54.236.155.9')
    ->set('remote_user', 'fcol-deployer')
    ->set('identity_file', '~/.ssh/id_ed25519')
    ->set('deploy_path', '/var/www/lan-cipfpbatoi-fcol/html');

after('deploy:failed', 'deploy:unlock');
before('deploy:symlink', 'artisan:migrate');

// SOLO PRIMER DEPLOY (se borra después): aún no hay .env ni base de datos configurada
task('artisan:migrate', function () {
    writeln('Skipping artisan:migrate');
});
