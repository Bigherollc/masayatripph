<?php

namespace Modules\GeneralSetting\Livewire;

use Livewire\Component;
use Modules\GeneralSetting\Models\SocialLogin;

class SocialLoginSetting extends Component
{
    public $provider;
    public $client_id;
    public $client_secret;
    public $redirect_url;
    public $status;

    protected $rules = [
        'provider' => 'required|in:google,facebook,twitter,linkedin',
        'client_id' => 'required|string',
        'client_secret' => 'required|string',
        'redirect_url' => 'required|string',
        'status' => 'required|in:1,0',
    ];

    public function mount()
    {
        $this->loadProviderData();
    }

    public function updatedProvider()
    {
        $this->loadProviderData();
    }

    public function loadProviderData()
    {
        $socialLogin = SocialLogin::where('provider', $this->provider)->first();

        if ($socialLogin) {
            $this->client_id = $socialLogin->client_id;
            $this->client_secret = $socialLogin->client_secret;
            $this->redirect_url = $socialLogin->redirect_url;
            $this->status = $socialLogin->status;
        } else {
            $this->reset(['client_id', 'client_secret', 'redirect_url', 'status']);
        }
    }

    public function store()
    {
        $this->validate();

        SocialLogin::updateOrCreate(
            ['provider' => $this->provider],
            [
                'client_id' => $this->client_id,
                'client_secret' => $this->client_secret,
                'redirect_url' => $this->redirect_url,
                'status' => $this->status,
            ]
        );

        session()->flash('success', 'Social login settings saved successfully.');
    }

    public function render()
    {
        return view('generalsetting::livewire.social_login_setting', [
            'pageType' => 'withHeader',
            'socialLogins' => SocialLogin::select(['client_id','client_secret','id','provider','redirect_url','status'])->get(),
        ]);
    }
}
