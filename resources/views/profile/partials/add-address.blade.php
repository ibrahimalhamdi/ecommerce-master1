<div class="modal fade theme-modal-2" id="add-address" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="fw-semibold">إضافة عنوان</h3>
                <button class="btn btn-close" type="button" data-bs-dismiss="modal">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('addresses.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <!-- العنوان -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="title" class="form-label">العنوان</label>
                                <input id="title" name="title" type="text" class="form-control"
                                    placeholder="أدخل العنوان" required>
                            </div>
                        </div>
                        <!-- العنوان 1 -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="address_line_1" class="form-label">العنوان 1</label>
                                <input id="address_line_1" name="address_line_1" type="text" class="form-control"
                                    placeholder="الشارع، الحي" required>
                            </div>
                        </div>
                        <!-- العنوان 2 -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="address_line_2" class="form-label">العنوان 2</label>
                                <input id="address_line_2" name="address_line_2" type="text" class="form-control"
                                    placeholder="رقم المنزل، الشقة، إلخ">
                            </div>
                        </div>
                        <!-- المحافظة -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="governorate" class="form-label">المحافظة</label>
                                <select id="governorate" name="governorate" class="form-control" required>
                                    <option selected disabled>اختر المحافظة</option>
                                    <option>أمانة العاصمة</option>
                                    <option>عدن</option>
                                    <option>تعز</option>
                                    <option>الحديدة</option>
                                    <option>حضرموت</option>
                                    <option>إب</option>
                                    <option>ذمار</option>
                                    <option>شبوة</option>
                                    <option>المحويت</option>
                                    <option>الضالع</option>
                                    <option>مأرب</option>
                                    <option>الجوف</option>
                                    <option>لحج</option>
                                    <option>أبين</option>
                                    <option>عمران</option>
                                    <option>ريمة</option>
                                    <option>صعدة</option>
                                    <option>سقطرى</option>
                                    <option>حجة</option>
                                    <option>المهرة</option>
                                    <option>البيضاء</option>
                                </select>
                            </div>
                        </div>
                        <!-- المديرية -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="district" class="form-label">المديرية</label>
                                <input id="district" name="district" type="text" class="form-control"
                                    placeholder="أدخل المديرية" required>
                            </div>
                        </div>
                        <!-- المدينة -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="city" class="form-label">المدينة</label>
                                <input id="city" name="city" type="text" class="form-control" placeholder="أدخل المدينة"
                                    required>
                            </div>
                        </div>
                        <!-- الهاتف -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="phone" class="form-label">رقم الهاتف</label>
                                <input id="phone" name="phone" type="tel" class="form-control"
                                    placeholder="أدخل رقم الهاتف" required>
                            </div>
                        </div>
                        <!-- معلم قريب -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="landmark" class="form-label">معلم قريب</label>
                                <input id="landmark" name="landmark" type="text" class="form-control"
                                    placeholder="أقرب معلم">
                            </div>
                        </div>
                        <!-- ملاحظات -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="notes" class="form-label">ملاحظات</label>
                                <textarea id="notes" name="notes" class="form-control"
                                    placeholder="ملاحظات إضافية"></textarea>
                            </div>
                        </div>
                        <!-- تعيين كعنوان افتراضي -->
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_default" name="is_default"
                                    value="1">
                                <label class="form-check-label" for="is_default">تعيينه كعنوان افتراضي</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 d-flex justify-content-end gap-2">
                        <button class="btn btn-outline fw-bold" type="button" data-bs-dismiss="modal">إلغاء</button>
                        <button class="btn btn-solid" type="submit">حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>