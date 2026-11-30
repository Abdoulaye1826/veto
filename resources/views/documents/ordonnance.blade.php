<article class="document-paper" aria-label="Ordonnance {{ $document['number'] }}">
    <table class="document-header">
        <tr>
            <td class="document-header__identity">
                <img class="document-logo" src="{{ $document['logo'] }}" alt="">
                <p class="document-clinic-name">{{ $document['clinic']['name'] }}</p>
                @if($document['clinic']['specialty'])
                    <p class="document-clinic-detail">{{ $document['clinic']['specialty'] }}</p>
                @endif
                @foreach($document['clinic']['header_lines'] as $line)
                    <p class="document-clinic-detail">{{ $line }}</p>
                @endforeach
            </td>
            <td class="document-header__meta">
                <h1 class="document-title">{{ $document['title'] }}</h1>
                <div class="document-number">{{ $document['display_number'] }}</div>
                <table class="document-meta">
                    <tr><td>Date de prescription</td><td>{{ $document['date'] }}</td></tr>
                    <tr><td>Valable jusqu’au</td><td>{{ $document['valid_until'] }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <p class="document-usage">Usage vétérinaire</p>
    <p class="document-info-line {{ $document['veterinarian']['is_missing'] ? 'document-secondary' : '' }}">
        <strong>Vétérinaire prescripteur :</strong> {{ $document['veterinarian']['name'] }}
        @if($document['veterinarian']['order_number']) · N° d’ordre {{ $document['veterinarian']['order_number'] }}@endif
    </p>
    @if($document['veterinarian']['phone'] || $document['veterinarian']['email'])
        <p class="document-info-line document-secondary">
            @if($document['veterinarian']['phone']) {{ $document['veterinarian']['phone'] }} @endif
            @if($document['veterinarian']['email']) · {{ $document['veterinarian']['email'] }} @endif
        </p>
    @endif

    <table class="document-parties">
        <tr>
            <td>
                <h2 class="document-label">Patient</h2>
                <p class="document-info-line"><strong>{{ $document['patient']['name'] }}</strong></p>
                <p class="document-info-line">Espèce : {{ $document['patient']['species'] }}</p>
                @if($document['patient']['breed'])
                    <p class="document-info-line">Race : {{ $document['patient']['breed'] }}</p>
                @endif
                @if($document['patient']['sex'])
                    <p class="document-info-line">Sexe : {{ $document['patient']['sex'] }}</p>
                @endif
                @if($document['patient']['age'])
                    <p class="document-info-line">Âge : {{ $document['patient']['age'] }}</p>
                @endif
                @if($document['patient']['weight'])
                    <p class="document-info-line">Poids : {{ $document['patient']['weight'] }}</p>
                @endif
                @if($document['patient']['identification'])
                    <p class="document-info-line">Identification : {{ $document['patient']['identification'] }}</p>
                @endif
            </td>
            <td>
                <h2 class="document-label">Propriétaire</h2>
                <p class="document-info-line"><strong>{{ $document['client']['name'] }}</strong></p>
                @if($document['client']['phone'])
                    <p class="document-info-line">Téléphone : {{ $document['client']['phone'] }}</p>
                @endif
                @if($document['client']['address'])
                    <p class="document-info-line">{{ $document['client']['address'] }}</p>
                @endif
                @if($document['client']['city'])
                    <p class="document-info-line">{{ $document['client']['city'] }}</p>
                @endif
            </td>
        </tr>
    </table>

    <h2 class="document-section-title">Prescription</h2>
    @if($document['medications'])
        <div class="document-table-wrap">
            <table class="prescription-table">
                <colgroup>
                    <col class="prescription-index-column">
                    <col class="prescription-medication-column">
                    <col class="prescription-dose-column">
                    <col class="prescription-frequency-column">
                    <col class="prescription-instructions-column">
                    <col class="prescription-quantity-column">
                </colgroup>
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Médicament</th>
                        <th>Dose et voie</th>
                        <th>Fréquence et durée</th>
                        <th>Instructions</th>
                        <th>Quantité</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($document['medications'] as $index => $medication)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="medicine-name">{{ $medication['name'] }}</span>
                                @if($medication['form'])
                                    <span class="document-note">{{ $medication['form'] }}</span>
                                @endif
                                @if($medication['waiting_period'])
                                    <span class="document-waiting">Délai d’attente : {{ $medication['waiting_period'] }}</span>
                                @endif
                            </td>
                            <td>
                                @if($medication['dose']) {{ $medication['dose'] }} @endif
                                @if($medication['route'])<span class="document-note">Voie : {{ $medication['route'] }}</span>@endif
                            </td>
                            <td>
                                @if($medication['frequency']) {{ $medication['frequency'] }} @endif
                                @if($medication['duration'])<span class="document-note">Durée : {{ $medication['duration'] }}</span>@endif
                            </td>
                            <td>{{ $medication['instructions'] }}</td>
                            <td>{{ $medication['quantity'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="document-secondary">Aucun médicament du cabinet renseigné.</p>
    @endif

    @if($document['offsite_medications'])
        <h2 class="document-section-title">Médicaments à se procurer hors cabinet</h2>
        <ol class="document-offsite">
            @foreach($document['offsite_medications'] as $line)
                <li>{{ $line }}</li>
            @endforeach
        </ol>
    @endif

    @if($document['observations'])
        <h2 class="document-section-title">Observations et recommandations</h2>
        <div class="document-text-box">{{ $document['observations'] }}</div>
    @endif

    @if($document['show_price'])
        <div class="document-prescription-total">
            <strong>Montant total de l’ordonnance : {{ $document['total'] }}</strong>
        </div>
    @endif

    <div class="document-signature">
        @if($document['signature'])
            <img src="{{ $document['signature'] }}" alt="Signature du vétérinaire">
        @endif
        @if($document['stamp'])
            <img src="{{ $document['stamp'] }}" alt="Cachet vétérinaire">
        @endif
        <div class="document-signature__line">
            {{ $document['clinic']['city'] ? $document['clinic']['city'] . ' · ' : '' }}{{ $document['date'] }}<br>
            Signature et cachet du vétérinaire
        </div>
    </div>

    <footer class="document-footer">
        <p><strong>{{ $document['clinic']['legal_name'] }}</strong>
            @if($document['clinic']['address']) · {{ $document['clinic']['address'] }}@endif
            @if($document['clinic']['city']) · {{ $document['clinic']['city'] }}@endif
            @if($document['clinic']['phone_primary']) · {{ $document['clinic']['phone_primary'] }}@endif
            @if($document['clinic']['phone_secondary']) · {{ $document['clinic']['phone_secondary'] }}@endif
            @if($document['clinic']['email']) · {{ $document['clinic']['email'] }}@endif
        </p>
        @if($document['clinic']['ninea'] || $document['clinic']['rccm'] || $document['veterinarian']['order_number'])
            <p>
                @if($document['clinic']['ninea']) NINEA : {{ $document['clinic']['ninea'] }} @endif
                @if($document['clinic']['rccm']) · RCCM : {{ $document['clinic']['rccm'] }} @endif
                @if($document['veterinarian']['order_number']) · Ordre : {{ $document['veterinarian']['order_number'] }} @endif
            </p>
        @endif
        <p>Ordonnance valable jusqu’au {{ $document['valid_until'] }}</p>
        @if($document['clinic']['footer_mentions'])
            <p>{{ $document['clinic']['footer_mentions'] }}</p>
        @endif
    </footer>
</article>
