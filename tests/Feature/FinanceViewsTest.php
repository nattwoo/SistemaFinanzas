<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Goal;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Las pantallas de finanzas se renderizan con Blade: cada vista debe cargar con datos reales
 * y los formularios deben devolver sus errores a la bolsa correcta.
 */
class FinanceViewsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CategorySeeder::class);
        $this->user = User::factory()->create(['name' => 'Cesar Martinez']);

        $food = Category::where('name', 'Alimentación')->first();
        $salary = Category::where('name', 'Salario')->first();

        $this->user->transactions()->createMany([
            ['type' => 'income', 'amount' => 15000, 'category_id' => $salary->id, 'occurred_at' => now()->startOfMonth()->addDay(), 'description' => 'Quincena'],
            ['type' => 'expense', 'amount' => 850.5, 'category_id' => $food->id, 'occurred_at' => now()->startOfMonth()->addDays(2), 'description' => 'Súper'],
            ['type' => 'expense', 'amount' => 300, 'category_id' => $food->id, 'occurred_at' => now()->subMonthNoOverflow(), 'description' => null],
        ]);
        $this->user->budgets()->create(['category_id' => $food->id, 'amount' => 1000]);

        $goal = $this->user->goals()->create(['name' => 'Moto', 'target_amount' => 90000, 'deadline' => now()->addYear()]);
        $goal->contributions()->create(['amount' => 2500, 'note' => 'Primer abono', 'contributed_at' => now()]);
    }

    public function test_every_finance_screen_renders(): void
    {
        $goal = Goal::first();
        $this->actingAs($this->user);

        $this->get('/dashboard')->assertOk()->assertSee('Hola, Cesar')->assertSee('$15,000.00')->assertSee('Súper');
        $this->get('/dashboard?month='.now()->subMonthNoOverflow()->format('Y-m'))->assertOk();
        $this->get('/transactions')->assertOk()->assertSee('Quincena');
        $this->get('/transactions?type=expense&search=Súper')->assertOk()->assertSee('Súper')->assertDontSee('Quincena');
        $this->get('/transactions/create')->assertOk()->assertSee('Registrar movimiento');
        $this->get('/transactions/'.$this->user->transactions()->first()->id.'/edit')->assertOk()->assertSee('Guardar cambios');
        $this->get('/budgets')->assertOk()->assertSee('Casi agotado')->assertSee('85.1% consumido');
        $this->get('/goals')->assertOk()->assertSee('Moto');
        $this->get('/goals/create')->assertOk()->assertSee('Crear meta');
        $this->get('/goals/'.$goal->id)->assertOk()->assertSee('Primer abono')->assertSee('$2,500.00');
        $this->get('/goals/'.$goal->id.'/edit')->assertOk()->assertSee('Eliminar meta');
        $this->get('/reports')->assertOk()->assertSee('Flujo de efectivo mensual')->assertSee('Alimentación');
        $this->get('/settings/profile')->assertOk();
        $this->get('/settings/password')->assertOk();
        $this->get('/settings/appearance')->assertOk();
    }

    public function test_empty_account_screens_render(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['/dashboard', '/transactions', '/budgets', '/goals', '/reports'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_public_screens_render(): void
    {
        foreach (['/', '/login', '/register', '/forgot-password'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_budget_alert_toast_appears_after_an_expense_near_the_limit(): void
    {
        $food = Category::where('name', 'Alimentación')->first();

        $this->actingAs($this->user)
            ->followingRedirects()
            ->post('/transactions', ['type' => 'expense', 'amount' => 200, 'category_id' => $food->id, 'occurred_at' => now()->format('Y-m-d\TH:i')])
            ->assertOk()
            ->assertSee('Presupuesto excedido: Alimentación');
    }

    public function test_budget_forms_use_separate_error_bags(): void
    {
        $budget = $this->user->budgets()->first();
        $this->actingAs($this->user);

        $this->from('/budgets')->post('/budgets', ['category_id' => '', 'amount' => ''])
            ->assertSessionHasErrorsIn('createBudget', ['category_id', 'amount']);

        $this->from('/budgets')->put('/budgets/'.$budget->id, ['budget_id' => $budget->id, 'amount' => 0])
            ->assertSessionHasErrorsIn('updateBudget', ['amount']);
    }

    public function test_withdrawing_more_than_saved_reopens_the_dialog(): void
    {
        $goal = Goal::first();

        $this->actingAs($this->user)
            ->from('/goals/'.$goal->id)
            ->followingRedirects()
            ->post('/goals/'.$goal->id.'/contributions', ['kind' => 'withdraw', 'amount' => 99999])
            ->assertOk()
            ->assertSee('No puedes retirar más de lo que llevas ahorrado')
            ->assertSee("open: 'withdraw'", false);
    }

    public function test_deleting_a_transaction_returns_to_the_filtered_list(): void
    {
        $transaction = $this->user->transactions()->first();

        $this->actingAs($this->user)
            ->from('/transactions?type=income')
            ->delete('/transactions/'.$transaction->id)
            ->assertRedirect('/transactions?type=income');

        $this->assertModelMissing($transaction);
    }
}
