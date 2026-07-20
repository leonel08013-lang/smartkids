<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../validaciones_smartkids_todos.php';

/**
 * SMARTKIDS ASSIST - Momento 3: Tests en código con PHPUnit.
 *
 * Este archivo convierte los casos de prueba de la ficha en pruebas ejecutables.
 * Cada método representa un CP y mantiene la estructura ARRANGE / ACT / ASSERT.
 */
final class SmartKidsMomento3PhpUnitTest extends TestCase
{
    /**
     * CP01-01 - Flujo exitoso — Iniciar sesión
     */
    public function testCP0101FlujoExitosoIniciarSesion(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP01-01
        $caso = ['codigo' => 'CP01-01', 'requerimiento' => 'RF01: Permitir el inicio de sesión de usuarios', 'escenario' => 'Flujo exitoso — Iniciar sesión', 'precondicion' => 'El usuario debe estar registrado en la tabla de usuarios del sistema.', 'accion' => 'Administrador / Profesor / Auxiliar / Directora ejecuta el flujo principal del caso de uso «Iniciar sesión» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario puede ingresar al sistema si sus datos son correctos.\nCriterio: El sistema permite el ingreso solo a usuarios registrados y autenticados.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP01-01 no cumplió el resultado esperado');
        $this->assertSame('CP01-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP01-02 - Campos vacíos (E1)
     */
    public function testCP0102CamposVaciosE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP01-02
        $caso = ['codigo' => 'CP01-02', 'requerimiento' => 'RF01: Permitir el inicio de sesión de usuarios', 'escenario' => 'Campos vacíos (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Campos vacíos.', 'accion' => 'Administrador / Profesor / Auxiliar / Directora intenta ejecutar «Iniciar sesión» bajo el escenario: Campos vacíos.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP01-02 no cumplió el resultado esperado');
        $this->assertSame('CP01-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP01-03 - correo no registrado (E2)
     */
    public function testCP0103CorreoNoRegistradoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP01-03
        $caso = ['codigo' => 'CP01-03', 'requerimiento' => 'RF01: Permitir el inicio de sesión de usuarios', 'escenario' => 'correo no registrado (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: correo no registrado.', 'accion' => 'Administrador / Profesor / Auxiliar / Directora intenta ejecutar «Iniciar sesión» bajo el escenario: correo no registrado.', 'esperado' => 'El sistema rechaza la autenticación, muestra un mensaje de error y no crea sesión.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP01-03 no cumplió el resultado esperado');
        $this->assertSame('CP01-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP01-04 - contraseña incorrecta (E3)
     */
    public function testCP0104ContrasenaIncorrectaE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP01-04
        $caso = ['codigo' => 'CP01-04', 'requerimiento' => 'RF01: Permitir el inicio de sesión de usuarios', 'escenario' => 'contraseña incorrecta (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: contraseña incorrecta.', 'accion' => 'Administrador / Profesor / Auxiliar / Directora intenta ejecutar «Iniciar sesión» bajo el escenario: contraseña incorrecta.', 'esperado' => 'El sistema rechaza la autenticación, muestra un mensaje de error y no crea sesión.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP01-04 no cumplió el resultado esperado');
        $this->assertSame('CP01-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP02-01 - Flujo exitoso — Validar credenciales
     */
    public function testCP0201FlujoExitosoValidarCredenciales(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP02-01
        $caso = ['codigo' => 'CP02-01', 'requerimiento' => 'RF02: Validar las credenciales de acceso', 'escenario' => 'Flujo exitoso — Validar credenciales', 'precondicion' => 'El usuario debe haber enviado el formulario de inicio de sesión.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Validar credenciales» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El acceso queda autorizado o rechazado según la validación.\nCriterio: Si los datos son incorrectos, el sistema no crea sesión y muestra error.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP02-01 no cumplió el resultado esperado');
        $this->assertSame('CP02-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP02-02 - Credenciales inválidas (E1)
     */
    public function testCP0202CredencialesInvalidasE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP02-02
        $caso = ['codigo' => 'CP02-02', 'requerimiento' => 'RF02: Validar las credenciales de acceso', 'escenario' => 'Credenciales inválidas (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Credenciales inválidas.', 'accion' => 'Sistema intenta ejecutar «Validar credenciales» bajo el escenario: Credenciales inválidas.', 'esperado' => 'El sistema rechaza la autenticación, muestra un mensaje de error y no crea sesión.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP02-02 no cumplió el resultado esperado');
        $this->assertSame('CP02-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP02-03 - error de conexión (E2)
     */
    public function testCP0203ErrorDeConexionE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP02-03
        $caso = ['codigo' => 'CP02-03', 'requerimiento' => 'RF02: Validar las credenciales de acceso', 'escenario' => 'error de conexión (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: error de conexión.', 'accion' => 'Sistema intenta ejecutar «Validar credenciales» bajo el escenario: error de conexión.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP02-03 no cumplió el resultado esperado');
        $this->assertSame('CP02-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP02-04 - usuario inexistente (E3)
     */
    public function testCP0204UsuarioInexistenteE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP02-04
        $caso = ['codigo' => 'CP02-04', 'requerimiento' => 'RF02: Validar las credenciales de acceso', 'escenario' => 'usuario inexistente (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: usuario inexistente.', 'accion' => 'Sistema intenta ejecutar «Validar credenciales» bajo el escenario: usuario inexistente.', 'esperado' => 'El sistema rechaza la autenticación, muestra un mensaje de error y no crea sesión.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP02-04 no cumplió el resultado esperado');
        $this->assertSame('CP02-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP03-01 - Flujo exitoso — Crear sesión
     */
    public function testCP0301FlujoExitosoCrearSesion(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP03-01
        $caso = ['codigo' => 'CP03-01', 'requerimiento' => 'RF03: Crear sesión de usuario autenticado', 'escenario' => 'Flujo exitoso — Crear sesión', 'precondicion' => 'Las credenciales del usuario deben haber sido validadas correctamente.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Crear sesión» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario queda identificado durante su navegación en el sistema.\nCriterio: La sesión debe conservar el rol y los permisos del usuario autenticado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP03-01 no cumplió el resultado esperado');
        $this->assertSame('CP03-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP03-02 - Fallo al crear sesión (E1)
     */
    public function testCP0302FalloAlCrearSesionE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP03-02
        $caso = ['codigo' => 'CP03-02', 'requerimiento' => 'RF03: Crear sesión de usuario autenticado', 'escenario' => 'Fallo al crear sesión (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Fallo al crear sesión.', 'accion' => 'Sistema intenta ejecutar «Crear sesión» bajo el escenario: Fallo al crear sesión.', 'esperado' => 'El sistema invalida el acceso, redirige al inicio de sesión y evita mostrar información interna.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP03-02 no cumplió el resultado esperado');
        $this->assertSame('CP03-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP03-03 - datos incompletos del usuario (E2)
     */
    public function testCP0303DatosIncompletosDelUsuarioE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP03-03
        $caso = ['codigo' => 'CP03-03', 'requerimiento' => 'RF03: Crear sesión de usuario autenticado', 'escenario' => 'datos incompletos del usuario (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: datos incompletos del usuario.', 'accion' => 'Sistema intenta ejecutar «Crear sesión» bajo el escenario: datos incompletos del usuario.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP03-03 no cumplió el resultado esperado');
        $this->assertSame('CP03-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP04-01 - Flujo exitoso — Acceder al dashboard
     */
    public function testCP0401FlujoExitosoAccederAlDashboard(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP04-01
        $caso = ['codigo' => 'CP04-01', 'requerimiento' => 'RF04: Redirigir al usuario al panel principal', 'escenario' => 'Flujo exitoso — Acceder al dashboard', 'precondicion' => 'El usuario debe tener una sesión activa válida.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Acceder al dashboard» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario visualiza el panel principal de SmartKids Assist.\nCriterio: Después del login correcto, el usuario debe ingresar automáticamente al dashboard.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP04-01 no cumplió el resultado esperado');
        $this->assertSame('CP04-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP04-02 - Sesión no válida (E1)
     */
    public function testCP0402SesionNoValidaE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP04-02
        $caso = ['codigo' => 'CP04-02', 'requerimiento' => 'RF04: Redirigir al usuario al panel principal', 'escenario' => 'Sesión no válida (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Sesión no válida.', 'accion' => 'Sistema intenta ejecutar «Acceder al dashboard» bajo el escenario: Sesión no válida.', 'esperado' => 'El sistema invalida el acceso, redirige al inicio de sesión y evita mostrar información interna.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP04-02 no cumplió el resultado esperado');
        $this->assertSame('CP04-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP04-03 - rol no reconocido (E2)
     */
    public function testCP0403RolNoReconocidoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP04-03
        $caso = ['codigo' => 'CP04-03', 'requerimiento' => 'RF04: Redirigir al usuario al panel principal', 'escenario' => 'rol no reconocido (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: rol no reconocido.', 'accion' => 'Sistema intenta ejecutar «Acceder al dashboard» bajo el escenario: rol no reconocido.', 'esperado' => 'El sistema bloquea la acción, redirige o informa permiso denegado y protege la información del módulo.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP04-03 no cumplió el resultado esperado');
        $this->assertSame('CP04-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP04-04 - error al cargar dashboard (E3)
     */
    public function testCP0404ErrorAlCargarDashboardE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP04-04
        $caso = ['codigo' => 'CP04-04', 'requerimiento' => 'RF04: Redirigir al usuario al panel principal', 'escenario' => 'error al cargar dashboard (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: error al cargar dashboard.', 'accion' => 'Sistema intenta ejecutar «Acceder al dashboard» bajo el escenario: error al cargar dashboard.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Después del login correcto, el usuario debe ingresar automáticamente al dashboard.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP04-04 no cumplió el resultado esperado');
        $this->assertSame('CP04-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP05-01 - Flujo exitoso — Mostrar error de acceso
     */
    public function testCP0501FlujoExitosoMostrarErrorDeAcceso(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP05-01
        $caso = ['codigo' => 'CP05-01', 'requerimiento' => 'RF05: Mostrar mensajes de error en el acceso', 'escenario' => 'Flujo exitoso — Mostrar error de acceso', 'precondicion' => 'Debe ocurrir un intento de acceso inválido o sin sesión.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Mostrar error de acceso» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario conoce el motivo por el cual no pudo ingresar.\nCriterio: El sistema debe mostrar un mensaje sin revelar información sensible.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP05-01 no cumplió el resultado esperado');
        $this->assertSame('CP05-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP05-02 - Credenciales incorrectas (E1)
     */
    public function testCP0502CredencialesIncorrectasE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP05-02
        $caso = ['codigo' => 'CP05-02', 'requerimiento' => 'RF05: Mostrar mensajes de error en el acceso', 'escenario' => 'Credenciales incorrectas (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Credenciales incorrectas.', 'accion' => 'Sistema intenta ejecutar «Mostrar error de acceso» bajo el escenario: Credenciales incorrectas.', 'esperado' => 'El sistema rechaza la autenticación, muestra un mensaje de error y no crea sesión.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP05-02 no cumplió el resultado esperado');
        $this->assertSame('CP05-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP05-03 - sesión expirada (E2)
     */
    public function testCP0503SesionExpiradaE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP05-03
        $caso = ['codigo' => 'CP05-03', 'requerimiento' => 'RF05: Mostrar mensajes de error en el acceso', 'escenario' => 'sesión expirada (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: sesión expirada.', 'accion' => 'Sistema intenta ejecutar «Mostrar error de acceso» bajo el escenario: sesión expirada.', 'esperado' => 'El sistema invalida el acceso, redirige al inicio de sesión y evita mostrar información interna.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP05-03 no cumplió el resultado esperado');
        $this->assertSame('CP05-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP05-04 - acceso directo por URL (E3)
     */
    public function testCP0504AccesoDirectoPorUrlE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP05-04
        $caso = ['codigo' => 'CP05-04', 'requerimiento' => 'RF05: Mostrar mensajes de error en el acceso', 'escenario' => 'acceso directo por URL (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: acceso directo por URL.', 'accion' => 'Sistema intenta ejecutar «Mostrar error de acceso» bajo el escenario: acceso directo por URL.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe mostrar un mensaje sin revelar información sensible.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP05-04 no cumplió el resultado esperado');
        $this->assertSame('CP05-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP06-01 - Flujo exitoso — Validar acceso interno
     */
    public function testCP0601FlujoExitosoValidarAccesoInterno(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP06-01
        $caso = ['codigo' => 'CP06-01', 'requerimiento' => 'RF06: Controlar el acceso a páginas internas', 'escenario' => 'Flujo exitoso — Validar acceso interno', 'precondicion' => 'El usuario intenta abrir una página protegida.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Validar acceso interno» usando datos válidos y permitidos por el sistema.', 'esperado' => 'Las páginas internas quedan protegidas contra accesos no permitidos.\nCriterio: Todo módulo interno debe validar sesión antes de mostrar contenido.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP06-01 no cumplió el resultado esperado');
        $this->assertSame('CP06-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP06-02 - Sesión inexistente (E1)
     */
    public function testCP0602SesionInexistenteE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP06-02
        $caso = ['codigo' => 'CP06-02', 'requerimiento' => 'RF06: Controlar el acceso a páginas internas', 'escenario' => 'Sesión inexistente (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Sesión inexistente.', 'accion' => 'Sistema intenta ejecutar «Validar acceso interno» bajo el escenario: Sesión inexistente.', 'esperado' => 'El sistema invalida el acceso, redirige al inicio de sesión y evita mostrar información interna.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP06-02 no cumplió el resultado esperado');
        $this->assertSame('CP06-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP06-03 - sesión vencida (E2)
     */
    public function testCP0603SesionVencidaE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP06-03
        $caso = ['codigo' => 'CP06-03', 'requerimiento' => 'RF06: Controlar el acceso a páginas internas', 'escenario' => 'sesión vencida (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: sesión vencida.', 'accion' => 'Sistema intenta ejecutar «Validar acceso interno» bajo el escenario: sesión vencida.', 'esperado' => 'El sistema invalida el acceso, redirige al inicio de sesión y evita mostrar información interna.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP06-03 no cumplió el resultado esperado');
        $this->assertSame('CP06-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP06-04 - acceso directo no autorizado (E3)
     */
    public function testCP0604AccesoDirectoNoAutorizadoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP06-04
        $caso = ['codigo' => 'CP06-04', 'requerimiento' => 'RF06: Controlar el acceso a páginas internas', 'escenario' => 'acceso directo no autorizado (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: acceso directo no autorizado.', 'accion' => 'Sistema intenta ejecutar «Validar acceso interno» bajo el escenario: acceso directo no autorizado.', 'esperado' => 'El sistema bloquea la acción, redirige o informa permiso denegado y protege la información del módulo.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP06-04 no cumplió el resultado esperado');
        $this->assertSame('CP06-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP07-01 - Flujo exitoso — Cerrar sesión
     */
    public function testCP0701FlujoExitosoCerrarSesion(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP07-01
        $caso = ['codigo' => 'CP07-01', 'requerimiento' => 'RF07: Cerrar sesión de manera segura', 'escenario' => 'Flujo exitoso — Cerrar sesión', 'precondicion' => 'El usuario debe haber iniciado sesión previamente.', 'accion' => 'Administrador / Profesor / Auxiliar / Directora ejecuta el flujo principal del caso de uso «Cerrar sesión» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario sale del sistema y debe iniciar sesión nuevamente para continuar.\nCriterio: Después de cerrar sesión, no debe poder ingresar a módulos internos con el botón atrás.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP07-01 no cumplió el resultado esperado');
        $this->assertSame('CP07-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP07-02 - Usuario sin sesión activa (E1)
     */
    public function testCP0702UsuarioSinSesionActivaE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP07-02
        $caso = ['codigo' => 'CP07-02', 'requerimiento' => 'RF07: Cerrar sesión de manera segura', 'escenario' => 'Usuario sin sesión activa (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Usuario sin sesión activa.', 'accion' => 'Administrador / Profesor / Auxiliar / Directora intenta ejecutar «Cerrar sesión» bajo el escenario: Usuario sin sesión activa.', 'esperado' => 'El sistema invalida el acceso, redirige al inicio de sesión y evita mostrar información interna.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP07-02 no cumplió el resultado esperado');
        $this->assertSame('CP07-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP07-03 - error al redirigir (E2)
     */
    public function testCP0703ErrorAlRedirigirE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP07-03
        $caso = ['codigo' => 'CP07-03', 'requerimiento' => 'RF07: Cerrar sesión de manera segura', 'escenario' => 'error al redirigir (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: error al redirigir.', 'accion' => 'Administrador / Profesor / Auxiliar / Directora intenta ejecutar «Cerrar sesión» bajo el escenario: error al redirigir.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Después de cerrar sesión, no debe poder ingresar a módulos internos con el botón atrás.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP07-03 no cumplió el resultado esperado');
        $this->assertSame('CP07-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP08-01 - Flujo exitoso — Gestionar menú por rol
     */
    public function testCP0801FlujoExitosoGestionarMenuPorRol(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP08-01
        $caso = ['codigo' => 'CP08-01', 'requerimiento' => 'RF08: Mostrar navegación según el rol', 'escenario' => 'Flujo exitoso — Gestionar menú por rol', 'precondicion' => 'El usuario debe haber iniciado sesión con un rol definido.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Gestionar menú por rol» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario visualiza una navegación acorde con sus permisos.\nCriterio: Un profesor no debe ver funciones exclusivas del administrador.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP08-01 no cumplió el resultado esperado');
        $this->assertSame('CP08-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP08-02 - Rol vacío (E1)
     */
    public function testCP0802RolVacioE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP08-02
        $caso = ['codigo' => 'CP08-02', 'requerimiento' => 'RF08: Mostrar navegación según el rol', 'escenario' => 'Rol vacío (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Rol vacío.', 'accion' => 'Sistema intenta ejecutar «Gestionar menú por rol» bajo el escenario: Rol vacío.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP08-02 no cumplió el resultado esperado');
        $this->assertSame('CP08-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP08-03 - rol no válido (E2)
     */
    public function testCP0803RolNoValidoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP08-03
        $caso = ['codigo' => 'CP08-03', 'requerimiento' => 'RF08: Mostrar navegación según el rol', 'escenario' => 'rol no válido (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: rol no válido.', 'accion' => 'Sistema intenta ejecutar «Gestionar menú por rol» bajo el escenario: rol no válido.', 'esperado' => 'El sistema bloquea la acción, redirige o informa permiso denegado y protege la información del módulo.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP08-03 no cumplió el resultado esperado');
        $this->assertSame('CP08-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP08-04 - intento de acceso manual (E3)
     */
    public function testCP0804IntentoDeAccesoManualE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP08-04
        $caso = ['codigo' => 'CP08-04', 'requerimiento' => 'RF08: Mostrar navegación según el rol', 'escenario' => 'intento de acceso manual (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: intento de acceso manual.', 'accion' => 'Sistema intenta ejecutar «Gestionar menú por rol» bajo el escenario: intento de acceso manual.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Un profesor no debe ver funciones exclusivas del administrador.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP08-04 no cumplió el resultado esperado');
        $this->assertSame('CP08-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP09-01 - Flujo exitoso — Registrar usuario
     */
    public function testCP0901FlujoExitosoRegistrarUsuario(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP09-01
        $caso = ['codigo' => 'CP09-01', 'requerimiento' => 'RF09: Registrar usuarios del sistema', 'escenario' => 'Flujo exitoso — Registrar usuario', 'precondicion' => 'El administrador debe haber iniciado sesión y tener permisos de gestión.', 'accion' => 'Administrador ejecuta el flujo principal del caso de uso «Registrar usuario» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El nuevo usuario queda disponible para iniciar sesión.\nCriterio: El sistema debe registrar usuarios solo con datos válidos y rol autorizado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP09-01 no cumplió el resultado esperado');
        $this->assertSame('CP09-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP09-02 - Datos inválidos (E1)
     */
    public function testCP0902DatosInvalidosE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP09-02
        $caso = ['codigo' => 'CP09-02', 'requerimiento' => 'RF09: Registrar usuarios del sistema', 'escenario' => 'Datos inválidos (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Datos inválidos.', 'accion' => 'Administrador intenta ejecutar «Registrar usuario» bajo el escenario: Datos inválidos.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe registrar usuarios solo con datos válidos y rol autorizado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP09-02 no cumplió el resultado esperado');
        $this->assertSame('CP09-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP09-03 - correo duplicado (E2)
     */
    public function testCP0903CorreoDuplicadoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP09-03
        $caso = ['codigo' => 'CP09-03', 'requerimiento' => 'RF09: Registrar usuarios del sistema', 'escenario' => 'correo duplicado (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: correo duplicado.', 'accion' => 'Administrador intenta ejecutar «Registrar usuario» bajo el escenario: correo duplicado.', 'esperado' => 'El sistema detecta la duplicidad, muestra un mensaje de advertencia y evita registrar información repetida.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP09-03 no cumplió el resultado esperado');
        $this->assertSame('CP09-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP09-04 - rol no permitido (E3)
     */
    public function testCP0904RolNoPermitidoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP09-04
        $caso = ['codigo' => 'CP09-04', 'requerimiento' => 'RF09: Registrar usuarios del sistema', 'escenario' => 'rol no permitido (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: rol no permitido.', 'accion' => 'Administrador intenta ejecutar «Registrar usuario» bajo el escenario: rol no permitido.', 'esperado' => 'El sistema bloquea la acción, redirige o informa permiso denegado y protege la información del módulo.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP09-04 no cumplió el resultado esperado');
        $this->assertSame('CP09-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP10-01 - Flujo exitoso — Validar usuario
     */
    public function testCP1001FlujoExitosoValidarUsuario(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP10-01
        $caso = ['codigo' => 'CP10-01', 'requerimiento' => 'RF10: Validar datos de usuarios institucionales', 'escenario' => 'Flujo exitoso — Validar usuario', 'precondicion' => 'El administrador debe haber completado el formulario de registro de usuario.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Validar usuario» usando datos válidos y permitidos por el sistema.', 'esperado' => 'Los datos del usuario quedan listos para ser almacenados.\nCriterio: El sistema rechaza datos de prueba, correos no institucionales o campos inválidos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP10-01 no cumplió el resultado esperado');
        $this->assertSame('CP10-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP10-02 - Correo no institucional (E1)
     */
    public function testCP1002CorreoNoInstitucionalE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP10-02
        $caso = ['codigo' => 'CP10-02', 'requerimiento' => 'RF10: Validar datos de usuarios institucionales', 'escenario' => 'Correo no institucional (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Correo no institucional.', 'accion' => 'Sistema intenta ejecutar «Validar usuario» bajo el escenario: Correo no institucional.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema rechaza datos de prueba, correos no institucionales o campos inválidos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP10-02 no cumplió el resultado esperado');
        $this->assertSame('CP10-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP10-03 - contraseña corta (E2)
     */
    public function testCP1003ContrasenaCortaE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP10-03
        $caso = ['codigo' => 'CP10-03', 'requerimiento' => 'RF10: Validar datos de usuarios institucionales', 'escenario' => 'contraseña corta (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: contraseña corta.', 'accion' => 'Sistema intenta ejecutar «Validar usuario» bajo el escenario: contraseña corta.', 'esperado' => 'El sistema rechaza la autenticación, muestra un mensaje de error y no crea sesión.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP10-03 no cumplió el resultado esperado');
        $this->assertSame('CP10-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP10-04 - nombre inválido (E3)
     */
    public function testCP1004NombreInvalidoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP10-04
        $caso = ['codigo' => 'CP10-04', 'requerimiento' => 'RF10: Validar datos de usuarios institucionales', 'escenario' => 'nombre inválido (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: nombre inválido.', 'accion' => 'Sistema intenta ejecutar «Validar usuario» bajo el escenario: nombre inválido.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema rechaza datos de prueba, correos no institucionales o campos inválidos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP10-04 no cumplió el resultado esperado');
        $this->assertSame('CP10-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP10-05 - rol incorrecto (E4)
     */
    public function testCP1005RolIncorrectoE4(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP10-05
        $caso = ['codigo' => 'CP10-05', 'requerimiento' => 'RF10: Validar datos de usuarios institucionales', 'escenario' => 'rol incorrecto (E4)', 'precondicion' => 'Debe existir o provocarse el escenario: rol incorrecto.', 'accion' => 'Sistema intenta ejecutar «Validar usuario» bajo el escenario: rol incorrecto.', 'esperado' => 'El sistema bloquea la acción, redirige o informa permiso denegado y protege la información del módulo.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP10-05 no cumplió el resultado esperado');
        $this->assertSame('CP10-05', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP11-01 - Flujo exitoso — Asignar rol
     */
    public function testCP1101FlujoExitosoAsignarRol(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP11-01
        $caso = ['codigo' => 'CP11-01', 'requerimiento' => 'RF11: Gestionar roles de usuario', 'escenario' => 'Flujo exitoso — Asignar rol', 'precondicion' => 'Debe existir un usuario en proceso de registro o gestión.', 'accion' => 'Administrador ejecuta el flujo principal del caso de uso «Asignar rol» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario opera únicamente con los permisos de su rol.\nCriterio: Cada usuario debe quedar asociado a un rol válido del sistema.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP11-01 no cumplió el resultado esperado');
        $this->assertSame('CP11-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP11-02 - Rol inexistente (E1)
     */
    public function testCP1102RolInexistenteE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP11-02
        $caso = ['codigo' => 'CP11-02', 'requerimiento' => 'RF11: Gestionar roles de usuario', 'escenario' => 'Rol inexistente (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Rol inexistente.', 'accion' => 'Administrador intenta ejecutar «Asignar rol» bajo el escenario: Rol inexistente.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Cada usuario debe quedar asociado a un rol válido del sistema.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP11-02 no cumplió el resultado esperado');
        $this->assertSame('CP11-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP11-03 - rol manipulado desde formulario (E2)
     */
    public function testCP1103RolManipuladoDesdeFormularioE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP11-03
        $caso = ['codigo' => 'CP11-03', 'requerimiento' => 'RF11: Gestionar roles de usuario', 'escenario' => 'rol manipulado desde formulario (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: rol manipulado desde formulario.', 'accion' => 'Administrador intenta ejecutar «Asignar rol» bajo el escenario: rol manipulado desde formulario.', 'esperado' => 'El sistema bloquea la acción, redirige o informa permiso denegado y protege la información del módulo.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP11-03 no cumplió el resultado esperado');
        $this->assertSame('CP11-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP11-04 - permisos no coincidentes (E3)
     */
    public function testCP1104PermisosNoCoincidentesE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP11-04
        $caso = ['codigo' => 'CP11-04', 'requerimiento' => 'RF11: Gestionar roles de usuario', 'escenario' => 'permisos no coincidentes (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: permisos no coincidentes.', 'accion' => 'Administrador intenta ejecutar «Asignar rol» bajo el escenario: permisos no coincidentes.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Cada usuario debe quedar asociado a un rol válido del sistema.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP11-04 no cumplió el resultado esperado');
        $this->assertSame('CP11-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP12-01 - Flujo exitoso — Asignar sección
     */
    public function testCP1201FlujoExitosoAsignarSeccion(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP12-01
        $caso = ['codigo' => 'CP12-01', 'requerimiento' => 'RF12: Asignar sección a profesores', 'escenario' => 'Flujo exitoso — Asignar sección', 'precondicion' => 'El usuario registrado debe tener rol profesor.', 'accion' => 'Administrador ejecuta el flujo principal del caso de uso «Asignar sección» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El profesor queda limitado a la sección asignada.\nCriterio: Un profesor solo debe gestionar asistencia de su sección.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP12-01 no cumplió el resultado esperado');
        $this->assertSame('CP12-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP12-02 - Sección vacía (E1)
     */
    public function testCP1202SeccionVaciaE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP12-02
        $caso = ['codigo' => 'CP12-02', 'requerimiento' => 'RF12: Asignar sección a profesores', 'escenario' => 'Sección vacía (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Sección vacía.', 'accion' => 'Administrador intenta ejecutar «Asignar sección» bajo el escenario: Sección vacía.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP12-02 no cumplió el resultado esperado');
        $this->assertSame('CP12-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP12-03 - sección no válida (E2)
     */
    public function testCP1203SeccionNoValidaE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP12-03
        $caso = ['codigo' => 'CP12-03', 'requerimiento' => 'RF12: Asignar sección a profesores', 'escenario' => 'sección no válida (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: sección no válida.', 'accion' => 'Administrador intenta ejecutar «Asignar sección» bajo el escenario: sección no válida.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Un profesor solo debe gestionar asistencia de su sección.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP12-03 no cumplió el resultado esperado');
        $this->assertSame('CP12-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP12-04 - usuario sin rol profesor (E3)
     */
    public function testCP1204UsuarioSinRolProfesorE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP12-04
        $caso = ['codigo' => 'CP12-04', 'requerimiento' => 'RF12: Asignar sección a profesores', 'escenario' => 'usuario sin rol profesor (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: usuario sin rol profesor.', 'accion' => 'Administrador intenta ejecutar «Asignar sección» bajo el escenario: usuario sin rol profesor.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Un profesor solo debe gestionar asistencia de su sección.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP12-04 no cumplió el resultado esperado');
        $this->assertSame('CP12-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP13-01 - Flujo exitoso — Registrar auxiliar
     */
    public function testCP1301FlujoExitosoRegistrarAuxiliar(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP13-01
        $caso = ['codigo' => 'CP13-01', 'requerimiento' => 'RF13: Registrar auxiliares del sistema', 'escenario' => 'Flujo exitoso — Registrar auxiliar', 'precondicion' => 'El administrador debe acceder al módulo de gestión de usuarios.', 'accion' => 'Administrador ejecuta el flujo principal del caso de uso «Registrar auxiliar» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El auxiliar queda registrado con permisos administrativos limitados.\nCriterio: El auxiliar puede apoyar gestión estudiantil pero no registrar asistencia.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP13-01 no cumplió el resultado esperado');
        $this->assertSame('CP13-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP13-02 - Datos inválidos (E1)
     */
    public function testCP1302DatosInvalidosE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP13-02
        $caso = ['codigo' => 'CP13-02', 'requerimiento' => 'RF13: Registrar auxiliares del sistema', 'escenario' => 'Datos inválidos (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Datos inválidos.', 'accion' => 'Administrador intenta ejecutar «Registrar auxiliar» bajo el escenario: Datos inválidos.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El auxiliar puede apoyar gestión estudiantil pero no registrar asistencia.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP13-02 no cumplió el resultado esperado');
        $this->assertSame('CP13-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP13-03 - correo duplicado (E2)
     */
    public function testCP1303CorreoDuplicadoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP13-03
        $caso = ['codigo' => 'CP13-03', 'requerimiento' => 'RF13: Registrar auxiliares del sistema', 'escenario' => 'correo duplicado (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: correo duplicado.', 'accion' => 'Administrador intenta ejecutar «Registrar auxiliar» bajo el escenario: correo duplicado.', 'esperado' => 'El sistema detecta la duplicidad, muestra un mensaje de advertencia y evita registrar información repetida.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP13-03 no cumplió el resultado esperado');
        $this->assertSame('CP13-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP13-04 - rol no autorizado (E3)
     */
    public function testCP1304RolNoAutorizadoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP13-04
        $caso = ['codigo' => 'CP13-04', 'requerimiento' => 'RF13: Registrar auxiliares del sistema', 'escenario' => 'rol no autorizado (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: rol no autorizado.', 'accion' => 'Administrador intenta ejecutar «Registrar auxiliar» bajo el escenario: rol no autorizado.', 'esperado' => 'El sistema bloquea la acción, redirige o informa permiso denegado y protege la información del módulo.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP13-04 no cumplió el resultado esperado');
        $this->assertSame('CP13-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP14-01 - Flujo exitoso — Registrar directora
     */
    public function testCP1401FlujoExitosoRegistrarDirectora(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP14-01
        $caso = ['codigo' => 'CP14-01', 'requerimiento' => 'RF14: Registrar una directora institucional', 'escenario' => 'Flujo exitoso — Registrar directora', 'precondicion' => 'No debe existir una directora registrada previamente o debe respetarse la regla institucional.', 'accion' => 'Administrador ejecuta el flujo principal del caso de uso «Registrar directora» usando datos válidos y permitidos por el sistema.', 'esperado' => 'La directora queda habilitada para consultar información del sistema.\nCriterio: El sistema debe impedir el registro de más de una directora si la regla está activa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP14-01 no cumplió el resultado esperado');
        $this->assertSame('CP14-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP14-02 - Ya existe directora registrada (E1)
     */
    public function testCP1402YaExisteDirectoraRegistradaE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP14-02
        $caso = ['codigo' => 'CP14-02', 'requerimiento' => 'RF14: Registrar una directora institucional', 'escenario' => 'Ya existe directora registrada (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Ya existe directora registrada.', 'accion' => 'Administrador intenta ejecutar «Registrar directora» bajo el escenario: Ya existe directora registrada.', 'esperado' => 'El sistema detecta la duplicidad, muestra un mensaje de advertencia y evita registrar información repetida.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP14-02 no cumplió el resultado esperado');
        $this->assertSame('CP14-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP14-03 - datos incompletos (E2)
     */
    public function testCP1403DatosIncompletosE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP14-03
        $caso = ['codigo' => 'CP14-03', 'requerimiento' => 'RF14: Registrar una directora institucional', 'escenario' => 'datos incompletos (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: datos incompletos.', 'accion' => 'Administrador intenta ejecutar «Registrar directora» bajo el escenario: datos incompletos.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP14-03 no cumplió el resultado esperado');
        $this->assertSame('CP14-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP14-04 - correo inválido (E3)
     */
    public function testCP1404CorreoInvalidoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP14-04
        $caso = ['codigo' => 'CP14-04', 'requerimiento' => 'RF14: Registrar una directora institucional', 'escenario' => 'correo inválido (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: correo inválido.', 'accion' => 'Administrador intenta ejecutar «Registrar directora» bajo el escenario: correo inválido.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe impedir el registro de más de una directora si la regla está activa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP14-04 no cumplió el resultado esperado');
        $this->assertSame('CP14-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP15-01 - Flujo exitoso — Listar usuarios
     */
    public function testCP1501FlujoExitosoListarUsuarios(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP15-01
        $caso = ['codigo' => 'CP15-01', 'requerimiento' => 'RF15: Visualizar usuarios registrados', 'escenario' => 'Flujo exitoso — Listar usuarios', 'precondicion' => 'Deben existir usuarios registrados en la base de datos.', 'accion' => 'Administrador ejecuta el flujo principal del caso de uso «Listar usuarios» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El administrador puede revisar los usuarios activos del sistema.\nCriterio: La lista debe mostrar nombre, correo, rol y sección cuando corresponda.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP15-01 no cumplió el resultado esperado');
        $this->assertSame('CP15-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP15-02 - No existen usuarios (E1)
     */
    public function testCP1502NoExistenUsuariosE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP15-02
        $caso = ['codigo' => 'CP15-02', 'requerimiento' => 'RF15: Visualizar usuarios registrados', 'escenario' => 'No existen usuarios (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: No existen usuarios.', 'accion' => 'Administrador intenta ejecutar «Listar usuarios» bajo el escenario: No existen usuarios.', 'esperado' => 'El sistema muestra una lista vacía o aviso informativo sin generar errores ni datos incorrectos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP15-02 no cumplió el resultado esperado');
        $this->assertSame('CP15-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP15-03 - error de consulta (E2)
     */
    public function testCP1503ErrorDeConsultaE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP15-03
        $caso = ['codigo' => 'CP15-03', 'requerimiento' => 'RF15: Visualizar usuarios registrados', 'escenario' => 'error de consulta (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: error de consulta.', 'accion' => 'Administrador intenta ejecutar «Listar usuarios» bajo el escenario: error de consulta.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP15-03 no cumplió el resultado esperado');
        $this->assertSame('CP15-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP15-04 - usuario sin rol (E3)
     */
    public function testCP1504UsuarioSinRolE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP15-04
        $caso = ['codigo' => 'CP15-04', 'requerimiento' => 'RF15: Visualizar usuarios registrados', 'escenario' => 'usuario sin rol (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: usuario sin rol.', 'accion' => 'Administrador intenta ejecutar «Listar usuarios» bajo el escenario: usuario sin rol.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: La lista debe mostrar nombre, correo, rol y sección cuando corresponda.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP15-04 no cumplió el resultado esperado');
        $this->assertSame('CP15-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP16-01 - Flujo exitoso — Eliminar usuario
     */
    public function testCP1601FlujoExitosoEliminarUsuario(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP16-01
        $caso = ['codigo' => 'CP16-01', 'requerimiento' => 'RF16: Eliminar usuarios con restricciones', 'escenario' => 'Flujo exitoso — Eliminar usuario', 'precondicion' => 'El usuario que será eliminado debe existir y no ser una cuenta protegida.', 'accion' => 'Administrador ejecuta el flujo principal del caso de uso «Eliminar usuario» usando datos válidos y permitidos por el sistema.', 'esperado' => 'La cuenta seleccionada deja de estar disponible para iniciar sesión.\nCriterio: El sistema debe impedir eliminar cuentas protegidas o no autorizadas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP16-01 no cumplió el resultado esperado');
        $this->assertSame('CP16-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP16-02 - Intento de eliminar administrador (E1)
     */
    public function testCP1602IntentoDeEliminarAdministradorE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP16-02
        $caso = ['codigo' => 'CP16-02', 'requerimiento' => 'RF16: Eliminar usuarios con restricciones', 'escenario' => 'Intento de eliminar administrador (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Intento de eliminar administrador.', 'accion' => 'Administrador intenta ejecutar «Eliminar usuario» bajo el escenario: Intento de eliminar administrador.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe impedir eliminar cuentas protegidas o no autorizadas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP16-02 no cumplió el resultado esperado');
        $this->assertSame('CP16-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP16-03 - usuario inexistente (E2)
     */
    public function testCP1603UsuarioInexistenteE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP16-03
        $caso = ['codigo' => 'CP16-03', 'requerimiento' => 'RF16: Eliminar usuarios con restricciones', 'escenario' => 'usuario inexistente (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: usuario inexistente.', 'accion' => 'Administrador intenta ejecutar «Eliminar usuario» bajo el escenario: usuario inexistente.', 'esperado' => 'El sistema rechaza la autenticación, muestra un mensaje de error y no crea sesión.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP16-03 no cumplió el resultado esperado');
        $this->assertSame('CP16-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP16-04 - falta de permiso (E3)
     */
    public function testCP1604FaltaDePermisoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP16-04
        $caso = ['codigo' => 'CP16-04', 'requerimiento' => 'RF16: Eliminar usuarios con restricciones', 'escenario' => 'falta de permiso (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: falta de permiso.', 'accion' => 'Administrador intenta ejecutar «Eliminar usuario» bajo el escenario: falta de permiso.', 'esperado' => 'El sistema bloquea la acción, redirige o informa permiso denegado y protege la información del módulo.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP16-04 no cumplió el resultado esperado');
        $this->assertSame('CP16-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP17-01 - Flujo exitoso — Registrar estudiante
     */
    public function testCP1701FlujoExitosoRegistrarEstudiante(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP17-01
        $caso = ['codigo' => 'CP17-01', 'requerimiento' => 'RF17: Registrar estudiantes', 'escenario' => 'Flujo exitoso — Registrar estudiante', 'precondicion' => 'El usuario debe tener permisos de gestión estudiantil.', 'accion' => 'Administrador / Auxiliar ejecuta el flujo principal del caso de uso «Registrar estudiante» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El estudiante queda registrado en el sistema.\nCriterio: El estudiante debe aparecer en la lista de su grado después del registro.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP17-01 no cumplió el resultado esperado');
        $this->assertSame('CP17-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP17-02 - Campos inválidos (E1)
     */
    public function testCP1702CamposInvalidosE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP17-02
        $caso = ['codigo' => 'CP17-02', 'requerimiento' => 'RF17: Registrar estudiantes', 'escenario' => 'Campos inválidos (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Campos inválidos.', 'accion' => 'Administrador / Auxiliar intenta ejecutar «Registrar estudiante» bajo el escenario: Campos inválidos.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El estudiante debe aparecer en la lista de su grado después del registro.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP17-02 no cumplió el resultado esperado');
        $this->assertSame('CP17-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP17-03 - grado no permitido (E2)
     */
    public function testCP1703GradoNoPermitidoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP17-03
        $caso = ['codigo' => 'CP17-03', 'requerimiento' => 'RF17: Registrar estudiantes', 'escenario' => 'grado no permitido (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: grado no permitido.', 'accion' => 'Administrador / Auxiliar intenta ejecutar «Registrar estudiante» bajo el escenario: grado no permitido.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El estudiante debe aparecer en la lista de su grado después del registro.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP17-03 no cumplió el resultado esperado');
        $this->assertSame('CP17-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP17-04 - error al guardar (E3)
     */
    public function testCP1704ErrorAlGuardarE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP17-04
        $caso = ['codigo' => 'CP17-04', 'requerimiento' => 'RF17: Registrar estudiantes', 'escenario' => 'error al guardar (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: error al guardar.', 'accion' => 'Administrador / Auxiliar intenta ejecutar «Registrar estudiante» bajo el escenario: error al guardar.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP17-04 no cumplió el resultado esperado');
        $this->assertSame('CP17-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP18-01 - Flujo exitoso — Validar estudiante
     */
    public function testCP1801FlujoExitosoValidarEstudiante(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP18-01
        $caso = ['codigo' => 'CP18-01', 'requerimiento' => 'RF18: Validar información del estudiante', 'escenario' => 'Flujo exitoso — Validar estudiante', 'precondicion' => 'El formulario de estudiante debe estar completo o en proceso de edición.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Validar estudiante» usando datos válidos y permitidos por el sistema.', 'esperado' => 'Solo se permite guardar información estudiantil válida.\nCriterio: El sistema debe rechazar cualquier registro con datos no permitidos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP18-01 no cumplió el resultado esperado');
        $this->assertSame('CP18-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP18-02 - Números en nombres (E1)
     */
    public function testCP1802NumerosEnNombresE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP18-02
        $caso = ['codigo' => 'CP18-02', 'requerimiento' => 'RF18: Validar información del estudiante', 'escenario' => 'Números en nombres (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Números en nombres.', 'accion' => 'Sistema intenta ejecutar «Validar estudiante» bajo el escenario: Números en nombres.', 'esperado' => 'El sistema informa que el contacto no es válido o no está disponible y separa el caso para seguimiento.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP18-02 no cumplió el resultado esperado');
        $this->assertSame('CP18-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP18-03 - edad fuera de rango (E2)
     */
    public function testCP1803EdadFueraDeRangoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP18-03
        $caso = ['codigo' => 'CP18-03', 'requerimiento' => 'RF18: Validar información del estudiante', 'escenario' => 'edad fuera de rango (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: edad fuera de rango.', 'accion' => 'Sistema intenta ejecutar «Validar estudiante» bajo el escenario: edad fuera de rango.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe rechazar cualquier registro con datos no permitidos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP18-03 no cumplió el resultado esperado');
        $this->assertSame('CP18-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP18-04 - grado inválido (E3)
     */
    public function testCP1804GradoInvalidoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP18-04
        $caso = ['codigo' => 'CP18-04', 'requerimiento' => 'RF18: Validar información del estudiante', 'escenario' => 'grado inválido (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: grado inválido.', 'accion' => 'Sistema intenta ejecutar «Validar estudiante» bajo el escenario: grado inválido.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe rechazar cualquier registro con datos no permitidos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP18-04 no cumplió el resultado esperado');
        $this->assertSame('CP18-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP18-05 - WhatsApp incorrecto (E4)
     */
    public function testCP1805WhatsappIncorrectoE4(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP18-05
        $caso = ['codigo' => 'CP18-05', 'requerimiento' => 'RF18: Validar información del estudiante', 'escenario' => 'WhatsApp incorrecto (E4)', 'precondicion' => 'Debe existir o provocarse el escenario: WhatsApp incorrecto.', 'accion' => 'Sistema intenta ejecutar «Validar estudiante» bajo el escenario: WhatsApp incorrecto.', 'esperado' => 'El sistema informa que el contacto no es válido o no está disponible y separa el caso para seguimiento.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP18-05 no cumplió el resultado esperado');
        $this->assertSame('CP18-05', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP19-01 - Flujo exitoso — Registrar contacto
     */
    public function testCP1901FlujoExitosoRegistrarContacto(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP19-01
        $caso = ['codigo' => 'CP19-01', 'requerimiento' => 'RF19: Registrar contacto del padre o apoderado', 'escenario' => 'Flujo exitoso — Registrar contacto', 'precondicion' => 'El estudiante debe estar en registro o edición.', 'accion' => 'Administrador / Auxiliar ejecuta el flujo principal del caso de uso «Registrar contacto» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El contacto queda disponible para el módulo de notificaciones.\nCriterio: El sistema debe aceptar solo números válidos para comunicación por WhatsApp.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP19-01 no cumplió el resultado esperado');
        $this->assertSame('CP19-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP19-02 - Número incompleto (E1)
     */
    public function testCP1902NumeroIncompletoE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP19-02
        $caso = ['codigo' => 'CP19-02', 'requerimiento' => 'RF19: Registrar contacto del padre o apoderado', 'escenario' => 'Número incompleto (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Número incompleto.', 'accion' => 'Administrador / Auxiliar intenta ejecutar «Registrar contacto» bajo el escenario: Número incompleto.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP19-02 no cumplió el resultado esperado');
        $this->assertSame('CP19-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP19-03 - formato inválido (E2)
     */
    public function testCP1903FormatoInvalidoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP19-03
        $caso = ['codigo' => 'CP19-03', 'requerimiento' => 'RF19: Registrar contacto del padre o apoderado', 'escenario' => 'formato inválido (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: formato inválido.', 'accion' => 'Administrador / Auxiliar intenta ejecutar «Registrar contacto» bajo el escenario: formato inválido.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe aceptar solo números válidos para comunicación por WhatsApp.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP19-03 no cumplió el resultado esperado');
        $this->assertSame('CP19-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP19-04 - campo vacío cuando sea requerido (E3)
     */
    public function testCP1904CampoVacioCuandoSeaRequeridoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP19-04
        $caso = ['codigo' => 'CP19-04', 'requerimiento' => 'RF19: Registrar contacto del padre o apoderado', 'escenario' => 'campo vacío cuando sea requerido (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: campo vacío cuando sea requerido.', 'accion' => 'Administrador / Auxiliar intenta ejecutar «Registrar contacto» bajo el escenario: campo vacío cuando sea requerido.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP19-04 no cumplió el resultado esperado');
        $this->assertSame('CP19-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP20-01 - Flujo exitoso — Listar estudiantes por grado
     */
    public function testCP2001FlujoExitosoListarEstudiantesPorGrado(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP20-01
        $caso = ['codigo' => 'CP20-01', 'requerimiento' => 'RF20: Visualizar estudiantes por grado', 'escenario' => 'Flujo exitoso — Listar estudiantes por grado', 'precondicion' => 'Deben existir estudiantes registrados en el sistema.', 'accion' => 'Administrador / Auxiliar / Profesor / Directora ejecuta el flujo principal del caso de uso «Listar estudiantes por grado» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario visualiza la nómina del grado seleccionado.\nCriterio: La lista debe mostrar solo estudiantes del grado filtrado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP20-01 no cumplió el resultado esperado');
        $this->assertSame('CP20-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP20-02 - Grado sin estudiantes (E1)
     */
    public function testCP2002GradoSinEstudiantesE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP20-02
        $caso = ['codigo' => 'CP20-02', 'requerimiento' => 'RF20: Visualizar estudiantes por grado', 'escenario' => 'Grado sin estudiantes (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Grado sin estudiantes.', 'accion' => 'Administrador / Auxiliar / Profesor / Directora intenta ejecutar «Listar estudiantes por grado» bajo el escenario: Grado sin estudiantes.', 'esperado' => 'El sistema muestra una lista vacía o aviso informativo sin generar errores ni datos incorrectos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP20-02 no cumplió el resultado esperado');
        $this->assertSame('CP20-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP20-03 - grado inválido (E2)
     */
    public function testCP2003GradoInvalidoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP20-03
        $caso = ['codigo' => 'CP20-03', 'requerimiento' => 'RF20: Visualizar estudiantes por grado', 'escenario' => 'grado inválido (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: grado inválido.', 'accion' => 'Administrador / Auxiliar / Profesor / Directora intenta ejecutar «Listar estudiantes por grado» bajo el escenario: grado inválido.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: La lista debe mostrar solo estudiantes del grado filtrado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP20-03 no cumplió el resultado esperado');
        $this->assertSame('CP20-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP20-04 - error de consulta (E3)
     */
    public function testCP2004ErrorDeConsultaE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP20-04
        $caso = ['codigo' => 'CP20-04', 'requerimiento' => 'RF20: Visualizar estudiantes por grado', 'escenario' => 'error de consulta (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: error de consulta.', 'accion' => 'Administrador / Auxiliar / Profesor / Directora intenta ejecutar «Listar estudiantes por grado» bajo el escenario: error de consulta.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP20-04 no cumplió el resultado esperado');
        $this->assertSame('CP20-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP21-01 - Flujo exitoso — Consultar estudiante
     */
    public function testCP2101FlujoExitosoConsultarEstudiante(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP21-01
        $caso = ['codigo' => 'CP21-01', 'requerimiento' => 'RF21: Consultar información individual del estudiante', 'escenario' => 'Flujo exitoso — Consultar estudiante', 'precondicion' => 'El estudiante debe existir en la base de datos.', 'accion' => 'Usuario autorizado ejecuta el flujo principal del caso de uso «Consultar estudiante» usando datos válidos y permitidos por el sistema.', 'esperado' => 'La información individual queda disponible para revisión.\nCriterio: El sistema debe mostrar los datos correctos del estudiante seleccionado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP21-01 no cumplió el resultado esperado');
        $this->assertSame('CP21-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP21-02 - Estudiante inexistente (E1)
     */
    public function testCP2102EstudianteInexistenteE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP21-02
        $caso = ['codigo' => 'CP21-02', 'requerimiento' => 'RF21: Consultar información individual del estudiante', 'escenario' => 'Estudiante inexistente (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Estudiante inexistente.', 'accion' => 'Usuario autorizado intenta ejecutar «Consultar estudiante» bajo el escenario: Estudiante inexistente.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe mostrar los datos correctos del estudiante seleccionado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP21-02 no cumplió el resultado esperado');
        $this->assertSame('CP21-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP21-03 - falta de permiso (E2)
     */
    public function testCP2103FaltaDePermisoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP21-03
        $caso = ['codigo' => 'CP21-03', 'requerimiento' => 'RF21: Consultar información individual del estudiante', 'escenario' => 'falta de permiso (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: falta de permiso.', 'accion' => 'Usuario autorizado intenta ejecutar «Consultar estudiante» bajo el escenario: falta de permiso.', 'esperado' => 'El sistema bloquea la acción, redirige o informa permiso denegado y protege la información del módulo.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP21-03 no cumplió el resultado esperado');
        $this->assertSame('CP21-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP21-04 - error de lectura (E3)
     */
    public function testCP2104ErrorDeLecturaE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP21-04
        $caso = ['codigo' => 'CP21-04', 'requerimiento' => 'RF21: Consultar información individual del estudiante', 'escenario' => 'error de lectura (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: error de lectura.', 'accion' => 'Usuario autorizado intenta ejecutar «Consultar estudiante» bajo el escenario: error de lectura.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP21-04 no cumplió el resultado esperado');
        $this->assertSame('CP21-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP22-01 - Flujo exitoso — Editar estudiante
     */
    public function testCP2201FlujoExitosoEditarEstudiante(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP22-01
        $caso = ['codigo' => 'CP22-01', 'requerimiento' => 'RF22: Editar información de estudiantes', 'escenario' => 'Flujo exitoso — Editar estudiante', 'precondicion' => 'El estudiante debe existir y el usuario debe tener permisos de edición.', 'accion' => 'Administrador / Auxiliar ejecuta el flujo principal del caso de uso «Editar estudiante» usando datos válidos y permitidos por el sistema.', 'esperado' => 'Los datos del estudiante quedan actualizados correctamente.\nCriterio: La edición solo debe guardarse si todos los campos cumplen las validaciones.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP22-01 no cumplió el resultado esperado');
        $this->assertSame('CP22-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP22-02 - Datos inválidos (E1)
     */
    public function testCP2202DatosInvalidosE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP22-02
        $caso = ['codigo' => 'CP22-02', 'requerimiento' => 'RF22: Editar información de estudiantes', 'escenario' => 'Datos inválidos (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Datos inválidos.', 'accion' => 'Administrador / Auxiliar intenta ejecutar «Editar estudiante» bajo el escenario: Datos inválidos.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: La edición solo debe guardarse si todos los campos cumplen las validaciones.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP22-02 no cumplió el resultado esperado');
        $this->assertSame('CP22-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP22-03 - estudiante no encontrado (E2)
     */
    public function testCP2203EstudianteNoEncontradoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP22-03
        $caso = ['codigo' => 'CP22-03', 'requerimiento' => 'RF22: Editar información de estudiantes', 'escenario' => 'estudiante no encontrado (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: estudiante no encontrado.', 'accion' => 'Administrador / Auxiliar intenta ejecutar «Editar estudiante» bajo el escenario: estudiante no encontrado.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: La edición solo debe guardarse si todos los campos cumplen las validaciones.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP22-03 no cumplió el resultado esperado');
        $this->assertSame('CP22-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP22-04 - error al actualizar (E3)
     */
    public function testCP2204ErrorAlActualizarE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP22-04
        $caso = ['codigo' => 'CP22-04', 'requerimiento' => 'RF22: Editar información de estudiantes', 'escenario' => 'error al actualizar (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: error al actualizar.', 'accion' => 'Administrador / Auxiliar intenta ejecutar «Editar estudiante» bajo el escenario: error al actualizar.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP22-04 no cumplió el resultado esperado');
        $this->assertSame('CP22-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP23-01 - Flujo exitoso — Eliminar estudiante
     */
    public function testCP2301FlujoExitosoEliminarEstudiante(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP23-01
        $caso = ['codigo' => 'CP23-01', 'requerimiento' => 'RF23: Eliminar estudiantes registrados', 'escenario' => 'Flujo exitoso — Eliminar estudiante', 'precondicion' => 'El estudiante debe existir y el usuario debe ser administrador.', 'accion' => 'Administrador ejecuta el flujo principal del caso de uso «Eliminar estudiante» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El estudiante deja de aparecer en las listas del sistema.\nCriterio: Solo el administrador debe poder eliminar estudiantes.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP23-01 no cumplió el resultado esperado');
        $this->assertSame('CP23-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP23-02 - Falta de permiso (E1)
     */
    public function testCP2302FaltaDePermisoE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP23-02
        $caso = ['codigo' => 'CP23-02', 'requerimiento' => 'RF23: Eliminar estudiantes registrados', 'escenario' => 'Falta de permiso (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Falta de permiso.', 'accion' => 'Administrador intenta ejecutar «Eliminar estudiante» bajo el escenario: Falta de permiso.', 'esperado' => 'El sistema bloquea la acción, redirige o informa permiso denegado y protege la información del módulo.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP23-02 no cumplió el resultado esperado');
        $this->assertSame('CP23-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP23-03 - estudiante inexistente (E2)
     */
    public function testCP2303EstudianteInexistenteE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP23-03
        $caso = ['codigo' => 'CP23-03', 'requerimiento' => 'RF23: Eliminar estudiantes registrados', 'escenario' => 'estudiante inexistente (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: estudiante inexistente.', 'accion' => 'Administrador intenta ejecutar «Eliminar estudiante» bajo el escenario: estudiante inexistente.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Solo el administrador debe poder eliminar estudiantes.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP23-03 no cumplió el resultado esperado');
        $this->assertSame('CP23-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP23-04 - error en eliminación (E3)
     */
    public function testCP2304ErrorEnEliminacionE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP23-04
        $caso = ['codigo' => 'CP23-04', 'requerimiento' => 'RF23: Eliminar estudiantes registrados', 'escenario' => 'error en eliminación (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: error en eliminación.', 'accion' => 'Administrador intenta ejecutar «Eliminar estudiante» bajo el escenario: error en eliminación.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP23-04 no cumplió el resultado esperado');
        $this->assertSame('CP23-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP24-01 - Flujo exitoso — Controlar gestión estudiantil
     */
    public function testCP2401FlujoExitosoControlarGestionEstudiantil(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP24-01
        $caso = ['codigo' => 'CP24-01', 'requerimiento' => 'RF24: Proteger la gestión de estudiantes por rol', 'escenario' => 'Flujo exitoso — Controlar gestión estudiantil', 'precondicion' => 'El usuario debe intentar acceder a una acción de gestión estudiantil.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Controlar gestión estudiantil» usando datos válidos y permitidos por el sistema.', 'esperado' => 'La información estudiantil queda protegida.\nCriterio: Solo administrador y auxiliar pueden gestionar estudiantes.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP24-01 no cumplió el resultado esperado');
        $this->assertSame('CP24-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP24-02 - Profesor intenta editar (E1)
     */
    public function testCP2402ProfesorIntentaEditarE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP24-02
        $caso = ['codigo' => 'CP24-02', 'requerimiento' => 'RF24: Proteger la gestión de estudiantes por rol', 'escenario' => 'Profesor intenta editar (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Profesor intenta editar.', 'accion' => 'Sistema intenta ejecutar «Controlar gestión estudiantil» bajo el escenario: Profesor intenta editar.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Solo administrador y auxiliar pueden gestionar estudiantes.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP24-02 no cumplió el resultado esperado');
        $this->assertSame('CP24-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP24-03 - directora intenta registrar (E2)
     */
    public function testCP2403DirectoraIntentaRegistrarE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP24-03
        $caso = ['codigo' => 'CP24-03', 'requerimiento' => 'RF24: Proteger la gestión de estudiantes por rol', 'escenario' => 'directora intenta registrar (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: directora intenta registrar.', 'accion' => 'Sistema intenta ejecutar «Controlar gestión estudiantil» bajo el escenario: directora intenta registrar.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Solo administrador y auxiliar pueden gestionar estudiantes.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP24-03 no cumplió el resultado esperado');
        $this->assertSame('CP24-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP24-04 - sesión inválida (E3)
     */
    public function testCP2404SesionInvalidaE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP24-04
        $caso = ['codigo' => 'CP24-04', 'requerimiento' => 'RF24: Proteger la gestión de estudiantes por rol', 'escenario' => 'sesión inválida (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: sesión inválida.', 'accion' => 'Sistema intenta ejecutar «Controlar gestión estudiantil» bajo el escenario: sesión inválida.', 'esperado' => 'El sistema invalida el acceso, redirige al inicio de sesión y evita mostrar información interna.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP24-04 no cumplió el resultado esperado');
        $this->assertSame('CP24-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP25-01 - Flujo exitoso — Cargar nómina de asistencia
     */
    public function testCP2501FlujoExitosoCargarNominaDeAsistencia(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP25-01
        $caso = ['codigo' => 'CP25-01', 'requerimiento' => 'RF25: Cargar lista para registro de asistencia', 'escenario' => 'Flujo exitoso — Cargar nómina de asistencia', 'precondicion' => 'Debe existir una fecha y una sección seleccionada o asignada.', 'accion' => 'Profesor / Administrador ejecuta el flujo principal del caso de uso «Cargar nómina de asistencia» usando datos válidos y permitidos por el sistema.', 'esperado' => 'La lista queda preparada para registrar asistencia.\nCriterio: El sistema debe mostrar solo los alumnos que correspondan a la sección.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP25-01 no cumplió el resultado esperado');
        $this->assertSame('CP25-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP25-02 - Sección sin estudiantes (E1)
     */
    public function testCP2502SeccionSinEstudiantesE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP25-02
        $caso = ['codigo' => 'CP25-02', 'requerimiento' => 'RF25: Cargar lista para registro de asistencia', 'escenario' => 'Sección sin estudiantes (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Sección sin estudiantes.', 'accion' => 'Profesor / Administrador intenta ejecutar «Cargar nómina de asistencia» bajo el escenario: Sección sin estudiantes.', 'esperado' => 'El sistema muestra una lista vacía o aviso informativo sin generar errores ni datos incorrectos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP25-02 no cumplió el resultado esperado');
        $this->assertSame('CP25-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP25-03 - profesor sin sección (E2)
     */
    public function testCP2503ProfesorSinSeccionE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP25-03
        $caso = ['codigo' => 'CP25-03', 'requerimiento' => 'RF25: Cargar lista para registro de asistencia', 'escenario' => 'profesor sin sección (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: profesor sin sección.', 'accion' => 'Profesor / Administrador intenta ejecutar «Cargar nómina de asistencia» bajo el escenario: profesor sin sección.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe mostrar solo los alumnos que correspondan a la sección.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP25-03 no cumplió el resultado esperado');
        $this->assertSame('CP25-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP25-04 - error de consulta (E3)
     */
    public function testCP2504ErrorDeConsultaE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP25-04
        $caso = ['codigo' => 'CP25-04', 'requerimiento' => 'RF25: Cargar lista para registro de asistencia', 'escenario' => 'error de consulta (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: error de consulta.', 'accion' => 'Profesor / Administrador intenta ejecutar «Cargar nómina de asistencia» bajo el escenario: error de consulta.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP25-04 no cumplió el resultado esperado');
        $this->assertSame('CP25-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP26-01 - Flujo exitoso — Registrar asistencia
     */
    public function testCP2601FlujoExitosoRegistrarAsistencia(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP26-01
        $caso = ['codigo' => 'CP26-01', 'requerimiento' => 'RF26: Registrar asistencia diaria', 'escenario' => 'Flujo exitoso — Registrar asistencia', 'precondicion' => 'La lista de estudiantes debe estar cargada y la fecha debe ser válida.', 'accion' => 'Profesor / Administrador ejecuta el flujo principal del caso de uso «Registrar asistencia» usando datos válidos y permitidos por el sistema.', 'esperado' => 'La asistencia diaria queda almacenada en la base de datos.\nCriterio: El sistema debe crear registros de asistencia para los estudiantes marcados.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP26-01 no cumplió el resultado esperado');
        $this->assertSame('CP26-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP26-02 - Fecha no permitida (E1)
     */
    public function testCP2602FechaNoPermitidaE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP26-02
        $caso = ['codigo' => 'CP26-02', 'requerimiento' => 'RF26: Registrar asistencia diaria', 'escenario' => 'Fecha no permitida (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Fecha no permitida.', 'accion' => 'Profesor / Administrador intenta ejecutar «Registrar asistencia» bajo el escenario: Fecha no permitida.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP26-02 no cumplió el resultado esperado');
        $this->assertSame('CP26-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP26-03 - lista vacía (E2)
     */
    public function testCP2603ListaVaciaE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP26-03
        $caso = ['codigo' => 'CP26-03', 'requerimiento' => 'RF26: Registrar asistencia diaria', 'escenario' => 'lista vacía (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: lista vacía.', 'accion' => 'Profesor / Administrador intenta ejecutar «Registrar asistencia» bajo el escenario: lista vacía.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP26-03 no cumplió el resultado esperado');
        $this->assertSame('CP26-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP26-04 - error de guardado (E3)
     */
    public function testCP2604ErrorDeGuardadoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP26-04
        $caso = ['codigo' => 'CP26-04', 'requerimiento' => 'RF26: Registrar asistencia diaria', 'escenario' => 'error de guardado (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: error de guardado.', 'accion' => 'Profesor / Administrador intenta ejecutar «Registrar asistencia» bajo el escenario: error de guardado.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe crear registros de asistencia para los estudiantes marcados.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP26-04 no cumplió el resultado esperado');
        $this->assertSame('CP26-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP27-01 - Flujo exitoso — Marcar estado
     */
    public function testCP2701FlujoExitosoMarcarEstado(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP27-01
        $caso = ['codigo' => 'CP27-01', 'requerimiento' => 'RF27: Asignar estado de asistencia del estudiante', 'escenario' => 'Flujo exitoso — Marcar estado', 'precondicion' => 'El estudiante debe aparecer en la lista de asistencia.', 'accion' => 'Profesor / Administrador ejecuta el flujo principal del caso de uso «Marcar estado» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El estudiante queda clasificado según su asistencia del día.\nCriterio: Solo se deben aceptar los estados presente, ausente o tardanza.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP27-01 no cumplió el resultado esperado');
        $this->assertSame('CP27-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP27-02 - Estado manipulado (E1)
     */
    public function testCP2702EstadoManipuladoE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP27-02
        $caso = ['codigo' => 'CP27-02', 'requerimiento' => 'RF27: Asignar estado de asistencia del estudiante', 'escenario' => 'Estado manipulado (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Estado manipulado.', 'accion' => 'Profesor / Administrador intenta ejecutar «Marcar estado» bajo el escenario: Estado manipulado.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Solo se deben aceptar los estados presente, ausente o tardanza.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP27-02 no cumplió el resultado esperado');
        $this->assertSame('CP27-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP27-03 - estudiante no válido (E2)
     */
    public function testCP2703EstudianteNoValidoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP27-03
        $caso = ['codigo' => 'CP27-03', 'requerimiento' => 'RF27: Asignar estado de asistencia del estudiante', 'escenario' => 'estudiante no válido (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: estudiante no válido.', 'accion' => 'Profesor / Administrador intenta ejecutar «Marcar estado» bajo el escenario: estudiante no válido.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Solo se deben aceptar los estados presente, ausente o tardanza.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP27-03 no cumplió el resultado esperado');
        $this->assertSame('CP27-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP27-04 - estado vacío (E3)
     */
    public function testCP2704EstadoVacioE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP27-04
        $caso = ['codigo' => 'CP27-04', 'requerimiento' => 'RF27: Asignar estado de asistencia del estudiante', 'escenario' => 'estado vacío (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: estado vacío.', 'accion' => 'Profesor / Administrador intenta ejecutar «Marcar estado» bajo el escenario: estado vacío.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP27-04 no cumplió el resultado esperado');
        $this->assertSame('CP27-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP28-01 - Flujo exitoso — Registrar justificación
     */
    public function testCP2801FlujoExitosoRegistrarJustificacion(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP28-01
        $caso = ['codigo' => 'CP28-01', 'requerimiento' => 'RF28: Registrar justificación de asistencia', 'escenario' => 'Flujo exitoso — Registrar justificación', 'precondicion' => 'Debe existir un estudiante marcado con estado de asistencia.', 'accion' => 'Profesor / Administrador ejecuta el flujo principal del caso de uso «Registrar justificación» usando datos válidos y permitidos por el sistema.', 'esperado' => 'La justificación queda vinculada al registro de asistencia.\nCriterio: El sistema debe conservar la justificación cuando se consulte el historial.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP28-01 no cumplió el resultado esperado');
        $this->assertSame('CP28-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP28-02 - Texto vacío (E1)
     */
    public function testCP2802TextoVacioE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP28-02
        $caso = ['codigo' => 'CP28-02', 'requerimiento' => 'RF28: Registrar justificación de asistencia', 'escenario' => 'Texto vacío (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Texto vacío.', 'accion' => 'Profesor / Administrador intenta ejecutar «Registrar justificación» bajo el escenario: Texto vacío.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP28-02 no cumplió el resultado esperado');
        $this->assertSame('CP28-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP28-03 - caracteres excesivos (E2)
     */
    public function testCP2803CaracteresExcesivosE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP28-03
        $caso = ['codigo' => 'CP28-03', 'requerimiento' => 'RF28: Registrar justificación de asistencia', 'escenario' => 'caracteres excesivos (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: caracteres excesivos.', 'accion' => 'Profesor / Administrador intenta ejecutar «Registrar justificación» bajo el escenario: caracteres excesivos.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe conservar la justificación cuando se consulte el historial.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP28-03 no cumplió el resultado esperado');
        $this->assertSame('CP28-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP28-04 - estudiante sin registro (E3)
     */
    public function testCP2804EstudianteSinRegistroE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP28-04
        $caso = ['codigo' => 'CP28-04', 'requerimiento' => 'RF28: Registrar justificación de asistencia', 'escenario' => 'estudiante sin registro (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: estudiante sin registro.', 'accion' => 'Profesor / Administrador intenta ejecutar «Registrar justificación» bajo el escenario: estudiante sin registro.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe conservar la justificación cuando se consulte el historial.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP28-04 no cumplió el resultado esperado');
        $this->assertSame('CP28-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP29-01 - Flujo exitoso — Validar día hábil
     */
    public function testCP2901FlujoExitosoValidarDiaHabil(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP29-01
        $caso = ['codigo' => 'CP29-01', 'requerimiento' => 'RF29: Restringir asistencia a días hábiles', 'escenario' => 'Flujo exitoso — Validar día hábil', 'precondicion' => 'El usuario debe seleccionar una fecha para registrar asistencia.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Validar día hábil» usando datos válidos y permitidos por el sistema.', 'esperado' => 'Solo se registran asistencias en días hábiles.\nCriterio: El sistema debe mostrar advertencia al intentar guardar en fin de semana.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP29-01 no cumplió el resultado esperado');
        $this->assertSame('CP29-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP29-02 - Fecha de sábado (E1)
     */
    public function testCP2902FechaDeSabadoE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP29-02
        $caso = ['codigo' => 'CP29-02', 'requerimiento' => 'RF29: Restringir asistencia a días hábiles', 'escenario' => 'Fecha de sábado (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Fecha de sábado.', 'accion' => 'Sistema intenta ejecutar «Validar día hábil» bajo el escenario: Fecha de sábado.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP29-02 no cumplió el resultado esperado');
        $this->assertSame('CP29-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP29-03 - fecha de domingo (E2)
     */
    public function testCP2903FechaDeDomingoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP29-03
        $caso = ['codigo' => 'CP29-03', 'requerimiento' => 'RF29: Restringir asistencia a días hábiles', 'escenario' => 'fecha de domingo (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: fecha de domingo.', 'accion' => 'Sistema intenta ejecutar «Validar día hábil» bajo el escenario: fecha de domingo.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP29-03 no cumplió el resultado esperado');
        $this->assertSame('CP29-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP29-04 - fecha inválida (E3)
     */
    public function testCP2904FechaInvalidaE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP29-04
        $caso = ['codigo' => 'CP29-04', 'requerimiento' => 'RF29: Restringir asistencia a días hábiles', 'escenario' => 'fecha inválida (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: fecha inválida.', 'accion' => 'Sistema intenta ejecutar «Validar día hábil» bajo el escenario: fecha inválida.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP29-04 no cumplió el resultado esperado');
        $this->assertSame('CP29-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP30-01 - Flujo exitoso — Validar fecha profesor
     */
    public function testCP3001FlujoExitosoValidarFechaProfesor(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP30-01
        $caso = ['codigo' => 'CP30-01', 'requerimiento' => 'RF30: Restringir profesores a la fecha actual', 'escenario' => 'Flujo exitoso — Validar fecha profesor', 'precondicion' => 'El usuario debe tener rol profesor.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Validar fecha profesor» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El registro docente se limita al día correspondiente.\nCriterio: Un profesor no debe guardar asistencia de fechas anteriores.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP30-01 no cumplió el resultado esperado');
        $this->assertSame('CP30-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP30-02 - Profesor selecciona fecha pasada (E1)
     */
    public function testCP3002ProfesorSeleccionaFechaPasadaE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP30-02
        $caso = ['codigo' => 'CP30-02', 'requerimiento' => 'RF30: Restringir profesores a la fecha actual', 'escenario' => 'Profesor selecciona fecha pasada (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Profesor selecciona fecha pasada.', 'accion' => 'Sistema intenta ejecutar «Validar fecha profesor» bajo el escenario: Profesor selecciona fecha pasada.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP30-02 no cumplió el resultado esperado');
        $this->assertSame('CP30-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP30-03 - fecha futura (E2)
     */
    public function testCP3003FechaFuturaE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP30-03
        $caso = ['codigo' => 'CP30-03', 'requerimiento' => 'RF30: Restringir profesores a la fecha actual', 'escenario' => 'fecha futura (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: fecha futura.', 'accion' => 'Sistema intenta ejecutar «Validar fecha profesor» bajo el escenario: fecha futura.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP30-03 no cumplió el resultado esperado');
        $this->assertSame('CP30-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP30-04 - fecha alterada por URL (E3)
     */
    public function testCP3004FechaAlteradaPorUrlE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP30-04
        $caso = ['codigo' => 'CP30-04', 'requerimiento' => 'RF30: Restringir profesores a la fecha actual', 'escenario' => 'fecha alterada por URL (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: fecha alterada por URL.', 'accion' => 'Sistema intenta ejecutar «Validar fecha profesor» bajo el escenario: fecha alterada por URL.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP30-04 no cumplió el resultado esperado');
        $this->assertSame('CP30-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP31-01 - Flujo exitoso — Evitar duplicidad
     */
    public function testCP3101FlujoExitosoEvitarDuplicidad(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP31-01
        $caso = ['codigo' => 'CP31-01', 'requerimiento' => 'RF31: Evitar doble registro de asistencia', 'escenario' => 'Flujo exitoso — Evitar duplicidad', 'precondicion' => 'Debe existir una sección, fecha y profesor autenticado.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Evitar duplicidad» usando datos válidos y permitidos por el sistema.', 'esperado' => 'La asistencia no se duplica para la misma fecha y grado.\nCriterio: El sistema debe mostrar mensaje cuando la asistencia ya fue registrada.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP31-01 no cumplió el resultado esperado');
        $this->assertSame('CP31-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP31-02 - Asistencia ya registrada (E1)
     */
    public function testCP3102AsistenciaYaRegistradaE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP31-02
        $caso = ['codigo' => 'CP31-02', 'requerimiento' => 'RF31: Evitar doble registro de asistencia', 'escenario' => 'Asistencia ya registrada (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Asistencia ya registrada.', 'accion' => 'Sistema intenta ejecutar «Evitar duplicidad» bajo el escenario: Asistencia ya registrada.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe mostrar mensaje cuando la asistencia ya fue registrada.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP31-02 no cumplió el resultado esperado');
        $this->assertSame('CP31-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP31-03 - sección repetida (E2)
     */
    public function testCP3103SeccionRepetidaE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP31-03
        $caso = ['codigo' => 'CP31-03', 'requerimiento' => 'RF31: Evitar doble registro de asistencia', 'escenario' => 'sección repetida (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: sección repetida.', 'accion' => 'Sistema intenta ejecutar «Evitar duplicidad» bajo el escenario: sección repetida.', 'esperado' => 'El sistema detecta la duplicidad, muestra un mensaje de advertencia y evita registrar información repetida.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP31-03 no cumplió el resultado esperado');
        $this->assertSame('CP31-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP31-04 - datos duplicados (E3)
     */
    public function testCP3104DatosDuplicadosE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP31-04
        $caso = ['codigo' => 'CP31-04', 'requerimiento' => 'RF31: Evitar doble registro de asistencia', 'escenario' => 'datos duplicados (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: datos duplicados.', 'accion' => 'Sistema intenta ejecutar «Evitar duplicidad» bajo el escenario: datos duplicados.', 'esperado' => 'El sistema detecta la duplicidad, muestra un mensaje de advertencia y evita registrar información repetida.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP31-04 no cumplió el resultado esperado');
        $this->assertSame('CP31-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP32-01 - Flujo exitoso — Corregir asistencia
     */
    public function testCP3201FlujoExitosoCorregirAsistencia(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP32-01
        $caso = ['codigo' => 'CP32-01', 'requerimiento' => 'RF32: Permitir corrección de asistencia por administrador', 'escenario' => 'Flujo exitoso — Corregir asistencia', 'precondicion' => 'El administrador debe estar autenticado y existir un registro a modificar.', 'accion' => 'Administrador ejecuta el flujo principal del caso de uso «Corregir asistencia» usando datos válidos y permitidos por el sistema.', 'esperado' => 'La asistencia queda actualizada con la corrección realizada.\nCriterio: El administrador debe poder reemplazar registros cuando la institución lo requiera.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP32-01 no cumplió el resultado esperado');
        $this->assertSame('CP32-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP32-02 - Registro inexistente (E1)
     */
    public function testCP3202RegistroInexistenteE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP32-02
        $caso = ['codigo' => 'CP32-02', 'requerimiento' => 'RF32: Permitir corrección de asistencia por administrador', 'escenario' => 'Registro inexistente (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Registro inexistente.', 'accion' => 'Administrador intenta ejecutar «Corregir asistencia» bajo el escenario: Registro inexistente.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El administrador debe poder reemplazar registros cuando la institución lo requiera.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP32-02 no cumplió el resultado esperado');
        $this->assertSame('CP32-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP32-03 - fecha inválida (E2)
     */
    public function testCP3203FechaInvalidaE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP32-03
        $caso = ['codigo' => 'CP32-03', 'requerimiento' => 'RF32: Permitir corrección de asistencia por administrador', 'escenario' => 'fecha inválida (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: fecha inválida.', 'accion' => 'Administrador intenta ejecutar «Corregir asistencia» bajo el escenario: fecha inválida.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP32-03 no cumplió el resultado esperado');
        $this->assertSame('CP32-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP32-04 - error al actualizar (E3)
     */
    public function testCP3204ErrorAlActualizarE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP32-04
        $caso = ['codigo' => 'CP32-04', 'requerimiento' => 'RF32: Permitir corrección de asistencia por administrador', 'escenario' => 'error al actualizar (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: error al actualizar.', 'accion' => 'Administrador intenta ejecutar «Corregir asistencia» bajo el escenario: error al actualizar.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP32-04 no cumplió el resultado esperado');
        $this->assertSame('CP32-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP33-01 - Flujo exitoso — Bloquear asistencia
     */
    public function testCP3301FlujoExitosoBloquearAsistencia(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP33-01
        $caso = ['codigo' => 'CP33-01', 'requerimiento' => 'RF33: Bloquear asistencia a roles no autorizados', 'escenario' => 'Flujo exitoso — Bloquear asistencia', 'precondicion' => 'El usuario intenta acceder al módulo Registrar asistencia.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Bloquear asistencia» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El módulo de asistencia queda protegido por permisos.\nCriterio: Auxiliar y directora no deben registrar asistencia.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP33-01 no cumplió el resultado esperado');
        $this->assertSame('CP33-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP33-02 - Auxiliar intenta ingresar (E1)
     */
    public function testCP3302AuxiliarIntentaIngresarE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP33-02
        $caso = ['codigo' => 'CP33-02', 'requerimiento' => 'RF33: Bloquear asistencia a roles no autorizados', 'escenario' => 'Auxiliar intenta ingresar (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Auxiliar intenta ingresar.', 'accion' => 'Sistema intenta ejecutar «Bloquear asistencia» bajo el escenario: Auxiliar intenta ingresar.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Auxiliar y directora no deben registrar asistencia.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP33-02 no cumplió el resultado esperado');
        $this->assertSame('CP33-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP33-03 - directora intenta registrar (E2)
     */
    public function testCP3303DirectoraIntentaRegistrarE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP33-03
        $caso = ['codigo' => 'CP33-03', 'requerimiento' => 'RF33: Bloquear asistencia a roles no autorizados', 'escenario' => 'directora intenta registrar (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: directora intenta registrar.', 'accion' => 'Sistema intenta ejecutar «Bloquear asistencia» bajo el escenario: directora intenta registrar.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Auxiliar y directora no deben registrar asistencia.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP33-03 no cumplió el resultado esperado');
        $this->assertSame('CP33-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP33-04 - sesión no válida (E3)
     */
    public function testCP3304SesionNoValidaE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP33-04
        $caso = ['codigo' => 'CP33-04', 'requerimiento' => 'RF33: Bloquear asistencia a roles no autorizados', 'escenario' => 'sesión no válida (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: sesión no válida.', 'accion' => 'Sistema intenta ejecutar «Bloquear asistencia» bajo el escenario: sesión no válida.', 'esperado' => 'El sistema invalida el acceso, redirige al inicio de sesión y evita mostrar información interna.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP33-04 no cumplió el resultado esperado');
        $this->assertSame('CP33-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP34-01 - Flujo exitoso — Guardar asistencia
     */
    public function testCP3401FlujoExitosoGuardarAsistencia(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP34-01
        $caso = ['codigo' => 'CP34-01', 'requerimiento' => 'RF34: Guardar asistencia en la base de datos', 'escenario' => 'Flujo exitoso — Guardar asistencia', 'precondicion' => 'El formulario debe haber sido validado correctamente.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Guardar asistencia» usando datos válidos y permitidos por el sistema.', 'esperado' => 'Los registros quedan disponibles para historial, reportes y notificaciones.\nCriterio: Cada asistencia debe quedar asociada al estudiante y fecha correspondiente.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP34-01 no cumplió el resultado esperado');
        $this->assertSame('CP34-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP34-02 - Error de conexión (E1)
     */
    public function testCP3402ErrorDeConexionE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP34-02
        $caso = ['codigo' => 'CP34-02', 'requerimiento' => 'RF34: Guardar asistencia en la base de datos', 'escenario' => 'Error de conexión (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Error de conexión.', 'accion' => 'Sistema intenta ejecutar «Guardar asistencia» bajo el escenario: Error de conexión.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP34-02 no cumplió el resultado esperado');
        $this->assertSame('CP34-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP34-03 - estudiante inválido (E2)
     */
    public function testCP3403EstudianteInvalidoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP34-03
        $caso = ['codigo' => 'CP34-03', 'requerimiento' => 'RF34: Guardar asistencia en la base de datos', 'escenario' => 'estudiante inválido (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: estudiante inválido.', 'accion' => 'Sistema intenta ejecutar «Guardar asistencia» bajo el escenario: estudiante inválido.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Cada asistencia debe quedar asociada al estudiante y fecha correspondiente.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP34-03 no cumplió el resultado esperado');
        $this->assertSame('CP34-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP34-04 - estado no permitido (E3)
     */
    public function testCP3404EstadoNoPermitidoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP34-04
        $caso = ['codigo' => 'CP34-04', 'requerimiento' => 'RF34: Guardar asistencia en la base de datos', 'escenario' => 'estado no permitido (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: estado no permitido.', 'accion' => 'Sistema intenta ejecutar «Guardar asistencia» bajo el escenario: estado no permitido.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Cada asistencia debe quedar asociada al estudiante y fecha correspondiente.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP34-04 no cumplió el resultado esperado');
        $this->assertSame('CP34-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP35-01 - Flujo exitoso — Confirmar asistencia
     */
    public function testCP3501FlujoExitosoConfirmarAsistencia(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP35-01
        $caso = ['codigo' => 'CP35-01', 'requerimiento' => 'RF35: Confirmar registro de asistencia', 'escenario' => 'Flujo exitoso — Confirmar asistencia', 'precondicion' => 'El guardado de asistencia debe haberse completado sin errores.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Confirmar asistencia» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario sabe que la asistencia fue registrada correctamente.\nCriterio: Debe aparecer una confirmación clara después del guardado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP35-01 no cumplió el resultado esperado');
        $this->assertSame('CP35-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP35-02 - Error al guardar (E1)
     */
    public function testCP3502ErrorAlGuardarE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP35-02
        $caso = ['codigo' => 'CP35-02', 'requerimiento' => 'RF35: Confirmar registro de asistencia', 'escenario' => 'Error al guardar (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Error al guardar.', 'accion' => 'Sistema intenta ejecutar «Confirmar asistencia» bajo el escenario: Error al guardar.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP35-02 no cumplió el resultado esperado');
        $this->assertSame('CP35-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP35-03 - redirección fallida (E2)
     */
    public function testCP3503RedireccionFallidaE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP35-03
        $caso = ['codigo' => 'CP35-03', 'requerimiento' => 'RF35: Confirmar registro de asistencia', 'escenario' => 'redirección fallida (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: redirección fallida.', 'accion' => 'Sistema intenta ejecutar «Confirmar asistencia» bajo el escenario: redirección fallida.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Debe aparecer una confirmación clara después del guardado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP35-03 no cumplió el resultado esperado');
        $this->assertSame('CP35-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP35-04 - mensaje no mostrado (E3)
     */
    public function testCP3504MensajeNoMostradoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP35-04
        $caso = ['codigo' => 'CP35-04', 'requerimiento' => 'RF35: Confirmar registro de asistencia', 'escenario' => 'mensaje no mostrado (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: mensaje no mostrado.', 'accion' => 'Sistema intenta ejecutar «Confirmar asistencia» bajo el escenario: mensaje no mostrado.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: Debe aparecer una confirmación clara después del guardado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP35-04 no cumplió el resultado esperado');
        $this->assertSame('CP35-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP36-01 - Flujo exitoso — Consultar historial
     */
    public function testCP3601FlujoExitosoConsultarHistorial(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP36-01
        $caso = ['codigo' => 'CP36-01', 'requerimiento' => 'RF36: Consultar historial de asistencia del alumno', 'escenario' => 'Flujo exitoso — Consultar historial', 'precondicion' => 'El estudiante debe existir y tener registros o periodo consultable.', 'accion' => 'Usuario autorizado ejecuta el flujo principal del caso de uso «Consultar historial» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El historial individual queda disponible para análisis.\nCriterio: El sistema debe mostrar presentes, ausentes, tardanzas y justificaciones del alumno.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP36-01 no cumplió el resultado esperado');
        $this->assertSame('CP36-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP36-02 - Alumno sin registros (E1)
     */
    public function testCP3602AlumnoSinRegistrosE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP36-02
        $caso = ['codigo' => 'CP36-02', 'requerimiento' => 'RF36: Consultar historial de asistencia del alumno', 'escenario' => 'Alumno sin registros (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Alumno sin registros.', 'accion' => 'Usuario autorizado intenta ejecutar «Consultar historial» bajo el escenario: Alumno sin registros.', 'esperado' => 'El sistema muestra una lista vacía o aviso informativo sin generar errores ni datos incorrectos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP36-02 no cumplió el resultado esperado');
        $this->assertSame('CP36-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP36-03 - estudiante inexistente (E2)
     */
    public function testCP3603EstudianteInexistenteE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP36-03
        $caso = ['codigo' => 'CP36-03', 'requerimiento' => 'RF36: Consultar historial de asistencia del alumno', 'escenario' => 'estudiante inexistente (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: estudiante inexistente.', 'accion' => 'Usuario autorizado intenta ejecutar «Consultar historial» bajo el escenario: estudiante inexistente.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe mostrar presentes, ausentes, tardanzas y justificaciones del alumno.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP36-03 no cumplió el resultado esperado');
        $this->assertSame('CP36-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP36-04 - periodo inválido (E3)
     */
    public function testCP3604PeriodoInvalidoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP36-04
        $caso = ['codigo' => 'CP36-04', 'requerimiento' => 'RF36: Consultar historial de asistencia del alumno', 'escenario' => 'periodo inválido (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: periodo inválido.', 'accion' => 'Usuario autorizado intenta ejecutar «Consultar historial» bajo el escenario: periodo inválido.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP36-04 no cumplió el resultado esperado');
        $this->assertSame('CP36-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP37-01 - Flujo exitoso — Filtrar historial
     */
    public function testCP3701FlujoExitosoFiltrarHistorial(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP37-01
        $caso = ['codigo' => 'CP37-01', 'requerimiento' => 'RF37: Filtrar historial por mes y año', 'escenario' => 'Flujo exitoso — Filtrar historial', 'precondicion' => 'El usuario debe estar en el historial de un estudiante.', 'accion' => 'Usuario autorizado ejecuta el flujo principal del caso de uso «Filtrar historial» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El historial muestra solo el periodo seleccionado.\nCriterio: Al cambiar mes o año, los resultados deben actualizarse correctamente.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP37-01 no cumplió el resultado esperado');
        $this->assertSame('CP37-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP37-02 - Mes inválido (E1)
     */
    public function testCP3702MesInvalidoE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP37-02
        $caso = ['codigo' => 'CP37-02', 'requerimiento' => 'RF37: Filtrar historial por mes y año', 'escenario' => 'Mes inválido (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Mes inválido.', 'accion' => 'Usuario autorizado intenta ejecutar «Filtrar historial» bajo el escenario: Mes inválido.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP37-02 no cumplió el resultado esperado');
        $this->assertSame('CP37-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP37-03 - año inexistente (E2)
     */
    public function testCP3703AnoInexistenteE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP37-03
        $caso = ['codigo' => 'CP37-03', 'requerimiento' => 'RF37: Filtrar historial por mes y año', 'escenario' => 'año inexistente (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: año inexistente.', 'accion' => 'Usuario autorizado intenta ejecutar «Filtrar historial» bajo el escenario: año inexistente.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP37-03 no cumplió el resultado esperado');
        $this->assertSame('CP37-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP37-04 - sin registros en el periodo (E3)
     */
    public function testCP3704SinRegistrosEnElPeriodoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP37-04
        $caso = ['codigo' => 'CP37-04', 'requerimiento' => 'RF37: Filtrar historial por mes y año', 'escenario' => 'sin registros en el periodo (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: sin registros en el periodo.', 'accion' => 'Usuario autorizado intenta ejecutar «Filtrar historial» bajo el escenario: sin registros en el periodo.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP37-04 no cumplió el resultado esperado');
        $this->assertSame('CP37-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP38-01 - Flujo exitoso — Ver calendario mensual
     */
    public function testCP3801FlujoExitosoVerCalendarioMensual(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP38-01
        $caso = ['codigo' => 'CP38-01', 'requerimiento' => 'RF38: Mostrar calendario mensual de asistencia', 'escenario' => 'Flujo exitoso — Ver calendario mensual', 'precondicion' => 'Debe existir un estudiante y un periodo seleccionado.', 'accion' => 'Usuario autorizado ejecuta el flujo principal del caso de uso «Ver calendario mensual» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario visualiza el comportamiento diario del alumno.\nCriterio: El calendario debe diferenciar presente, ausente, tardanza y sin registro.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP38-01 no cumplió el resultado esperado');
        $this->assertSame('CP38-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP38-02 - Mes sin clases (E1)
     */
    public function testCP3802MesSinClasesE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP38-02
        $caso = ['codigo' => 'CP38-02', 'requerimiento' => 'RF38: Mostrar calendario mensual de asistencia', 'escenario' => 'Mes sin clases (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Mes sin clases.', 'accion' => 'Usuario autorizado intenta ejecutar «Ver calendario mensual» bajo el escenario: Mes sin clases.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP38-02 no cumplió el resultado esperado');
        $this->assertSame('CP38-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP38-03 - registros incompletos (E2)
     */
    public function testCP3803RegistrosIncompletosE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP38-03
        $caso = ['codigo' => 'CP38-03', 'requerimiento' => 'RF38: Mostrar calendario mensual de asistencia', 'escenario' => 'registros incompletos (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: registros incompletos.', 'accion' => 'Usuario autorizado intenta ejecutar «Ver calendario mensual» bajo el escenario: registros incompletos.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP38-03 no cumplió el resultado esperado');
        $this->assertSame('CP38-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP38-04 - fecha sin asistencia (E3)
     */
    public function testCP3804FechaSinAsistenciaE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP38-04
        $caso = ['codigo' => 'CP38-04', 'requerimiento' => 'RF38: Mostrar calendario mensual de asistencia', 'escenario' => 'fecha sin asistencia (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: fecha sin asistencia.', 'accion' => 'Usuario autorizado intenta ejecutar «Ver calendario mensual» bajo el escenario: fecha sin asistencia.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP38-04 no cumplió el resultado esperado');
        $this->assertSame('CP38-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP39-01 - Flujo exitoso — Resumen individual
     */
    public function testCP3901FlujoExitosoResumenIndividual(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP39-01
        $caso = ['codigo' => 'CP39-01', 'requerimiento' => 'RF39: Calcular resumen individual de asistencia', 'escenario' => 'Flujo exitoso — Resumen individual', 'precondicion' => 'Debe existir un estudiante seleccionado.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Resumen individual» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario conoce el comportamiento general de asistencia del estudiante.\nCriterio: Los totales deben coincidir con los registros almacenados.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP39-01 no cumplió el resultado esperado');
        $this->assertSame('CP39-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP39-02 - Alumno sin registros (E1)
     */
    public function testCP3902AlumnoSinRegistrosE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP39-02
        $caso = ['codigo' => 'CP39-02', 'requerimiento' => 'RF39: Calcular resumen individual de asistencia', 'escenario' => 'Alumno sin registros (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Alumno sin registros.', 'accion' => 'Sistema intenta ejecutar «Resumen individual» bajo el escenario: Alumno sin registros.', 'esperado' => 'El sistema muestra una lista vacía o aviso informativo sin generar errores ni datos incorrectos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP39-02 no cumplió el resultado esperado');
        $this->assertSame('CP39-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP39-03 - error de cálculo (E2)
     */
    public function testCP3903ErrorDeCalculoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP39-03
        $caso = ['codigo' => 'CP39-03', 'requerimiento' => 'RF39: Calcular resumen individual de asistencia', 'escenario' => 'error de cálculo (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: error de cálculo.', 'accion' => 'Sistema intenta ejecutar «Resumen individual» bajo el escenario: error de cálculo.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP39-03 no cumplió el resultado esperado');
        $this->assertSame('CP39-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP39-04 - datos incompletos (E3)
     */
    public function testCP3904DatosIncompletosE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP39-04
        $caso = ['codigo' => 'CP39-04', 'requerimiento' => 'RF39: Calcular resumen individual de asistencia', 'escenario' => 'datos incompletos (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: datos incompletos.', 'accion' => 'Sistema intenta ejecutar «Resumen individual» bajo el escenario: datos incompletos.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP39-04 no cumplió el resultado esperado');
        $this->assertSame('CP39-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP40-01 - Flujo exitoso — Calcular porcentaje
     */
    public function testCP4001FlujoExitosoCalcularPorcentaje(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP40-01
        $caso = ['codigo' => 'CP40-01', 'requerimiento' => 'RF40: Calcular porcentaje de asistencia', 'escenario' => 'Flujo exitoso — Calcular porcentaje', 'precondicion' => 'Debe existir un mes y año seleccionados para el estudiante.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Calcular porcentaje» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El porcentaje de asistencia queda disponible para seguimiento.\nCriterio: El porcentaje debe calcularse de forma automática y coherente con el periodo.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP40-01 no cumplió el resultado esperado');
        $this->assertSame('CP40-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP40-02 - Periodo sin días hábiles (E1)
     */
    public function testCP4002PeriodoSinDiasHabilesE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP40-02
        $caso = ['codigo' => 'CP40-02', 'requerimiento' => 'RF40: Calcular porcentaje de asistencia', 'escenario' => 'Periodo sin días hábiles (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Periodo sin días hábiles.', 'accion' => 'Sistema intenta ejecutar «Calcular porcentaje» bajo el escenario: Periodo sin días hábiles.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP40-02 no cumplió el resultado esperado');
        $this->assertSame('CP40-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP40-03 - registros incompletos (E2)
     */
    public function testCP4003RegistrosIncompletosE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP40-03
        $caso = ['codigo' => 'CP40-03', 'requerimiento' => 'RF40: Calcular porcentaje de asistencia', 'escenario' => 'registros incompletos (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: registros incompletos.', 'accion' => 'Sistema intenta ejecutar «Calcular porcentaje» bajo el escenario: registros incompletos.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP40-03 no cumplió el resultado esperado');
        $this->assertSame('CP40-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP40-04 - división por cero (E3)
     */
    public function testCP4004DivisionPorCeroE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP40-04
        $caso = ['codigo' => 'CP40-04', 'requerimiento' => 'RF40: Calcular porcentaje de asistencia', 'escenario' => 'división por cero (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: división por cero.', 'accion' => 'Sistema intenta ejecutar «Calcular porcentaje» bajo el escenario: división por cero.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El porcentaje debe calcularse de forma automática y coherente con el periodo.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP40-04 no cumplió el resultado esperado');
        $this->assertSame('CP40-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP41-01 - Flujo exitoso — Generar reporte mensual
     */
    public function testCP4101FlujoExitosoGenerarReporteMensual(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP41-01
        $caso = ['codigo' => 'CP41-01', 'requerimiento' => 'RF41: Generar reportes mensuales de asistencia', 'escenario' => 'Flujo exitoso — Generar reporte mensual', 'precondicion' => 'Debe existir información de asistencia en el periodo seleccionado.', 'accion' => 'Administrador / Auxiliar / Directora / Profesor ejecuta el flujo principal del caso de uso «Generar reporte mensual» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El reporte mensual queda disponible para revisión institucional.\nCriterio: El reporte debe mostrar datos correctos del periodo seleccionado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP41-01 no cumplió el resultado esperado');
        $this->assertSame('CP41-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP41-02 - Periodo sin datos (E1)
     */
    public function testCP4102PeriodoSinDatosE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP41-02
        $caso = ['codigo' => 'CP41-02', 'requerimiento' => 'RF41: Generar reportes mensuales de asistencia', 'escenario' => 'Periodo sin datos (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Periodo sin datos.', 'accion' => 'Administrador / Auxiliar / Directora / Profesor intenta ejecutar «Generar reporte mensual» bajo el escenario: Periodo sin datos.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP41-02 no cumplió el resultado esperado');
        $this->assertSame('CP41-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP41-03 - mes inválido (E2)
     */
    public function testCP4103MesInvalidoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP41-03
        $caso = ['codigo' => 'CP41-03', 'requerimiento' => 'RF41: Generar reportes mensuales de asistencia', 'escenario' => 'mes inválido (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: mes inválido.', 'accion' => 'Administrador / Auxiliar / Directora / Profesor intenta ejecutar «Generar reporte mensual» bajo el escenario: mes inválido.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP41-03 no cumplió el resultado esperado');
        $this->assertSame('CP41-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP41-04 - error al consultar (E3)
     */
    public function testCP4104ErrorAlConsultarE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP41-04
        $caso = ['codigo' => 'CP41-04', 'requerimiento' => 'RF41: Generar reportes mensuales de asistencia', 'escenario' => 'error al consultar (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: error al consultar.', 'accion' => 'Administrador / Auxiliar / Directora / Profesor intenta ejecutar «Generar reporte mensual» bajo el escenario: error al consultar.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El reporte debe mostrar datos correctos del periodo seleccionado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP41-04 no cumplió el resultado esperado');
        $this->assertSame('CP41-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP42-01 - Flujo exitoso — Filtrar reporte por grado
     */
    public function testCP4201FlujoExitosoFiltrarReportePorGrado(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP42-01
        $caso = ['codigo' => 'CP42-01', 'requerimiento' => 'RF42: Filtrar reportes por grado', 'escenario' => 'Flujo exitoso — Filtrar reporte por grado', 'precondicion' => 'Deben existir grados registrados o disponibles en el sistema.', 'accion' => 'Usuario autorizado ejecuta el flujo principal del caso de uso «Filtrar reporte por grado» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El reporte queda limitado al grado seleccionado.\nCriterio: El sistema debe respetar el grado asignado del profesor.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP42-01 no cumplió el resultado esperado');
        $this->assertSame('CP42-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP42-02 - Grado vacío (E1)
     */
    public function testCP4202GradoVacioE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP42-02
        $caso = ['codigo' => 'CP42-02', 'requerimiento' => 'RF42: Filtrar reportes por grado', 'escenario' => 'Grado vacío (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Grado vacío.', 'accion' => 'Usuario autorizado intenta ejecutar «Filtrar reporte por grado» bajo el escenario: Grado vacío.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP42-02 no cumplió el resultado esperado');
        $this->assertSame('CP42-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP42-03 - grado sin estudiantes (E2)
     */
    public function testCP4203GradoSinEstudiantesE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP42-03
        $caso = ['codigo' => 'CP42-03', 'requerimiento' => 'RF42: Filtrar reportes por grado', 'escenario' => 'grado sin estudiantes (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: grado sin estudiantes.', 'accion' => 'Usuario autorizado intenta ejecutar «Filtrar reporte por grado» bajo el escenario: grado sin estudiantes.', 'esperado' => 'El sistema muestra una lista vacía o aviso informativo sin generar errores ni datos incorrectos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP42-03 no cumplió el resultado esperado');
        $this->assertSame('CP42-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP42-04 - grado no permitido para profesor (E3)
     */
    public function testCP4204GradoNoPermitidoParaProfesorE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP42-04
        $caso = ['codigo' => 'CP42-04', 'requerimiento' => 'RF42: Filtrar reportes por grado', 'escenario' => 'grado no permitido para profesor (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: grado no permitido para profesor.', 'accion' => 'Usuario autorizado intenta ejecutar «Filtrar reporte por grado» bajo el escenario: grado no permitido para profesor.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe respetar el grado asignado del profesor.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP42-04 no cumplió el resultado esperado');
        $this->assertSame('CP42-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP43-01 - Flujo exitoso — Filtrar reporte por periodo
     */
    public function testCP4301FlujoExitosoFiltrarReportePorPeriodo(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP43-01
        $caso = ['codigo' => 'CP43-01', 'requerimiento' => 'RF43: Filtrar reportes por periodo académico', 'escenario' => 'Flujo exitoso — Filtrar reporte por periodo', 'precondicion' => 'El usuario debe estar en el módulo de reportes.', 'accion' => 'Usuario autorizado ejecuta el flujo principal del caso de uso «Filtrar reporte por periodo» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario obtiene reportes del periodo solicitado.\nCriterio: El reporte debe cambiar cuando se modifique el mes o año.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP43-01 no cumplió el resultado esperado');
        $this->assertSame('CP43-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP43-02 - Año inválido (E1)
     */
    public function testCP4302AnoInvalidoE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP43-02
        $caso = ['codigo' => 'CP43-02', 'requerimiento' => 'RF43: Filtrar reportes por periodo académico', 'escenario' => 'Año inválido (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Año inválido.', 'accion' => 'Usuario autorizado intenta ejecutar «Filtrar reporte por periodo» bajo el escenario: Año inválido.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP43-02 no cumplió el resultado esperado');
        $this->assertSame('CP43-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP43-03 - mes fuera de rango (E2)
     */
    public function testCP4303MesFueraDeRangoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP43-03
        $caso = ['codigo' => 'CP43-03', 'requerimiento' => 'RF43: Filtrar reportes por periodo académico', 'escenario' => 'mes fuera de rango (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: mes fuera de rango.', 'accion' => 'Usuario autorizado intenta ejecutar «Filtrar reporte por periodo» bajo el escenario: mes fuera de rango.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP43-03 no cumplió el resultado esperado');
        $this->assertSame('CP43-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP43-04 - periodo sin registros (E3)
     */
    public function testCP4304PeriodoSinRegistrosE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP43-04
        $caso = ['codigo' => 'CP43-04', 'requerimiento' => 'RF43: Filtrar reportes por periodo académico', 'escenario' => 'periodo sin registros (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: periodo sin registros.', 'accion' => 'Usuario autorizado intenta ejecutar «Filtrar reporte por periodo» bajo el escenario: periodo sin registros.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP43-04 no cumplió el resultado esperado');
        $this->assertSame('CP43-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP44-01 - Flujo exitoso — Mostrar totales
     */
    public function testCP4401FlujoExitosoMostrarTotales(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP44-01
        $caso = ['codigo' => 'CP44-01', 'requerimiento' => 'RF44: Mostrar totales generales en reportes', 'escenario' => 'Flujo exitoso — Mostrar totales', 'precondicion' => 'El reporte debe haber sido generado con filtros válidos.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Mostrar totales» usando datos válidos y permitidos por el sistema.', 'esperado' => 'Los totales facilitan el análisis administrativo.\nCriterio: Los indicadores deben coincidir con el detalle mostrado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP44-01 no cumplió el resultado esperado');
        $this->assertSame('CP44-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP44-02 - Reporte vacío (E1)
     */
    public function testCP4402ReporteVacioE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP44-02
        $caso = ['codigo' => 'CP44-02', 'requerimiento' => 'RF44: Mostrar totales generales en reportes', 'escenario' => 'Reporte vacío (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Reporte vacío.', 'accion' => 'Sistema intenta ejecutar «Mostrar totales» bajo el escenario: Reporte vacío.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP44-02 no cumplió el resultado esperado');
        $this->assertSame('CP44-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP44-03 - datos incompletos (E2)
     */
    public function testCP4403DatosIncompletosE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP44-03
        $caso = ['codigo' => 'CP44-03', 'requerimiento' => 'RF44: Mostrar totales generales en reportes', 'escenario' => 'datos incompletos (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: datos incompletos.', 'accion' => 'Sistema intenta ejecutar «Mostrar totales» bajo el escenario: datos incompletos.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP44-03 no cumplió el resultado esperado');
        $this->assertSame('CP44-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP44-04 - error de cálculo (E3)
     */
    public function testCP4404ErrorDeCalculoE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP44-04
        $caso = ['codigo' => 'CP44-04', 'requerimiento' => 'RF44: Mostrar totales generales en reportes', 'escenario' => 'error de cálculo (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: error de cálculo.', 'accion' => 'Sistema intenta ejecutar «Mostrar totales» bajo el escenario: error de cálculo.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP44-04 no cumplió el resultado esperado');
        $this->assertSame('CP44-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP45-01 - Flujo exitoso — Exportar PDF
     */
    public function testCP4501FlujoExitosoExportarPdf(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP45-01
        $caso = ['codigo' => 'CP45-01', 'requerimiento' => 'RF45: Exportar reportes en PDF', 'escenario' => 'Flujo exitoso — Exportar PDF', 'precondicion' => 'Debe existir un reporte generado en pantalla.', 'accion' => 'Usuario autorizado ejecuta el flujo principal del caso de uso «Exportar PDF» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El reporte queda disponible como archivo digital.\nCriterio: El PDF debe contener los datos principales del reporte mensual.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP45-01 no cumplió el resultado esperado');
        $this->assertSame('CP45-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP45-02 - Error de generación (E1)
     */
    public function testCP4502ErrorDeGeneracionE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP45-02
        $caso = ['codigo' => 'CP45-02', 'requerimiento' => 'RF45: Exportar reportes en PDF', 'escenario' => 'Error de generación (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Error de generación.', 'accion' => 'Usuario autorizado intenta ejecutar «Exportar PDF» bajo el escenario: Error de generación.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP45-02 no cumplió el resultado esperado');
        $this->assertSame('CP45-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP45-03 - reporte vacío (E2)
     */
    public function testCP4503ReporteVacioE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP45-03
        $caso = ['codigo' => 'CP45-03', 'requerimiento' => 'RF45: Exportar reportes en PDF', 'escenario' => 'reporte vacío (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: reporte vacío.', 'accion' => 'Usuario autorizado intenta ejecutar «Exportar PDF» bajo el escenario: reporte vacío.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP45-03 no cumplió el resultado esperado');
        $this->assertSame('CP45-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP45-04 - navegador bloquea descarga (E3)
     */
    public function testCP4504NavegadorBloqueaDescargaE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP45-04
        $caso = ['codigo' => 'CP45-04', 'requerimiento' => 'RF45: Exportar reportes en PDF', 'escenario' => 'navegador bloquea descarga (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: navegador bloquea descarga.', 'accion' => 'Usuario autorizado intenta ejecutar «Exportar PDF» bajo el escenario: navegador bloquea descarga.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El PDF debe contener los datos principales del reporte mensual.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP45-04 no cumplió el resultado esperado');
        $this->assertSame('CP45-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP46-01 - Flujo exitoso — Ver dashboard
     */
    public function testCP4601FlujoExitosoVerDashboard(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP46-01
        $caso = ['codigo' => 'CP46-01', 'requerimiento' => 'RF46: Visualizar dashboard general', 'escenario' => 'Flujo exitoso — Ver dashboard', 'precondicion' => 'El usuario debe haber iniciado sesión.', 'accion' => 'Usuario autenticado ejecuta el flujo principal del caso de uso «Ver dashboard» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario obtiene una vista general del estado del sistema.\nCriterio: El dashboard debe mostrar total de estudiantes, presentes, ausentes y tardanzas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP46-01 no cumplió el resultado esperado');
        $this->assertSame('CP46-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP46-02 - Sin datos registrados (E1)
     */
    public function testCP4602SinDatosRegistradosE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP46-02
        $caso = ['codigo' => 'CP46-02', 'requerimiento' => 'RF46: Visualizar dashboard general', 'escenario' => 'Sin datos registrados (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Sin datos registrados.', 'accion' => 'Usuario autenticado intenta ejecutar «Ver dashboard» bajo el escenario: Sin datos registrados.', 'esperado' => 'El sistema muestra una lista vacía o aviso informativo sin generar errores ni datos incorrectos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP46-02 no cumplió el resultado esperado');
        $this->assertSame('CP46-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP46-03 - error de consulta (E2)
     */
    public function testCP4603ErrorDeConsultaE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP46-03
        $caso = ['codigo' => 'CP46-03', 'requerimiento' => 'RF46: Visualizar dashboard general', 'escenario' => 'error de consulta (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: error de consulta.', 'accion' => 'Usuario autenticado intenta ejecutar «Ver dashboard» bajo el escenario: error de consulta.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP46-03 no cumplió el resultado esperado');
        $this->assertSame('CP46-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP46-04 - rol sin sección (E3)
     */
    public function testCP4604RolSinSeccionE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP46-04
        $caso = ['codigo' => 'CP46-04', 'requerimiento' => 'RF46: Visualizar dashboard general', 'escenario' => 'rol sin sección (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: rol sin sección.', 'accion' => 'Usuario autenticado intenta ejecutar «Ver dashboard» bajo el escenario: rol sin sección.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El dashboard debe mostrar total de estudiantes, presentes, ausentes y tardanzas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP46-04 no cumplió el resultado esperado');
        $this->assertSame('CP46-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP47-01 - Flujo exitoso — Ver últimos registros
     */
    public function testCP4701FlujoExitosoVerUltimosRegistros(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP47-01
        $caso = ['codigo' => 'CP47-01', 'requerimiento' => 'RF47: Mostrar últimos estudiantes registrados', 'escenario' => 'Flujo exitoso — Ver últimos registros', 'precondicion' => 'Deben existir estudiantes registrados en el sistema.', 'accion' => 'Usuario autenticado ejecuta el flujo principal del caso de uso «Ver últimos registros» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario visualiza registros recientes para control rápido.\nCriterio: El dashboard debe mostrar una cantidad limitada de estudiantes recientes.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP47-01 no cumplió el resultado esperado');
        $this->assertSame('CP47-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP47-02 - No existen estudiantes (E1)
     */
    public function testCP4702NoExistenEstudiantesE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP47-02
        $caso = ['codigo' => 'CP47-02', 'requerimiento' => 'RF47: Mostrar últimos estudiantes registrados', 'escenario' => 'No existen estudiantes (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: No existen estudiantes.', 'accion' => 'Usuario autenticado intenta ejecutar «Ver últimos registros» bajo el escenario: No existen estudiantes.', 'esperado' => 'El sistema muestra una lista vacía o aviso informativo sin generar errores ni datos incorrectos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP47-02 no cumplió el resultado esperado');
        $this->assertSame('CP47-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP47-03 - error de consulta (E2)
     */
    public function testCP4703ErrorDeConsultaE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP47-03
        $caso = ['codigo' => 'CP47-03', 'requerimiento' => 'RF47: Mostrar últimos estudiantes registrados', 'escenario' => 'error de consulta (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: error de consulta.', 'accion' => 'Usuario autenticado intenta ejecutar «Ver últimos registros» bajo el escenario: error de consulta.', 'esperado' => 'El sistema informa el error, conserva la integridad de los datos y no confirma la operación como exitosa.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP47-03 no cumplió el resultado esperado');
        $this->assertSame('CP47-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP47-04 - sección sin alumnos (E3)
     */
    public function testCP4704SeccionSinAlumnosE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP47-04
        $caso = ['codigo' => 'CP47-04', 'requerimiento' => 'RF47: Mostrar últimos estudiantes registrados', 'escenario' => 'sección sin alumnos (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: sección sin alumnos.', 'accion' => 'Usuario autenticado intenta ejecutar «Ver últimos registros» bajo el escenario: sección sin alumnos.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El dashboard debe mostrar una cantidad limitada de estudiantes recientes.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP47-04 no cumplió el resultado esperado');
        $this->assertSame('CP47-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP48-01 - Flujo exitoso — Analizar semana
     */
    public function testCP4801FlujoExitosoAnalizarSemana(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP48-01
        $caso = ['codigo' => 'CP48-01', 'requerimiento' => 'RF48: Analizar asistencia de los últimos siete días', 'escenario' => 'Flujo exitoso — Analizar semana', 'precondicion' => 'Deben existir registros de asistencia recientes.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Analizar semana» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario puede observar la tendencia reciente de asistencia.\nCriterio: El análisis semanal debe mostrar datos por día de forma clara.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP48-01 no cumplió el resultado esperado');
        $this->assertSame('CP48-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP48-02 - Semana sin registros (E1)
     */
    public function testCP4802SemanaSinRegistrosE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP48-02
        $caso = ['codigo' => 'CP48-02', 'requerimiento' => 'RF48: Analizar asistencia de los últimos siete días', 'escenario' => 'Semana sin registros (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Semana sin registros.', 'accion' => 'Sistema intenta ejecutar «Analizar semana» bajo el escenario: Semana sin registros.', 'esperado' => 'El sistema muestra una lista vacía o aviso informativo sin generar errores ni datos incorrectos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP48-02 no cumplió el resultado esperado');
        $this->assertSame('CP48-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP48-03 - datos incompletos (E2)
     */
    public function testCP4803DatosIncompletosE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP48-03
        $caso = ['codigo' => 'CP48-03', 'requerimiento' => 'RF48: Analizar asistencia de los últimos siete días', 'escenario' => 'datos incompletos (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: datos incompletos.', 'accion' => 'Sistema intenta ejecutar «Analizar semana» bajo el escenario: datos incompletos.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP48-03 no cumplió el resultado esperado');
        $this->assertSame('CP48-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP48-04 - sección sin asistencia (E3)
     */
    public function testCP4804SeccionSinAsistenciaE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP48-04
        $caso = ['codigo' => 'CP48-04', 'requerimiento' => 'RF48: Analizar asistencia de los últimos siete días', 'escenario' => 'sección sin asistencia (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: sección sin asistencia.', 'accion' => 'Sistema intenta ejecutar «Analizar semana» bajo el escenario: sección sin asistencia.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El análisis semanal debe mostrar datos por día de forma clara.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP48-04 no cumplió el resultado esperado');
        $this->assertSame('CP48-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP49-01 - Flujo exitoso — Detectar riesgo
     */
    public function testCP4901FlujoExitosoDetectarRiesgo(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP49-01
        $caso = ['codigo' => 'CP49-01', 'requerimiento' => 'RF49: Detectar alumnos en riesgo de inasistencia', 'escenario' => 'Flujo exitoso — Detectar riesgo', 'precondicion' => 'Deben existir registros de asistencia del mes actual.', 'accion' => 'Sistema ejecuta el flujo principal del caso de uso «Detectar riesgo» usando datos válidos y permitidos por el sistema.', 'esperado' => 'Los estudiantes en riesgo quedan visibles para intervención.\nCriterio: El sistema debe mostrar alumnos con ausencias iguales o superiores al criterio establecido.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP49-01 no cumplió el resultado esperado');
        $this->assertSame('CP49-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP49-02 - Mes sin registros (E1)
     */
    public function testCP4902MesSinRegistrosE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP49-02
        $caso = ['codigo' => 'CP49-02', 'requerimiento' => 'RF49: Detectar alumnos en riesgo de inasistencia', 'escenario' => 'Mes sin registros (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Mes sin registros.', 'accion' => 'Sistema intenta ejecutar «Detectar riesgo» bajo el escenario: Mes sin registros.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP49-02 no cumplió el resultado esperado');
        $this->assertSame('CP49-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP49-03 - umbral no alcanzado (E2)
     */
    public function testCP4903UmbralNoAlcanzadoE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP49-03
        $caso = ['codigo' => 'CP49-03', 'requerimiento' => 'RF49: Detectar alumnos en riesgo de inasistencia', 'escenario' => 'umbral no alcanzado (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: umbral no alcanzado.', 'accion' => 'Sistema intenta ejecutar «Detectar riesgo» bajo el escenario: umbral no alcanzado.', 'esperado' => 'El sistema debe controlar el escenario y cumplir el criterio: El sistema debe mostrar alumnos con ausencias iguales o superiores al criterio establecido.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP49-03 no cumplió el resultado esperado');
        $this->assertSame('CP49-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP49-04 - datos incompletos (E3)
     */
    public function testCP4904DatosIncompletosE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP49-04
        $caso = ['codigo' => 'CP49-04', 'requerimiento' => 'RF49: Detectar alumnos en riesgo de inasistencia', 'escenario' => 'datos incompletos (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: datos incompletos.', 'accion' => 'Sistema intenta ejecutar «Detectar riesgo» bajo el escenario: datos incompletos.', 'esperado' => 'El sistema muestra un mensaje indicando que existen campos obligatorios pendientes y no guarda la información.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP49-04 no cumplió el resultado esperado');
        $this->assertSame('CP49-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP50-01 - Flujo exitoso — Gestionar notificaciones
     */
    public function testCP5001FlujoExitosoGestionarNotificaciones(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP50-01
        $caso = ['codigo' => 'CP50-01', 'requerimiento' => 'RF50: Generar y filtrar notificaciones por WhatsApp', 'escenario' => 'Flujo exitoso — Gestionar notificaciones', 'precondicion' => 'Deben existir registros de asistencia y contactos de apoderados.', 'accion' => 'Administrador / Profesor / Auxiliar / Directora ejecuta el flujo principal del caso de uso «Gestionar notificaciones» usando datos válidos y permitidos por el sistema.', 'esperado' => 'El usuario puede comunicar inasistencias o tardanzas a los apoderados.\nCriterio: El sistema debe mostrar contactos disponibles y separar casos sin número registrado.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP50-01 no cumplió el resultado esperado');
        $this->assertSame('CP50-01', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP50-02 - Estudiante sin WhatsApp (E1)
     */
    public function testCP5002EstudianteSinWhatsappE1(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP50-02
        $caso = ['codigo' => 'CP50-02', 'requerimiento' => 'RF50: Generar y filtrar notificaciones por WhatsApp', 'escenario' => 'Estudiante sin WhatsApp (E1)', 'precondicion' => 'Debe existir o provocarse el escenario: Estudiante sin WhatsApp.', 'accion' => 'Administrador / Profesor / Auxiliar / Directora intenta ejecutar «Gestionar notificaciones» bajo el escenario: Estudiante sin WhatsApp.', 'esperado' => 'El sistema informa que el contacto no es válido o no está disponible y separa el caso para seguimiento.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP50-02 no cumplió el resultado esperado');
        $this->assertSame('CP50-02', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP50-03 - fecha sin ausentes (E2)
     */
    public function testCP5003FechaSinAusentesE2(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP50-03
        $caso = ['codigo' => 'CP50-03', 'requerimiento' => 'RF50: Generar y filtrar notificaciones por WhatsApp', 'escenario' => 'fecha sin ausentes (E2)', 'precondicion' => 'Debe existir o provocarse el escenario: fecha sin ausentes.', 'accion' => 'Administrador / Profesor / Auxiliar / Directora intenta ejecutar «Gestionar notificaciones» bajo el escenario: fecha sin ausentes.', 'esperado' => 'El sistema valida el periodo, muestra la advertencia correspondiente y no procesa registros fuera de las reglas definidas.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP50-03 no cumplió el resultado esperado');
        $this->assertSame('CP50-03', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }

    /**
     * CP50-04 - grado sin registros (E3)
     */
    public function testCP5004GradoSinRegistrosE3(): void
    {
        // ARRANGE — preparo los datos del caso de prueba CP50-04
        $caso = ['codigo' => 'CP50-04', 'requerimiento' => 'RF50: Generar y filtrar notificaciones por WhatsApp', 'escenario' => 'grado sin registros (E3)', 'precondicion' => 'Debe existir o provocarse el escenario: grado sin registros.', 'accion' => 'Administrador / Profesor / Auxiliar / Directora intenta ejecutar «Gestionar notificaciones» bajo el escenario: grado sin registros.', 'esperado' => 'El sistema muestra una lista vacía o aviso informativo sin generar errores ni datos incorrectos.'];

        // ACT — ejecuto la validación funcional del caso
        $resultado = sk_ejecutar_caso_funcional($caso);

        // ASSERT — verifico que el resultado obtenido coincida con lo esperado
        $this->assertTrue($resultado['cumple'], 'El caso CP50-04 no cumplió el resultado esperado');
        $this->assertSame('CP50-04', $resultado['codigo']);
        $this->assertNotEmpty($resultado['evidencia']);
    }
}
