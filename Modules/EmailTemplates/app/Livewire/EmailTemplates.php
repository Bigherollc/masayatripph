<?php

namespace Modules\EmailTemplates\Livewire;

use App\Mail\TestMail;
use App\Models\EmailTemplate;
use App\Models\EmailTemplateVariable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Modules\EmailTemplates\Events\RequestResetPassword;
use Modules\EmailTemplates\Events\UserRegistered;

class EmailTemplates extends Component
{
    public $columns, $tagsColumns, $emailTemplates, $emailTags, $test_email;
    public $showCreateTag, $showEmailForm, $selectedTemplate;
    public function mount()
    {
        $this->emailTemplates = EmailTemplate::orderBy("id", "asc")->get();
        $this->emailTags = EmailTemplateVariable::orderBy("id","asc")->get();
        $this->columns = [
            ["title" => "ID", "key" => "id"],
            ["title" => "Name", "key" => "name"],
            ["title" => "Template Key", "key" => "template_key"],
            ["title" => "Status", "key" => "status"]
        ];

        $this->tagsColumns = [
            ["title" => "ID", "key" => "id"],
            ["title" => "Variable/Tag Key", "key" => "variable_key"],
            ["title" => "Variable/Tag Value", "key" => "variable_value"],
        ];

        $this->showCreateTag = false;
        $this->showEmailForm = false;
    }

    public function showTagForm()
    {
        $this->showCreateTag = !$this->showCreateTag;
    }

    public function showEmailModal($id = null)
    {
        if ($id) {
            $this->selectedTemplate = EmailTemplate::find($id);
        }
        $this->showEmailForm = !$this->showEmailForm;
    }

    public function sendTestEmail()
    {
        try {
            $this->validate([
                "test_email" => "required",
            ]);

            $user = \Auth::user();
            switch ($this->selectedTemplate->template_key) {
                case 'welcome-email':
                    event(new UserRegistered(
                        $user,
                        $this->test_email
                    ));
                    break;
                case 'password-reset-email':
                    event(new RequestResetPassword($this->test_email));
                    break;
                case 'hotel-booking-confirmation-email':
                    event(new RequestResetPassword($user));
            }

            session()->flash('email-send', "Please check your test email.");
            $this->showEmailModal();
        } catch (\Throwable $th) {
            \Debugbar::addMessage("Error:". $th->getMessage());
        }
    }

    public function storeVariable(){

    }

    public function updateVariable($id){

    }

    public function render()
    {
        return view("emailtemplates::livewire.email_template_setting");
    }
}
