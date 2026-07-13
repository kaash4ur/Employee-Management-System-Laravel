<section>

    <div class="alert alert-danger">

        <h5>
            <i class="fas fa-exclamation-triangle"></i>
            Delete Account
        </h5>

        <p>
            Once your account is deleted, all data will be permanently removed.
        </p>

        <form id="deleteAccountForm"
              method="POST"
              action="{{ route('profile.destroy') }}">

            @csrf
            @method('DELETE')

            <input
                type="hidden"
                name="password"
                id="deletePassword">

            <button
                type="button"
                id="deleteAccountBtn"
                class="btn btn-danger">

                <i class="fas fa-trash"></i>
                Delete Account

            </button>

        </form>

    </div>

</section>

<script>

document.addEventListener('DOMContentLoaded', function () {

    document.getElementById('deleteAccountBtn').addEventListener('click', function () {

        Swal.fire({

            title: 'Delete Account?',

            text: 'This action cannot be undone.',

            icon: 'warning',

            input: 'password',

            inputLabel: 'Enter your password',

            inputPlaceholder: 'Password',

            inputAttributes: {
                autocapitalize: 'off',
                autocorrect: 'off'
            },

            showCancelButton: true,

            confirmButtonText: 'Delete',

            confirmButtonColor: '#d33',

            cancelButtonColor: '#3085d6',

            preConfirm: (password) => {

                if (!password) {

                    Swal.showValidationMessage('Password is required');

                    return false;

                }

                return password;

            }

        }).then((result) => {

            if (result.isConfirmed) {

                document.getElementById('deletePassword').value = result.value;

                document.getElementById('deleteAccountForm').submit();

            }

        });

    });

});

</script>