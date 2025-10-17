<?php

namespace App\Http\Livewire\Content\Admin\Blog\PostBlog;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class PostBlogIndex extends Component
{
    use AuthorizesRequests;
    
    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Post-Blog-Index');
    }

    public function render()
    {
        $title  = "Post Blog";
        $footer = "";
        return view('livewire.content.admin.blog.post-blog.post-blog-index', compact('title', 'footer'));
    }
}
