<section>

    <form method="POST" action="{{ route('profile.update') }}">

        @csrf
        @method('PATCH')

        <div class="mb-3">

            <label for="name" class="form-label">
                Name
            </label>

            <input
                type="text"
                name="name"
                id="name"
                class="form-control"
                value="{{ old('name', $user->name) }}"
                required
            >

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>

        <div class="mb-3">

            <label for="email" class="form-label">
                Email
            </label>

            <input
                type="email"
                name="email"
                id="email"
                class="form-control"
                value="{{ old('email', $user->email) }}"
                required
            >

            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>

        <button type="submit" class="btn btn-primary">

            <i class="fas fa-save"></i>
            Save Changes

        </button>

        @if(session('status') === 'profile-updated')

            <span class="text-success ms-3">
                Profile Updated Successfully
            </span>

        @endif

    </form>

</section>