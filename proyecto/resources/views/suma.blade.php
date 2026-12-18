@extends('layouts.app')

@section('content')<!--aqui se mostrara el contenido de la vista que extienda este layout-->
<h2>Sumar 2 numeros</h2>
<form action="/suma" method="POST">
  @csrf
  <label for="num1">Número 1:</label>
  <input type="number" name="num1" id="num1" required>
  <br>
  <label for="num2">Número 2:</label>
  <input type="number" name="num2" id="num2" required>
  <br>
  <button type="submit">Sumar</button>
</form>
<br>
Resultado de la suma: {{ $resultado ?? 'Todavia no se ha realizado la suma' }}
@endsection
