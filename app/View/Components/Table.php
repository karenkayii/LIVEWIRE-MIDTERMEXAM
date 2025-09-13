<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Table extends Component
{
    public $users;

    public function mount()
    {
        $this->users = User::all();
    }
    public function render(): View|Closure|string
    {
        return view('components.table');
    }
}
