<section>

    <form method="POST" action="{{ route('password.update') }}">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label class="form-label">
                Current Password
            </label>

            <input
                type="password"
                name="current_password"
                class="form-control"
                required
            >

            @error('current_password')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>

        <div class="mb-3">

            <label class="form-label">
                New Password
            </label>

            <input
                type="password"
                name="password"
                class="form-control"
                required
            >

            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>

        <div class="mb-3">

            <label class="form-label">
                Confirm Password
            </label>

            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                required
            >

        </div>

        <button type="submit" class="btn btn-warning">

            <i class="fas fa-key"></i>
            Update Password

        </button>

        @if(session('status') === 'password-updated')

            <span class="text-success ms-3">
                Password Updated Successfully
            </span>

        @endif

    </form>

</section>