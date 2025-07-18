<?php

namespace Modules\Page\Database\Seeders;

use App\Helpers\WidgetHelper;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Modules\Concept\Models\ConceptBook;
use Modules\Concept\Models\ConceptSection;
use Modules\Page\Http\Controllers\ActiveController;
use Modules\Page\Http\Controllers\ConceptController;
use Modules\Page\Http\Controllers\FormulaController;
use Modules\Page\Http\Controllers\ResourceController;
use Modules\Page\Http\Controllers\SystemController;
use Modules\Page\Models\Template;
use Modules\Page\Models\Widget;
use Modules\Product\Models\Option;

class WidgetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $visibility = [
            [
                'label' => 'Always Visible',
                'value' => 'always',
            ],
            [
                'label' => 'Visible When Logged In',
                'value' => 'logged_in',
            ],
            [
                'label' => 'Visible to Guests Only',
                'value' => 'guest',
            ],
        ];

        $region_visibility = [
            [
                'label' => 'Visibility Show True',
                'value' => 'visibility_show_true',
            ],
            [
                'label' => 'Visibility Show False',
                'value' => 'visibility_show_false',
            ],
            [
                'label' => 'Show When Logged Out',
                'value' => 'hide_when_logged_in',
            ],
            [
                'label' => 'Show When Logged In',
                'value' => 'show_when_logged_in',
            ],
            [
                'label' => 'Hide When Logged Out',
                'value' => 'hide_when_logged_out',
            ],
            [
                'label' => 'Hide When Logged In',
                'value' => 'hide_when_logged_in',
            ],
        ];
        $toggle_visibility = [
            [
                'label' => 'Hide Widget on All Devices',
                'value' => 'hide_widget_on_all_devices',
            ],
            [
                'label' => 'Hide on Desktop',
                'value' => 'hide_on_desktop',
            ],
            [
                'label' => 'Hide on Tablet',
                'value' => 'hide_on_tablet',
            ],
            [
                'label' => 'Hide on Mobile',
                'value' => 'hide_on_mobile',
            ],
            [
                'label' => 'Hide When Logged Out',
                'value' => 'hide_when_logged_out',
            ],
            [
                'label' => 'Hide When Logged In',
                'value' => 'hide_when_logged_in',
            ],

        ];

        $location_type = [
            [
                'label' => 'Product',
                'value' => 'product_landing',
            ],
            [
                'label' => 'Formula',
                'value' => 'formula_landing',
            ],
            [
                'label' => 'Resource',
                'value' => 'resource_landing',
            ],
            [
                'label' => 'Home Page',
                'value' => 'home_page',
            ],
        ];

        $region_types = Option::where('group', 'region_type')->get(['id', 'label', 'value']);

        $widgets = [
            [
                'name' => 'Announcement',
                'path' => '/Modules/Page/resources/js/Widgets/Announcement.vue',
                'meta' => [
                    'image' => '/assets/widgets/announcement.png',
                    'class' => WidgetHelper::class,
                    'methods' => 'getAnnouncement',
                    'fields' => [
                        [
                            'label' => 'Location Type',
                            'value' => 'location',
                            'type' => 'single_select',
                            'filter' => true,
                            'options' => $location_type,
                        ],
                    ]
                ],
            ],
//            [
//                'name' => 'Announcement (Formula)',
//                'path' => '/Modules/Page/resources/js/Widgets/Announcement.vue',
//                'meta' => [
//                    'image' => '/assets/widgets/announcement.png',
//                    'class' => WidgetHelper::class,
//                    'methods' => 'getAnnouncement',
//                    'params' => 'formula_landing',
//                    'fields' => [
//                        [
//                            'label' => 'Visibility',
//                            'value' => 'visibility',
//                            'type' => 'single_select',
//                            'options' => $visibility,
//                        ],
//                        [
//                            'label' => 'Class',
//                            'value' => 'class',
//                            'type' => 'text',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'name' => 'Announcement (Resource)',
//                'path' => '/Modules/Page/resources/js/Widgets/Announcement.vue',
//                'meta' => [
//                    'image' => '/assets/widgets/announcement.png',
//                    'class' => WidgetHelper::class,
//                    'methods' => 'getAnnouncement',
//                    'params' => 'resource_landing',
//                    'fields' => [
//                        [
//                            'label' => 'Visibility',
//                            'value' => 'visibility',
//                            'type' => 'single_select',
//                            'options' => $visibility,
//                        ],
//                        [
//                            'label' => 'Class',
//                            'value' => 'class',
//                            'type' => 'text',
//                        ],
//                    ]
//                ],
//            ],
//            [
//                'name' => 'Announcement (Homepage)',
//                'path' => '/Modules/Page/resources/js/Widgets/Announcement.vue',
//                'meta' => [
//                    'image' => '/assets/widgets/announcement.png',
//                    'class' => WidgetHelper::class,
//                    'methods' => 'getAnnouncement',
//                    'params' => 'homepage',
//                    'fields' => [
//                        [
//                            'label' => 'Visibility',
//                            'value' => 'visibility',
//                            'type' => 'single_select',
//                            'options' => $visibility,
//                        ],
//                        [
//                            'label' => 'Class',
//                            'value' => 'class',
//                            'type' => 'text',
//                        ],
//                    ],
//                ],
//            ],
            [
                'name' => 'Explore Formula Type',
                'path' => '/Modules/Page/resources/js/Widgets/ExploreFormulaType.vue',
                'meta' => [
                    'image' => '/assets/widgets/explore_formula.png',
                    'class' => WidgetHelper::class,
                    'methods' => 'getExploreFormulaTypes',
                    'fields' => [

                    ],
                ],
            ],
            [
                'name' => 'Formula Concept Carousel',
                'path' => '/Modules/Page/resources/js/Widgets/FormulaConceptCarousel.vue',
                'meta' => [
                    'fields' => [

                    ]
                ],
            ],
            [
                'name' => 'Login Form',
                'path' => '/Modules/Page/resources/js/Widgets/LoginForm.vue',
                'meta' => [
                    'fields' => [

                    ]
                ],
            ],
            [
                'name' => 'Featured Concepts',
                'path' => '/Modules/Page/resources/js/Widgets/FeaturedConcept.vue',
                'meta' => [
                    'image' => '/assets/widgets/product_active_concept.png',
                    'class' => WidgetHelper::class,
                    'methods' => 'getFeaturedConcepts',
                    'fields' => [

                    ]
                ],
            ],
            [
                'name' => 'Register Form',
                'path' => '/Modules/Page/resources/js/Widgets/RegisterForm.vue',
                'meta' => [
                    'fields' => [

                    ]
                ],
            ],
            [
                'name' => 'Sign In For Details',
                'path' => '/Modules/Page/resources/js/Widgets/SignInForDetails.vue',
                'meta' => [
                    'image' => '/assets/widgets/sign_in_for_details.png',
                    'fields' => [

                    ]
                ],
            ],
            [
                'name' => 'Formula Collection',
                'path' => '/Modules/Page/resources/js/Widgets/FormulaCollection.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => 'getFormulaCollection',
                    'image' => '/assets/widgets/formula_collection.png',
                    'fields' => [

                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Content',
                            'value' => 'content',
                            'type' => 'wyswyg',
                        ],
                    ],
                ],
            ],
//            [
//                'name' => 'Concept Book',
//                'path' => '/Modules/Page/resources/js/Widgets/ConceptBook.vue',
//                'meta' => [
//                    'class' => WidgetHelper::class,
//                    'methods' => ['getConceptSection', 'getConceptBook', 'getConceptItem'],
//                    'image' => '/assets/widgets/concept_book.png',
//                    'has_item' => true,
//                    'fields' => [
//                        [
//                            'label' => 'Visibility',
//                            'value' => 'visibility',
//                            'type' => 'single_select',
//                            'options' => $visibility,
//                        ],
//                        [
//                            'label' => 'Class',
//                            'value' => 'class',
//                            'type' => 'text',
//                        ],
//                    ]
//                ],
//            ],
            [
                'name' => 'Main Content',
                'path' => '/Modules/Page/resources/js/Widgets/MainContent.vue',
                'meta' => [
                    'image' => '/assets/widgets/main_content.png',
                    'fields' => [

                    ]
                ],
            ],
            [
                'name' => 'Videos',
                'path' => '/Modules/Page/resources/js/Widgets/Videos.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => ['getVideos', 'getVideoType'],
                    'image' => '/assets/widgets/videos.png',
                    'filterable' => true,
                    'fields' => [

                    ]
                ],
            ],
            [
                'name' => 'Title',
                'path' => '/Modules/Page/resources/js/Widgets/BlockWidgetTitle.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => '',
                    'fields' => [
                        [
                            'label' => 'Title',
                            'value' => 'text',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Description',
                            'value' => 'description',
                            'type' => 'textarea',
                        ],

                    ],
                    'image' => '/assets/widgets/title.png',
                ],
            ],
            [
                'name' => 'Text Link',
                'path' => '/Modules/Page/resources/js/Widgets/TextLink.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => '',
                    'fields' => [
                        [
                            'label' => 'Region Type',
                            'value' => 'region_type',
                            'type' => 'single_select',
                            'options' => $region_types,
                        ],
                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Content',
                            'value' => 'content',
                            'type' => 'wyswyg',
                        ],
                        [
                            'label' => 'Link',
                            'value' => 'link',
                            'type' => 'text',
                        ],
                    ],
                    'image' => '/assets/widgets/text_link.png',
                ],
            ],
            [
                'name' => 'Product Active System',
                'path' => '/Modules/Page/resources/js/Widgets/ProductActiveSystem.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => 'getProductActiveSystem',
                    'image' => '/assets/widgets/concept_book.png',
                    'fields' => [

                    ]
                ],
            ],
            [
                'name' => 'Featured Formula List',
                'path' => '/Modules/Page/resources/js/Widgets/FeaturedFormulaList.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => 'getFeaturedFormulaList',
                    'image' => '/assets/widgets/featured_formula_list.png',
                    'fields' => [
                        [
                            'label' => 'Visibility',
                            'value' => 'visibility',
                            'type' => 'single_select',
                            'options' => $visibility,
                        ],

                    ]
                ],
            ],
            [
                'name' => 'Featured Product List',
                'path' => '/Modules/Page/resources/js/Widgets/FeaturedProductList.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => 'getFeaturedProductList',
                    'image' => '/assets/widgets/featured_formula_list.png',
                    'fields' => [

                    ]
                ],
            ],
            [
                'name' => 'Full Image',
                'path' => '/Modules/Page/resources/js/Widgets/FullImage.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => '',
                    'fields' => [
                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Content',
                            'value' => 'content',
                            'type' => 'wyswyg',
                        ],
                        [
                            'label' => 'Image',
                            'value' => 'image',
                            'type' => 'image',
                        ],
                        [
                            'label' => 'Link Text',
                            'value' => 'link_text',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Link',
                            'value' => 'link',
                            'type' => 'text',
                        ],

                    ],
                    'image' => '/assets/widgets/full_image.png',
                ],
            ],
            [
                'name' => 'Header',
                'path' => '/Modules/Page/resources/js/Widgets/Header.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => '',
                    'fields' => [
                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Content',
                            'value' => 'content',
                            'type' => 'wyswyg',
                        ],

                    ],
                    'image' => '/assets/widgets/header.png',
                ],
            ],
            [
                'name' => 'Experience Option',
                'path' => '/Modules/Page/resources/js/Widgets/ExperienceOption.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => '',
                    'fields' => [

                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Content',
                            'value' => 'content',
                            'type' => 'wyswyg',
                        ],

                        [
                            'label' => 'Title Left',
                            'value' => 'title_left',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Content Left',
                            'value' => 'content_left',
                            'type' => 'wyswyg',
                        ],

                        [
                            'label' => 'Title Center',
                            'value' => 'title_center',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Content Center',
                            'value' => 'content_center',
                            'type' => 'wyswyg',
                        ],

                        [
                            'label' => 'Title Right',
                            'value' => 'title_right',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Content Right',
                            'value' => 'content_right',
                            'type' => 'wyswyg',
                        ],

                    ],
                    'image' => '/assets/widgets/experience_option.png',
                ],
            ],
            [
                'name' => 'Page Video',
                'path' => '/Modules/Page/resources/js/Widgets/PageVideo.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => '',
                    'fields' => [

                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],

                        [
                            'label' => 'Video',
                            'value' => 'video',
                            'type' => 'image',
                        ],

                    ],
                    'image' => '/assets/widgets/page_video.png',
                ],
            ],
            [
                'name' => 'Related Video',
                'path' => '/Modules/Page/resources/js/Widgets/RelatedVideo.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => ['getVideos', 'getVideoType'],
                    'fields' => [

                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Link Text',
                            'value' => 'link_text',
                            'type' => 'text',
                        ],

                        [
                            'label' => 'Link Class',
                            'value' => 'link_class',
                            'type' => 'text',
                        ],

                        [
                            'label' => 'Link',
                            'value' => 'link',
                            'type' => 'text',
                        ],

                    ],
                    'image' => '/assets/widgets/videos.png',
                ],
            ],
            [
                'name' => 'Product Attribute',
                'path' => '/Modules/Page/resources/js/Widgets/ProductAttribute.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' =>  'getProductAttributeList',
                    'fields' => [
                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],

                    ],
                    'image' => '/assets/widgets/product_attribute.png',
                ],
            ],
            [
                'name' => 'Left Image',
                'path' => '/Modules/Page/resources/js/Widgets/LeftImage.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'fields' => [
                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Text',
                            'value' => 'text',
                            'type' => 'wyswyg',
                        ],
                        [
                            'label' => 'Content',
                            'value' => 'content',
                            'type' => 'wyswyg',
                        ],
                        [
                            'label' => 'Text Class',
                            'value' => 'text_class',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Image',
                            'value' => 'image',
                            'type' => 'image',
                        ],
                        [
                            'label' => 'Link Text',
                            'value' => 'link_text',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Link',
                            'value' => 'link',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Open in new window?',
                            'value' => 'new_tab',
                            'type' => 'checkbox',
                        ],
                        [
                            'label' => 'Region Type',
                            'value' => 'region_type',
                            'type' => 'single_select',
                            'options' => $region_types,
                        ],
                    ],
                    'image' => '/assets/widgets/left_image.png',
                ],
            ],
            [
                'name' => 'Right Image',
                'path' => '/Modules/Page/resources/js/Widgets/RightImage.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'fields' => [
                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Text',
                            'value' => 'text',
                            'type' => 'wyswyg',
                        ],
                        [
                            'label' => 'Content',
                            'value' => 'content',
                            'type' => 'wyswyg',
                        ],
                        [
                            'label' => 'Text Class',
                            'value' => 'text_class',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Image',
                            'value' => 'image',
                            'type' => 'image',
                        ],
                        [
                            'label' => 'Link Text',
                            'value' => 'link_text',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Link',
                            'value' => 'link',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Open in new window?',
                            'value' => 'new_tab',
                            'type' => 'checkbox',
                        ],
                        [
                            'label' => 'Region Type',
                            'value' => 'region_type',
                            'type' => 'single_select',
                            'options' => $region_types,
                        ],

                    ],
                    'image' => '/assets/widgets/right_image.png',
                ],
            ],
            [
                'name' => 'Concept',
                'path' => '/Modules/Page/resources/js/Widgets/Concept.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => 'getConceptList',
                    'fields' => [
                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Text',
                            'value' => 'text',
                            'type' => 'wyswyg',
                        ],
                        [
                            'label' => 'Region Type',
                            'value' => 'region_type',
                            'type' => 'single_select',
                            'options' => $region_types,
                        ],

                    ],
                    'image' => '/assets/widgets/concept.png',
                ],
            ],
            [
                'name' => 'Map In Page',
                'path' => '/Modules/Page/resources/js/Widgets/MapInPage.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'fields' => [

                        [
                            'label' => 'Title 1',
                            'value' => 'title_1',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Text 1',
                            'value' => 'text_1',
                            'type' => 'wyswyg',
                        ],

                        [
                            'label' => 'Title 2',
                            'value' => 'title_2',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Text 2',
                            'value' => 'text_2',
                            'type' => 'wyswyg',
                        ],


                        [
                            'label' => 'Image',
                            'value' => 'image',
                            'type' => 'image',
                        ],

                    ],
                    'image' => '/assets/widgets/map_in_page.png',
                ],
            ],
            [
                'name' => 'Category Product Active System',
                'path' => '/Modules/Page/resources/js/Widgets/CategoryProductActiveSystem.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'fields' => [
                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Text',
                            'value' => 'text',
                            'type' => 'wyswyg',
                        ],
                        [
                            'label' => 'Content',
                            'value' => 'content',
                            'type' => 'wyswyg',
                        ],
                        [
                            'label' => 'Region Type',
                            'value' => 'region_type',
                            'type' => 'single_select',
                            'options' => $region_types,
                        ],
                        [
                            'label' => 'Link',
                            'value' => 'link',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Link Text',
                            'value' => 'link_text',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Open in new window?',
                            'value' => 'new_window',
                            'type' => 'boolean',
                        ],

                        [
                            'label' => 'Title Right',
                            'value' => 'title_right',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Text Right',
                            'value' => 'text_right',
                            'type' => 'wyswyg',
                        ],
                        [
                            'label' => 'Content Right',
                            'value' => 'content_right',
                            'type' => 'wyswyg',
                        ],
                        [
                            'label' => 'Link Right',
                            'value' => 'link_right',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Link Text Right',
                            'value' => 'link_text_right',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Open in new window?',
                            'value' => 'new_window_right',
                            'type' => 'boolean',
                        ],

                        [
                            'label' => 'Link Classes',
                            'value' => 'link_class',
                            'type' => 'text',
                        ],
                    ],
                    'image' => '/assets/widgets/category_product_active_system.png',
                ],
            ],
            [
                'name' => 'Analyze',
                'path' => '/Modules/Page/resources/js/Widgets/Analyze.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'fields' => [
                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Years in Operation',
                            'value' => 'years_in_operation',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Starting Formulas',
                            'value' => 'starting_formulas',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Years of Lab Experience',
                            'value' => 'years_of_experience',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Countries',
                            'value' => 'countries',
                            'type' => 'text',
                        ],

                    ],
                    'image' => '/assets/widgets/analyze.png',
                ],
            ],
            [
                'name' => 'Post',
                'path' => '/Modules/Page/resources/js/Widgets/Post.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => 'getPosts',
                    'fields' => [
                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'label' => 'Number of posts to show',
                            'value' => 'posts_to_show',
                            'type' => 'number',
                        ],
                        [
                            'label' => 'Display category?',
                            'value' => 'display_category',
                            'type' => 'boolean',
                        ],
                    ],
                    'image' => '/assets/widgets/post.png',
                ],
            ],
            [
                'name' => 'Jobs',
                'path' => '/Modules/Page/resources/js/Widgets/Jobs.vue',
                'meta' => [
                    'class' => WidgetHelper::class,
                    'methods' => 'getJobs',
                    'fields' => [
                        [
                            'label' => 'Title',
                            'value' => 'title',
                            'type' => 'text',
                        ],
                    ],
                    'image' => '/assets/widgets/jobs.png',
                ],
            ],

        ];


        Widget::truncate();
        foreach ($widgets as $widget) {
            $newFields = [
                [
                    'label' => 'Visibility',
                    'value' => 'visibility',
                    'type' => 'single_select',
                    'options' => $visibility,
                ],
                [
                    'label' => 'Region Visibility',
                    'value' => 'region_visibility',
                    'type' => 'single_select',
                    'options' => $region_visibility,
                ],
                [
                    'label' => 'Toggle Visibility',
                    'value' => 'toggle_visibility',
                    'type' => 'multiple_toggle',
                    'options' => $toggle_visibility,
                ],
                [
                    'label' => 'Class',
                    'value' => 'class',
                    'type' => 'text',
                ],
            ];

            $fields = array_merge($newFields,$widget['meta']['fields']);
            Widget::updateOrCreate([
                'name' => $widget['name'],
                'path' => $widget['path'],
                'meta' => array_merge($widget['meta'], ['fields' => $fields]),
            ]);
        }
    }

}
