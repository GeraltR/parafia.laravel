<?php

namespace Tests\Feature;

use App\Enums\PermissionLevel;
use App\Models\ContactAddress;
use App\Models\FooterConfig;
use App\Models\Social;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactAddressControllerTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsLevel(PermissionLevel $level): User
    {
        $user = User::factory()->create(['permission_level' => $level]);
        $this->actingAs($user, 'sanctum');

        return $user;
    }

    private function payload(): array
    {
        return [
            'street' => 'ul. Nowa 5',
            'city' => 'Nowowo',
            'postCode' => '11-111',
            'phone' => '+48 999 888 777',
            'nip' => '1234563218',
            'bankAccountNumber' => '12 3456 7890 1234 5678 9012 3456',
            'bankName' => 'Bank Testowy S.A.',
            'additionalBankIsActive' => true,
            'additionalBankTitle' => 'Taca inwestycyjna',
            'additionalBankNumber' => '98 7654 3210 9876 5432 1098 7654',
            'additionalBankName' => 'Bank Drugi S.A.',
            'social' => [
                'facebook' => true,
                'youtube' => false,
                'x' => false,
                'instagram' => true,
                'tiktok' => false,
                'pinterest' => false,
                'linkedin' => false,
            ],
        ];
    }

    public function test_show_is_public(): void
    {
        $footer = FooterConfig::create([]);
        ContactAddress::create([
            'footer_config_id' => $footer->id,
            'street' => 'ul. Testowa 1',
            'city' => 'Testowo',
            'post_code' => '00-000',
            'phone' => '+48 111 222 333',
        ]);

        $response = $this->getJson('/api/contact-addresses');

        $response->assertOk();
        $response->assertJsonPath('data.address', 'ul. Testowa 1, 00-000 Testowo');
        $response->assertJsonPath('data.street', 'ul. Testowa 1');
        $response->assertJsonPath('data.city', 'Testowo');
        $response->assertJsonPath('data.postCode', '00-000');
        $response->assertJsonPath('data.phone', '+48 111 222 333');
    }

    public function test_show_creates_default_rows_when_missing(): void
    {
        $this->assertDatabaseCount('footer_configs', 0);
        $this->assertDatabaseCount('contact_addresses', 0);

        $response = $this->getJson('/api/contact-addresses');

        $response->assertOk();
        $this->assertDatabaseCount('footer_configs', 1);
        $this->assertDatabaseCount('contact_addresses', 1);
    }

    public function test_update_requires_authentication(): void
    {
        $response = $this->putJson('/api/contact-addresses', $this->payload());

        $response->assertStatus(401);
    }

    public function test_update_forbidden_for_editor(): void
    {
        $this->actingAsLevel(PermissionLevel::Editor);

        $response = $this->putJson('/api/contact-addresses', $this->payload());

        $response->assertStatus(403);
    }

    public function test_update_allowed_for_administrator(): void
    {
        $this->actingAsLevel(PermissionLevel::Administrator);

        $response = $this->putJson('/api/contact-addresses', $this->payload());

        $response->assertOk();
        $response->assertJsonPath('data.street', 'ul. Nowa 5');
        $response->assertJsonPath('data.city', 'Nowowo');
        $response->assertJsonPath('data.postCode', '11-111');
        $response->assertJsonPath('data.phone', '+48 999 888 777');
        $response->assertJsonPath('data.nip', '1234563218');
        $response->assertJsonPath('data.bankAccountNumber', '12 3456 7890 1234 5678 9012 3456');
        $response->assertJsonPath('data.bankName', 'Bank Testowy S.A.');
        $response->assertJsonPath('data.additionalBankIsActive', true);
        $response->assertJsonPath('data.additionalBankTitle', 'Taca inwestycyjna');
        $response->assertJsonPath('data.additionalBankNumber', '98 7654 3210 9876 5432 1098 7654');
        $response->assertJsonPath('data.additionalBankName', 'Bank Drugi S.A.');
        $response->assertJsonPath('data.social.facebook', true);
        $response->assertJsonPath('data.social.instagram', true);
        $response->assertJsonPath('data.social.youtube', false);

        $this->assertDatabaseHas('contact_addresses', [
            'street' => 'ul. Nowa 5',
            'city' => 'Nowowo',
            'post_code' => '11-111',
            'phone' => '+48 999 888 777',
            'additional_bank_title' => 'Taca inwestycyjna',
            'additional_bank_number' => '98 7654 3210 9876 5432 1098 7654',
            'additional_bank_name' => 'Bank Drugi S.A.',
            'additional_bank_is_active' => true,
        ]);
        $this->assertDatabaseHas('social', ['social_name' => 'facebook', 'visibility' => true]);
        $this->assertDatabaseHas('social', ['social_name' => 'youtube', 'visibility' => false]);
    }

    public function test_update_preserves_existing_social_links(): void
    {
        $footer = FooterConfig::create([]);
        Social::create([
            'footer_config_id' => $footer->id,
            'social_name' => 'facebook',
            'social_link' => 'https://facebook.com/parafia',
            'visibility' => false,
        ]);
        $this->actingAsLevel(PermissionLevel::Administrator);

        $response = $this->putJson('/api/contact-addresses', $this->payload());

        $response->assertOk();
        $this->assertDatabaseHas('social', [
            'social_name' => 'facebook',
            'social_link' => 'https://facebook.com/parafia',
            'visibility' => true,
        ]);
    }

    public function test_update_rejects_invalid_post_code(): void
    {
        $this->actingAsLevel(PermissionLevel::Administrator);

        $payload = $this->payload();
        $payload['postCode'] = '11111';

        $response = $this->putJson('/api/contact-addresses', $payload);

        $response->assertStatus(422);
    }

    public function test_show_returns_inactive_additional_bank_by_default(): void
    {
        $response = $this->getJson('/api/contact-addresses');

        $response->assertOk();
        $response->assertJsonPath('data.additionalBankIsActive', false);
        $response->assertJsonPath('data.additionalBankTitle', null);
        $response->assertJsonPath('data.additionalBankNumber', null);
        $response->assertJsonPath('data.additionalBankName', null);
    }

    public function test_update_rejects_active_additional_bank_without_title_and_number(): void
    {
        $this->actingAsLevel(PermissionLevel::Administrator);

        $payload = $this->payload();
        $payload['additionalBankTitle'] = null;
        $payload['additionalBankNumber'] = null;

        $response = $this->putJson('/api/contact-addresses', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['additionalBankTitle', 'additionalBankNumber']);
    }

    public function test_update_allows_inactive_additional_bank_with_empty_fields(): void
    {
        $this->actingAsLevel(PermissionLevel::Administrator);

        $payload = $this->payload();
        $payload['additionalBankIsActive'] = false;
        $payload['additionalBankTitle'] = null;
        $payload['additionalBankNumber'] = null;
        $payload['additionalBankName'] = null;

        $response = $this->putJson('/api/contact-addresses', $payload);

        $response->assertOk();
        $response->assertJsonPath('data.additionalBankIsActive', false);
        $this->assertDatabaseHas('contact_addresses', [
            'additional_bank_is_active' => false,
            'additional_bank_number' => null,
        ]);
    }
}