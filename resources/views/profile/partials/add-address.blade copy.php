<div class="modal fade theme-modal-2" id="add-address" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="fw-semibold">Add Address</h3>
                <button class="btn btn-close" type="button" data-bs-dismiss="modal">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('addresses.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <!-- Title -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="title" class="form-label">Title</label>
                                <input id="title" name="title" type="text" class="form-control"
                                    placeholder="Enter title" required>
                            </div>
                        </div>

                        <!-- Recipient Name -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="recipient_name" class="form-label">Recipient Name</label>
                                <input id="recipient_name" name="recipient_name" type="text" class="form-control"
                                    placeholder="Enter recipient name">
                            </div>
                        </div>

                        <!-- Address Line 1 -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="address_line_1" class="form-label">Address Line 1</label>
                                <input id="address_line_1" name="address_line_1" type="text" class="form-control"
                                    placeholder="Street, neighborhood" required>
                            </div>
                        </div>

                        <!-- Address Line 2 -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="address_line_2" class="form-label">Address Line 2</label>
                                <input id="address_line_2" name="address_line_2" type="text" class="form-control"
                                    placeholder="House number, apartment, etc.">
                            </div>
                        </div>

                        <!-- Governorate -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="governorate" class="form-label">Governorate</label>
                                <select id="governorate" name="governorate" class="form-control" required>
                                    <option selected disabled>Select Governorate</option>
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

                        <!-- District -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="district" class="form-label">District</label>
                                <input id="district" name="district" type="text" class="form-control"
                                    placeholder="Enter district" required>
                            </div>
                        </div>

                        <!-- City -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="city" class="form-label">City</label>
                                <input id="city" name="city" type="text" class="form-control" placeholder="Enter city"
                                    required>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="phone" class="form-label">Phone</label>
                                <input id="phone" name="phone" type="tel" class="form-control"
                                    placeholder="Enter phone number" required>
                            </div>
                        </div>

                        <!-- Landmark -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="landmark" class="form-label">Landmark</label>
                                <input id="landmark" name="landmark" type="text" class="form-control"
                                    placeholder="Nearby landmark">
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="col-12">
                            <div class="form-box">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea id="notes" name="notes" class="form-control"
                                    placeholder="Additional notes"></textarea>
                            </div>
                        </div>

                        <!-- Is Default -->
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_default" name="is_default"
                                    value="1">
                                <label class="form-check-label" for="is_default">Set as default address</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 d-flex justify-content-end gap-2">
                        <button class="btn btn-outline fw-bold" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-solid" type="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>