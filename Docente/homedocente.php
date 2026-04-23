<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colegio Mayor del Cauca - Inicio</title>
    <!-- CSS Externo - Asegúrate que estilos.css está en la MISMA carpeta -->
    <link rel="stylesheet" href="../cs/estilos.css">
    <!-- Si está en una carpeta css/, usa: href="css/estilos.css" -->
</head>
<body>

<header>
    <div class="logo-container">
        <span class="logo-icon">🏛️</span>
        <div>
            <h1>Tutor PHP para videos</h1>
            <p>Creacion de videos mediante IA</p>
        </div>
    </div>
</header>

<nav>
    <?php
    include 'menudocente.html';
    ?>
</nav>

<section>
    <?php
    //iniciar session_id
    session_start
    ?>
    <h2>📚 Plataforma Educativa Digital</h2>
    <p>Bienvenido al sistema de aprendizaje del Colegio Mayor del Cauca. Aquí encontrarás recursos de programación, inteligencia artificial y bases de datos.</p>

    <h3>📊 Módulos disponibles</h3>
    <table>
        <thead>
            <tr><th>Módulo</th><th>Descripción</th><th>Estado</th></tr>
        </thead>
        <tbody>
            <tr><td>Variables</td><td>Tipos de datos y operadores</td><td>✅ Activo</td></tr>
            <tr><td>Formularios</td><td>Envío y validación de datos</td><td>✅ Activo</td></tr>
            <tr><td>Modelos IA</td><td>Integración con APIs de IA</td><td>🚀 Próximamente</td></tr>
            <tr><td>Base de Datos</td><td>MySQL y consultas SQL</td><td>✅ Activo</td></tr>
        </tbody>
    </table>

    <h3>📝 Contáctanos</h3>
    <form action="#" method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Tu nombre completo">

        <label for="email">Correo:</label>
        <input type="email" id="email" name="email" placeholder="tuemail@colegiomayor.edu.co">

        <label for="mensaje">Mensaje:</label>
        <textarea id="mensaje" name="mensaje" rows="3" placeholder="Escribe tu consulta..."></textarea>

        <input type="submit" value="Enviar">
        <input type="reset" value="Limpiar">
    </form>
</section>

<footer>
    <p>Colegio Mayor del Cauca - Todos los derechos reservados © 2025</p>
    <p>📍 Calle 5 # 8-20, Popayán | 📞 (602) 8234567</p>
</footer>

</body>
</html>