<div class="modal fade theme-modal-2" id="edit-profile" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="fw-semibold">تعديل الملف الشخصي</h3>
                <button class="btn btn-close" type="button" data-bs-dismiss="modal">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            {{-- <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                @csrf
            </form> --}}
            <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('patch')

                <div class="modal-body">
                    <div class="row g-3">
                        {{-- الاسم --}}
                        <div class="col-xxl-12">
                            <div class="form-box">
                                <label for="name" class="form-label">الاسم الكامل</label>
                                <input id="name" name="name" type="text" class="form-control"
                                    value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                                    placeholder="أدخل الاسم">
                                @error('name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- البريد --}}
                        <div class="col-xxl-12">
                            <div class="form-box">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input id="email" name="email" type="email" class="form-control"
                                    value="{{ old('email', $user->email) }}" required autocomplete="username"
                                    placeholder="أدخل البريد الإلكتروني">
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- رقم الهاتف --}}
                        <div class="col-xxl-12">
                            <div class="form-box">
                                <label for="phone" class="form-label">رقم الهاتف</label>
                                <input id="phone" name="phone" type="tel" class="form-control"
                                    value="{{ old('phone', $user->phone ?? '') }}" placeholder="أدخل رقم الهاتف">
                                @error('phone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- الصورة --}}
                        <div class="col-xxl-12">
                            <div class="form-box">
                                <label for="avatar" class="form-label">الصورة</label>
                                <input type="file" name="avatar">
                                @error('avatar')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- الأزرار --}}
                    <div class="mt-3 d-flex align-items-center justify-content-end gap-2">
                        <button class="btn btn-md btn-outline fw-bold" type="button" data-bs-dismiss="modal">
                            إلغاء
                        </button>
                        <button class="btn btn-solid" type="submit">
                            حفظ
                        </button>
                    </div>

                    {{-- رسالة نجاح --}}
                    @if (session('status') === 'profile-updated')
                        <p class="text-success small mt-2">تم تحديث بياناتك بنجاح ✅</p>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>