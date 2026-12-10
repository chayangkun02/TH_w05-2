<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shuttle_vehicle', function (Blueprint $table) {
            $table->id();
            $table->string('code');                      // ชื่อเรียกรถ
            $table->integer('size');                     // จำนวนที่นั่ง
            $table->string('active_status');             // สถานะปัจจุบัน running, hold
            $table->decimal('current_lat', 10, 7);       // ตำแหน่ง latitude ปัจจุบัน
            $table->decimal('current_long', 10, 7);      // ตำแหน่ง longitude ปัจจุบัน
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shuttle_vehicle');
    }
};