<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateClinicDocumentSettingRequest;
use App\Models\ClinicDocumentSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClinicDocumentSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:superadmin');
    }

    public function edit(): View
    {
        return view('admin.document-settings.edit', [
            'settings' => ClinicDocumentSetting::current(),
        ]);
    }

    public function update(UpdateClinicDocumentSettingRequest $request): RedirectResponse
    {
        $settings = ClinicDocumentSetting::current();
        $data = $request->validated();
        unset($data['logo'], $data['signature'], $data['stamp']);
        $data['accepted_payment_modes'] = $request->input('accepted_payment_modes', []);
        $data['tax_enabled'] = $request->boolean('tax_enabled');
        $data['prescription_show_price'] = $request->boolean('prescription_show_price');

        foreach ([
            'logo' => 'logo_path',
            'signature' => 'signature_path',
            'stamp' => 'stamp_path',
        ] as $uploadField => $settingField) {
            if ($request->hasFile($uploadField)) {
                $data[$settingField] = $request->file($uploadField)->storePublicly('documents', 'public');
            }
        }

        $settings->update($data);

        return back()->with('success', 'Paramètres des documents mis à jour.');
    }
}
