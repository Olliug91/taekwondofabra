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
            ->assertSee('Selecciona tu clase y el grado del que te examinas')
            ->assertDontSee('cinturón actual para ver los requisitos');
    }

    public function test_exam_viewer_selector_asks_for_target_grade_and_loads_syllabus(): void
    {
        Livewire::test(ExamViewer::class)
            ->assertSee('1. Selecciona tu Clase')
            ->assertSee('Infantil (17:30)')
            ->assertSee('Precadete y Cadete — con medios cinturones')
            ->assertSee('Junior y Senior — cinturones enteros')
            ->assertDontSee('Iniciación (3-7 años)')
            ->assertSee('Selecciona tu clase y el grado del que te examinas para ver el temario.')
            ->set('ageGroup', 'iniciacion')
            ->assertSee('2. ¿De qué grado te examinas?')
            ->assertSee('Blanco-Amarillo')
            ->assertDontSee('-- Elige tu cinturón actual --')
            ->call('selectBelt', 'Blanco-Amarillo')
            ->assertSee('Examen: Blanco-Amarillo')
            ->assertSee('Clase: Infantil (17:30)')
            ->assertSee('Patadas en Pao')
            ->assertDontSee('Patadas en Pao (3 repeticiones por guardia)')
            ->assertDontSee('Ver paso a paso');
    }

    public function test_exam_viewer_highlights_new_items_filters_only_new_and_links_poomsae_steps(): void
    {
        Livewire::test(ExamViewer::class)
            ->set('ageGroup', 'cadete')
            ->call('selectBelt', 'Naranja')
            ->assertSee('Examen: Naranja')
            ->assertSee('Principal de este examen')
            ->assertSee('3º Poomsae')
            ->assertSee('Poomsaes anteriores · repaso acumulativo (2)')
            ->assertSee('1º Poomsae, 2º Poomsae')
            ->assertSee('Ver paso a paso')
            ->assertSee(route('poomsae.show', ['id' => 3]), false)
            ->assertSee('Are maki')
            ->assertSee('Jansonnal momtong bakat maki')
            ->set('onlyNew', true)
            ->assertSee('Mostrando solo novedades respecto a Amarillo-Naranja')
            ->assertSee('Jansonnal momtong bakat maki')
            ->assertDontSee('Are maki')
            ->assertDontSee('Poomsaes anteriores · repaso acumulativo');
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
            'anteriores',
        ];

        foreach ($forbiddenTypos as $typo) {
            $this->assertStringNotContainsStringIgnoringCase($typo, $raw, "Typo '{$typo}' found in exam_syllabus.json");
        }

        $translatedFields = ['stances', 'defenses', 'attacks', 'kicks'];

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

                        if (in_array($field, $translatedFields, true) && $trimmed !== '' && $trimmed !== '-') {
                            $parts = explode(':', $trimmed, 2);
                            $this->assertNotEmpty(
                                trim($parts[1] ?? ''),
                                "Missing Spanish translation in {$ageGroup} -> {$exam['belt']} -> {$field}: {$trimmed}"
                            );
                        }
                    }
                }
            }
        }
    }

    public function test_pdf_view_renders_qr_codes_for_kichos_and_all_previous_poomsaes(): void
    {
        $syllabus = json_decode(file_get_contents(resource_path('data/exam_syllabus.json')), true);

        $iniciacionAmarillo = collect($syllabus['iniciacion'])->firstWhere('belt', 'Amarillo');
        $htmlKicho = view('pdf.exam', [
            'currentExam' => $iniciacionAmarillo,
            'ageGroup' => 'iniciacion',
        ])->render();

        $this->assertStringContainsString(urlencode('https://youtu.be/nTkV6czDYBU'), $htmlKicho);
        $this->assertStringContainsString(urlencode('https://youtu.be/VOxJzFbPKGE'), $htmlKicho);
        $this->assertStringNotContainsString('(Básico)', $htmlKicho);

        $cadeteRojo = collect($syllabus['cadete'])->firstWhere('belt', 'Rojo');
        $htmlRojo = view('pdf.exam', [
            'currentExam' => $cadeteRojo,
            'ageGroup' => 'cadete',
        ])->render();

        for ($i = 1; $i <= 8; $i++) {
            $this->assertStringContainsString($i.'º Poomsae', $htmlRojo);
            $this->assertStringContainsString(urlencode(url('/'.$i.'poomsae')), $htmlRojo);
        }
        $this->assertStringNotContainsString('(Básico)', $htmlRojo);
    }
}
