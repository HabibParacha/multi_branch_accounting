<?php

namespace App\View\Components;

use App\Models\City;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CitySelect extends Component
{
    public $cities;
    public $value;

    /**
     * Create a new component instance.
     */
    public function __construct($value = null)
    {
        $this->value = $value;
        $this->cities = City::query()->active()->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.city-select');
    }
}
