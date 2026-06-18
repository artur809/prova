@extends('layouts.app')
 
@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="fw-bolder mb-4">Categorias</h2>
 
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
 
            <a href="{{ route('categoria.create') }}" class="btn btn-primary mb-3">Nova Categoria</a>
            
            <form action="{{ route('categoria.search') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="filtro" class="form-control" placeholder="Buscar categoria..." value="{{ $filtro }}">
                    <button class="btn btn-primary" type="submit">Buscar</button>
                </div>
            </form>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categorias as $categoria)
                        <tr>
                            <td>{{ $categoria->id }}</td>
                            <td>{{ $categoria->nome }}</td>
                            <td>
                                <a href="{{ route('categoria.edit', $categoria->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('categoria.destroy', $categoria->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Deseja deletar?')">Deletar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
 