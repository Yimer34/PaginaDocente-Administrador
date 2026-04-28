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
            <h1>Tutor PHP para videos</h1>
            <p>Creacion de videos mediante IA vericacion </p>
        </div>
    </div>
</header>

<nav>
    <?php
    include 'menu.html';
    ?>
</nav>

<section>
    <form action="Docente/homedocente.php" method = "POST"></form>
    <table>
        <thead>
            <tr><th colspan ="2">Datos de usuario</th></tr>
        </thead>
        <tbody>
            <tr>
                <th>login</th>
                <td><input type="text" name=login></td>
            </tr>
            <tr>
                <th>password</th>
                <td><input type="password" name = clave></td>
            </tr>
            <tr>
                <td><input type="submit" name="enviar"></td>
                <td><input type="reset" name="restablecer"></td>
            </tr>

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