<div>
    <nav class="navbar navbar-expand-lg bg-dark border-bottom border-body">
        <div class="container-fluid">
            <a class="navbar-brand text-white">Moda Express</a>
            <ul class="navbar-nav ms-auto">
                <li><span class="navbar-text me-3 text-white">Olá, {{ $user->name }}</span> </li>
                <li> <button class="btn btn-outline-light btn-sm" wire:click="logout">Sair</button></li>
            </ul>

        </div>
</nav>

 <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3 p-5">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Cadastro de Produtos</h5>
                        <p class="card-text">Gerencie os produtos da loja</p>
                        <a href="{{ route('produto.index') }}" class="btn btn-outline-dark">Acessar</a>
                    </div>
                </div>
            </div>
            {{-- <div class="col-md-4 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Gestão de Estoque</h5>
                        <p class="card-text">Controle as movimentações</p>
                        <a href="{{ route('stock') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</div>