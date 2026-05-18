<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MongoDB es schema-less, no requiere alteración física del esquema.
    }

    public function down(): void
    {
        // No operativo en MongoDB schema-less.
    }
};
