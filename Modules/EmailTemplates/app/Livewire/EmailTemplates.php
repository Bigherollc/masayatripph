<?php

namespace Modules\EmailTemplates\Livewire;

use App\Mail\TestMail;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class EmailTemplates extends Component
{
    public $columns, $emailTemplates, $selectedTemplateId, $templateKeys;
    public $template_key, $template_name, $template_subject, $template_id, $template_tags, $template_content;
    public $selectedTemplate, $value;
    public function mount()
    {
        $this->emailTemplates = EmailTemplate::orderBy("id", "asc")->get();
        $this->columns = [
            ["title" => "ID", "key" => "id"],
            ["title" => "Name", "key" => "name"],
            ["title" => "Template Key", "key" => "template_key"],
            ["title" => "Tags", "key" => "tags"],
            ["title" => "Status", "key" => "status"]
        ];
        $this->selectedTemplateId = null;
        $this->templateKeys = [
            "welcome-email",
            "password-reset-email",
            "forgot-password-email",
            "hotel-booking-confirmation-email",
            "tour-receipt-email",
            "masaya-points-receipt-email",
            "voucher-receipt-email",
        ];

        $this->template_id = null;
        $this->template_name = null;
        $this->template_subject = null;
        $this->template_tags = null;
        $this->template_content = null;
    }

    public function showTemplate($id)
    {
        if ($id == 0) {
            $this->selectedTemplate = null;
        }
        $this->selectedTemplateId = $id;
        $this->selectedTemplate = EmailTemplate::find($id);
    }

    public function backToList()
    {
        $this->selectedTemplateId = null;
    }

    public function onTemplateKeyChange($templateKey)
    {
        $selectedTemplate = EmailTemplate::where("template_key", $templateKey)->first();

        if ($selectedTemplate) {
            $this->template_id = $selectedTemplate->id;
            $this->template_name = $selectedTemplate->name;
            $this->template_subject = $selectedTemplate->subject;
            $this->template_tags = $selectedTemplate->tags;
            // $this->template_content = $selectedTemplate->content;

            // $this->dispatch("templateContentUpdated", ["content" => $this->template_content]);
        }
    }

    public function store()
    {

        $this->validate([
            "template_name" => "required|string|max:255",
            "template_subject" => "required|string|max:255",
            "template_content" => "required|string",
        ]);

        EmailTemplate::updateOrCreate(
            ["template_key" => $this->template_key],
            [
                "name" => $this->template_name,
                "subject" => $this->template_subject,
                "tags" => $this->template_tags,
                "content" => $this->template_content,
            ]
        );

        session()->flash("message", "Template saved successfully!");
    }

    public function updatedValue($value)
    {

    }

    public function render()
    {
        return view("emailtemplates::livewire.email_template_setting");
    }
}
