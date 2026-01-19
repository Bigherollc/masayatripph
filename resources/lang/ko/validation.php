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

    'accepted' => ':attribute 필드는 승인되어야 합니다.',
    'accepted_if' => ':other가 :value일 때 :attribute 필드는 승인되어야 합니다.',
    'active_url' => ':attribute 필드는 유효한 URL이어야 합니다.',
    'after' => ':attribute 필드는 :date 이후의 날짜여야 합니다.',
    'after_or_equal' => ':attribute 필드는 :date 이후거나 같은 날짜여야 합니다.',
    'alpha' => ':attribute 필드는 문자만 포함할 수 있습니다.',
    'alpha_dash' => ':attribute 필드는 문자, 숫자, 대시 및 밑줄만 포함할 수 있습니다.',
    'alpha_num' => ':attribute 필드는 문자와 숫자만 포함할 수 있습니다.',
    'array' => ':attribute 필드는 배열이어야 합니다.',
    'ascii' => ':attribute 필드는 1바이트 영숫자와 기호만 포함할 수 있습니다.',
    'before' => ':attribute 필드는 :date 이전의 날짜여야 합니다.',
    'before_or_equal' => ':attribute 필드는 :date 이전이거나 같은 날짜여야 합니다.',
    'between' => [
        'array' => ':attribute 필드는 :min에서 :max 사이의 항목을 가져야 합니다.',
        'file' => ':attribute 필드는 :min에서 :max 킬로바이트 사이여야 합니다.',
        'numeric' => ':attribute 필드는 :min에서 :max 사이여야 합니다.',
        'string' => ':attribute 필드는 :min에서 :max 문자 사이여야 합니다.',
    ],
    'boolean' => ':attribute 필드는 true 또는 false여야 합니다.',
    'can' => ':attribute 필드에 승인되지 않은 값이 포함되어 있습니다.',
    'confirmed' => ':attribute 필드 확인이 일치하지 않습니다.',
    'contains' => ':attribute 필드에 필수 값이 누락되었습니다.',
    'current_password' => '비밀번호가 올바르지 않습니다.',
    'date' => ':attribute 필드는 유효한 날짜여야 합니다.',
    'date_equals' => ':attribute 필드는 :date와 같은 날짜여야 합니다.',
    'date_format' => ':attribute 필드는 :format 형식과 일치해야 합니다.',
    'decimal' => ':attribute 필드는 소수점 :decimal 자리여야 합니다.',
    'declined' => ':attribute 필드는 거부되어야 합니다.',
    'declined_if' => ':other가 :value일 때 :attribute 필드는 거부되어야 합니다.',
    'different' => ':attribute 필드와 :other는 서로 달라야 합니다.',
    'digits' => ':attribute 필드는 :digits 자리 숫자여야 합니다.',
    'digits_between' => ':attribute 필드는 :min에서 :max 자리 사이여야 합니다.',
    'dimensions' => ':attribute 필드의 이미지 크기가 유효하지 않습니다.',
    'distinct' => ':attribute 필드에 중복된 값이 있습니다.',
    'doesnt_end_with' => ':attribute 필드는 다음 중 하나로 끝날 수 없습니다: :values.',
    'doesnt_start_with' => ':attribute 필드는 다음 중 하나로 시작할 수 없습니다: :values.',
    'email' => ':attribute 필드는 유효한 이메일 주소여야 합니다.',
    'ends_with' => ':attribute 필드는 다음 중 하나로 끝나야 합니다: :values.',
    'enum' => '선택된 :attribute이(가) 유효하지 않습니다.',
    'exists' => '선택된 :attribute이(가) 유효하지 않습니다.',
    'extensions' => ':attribute 필드는 다음 확장자 중 하나여야 합니다: :values.',
    'file' => ':attribute 필드는 파일이어야 합니다.',
    'filled' => ':attribute 필드에는 값이 있어야 합니다.',
    'gt' => [
        'array' => ':attribute 필드는 :value개 이상의 항목을 가져야 합니다.',
        'file' => ':attribute 필드는 :value 킬로바이트보다 커야 합니다.',
        'numeric' => ':attribute 필드는 :value보다 커야 합니다.',
        'string' => ':attribute 필드는 :value 문자보다 커야 합니다.',
    ],
    'gte' => [
        'array' => ':attribute 필드는 :value개 이상의 항목을 가져야 합니다.',
        'file' => ':attribute 필드는 :value 킬로바이트보다 크거나 같아야 합니다.',
        'numeric' => ':attribute 필드는 :value보다 크거나 같아야 합니다.',
        'string' => ':attribute 필드는 :value 문자보다 크거나 같아야 합니다.',
    ],
    'hex_color' => ':attribute 필드는 유효한 16진수 색상이어야 합니다.',
    'image' => ':attribute 필드는 이미지여야 합니다.',
    'in' => '선택된 :attribute이(가) 유효하지 않습니다.',
    'in_array' => ':attribute 필드는 :other에 존재해야 합니다.',
    'integer' => ':attribute 필드는 정수여야 합니다.',
    'ip' => ':attribute 필드는 유효한 IP 주소여야 합니다.',
    'ipv4' => ':attribute 필드는 유효한 IPv4 주소여야 합니다.',
    'ipv6' => ':attribute 필드는 유효한 IPv6 주소여야 합니다.',
    'json' => ':attribute 필드는 유효한 JSON 문자열이어야 합니다.',
    'list' => ':attribute 필드는 리스트여야 합니다.',
    'lowercase' => ':attribute 필드는 소문자여야 합니다.',
    'lt' => [
        'array' => ':attribute 필드는 :value개 미만의 항목을 가져야 합니다.',
        'file' => ':attribute 필드는 :value 킬로바이트보다 작아야 합니다.',
        'numeric' => ':attribute 필드는 :value보다 작아야 합니다.',
        'string' => ':attribute 필드는 :value 문자보다 작아야 합니다.',
    ],
    'lte' => [
        'array' => ':attribute 필드는 :value개 이하의 항목을 가져야 합니다.',
        'file' => ':attribute 필드는 :value 킬로바이트보다 작거나 같아야 합니다.',
        'numeric' => ':attribute 필드는 :value보다 작거나 같아야 합니다.',
        'string' => ':attribute 필드는 :value 문자보다 작거나 같아야 합니다.',
    ],
    'mac_address' => ':attribute 필드는 유효한 MAC 주소여야 합니다.',
    'max' => [
        'array' => ':attribute 필드는 :max개 이하의 항목을 가져야 합니다.',
        'file' => ':attribute 필드는 :max 킬로바이트보다 작거나 같아야 합니다.',
        'numeric' => ':attribute 필드는 :max보다 작거나 같아야 합니다.',
        'string' => ':attribute 필드는 :max 문자보다 작거나 같아야 합니다.',
    ],
    'max_digits' => ':attribute 필드는 :max 자리보다 클 수 없습니다.',
    'mimes' => ':attribute 필드는 다음 유형의 파일이어야 합니다: :values.',
    'mimetypes' => ':attribute 필드는 다음 유형의 파일이어야 합니다: :values.',
    'min' => [
        'array' => ':attribute 필드는 최소 :min개의 항목을 가져야 합니다.',
        'file' => ':attribute 필드는 최소 :min 킬로바이트여야 합니다.',
        'numeric' => ':attribute 필드는 최소 :min이어야 합니다.',
        'string' => ':attribute 필드는 최소 :min 문자여야 합니다.',
    ],
    'min_digits' => ':attribute 필드는 최소 :min 자리여야 합니다.',
    'missing' => ':attribute 필드는 누락되어야 합니다.',
    'missing_if' => ':other가 :value일 때 :attribute 필드는 누락되어야 합니다.',
    'missing_unless' => ':other가 :value가 아닌 경우 :attribute 필드는 누락되어야 합니다.',
    'missing_with' => ':values가 있는 경우 :attribute 필드는 누락되어야 합니다.',
    'missing_with_all' => ':values가 모두 있는 경우 :attribute 필드는 누락되어야 합니다.',
    'multiple_of' => ':attribute 필드는 :value의 배수여야 합니다.',
    'not_in' => '선택된 :attribute이(가) 유효하지 않습니다.',
    'not_regex' => ':attribute 필드 형식이 유효하지 않습니다.',
    'numeric' => ':attribute 필드는 숫자여야 합니다.',
    'password' => [
        'letters' => ':attribute 필드에는 문자가 하나 이상 포함되어야 합니다.',
        'mixed' => ':attribute 필드에는 대문자와 소문자가 각각 하나 이상 포함되어야 합니다.',
        'numbers' => ':attribute 필드에는 숫자가 하나 이상 포함되어야 합니다.',
        'symbols' => ':attribute 필드에는 기호가 하나 이상 포함되어야 합니다.',
        'uncompromised' => '제공된 :attribute이(가) 데이터 유출에 포함되어 있습니다. 다른 :attribute을(를) 선택해 주세요.',
    ],
    'present' => ':attribute 필드가 존재해야 합니다.',
    'present_if' => ':other가 :value일 때 :attribute 필드가 존재해야 합니다.',
    'present_unless' => ':other가 :value가 아닌 경우 :attribute 필드가 존재해야 합니다.',
    'present_with' => ':values가 있는 경우 :attribute 필드가 존재해야 합니다.',
    'present_with_all' => ':values가 모두 있는 경우 :attribute 필드가 존재해야 합니다.',
    'prohibited' => ':attribute 필드는 금지되어 있습니다.',
    'prohibited_if' => ':other가 :value일 때 :attribute 필드는 금지되어 있습니다.',
    'prohibited_unless' => ':other가 :values에 포함되지 않는 한 :attribute 필드는 금지되어 있습니다.',
    'prohibits' => ':attribute 필드는 :other가 존재하는 것을 금지합니다.',
    'regex' => ':attribute 필드 형식이 유효하지 않습니다.',
    'required' => ':attribute 필드는 필수입니다.',
    'required_array_keys' => ':attribute 필드에는 다음 항목이 포함되어야 합니다: :values.',
    'required_if' => ':other가 :value일 때 :attribute 필드는 필수입니다.',
    'required_if_accepted' => ':other가 승인된 경우 :attribute 필드는 필수입니다.',
    'required_if_declined' => ':other가 거부된 경우 :attribute 필드는 필수입니다.',
    'required_unless' => ':other가 :values에 포함되지 않는 한 :attribute 필드는 필수입니다.',
    'required_with' => ':values가 있는 경우 :attribute 필드는 필수입니다.',
    'required_with_all' => ':values가 모두 있는 경우 :attribute 필드는 필수입니다.',
    'required_without' => ':values가 없는 경우 :attribute 필드는 필수입니다.',
    'required_without_all' => ':values가 모두 없는 경우 :attribute 필드는 필수입니다.',
    'same' => ':attribute 필드와 :other는 일치해야 합니다.',
    'size' => [
        'array' => ':attribute 필드는 :size개의 항목을 포함해야 합니다.',
        'file' => ':attribute 필드는 :size 킬로바이트여야 합니다.',
        'numeric' => ':attribute 필드는 :size여야 합니다.',
        'string' => ':attribute 필드는 :size 문자여야 합니다.',
    ],
    'starts_with' => ':attribute 필드는 다음 중 하나로 시작해야 합니다: :values.',
    'string' => ':attribute 필드는 문자열이어야 합니다.',
    'timezone' => ':attribute 필드는 유효한 시간대여야 합니다.',
    'unique' => ':attribute은(는) 이미 사용 중입니다.',
    'uploaded' => ':attribute 업로드에 실패했습니다.',
    'uppercase' => ':attribute 필드는 대문자여야 합니다.',
    'url' => ':attribute 필드는 유효한 URL이어야 합니다.',
    'ulid' => ':attribute 필드는 유효한 ULID여야 합니다.',
    'uuid' => ':attribute 필드는 유효한 UUID여야 합니다.',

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
