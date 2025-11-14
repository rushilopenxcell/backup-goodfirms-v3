<?php

namespace App\Http\Controllers;

use App\Models\Software;
use App\Models\SoftwareReview;
use App\Support\ArrayUtility;
use App\Models\SoftwareCategory;
use Illuminate\Http\JsonResponse;
use App\Models\PopularComparison;
use Illuminate\Routing\Redirector;
use App\Models\SoftwareCoreFeature;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Foundation\Application;
use MongoDB\BSON\ObjectId;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class SoftwareCompareController extends Controller
{
    protected static function validateRequest(string $categorySlug = '', string $slug = ''): array|Redirector|RedirectResponse|Application
    {
        if (!str_contains($slug, "-vs-"))
            return redirect(route('software.listing', $categorySlug));

        $slugs = explode('-vs-', $slug);

        //in cases such as "something-vs-something-vs-something-vs-something"
        if (count($slugs) > 3)
            return redirect(route('software.compare', ['categorySlug' => $categorySlug, 'slug' => implode("-vs-", array_slice($slugs, 0, 3))]));
        //in cases such as "something-vs-"
        if (count($slugs) < 2)
            return redirect(route('software.listing', $categorySlug));

        foreach ($slugs as $key => $slug) {
            //in cases such as "something-vs-s"
            if (strlen($slug) < 2) {

                unset($slugs[$key]);
                return redirect(route('software.compare', ['categorySlug' => $categorySlug, 'slug' => implode("-vs-", $slugs)]));
            }
        }

        $sortedSlugs = $slugsValues = array_values($slugs);
        sort($sortedSlugs);

        if (!($sortedSlugs === $slugsValues))
            return redirect(route('software.compare',
                ['categorySlug' => $categorySlug, 'slug' => implode('-vs-', array_slice($sortedSlugs, 0, 3))]));

        return $sortedSlugs;
    }

    public function index($categorySlug, $slug): View|Factory|Redirector|RedirectResponse|Application
    {
        $sortedSlugs = $this::validateRequest($categorySlug, $slug);

        if ($sortedSlugs instanceof RedirectResponse)
            return $sortedSlugs;

        $softwares = Software::whereIn('slug', $sortedSlugs)
            ->where('categories.type', $categorySlug)
            ->where('is_active', true)
            ->orderBy('slug')
            ->get();

        if ($softwares === null || count($softwares) <= 1)
            return redirect(route('software.listing', $categorySlug));

        $softwareSlugs = ArrayUtility::extract($softwares, '{n}.slug');

        if (count($softwareSlugs) !== count($sortedSlugs))
            return redirect(route('software.compare',
                ['categorySlug' => $categorySlug, 'slug' => implode('-vs-', array_slice($softwareSlugs, 0, 3))]));


        $softwareIds = ArrayUtility::extract($softwares, '{n}.id');

        // Convert string IDs to ObjectId instances if they are not already
        $objectIds = array_map(static function($sid) {
            return new ObjectId($sid);
        }, $softwareIds);

// Now, use the whereIn method in your Laravel query
        $reviews = SoftwareReview::whereIn('software_id', $objectIds)
            ->where('is_active', 1)
            ->orderBy('created', 'desc')
            ->get(['overall','ease_of_use','features_functionality','customer_support','software_id','frequent_use','software_pricing','created']);
        $groupedReviews = [];

        if($reviews->count() > 0) {
            $groupedReviews = $reviews->groupBy(function ($item, $key) {
                return (string)$item->software_id;
            });
        }
        $softwares = Software::getIntegrateSoftware($softwares);
        $coreFeatures = SoftwareCoreFeature::where('name', '!=', 'Users')->get();
        $softwareCategory = SoftwareCategory::where('slug', $categorySlug)->first();
        $recommendedSoftwares = self::getRecommendedSoftwares($categorySlug, $softwareSlugs);
        $matchPopularComparison = self::isPopularComparisons($softwareCategory->id, ArrayUtility::extract($softwares, '{n}.id'));
        $isPopularComparisons = (bool) $matchPopularComparison->count();
        $popularComparisons = self::getPopularComparisons($softwareCategory->id, ArrayUtility::extract($softwares, '{n}.id'));

        $metaTitle = implode( ' vs ', array_slice( ArrayUtility::extract( $softwares, '{n}.name' ), 0, 3 ) ) . ' - Comparison';
        $metaDescription = 'Compare ' . $metaTitle . ' software. Read more details about software with features, pricing and user reviews.';
        $metaTitle .= ' | ' . config('name', 'Goodfirms');

        return view('software-compare.index', compact('softwares', 'softwareCategory','coreFeatures', 'recommendedSoftwares', 'isPopularComparisons', 'popularComparisons', 'metaTitle', 'metaDescription','matchPopularComparison','groupedReviews'));
    }

    public function search($categorySlug = '', $slug = ''): JsonResponse
    {
        $response = [];
        if (empty($slug) || empty($categorySlug))
            return response()->json(['result' => []]);
        else {

            $softwares = Software::where('categories.type', $categorySlug)
                ->where('name', 'LIKE', $slug . '%')
                ->where('is_active', true)
                ->orderByDesc('name');

            try {
                if (!empty(request()->get('exceptSoftware'))) {

                    $exceptSlugs = explode(",", request()->get('exceptSoftware'));
                    $softwares->whereNotIn('slug', $exceptSlugs);
                }
            } catch (NotFoundExceptionInterface | ContainerExceptionInterface) {
            }

            $response = array_merge($response, $softwares->get(['name', 'slug', 'logo', 'average', 'total_reviews'])->toArray());

            foreach ($response as $index => $software) {

                try {
                    if (!empty(request()->get('exceptSoftware'))) {
                        $slugs = explode(",", request()->get('exceptSoftware'));
                        $slugs[] = $software['slug'];
                        $response[$index] = array_merge($response[$index], ['url' => url('/compare/' . $categorySlug . '/' . implode('-vs-', $slugs))]);
                    }
                } catch (NotFoundExceptionInterface | ContainerExceptionInterface) {
                }

                if (isset($software['logo']) && ($software['logo'] != 'software.png' || $software['logo'] != ''))
                    $response[$index] = array_merge($response[$index], ['image' => $software['logo']]);
                else
                    $response[$index] = array_merge($response[$index], ['image' => asset_url('software/software.png', true)]);
            }

            return response()->json(['results' => $response]);
        }
    }

    protected static function getRecommendedSoftwares($categorySlug, $softwareSlugs): Collection|array
    {
        $recommendedSoftwares = Software::where('categories.type', $categorySlug)
            ->where([
                ['is_active', true]
            ])
            ->whereNotIn('slug', $softwareSlugs)
            ->orderByDesc('is_recommended')
            ->limit(10)
            ->get(['name', 'slug', 'logo', 'average', 'total_reviews','is_recommended']);

        foreach ($recommendedSoftwares as $index => $recommendedSoftware) :

            $modifySlugList = $softwareSlugs;
            array_push($modifySlugList, $recommendedSoftware['slug']);
            sort($modifySlugList);
            $recommendedSoftwares[$index]['url'] = route('software.compare',
                ['categorySlug' => $categorySlug, 'slug' => implode('-vs-', array_slice($modifySlugList, 0, 3))]);

        endforeach;

        return $recommendedSoftwares;
    }

    protected static function getPopularComparisons($categoryId = null, $softwareIds = []): Collection
    {
        if( !empty( $softwareIds ) )
            $conditions = [
                [
                    '$match' => [
                        '$and' => [
                            [
                                'category' => ( string ) $categoryId
                            ],
                            [
                                '$and' => [
                                    [
                                        'software' => [
                                            '$ne' => $softwareIds
                                        ]
                                    ],
                                    [
                                        'software' => [
                                            '$ne' => array_reverse( $softwareIds )
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ];
        else
            $conditions = [
                [
                    '$match' => [
                        'category' => ( string ) $categoryId
                    ]
                ]
            ];

        $pipeline = [
            [
                '$addFields' => [
                    'software' => [
                        '$map' => [
                            'input' => '$software',
                            'in' => [
                                '$toObjectId' => '$$this'
                            ]
                        ]
                    ],
                    'category' => [
                        '$toObjectId' => '$category'
                    ]
                ]
            ],
            [
                '$lookup' => [
                    'from' => 'softwares',
                    'let' => [
                        'software' => '$software'
                    ],
                    'pipeline' => [
                        [
                            '$match' => [
                                '$expr' => [
                                    '$in' => [ '$_id', '$$software' ]
                                ]
                            ]
                        ],
                        [
                            '$project' => [
                                'name' => 1,
                                'slug' => 1,
                                'logo' => 1,
                                'average' => 1,
                                'total_reviews' => 1
                            ]
                        ],
                        [
                            '$sort' => [
                                'slug' => 1
                            ]
                        ]
                    ],
                    'as' => 'software'
                ]
            ],
            [
                '$lookup' => [
                    'from' => 'software-category',
                    'let' => [
                        'category' => '$category'
                    ],
                    'pipeline' => [
                        [
                            '$match' => [
                                '$expr' => [
                                    '$eq' => [ '$_id', '$$category' ]
                                ]
                            ]
                        ],
                        [
                            '$project' => [
                                'slug' => 1
                            ]
                        ]
                    ],
                    'as' => 'category'
                ]
            ],
            [
                '$match' => [
                    'software.0' => [
                        '$exists' => true
                    ]
                ]
            ],
            [
                '$sample' => [
                    'size' => 6
                ]
            ]
        ];

        $pipeline = array_merge( $conditions, $pipeline );
        return PopularComparison::raw(function ($collection) use ($pipeline) {
            return $collection->aggregate($pipeline);
        });
    }

    protected static function isPopularComparisons($categoryId = null, $softwareIds = []): Collection
    {
        $softwareIds = array_map( function( $softwareId ) {
            return ( string ) $softwareId;
        }, $softwareIds );


        $matchPopularComparisons = PopularComparison::raw(function ($collection) use ($categoryId, $softwareIds) {
            return $collection->aggregate([
                [
                    '$match' => [
                        '$and' => [
                            ['category' => ( string ) $categoryId],
                            [
                                '$or' => [
                                    ['software' => $softwareIds],
                                    ['software' => array_reverse( $softwareIds )]
                                ]
                            ]
                        ]
                    ]
                ]
            ]);
        });
        return $matchPopularComparisons;
        //return (bool) $total->count();
    }
}
