<?php

namespace Modules\EmailTemplates\Livewire;

use App\Models\EmailTemplateVariable;
use Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use App\Models\EmailTemplate;
use Modules\EmailTemplates\Emails\DynamicEmail;
use Modules\EmailTemplates\Events\RequestResetPassword;
use Modules\EmailTemplates\Events\UserRegistered;

class ShowEmailTemplate extends Component
{
    public $templateId, $value;
    public $template, $templateKeys, $test_email;
    public $template_key, $template_name, $template_subject, $template_id, $template_tags, $template_content, $template_status;

    public function mount()
    {
        $templateId = request()->query("id");
        $this->template_tags = EmailTemplateVariable::where("global", true)
            ->pluck('variable_key')
            ->toArray();

        $this->templateKeys = [
            [
                "key" => "welcome-email",
                "tags" => "[user_name], [website_link]",
            ],
            [
                "key" => "password-reset-email",
                "tags" => "[user_name], [reset_password_link], [request_date_time]",
            ],
            // [
            //     "key" => "forgot-password-email",
            //     "tags" => "[user_name], [reset_password_link], [request_date_time]",
            // ],
            [
                "key" => "hotel-booking-confirmation-email",
                "tags" => "[user_name], [reset_password_link], [request_date_time]",
            ],
            [
                "key" => "tour-receipt-email",
                "tags" => "[user_name], [reset_password_link], [request_date_time]",
            ],
            [
                "key" => "masaya-points-receipt-email",
                "tags" => "[user_name], [reset_password_link], [request_date_time]",
            ],
            [
                "key" => "voucher-receipt-email",
                "tags" => "[user_name], [reset_password_link], [request_date_time]",
            ]
        ];

        if ($templateId == 0) {
            $this->template = null;
        } else {
            $this->template = EmailTemplate::find($templateId);

            $this->template_key = $this->template->template_key;
            // $selectedTemplate = collect($this->templateKeys)->firstWhere('key', $this->template->template_key);
            // $this->template_tags = $selectedTemplate['tags'];
            // dd($this->template_tags);
            $this->templateId = $this->template->id;
            $this->template_name = $this->template->name;
            $this->template_subject = $this->template->subject;
            $this->template_content = $this->template->content;
            $this->template_status = $this->template->status;
        }
    }

    public function store()
    {
        // try {
        $this->validate([
            "template_key" => "required|string|unique:email_templates,template_key,$this->templateId,id",
            "template_name" => "required|string|max:255",
            "template_subject" => "required|string|max:255",
            "template_content" => "required",
            "template_status" => "nullable",
        ]);

        $this->template_status ??= true;

        $result = EmailTemplate::updateOrCreate(
            ["id" => $this->templateId],
            [
                "template_key" => $this->template_key,
                "name" => $this->template_name,
                "subject" => $this->template_subject,
                "status" => $this->template_status,
                "tags" => "tags",
                "content" => $this->template_content,
            ]
        );

        // session()->flash("success", "Template saved successfully!");
        return redirect()->route('email-templates')->with('success-saved', 'Template saved successfully!');
        // } catch (\Throwable $th) {
        //     \Debugbar::addMessage("Something went wrong: " . $th->getMessage(), 'error');
        //     session()->flash("error", "Something went wrong." . $th->getMessage());
        // }
    }

    public function onTemplateKeyChange($templateKey)
    {
        // $selectedTemplate = collect($this->templateKeys)->firstWhere('key', $templateKey);
        // $this->template_tags = $selectedTemplate['tags'];
    }

    public function sendTestEmail()
    {
        try {
            $this->validate([
                "test_email" => "required|email",
            ]);

            // Check if template exists
            if (!$this->template) {
                session()->flash('error', "Template not found.");
                return;
            }

            // Verify email configuration is loaded
            $mailHost = config('mail.mailers.smtp.host');
            if (!$mailHost) {
                session()->flash('error', "Email configuration not set. Please configure email settings first.");
                \Log::error('Email configuration missing', [
                    'mail_host' => $mailHost,
                    'mail_config' => config('mail.mailers.smtp')
                ]);
                return;
            }

            $user = \Auth::user();
            
            // Use $this->template instead of undefined $this->selectedTemplate
            switch ($this->template->template_key) {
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
                        $this->template->template_key,
                        [],
                        $user,
                    ));
            }

            \Log::info('Test email sent successfully', [
                'recipient' => $this->test_email,
                'template_key' => $this->template->template_key,
                'mail_host' => config('mail.mailers.smtp.host')
            ]);

            session()->flash('email-send', "Test email sent successfully to {$this->test_email}. Please check your inbox.");
            
            // Clear the test email field after sending
            $this->test_email = '';
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Re-throw validation exceptions to show errors in UI
            throw $e;
        } catch (\Throwable $th) {
            \Log::error("Error sending test email: " . $th->getMessage(), [
                'exception' => $th,
                'template_key' => $this->template->template_key ?? 'unknown',
                'test_email' => $this->test_email,
                'mail_config' => [
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'from_address' => config('mail.from.address')
                ]
            ]);
            
            session()->flash('error', "Failed to send test email: " . $th->getMessage());
        }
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
