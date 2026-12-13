<?php

namespace App\View\Components;

use Illuminate\View\Component;

class IsActiveSwitch extends Component
{
    public function __construct(
        public string $name = 'is_active',
        public string $id = 'is_active',
        public bool $checked = true,
        public string $label = 'Status',
        public string $wrapperClass = 'col-6 mb-3',
    ) {}

    public function render()
    {
        return view('components.is-active-switch');
    }
}