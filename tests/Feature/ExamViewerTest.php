<?php

namespace Tests\Feature;

use App\Livewire\ExamViewer;
use Livewire\Livewire;
use Tests\TestCase;

class ExamViewerTest extends TestCase
{
    public function test_home_page_asks_for_target_exam_grade_instead_of_current_belt(): void
    {
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('el grado del que te examinas')
            ->assertDontSee('cinturón actual para ver los requisitos');
    }

    public function test_exam_viewer_selector_asks_for_target_grade_and_loads_syllabus(): void
    {
        Livewire::test(ExamViewer::class)
            ->assertSee('Selecciona tu grupo de edad y el grado del que te examinas para ver el temario.')
            ->set('ageGroup', 'iniciacion')
            ->assertSee('2. ¿De qué grado te examinas?')
            ->assertSee('-- Elige el grado del que te examinas --')
            ->assertDontSee('-- Elige tu cinturón actual --')
            ->set('selectedBelt', 'Blanco-Amarillo')
            ->assertSee('Examen: Blanco-Amarillo');
    }
}
