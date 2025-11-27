{{--<!-- login registration modal -->--}}
{{--<div class="modal fade log-reg" id="languageSelector" tabindex="-1" aria-hidden="true">--}}
{{--    <div class="modal-dialog">--}}
{{--        <div class="modal-content">--}}
{{--            <div class="modal-header">--}}
{{--                <p>Language Selector</p>--}}
{{--                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>--}}
{{--            </div>--}}
{{--            <div class="modal-body px-2">--}}
{{--                @php--}}
{{--                    // $languages = ['en', 'fil', 'ko', 'ja', 'af', 'ak', 'am', 'ar-iq', 'ar', 'as', 'ay', 'az', 'be', 'bg', 'bho', 'bi', 'bm', 'bn', 'bs', 'ca', 'ceb', 'ch', 'chm',--}}
{{--                    //                 'co', 'cs', 'cy', 'da', 'de', 'dv', 'dz', 'el', 'es', 'et', 'eu', 'fa', 'fi', 'fj', 'fo', 'fr', 'ga', 'gl', 'gn', 'gu', 'gv', 'ha', 'haw', 'he',--}}
{{--                    //                 'hi', 'ho', 'hr', 'ht', 'hu', 'hy', 'id', 'ig', 'is', 'it', 'ja', 'jv', 'ka', 'kk', 'kl', 'km', 'kn', 'ko', 'kri', 'ku', 'ky', 'la', 'lb', 'lg',--}}
{{--                    //                 'lo', 'lt', 'lu', 'lv', 'mg', 'mh', 'mi', 'mk', 'ml', 'mn', 'mr', 'mrj'];--}}
{{--                    // $languages = [--}}
{{--                    //     'en',--}}
{{--                    //     'fil',--}}
{{--                    //     'ko',--}}
{{--                    //     'ch',--}}
{{--                    //     'ja',--}}
{{--                    //     'es',--}}
{{--                    //     'de',--}}
{{--                    //     'fr',--}}
{{--                    //     'nl',--}}
{{--                    //     'he',--}}
{{--                    //     'it',--}}
{{--                    //     'no',--}}
{{--                    //     'ru',--}}
{{--                    //     'id',--}}
{{--                    //     'zh',--}}
{{--                    //     'vi',--}}
{{--                    //     'nl',--}}
{{--                    //     'ar',--}}
{{--                    //     'nb',--}}
{{--                    //     'sv',--}}
{{--                    //     'th',--}}
{{--                    //     'da',--}}
{{--                    //     'tr',--}}
{{--                    //     'fi',--}}
{{--                    //     'pl',--}}
{{--                    //     'ca',--}}
{{--                    //     'pt',--}}
{{--                    //     'cs',--}}
{{--                    //     'el',--}}
{{--                    //     'ro',--}}
{{--                    //     'lt',--}}
{{--                    //     'ms',--}}
{{--                    //     'sl',--}}
{{--                    //     'hu',--}}
{{--                    //     'bg',--}}
{{--                    //     'uk',--}}
{{--                    //     'lv',--}}
{{--                    //     'hr',--}}
{{--                    //     'et',--}}
{{--                    // ];--}}
{{--//                    $languages = [--}}
{{--//                        'en', // English--}}
{{--//                        'ko', // Korean--}}
{{--//                        'zh', // Chinese--}}
{{--//                        'ja', // Japanese--}}
{{--//                        'id', // Bahasa Indonesia--}}
{{--//                    ];--}}

{{--                    $languages = \App\Helpers\TranslateTextHelper::getLanguages();--}}

{{--                @endphp--}}
{{--                <form action="">--}}
{{--                    <div class="row justify-items-center">--}}
{{--                        @foreach ($languages as $language)--}}
{{--                            <div class="col-md-4 mb-2" style="align-items: flex-start">--}}
{{--                                <button value="{{ $language }}" class="btn btn-sm @if (Session::get('language') == $language) {{ 'nir-btn white' }} @endif" style="display: inline-block; width:100%"--}}
{{--                                    onclick="selectLanguage(this.value)">--}}
{{--                                    <img src="{{ asset('assets/blade-flags/resources/svg/language-' . $language . '.svg') }}" width="20" height="20"--}}
{{--                                        alt="Flag for {{ $language }} language" />--}}
{{--                                    <span style="text-transform: uppercase">{{ $language }}</span>--}}
{{--                                </button>--}}
{{--                            </div>--}}
{{--                        @endforeach--}}
{{--                    </div>--}}
{{--                </form>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}
{{--<script>--}}
{{--    function selectLanguage(val) {--}}
{{--        $.ajax({--}}
{{--            type: 'GET',--}}
{{--            url: '/language/' + val,--}}
{{--            success: function(data) {--}}
{{--                location.reload()--}}
{{--            }--}}
{{--        });--}}
{{--    }--}}
{{--</script>--}}
