<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de cursos</title>
    @vite('resources/css/app.css')
</head>
<body class="container p-8">
    <h1 class="text-3xl">Lista de Cursos</h1>
    <div class="mt-4 border">
        <table class="table-auto">
            <thead>
            <tr class="text-left">
                <th class="px-4 py-2">Nombre</th>
                <th class="px-4 py-2">Descripción</th>
            </tr>
            </thead>
            <tbody>
            @foreach($cursos as $curso)
                <tr>
                    <td class="px-4 py-2">{{ $curso->nombre }}</td>
                    <td class="px-4 py-2">{{ $curso->descripcion }}</td>
                </tr>
            @endforeach
            </tbody>

        </table>
    </div>
</body>
</html>
