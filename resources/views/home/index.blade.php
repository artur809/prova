@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-8">
            @foreach($postagens as $postagem)
                <article>
                    <header class="mb-4">
                        <h1 class="fw-bolder mb-1">{{ $postagem->titulo }}</h1>
                        <div class="text-muted fst-italic mb-2">Postado em {{ $postagem->created_at->format('d/m/Y') }} por {{ $postagem->autor ?? 'anônimo' }}</div>
                        <a class="badge bg-secondary text-decoration-none link-light" href="#">{{ $postagem->categoria->nome }}</a>
                    </header>
                    <section class="mb-3">
                        <p class="fs-5 mb-4">{{ $postagem->texto }}</p>
                    </section>
                </article>

                <button class="btn btn-sm btn-link mb-3 toggle_comments">Ver/ocultar comentários</button>

                <section class="mb-5 comments_section">
                    <div class="card bg-light">
                        <div class="card-body">
                            <form action="{{ route('comentario.store', $postagem->id) }}" method="POST" class="mb-4">
                                @csrf
                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="text" name="autor" class="form-control mb-2" placeholder="Your name" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-10">
                                        <textarea class="form-control @error('texto') is-invalid @enderror" name="texto" rows="2" placeholder="Join the discussion and leave a comment!"></textarea>
                                        @error('texto')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-primary w-100 h-100" type="submit">Enviar</button>
                                    </div>
                                </div>
                            </form>

                            @foreach($postagem->comentarios as $comentario)
                                <div class="d-flex mb-4">
                                    <div class="flex-shrink-0"><img class="rounded-circle" src="https://dummyimage.com/50x50/ced4da/6c757d.jpg" alt="..." /></div>
                                    <div class="ms-3">
                                        <div class="fw-bold">{{ $comentario->autor ?? 'Anônimo' }}</div>
                                        {{ $comentario->texto }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <hr>
            @endforeach
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Search</div>
                <div class="card-body">
                    <form action="{{ route('index') }}" method="GET">
                        <div class="input-group">
                            <input class="form-control" type="text" name="busca" placeholder="Enter search term..." value="{{ request('busca') }}" />
                            <button class="btn btn-primary" type="submit">Go!</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header">Categories</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <ul class="list-unstyled mb-0">
                                @foreach($categorias->take(ceil($categorias->count()/2)) as $categoria)
                                    <li><a href="#">{{ $categoria->nome }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="col-sm-6">
                            <ul class="list-unstyled mb-0">
                                @foreach($categorias->skip(ceil($categorias->count()/2)) as $categoria)
                                    <li><a href="#">{{ $categoria->nome }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection