<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->default(1)->index();
            $table->foreignId('owner_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('legal_name', 180);
            $table->string('trade_name', 180)->nullable();
            $table->string('legal_form', 40);
            $table->char('siret', 14);
            $table->text('hq_address');
            $table->text('billing_address')->nullable();
            $table->json('commercial_contact');
            $table->json('accounting_contact')->nullable();
            $table->json('secretariat_contact')->nullable();
            $table->string('payment_method', 40);
            $table->string('billing_frequency', 20);
            $table->string('billing_frequency_other', 60)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'siret']);
        });

        Schema::create('directors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->unique()->constrained('companies')->cascadeOnDelete();
            $table->string('civility', 10);
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->date('birth_date');
            $table->string('email', 180);
            $table->string('phone_landline', 30)->nullable();
            $table->string('phone_mobile', 30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('directors');
        Schema::dropIfExists('companies');
    }
};
