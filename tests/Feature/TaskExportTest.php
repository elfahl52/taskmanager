<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_download_only_their_tasks_as_a_csv(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 13)->setTime(12, 0));
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Task::factory()->for($user)->create([
            'title' => '=1+1',
            'status' => 'pending',
            'priority' => 'low',
            'due_date' => '2026-12-12',
        ]);
        Task::factory()->for($user)->create([
            'title' => 'Regular task',
            'status' => 'in_progress',
            'priority' => 'high',
            'due_date' => '2026-12-14',
        ]);
        Task::factory()->for($otherUser)->create([
            'title' => 'Another user task',
        ]);

        $response = $this->actingAs($user)->get(route('tasks.export'));

        $response
            ->assertDownload('tasks-20261213.csv')
            ->assertStreamed();

        $content = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, substr($content, 3));
        rewind($stream);
        $rows = [];

        while (($row = fgetcsv($stream)) !== false) {
            $rows[] = $row;
        }

        fclose($stream);

        $this->assertSame(['العنوان', 'الحالة', 'الأولوية', 'تاريخ الاستحقاق'], $rows[0]);
        $this->assertSame(["'=1+1", 'جديده', 'منخفضه', '2026-12-12'], $rows[1]);
        $this->assertSame(['Regular task', 'جاريه', 'عاليه', '2026-12-14'], $rows[2]);
        $this->assertCount(3, $rows);
    }

    public function test_csv_export_requires_authentication(): void
    {
        $response = $this->get(route('tasks.export'));

        $response->assertRedirect(route('login'));
    }
}
