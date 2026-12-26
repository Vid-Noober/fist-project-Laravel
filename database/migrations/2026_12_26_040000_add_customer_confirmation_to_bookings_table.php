<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->timestamp('customer_confirmed_at')->nullable()->after('customer_email');
            $table->enum('status', ['awaiting_customer_confirmation', 'pending', 'approved', 'declined'])
                ->default('awaiting_customer_confirmation')
                ->change();
        });
    }

    public function down(): void
    {
        DB::table('bookings')
            ->where('status', 'awaiting_customer_confirmation')
            ->update(['status' => 'pending']);

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('customer_confirmed_at');
            $table->enum('status', ['pending', 'approved', 'declined'])
                ->default('pending')
                ->change();
        });
    }
};
