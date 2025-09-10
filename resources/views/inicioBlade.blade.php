<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
</head>

<body class="container">
    Directivas de datos
    <div>
        <br>
        {{ $variableTexto }}
        {!! $variableHTML !!}
    </div>
    Directivas de control de flujo
    <div>
        @if ($variableNumericaEdad < 18)
            <h2>Es Menosr de edad</h2>
        @elseif($variableNumericaEdad >= 19 && $variableNumericaEdad <= 30)
            <h2>No es Adolecente</h2>
        @else
            <h2>Ya esta grande</h2>
        @endif
    </div>
    <div>
        @switch($tipoCafe)
            @case(1)
                <h3>Cafe con leche</h3>
            @break

            @case(2)
                <h3>Cafe manchado</h3>
            @break

            @case(3)
                <h3>Cafe americano</h3>
            @break

            @default
                <h3>No solicito cafe</h3>
        @endswitch
    </div>
    <div>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Telefono</th>
                    <th scope="col">Edad</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($variableArray as $item)
                    <tr>
                        <td>{{ $item['id'] }}</td>
                        <td>{{ $item['nombre'] }}</td>
                        <td>{{ $item['telefono'] }}</td>
                        <td>{{ $item['edad'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>
        @php
            $i = 1;
        @endphp
        <ul>
            @for (;;)
                <li>Numero {{ $i }} {{ $i++ }}</li>
                @if ($i == 11)
                    @break
                @endif
            @endfor
    </div>
    <div>
        @php
            $j = 1;
        @endphp
        <ul>
            @while ($j <= 10)
                <li>Numero {{ $j }} {{ $j++ }}</li>
            @endwhile
        </ul>
    </div>
    {{-- @dd($variableArray) --}}
    {{-- Hola comentario --}}
    <!--<h2>Hola Comentario</h2>-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous">
    </script>
</body>
<html>
