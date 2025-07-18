<?php

namespace Modules\Page\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Page\Http\Controllers\ActiveController;
use Modules\Page\Http\Controllers\ConceptController;
use Modules\Page\Http\Controllers\FormulaController;
use Modules\Page\Http\Controllers\ResourceController;
use Modules\Page\Http\Controllers\SystemController;
use Modules\Page\Models\Template;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Product Listing Page',
                'template' => [
                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/ProductListing.vue',
                    'method' => ['getProductData','showProductData']
                ]
            ],
            [
                'name' => 'Product Landing Page',
                'template' => [
                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/ProductLanding.vue',
                    'method' => ['getProductData','showProductData']

//                    'controller' => ActiveController::class,
//                    'method' => 'index',
//                    'param' => 'Index',
                ]
            ],
//            [
//                'name' => 'Active Listing Page',
//                'template' => [
//                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/ProductListing.vue',
//                    'method' => ['getProductData','showProductData']
//                ]
//            ],
//            [
//                'name' => 'Active Landing Page',
//                'template' => [
//                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/ProductLanding.vue',
//                    'method' => ['getProductData','showProductData']

//                    'controller' => ActiveController::class,
//                    'method' => 'index',
//                    'param' => 'Index',
//                ]
//            ],
            [
                'name' => 'Concept Landing Auth Page',
                'template' => [
                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/ConceptLanding.vue',
                    'method' => ['getConceptData','showConceptData'],
                ]
            ],
            [
                'name' => 'Concept Landing Page',
                'template' => [
                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/ConceptLanding.vue',
                    'method' => ['getConceptData','showConceptData'],
                ]
            ],
            [
                'name' => 'Formula Listing Page',
                'template' => [
                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/FormulaListing.vue',
                    'method' => ['getFormulaData','showFormulaData'],
                ]
            ],
            [
                'name' => 'Formula Landing Page',
                'template' => [
                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/FormulaLanding.vue',
                    'method' => ['getFormulaData','showFormulaData'],
                ]
            ],
            [
                'name' => 'Resource Listing Page',
                'template' => [
                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/ResourceListing.vue',
                    'method' => ['getResourceData','showResourceData']
                ]
            ],
            [
                'name' => 'Resource Landing Page',
                'template' => [
                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/ResourceLanding.vue',
                    'method' => ['getResourceData','showResourceData']
                ]
            ],
//            [
//                'name' => 'System Listing Page',
//                'template' => [
//                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/ProductListing.vue',
//                    'method' => ['getProductData','showProductData']
//                ]
//            ],
//            [
//                'name' => 'System Landing Page',
//                'template' => [
//                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/ProductLanding.vue',
//                    'method' => ['getProductData','showProductData']
//                ]
//            ],
            [
                'name' => 'Coming Soon',
                'template' => [
                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/ComingSoon.vue',
                    'options' => [
                        'header' => false,
                        'footer' => false
                    ]
                ]
            ],
            [
                'name' => 'Under Maintenance',
                'template' => [
                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/UnderMaintenance.vue',
                    'options' => [
                        'header' => false,
                        'footer' => false
                    ]
                ]
            ],

            [
                'name' => 'About Us',
                'template' => [
                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/AboutUs.vue',
                    'options' => [
                        'full_width' => true
                    ]
                ]
            ],
            [
                'name' => 'Sample Request',
                'template' => [
                    'path' => '/Modules/Page/resources/js/Pages/Templates/List/SampleRequest.vue',
                ]
            ],
        ];


        Template::truncate();
        foreach ($templates as $template) {
          Template::create([
              'name' => $template['name'],
              'template' => $template['template'],
          ]);
        }
    }
}
