<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

    <div class="container text-center">
  <div class="row">
    <div class="col">
      1 of 3
    </div>
    <div class="col-6">
      <h1>Hello, world!</h1>
    </div>
    <div class="col">
      3 of 3
    </div>
  </div>
  <div class="row">
    <div class="col">
      1 of 3
    </div>
    <div class="col-5">
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Titulo</th>
      <th scope="col">Descripcion</th>
      <th scope="col">creacion</th>
    <th scope="col">Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach($proyectos as $proyecto)
    <tr>
      <th scope="row">{{$proyecto->id}}</th>
      <td>{{$proyecto->nombre}}</td>
      <td>{{$proyecto->descripcion}}</td>
      <td>{{$proyecto->created_at}}</td>
     <td>
      <a href="{{ route('projects.edit', $proyecto->id) }}" class="btn btn-primary btn-sm">Editar</a>
      <a href="{{ url('projects/' . $proyecto->id) }}" class="btn btn-danger btn-sm"
         onclick="event.preventDefault(); document.getElementById('delete-form-{{$proyecto->id}}').submit();">
        Eliminar
      </a>
      <form id="delete-form-{{$proyecto->id}}" action="{{ route('projects.destroy', $proyecto->id) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
      </form>
     </td>
    </tr>
    @endforeach
    
  </tbody>
</table>    </div>
    <div class="col">
      3 of 3
    </div>
  </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>