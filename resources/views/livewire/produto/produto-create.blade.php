
<div>
 <form wire:submit.prevent='store'>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Nome</label>
    <input type="text" wire:model="nome" class="form-control" id="nome" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Quantidade</label>
    <input type="number"  wire:model="quantidade" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Valor</label>
    <input type="decimal" wire:model="valor" class="form-control" id="valor">
  </div>
  
  <button type="submit" class="btn btn-primary">Cadastrar</button>
</form>
</div>

