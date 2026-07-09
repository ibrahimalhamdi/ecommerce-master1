<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // معلومات العنوان الأساسية
            $table->string('title'); // اسم العنوان (منزل، عمل، إلخ)
            $table->string('recipient_name')->nullable(); // اسم المستلم
            $table->string('address_line_1'); // العنوان الرئيسي (الحي، الشارع)
            $table->string('address_line_2')->nullable(); // تفاصيل إضافية (رقم المنزل، إلخ)

            // الموقع الجغرافي
            $table->enum('governorate', [
                'أمانة العاصمة',
                'عدن',
                'تعز',
                'الحديدة',
                'حضرموت',
                'إب',
                'ذمار',
                'شبوة',
                'المحويت',
                'الضالع',
                'مأرب',
                'الجوف',
                'لحج',
                'أبين',
                'عمران',
                'ريمة',
                'صعدة',
                'سقطرى',
                'حجة',
                'المهرة',
                'البيضاء'
            ]); // المحافظة
            $table->string('district'); // المديرية
            $table->string('city'); // المدينة/الحي

            // معلومات الاتصال
            $table->string('phone'); // رقم الهاتف الأساسي
            $table->string('phone_alt')->nullable(); // رقم هاتف بديل

            // معلومات إضافية
            $table->text('landmark')->nullable(); // معلم بارز قريب
            $table->text('notes')->nullable(); // ملاحظات إضافية
            $table->boolean('is_default')->default(false); // هل هو العنوان الافتراضي؟

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};