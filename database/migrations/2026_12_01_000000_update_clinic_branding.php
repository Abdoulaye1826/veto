<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('clinic_document_settings')
            ->where('id', 1)
            ->update([
                'clinic_name' => 'Elevage Service',
                'legal_name' => 'Elevage Service',
                'phone_primary' => '77 914 42 90',
                'phone_secondary' => null,
                'email' => 'elevageservices11@gmail.com',
                'logo_path' => 'images/elevage-service/elevage-services-512.png',
                'updated_at' => now(),
            ]);

        $this->updateDocumentSnapshots('factures', [
            'clinic_name' => 'Elevage Service',
            'legal_name' => 'Elevage Service',
            'phone_primary' => '77 914 42 90',
            'phone_secondary' => null,
            'email' => 'elevageservices11@gmail.com',
            'logo_path' => 'images/elevage-service/elevage-services-512.png',
        ], 'LE PASTORAL-VET', 'images/logo/logo-veto-512.png');
        $this->updateDocumentSnapshots('ordonnances', [
            'clinic_name' => 'Elevage Service',
            'legal_name' => 'Elevage Service',
            'phone_primary' => '77 914 42 90',
            'phone_secondary' => null,
            'email' => 'elevageservices11@gmail.com',
            'logo_path' => 'images/elevage-service/elevage-services-512.png',
        ], 'LE PASTORAL-VET', 'images/logo/logo-veto-512.png');
    }

    public function down(): void
    {
        DB::table('clinic_document_settings')
            ->where('id', 1)
            ->where('clinic_name', 'Elevage Service')
            ->update([
                'clinic_name' => 'LE PASTORAL-VET',
                'legal_name' => 'LE PASTORAL-VET',
                'phone_primary' => '77 465 66 29',
                'phone_secondary' => '70 582 58 60',
                'email' => 'bmbaye2603@gmail.com',
                'logo_path' => 'images/elevage-service/elevage-services-512.png',
                'updated_at' => now(),
            ]);

        $this->updateDocumentSnapshots('factures', [
            'clinic_name' => 'LE PASTORAL-VET',
            'legal_name' => 'LE PASTORAL-VET',
            'phone_primary' => '77 465 66 29',
            'phone_secondary' => '70 582 58 60',
            'email' => 'bmbaye2603@gmail.com',
            'logo_path' => 'images/elevage-service/elevage-services-512.png',
        ], 'Elevage Service', 'images/elevage-service/elevage-services-512.png');
        $this->updateDocumentSnapshots('ordonnances', [
            'clinic_name' => 'LE PASTORAL-VET',
            'legal_name' => 'LE PASTORAL-VET',
            'phone_primary' => '77 465 66 29',
            'phone_secondary' => '70 582 58 60',
            'email' => 'bmbaye2603@gmail.com',
            'logo_path' => 'images/elevage-service/elevage-services-512.png',
        ], 'Elevage Service', 'images/elevage-service/elevage-services-512.png');
    }

    private function updateDocumentSnapshots(
        string $table,
        array $branding,
        string $sourceClinicName,
        string $sourceLogoPath
    ): void {
        DB::table($table)
            ->whereNotNull('document_snapshot')
            ->chunkById(100, function ($documents) use ($table, $branding, $sourceClinicName, $sourceLogoPath): void {
                foreach ($documents as $document) {
                    $snapshot = is_array($document->document_snapshot)
                        ? $document->document_snapshot
                        : json_decode((string) $document->document_snapshot, true, 512, JSON_THROW_ON_ERROR);

                    if (!is_array($snapshot)) {
                        continue;
                    }

                    if (
                        ($snapshot['clinic_name'] ?? null) !== $sourceClinicName
                        && ($snapshot['logo_path'] ?? null) !== $sourceLogoPath
                    ) {
                        continue;
                    }

                    DB::table($table)
                        ->where('id', $document->id)
                        ->update(['document_snapshot' => json_encode(
                            array_merge($snapshot, $branding),
                            JSON_THROW_ON_ERROR
                        )]);
                }
            });
    }
};
