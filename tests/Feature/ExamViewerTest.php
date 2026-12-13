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

    public function test_exam_syllabus_json_is_valid_and_clean(): void
    {
        $raw = file_get_contents(resource_path('data/exam_syllabus.json'));
        $data = json_decode($raw, true);

        $this->assertIsArray($data);
        $this->assertArrayHasKey('iniciacion', $data);
        $this->assertArrayHasKey('cadete', $data);
        $this->assertArrayHasKey('junior_adulto', $data);

        $forbiddenTypos = [
            'bajar maki',
            'mondollyo top',
            'apie cambiado',
            'Pibote',
            'contrataque',
            'contrataquen',
            'detro',
            'neryop',
        ];

        foreach ($forbiddenTypos as $typo) {
            $this->assertStringNotContainsStringIgnoringCase($typo, $raw, "Typo '{$typo}' found in exam_syllabus.json");
        }

        foreach ($data as $ageGroup => $exams) {
            foreach ($exams as $exam) {
                foreach ($exam as $field => $value) {
                    if ($field === 'belt') {
                        continue;
                    }
                    foreach (explode("\n", (string) $value) as $line) {
                        $trimmed = trim($line);
                        $this->assertFalse(
                            str_starts_with($trimmed, '.'),
                            "Stray leading period in {$ageGroup} -> {$exam['belt']} -> {$field}: {$trimmed}"
                        );
                    }
                }
            }
        }
    }
}
