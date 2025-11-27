@if ($user->hasRole('Super Admin') || $user->hasPermissionTo('masaya points settings list'))
    @php
        $isMasayaActive = request()->is('mailtemplates/mailables*') ||
                          request()->is('mailtemplates/templates*');
    @endphp
    {{-- <li class="nav-item">
        <a class="nav-link {{ $isMasayaActive ? 'active' : '' }}"  href="{{ route('mailableList') }}">
            <i data-feather="mail"></i> Mail Templates
        </a>
    </li> --}}
@endif
