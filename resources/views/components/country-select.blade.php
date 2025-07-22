@props([
    'name' => 'country',
    'id' => null,
    'label' => 'Pays',
    'value' => null,
    'required' => false,
    'placeholder' => 'Sélectionner un pays',
    'class' => ''
])

@php
    $id = $id ?? $name;
    
    // Fonction pour trouver le code du pays à partir du nom (pour rendre la sélection robuste)
    function findCountryCode($countryNameOrCode, $countries) {
        // Si c'est déjà un code pays valide (2 lettres)
        if (strlen($countryNameOrCode) == 2 && array_key_exists(strtoupper($countryNameOrCode), $countries)) {
            return strtoupper($countryNameOrCode);
        }
        
        // Recherche par nom de pays
        $countryCode = array_search($countryNameOrCode, $countries);
        if ($countryCode !== false) {
            return $countryCode;
        }
        
        // Recherche insensible à la casse
        foreach ($countries as $code => $name) {
            if (strtolower($name) == strtolower($countryNameOrCode)) {
                return $code;
            }
        }
        
        return null;
    }
    $countries = [
        'AF' => 'Afghanistan',
        'ZA' => 'Afrique du Sud',
        'AL' => 'Albanie',
        'DZ' => 'Algérie',
        'DE' => 'Allemagne',
        'AD' => 'Andorre',
        'AO' => 'Angola',
        'AI' => 'Anguilla',
        'AQ' => 'Antarctique',
        'AG' => 'Antigua-et-Barbuda',
        'SA' => 'Arabie saoudite',
        'AR' => 'Argentine',
        'AM' => 'Arménie',
        'AW' => 'Aruba',
        'AU' => 'Australie',
        'AT' => 'Autriche',
        'AZ' => 'Azerbaïdjan',
        'BS' => 'Bahamas',
        'BH' => 'Bahreïn',
        'BD' => 'Bangladesh',
        'BB' => 'Barbade',
        'BE' => 'Belgique',
        'BZ' => 'Belize',
        'BJ' => 'Bénin',
        'BM' => 'Bermudes',
        'BT' => 'Bhoutan',
        'BY' => 'Biélorussie',
        'BO' => 'Bolivie',
        'BA' => 'Bosnie-Herzégovine',
        'BW' => 'Botswana',
        'BR' => 'Brésil',
        'BN' => 'Brunei',
        'BG' => 'Bulgarie',
        'BF' => 'Burkina Faso',
        'BI' => 'Burundi',
        'KH' => 'Cambodge',
        'CM' => 'Cameroun',
        'CA' => 'Canada',
        'CV' => 'Cap-Vert',
        'CL' => 'Chili',
        'CN' => 'Chine',
        'CY' => 'Chypre',
        'CO' => 'Colombie',
        'KM' => 'Comores',
        'CG' => 'Congo',
        'CD' => 'Congo (RDC)',
        'KP' => 'Corée du Nord',
        'KR' => 'Corée du Sud',
        'CR' => 'Costa Rica',
        'CI' => 'Côte d\'Ivoire',
        'HR' => 'Croatie',
        'CU' => 'Cuba',
        'DK' => 'Danemark',
        'DJ' => 'Djibouti',
        'DM' => 'Dominique',
        'EG' => 'Égypte',
        'AE' => 'Émirats arabes unis',
        'EC' => 'Équateur',
        'ER' => 'Érythrée',
        'ES' => 'Espagne',
        'EE' => 'Estonie',
        'SZ' => 'Eswatini',
        'US' => 'États-Unis',
        'ET' => 'Éthiopie',
        'FJ' => 'Fidji',
        'FI' => 'Finlande',
        'FR' => 'France',
        'GA' => 'Gabon',
        'GM' => 'Gambie',
        'GE' => 'Géorgie',
        'GH' => 'Ghana',
        'GI' => 'Gibraltar',
        'GR' => 'Grèce',
        'GD' => 'Grenade',
        'GL' => 'Groenland',
        'GP' => 'Guadeloupe',
        'GU' => 'Guam',
        'GT' => 'Guatemala',
        'GG' => 'Guernesey',
        'GN' => 'Guinée',
        'GW' => 'Guinée-Bissau',
        'GQ' => 'Guinée équatoriale',
        'GY' => 'Guyana',
        'GF' => 'Guyane française',
        'HT' => 'Haïti',
        'HN' => 'Honduras',
        'HK' => 'Hong Kong',
        'HU' => 'Hongrie',
        'IM' => 'Île de Man',
        'KY' => 'Îles Caïmans',
        'CK' => 'Îles Cook',
        'FO' => 'Îles Féroé',
        'FK' => 'Îles Malouines',
        'MP' => 'Îles Mariannes du Nord',
        'MH' => 'Îles Marshall',
        'SB' => 'Îles Salomon',
        'TC' => 'Îles Turques-et-Caïques',
        'VG' => 'Îles Vierges britanniques',
        'VI' => 'Îles Vierges des États-Unis',
        'IN' => 'Inde',
        'ID' => 'Indonésie',
        'IQ' => 'Irak',
        'IR' => 'Iran',
        'IE' => 'Irlande',
        'IS' => 'Islande',
        'IL' => 'Israël',
        'IT' => 'Italie',
        'JM' => 'Jamaïque',
        'JP' => 'Japon',
        'JE' => 'Jersey',
        'JO' => 'Jordanie',
        'KZ' => 'Kazakhstan',
        'KE' => 'Kenya',
        'KG' => 'Kirghizistan',
        'KI' => 'Kiribati',
        'XK' => 'Kosovo',
        'KW' => 'Koweït',
        'LA' => 'Laos',
        'LS' => 'Lesotho',
        'LV' => 'Lettonie',
        'LB' => 'Liban',
        'LR' => 'Liberia',
        'LY' => 'Libye',
        'LI' => 'Liechtenstein',
        'LT' => 'Lituanie',
        'LU' => 'Luxembourg',
        'MO' => 'Macao',
        'MK' => 'Macédoine du Nord',
        'MG' => 'Madagascar',
        'MY' => 'Malaisie',
        'MW' => 'Malawi',
        'MV' => 'Maldives',
        'ML' => 'Mali',
        'MT' => 'Malte',
        'MA' => 'Maroc',
        'MQ' => 'Martinique',
        'MU' => 'Maurice',
        'MR' => 'Mauritanie',
        'YT' => 'Mayotte',
        'MX' => 'Mexique',
        'FM' => 'Micronésie',
        'MD' => 'Moldavie',
        'MC' => 'Monaco',
        'MN' => 'Mongolie',
        'ME' => 'Monténégro',
        'MS' => 'Montserrat',
        'MZ' => 'Mozambique',
        'MM' => 'Myanmar',
        'NA' => 'Namibie',
        'NR' => 'Nauru',
        'NP' => 'Népal',
        'NI' => 'Nicaragua',
        'NE' => 'Niger',
        'NG' => 'Nigeria',
        'NU' => 'Niue',
        'NO' => 'Norvège',
        'NC' => 'Nouvelle-Calédonie',
        'NZ' => 'Nouvelle-Zélande',
        'OM' => 'Oman',
        'UG' => 'Ouganda',
        'UZ' => 'Ouzbékistan',
        'PK' => 'Pakistan',
        'PW' => 'Palaos',
        'PS' => 'Palestine',
        'PA' => 'Panama',
        'PG' => 'Papouasie-Nouvelle-Guinée',
        'PY' => 'Paraguay',
        'NL' => 'Pays-Bas',
        'PE' => 'Pérou',
        'PH' => 'Philippines',
        'PN' => 'Pitcairn',
        'PL' => 'Pologne',
        'PF' => 'Polynésie française',
        'PR' => 'Porto Rico',
        'PT' => 'Portugal',
        'QA' => 'Qatar',
        'CF' => 'République centrafricaine',
        'DO' => 'République dominicaine',
        'CZ' => 'République tchèque',
        'RE' => 'Réunion',
        'RO' => 'Roumanie',
        'GB' => 'Royaume-Uni',
        'RU' => 'Russie',
        'RW' => 'Rwanda',
        'EH' => 'Sahara occidental',
        'BL' => 'Saint-Barthélemy',
        'KN' => 'Saint-Christophe-et-Niévès',
        'SM' => 'Saint-Marin',
        'MF' => 'Saint-Martin',
        'PM' => 'Saint-Pierre-et-Miquelon',
        'VC' => 'Saint-Vincent-et-les-Grenadines',
        'SH' => 'Sainte-Hélène',
        'LC' => 'Sainte-Lucie',
        'SV' => 'Salvador',
        'WS' => 'Samoa',
        'AS' => 'Samoa américaines',
        'ST' => 'Sao Tomé-et-Principe',
        'SN' => 'Sénégal',
        'RS' => 'Serbie',
        'SC' => 'Seychelles',
        'SL' => 'Sierra Leone',
        'SG' => 'Singapour',
        'SX' => 'Sint Maarten',
        'SK' => 'Slovaquie',
        'SI' => 'Slovénie',
        'SO' => 'Somalie',
        'SD' => 'Soudan',
        'SS' => 'Soudan du Sud',
        'LK' => 'Sri Lanka',
        'SE' => 'Suède',
        'CH' => 'Suisse',
        'SR' => 'Suriname',
        'SJ' => 'Svalbard et Jan Mayen',
        'SY' => 'Syrie',
        'TJ' => 'Tadjikistan',
        'TW' => 'Taïwan',
        'TZ' => 'Tanzanie',
        'TD' => 'Tchad',
        'TF' => 'Terres australes françaises',
        'IO' => 'Territoire britannique de l\'océan Indien',
        'TH' => 'Thaïlande',
        'TL' => 'Timor oriental',
        'TG' => 'Togo',
        'TK' => 'Tokelau',
        'TO' => 'Tonga',
        'TT' => 'Trinité-et-Tobago',
        'TN' => 'Tunisie',
        'TM' => 'Turkménistan',
        'TR' => 'Turquie',
        'TV' => 'Tuvalu',
        'UA' => 'Ukraine',
        'UY' => 'Uruguay',
        'VU' => 'Vanuatu',
        'VA' => 'Vatican',
        'VE' => 'Venezuela',
        'VN' => 'Vietnam',
        'WF' => 'Wallis-et-Futuna',
        'YE' => 'Yémen',
        'ZM' => 'Zambie',
        'ZW' => 'Zimbabwe'
    ];
@endphp

<div class="form-floating form-floating-outline">
    <select id="{{ $id }}" name="{{ $name }}" class="form-select country-select {{ $class }} @error($name) is-invalid @enderror" {{ $required ? 'required' : '' }}>
        <option value="" {{ !$value ? 'selected' : '' }}>{{ $placeholder }}</option>
        @php
            $selectedCode = findCountryCode($value, $countries);
        @endphp
        @foreach($countries as $code => $country)
            <option value="{{ $code }}" {{ $selectedCode == $code ? 'selected' : '' }}>
                {{ $country }}
            </option>
        @endforeach
    </select>
    <label for="{{ $id }}">{{ $label }} {{ $required ? '*' : '' }}</label>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Delay initialization to ensure DOM is fully ready
    setTimeout(function() {
        // Initialize Select2 on country selects with Materio template compatibility
        $('.country-select').each(function() {
            if (!$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({
                    placeholder: $(this).find('option:first').text() || '{{ $placeholder }}',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $(this).closest('.form-floating'),
                    language: {
                        noResults: function() {
                            return "Aucun pays trouvé";
                        },
                        searching: function() {
                            return "Recherche...";
                        }
                    }
                });
            }
        });

        // Fix aria-hidden issues with Select2
        $('.country-select').on('select2:open', function() {
            // Remove aria-hidden from the dropdown
            setTimeout(function() {
                $('.select2-container--open').removeAttr('aria-hidden');
                $('.select2-dropdown').removeAttr('aria-hidden');
            }, 0);
        });

        // Ensure proper styling
        $('.country-select').each(function() {
            var $select2Container = $(this).next('.select2-container');
            if ($select2Container.length) {
                $select2Container.css({
                    'width': '100%',
                    'display': 'block'
                });
                // Ensure the select2 selection has proper height
                $select2Container.find('.select2-selection--single').css({
                    'height': 'calc(3.4375rem + 2px)',
                    'padding': '0.875rem 0.875rem',
                    'display': 'flex',
                    'align-items': 'center'
                });
            }
        });
    }, 100);
});
</script>
@endpush
