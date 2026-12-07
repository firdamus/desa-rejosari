<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('apbdes');
    }

    public function down(): void
    {
        // APBDes module has been removed permanently.
    }
};
