<?php

use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Filament\Resources\Students\Pages\CreateStudent;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\Club;
use App\Models\Event;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

it('redirects guests and rejects ordinary accounts at the admin panel', function (): void {
    $index = route('filament.admin.resources.users.index');

    $this->get($index)->assertRedirect(route('filament.admin.auth.login'));

    $this->actingAs(User::factory()->create())
        ->get($index)
        ->assertForbidden();
});

it('provisions administrators that can open each resource', function (): void {
    $this->artisan('campus:make-admin', [
        '--panel' => 'admin',
        '--name' => 'Campus Coordinator',
        '--email' => 'coordinator@example.test',
        '--password' => 'campus-test-password',
    ])->assertSuccessful();

    $admin = User::where('email', 'coordinator@example.test')->firstOrFail();
    $this->actingAs($admin);

    foreach (['clubs', 'events', 'students', 'users'] as $resource) {
        $this->get(route("filament.admin.resources.{$resource}.index"))->assertOk();
    }
});

it('creates an event for a selected club and displays it in the events table', function (): void {
    $this->actingAs(User::factory()->admin()->create());
    $club = Club::factory()->create(['name' => 'Campus Chess Club']);

    Livewire::test(CreateEvent::class)
        ->fillForm([
            'name' => 'Rapid Chess',
            'club_id' => $club->getKey(),
            'venue' => 'Student Center',
            'starts_at' => '2030-04-15 16:00:00',
            'capacity' => 24,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $event = $club->events()->sole();
    expect($event->name)->toBe('Rapid Chess');

    Livewire::test(ListEvents::class)
        ->assertCanSeeTableRecords([$event])
        ->assertSee('Campus Chess Club');
});

it('rejects an event without a club or a positive capacity', function (): void {
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test(CreateEvent::class)
        ->fillForm([
            'name' => 'Rapid Chess',
            'venue' => 'Student Center',
            'starts_at' => '2030-04-15 16:00:00',
            'capacity' => 0,
        ])
        ->call('create')
        ->assertHasFormErrors(['club_id' => 'required', 'capacity' => 'min']);

    $this->assertDatabaseEmpty(Event::class);
});

it('stores the student year level and courses through the student form', function (): void {
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test(CreateStudent::class)
        ->fillForm([
            'id_number' => 'STU-1001',
            'name' => 'Taylor Cruz',
            'gender' => 'Other',
            'year_level' => '2nd Year',
            'course' => ['BS Information Technology', 'BS Computer Science'],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('students', ['id_number' => 'STU-1001', 'year_level' => '2nd Year']);
});

it('creates a regular account and preserves its password when the edit form leaves it blank', function (): void {
    $this->actingAs(User::factory()->admin()->create());
    $password = 'student-test-password';

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'Taylor Cruz',
            'email' => 'taylor@example.test',
            'password' => $password,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $user = User::where('email', 'taylor@example.test')->firstOrFail();
    expect(Hash::check($password, $user->password))->toBeTrue();
    expect($user->is_admin)->toBeFalse();

    Livewire::test(EditUser::class, ['record' => $user->getKey()])
        ->assertFormSet(['password' => null])
        ->fillForm(['name' => 'Taylor Santos'])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('users', ['id' => $user->getKey(), 'name' => 'Taylor Santos', 'password' => $user->password]);
});
