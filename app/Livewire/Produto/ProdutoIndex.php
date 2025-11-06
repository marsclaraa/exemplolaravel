<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoIndex extends Component
{

    public $search = ''; //deixar vazio pois a pesqisa será na funçaõ render

    public function render()
    {
        $produtos = Produto::where('nome', 'like', '%'.$this->search.'%')->get();
    
        return view('livewire.produto.produto-index', compact('produtos'));
    }

    public function delete($produtoId){
        $produto = Produto::find($produtoId);

        if($produto)
            $produto->delete();
        session()->flash('success', 'excluído');
    }
    
}
