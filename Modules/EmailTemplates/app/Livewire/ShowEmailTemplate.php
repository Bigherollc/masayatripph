<?php

use Livewire\Component;
use App\Models\EmailTemplate;

class ShowEmailTemplate extends Component
{
    public $templateId;
    public $template;

    public function mount($templateId)
    {
        if ($templateId == 0)
            $this->template = null;
        else
            $this->template = EmailTemplate::find($templateId);
    }

    public function backToList()
    {
        $this->emitUp('backToList'); // Notify parent to go back
    }

    public function render()
    {
        return view('livewire.email_template_show');
    }
}
