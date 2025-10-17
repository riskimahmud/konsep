<?php

namespace App\Http\Livewire\Content\Admin\Blog\DashboardBlog;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class DashboardBlogIndex extends Component
{
    use AuthorizesRequests;
    
    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Dashboard-Blog-Index');
    }

    public function render()
    {
        $title  = "Dashboard Blog";
        $footer = "";
        return view('livewire.content.admin.blog.dashboard-blog.dashboard-blog-index', compact('title', 'footer'));
    }
}
