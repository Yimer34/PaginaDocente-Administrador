<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colegio Mayor del Cauca - Inicio</title>
    <!-- CSS Externo - Asegúrate que estilos.css está en la MISMA carpeta -->
    <link rel="stylesheet" href="css/estilos.css">
    <!-- Si está en una carpeta css/, usa: href="css/estilos.css" -->
</head>
<body>

<header>
    <div class="logo-container">
        <span class="logo-icon">🏛️</span>
        <div>
            <h1>Tutor PHP</h1>
            <p>Innovación, Tecnología y Excelencia</p>
        </div>
    </div>
</header>

<nav>
   <?php
    include 'menu.html';
    ?> 

</nav>

<section>
    <h2>📚 Mision</h2>
    <p>Bienvenido al sistema de aprendizaje del Colegio Mayor del Cauca. Aquí encontrarás recursos de programación, inteligencia artificial y bases de datos.</p>

   <table border="1" cellpadding="10" cellspacing="0" style="border-collapse: collapse; width: 100%;">
    <tr style="background-color: #f2f2f2;">
        <th>Elemento</th>
        <th>Descripción</th>
    </tr>
    <tr>
        <td><strong>Misión</strong></td>
        <td>Desarrollar y difundir tutoriales en video apoyados por inteligencia artificial que faciliten el aprendizaje accesible, innovador y de calidad, promoviendo el uso ético de la tecnología y el fortalecimiento de competencias digitales en la comunidad educativa.</td>
    </tr>
    <tr>
        <td><strong>Enfoque</strong></td>
        <td>Uso de herramientas de inteligencia artificial para la creación eficiente de contenido educativo audiovisual.</td>
    </tr>
    <tr>
        <td><strong>Propósito</strong></td>
        <td>Democratizar el acceso al conocimiento mediante recursos digitales dinámicos y comprensibles.</td>
    </tr>
    <tr>
        <td><strong>Público objetivo</strong></td>
        <td>Estudiantes, docentes y comunidad en general interesados en el aprendizaje digital.</td>
    </tr>
    <tr>
        <td><strong>Valores clave</strong></td>
        <td>Innovación, accesibilidad, ética digital, calidad educativa, inclusión.</td>
    </tr>
</table>

    
</section>

<footer>
    <p>Colegio Mayor del Cauca - Todos los derechos reservados © 2025</p>
    <p>📍 Calle 5 # 8-20, Popayán | 📞 (602) 8234567</p>
</footer>

</body>
</html>