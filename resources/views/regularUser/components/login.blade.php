<!-- Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        {{-- RESPONSE MESSAGE STARTS HERE --}}
                   @if(session('loginSuccess'))
                        <div class="alert alert-success" role="alert">
                            <div class="flex">
                                <div>
                                    <p class="font-bold">{{ session('loginSuccess') }}</p>
                                </div>
                            </div>
                        </div>
                    @elseif(session('loginError'))
                        <div class="alert alert-danger" role="alert">
                            <div class="flex">
                                <span>Could not submit. Please check the following error(s):</span>
                                <ul>
                                        <li>{{ session('loginError') }}</li>
                                </ul>
                            </div>
                        </div>
                    @else
                    @endif
                    {{-- ENDS HERE --}}
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-bold" id="loginModalLabel">
                    <i class="bi bi-person-circle"></i>
                    Account Login
                </h1>
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form action="/regularUser/login" method="POST" enctype="multipart/form-data" autocomplete="off">
            @csrf
                    {{-- <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Error Message Here
                    </div> --}}
                    <div class="mb-3">
                      <label for="loginEmail" class="form-label">
                        <i class="bi bi-phone"></i>
                      Mobile Number
                    </label>
                      <input type="text" class="form-control" name="mobileNumber" id="mobileNumber" maxlength="11" placeholder="Please enter a 11-digit mobile number" aria-describedby="emailHelp" required pattern="[0-9]{11}" value="{{ old('mobileNumber') }}">
                    </div>
                    <!-- <div class="mb-3">
                      <label for="loginPassword" class="form-label">
                        <i class="bi bi-shield-lock-fill"></i>
                        Password
                    </label>
                      <input type="password" class="form-control" id="loginPassword">
                    </div>
                    <div class="mb-3 d-flex justify-content-between">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="checkRemember" required>
                            <label class="form-check-label" for="checkRemember">Remember Me</label>
                        </div>
                        <a href="/forgot-password-user" class="text-decoration-none"><small>Forgot password?</small></a>
                    </div> -->
                    <button type="submit" class="btn btn-primary w-100 mb-2">Login</button>
                    <div class="text-center">
                        <a href="/regularUser/signup" class="text-decoration-none"><small>Don't have an account yet?</small></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
