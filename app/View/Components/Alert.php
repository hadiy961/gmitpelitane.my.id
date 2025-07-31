<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Alert extends Component
{
    public $type;
    public $title;
    public $icon;

    public function __construct($type = 'info', $title = null)
    {
        $this->type = $type;

        // Default title if not provided
        $this->title = $title ?? ucfirst($type);

        // Map icon by type
        $this->icon = match ($type) {
            'success' => 'solar:check-read-line-duotone',
            'error' => 'solar:danger-triangle-bold-duotone',
            'warning' => 'solar:shield-warning-line-duotone',
            'info' => 'solar:info-circle-bold-duotone',
            'primary' => 'solar:bell-bing-bold-duotone',
            'secondary' => 'solar:bicycling-round-bold-duotone',
            'dark' => 'solar:balloon-bold-duotone',
            default => 'solar:info-circle-bold-duotone',
        };
    }

    public function render()
    {
        return view('components.alert');
    }
}
