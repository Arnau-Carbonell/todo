<?php
namespace Deployer;

require 'recipe/laravel.php';

// Nombre del proyecto y repositorio de donde el servidor descarga el código
set('application', 'todo');
set('repository', 'https://github.com/arnau-carbonell/todo.git');
set('branch', 'main');

// Versiones que se guardan en releases/ (para poder hacer rollback)
set('keep_releases', 5);

// Heredados de la receta de Laravel:
//   shared_dirs   = storage      (se conserva entre despliegues)
//   shared_files  = .env
//   writable_dirs = bootstrap/cache, storage (www-data puede escribir, con ACL)
add('shared_files', []);
add('shared_dirs', []);
add('writable_dirs', []);

// Servidor de despliegue
host('deployer.cipfpbatoi.es')
    ->set('remote_user', 'sa04-deployer')
    ->set('identity_file', '~/.ssh/id_ed25519')
    ->set('deploy_path', '/var/www/es-cipfpbatoi-deployer/html');

// Reiniciar php-fpm al final para limpiar la OPcache
task('reload:php-fpm', function () {
    run('sudo /usr/bin/systemctl restart php8.4-fpm');
})->desc('Reinicia php-fpm');

after('deploy', 'reload:php-fpm');

// Si el despliegue falla, quitar el bloqueo
after('deploy:failed', 'deploy:unlock');
