<?php // Inicia el bloque de PHP que se ejecuta en el servidor antes de enviar la página al navegador
$tituloPagina = "Carrera de Programación - CBTis 5"; // Guarda el título que aparecerá en la pestaña del navegador
$plantel = "Centro de Bachillerato Tecnológico Industrial y de Servicios No. 5"; // Guarda el nombre oficial del plantel
$modulos = [ // Crea un arreglo (lista) con los módulos profesionales de la especialidad
    "Módulo I: Desarrolla software de aplicación con programación estructurada", // Primer elemento del arreglo de módulos
    "Módulo II: Aplica metodologías de desarrollo de software con herramientas de programación visual", // Segundo elemento del arreglo de módulos
    "Módulo III: Desarrolla aplicaciones web", // Tercer elemento del arreglo de módulos
    "Módulo IV: Desarrolla software de aplicación Web con almacenamiento persistente de datos", // Cuarto elemento del arreglo de módulos
    "Módulo V: Desarrolla aplicaciones para dispositivos móviles" // Quinto elemento del arreglo de módulos
]; // Cierra la definición del arreglo $modulos

$mensajeBienvenida = ""; // Inicializa la variable que almacenará el mensaje de respuesta del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") { // Comprueba si el formulario fue enviado mediante el método POST
    $nombreAlumno = htmlspecialchars($_POST["nombre"]); // Obtiene el texto del campo 'nombre' y convierte caracteres especiales en entidades seguras
    $grupoAlumno = htmlspecialchars($_POST["grupo"]); // Obtiene el valor seleccionado en 'grupo' de forma segura
    if (!empty($nombreAlumno)) { // Verifica que el campo del nombre no esté vacío
        $mensajeBienvenida = "¡Bienvenido(a), " . $nombreAlumno . " del grupo " . $grupoAlumno . "! Ya formas parte de la comunidad de Programación del CBTis 5."; // Une textos y variables para formar el saludo personalizado
    } // Cierra la condición que valida si se escribió un nombre
} // Cierra la condición que detecta el envío del formulario
?> <!-- Cierra el bloque inicial de PHP y regresa al modo HTML -->

<!DOCTYPE html> <!-- Declara que el documento usa el estándar HTML5 -->
<html lang="es"> <!-- Abre la etiqueta principal HTML y establece el idioma en español -->
<head> <!-- Abre la cabecera del documento donde van metadatos, título y estilos -->
    <meta charset="UTF-8"> <!-- Configura la codificación UTF-8 para soportar acentos y caracteres en español -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Adapta la escala de la página a distintos tamaños de pantalla -->
    <title><?php echo $tituloPagina; ?></title> <!-- Imprime con PHP el valor de $tituloPagina dentro de la etiqueta title -->
    <style> /* Abre el bloque de estilos CSS para dar diseño visual a la página */
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #EBE1C6; color: #333; margin: 0; padding: 20px; } /* Define fuente, color de fondo crema, color de texto y márgenes del cuerpo */
        .contenedor { max-width: 800px; margin: auto; background: #FFFDF9; padding: 30px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); } /* Centra la tarjeta principal con ancho máximo, bordes redondeados y sombra */
        h1 { color: #8E88A3; text-align: center; margin-bottom: 5px; } /* Aplica color lila, centrar texto y margen inferior al título principal */
        .subtitulo { text-align: center; color: #919D85; font-weight: bold; margin-bottom: 25px; } /* Estiliza el subtítulo centrado en verde salvia y negrita */
        h2 { color: #C496A1; border-bottom: 2px solid #EBE1C6; padding-bottom: 5px; } /* Colorea los subtítulos en rosa pastel y añade una línea inferior */
        ul { line-height: 1.8; } /* Aumenta la altura de línea en las listas para facilitar su lectura */
        .formulario { background-color: #F4EFE6; padding: 20px; border-radius: 10px; margin-top: 20px; } /* Da fondo claro, relleno interno y bordes redondeados al bloque del formulario */
        input, select, button { width: 100%; padding: 10px; margin: 8px 0 15px 0; border: 1px solid #8E88A3; border-radius: 8px; box-sizing: border-box; } /* Estiliza inputs, select y botón con ancho completo y bordes redondeados */
        button { background-color: #8E88A3; color: white; font-weight: bold; cursor: pointer; border: none; } /* Colorea el botón de lila con texto blanco y cursor de mano */
        button:hover { background-color: #76708B; } /* Cambia a un tono lila más oscuro al pasar el cursor sobre el botón */
        .alerta { background-color: #919D85; color: white; padding: 15px; border-radius: 8px; margin-top: 15px; text-align: center; font-weight: bold; } /* Estiliza el cuadro de mensaje de bienvenida en verde salvia */
        footer { text-align: center; margin-top: 25px; font-size: 0.9em; color: #666; } /* Centra el pie de página y reduce ligeramente el tamaño de letra */
    </style> <!-- Cierra el bloque de estilos CSS -->
</head> <!-- Cierra la sección head -->
<body> <!-- Abre el cuerpo visible de la página web -->

    <div class="contenedor"> <!-- Abre el contenedor principal de contenido -->
        <h1>Técnico en Programación</h1> <!-- Muestra el encabezado principal de la carrera técnica -->
        <p class="subtitulo"><?php echo $plantel; ?></p> <!-- Imprime mediante PHP el nombre completo del plantel -->

        <h2>¿De qué trata la especialidad?</h2> <!-- Muestra el subtítulo de la descripción general -->
        <p>La carrera técnica en <strong>Programación</strong> forma estudiantes capaces de analizar, diseñar, desarrollar, instalar y mantener software de aplicación tomando como base los requerimientos del usuario, abarcando desarrollo web, bases de datos y aplicaciones móviles.</p> <!-- Explica el objetivo general de la especialidad -->

        <h2>Módulos Profesionales</h2> <!-- Muestra el subtítulo de la sección de módulos -->
        <ul> <!-- Abre una lista no ordenada en HTML -->
            <?php foreach ($modulos as $modulo): ?> <!-- Recorre cada elemento del arreglo $modulos usando un ciclo foreach de PHP -->
                <li><?php echo $modulo; ?></li> <!-- Imprime cada módulo dentro de un elemento de lista HTML -->
            <?php endforeach; ?> <!-- Finaliza el ciclo foreach de PHP -->
        </ul> <!-- Cierra la lista no ordenada -->

        <div class="formulario"> <!-- Abre la sección del formulario interactivo -->
            <h2>Registro de Aspirantes / Alumnos</h2> <!-- Muestra el título del formulario -->
            <form method="POST" action=""> <!-- Crea el formulario que envía datos por POST a este mismo archivo -->
                <label for="nombre">Nombre completo:</label> <!-- Etiqueta asociada al campo de texto del nombre -->
                <input type="text" id="nombre" name="nombre" placeholder="Ej. Ana Elisa Ramírez" required> <!-- Campo de texto obligatorio para capturar el nombre -->

                <label for="grupo">Selecciona tu grupo:</label> <!-- Etiqueta asociada al menú desplegable de grupos -->
                <select id="grupo" name="grupo"> <!-- Menú desplegable para elegir el grupo -->
                    <option value="1EV">1EV - Primer Semestre</option> <!-- Opción para primer semestre -->
                    <option value="3EV">3EV - Tercer Semestre</option> <!-- Opción para tercer semestre -->
                    <option value="5EV">5EV - Quinto Semestre</option> <!-- Opción para quinto semestre -->
                </select> <!-- Cierra el menú desplegable -->

                <button type="submit">Generar pase de bienvenida</button> <!-- Botón que envía el formulario al servidor -->
            </form> <!-- Cierra el formulario -->

            <?php if ($mensajeBienvenida != ""): ?> <!-- Comprueba si PHP generó un mensaje de bienvenida tras enviar el formulario -->
                <div class="alerta"> <!-- Abre el contenedor visual del mensaje de bienvenida -->
                    <?php echo $mensajeBienvenida; ?> <!-- Imprime el saludo personalizado generado en el servidor -->
                </div> <!-- Cierra el contenedor del mensaje -->
            <?php endif; ?> <!-- Cierra la estructura condicional if de PHP -->
        </div> <!-- Cierra la sección del formulario -->

        <footer> <!-- Abre el pie de página -->
            <p>Página generada dinámicamente con PHP el <?php echo date("d/m/Y"); ?> | Zacualtipán, Hidalgo.</p> <!-- Imprime la fecha actual del servidor con la función date() de PHP -->
        </footer> <!-- Cierra el pie de página -->
    </div> <!-- Cierra el contenedor principal -->

</body> <!-- Cierra el cuerpo de la página -->
</html> <!-- Cierra el documento HTML -->