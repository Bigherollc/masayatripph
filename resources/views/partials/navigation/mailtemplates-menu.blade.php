@if ($user->hasRole('Super Admin') || $user->hasPermissionTo('masaya points settings list'))
    @php
        $isMasayaActive = request()->is('mailtemplates/mailables*') ||
                          request()->is('mailtemplates/templates*');
    @endphp
    <li class="nav-item">
        <a class="nav-link {{ $isMasayaActive ? 'active' : '' }}" data-toggle="collapse" href="#mailTemplatesMenu">
            <i data-feather="mail"></i> Mail Templates
        </a>
        <div id="mailTemplatesMenu" class="collapse {{ $isMasayaActive ? 'show' : '' }}" style="padding-left: 30px;">
        @if(auth()->user()->hasPermissionTo('mail list'))
            <a class="nav-link {{ \Request::route()->getName() === 'mailableList' || \Request::route()->getName() === 'viewMailable' ? 'active' : '' }}" href="{{ route('mailableList') }}">Mailables</a>
        @endif
        @if(auth()->user()->hasPermissionTo('mail templates list'))
            <a class="nav-link {{ \Request::route()->getName() === 'templateList' || \Request::route()->getName() === 'selectNewTemplate' ? 'active' : '' }}" href="{{ route('templateList') }}">Templates</a>
        @endif
        </div>
    </li>
@endif
