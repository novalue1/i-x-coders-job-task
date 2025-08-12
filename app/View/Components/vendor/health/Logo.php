<?php
declare(strict_types=1);

namespace Spatie\Health\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Logo extends Component
{
    public function render(): View
    {
        return view('health::logo');
    }
}
