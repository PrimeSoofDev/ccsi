<?php

namespace App\Controllers\PageControllers;

use App\Core\BaseController;
use App\Models\Blog;

class StoriesController extends BaseController
{
    /**
     * Show stories & updates archive
     */
    public function index($request, $params)
    {
        // Fetch all published stories, ordered by published date
        $allStories = Blog::where('status', '=', 'published')
            ->orderBy('published_at', 'DESC')
            ->get();

        // Convert models to arrays for the view
        $stories = array_map(function($story) {
            return [
                'title' => $story->title,
                'excerpt' => $story->excerpt,
                'image' => $story->featured_image_url,
                'category' => $story->category ?? 'Success Stories', // Default category if not set
                'date' => date('M j, Y', strtotime($story->published_at)),
                'slug' => $story->slug
            ];
        }, $allStories);

        // Separate featured story (latest) and the rest
        $featuredStory = !empty($stories) ? array_shift($stories) : null;

        return $this->view('pages.stories', [
            'title' => 'Our Stories | CCSI',
            'categories' => ['All', 'Success Stories', 'Updates', 'Events', 'Advocacy'],
            'featured_story' => $featuredStory,
            'stories' => $stories,
            'gallery' => [
                'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c',
                'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9',
                'https://images.unsplash.com/photo-1509062522246-3755977927d7',
                'https://images.unsplash.com/photo-1529156069898-49953e39b3ac',
                'https://images.unsplash.com/photo-1511632765486-a01980e01a18',
                'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846'
            ]
        ]);
    }

    /**
     * Show single story
     */
    public function show($request, $params)
    {
        $story = Blog::where('slug', '=', $params['slug'])->first();

        if (!$story) {
            // Handle not found
            return $this->view('errors.404', ['title' => 'Story Not Found']);
        }

        // Fetch 2 other stories for the "More Stories" section
        $moreStories = Blog::where('status', '=', 'published')
            ->where('id', '!=', $story->id)
            ->limit(2)
            ->get();

        return $this->view('pages.story-detail', [
            'story' => $story,
            'more_stories' => $moreStories,
            'title' => $story->title . ' | CCSI'
        ]);
    }
}
