# AGENTS.md — local_recibeexamen

Guía corta para agentes (y personas) que trabajan en este plugin. CLAUDE.md apunta aquí.

## Qué es
Plugin local de UDIMA que recibe exámenes escaneados por webservice, los guarda como entregas de tareas y genera y envía justificantes en PDF.

## Dónde vive
- Repo standalone en `~/moodles/plugins/local_recibeexamen` (GitHub SergioComeron/local_recibeExamen).
- Enlazado por symlink en `stable_405/moodle/local/recibeexamen` y `stable_502/moodle/public/local/recibeexamen`.
- En Moodle 5.x el código va bajo `public/` y `admin/cli` sigue en la raíz.
- Por el symlink, los endpoints web cargan `config.php` con `require_once(dirname($_SERVER['SCRIPT_FILENAME'], 3) . '/config.php');` (no con `__DIR__` ni `../../config.php`).

## Ramas
- Se trabaja en ramas sacadas de `dev` y se abre PR hacia `dev`. `main` es la rama por defecto y de release.

## Lint
```bash
cd ~/moodles/plugins/local_recibeexamen
composer install                         # si falta vendor/
vendor/bin/phpcs --standard=phpcs.xml
vendor/bin/phpcbf --standard=phpcs.xml   # autocorrección
```

El `phpcs.xml` desactiva las reglas de nombres de variables y MoodleInternal en `delete.php`, `listado.php` y `resend.php`.

## Tests
PHPUnit: `queue_files_test.php` y `process_exam_task_test.php`.

```bash
# Moodle 5.2 (el init está bajo public/)
cd ~/moodles/stable_502/moodle
php public/admin/tool/phpunit/cli/init.php     # solo si cambia version.php o no aparece la testsuite
vendor/bin/phpunit --testsuite local_recibeexamen_testsuite
# Moodle 4.5
cd ~/moodles/stable_405/moodle
php admin/tool/phpunit/cli/init.php
vendor/bin/phpunit --testsuite local_recibeexamen_testsuite
```

Tareas ad hoc a mano: `php admin/cli/adhoc_task.php --execute`.

Ojo: el repo tiene `core.hooksPath=hooks`, pero esa carpeta no existe, así que el pre-push no se ejecuta. Para activarlo: `git config --unset core.hooksPath && bash scripts/install-hooks.sh`.

Purgar cachés tras cambiar cadenas, plantillas o callbacks: `php admin/cli/purge_caches.php` (en la raíz del Moodle).

## Compilar
No hay AMD.

## Probar en un Moodle y sacar la prueba
- Moodle local: `~/moodles/stable_502/moodle` (5.2, como producción) y `~/moodles/stable_405/moodle` (4.5).
- Los despliegues en los Moodle de pruebas compartidos los hace Sergio; los agentes no entran en servidores.
- **Cada PR lleva una prueba visible** en el apartado «Prueba» de la plantilla: la salida de PHPUnit (y de Behat si lo hay) y, si cambia la interfaz, una captura del Moodle de pruebas con el antes y el después. Que los tests pasen no basta.

## CI
`phpunit.yml` (CI): push y PR hacia `dev` y `main`. phplint, phpcs, validate, savepoints y PHPUnit en 4.5 y 5.2. `release.yml` no se toca.

## Qué no se toca
- Todo va por PR hacia la rama de trabajo, con el CI en verde. Nada de merge ni push directo a `dev`, `main` o `master` sin el OK de Sergio.
- No subir `$plugin->version`, ni crear tags o releases, sin el OK de Sergio (dispara el upgrade y los workflows de release).
- Nada de servidores ni producción.
- Sin `Co-Authored-By` en los commits.
- No versionar un `phpunit.xml` propio si el repo no lo tiene ya (moodle-plugin-ci genera el suyo).
