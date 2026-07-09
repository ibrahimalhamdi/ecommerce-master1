<div class="modal fade theme-modal-2" id="edit-address-{{ $address->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="fw-semibold">تحديث العنوان</h3>
                <button class="btn btn-close" type="button" data-bs-dismiss="modal">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('addresses.update', $address->id) }}" method="POST">
                    @csrf
                    @method('PUT') <!-- مهم لتحديد أنه تحديث -->
                    <div class="row g-3">
                        <!-- العنوان -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="title-{{ $address->id }}" class="form-label">العنوان</label>
                                <input id="title-{{ $address->id }}" name="title" type="text" class="form-control"
                                    value="{{ $address->title }}" required>
                            </div>
                        </div>

                        <!-- العنوان 1 -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="address_line_1-{{ $address->id }}" class="form-label">العنوان 1</label>
                                <input id="address_line_1-{{ $address->id }}" name="address_line_1" type="text" class="form-control"
                                    value="{{ $address->address_line_1 }}" required>
                            </div>
                        </div>

                        <!-- العنوان 2 -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="address_line_2-{{ $address->id }}" class="form-label">العنوان 2</label>
                                <input id="address_line_2-{{ $address->id }}" name="address_line_2" type="text" class="form-control"
                                    value="{{ $address->address_line_2 }}">
                            </div>
                        </div>

                        <!-- المحافظة -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="governorate-{{ $address->id }}" class="form-label">المحافظة</label>
                                <select id="governorate-{{ $address->id }}" name="governorate" class="form-control" required>
                                    <option disabled>اختر المحافظة</option>
                                    @foreach([
                                        'أمانة العاصمة','عدن','تعز','الحديدة','حضرموت','إب','ذمار','شبوة','المحويت',
                                        'الضالع','مأرب','الجوف','لحج','أبين','عمران','ريمة','صعدة','سقطرى','حجة','المهرة','البيضاء'
                                    ] as $gov)
                                        <option value="{{ $gov }}" {{ $address->governorate == $gov ? 'selected' : '' }}>{{ $gov }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- المديرية -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="district-{{ $address->id }}" class="form-label">المديرية</label>
                                <input id="district-{{ $address->id }}" name="district" type="text" class="form-control"
                                    value="{{ $address->district }}" required>
                            </div>
                        </div>

                        <!-- المدينة -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="city-{{ $address->id }}" class="form-label">المدينة</label>
                                <input id="city-{{ $address->id }}" name="city" type="text" class="form-control"
                                    value="{{ $address->city }}" required>
                            </div>
                        </div>

                        <!-- الهاتف -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="phone-{{ $address->id }}" class="form-label">رقم الهاتف</label>
                                <input id="phone-{{ $address->id }}" name="phone" type="tel" class="form-control"
                                    value="{{ $address->phone }}" required>
                            </div>
                        </div>

                        <!-- معلم قريب -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="landmark-{{ $address->id }}" class="form-label">معلم قريب</label>
                                <input id="landmark-{{ $address->id }}" name="landmark" type="text" class="form-control"
                                    value="{{ $address->landmark }}">
                            </div>
                        </div>

                        <!-- ملاحظات -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="notes-{{ $address->id }}" class="form-label">ملاحظات</label>
                                <textarea id="notes-{{ $address->id }}" name="notes" class="form-control">{{ $address->notes }}</textarea>
                            </div>
                        </div>

                        <!-- تعيين كعنوان افتراضي -->
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_default-{{ $address->id }}"
                                    name="is_default" value="1" {{ $address->is_default ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_default-{{ $address->id }}">تعيينه كعنوان افتراضي</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 d-flex justify-content-end gap-2">
                        <button class="btn btn-outline fw-bold" type="button" data-bs-dismiss="modal">إلغاء</button>
                        <button class="btn btn-solid" type="submit">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
