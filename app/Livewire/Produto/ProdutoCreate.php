<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{
    public $nome;
    public $valor;
    public $quantidade;

    protected $rules = [
        'nome' => 'required|max:100',
        'descricao' => 'required',
        'preco' => 'required|decimal:10,2',
        'quantidade'=> 'required|integer',
        'quantidade_minima'=> 'required|integer'

    ];

    protected $messages = [
        'nome.required' => 'Preencher nome',
        'preco.required' => 'Preencher valor',
        'preco.decimal' => 'O preco deve ser um decimal',
        'quantidade.required' => 'Preencher quantidade',
        'quantidade_minima.required' => 'Preencher quantidade',
        'quantidade_minima.integer' => 'A quantidade deve ser um número inteiro',
        'quantidade.integer' => 'A quantidade deve ser um número inteiro',
        'nome.max' => 'O nome não pode passar de 100 caracters',
    ];

    public function store(){

        $this ->validate();
        
        Produto::create([
            'nome'=> $this->nome,
            'valor'=> $this->valor,
            'quantidade'=> $this->quantidade,
        ]);

        session()->flash('success', 'Cadastrado com Sucesso');
    }
    
    public function render()
    {
        return view('livewire.produto.produto-create');
    }

}