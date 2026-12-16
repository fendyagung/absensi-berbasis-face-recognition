<?php

namespace App\Support;

use App\Models\Note;
use App\Models\Schedule;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

/**
 * Helper terpadu untuk data Jadwal Shift & Catatan Operasional
 * dengan fallback otomatis ke storage JSON jika tabel/database belum tersedia.
 */
class OperationalData
{
    private const SCHEDULE_FILE = 'carakita_schedules.json';
    private const NOTE_FILE = 'carakita_notes.json';

    public static function getSchedules(): Collection
    {
        try {
            return Schedule::latest()->get()->map(fn($s) => [
                'id' => $s->id,
                'title' => $s->title,
                'period' => $s->period ?? '-',
                'file_path' => $s->file_path,
                'original_name' => $s->original_name,
                'notes' => $s->notes,
                'created_at' => $s->created_at?->locale('id')->isoFormat('D MMM Y, HH:mm') ?? '-',
                'is_db' => true,
            ]);
        } catch (\Throwable $e) {
            return self::readJson(self::SCHEDULE_FILE);
        }
    }

    public static function saveSchedule(array $payload): void
    {
        try {
            Schedule::create($payload);
            return;
        } catch (\Throwable $e) {
            $items = self::readJson(self::SCHEDULE_FILE)->all();
            array_unshift($items, [
                'id' => (int) round(microtime(true) * 1000),
                'title' => $payload['title'],
                'period' => $payload['period'] ?? '-',
                'file_path' => $payload['file_path'],
                'original_name' => $payload['original_name'],
                'notes' => $payload['notes'] ?? null,
                'created_at' => now()->locale('id')->isoFormat('D MMM Y, HH:mm'),
                'is_db' => false,
            ]);
            Storage::disk('local')->put(self::SCHEDULE_FILE, json_encode($items, JSON_PRETTY_PRINT));
        }
    }

    public static function findSchedule(int|string $id): ?array
    {
        try {
            $item = Schedule::find($id);
            if ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'file_path' => $item->file_path,
                    'original_name' => $item->original_name,
                ];
            }
        } catch (\Throwable $e) {
            // Fall through to JSON lookup
        }

        return self::readJson(self::SCHEDULE_FILE)->firstWhere('id', (int) $id);
    }

    public static function deleteSchedule(int|string $id): void
    {
        try {
            $item = Schedule::find($id);
            if ($item) {
                if ($item->file_path && Storage::disk('public')->exists($item->file_path)) {
                    Storage::disk('public')->delete($item->file_path);
                }
                $item->delete();
                return;
            }
        } catch (\Throwable $e) {
            // Fall through to JSON
        }

        $items = self::readJson(self::SCHEDULE_FILE)->reject(function ($row) use ($id) {
            if ((int) ($row['id'] ?? 0) === (int) $id) {
                if (!empty($row['file_path']) && Storage::disk('public')->exists($row['file_path'])) {
                    Storage::disk('public')->delete($row['file_path']);
                }
                return true;
            }
            return false;
        })->values()->all();

        Storage::disk('local')->put(self::SCHEDULE_FILE, json_encode($items, JSON_PRETTY_PRINT));
    }

    public static function updateSchedule(int|string $id, array $payload): void
    {
        try {
            $item = Schedule::find($id);
            if ($item) {
                $item->update(array_filter([
                    'title' => $payload['title'] ?? null,
                    'period' => $payload['period'] ?? null,
                    'notes' => $payload['notes'] ?? null,
                    'file_path' => $payload['file_path'] ?? null,
                    'original_name' => $payload['original_name'] ?? null,
                ], fn($v) => $v !== null));
                return;
            }
        } catch (\Throwable $e) {
            // Fall through to JSON
        }

        $items = self::readJson(self::SCHEDULE_FILE)->map(function ($row) use ($id, $payload) {
            if ((int) ($row['id'] ?? 0) === (int) $id) {
                $row['title'] = $payload['title'] ?? $row['title'];
                $row['period'] = $payload['period'] ?? ($row['period'] ?? '-');
                $row['notes'] = $payload['notes'] ?? ($row['notes'] ?? null);
                if (!empty($payload['file_path'])) {
                    $row['file_path'] = $payload['file_path'];
                    $row['original_name'] = $payload['original_name'];
                }
            }
            return $row;
        })->values()->all();

        Storage::disk('local')->put(self::SCHEDULE_FILE, json_encode($items, JSON_PRETTY_PRINT));
    }

    public static function getNotes(): Collection
    {
        try {
            $dbNotes = Note::latest()->get();
            if ($dbNotes->isNotEmpty()) {
                return $dbNotes->map(fn($n) => [
                    'id' => $n->id,
                    'author_name' => $n->author_name,
                    'author_role' => $n->author_role,
                    'title' => $n->title,
                    'content' => $n->content,
                    'category' => $n->category,
                    'created_at' => $n->created_at?->locale('id')->isoFormat('D MMM Y, HH:mm') ?? '-',
                    'is_db' => true,
                ]);
            }
            return collect();
        } catch (\Throwable $e) {
            $json = self::readJson(self::NOTE_FILE);
            if ($json->isNotEmpty()) {
                return $json;
            }

            return collect([
                [
                    'id' => 1,
                    'author_name' => 'Fransiskus Herdyan',
                    'author_role' => 'owner',
                    'title' => 'Briefing Opening Shift 1',
                    'content' => 'Tim Opening harap hadir 10 menit sebelum pukul 08:00 WIB untuk kalibrasi grinder dan cek stok susu.',
                    'category' => 'pengumuman',
                    'created_at' => 'Hari ini, 07:30',
                    'is_db' => false,
                ],
                [
                    'id' => 2,
                    'author_name' => 'Diva Cahya',
                    'author_role' => 'staff',
                    'title' => 'Catatan Operasional Bar',
                    'content' => 'Mesin espresso sudah dibersihkan saat closing, stok sirup caramel tersisa 2 botol.',
                    'category' => 'operasional',
                    'created_at' => 'Kemarin, 21:15',
                    'is_db' => false,
                ],
            ]);
        }
    }

    public static function saveNote(array $payload): void
    {
        try {
            Note::create($payload);
            return;
        } catch (\Throwable $e) {
            $items = self::readJson(self::NOTE_FILE)->all();
            if (empty($items)) {
                $items = self::getNotes()->all();
            }
            array_unshift($items, [
                'id' => (int) round(microtime(true) * 1000),
                'author_name' => $payload['author_name'],
                'author_role' => $payload['author_role'],
                'title' => $payload['title'],
                'content' => $payload['content'],
                'category' => $payload['category'] ?? 'operasional',
                'created_at' => now()->locale('id')->isoFormat('D MMM Y, HH:mm'),
                'is_db' => false,
            ]);
            Storage::disk('local')->put(self::NOTE_FILE, json_encode($items, JSON_PRETTY_PRINT));
        }
    }

    public static function deleteNote(int|string $id): void
    {
        try {
            $note = Note::find($id);
            if ($note) {
                $note->delete();
                return;
            }
        } catch (\Throwable $e) {
            // Fall through
        }

        $items = self::readJson(self::NOTE_FILE)
            ->reject(fn($row) => (int) ($row['id'] ?? 0) === (int) $id)
            ->values()
            ->all();

        Storage::disk('local')->put(self::NOTE_FILE, json_encode($items, JSON_PRETTY_PRINT));
    }

    public static function updateNote(int|string $id, array $payload): void
    {
        try {
            $note = Note::find($id);
            if ($note) {
                $note->update([
                    'title' => $payload['title'],
                    'content' => $payload['content'],
                    'category' => $payload['category'] ?? $note->category,
                ]);
                return;
            }
        } catch (\Throwable $e) {
            // Fall through to JSON
        }

        $items = self::readJson(self::NOTE_FILE);
        if ($items->isEmpty()) {
            $items = self::getNotes();
        }

        $updated = $items->map(function ($row) use ($id, $payload) {
            if ((int) ($row['id'] ?? 0) === (int) $id) {
                $row['title'] = $payload['title'];
                $row['content'] = $payload['content'];
                $row['category'] = $payload['category'] ?? ($row['category'] ?? 'operasional');
            }
            return $row;
        })->values()->all();

        Storage::disk('local')->put(self::NOTE_FILE, json_encode($updated, JSON_PRETTY_PRINT));
    }

    private static function readJson(string $path): Collection
    {
        if (!Storage::disk('local')->exists($path)) {
            return collect();
        }
        $decoded = json_decode(Storage::disk('local')->get($path), true);
        return is_array($decoded) ? collect($decoded) : collect();
    }
}
