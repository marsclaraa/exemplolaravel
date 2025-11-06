<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;

class UserIndex extends Component
{

    public $search = ''; //deixar vazio pois a pesqisa será na funçaõ render

    public function render()
    {
        $users = User::where('name', 'like', '%'.$this->search.'%')->get();
    
        return view('livewire.user.user-index', compact('users'));
    }

    public function delete($userId){
        $user = User::find($userId);

        if($user)
            $user->delete();
        session()->flash('success', 'excluído');
    }
}
