<?php

// database/migrations/xxxx_xx_xx_rename_redeemed_at_store_id_column.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->renameColumn('redeemed_at_store_id', 'redeemed_by');
        });
    }

    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->renameColumn('redeemed_by', 'redeemed_at_store_id');
        });
    }
};
