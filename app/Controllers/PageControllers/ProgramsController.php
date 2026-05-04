<?php

namespace App\Controllers\PageControllers;

use App\Core\BaseController;
use App\Models\Program;

class ProgramsController extends BaseController
{
    /**
     * Show all programs from database
     */
    public function index($request, $params)
    {
        $programs = Program::query()
            ->where('status', 'active')
            ->get();

        return $this->view('pages.programs', [
            'title' => 'Our Programs | CCSI',
            'programs' => $programs
        ]);
    }

    /**
     * Show single program details
     */
    public function show($request, $params)
    {
        $slug = $params['slug'];
        $program = Program::query()->where('slug', $slug)->first();

        if (!$program) {
            return $this->redirect('programs');
        }

        return $this->view('pages.program-detail', [
            'title' => $program->name . ' | CCSI',
            'program' => $program
        ]);
    }
}
