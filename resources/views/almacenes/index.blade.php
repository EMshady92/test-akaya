
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>

        <title>Laravel</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>

    </head>
    <body class="bg-gray-400">
        <div class="w-full h-screen ">
             <div class="w-full flex gap-x-3 place-items-center mt-3">

                @foreach ($almacenes as $almacen)
                    <div class="bg-gray-200 flex p-4 w-1/4 rounded-xl border-2 border-blue-500 justify-between">
                        <div class="w-1/4">
                        <h1>{{ $almacen->name }}</h1>
                        </div>
                        <div class="w-1/4">
                            <button class="boton-red px-3 rounded-lg border-2 border-transparent hover:border-blue-500 active:border-transparent">Ir Almacen</button>
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
    </body>
    <style>
        .boton-red{
            background-color: #d5072d;
            color: #ffff;
            /* width: 0.875rem; */
           /*  height: 0.5rem; */

        }
    </style>
</html>
