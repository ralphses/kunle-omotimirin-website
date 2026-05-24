<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Head extends Component
{
    public $title;
    public $description;
    public $keywords;

    public function __construct($title = 'Kunle', $description = '', $keywords = '')
    {
        $this->title = $title;
        $this->description = $description;
        $this->keywords = $keywords;
    }

    public function render()
    {
        return view('components.head');
    }
}
