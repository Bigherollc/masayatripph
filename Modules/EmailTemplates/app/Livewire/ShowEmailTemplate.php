<?php

namespace Modules\EmailTemplates\Livewire;

use Livewire\Component;
use App\Models\EmailTemplate;

class ShowEmailTemplate extends Component
{
    public $templateId, $value;
    public $template, $templateKeys;
    public $template_key, $template_name, $template_subject, $template_id, $template_tags, $template_content, $template_status;

    public function mount()
    {
        $templateId = request()->query("id");
        $this->templateKeys = [
            "welcome-email",
            "password-reset-email",
            "forgot-password-email",
            "hotel-booking-confirmation-email",
            "tour-receipt-email",
            "masaya-points-receipt-email",
            "voucher-receipt-email",
        ];
        if ($templateId == 0) {
            $this->template = null;
        } else {
            $this->template = EmailTemplate::find($templateId);
            $this->template_key = $this->template->template_key;
            $this->template_id = $this->template->id;
            $this->template_name = $this->template->name;
            $this->template_subject = $this->template->subject;
            $this->template_tags = implode(" ", json_decode($this->template->tags));
            $this->template_content = $this->template->content;
            $this->template_status = $this->template->status;
        }
    }

    public function store()
    {

        $this->validate([
            "template_name" => "required|string|max:255",
            "template_subject" => "required|string|max:255",
            "template_content" => "required",
            "template_status" => "required",
        ]);

        EmailTemplate::updateOrCreate(
            ["id" => $this->template_id],
            [
                "name" => $this->template_name,
                "subject" => $this->template_subject,
                "status" => $this->template_status,
                // "tags" => $this->template_tags,
                "content" => $this->template_content,
            ]
        );

        // session()->flash("success", "Template saved successfully!");
        return redirect()->route('email-templates')->with('success-saved', 'Template saved successfully!');
    }

    public function backToList()
    {
        $this->emitUp('backToList'); // Notify parent to go back
    }

    public function render()
    {
        return view('emailtemplates::livewire.email_template_show');
    }
}
