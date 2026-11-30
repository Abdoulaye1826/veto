<article class="document-paper" aria-label="Facture {{ $document['number'] }}">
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
                <div class="document-number">{{ $document['number'] }}</div>
                <table class="document-meta">
                    <tr><td>Date d’émission</td><td>{{ $document['date'] }}</td></tr>
                    @if($document['due_date'])
                        <tr><td>Échéance</td><td>{{ $document['due_date'] }}</td></tr>
                    @endif
                    <tr><td>Statut</td><td><span class="document-status">{{ $document['status'] }}</span></td></tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="document-parties">
        <tr>
            <td>
                <h2 class="document-label">Facturé à</h2>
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
        </tr>
    </table>

    <table class="document-consultation">
        <tr>
            <td>Consultation</td>
            <td>{{ $document['consultation']['type'] }} · {{ $document['consultation']['date'] }}</td>
        </tr>
        <tr>
            <td>Vétérinaire responsable</td>
            <td class="{{ $document['veterinarian']['is_missing'] ? 'document-secondary' : '' }}">
                {{ $document['veterinarian']['name'] }}
                @if($document['veterinarian']['order_number'])
                    · N° d’ordre {{ $document['veterinarian']['order_number'] }}
                @endif
            </td>
        </tr>
    </table>

    <h2 class="document-section-title">Prestations et produits</h2>
    <div class="document-table-wrap">
        <table class="document-table">
            <colgroup>
                <col class="document-description-column">
                <col class="document-quantity-column">
                <col class="document-price-column">
                <col class="document-amount-column">
            </colgroup>
            <thead>
                <tr>
                    <th>Désignation</th>
                    <th class="document-align-center">Qté</th>
                    <th class="document-align-right">Prix unitaire</th>
                    <th class="document-align-right">Montant</th>
                </tr>
            </thead>
            <tbody>
                @foreach($document['rows'] as $row)
                    <tr>
                        <td>
                            <strong>{{ $row['name'] }}</strong>
                            @if($row['note'])
                                <span class="document-note">{{ $row['note'] }}</span>
                            @endif
                        </td>
                        <td class="document-align-center">{{ $row['quantity'] }}</td>
                        <td class="document-align-right">{{ $row['unit_price'] }}</td>
                        <td class="document-align-right"><strong>{{ $row['amount'] }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <table class="document-summary">
        <tr>
            <td class="document-summary__left">
                <div class="document-payment">
                    <p><strong>Paiement</strong></p>
                    <p><span class="document-status">{{ $document['status'] }}</span></p>
                    <p>Mode : {{ $document['payment_mode'] }}</p>
                    @if($document['payment_date'])
                        <p>Date : {{ $document['payment_date'] }}</p>
                    @endif
                    @if($document['needs_payment'] && $document['accepted_payment_modes'])
                        <p class="document-accepts">Modes de règlement acceptés : {{ implode(', ', $document['accepted_payment_modes']) }}</p>
                    @endif
                    @if($document['needs_payment'] && $document['mobile_money_number'])
                        <p class="document-accepts">Paiement mobile : {{ $document['mobile_money_number'] }}</p>
                    @endif
                    @if($document['payment_terms'])
                        <p class="document-accepts">{{ $document['payment_terms'] }}</p>
                    @endif
                </div>
            </td>
            <td class="document-summary__right">
                <table class="document-total">
                    @if($document['has_items'])
                        <tr><td>Consultation</td><td>{{ $document['subtotal_consultation'] }}</td></tr>
                        <tr><td>Prestations et produits</td><td>{{ $document['subtotal_items'] }}</td></tr>
                    @endif
                    @if($document['tax_enabled'])
                        <tr><td>Total HT</td><td>{{ $document['subtotal'] }}</td></tr>
                        <tr><td>TVA ({{ $document['tax_rate'] }} %)</td><td>{{ $document['tax_amount'] }}</td></tr>
                    @else
                        <tr><td>Total</td><td>{{ $document['subtotal'] }}</td></tr>
                    @endif
                    <tr class="document-total__final">
                        <td>{{ $document['tax_enabled'] ? 'Total TTC' : 'Total' }}</td>
                        <td>{{ $document['total'] }}</td>
                    </tr>
                    @if(!$document['tax_enabled'] && $document['clinic']['vat_note'])
                        <tr><td colspan="2" class="document-secondary">{{ $document['clinic']['vat_note'] }}</td></tr>
                    @endif
                    <tr><td>Montant versé</td><td>{{ $document['amount_paid'] }}</td></tr>
                    <tr><td><strong>Reste à payer</strong></td><td><strong>{{ $document['remaining'] }}</strong></td></tr>
                    @if($document['overpayment'])
                        <tr><td>Trop-perçu</td><td>{{ $document['overpayment'] }}</td></tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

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
        @if($document['clinic']['footer_mentions'])
            <p>{{ $document['clinic']['footer_mentions'] }}</p>
        @endif
    </footer>
</article>
