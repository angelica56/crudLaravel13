@extends("layouts.main")

@section("contenido")
   <div class="conteiner">
    <div class="row mt-4">
        <div class="col">
            <h2>Mi crud de productos con laravel 13</h2>
            <a href="{{ route("producto.create") }}" class="btn btn-primary">Agregar nuevo producto</a>
            <hr>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <td>Nombre</td>
                        <td>Precio</td>
                        <td>Stock</td>
                        <td>Editar</td>
                        <td>Eliminar</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
   </div>

@endsection()

