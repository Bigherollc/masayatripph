<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'Dapat tanggapin ang :attribute field.',
    'accepted_if' => 'Kapag ang :other ay :value, dapat tanggapin ang :attribute field.',
    'active_url' => 'Ang :attribute field ay dapat isang wastong URL.',
    'after' => 'Ang :attribute field ay dapat isang petsa pagkatapos ng :date.',
    'after_or_equal' => 'Ang :attribute field ay dapat isang petsa na kasunod o katumbas ng :date.',
    'alpha' => 'Ang :attribute field ay dapat maglaman lamang ng mga titik.',
    'alpha_dash' => 'Ang :attribute field ay dapat maglaman lamang ng mga titik, numero, gitling at ilalim na guhit.',
    'alpha_num' => 'Ang :attribute field ay dapat maglaman lamang ng mga titik at numero.',
    'array' => 'Ang :attribute field ay dapat isang array.',
    'ascii' => 'Ang :attribute field ay dapat maglaman lamang ng mga isang-byte na titik, numero at simbolo.',
    'before' => 'Ang :attribute field ay dapat isang petsa bago ang :date.',
    'before_or_equal' => 'Ang :attribute field ay dapat isang petsa bago o katumbas ng :date.',
    'between' => [
        'array' => 'Ang :attribute field ay dapat may :min hanggang :max na item.',
        'file' => 'Ang :attribute field ay dapat may laki mula :min hanggang :max kilobyte.',
        'numeric' => 'Ang :attribute field ay dapat nasa pagitan ng :min at :max.',
        'string' => 'Ang :attribute field ay dapat may haba mula :min hanggang :max na mga karakter.',
    ],
    'boolean' => 'Ang :attribute field ay dapat true o false.',
    'can' => 'Ang :attribute field ay naglalaman ng isang hindi awtorisadong halaga.',
    'confirmed' => 'Ang kumpirmasyon ng :attribute field ay hindi tumutugma.',
    'contains' => 'Ang :attribute field ay walang kinakailangang halaga.',
    'current_password' => 'Mali ang password.',
    'date' => 'Ang :attribute field ay dapat isang wastong petsa.',
    'date_equals' => 'Ang :attribute field ay dapat isang petsa na katumbas ng :date.',
    'date_format' => 'Ang :attribute field ay dapat sumusunod sa format na :format.',
    'decimal' => 'Ang :attribute field ay dapat may :decimal na decimal places.',
    'declined' => 'Ang :attribute field ay dapat tanggihan.',
    'declined_if' => 'Kapag ang :other ay :value, dapat tanggihan ang :attribute field.',
    'different' => 'Ang :attribute field at :other field ay dapat magkaiba.',
    'digits' => 'Ang :attribute field ay dapat may :digits digit.',
    'digits_between' => 'Ang :attribute field ay dapat may :min hanggang :max digit.',
    'dimensions' => 'Ang :attribute field ay may hindi wastong sukat ng imahe.',
    'distinct' => 'Ang :attribute field ay may dobleng halaga.',
    'doesnt_end_with' => 'Ang :attribute field ay hindi maaaring magtapos sa alinman sa mga sumusunod: :values.',
    'doesnt_start_with' => 'Ang :attribute field ay hindi maaaring magsimula sa alinman sa mga sumusunod: :values.',
    'email' => 'Ang :attribute field ay dapat isang wastong email address.',
    'ends_with' => 'Ang :attribute field ay dapat magtapos sa alinman sa mga sumusunod: :values.',
    'enum' => 'Ang piniling :attribute ay hindi wasto.',
    'exists' => 'Ang piniling :attribute ay hindi wasto.',
    'extensions' => 'Ang :attribute field ay dapat may isa sa mga sumusunod na extension: :values.',
    'file' => 'Ang :attribute field ay dapat isang file.',
    'filled' => 'Ang :attribute field ay dapat maglaman ng isang halaga.',
    'gt' => [
        'array' => 'Ang :attribute field ay dapat maglaman ng higit sa :value na item.',
        'file' => 'Ang :attribute field ay dapat mas malaki kaysa :value kilobyte.',
        'numeric' => 'Ang :attribute field ay dapat mas malaki kaysa :value.',
        'string' => 'Ang :attribute field ay dapat mas mahaba kaysa :value na karakter.',
    ],
    'gte' => [
        'array' => 'Ang :attribute field ay dapat maglaman ng :value na item o higit pa.',
        'file' => 'Ang :attribute field ay dapat mas malaki o katumbas ng :value kilobyte.',
        'numeric' => 'Ang :attribute field ay dapat mas malaki o katumbas ng :value.',
        'string' => 'Ang :attribute field ay dapat mas mahaba o katumbas ng :value na karakter.',
    ],
    'hex_color' => 'Ang :attribute field ay dapat isang wastong hex color.',
    'image' => 'Ang :attribute field ay dapat isang imahe.',
    'in' => 'Ang piniling :attribute ay hindi wasto.',
    'in_array' => 'Ang :attribute field ay dapat umiiral sa :other.',
    'integer' => 'Ang :attribute field ay dapat isang integer.',
    'ip' => 'Ang :attribute field ay dapat isang wastong IP address.',
    'ipv4' => 'Ang :attribute field ay dapat isang wastong IPv4 address.',
    'ipv6' => 'Ang :attribute field ay dapat isang wastong IPv6 address.',
    'json' => 'Ang :attribute field ay dapat isang wastong JSON string.',
    'list' => 'Ang :attribute field ay dapat isang listahan.',
    'lowercase' => 'Ang :attribute field ay dapat nakasulat sa maliit na titik.',
    'lt' => [
        'array' => 'Ang :attribute field ay dapat maglaman ng mas kaunti sa :value na item.',
        'file' => 'Ang :attribute field ay dapat mas maliit kaysa :value kilobyte.',
        'numeric' => 'Ang :attribute field ay dapat mas maliit kaysa :value.',
        'string' => 'Ang :attribute field ay dapat mas kaunti sa :value na karakter.',
    ],
    'lte' => [
        'array' => 'Ang :attribute field ay hindi maaaring maglaman ng higit sa :value na item.',
        'file' => 'Ang :attribute field ay dapat mas maliit o katumbas ng :value kilobyte.',
        'numeric' => 'Ang :attribute field ay dapat mas maliit o katumbas ng :value.',
        'string' => 'Ang :attribute field ay dapat mas kaunti o katumbas ng :value na karakter.',
    ],
    'mac_address' => 'Ang :attribute field ay dapat isang wastong MAC address.',
    'max' => [
        'array' => 'Ang :attribute field ay hindi maaaring maglaman ng higit sa :max na item.',
        'file' => 'Ang :attribute field ay hindi maaaring mas malaki kaysa :max kilobyte.',
        'numeric' => 'Ang :attribute field ay hindi maaaring mas malaki kaysa :max.',
        'string' => 'Ang :attribute field ay hindi maaaring mas mahaba kaysa :max na karakter.',
    ],
    'max_digits' => 'Ang :attribute field ay hindi maaaring maglaman ng higit sa :max na digit.',
    'mimes' => 'Ang :attribute field ay dapat isang file na may uri: :values.',
    'mimetypes' => 'Ang :attribute field ay dapat isang file na may uri: :values.',
    'min' => [
        'array' => 'Ang :attribute field ay dapat maglaman ng hindi bababa sa :min na item.',
        'file' => 'Ang :attribute field ay dapat hindi bababa sa :min kilobyte.',
        'numeric' => 'Ang :attribute field ay dapat hindi bababa sa :min.',
        'string' => 'Ang :attribute field ay dapat hindi bababa sa :min na karakter.',
    ],
    'min_digits' => 'Ang :attribute field ay dapat maglaman ng hindi bababa sa :min na digit.',
    'missing' => 'Ang :attribute field ay dapat nawawala.',
    'missing_if' => 'Kapag ang :other ay :value, ang :attribute field ay dapat nawawala.',
    'missing_unless' => 'Maliban kung ang :other ay :value, ang :attribute field ay dapat nawawala.',
    'missing_with' => 'Kapag ang :values ay naroroon, ang :attribute field ay dapat nawawala.',
    'missing_with_all' => 'Kapag ang :values ay naroroon, ang :attribute field ay dapat nawawala.',
    'multiple_of' => 'Ang :attribute field ay dapat isang multiple ng :value.',
    'not_in' => 'Ang piniling :attribute ay hindi wasto.',
    'not_regex' => 'Ang :attribute field ay may hindi wastong format.',
    'numeric' => 'Ang :attribute field ay dapat isang numero.',
    'password' => [
        'letters' => 'Ang :attribute field ay dapat maglaman ng hindi bababa sa isang titik.',
        'mixed' => 'Ang :attribute field ay dapat maglaman ng hindi bababa sa isang malaking titik at isang maliit na titik.',
        'numbers' => 'Ang :attribute field ay dapat maglaman ng hindi bababa sa isang numero.',
        'symbols' => 'Ang :attribute field ay dapat maglaman ng hindi bababa sa isang simbolo.',
        'uncompromised' => 'Ang ibinigay na :attribute ay lumabas sa isang data breach. Mangyaring pumili ng ibang :attribute.',
    ],
    'present' => 'Ang :attribute field ay dapat umiiral.',
    'present_if' => 'Kapag ang :other ay :value, ang :attribute field ay dapat umiiral.',
    'present_unless' => 'Maliban kung ang :other ay :value, ang :attribute field ay dapat umiiral.',
    'present_with' => 'Kapag ang :values ay naroroon, ang :attribute field ay dapat umiiral.',
    'present_with_all' => 'Kapag ang :values ay naroroon, ang :attribute field ay dapat umiiral.',
    'prohibited' => 'Ang :attribute field ay ipinagbabawal.',
    'prohibited_if' => 'Kapag ang :other ay :value, ang :attribute field ay ipinagbabawal.',
    'prohibited_unless' => 'Maliban kung ang :other ay nasa :values, ang :attribute field ay ipinagbabawal.',
    'prohibits' => 'Ang :attribute field ay ipinagbabawal na magkaroon ng :other.',
    'regex' => 'Ang :attribute field ay may hindi wastong format.',
    'required' => 'Ang :attribute field ay kinakailangan.',
    'required_array_keys' => 'Ang :attribute field ay dapat maglaman ng mga entry para sa :values.',
    'required_if' => 'Kapag ang :other ay :value, ang :attribute field ay kinakailangan.',
    'required_if_accepted' => 'Kapag ang :other ay tinanggap, ang :attribute field ay kinakailangan.',
    'required_if_declined' => 'Kapag ang :other ay tinanggihan, ang :attribute field ay kinakailangan.',
    'required_unless' => 'Maliban kung ang :other ay nasa :values, ang :attribute field ay kinakailangan.',
    'required_with' => 'Kapag ang :values ay naroroon, ang :attribute field ay kinakailangan.',
    'required_with_all' => 'Kapag ang :values ay naroroon, ang :attribute field ay kinakailangan.',
    'required_without' => 'Kapag ang :values ay wala, ang :attribute field ay kinakailangan.',
    'required_without_all' => 'Kapag ang :values ay wala, ang :attribute field ay kinakailangan.',
    'same' => 'Ang :attribute field ay dapat tumugma sa :other.',
    'size' => [
        'array' => 'Ang :attribute field ay dapat maglaman ng :size item.',
        'file' => 'Ang :attribute field ay dapat :size kilobyte.',
        'numeric' => 'Ang :attribute field ay dapat :size.',
        'string' => 'Ang :attribute field ay dapat may :size na karakter.',
    ],
    'starts_with' => 'Ang :attribute field ay dapat magsimula sa alinman sa mga sumusunod: :values.',
    'string' => 'Ang :attribute field ay dapat isang string.',
    'timezone' => 'Ang :attribute field ay dapat isang wastong time zone.',
    'unique' => 'Ang :attribute ay nakuha na.',
    'uploaded' => 'Nabigong i-upload ang :attribute file.',
    'uppercase' => 'Ang :attribute field ay dapat nasa malaking titik.',
    'url' => 'Ang :attribute field ay dapat isang wastong URL.',
    'ulid' => 'Ang :attribute field ay dapat isang wastong ULID.',
    'uuid' => 'Ang :attribute field ay dapat isang wastong UUID.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
