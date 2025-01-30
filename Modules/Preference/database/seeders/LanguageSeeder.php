<?php

namespace Modules\Preference\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Preference\Models\Language;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = [
            ['name' => 'English', 'country_id' => 1678, 'locale' => 'en'],   //  United States
            ['name' => 'Filipino', 'country_id' => 1621, 'locale' => 'fil'],  //  Philippines
            ['name' => 'Chinese', 'country_id' => 1496, 'locale' => 'zh'],  //  China
        ];

        foreach ($languages as $language) {
            Language::updateOrCreate(['name' => $language['name']], $language);
        }
    }
}
