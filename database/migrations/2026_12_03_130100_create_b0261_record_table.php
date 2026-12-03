<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0261_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_code');
            $table->string('site_name');
            $table->decimal('cost_to_date', 12, 2)->default(0);
            $table->date('report_on')->nullable();
            $table->date('due_on')->nullable();
            $table->string('channel_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0261_record');
    }
};
