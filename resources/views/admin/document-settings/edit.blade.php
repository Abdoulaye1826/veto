@extends('layouts.app')

@section('title', 'Paramètres des documents')

@section('content')
<div class="page-header">
    <h1>Paramètres du cabinet et des documents</h1>
</div>

<div class="form-card">
    <div class="form-card-body">
        <form action="{{ route('admin.document-settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <h2 class="h5">Identité du cabinet</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label" for="clinic_name">Nom du cabinet</label>
                    <input class="form-control" id="clinic_name" name="clinic_name" required value="{{ old('clinic_name', $settings->clinic_name) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="legal_name">Dénomination légale (si différente)</label>
                    <input class="form-control" id="legal_name" name="legal_name" value="{{ old('legal_name', $settings->legal_name) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="specialty">Activité / spécialité</label>
                    <input class="form-control" id="specialty" name="specialty" value="{{ old('specialty', $settings->specialty) }}">
                </div>
                <div class="col-12">
                    <label class="form-label" for="address">Adresse</label>
                    <textarea class="form-control" id="address" name="address" rows="2">{{ old('address', $settings->address) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="city">Ville</label>
                    <input class="form-control" id="city" name="city" value="{{ old('city', $settings->city) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="region">Région</label>
                    <input class="form-control" id="region" name="region" value="{{ old('region', $settings->region) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="phone_primary">Téléphone principal</label>
                    <input class="form-control" id="phone_primary" name="phone_primary" value="{{ old('phone_primary', $settings->phone_primary) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="phone_secondary">Téléphone secondaire</label>
                    <input class="form-control" id="phone_secondary" name="phone_secondary" value="{{ old('phone_secondary', $settings->phone_secondary) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="email">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $settings->email) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="logo">Logo (PNG/JPG)</label>
                    <input type="file" class="form-control" id="logo" name="logo" accept="image/png,image/jpeg">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="ninea">NINEA</label>
                    <input class="form-control" id="ninea" name="ninea" value="{{ old('ninea', $settings->ninea) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="rccm">RCCM</label>
                    <input class="form-control" id="rccm" name="rccm" value="{{ old('rccm', $settings->rccm) }}">
                </div>
            </div>

            <h2 class="h5">Paiements, devise et fiscalité</h2>
            <fieldset class="mb-3">
                <legend class="form-label">Modes acceptés</legend>
                @foreach(\App\Models\Facture::modesPaiement() as $key => $label)
                    <label class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="accepted_payment_modes[]" value="{{ $key }}"
                            @checked(in_array($key, old('accepted_payment_modes', $settings->accepted_payment_modes ?? []), true))>
                        <span class="form-check-label">{{ $label }}</span>
                    </label>
                @endforeach
            </fieldset>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label" for="mobile_money_number">Numéro Mobile Money</label>
                    <input class="form-control" id="mobile_money_number" name="mobile_money_number" value="{{ old('mobile_money_number', $settings->mobile_money_number) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="currency_code">Code devise</label>
                    <input class="form-control" id="currency_code" name="currency_code" maxlength="3" required value="{{ old('currency_code', $settings->currency_code) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="currency_label">Libellé</label>
                    <input class="form-control" id="currency_label" name="currency_label" maxlength="10" required value="{{ old('currency_label', $settings->currency_label) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="currency_decimal_places">Décimales</label>
                    <input type="number" min="0" max="3" class="form-control" id="currency_decimal_places" name="currency_decimal_places" required value="{{ old('currency_decimal_places', $settings->currency_decimal_places) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="country_calling_code">Indicatif pays</label>
                    <input class="form-control" id="country_calling_code" name="country_calling_code" required value="{{ old('country_calling_code', $settings->country_calling_code) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="tax_enabled">TVA</label>
                    <select class="form-select" id="tax_enabled" name="tax_enabled" required>
                        <option value="0" @selected(!old('tax_enabled', $settings->tax_enabled))>Désactivée</option>
                        <option value="1" @selected((bool) old('tax_enabled', $settings->tax_enabled))>Activée</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="tax_rate">Taux de TVA (%)</label>
                    <input type="number" min="0" max="100" step="0.01" class="form-control" id="tax_rate" name="tax_rate" required value="{{ old('tax_rate', $settings->tax_rate) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="vat_exemption_note">Mention si TVA désactivée</label>
                    <input class="form-control" id="vat_exemption_note" name="vat_exemption_note" value="{{ old('vat_exemption_note', $settings->vat_exemption_note) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="timezone">Fuseau horaire</label>
                    <input class="form-control" id="timezone" name="timezone" required value="{{ old('timezone', $settings->timezone) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="invoice_due_days">Délai de paiement (jours, facultatif)</label>
                    <input type="number" min="0" class="form-control" id="invoice_due_days" name="invoice_due_days" value="{{ old('invoice_due_days', $settings->invoice_due_days) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="payment_terms">Conditions de paiement</label>
                    <textarea class="form-control" id="payment_terms" name="payment_terms" rows="2">{{ old('payment_terms', $settings->payment_terms) }}</textarea>
                </div>
            </div>

            <h2 class="h5">Ordonnances et pied de page</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label" for="prescription_show_price">Afficher le prix sur l’ordonnance</label>
                    <select class="form-select" id="prescription_show_price" name="prescription_show_price" required>
                        <option value="1" @selected((bool) old('prescription_show_price', $settings->prescription_show_price))>Oui</option>
                        <option value="0" @selected(!old('prescription_show_price', $settings->prescription_show_price))>Non</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="prescription_validity_days">Validité (jours)</label>
                    <input type="number" min="1" class="form-control" id="prescription_validity_days" name="prescription_validity_days" required value="{{ old('prescription_validity_days', $settings->prescription_validity_days) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="signature">Signature (PNG/JPG)</label>
                    <input type="file" class="form-control" id="signature" name="signature" accept="image/png,image/jpeg">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="stamp">Cachet (PNG/JPG)</label>
                    <input type="file" class="form-control" id="stamp" name="stamp" accept="image/png,image/jpeg">
                </div>
                <div class="col-md-8">
                    <label class="form-label" for="footer_mentions">Mentions de pied de page</label>
                    <textarea class="form-control" id="footer_mentions" name="footer_mentions" rows="2">{{ old('footer_mentions', $settings->footer_mentions) }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-submit">Enregistrer les paramètres</button>
        </form>
    </div>
</div>
@endsection
