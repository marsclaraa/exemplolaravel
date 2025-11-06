<div>
    <!-- Exibindo mensagens de erro ou sucesso -->
    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="edit">
        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" wire:model="nome" class="form-control" id="nome">
            @error('nome') 
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="quantidade" class="form-label">Quantidade</label>
            <input type="number" wire:model="quantidade" class="form-control" id="quantidade" min="1">
            @error('quantidade') 
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="valor" class="form-label">Valor</label>
            <input type="number" wire:model="valor" class="form-control" id="valor" step="0.01" min="0">
            @error('valor') 
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>
</div>
