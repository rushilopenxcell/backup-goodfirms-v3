<?php

namespace App\Models;

use App\Support\ArrayUtility;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use MongoDB\Laravel\Eloquent\HybridRelations;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class Blog extends App
{
    protected array $generatedToc = [];
    use HybridRelations;

    /**
     * Get blog's listing meta description.
     * @return string
     */
    protected function getListingShortDescriptionAttribute(): string
    {
        if(!empty($this->meta_description)) {
            if (mb_strlen($this->meta_description, 'UTF-8') <= 160) {
                return $this->meta_description;
            }
            $truncatedText = mb_substr($this->meta_description, 0, 160, 'UTF-8');
            $lastSpacePos = mb_strrpos($truncatedText, ' ', 0, 'UTF-8');
            if ($lastSpacePos !== false) {
                return mb_substr($truncatedText, 0, $lastSpacePos, 'UTF-8')."...";
            }
            return $truncatedText;
        }
        return  '';
    }

    /**
     * Get blog's listing meta description single line.
     * @return string
     */
    protected function getListingShortLineDescriptionAttribute(): string
    {
        if(!empty($this->meta_description)) {
            if (mb_strlen($this->meta_description, 'UTF-8') <= 75) {
                return $this->meta_description;
            }
            $truncatedText = mb_substr($this->meta_description, 0, 75, 'UTF-8');
            $lastSpacePos = mb_strrpos($truncatedText, ' ', 0, 'UTF-8');
            if ($lastSpacePos !== false) {
                return mb_substr($truncatedText, 0, $lastSpacePos, 'UTF-8')."...";
            }
            return $truncatedText;
        }
        return  '';
    }

    /**
     * Get blog's listing description.
     * @return string
     */
    protected function getListingDescriptionAttribute(): string
    {
        if (!empty($this->intro)) {
            $description = strip_tags($this->intro);
        }
        elseif (!empty($this->description)) {
            $description = strip_tags($this->description);
        }
        else {
            $description = '';
        }

        if (strlen($description) > 160) {
            $description = substr($description, 0, 160);
        }

        return $description;
    }

    /**
     * Get blog's listing description.
     * @return string
     */
    protected function getHomeDescriptionAttribute(): string
    {
        if (!empty($this->intro)) {
            $description = strip_tags($this->intro);
        }
        elseif (!empty($this->description)) {
            $description = strip_tags($this->description);
        }
        else {
            $description = '';
        }

        if (strlen($description) > 285) {
            $description = substr($description, 0, 285);
        }

        return $description;
    }

    /**
     * Get blog's detail page description.
     * @return string
     */
    protected function getDetailDescriptionAttribute(): string
    {
        if (!empty($this->description)) {

            $dom = get_dom_document(clean_html($this->description,false));
            $images = $dom->getElementsByTagName('img');
            $xpath = new \DOMXPath($dom);

            foreach ($images as $image) {

                $src = $image->getAttribute('src');
//                $image->setAttribute('src', '');
//                $image->setAttribute('data-src', $src);
//                $image->setAttribute('class', 'lazy');
                $image->setAttribute('src', $src);
                $image->setAttribute('loading', 'lazy');

                if ($image->hasAttribute('style') && !empty($image->getAttribute('style'))) {

                    $pattern = '~([a-z-]+)\s*:\s*([^;$]+)~si';
                    if (preg_match_all($pattern, $image->getAttribute('style'), $match)) {

                        $style = Arr::whereNotNull(Arr::map($match[0], static function ($val) {

                            $splicedValue = Str::of(Str::lower($val))->explode(':');
                            if($splicedValue !== null && !empty(trim($splicedValue->last(), '"\' ')) && ($splicedValue->first() === 'height' || $splicedValue->first() === 'width')) {
                                return $splicedValue;
                            }

                            return null;
                        }));

                        foreach ($style as $properties) {
                            $image->setAttribute($properties->first(), $properties->last());
                        }
                    }
                }

                $image->removeAttribute('style');
            }

            // --- 2. NEW: PROCESS HEADINGS (H2 & H3) ---
            //$headings = $xpath->query('//h2 | //h3');
            $headings = $xpath->query('//h2 ');
            $this->generatedToc = [];
            $slugCounts = [];

            foreach ($headings as $heading) {
                $title = trim($heading->nodeValue);
                $id = Str::slug($title);

                // Handle duplicate headings
                if (isset($slugCounts[$id])) {
                    $slugCounts[$id]++;
                    $id = "{$id}-" . $slugCounts[$id];
                } else {
                    $slugCounts[$id] = 0;
                }

                // Set the ID in the HTML
                $heading->setAttribute('id', $id);

                // Save link to the TOC property
                $this->generatedToc[] =  [
                    'level' => $heading->tagName, // h2 or h3
                    'title' => $title,
                    'id'    => $id
                ];
            }

            return extract_dom_html($dom);
        }

        return '';
    }

    /**
     * Get blog's detail page description.
     * @return string
     */
    protected function getAmpDetailDescriptionAttribute(): string
    {
        if (!empty($this->description)) {

            $dom = get_dom_document(clean_html($this->description, true, false));
            $images = $dom->getElementsByTagName('img');
            $exceptImages = [];

            foreach ($images as $image) {

                $style = [];
                if (!$image->getAttribute('style')) {

                    $size = @getimagesize($image->getAttribute('src'));
                    if ($size) {
                        $image->setAttribute('width', $size[0]);
                        $image->setAttribute('height', $size[1]);
                        $width = (int)$size[0] . 'px';

                        if ((int)$size[0] < 651) {
                            $image->setAttribute('sizes', '(min-width: ' . $width . ') ' . $width . ', 100vw');
                        }
                    } else {
                        $exceptImages[] = $image;
                    }
                } else {

                    $pattern = '~([a-z-]+)\s*:\s*([^;$]+)~si';
                    if (preg_match_all($pattern, $image->getAttribute('style'), $match)) {
                        $style[] = array_combine(
                            array_map('strtolower', $match[1]),
                            array_map(static function ($val) {
                                return trim($val, '"\' ');
                            }, $match[2])
                        );
                    }

                    if (!$image->hasAttribute('alt')) {
                        $image->setAttribute('alt', 'abc');
                    }

                    $image->setAttribute('width', $style[0]['width']);
                    $image->setAttribute('height', $style[0]['height']);
                    $width = (int)$style[0]['width'] . 'px';
                    if ((int)$style[0]['width'] < 651) {
                        $image->setAttribute('sizes', '(min-width: ' . $width . ') ' . $width . ', 100vw');
                    }
                }
            }

            if(!empty($exceptImages)) {
                foreach ($exceptImages as $exceptImage) {
                    remove_dom_node($exceptImage);
                }
            }

            return extract_amp_dom_html($dom);
        }

        return '';
    }

    /**
     * Get blog's description count.
     * @return int
     */
    protected function getDescriptionCountAttribute(): int
    {
        if (!empty($this->description)) {
        $cleanText = strip_tags($this->description);
        return str_word_count($cleanText);
        }
        return 0;
    }
    /**
     * Get blog's description time.
     * @return int
     */
    protected function getDescriptionReadMinutesAttribute(): int
    {
        if (!empty($this->description)) {
            $wordCount = $this->getDescriptionCountAttribute();
            $minutes = ceil($wordCount / 200);
            return (int)max(1, $minutes);
        }
        return 0;
    }

    protected function getPictureAttribute(): string
    {
        if (!empty($this->image)) {
            $userAgent = request()?->header('User-Agent');
            $imageInfo = pathinfo($this->image);
            $isWebpSupport = true;

            if (false !== stripos($userAgent, 'Safari') || false !== stripos($userAgent, "Opera")) {
                $isWebpSupport = false;
            }

            if ($imageInfo['extension'] === 'webp') {
                if ($isWebpSupport) {
                    return $this->image;
                }

                return $imageInfo['filename'] . '.jpg';
            }

            return $this->image;
        }

        return '';
    }

    /**
     * Get blog's h2 list for table of content
     * @return array
     */
    protected function getTocAttribute(): array
    {
        // Force detail_description to be processed first
        if (empty($this->generatedToc)) {
            $this->detail_description;
        }

        return $this->generatedToc;
    }

    public function getTopic(): HasOne
    {
        return $this->hasOne(Topic::class, 'id', 'topic_id');
    }

    public function type(): HasOne
    {
        return $this->hasOne(BlogType::class, 'id', 'blog_type_id');
    }

    public function category(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'category_id');
    }

    public function softwareCategory(): HasOne
    {
        return $this->hasOne(SoftwareCategory::class, 'id', 'software_category_id');
    }

    public static function listing(array $conditions = [], array $except = [],bool $isPodCast = false): LengthAwarePaginator
    {
        $paginateNumber = 16;
        if($isPodCast === true) {
            $paginateNumber = 18;
        }
        return self::where($conditions)
            ->when($except, function ($query) use ($except) {
                $query->whereNotIn('id', $except);
            })
            ->with([
                'type' => function ($query) {
                    $query->select(['id', 'name', 'slug'])
                        ->where('is_active', 1);
                },
                'category' => function ($query) {
                    $query->select(['id', 'name', 'slug4'])
                        ->where([
                            'is_active' => 1
                        ]);
                },
                'softwareCategory' => function ($query) {
                    $query->select(['name', 'slug']);
                }
            ])
            ->orderBy('id', 'desc')
            ->paginate($paginateNumber);
    }

    public static function popularBlogs(bool $isResearch = false, $topicId = null): Collection|array
    {
        $popularBlog = self::where(['is_active' => 1, 'is_research' => (int)$isResearch, 'is_popular' => 1])
            ->when($topicId, function ($query) use ($topicId) {
                $query->where('blog_topic_id', $topicId);
            })
            ->with([
                'type' => function ($query) {
                    $query->select(['id', 'name', 'slug'])
                        ->where('is_active', 1);
                },
                'category' => function ($query) {
                    $query->select(['id', 'name', 'slug4'])
                        ->where([
                            'is_active' => 1
                        ]);
                },
                'softwareCategory' => function ($query) {
                    $query->select(['name', 'slug']);
                }
            ])
            ->orderBy('id', 'desc')
            ->take(4)
            ->get(['id', 'category_id', 'software_category_id', 'blog_topic_id', 'blog_type_id', 'title', 'description', 'image', 'banner', 'slug', 'viewed']);
        $popularBlogsIds = $popularBlog->pluck('id')->toArray();
        $remainingBlog = 4 - $popularBlog->count();

        if ($remainingBlog > 0) {

            $remainingPopularBlog = self::where(['is_active' => 1, 'is_research' => (int)$isResearch])
                ->whereNotIn('id', $popularBlogsIds)
                ->when($topicId, function ($query) use ($topicId) {
                    $query->where('blog_topic_id', $topicId);
                })
                ->with([
                    'type' => function ($query) {
                        $query->select(['id', 'name', 'slug'])
                            ->where('is_active', 1);
                    },
                    'category' => function ($query) {
                        $query->select(['id', 'name', 'slug4'])
                            ->where([
                                'is_active' => 1
                            ]);
                    },
                    'softwareCategory' => function ($query) {
                        $query->select(['name', 'slug']);
                    }
                ])
                ->orderBy('viewed', 'desc')
                ->take($remainingBlog)
                ->get(['id', 'category_id', 'software_category_id', 'blog_topic_id', 'blog_type_id', 'title', 'description', 'image', 'banner', 'slug', 'viewed']);

            return $popularBlog->merge($remainingPopularBlog);
        }

        return $popularBlog;
    }

    public static function similarBlog(Blog $blog): Collection|array
    {
        $blogs = self::where([
            'category_id' => $blog->category_id,
            'is_active' => 1,
            'is_research' => 0
        ])
            ->where('slug', '!=', $blog->slug)
            ->with([
                'type' => function ($query) {
                    $query->select(['id', 'name', 'slug'])
                        ->where('is_active', 1);
                },
                'category' => function ($query) {
                    $query->select(['id', 'name', 'slug4'])
                        ->where([
                            'is_active' => 1
                        ]);
                },
                'softwareCategory' => function ($query) {
                    $query->select(['name', 'slug']);
                }
            ])
            ->orderBy('publish_date', 'desc')
            ->take(4)
            ->get();

        $remainingBlog = 4 - $blogs->count();

        if ($remainingBlog > 0) {

            $remainingBlogs = self::where([
                'category_id' => 1,
                'is_active' => 1,
                'is_research' => 0
            ])
                ->where('slug', '!=', $blog->slug)
                ->with([
                    'type' => function ($query) {
                        $query->select(['id', 'name', 'slug'])
                            ->where('is_active', 1);
                    },
                    'category' => function ($query) {
                        $query->select(['id', 'name', 'slug4'])
                            ->where([
                                'is_active' => 1
                            ]);
                    },
                    'softwareCategory' => function ($query) {
                        $query->select(['name', 'slug']);
                    }
                ])
                ->orderBy('publish_date', 'desc')
                ->take($remainingBlog)
                ->get(['id', 'category_id', 'software_category_id', 'blog_type_id', 'title', 'description', 'image', 'slug','modified_blog','publish_date','meta_description']);

            return $blogs->merge($remainingBlogs);
        }

        return $blogs;
    }

    public static function similarSoftwareBlog(Blog $blog): Collection|array
    {
        $blogs = self::where([
            'software_category_id' => $blog->software_category_id,
            'is_active' => 1,
            'is_research' => 0
        ])
            ->where('slug', '!=', $blog->slug)
            ->with([
                'type' => function ($query) {
                    $query->select(['id', 'name', 'slug'])
                        ->where('is_active', 1);
                },
                'softwareCategory' => function ($query) {
                    $query->select(['name', 'slug']);
                }
            ])
            ->orderBy('publish_date', 'desc')
            ->take(4)
            ->get();

        $remainingBlog = 4 - $blogs->count();

        if ($remainingBlog > 0) {

            $similarBlogIds = ArrayUtility::extract($blogs, '{n}.id');
            $relatedCategories = SoftwareCategory::where('id', $blog->software_category_id)
                ->get(['related_categories'])
                ->first();

            if (!empty($relatedCategories->related_categories)) {

                $relatedCategories = SoftwareCategory::whereIn('slug', $relatedCategories->related_categories)->get(['id'])->toArray();
                $relatedCategoryIds = ArrayUtility::extract($relatedCategories, '{n}.id');
                $remainingBlogs = self::where([
                    'is_active' => 1,
                    'is_research' => 0
                ])
                    ->where('slug', '!=', $blog->slug)
                    ->whereNotIn('id', $similarBlogIds)
                    ->whereIn('software_category_id', $relatedCategoryIds)
                    ->with([
                        'type' => function ($query) {
                            $query->select(['id', 'name', 'slug'])
                                ->where('is_active', 1);
                        },
                        'softwareCategory' => function ($query) {
                            $query->select(['name', 'slug']);
                        }
                    ])
                    ->orderBy('publish_date', 'desc')
                    ->take($remainingBlog)
                    ->get(['id', 'software_category_id', 'blog_type_id', 'title', 'description', 'image', 'slug','modified_blog','publish_date','meta_description']);

                $similarBlogs = $blogs->merge($remainingBlogs);

                $remainingBlog = 4 - $similarBlogs->count();

                if ($remainingBlog > 0) {

                    $similarBlogIds = ArrayUtility::extract($similarBlogs, '{n}.id');
                    $similarRemainingBlogs = self::where([
                        'is_active' => 1,
                        'is_research' => 0
                    ])
                        ->where('slug', '!=', $blog->slug)
                        ->whereNotIn('id', $similarBlogIds)
                        ->where(function ($query) {
                            return $query->orWhere('category_id', '<', 0)
                                ->orWhere('category_id', null);
                        })
                        ->with([
                            'type' => function ($query) {
                                $query->select(['id', 'name', 'slug'])
                                    ->where('is_active', 1);
                            },
                            'softwareCategory' => function ($query) {
                                $query->select(['name', 'slug']);
                            }
                        ])
                        ->orderBy('publish_date', 'desc')
                        ->take($remainingBlog)
                        ->get(['id', 'software_category_id', 'blog_type_id', 'title', 'description', 'image', 'slug','modified_blog','publish_date','meta_description']);

                    return $similarBlogs->merge($similarRemainingBlogs);
                }

                return $similarBlogs;
            }

            $remainingBlogs = self::where([
                'is_active' => 1,
                'is_research' => 0
            ])
                ->where('slug', '!=', $blog->slug)
                ->whereNotIn('id', $similarBlogIds)
                ->where(function ($query) {
                    return $query->orWhere('category_id', '<', 0)
                        ->orWhere('category_id', null);
                })
                ->with([
                    'type' => function ($query) {
                        $query->select(['id', 'name', 'slug'])
                            ->where('is_active', 1);
                    },
                    'softwareCategory' => function ($query) {
                        $query->select(['name', 'slug']);
                    }
                ])
                ->orderBy('publish_date', 'desc')
                ->take($remainingBlog)
                ->get(['id', 'software_category_id', 'blog_type_id', 'title', 'description', 'image', 'slug','modified_blog','publish_date','meta_description']);

            return $blogs->merge($remainingBlogs);
        }

        return $blogs;
    }

    public static function latestBlogs(bool $isResearch = false):Collection|array
    {
        return self::where(['is_active' => 1, 'is_research' => (int)$isResearch])
            ->with([
                'category' => function ($query) {
                    $query->select(['id', 'name'])
                        ->where([
                            'is_active' => 1
                        ]);
                },
                'softwareCategory' => function ($query) {
                    $query->select(['name']);
                }
            ])
            ->orderBy('id', 'desc')
            ->take(3)
            ->get(['id', 'category_id', 'software_category_id', 'title', 'image', 'banner', 'slug','description','meta_description','modified_blog','publish_date']);
    }

    public static function listInsights($id):Collection|array
    {
        return self::where(['is_active' => 1, 'is_research' =>0,'category_id'=>0])
            ->with([
                'softwareCategory' => function ($query) {
                    $query->select(['name','slug']);
                }
            ])
            ->orderByRaw('FIELD(software_category_id,"'.$id.'") DESC,id desc')
            ->take(3)
            ->get(['id', 'category_id', 'software_category_id', 'title', 'image', 'banner', 'slug','description','meta_description']);
    }
    public static function listServiceInsights($id):Collection|array
    {
        return self::where(['is_active' => 1, 'is_research' =>0])
            ->with([
                'category' => function ($query) {
                    $query->select(['id', 'name'])
                        ->where([
                            'is_active' => 1
                        ]);
                }
            ])
            ->where('category_id', '>', 0)
            ->orderByRaw('FIELD(category_id,"'.$id.'") DESC,id desc')
            ->take(3)
            ->get(['id', 'category_id', 'software_category_id', 'title', 'image', 'banner', 'slug','description','meta_description','modified_blog']);
    }
    public static function latestPodcast():Collection|array
    {
        return self::where(['is_active' => 1, 'is_research' => 0,'blog_type_id' => 4])
            ->with([
                'category' => function ($query) {
                    $query->select(['id', 'name', 'slug4'])
                        ->where([
                            'is_active' => 1
                        ]);
                },
                'softwareCategory' => function ($query) {
                    $query->select(['name', 'slug']);
                }
            ])
            ->orderBy('id', 'desc')
            ->take(3)
            ->get(['id', 'category_id', 'software_category_id', 'title', 'image', 'banner', 'slug']);
    }
}
