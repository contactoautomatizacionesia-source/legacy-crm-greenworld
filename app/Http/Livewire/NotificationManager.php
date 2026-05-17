<?php

namespace App\Http\Livewire;

use Livewire\Component;

class NotificationManager extends Component
{
    public $message = '';
    public $type = 'success';
    public $show = false;

    protected $listeners = ['notify'];

    public function notify($message, $type = 'success')
    {
        $this->message = $message;
        $this->type = $type;
        $this->show = true;

        // Auto-dismiss after 4 seconds
        $this->dispatchBrowserEvent('start-timer');
    }

    public function render()
    {
        return view('livewire.notification-manager');
    }
}
