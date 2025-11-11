<div>
    <div class ="mb-3">
        <input type="text" wire:model.live='search' class= 'form control'>
    </div>
    <div class="mt-5">
        <div class="card">
            <div class="card-body">
                <table class= "table table houver">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Descricao</th>
                            <th>Quantidade</th>
                            <th>Quantidade Mínima</th>
                            <th>Preço</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produtos as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td>{{ $p->nome }}</td>
                                <td>{{ $p->descricao }}</td>
                                <td>{{ $p->quantidade }}</td>
                                <td>{{ $p->quantidade_minima }}</td>
                                <td>{{ $p->preco }}</td>
                            
                                <td>
                                 <a href="{{ route('produto.edit', $p->produtoId) }}" wire:click class="btn btn-sm btn-info">Editar</a>
                                    <button wire:click='delete({{ $p->id }})'
                                        class="btn btn-sm btn-danger">Excluir</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
