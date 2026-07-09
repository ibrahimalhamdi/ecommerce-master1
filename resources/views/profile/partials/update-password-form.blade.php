<!-- بدء تعديل كلمة المرور -->
<div class="modal fade theme-modal-2" id="edit-password" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="fw-semibold">تعديل كلمة المرور</h3>
                <button class="btn btn-close" type="button" data-bs-dismiss="modal">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('password.update') }}" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-xxl-12">
                        <div class="form-box">
                            <label for="current_password" class="form-label">كلمة المرور الحالية</label>
                            <input id="current_password" type="password" name="current_password" class="form-control"
                                placeholder="أدخل كلمة المرور الحالية" autocomplete="current-password">
                            <x-input-error :messages="$errors->updatePassword->get('current_password')"
                                class="mt-1 text-danger" />
                        </div>
                    </div>

                    <div class="col-xxl-12">
                        <div class="form-box">
                            <label for="password" class="form-label">كلمة المرور الجديدة</label>
                            <input id="password" type="password" name="password" class="form-control"
                                placeholder="أدخل كلمة المرور الجديدة" autocomplete="new-password">
                            <x-input-error :messages="$errors->updatePassword->get('password')"
                                class="mt-1 text-danger" />
                        </div>
                    </div>

                    <div class="col-xxl-12">
                        <div class="form-box">
                            <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                class="form-control" placeholder="أدخل تأكيد كلمة المرور" autocomplete="new-password">
                            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')"
                                class="mt-1 text-danger" />
                        </div>
                    </div>

                    <div class="mt-3 d-flex align-items-center justify-content-end gap-2">
                        <button class="btn btn-md btn-outline fw-bold" type="button" data-bs-dismiss="modal">
                            إلغاء
                        </button>
                        <button class="btn btn-solid" type="submit">
                            حفظ
                        </button>
                    </div>

                    @if (session('status') === 'password-updated')
                        <p class="mt-2 text-sm text-success">تم الحفظ.</p>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
<!-- نهاية تعديل كلمة المرور -->