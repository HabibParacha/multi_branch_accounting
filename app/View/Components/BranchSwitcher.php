<?php

namespace App\View\Components;

use App\Models\Branch;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BranchSwitcher extends Component
{
    public $branches;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->branches = auth()->user()?->hasRole('super-admin')
            ? Branch::active()->orderBy('name')->get()
            : collect();
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.branch-switcher');
    }
}
