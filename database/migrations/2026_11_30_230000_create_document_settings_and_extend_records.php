<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinic_document_settings', function (Blueprint $table) {
            $table->id();
            $table->string('clinic_name')->default('LE PASTORAL-VET');
            $table->string('legal_name')->nullable();
            $table->string('specialty')->default('Cabinet de soins vétérinaires');
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->string('phone_primary', 30)->default('77 465 66 29');
            $table->string('phone_secondary', 30)->default('70 582 58 60');
            $table->string('email')->default('bmbaye2603@gmail.com');
            $table->string('logo_path')->default('images/logo/logo-veto-512.png');
            $table->string('ninea')->nullable();
            $table->string('rccm')->nullable();
            $table->json('accepted_payment_modes')->nullable();
            $table->string('mobile_money_number', 30)->nullable();
            $table->string('currency_code', 3)->default('XOF');
            $table->string('currency_label', 10)->default('FCFA');
            $table->unsignedTinyInteger('currency_decimal_places')->default(0);
            $table->boolean('tax_enabled')->default(false);
            $table->decimal('tax_rate', 5, 2)->default(18);
            $table->string('vat_exemption_note')->default('TVA non applicable');
            $table->string('country_calling_code', 5)->default('221');
            $table->string('timezone', 64)->default('Africa/Dakar');
            $table->unsignedSmallInteger('invoice_due_days')->nullable();
            $table->boolean('prescription_show_price')->default(true);
            $table->unsignedSmallInteger('prescription_validity_days')->default(90);
            $table->text('payment_terms')->nullable();
            $table->text('footer_mentions')->nullable();
            $table->string('signature_path')->nullable();
            $table->string('stamp_path')->nullable();
            $table->timestamps();
        });

        Schema::create('document_number_sequences', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year')->unique();
            $table->unsignedInteger('last_sequence')->default(0);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('telephone', 30)->nullable();
            $table->string('numero_ordre', 100)->nullable();
            $table->string('signature_path')->nullable();
            $table->string('cachet_path')->nullable();
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->decimal('poids', 8, 2)->nullable();
            $table->string('numero_identification', 100)->nullable();
        });

        Schema::table('factures', function (Blueprint $table) {
            $table->boolean('tax_enabled')->default(false);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->string('currency_code', 3)->nullable();
            $table->string('currency_label', 10)->nullable();
            $table->unsignedTinyInteger('currency_decimal_places')->nullable();
            $table->json('document_snapshot')->nullable();
        });

        Schema::table('ordonnances', function (Blueprint $table) {
            $table->string('currency_code', 3)->nullable();
            $table->string('currency_label', 10)->nullable();
            $table->unsignedTinyInteger('currency_decimal_places')->nullable();
            $table->json('document_snapshot')->nullable();
        });

        Schema::table('ordonnances', function (Blueprint $table) {
            $table->foreignId('veterinaire_id')->nullable()->after('patient_id')
                ->constrained('users')->nullOnDelete();
        });

        Schema::table('ordonnance_items', function (Blueprint $table) {
            $table->string('voie_administration', 120)->nullable();
            $table->string('frequence', 255)->nullable();
            $table->string('duree_traitement', 120)->nullable();
            $table->string('delai_attente', 255)->nullable();
            $table->decimal('quantite_totale', 10, 2)->nullable();
        });

        DB::table('clinic_document_settings')->insert([
            'id' => 1,
            'clinic_name' => 'LE PASTORAL-VET',
            'legal_name' => 'LE PASTORAL-VET',
            'specialty' => 'Cabinet de soins vétérinaires',
            'phone_primary' => '77 465 66 29',
            'phone_secondary' => '70 582 58 60',
            'email' => 'bmbaye2603@gmail.com',
            'logo_path' => 'images/logo/logo-veto-512.png',
            'accepted_payment_modes' => json_encode(
                ['cash', 'mobile_money', 'carte', 'virement', 'wave', 'orange_money', 'free'],
                JSON_THROW_ON_ERROR
            ),
            'currency_code' => 'XOF',
            'currency_label' => 'FCFA',
            'currency_decimal_places' => 0,
            'tax_enabled' => false,
            'tax_rate' => 18,
            'vat_exemption_note' => 'TVA non applicable',
            'country_calling_code' => '221',
            'timezone' => 'Africa/Dakar',
            'prescription_show_price' => true,
            'prescription_validity_days' => 90,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::table('ordonnance_items', function (Blueprint $table) {
            $table->dropColumn([
                'voie_administration',
                'frequence',
                'duree_traitement',
                'delai_attente',
                'quantite_totale',
            ]);
        });

        Schema::table('ordonnances', function (Blueprint $table) {
            $table->dropConstrainedForeignId('veterinaire_id');
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['poids', 'numero_identification']);
        });

        Schema::table('factures', function (Blueprint $table) {
            $table->dropColumn([
                'tax_enabled',
                'tax_rate',
                'currency_code',
                'currency_label',
                'currency_decimal_places',
                'document_snapshot',
            ]);
        });

        Schema::table('ordonnances', function (Blueprint $table) {
            $table->dropColumn([
                'currency_code',
                'currency_label',
                'currency_decimal_places',
                'document_snapshot',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['telephone', 'numero_ordre', 'signature_path', 'cachet_path']);
        });

        Schema::dropIfExists('clinic_document_settings');
        Schema::dropIfExists('document_number_sequences');
    }
};
