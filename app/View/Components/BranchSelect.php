<?php

namespace App\View\Components;

use App\Models\Branch;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BranchSelect extends Component
{
    public $branches;
    public $selected;
    public $visible;

    public function __construct($selected = null, $visible = false)
    {
        $this->selected = $selected;
        $this->visible = $visible;

        $user = auth()->user();

        if ($user->hasRole('super-admin')) {
            $this->branches = Branch::orderBy('name')->get();
        } else {
            $this->branches = Branch::where('id', $user->branch_id)
                ->orderBy('name')
                ->get();
        }
    }


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.branch-select');
    }
}
