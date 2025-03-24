<?php

namespace Modules\EmailTemplates\Livewire;

use App\Mail\TestMail;
use App\Models\EmailTemplate;
use App\Models\EmailTemplateVariable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Modules\EmailTemplates\Emails\DynamicEmail;
use Modules\EmailTemplates\Events\RequestResetPassword;
use Modules\EmailTemplates\Events\UserRegistered;

class EmailTemplates extends Component
{
    public $columns, $tagsColumns, $emailTemplates, $emailTags, $test_email;
    public $showCreateTag, $showEmailForm, $selectedTemplate;
    public $variable_id, $variable_key, $variable_value;
    public function mount()
    {

        $this->emailTemplates = EmailTemplate::orderBy("id", "asc")->get();
        $this->emailTags = EmailTemplateVariable::orderBy("id", "asc")->get();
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
        $this->variable_id = null;
        $this->variable_key = "";
        $this->variable_value = "";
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
                default:
                    Mail::to($this->test_email)->send(new DynamicEmail(
                        $this->selectedTemplate->template_key,
                        [],
                        $user,
                    ));
            }

            session()->flash('email-send', "Please check your test email.");
            $this->showEmailModal();
        } catch (\Throwable $th) {
            \Debugbar::addMessage("Error:" . $th->getMessage());
        }
    }

    public function saveVariable()
    {
        $this->validate([
            "variable_id" => "nullable",
            "variable_key" => "required|string|max:255",
            "variable_value" => "required",
        ]);


        $result = EmailTemplateVariable::updateOrCreate(
            ["id" => $this->variable_id],
            [
                "variable_key" => $this->variable_key,
                "variable_value" => $this->variable_value,
                "global" => true,
            ]
        );
        $this->showTagForm();
        $this->emailTags = EmailTemplateVariable::orderBy("id", "asc")->get();
        session()->flash('variable-saved', "Variable Successfully Saved.");
    }

    public function selectVariable($id)
    {
        $this->reset(['variable_id', 'variable_key', 'variable_value']);
        $variable = EmailTemplateVariable::find($id); // Fetch the record from the database

        if ($variable) {
            $this->variable_id = $variable->id;
            $this->variable_key = $variable->variable_key;
            $this->variable_value = $variable->variable_value;

        }
    }

    public function deleteVariable($id){
        EmailTemplateVariable::find($id)->delete();
        session()->flash('variable-saved', "Deleted Successfully!");
        $this->showCreateTag = !$this->showCreateTag;
    }

    public function render()
    {
        return view("emailtemplates::livewire.email_template_setting");
    }
}
