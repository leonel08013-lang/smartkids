# SMARTKIDS ASSIST - Pruebas con PHPUnit

Este paquete contiene la versión formal en PHPUnit de las pruebas del Momento 3.

## Archivos principales

- `tests/SmartKidsMomento3PhpUnitTest.php`: contiene los 200 tests, uno por cada caso de prueba.
- `validaciones_smartkids.php`: funciones base de validación del proyecto.
- `validaciones_smartkids_todos.php`: evaluador funcional para los casos de prueba.
- `phpunit.xml`: configuración de PHPUnit.
- `composer.json`: dependencia de PHPUnit.

## Comandos

Instalar PHPUnit:

```bash
composer install
```

Ejecutar las pruebas:

```bash
vendor/bin/phpunit
```

En Windows también puedes usar:

```bash
.\vendor\bin\phpunit
```

O con Composer:

```bash
composer test
```

## Qué explicar a la docente

Como el proyecto SMARTKIDS está hecho en PHP, se usó PHPUnit como herramienta de pruebas.
Cada test usa ARRANGE, ACT y ASSERT:

- ARRANGE: se preparan los datos del caso de prueba.
- ACT: se ejecuta la función `sk_ejecutar_caso_funcional($caso)`.
- ASSERT: se valida que el caso cumpla el resultado esperado.
