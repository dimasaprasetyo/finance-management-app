<?php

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
        Schema::create('fin_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained('auth_users')->onDelete('cascade');
            $table->foreignId('user_category_id')->constrained('fin_categories')->onDelete('cascade');
            $table->foreignId('related_transaction_id')->nullable()->constrained('fin_transactions')->onDelete('cascade');
            $table->foreignId('user_wallett_id')->constrained('fin_user_wallets')->onDelete('cascade');

            $table->string('information');
            $table->date('date');
            $table->decimal('amount', 18, 2);
            $table->string('type')->comment('income, expense, transfer');

            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->bigInteger('created_at')->nullable();
            $table->bigInteger('updated_at')->nullable();
            $table->bigInteger('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fin_transactions');
    }
};
