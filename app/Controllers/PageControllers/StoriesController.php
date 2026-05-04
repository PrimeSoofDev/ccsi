<?php

namespace App\Controllers\PageControllers;

use App\Core\BaseController;

class StoriesController extends BaseController
{
    /**
     * Show stories & updates archive
     */
    public function index($request, $params)
    {
        return $this->view('pages.stories', [
            'title' => 'Our Stories | CCSI',
            'categories' => ['All', 'Success Stories', 'Updates', 'Events', 'Advocacy'],
            'featured_story' => [
                'title' => 'A New Beginning for Amara',
                'excerpt' => 'How community support transformed the life of a 7-year-old girl in Port Harcourt through education and healthcare.',
                'image' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1200&q=80',
                'category' => 'Success Stories',
                'date' => 'May 1, 2026',
                'slug' => 'amara-new-beginning'
            ],
            'stories' => [
                [
                    'title' => 'Back to School: Rivers State Initiative',
                    'excerpt' => 'Our latest education drive has successfully enrolled 50 children back into public schools...',
                    'image' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=800&q=80',
                    'category' => 'Updates',
                    'date' => 'April 25, 2026',
                    'slug' => 'back-to-school-rivers'
                ],
                [
                    'title' => 'Building Resilience: Tunde\'s Journey',
                    'excerpt' => 'Tunde came to us with nothing but hope. Today, he is the top of his class and a champion for child rights...',
                    'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=80',
                    'category' => 'Success Stories',
                    'date' => 'April 18, 2026',
                    'slug' => 'tunde-journey'
                ],
                [
                    'title' => 'Community Workshop Highlights',
                    'excerpt' => 'Highlights from our recent workshop on child protection laws in Port Harcourt...',
                    'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=800&q=80',
                    'category' => 'Events',
                    'date' => 'April 10, 2026',
                    'slug' => 'community-workshop'
                ]
            ],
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
        return $this->view('pages.story-detail', [
            'slug' => $params['slug']
        ]);
    }
}
