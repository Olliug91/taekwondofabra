<?php

namespace App\Livewire;

use Livewire\Component;

class ExamViewer extends Component
{
    public $ageGroup = '';

    public $selectedBelt = '';

    public $syllabusData = [];

    public $availableBelts = [];

    public $currentExam = null;

    public bool $onlyNew = false;

    public function mount()
    {
        $jsonPath = resource_path('data/exam_syllabus.json');

        if (file_exists($jsonPath)) {
            $this->syllabusData = json_decode(file_get_contents($jsonPath), true);
        }
    }

    public function updatedAgeGroup($value)
    {
        $this->selectedBelt = '';
        $this->currentExam = null;
        $this->onlyNew = false;

        if ($value && isset($this->syllabusData[$value])) {
            $this->availableBelts = collect($this->syllabusData[$value])->pluck('belt')->toArray();
        } else {
            $this->availableBelts = [];
        }
    }

    public function selectBelt(string $belt): void
    {
        $this->selectedBelt = $belt;
        $this->updatedSelectedBelt($belt);
    }

    public function updatedSelectedBelt($value)
    {
        $this->onlyNew = false;

        if ($this->ageGroup && $value && isset($this->syllabusData[$this->ageGroup])) {
            $this->currentExam = collect($this->syllabusData[$this->ageGroup])
                ->firstWhere('belt', $value);
        } else {
            $this->currentExam = null;
        }
    }

    public function getBeltStyle(string $belt): string
    {
        $colors = [
            'Blanco-Amarillo' => ['#FFFFFF', '#FACC15'],
            'Amarillo' => ['#FACC15'],
            'Amarillo-Naranja' => ['#FACC15', '#F97316'],
            'Naranja' => ['#F97316'],
            'Naranja-Verde' => ['#F97316', '#16A34A'],
            'Verde' => ['#16A34A'],
            'Verde-Azul' => ['#16A34A', '#2563EB'],
            'Azul' => ['#2563EB'],
            'Azul-Rojo' => ['#2563EB', '#DC2626'],
            'Rojo' => ['#DC2626'],
        ];

        $palette = $colors[$belt] ?? ['#0098DA'];

        if (count($palette) === 2) {
            return "linear-gradient(90deg, {$palette[0]} 50%, {$palette[1]} 50%)";
        }

        return $palette[0];
    }

    public function getPreviousExamProperty(): ?array
    {
        if (! $this->ageGroup || ! $this->selectedBelt || ! isset($this->syllabusData[$this->ageGroup])) {
            return null;
        }

        $exams = array_values($this->syllabusData[$this->ageGroup]);
        foreach ($exams as $index => $exam) {
            if ($exam['belt'] === $this->selectedBelt) {
                return $index > 0 ? $exams[$index - 1] : null;
            }
        }

        return null;
    }

    public function getNewItemsCountProperty(): int
    {
        if (! $this->currentExam || ! $this->previousExam) {
            return 0;
        }

        $count = 0;

        foreach ($this->parsePhysical($this->currentExam['physical'] ?? null, false) as $item) {
            if ($item['is_new']) {
                $count++;
            }
        }

        $techniqueFields = [
            'stances',
            'defenses',
            'attacks',
            'kicks',
            'application_kicks',
            'application_combination',
            'application_kyorugi',
        ];

        foreach ($techniqueFields as $field) {
            foreach ($this->parseTechniques($this->currentExam[$field] ?? null, $field, false) as $item) {
                if ($item['is_new']) {
                    $count++;
                }
            }
        }

        $poomsaeText = $this->currentExam['poomsae'] ?? '';
        $previousPoomsaeText = $this->previousExam['poomsae'] ?? '';
        foreach (['1º Kicho', '2º Kicho', '1º Poomsae', '2º Poomsae', '3º Poomsae', '4º Poomsae', '5º Poomsae', '6º Poomsae', '7º Poomsae', '8º Poomsae', 'Koryo', 'Kumgang'] as $poomsaeKey) {
            if (str_contains($poomsaeText, $poomsaeKey) && ! str_contains($previousPoomsaeText, $poomsaeKey)) {
                $count++;
            }
        }

        return $count;
    }

    public function getPoomsaeVideosProperty()
    {
        if (! $this->currentExam || ! isset($this->currentExam['poomsae'])) {
            return [];
        }

        $poomsaeText = $this->currentExam['poomsae'];
        $previousPoomsaeText = $this->previousExam['poomsae'] ?? '';
        $hasPrevious = $this->previousExam !== null;
        $videos = [];

        $mapping = [
            '1º Kicho' => ['title' => 'Kicho Il Bo', 'id' => 'nTkV6czDYBU', 'detail_url' => null],
            '2º Kicho' => ['title' => 'Kicho I Bo', 'id' => 'VOxJzFbPKGE', 'detail_url' => null],
            '1º Poomsae' => ['title' => '1º Poomsae', 'id' => '6Vp6DywacIw', 'detail_url' => route('poomsae.show', ['id' => 1])],
            '2º Poomsae' => ['title' => '2º Poomsae', 'id' => 'OHcfJj-wt9U', 'detail_url' => route('poomsae.show', ['id' => 2])],
            '3º Poomsae' => ['title' => '3º Poomsae', 'id' => 's16_vF_k290', 'detail_url' => route('poomsae.show', ['id' => 3])],
            '4º Poomsae' => ['title' => '4º Poomsae', 'id' => 'jRmC3P6eGk4', 'detail_url' => route('poomsae.show', ['id' => 4])],
            '5º Poomsae' => ['title' => '5º Poomsae', 'id' => 'y-H5VQjcDwQ', 'detail_url' => route('poomsae.show', ['id' => 5])],
            '6º Poomsae' => ['title' => '6º Poomsae', 'id' => 'jieZpO_shxQ', 'detail_url' => route('poomsae.show', ['id' => 6])],
            '7º Poomsae' => ['title' => '7º Poomsae', 'id' => 'OChGu0evclI', 'detail_url' => route('poomsae.show', ['id' => 7])],
            '8º Poomsae' => ['title' => '8º Poomsae', 'id' => 'CkifSGXPhBY', 'detail_url' => route('poomsae.show', ['id' => 8])],
            'Koryo' => ['title' => 'Koryo', 'id' => 'fmx-rUFCDQ4', 'detail_url' => null],
            'Kumgang' => ['title' => 'Kumgang', 'id' => 'iPiqh72R2ms', 'detail_url' => null],
        ];

        foreach ($mapping as $key => $video) {
            if (str_contains($poomsaeText, $key)) {
                $isNew = $hasPrevious && ! str_contains($previousPoomsaeText, $key);
                if ($this->onlyNew && $hasPrevious && ! $isNew) {
                    continue;
                }
                $video['is_new'] = $isNew;
                $videos[] = $video;
            }
        }

        return $videos;
    }

    public function parsePhysical(?string $text, bool $applyFilter = true): array
    {
        if (! $text || $text === '-' || $text === 'No procede') {
            return [];
        }

        $previousKeys = [];
        $hasPrevious = $this->previousExam !== null;

        if ($hasPrevious && isset($this->previousExam['physical'])) {
            foreach (explode("\n", $this->previousExam['physical']) as $prevLine) {
                $cleanPrev = preg_replace('/^[-·]\s*/u', '', trim($prevLine));
                if ($cleanPrev !== '') {
                    $previousKeys[] = $this->normalizeKey($cleanPrev);
                }
            }
        }

        $items = [];
        foreach (explode("\n", $text) as $line) {
            $clean = preg_replace('/^[-·]\s*/u', '', trim($line));
            if ($clean !== '') {
                $isNew = $hasPrevious && ! in_array($this->normalizeKey($clean), $previousKeys, true);
                if ($applyFilter && $this->onlyNew && $hasPrevious && ! $isNew) {
                    continue;
                }
                $items[] = [
                    'text' => $clean,
                    'is_new' => $isNew,
                ];
            }
        }

        return $items;
    }

    public function parseTechniques($text, ?string $field = null, bool $applyFilter = true)
    {
        if (! $text || $text === '-' || $text === 'No procede') {
            return [];
        }

        $previousKeys = [];
        $hasPrevious = $field !== null && $this->previousExam !== null;

        if ($hasPrevious && isset($this->previousExam[$field])) {
            foreach (explode("\n", $this->previousExam[$field]) as $prevLine) {
                $prevLine = trim($prevLine);
                if ($prevLine !== '') {
                    $prevLine = preg_replace('/^[-·]\s*/u', '', $prevLine);
                    $prevParts = explode(':', $prevLine, 2);
                    $prevKorean = trim($prevParts[0] ?? '');
                    if ($prevKorean !== '') {
                        $previousKeys[] = $this->normalizeKey($prevKorean);
                    }
                }
            }
        }

        $lines = explode("\n", $text);
        $items = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if (! empty($line)) {
                $line = preg_replace('/^[-·]\s*/u', '', $line);
                $parts = explode(':', $line, 2);
                $korean = trim($parts[0] ?? '');
                $spanish = trim($parts[1] ?? '');

                if (! empty($korean)) {
                    $isNew = $hasPrevious && ! in_array($this->normalizeKey($korean), $previousKeys, true);
                    if ($applyFilter && $this->onlyNew && $hasPrevious && ! $isNew) {
                        continue;
                    }
                    $items[] = [
                        'korean' => $korean,
                        'spanish' => $spanish,
                        'is_new' => $isNew,
                    ];
                }
            }
        }

        return $items;
    }

    protected function normalizeKey(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = preg_replace('/^\(pum\)\s*/u', '', $value);
        $value = preg_replace('/\s+/u', ' ', $value);

        return trim($value);
    }

    public function render()
    {
        return view('livewire.exam-viewer');
    }
}
