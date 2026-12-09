<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Shift;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShiftTipoTest extends TestCase
{
    use RefreshDatabase;

    private function emp(): Employee
    {
        $team = Team::where('slug', 'csr')->firstOrFail();

        return Employee::create(['name' => 'Ana', 'team_id' => $team->id, 'sort_order' => 0]);
    }

    public function test_shift_defaults_to_normal_type(): void
    {
        $e = $this->emp();

        $this->postJson('/api/shifts', [
            'employee_id' => $e->id, 'work_date' => '2026-12-10',
            'start_time' => '08:00', 'end_time' => '12:00',
        ])->assertOk();

        $this->assertSame('normal', Shift::first()->tipo);
        $this->getJson('/api/shifts?month=2026-12')->assertOk()->assertJsonPath('0.tipo', 'normal');
    }

    public function test_shift_can_be_saved_and_updated_as_capacitacion(): void
    {
        $e = $this->emp();

        $id = $this->postJson('/api/shifts', [
            'employee_id' => $e->id, 'work_date' => '2026-12-10',
            'start_time' => '08:00', 'end_time' => '12:00', 'tipo' => 'capacitacion',
        ])->assertOk()->json('id');

        $this->getJson('/api/shifts?month=2026-12')->assertJsonPath('0.tipo', 'capacitacion');

        $this->putJson('/api/shifts', [
            'id' => $id, 'employee_id' => $e->id, 'work_date' => '2026-12-10',
            'start_time' => '08:00', 'end_time' => '12:00', 'tipo' => 'normal',
        ])->assertOk();

        $this->assertSame('normal', Shift::find($id)->tipo);
    }

    public function test_invalid_type_is_rejected(): void
    {
        $e = $this->emp();

        $this->postJson('/api/shifts', [
            'employee_id' => $e->id, 'work_date' => '2026-12-10',
            'start_time' => '08:00', 'end_time' => '12:00', 'tipo' => 'otro',
        ])->assertStatus(422);
    }

    public function test_repeat_and_templates_carry_the_type(): void
    {
        $e = $this->emp();

        $this->postJson('/api/shifts/repeat', [
            'employee_id' => $e->id, 'month' => '2026-12',
            'weekdays' => [1], 'start_time' => '08:00', 'end_time' => '12:00', 'tipo' => 'capacitacion',
        ])->assertOk();
        $this->assertSame('capacitacion', Shift::first()->tipo);

        $this->postJson('/api/templates', [
            'employee_id' => $e->id, 'kind' => 'weekday',
            'start_time' => '08:00', 'end_time' => '12:00', 'tipo' => 'capacitacion',
        ])->assertOk()->assertJsonPath('tipo', 'capacitacion');

        Shift::query()->delete();
        $this->postJson('/api/schedule/generate', [
            'team_id' => $e->team_id, 'month' => '2026-12', 'kinds' => ['weekday'],
        ])->assertOk();
        $this->assertSame('capacitacion', Shift::first()->tipo);
    }
}
