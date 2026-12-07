<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('newsletters');
    }

    public function down(): void
    {
        // Newsletter feature has been removed.
    }
};
