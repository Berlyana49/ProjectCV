<?php

namespace Tests\Feature;

use App\Models\PortofolioCategory;
use App\Models\PortofolioItem;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_profile_outside_local(): void
    {
        $this->get('/master-portfolio/profile')->assertRedirect(route('login'));

        $this->put('/master-portfolio/profile', [
            'full_name' => 'Asep Surahmat',
            'profession' => 'IT Trainer',
            'email' => 'asep@example.com',
        ])->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_and_save_personal_profile(): void
    {
        Storage::fake('local');

        $user = User::factory()->create([
            'name' => 'Asep Surahmat',
            'email' => 'asep@example.com',
        ]);

        $this->actingAs($user)
            ->get(route('master-portfolio.profile.edit'))
            ->assertOk()
            ->assertSee('Data Diri (Personal Profile)')
            ->assertSee('asep@example.com');

        $photo = UploadedFile::fake()->image('avatar.jpg', 400, 400);

        $response = $this->actingAs($user)->put(route('master-portfolio.profile.update'), [
            'title_prefix' => 'Ir.',
            'full_name' => 'Asep Surahmat',
            'title_suffix' => 'M.Kom.',
            'profession' => 'Dosen & Professional IT Trainer',
            'email' => 'asep.pro@example.com',
            'phone' => '+62 812-3456-7890',
            'address' => 'Bandung, Jawa Barat',
            'biography' => 'Berpengalaman dalam tata kelola TI dan pelatihan korporat.',
            'linkedin_url' => 'linkedin.com/in/asepsurahmat',
            'website_url' => 'asepsurahmat.id',
            'photo' => $photo,
        ]);

        $response->assertRedirect(route('master-portfolio.profile.edit'));
        $response->assertSessionHas('status');

        $profile = UserProfile::query()->where('user_id', $user->id)->first();
        $this->assertNotNull($profile);
        $this->assertSame('Ir. Asep Surahmat, M.Kom.', $profile->formatted_name);
        $this->assertSame('https://linkedin.com/in/asepsurahmat', $profile->linkedin_url);
        $this->assertSame('https://asepsurahmat.id', $profile->website_url);
        $this->assertNotNull($profile->photo_path);
        Storage::disk('local')->assertExists($profile->photo_path);

        $this->actingAs($user)
            ->get(route('master-portfolio.profile.photo'))
            ->assertOk();
    }

    public function test_validation_rejects_missing_required_fields_and_non_linkedin_url(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('master-portfolio.profile.edit'))
            ->put(route('master-portfolio.profile.update'), [
                'full_name' => '',
                'profession' => '',
                'email' => 'not-an-email',
                'linkedin_url' => 'https://example.com/not-linkedin',
            ]);

        $response->assertRedirect(route('master-portfolio.profile.edit'));
        $response->assertSessionHasErrors(['full_name', 'profession', 'email', 'linkedin_url']);
    }

    public function test_user_can_remove_existing_profile_photo(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $photoPath = Storage::disk('local')->putFile("profile-photos/{$user->id}", UploadedFile::fake()->image('old.png'));

        UserProfile::query()->create([
            'user_id' => $user->id,
            'full_name' => $user->name,
            'profession' => 'Software Engineer',
            'email' => $user->email,
            'photo_path' => $photoPath,
        ]);

        $this->actingAs($user)->put(route('master-portfolio.profile.update'), [
            'full_name' => $user->name,
            'profession' => 'Software Engineer',
            'email' => $user->email,
            'remove_photo' => '1',
        ])->assertRedirect(route('master-portfolio.profile.edit'));

        $this->assertNull($user->fresh()->profile->photo_path);
        Storage::disk('local')->assertMissing($photoPath);
    }

    public function test_portfolio_models_match_database_schema_and_scopes(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $category = PortofolioCategory::query()->create([
            'name' => 'Training & Speaking',
            'slug' => 'training-speaking',
            'sort_order' => 1,
        ]);

        $activeItem = PortofolioItem::query()->create([
            'user_id' => $user->id,
            'portofolio_category_id' => $category->id,
            'title' => 'IT Governance - Samora Group',
            'organization' => 'Samora Group',
            'start_date' => '2025-01-10',
            'is_current' => true,
            'short_description' => 'Pelatihan tata kelola TI.',
            'extra_attributes' => ['role' => 'Lead Trainer', 'location' => 'Jakarta'],
            'is_featured' => true,
            'is_active' => true,
        ]);

        PortofolioItem::query()->create([
            'user_id' => $otherUser->id,
            'portofolio_category_id' => $category->id,
            'title' => 'Other User Item',
            'is_active' => true,
        ]);

        $this->assertTrue($activeItem->category->is($category));
        $this->assertTrue($activeItem->user->is($user));
        $this->assertSame('Lead Trainer', $activeItem->extra('role'));
        $this->assertSame(1, PortofolioItem::query()->ownedBy($user)->active()->inCategory('training-speaking')->search('Samora')->count());
    }
}
