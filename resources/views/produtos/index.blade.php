<h1>Produtos</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="/produtos" method="POST">
    @csrf
    <input type="text" name="nome" placeholder="Nome do produto">
    <input type="text" name="preco" placeholder="Preço">
    <button type="submit">Cadastrar</button>
</form>

<ul>
@foreach($produtos as $produto)
    <li>{{ $produto->nome }} - R$ {{ $produto->preco }}</li>
@endforeach
</ul>
