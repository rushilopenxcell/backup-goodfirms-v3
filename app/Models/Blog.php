<?php

namespace App\Models;

use DOMDocument;
use App\Support\ArrayUtility;
use Illuminate\Database\Eloquent\Collection;
use Jenssegers\Mongodb\Eloquent\HybridRelations;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class Blog extends App
{
    use HybridRelations;

    /**
     * Get blog's listing description.
     * @return string
     */
    protected function getListingDescriptionAttribute(): string
    {
        if (isset($this->intro) && !empty($this->intro))
            $description = strip_tags($this->intro);
        elseif (isset($this->description) && !empty($this->description))
            $description = strip_tags($this->description);
        else
            $description = '';

        if (strlen($description) > 160)
            $description = substr($description, 0, 160);

        return $description;
    }

    /**
     * Get blog's detail page description.
     * @return string
     */
    protected function getDetailDescriptionAttribute(): string
    {
        if (isset($this->description) && !empty($this->description)) {

            $html = preg_replace('/(<[^>]+)/i', '$1', $this->description);
            $html = preg_replace("/<p[^>]*>(?:\s|&nbsp;)*<\/p>/", '', $html);
            $html = preg_replace("/<quillbot-extension-portal[^>]*>(?:\s|&nbsp;)*<\/quillbot-extension-portal>/", '', $html);

            $dom = new DOMDocument();
            $dom->loadHTML($html);
            $dom->preserveWhiteSpace = false;
            $images = $dom->getElementsByTagName('img');

            foreach ($images as $image) {

                $src = $image->getAttribute('src');
                $image->setAttribute('src', 'https://www.goodfirms.co/img/Loader.gif');
                $image->setAttribute('data-src', $src);
                $image->setAttribute('class', 'lazy');
            }

            return extract_dom_html($dom);
        } else
            return '';
    }

    /**
     * Get blog's detail page description.
     * @return string
     */
    protected function getAmpDetailDescriptionAttribute(): string
    {
        if (isset($this->description) && !empty($this->description)) {

            $html = preg_replace('/(<[^>]+)/i', '$1', $this->description);
            $html = preg_replace("/<p[^>]*>(?:\s|&nbsp;)*<\/p>/", '', $html);
            $html = preg_replace("/<quillbot-extension-portal[^>]*>(?:\s|&nbsp;)*<\/quillbot-extension-portal>/", '', $html);

            $dom = new DOMDocument();
            $dom->loadHTML($html);
            $dom->preserveWhiteSpace = false;
            $images = $dom->getElementsByTagName('img');

            foreach ($images as $image) {
                $style = [];
                if (!$image->getAttribute('style')) {

                    $size = getimagesize($image->getAttribute('src'));
                    $image->setAttribute('width', $size[0]);
                    $image->setAttribute('height', $size[1]);
                    $width = intval($size[0]) . 'px';

                    if (intval($size[0]) < 651)
                        $image->setAttribute('sizes', '(min-width: ' . $width . ') ' . $width . ', 100vw');
                } else {

                    $pattern = '~([a-z-]+)\s*:\s*([^;$]+)~si';
                    if (preg_match_all($pattern, $image->getAttribute('style'), $match)) {
                        $style[] = array_combine(
                            array_map('strtolower', $match[1]),
                            array_map(function ($val) {
                                return trim($val, '"\' ');
                            }, $match[2])
                        );
                    }

                    $image->setAttribute('alt', 'abc');
                    $image->setAttribute('width', $style[0]['width']);
                    $image->setAttribute('height', $style[0]['height']);
                    $width = intval($style[0]['width']) . 'px';
                    if (intval($style[0]['width']) < 651)
                        $image->setAttribute('sizes', '(min-width: ' . $width . ') ' . $width . ', 100vw');
                }
            }

            $html = extract_dom_html($dom);
            $html = preg_replace('/(<[^>]+) style=".*?"/i', '$1', $html);
            $html = str_ireplace(
                ['<img', '<video', '/video>', '<audio', '/audio>', '<iframe', '/iframe>'],
                ['<amp-img', '<amp-video', '/amp-video>', '<amp-audio', '/amp-audio>', '<amp-iframe', '/amp-iframe>'],
                $html
            );

            $html = preg_replace('/<amp-img(.*?)>/', '<amp-img$1 layout="responsive"></amp-img>', $html);
            $html = preg_replace('/<amp-iframe(.*?)>/', '<amp-iframe$1  sandbox="allow-scripts allow-same-origin" layout="responsive"></amp-iframe>', $html);
            $html = preg_replace('/align=\\"[^\\"]*\\"/', '', $html);

            return strip_tags($html, '<h1><h2><h3><h4><h5><h6><a><p><ul><ol><li><blockquote><q><cite><ins><del><strong><em><code><pre><svg><table><thead><tbody><tfoot><th><tr><td><dl><dt><dd><article><section><header><footer><aside><figure><time><abbr><div><span><hr><small><br><amp-img><amp-iframe><amp-audio><amp-video><amp-ad><amp-anim><amp-carousel><amp-fit-rext><amp-image-lightbox><amp-instagram><amp-lightbox><amp-twitter><amp-youtube>');
        } else
            return '';
    }

    protected function getPictureAttribute(): string
    {
        if (isset($this->image) && !empty($this->image)) {
            $userAgent = request()->header('User-Agent');
            $imageInfo = pathinfo($this->image);
            $isWebpSupport = true;

            if (stripos($userAgent, 'Chrome') !== false)
                $isWebpSupport = true;
            elseif (stripos($userAgent, 'Safari') !== false)
                $isWebpSupport = false;

            if (preg_match('/Opera/i', $userAgent))
                $isWebpSupport = false;

            if ($imageInfo['extension'] == 'webp') {
                if ($isWebpSupport)
                    return $this->image;
                else
                    return $imageInfo['filename'] . '.jpg';
            } else
                return $this->image;
        } else
            return '';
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
        return $this->hasOne(SoftwareCategory::class, '_id', 'software_category_id');
    }

    public static function listing(array $conditions = [], array $except = []): LengthAwarePaginator
    {
        return Blog::where($conditions)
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
            ->paginate(12);
    }

    public static function popularBlogs(bool $isResearch = false, $topicId = null): Collection|array
    {
        $popularBlog = Blog::where(['is_active' => 1, 'is_research' => (int)$isResearch, 'is_popular' => 1])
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

            $remainingPopularBlog = Blog::where(['is_active' => 1, 'is_research' => (int)$isResearch])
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
        } else
            return $popularBlog;
    }

    public static function similarBlog(Blog $blog): Collection|array
    {
        $blogs = Blog::where([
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
            ->take(3)
            ->get(['id', 'category_id', 'software_category_id', 'blog_type_id', 'title', 'description', 'image', 'slug']);

        $remainingBlog = 3 - $blogs->count();

        if ($remainingBlog > 0) {

            $remainingBlogs = Blog::where([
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
                ->get(['id', 'category_id', 'software_category_id', 'blog_type_id', 'title', 'description', 'image', 'slug']);

            return $blogs->merge($remainingBlogs);
        } else
            return $blogs;
    }

    public static function similarSoftwareBlog(Blog $blog): Collection|array
    {
        $blogs = Blog::where([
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
            ->take(3)
            ->get(['id', 'software_category_id', 'blog_type_id', 'title', 'description', 'image', 'slug']);

        $remainingBlog = 3 - $blogs->count();

        if ($remainingBlog > 0) {

            $similarBlogIds = ArrayUtility::extract($blogs, '{n}.id');
            $relatedCategories = SoftwareCategory::where('_id', $blog->software_category_id)
                ->get(['related_categories'])
                ->first();

            if (isset($relatedCategories->related_categories) && !empty($relatedCategories->related_categories)) {

                $relatedCategories = SoftwareCategory::whereIn('slug', $relatedCategories->related_categories)->get(['_id'])->toArray();
                $relatedCategoryIds = ArrayUtility::extract($relatedCategories, '{n}._id');

                $remainingBlogs = Blog::where([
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
                    ->get(['id', 'software_category_id', 'blog_type_id', 'title', 'description', 'image', 'slug']);

                $similarBlogs = $blogs->merge($remainingBlogs);

                $remainingBlog = 3 - $similarBlogs->count();

                if ($remainingBlog > 0) {

                    $similarBlogIds = ArrayUtility::extract($similarBlogs, '{n}.id');
                    $similarRemainingBlogs = Blog::where([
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
                        ->get(['id', 'software_category_id', 'blog_type_id', 'title', 'description', 'image', 'slug']);

                    return $similarBlogs->merge($similarRemainingBlogs);
                } else
                    return $similarBlogs;
            } else {

                $remainingBlogs = Blog::where([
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
                    ->get(['id', 'software_category_id', 'blog_type_id', 'title', 'description', 'image', 'slug']);

                return $blogs->merge($remainingBlogs);
            }
        } else
            return $blogs;
    }
}
