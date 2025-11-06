<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class UserEdit extends Component
{

    public $userId;
    public $name;
    public $email;
    public $password;

    public function mount($id){
        $this->userId = $id;
        $user = User::find($this->userId);

        if($user){
            $this->name = $user -> name; //serve para mostrar na tela os dados do banco de dados
            $this->email = $user ->email;
        }
    }

    public function update(){
        $user = User::find($this->userId); // procura o usuário

        if($this->password != null){
            $user->password = Hash::make($this->password);
        } //verifica se a senha foi digitada no campo do formulário para não dar senha vazia

            $user->name = $this->name;
            $user->email = $this->email;

            $user->save();

            session()->flash('success', 'Atualizado'); //o flash serve para disparar a mensagem na tela
     
        
    }
    public function render()
    {
        return view('livewire.user.user-edit');
    }
}
