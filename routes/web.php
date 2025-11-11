<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\MovimentacaoCreate;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoEdit;
use App\Livewire\Produto\ProdutoIndex;
use App\Livewire\User\UserEdit;
use App\Livewire\User\UserIndex;
use App\Models\Produto;
use Illuminate\Support\Facades\Route;


Route::get('/', Login::class)->name('login');

Route::get('/dashboard', Dashboard::class)->middleware('auth')->name('dashboard');
Route::get('/user', UserIndex::class)->middleware('auth')->name('user.index');
Route::get('/user/edit/{id}', UserEdit::class)->middleware('auth')->name('user.edit');
Route::get('/produto/create', ProdutoCreate::class)->name('produto.create');
Route::get('/produto/index', ProdutoIndex::class)->name('produto.index');
Route::get('/produto/edit', ProdutoEdit::class)->name('produto.edit');
// Route::get('/movimentacao', MovimentacaoCreate::class)->name('movimentacao')->middleware('auth');