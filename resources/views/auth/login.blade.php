{{-- <x-layout>
    <div class="container">
        <div class="row">
            <div class="col-12"><h2>Acccedi</h2></div>
        </div>
        <div id="toast-data"
             data-status="{{ session('status') ?? '' }}"
             data-error="{{ session('error') ?? '' }}">
        </div>
        <div class="row">
            <div class="col-12">
                <form method="POST" action="{{route('login')}}">
                    @csrf
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">Indirizzo Email</label>
                        <input type="email" class="form-control" id="loginEmail" name="email">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>
                    <div class="d-flex justify-content-center">
                        <button type="submit" class="btn btn-dark">Accedi</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layout> --}}
<x-layout>
    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2>Accedi</h2>
            </div>
        </div>

        {{-- Dataset per toastr --}}
        <div id="toast-data"
             data-status="{{ session('status') ?? '' }}"
             data-error="{{ session('error') ?? '' }}">
        </div>

        {{-- Dataset per errori di validazione/login --}}
        @if ($errors->any())
            <div id="toast-errors" data-errors='@json($errors->all())'></div>
        @endif

        <div class="row justify-content-center">
            <div class="col-md-6">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">Indirizzo Email</label>
                        <input type="email" class="form-control" id="loginEmail" name="email" required autofocus value="{{ old('email') }}">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div class="d-flex justify-content-center">
                        <button type="submit" class="btn btn-dark px-5">Accedi</button>
                    </div>

                    <!-- Link per registrazione o reset password -->
                    <div class="mt-3 text-center">
                        <a href="{{ route('register') }}">Non hai un account? Registrati</a> |
                        <a href="{{ route('password.request') }}">Hai dimenticato la password?</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
