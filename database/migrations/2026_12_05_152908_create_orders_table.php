<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class);
            $table->enum('order_status',['قيد التحضير','تم الإرسال','تم الاستلام'])->default('قيد التحضير');
            $table->enum('payment_status',['غير مدفوع','مدفوع']);
            $table->enum('payment_method',['محفظة','تحويل بنكي','عند الاستلام'])->default('عند الاستلام');
            $table->string('location');
            $table->float('total_price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
