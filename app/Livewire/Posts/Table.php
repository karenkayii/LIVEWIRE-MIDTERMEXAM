<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;
class Table extends Component
{
    public $posts;

    protected $listeners = ['postArchived' => '$refresh'];
    public function mount()
    {
        $this->posts = Post::latest()->get();
    }
    public function render()
    {
        return view('livewire.posts.table');
    }
}
