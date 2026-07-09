<!-- delete account starts -->
<div class="modal fade theme-modal-2" id="delete-account" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="fw-semibold">{{ __('Delete Account') }}</h3>
                <button class="btn btn-close" type="button" data-bs-dismiss="modal">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <div class="modal-body">
                <p class="text-sm text-gray-600 mb-3">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
                </p>

                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')

                    <div class="form-box mb-3">
                        <label for="delete_password" class="form-label">{{ __('Password') }}</label>
                        <input id="delete_password" type="password" name="password" class="form-control"
                            placeholder="{{ __('Enter Password') }}">
                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1 text-danger" />
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-md btn-outline fw-bold" data-bs-dismiss="modal">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit" class="btn btn-solid">
                            {{ __('Delete Account') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- delete account end -->

<!-- زر لفتح المودال -->
{{-- <li role="presentation" class="nav-item logout-cls">
    <a href="#delete-account" data-bs-toggle="modal" class="btn loagout-btn">
        <i class="ri-logout-box-r-line"></i> {{ __('حذف الحساب') }}
    </a>
</li> --}}