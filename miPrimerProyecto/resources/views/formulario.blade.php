<!DOCTYPE html>
<html>
<head>
    <title>Formulario</title>

    <!-- Conexión al CSS -->
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>

<body class="body-form">

<div class="container">
    <h1>Formulario de usuario</h1>

    <form method="POST" action="/procesar">
        @csrf

        <input type="text" name="nombre" placeholder="Tu nombre" required>

        <input type="number" name="edad" placeholder="Tu edad" required>

        <button type="submit">Enviar</button>
    </form>
</div>

</body>
</html>