<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // <- أضف هذا

class AddressController extends Controller
{

    use AuthorizesRequests; // <- أضف هذا
    // عرض جميع العناوين للمستخدم
    public function index()
    {
        $addresses = Auth::user()->addresses()->latest()->get();
        return view('addresses.index', compact('addresses'));
    }

    // حفظ عنوان جديد
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'recipient_name' => 'nullable|string|max:255',
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'governorate' => 'required|string',
            'district' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'landmark' => 'nullable|string',
            'notes' => 'nullable|string',
            'is_default' => 'nullable|boolean',
        ]);

        // إذا تم تحديده كعنوان افتراضي، نجعل كل العناوين الأخرى غير افتراضية
        if ($request->is_default) {
            Auth::user()->addresses()->update(['is_default' => false]);
        }

        Auth::user()->addresses()->create([
            'title' => $request->title,
            'recipient_name' => $request->recipient_name,
            'address_line_1' => $request->address_line_1,
            'address_line_2' => $request->address_line_2,
            'governorate' => $request->governorate,
            'district' => $request->district,
            'city' => $request->city,
            'phone' => $request->phone,
            'landmark' => $request->landmark,
            'notes' => $request->notes,
            'is_default' => $request->is_default ? true : false,
        ]);

        return redirect()->back()->with('success', 'Address added successfully!');
    }

    // تعديل عنوان موجود
    public function edit(Address $address)
    {
        // $this->authorize('update', $address);
        return route('addresses.edit', compact('address'));
    }

    public function update(Request $request, Address $address)
    {
        // $this->authorize('update', $address);

        $request->validate([
            'title' => 'required|string|max:255',
            'recipient_name' => 'nullable|string|max:255',
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'governorate' => 'required|string',
            'district' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'landmark' => 'nullable|string',
            'notes' => 'nullable|string',
            'is_default' => 'nullable|boolean',
        ]);

        if ($request->is_default) {
            Auth::user()->addresses()->update(['is_default' => false]);
        }

        $address->update([
            'title' => $request->title,
            'recipient_name' => $request->recipient_name,
            'address_line_1' => $request->address_line_1,
            'address_line_2' => $request->address_line_2,
            'governorate' => $request->governorate,
            'district' => $request->district,
            'city' => $request->city,
            'phone' => $request->phone,
            'landmark' => $request->landmark,
            'notes' => $request->notes,
            'is_default' => $request->is_default ? true : false,
        ]);

        return redirect()->back()->with('success', 'Address updated successfully!');
    }

    // حذف عنوان
    public function destroy(Address $address)
    {
        // $this->authorize('delete', $address);
        $address->delete();

        return redirect()->back()->with('success', 'Address deleted successfully!');
    }
}
