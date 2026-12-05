<?php

namespace Tests\Feature;

use App\Models\AdminAuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuditLogPageTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role, string $email): User
    {
        return User::create([
            'name' => ucfirst($role) . ' Uji',
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => $role,
            'is_active' => true,
        ]);
    }

    public function test_only_admin_can_open_audit_log_page_and_export(): void
    {
        $customer = $this->makeUser('customer', 'cust@example.com');
        $admin = $this->makeUser('admin', 'admin@example.com');

        $this->actingAs($customer)->get('/admin/audit-logs')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/audit-logs/export')->assertStatus(403);

        $this->actingAs($admin)->get('/admin/audit-logs')->assertStatus(200)->assertSee('Audit Log Admin');
    }

    public function test_filters_narrow_down_results_by_action_search_and_admin(): void
    {
        $admin = $this->makeUser('admin', 'admin@example.com');
        $other = $this->makeUser('admin', 'other@example.com');

        AdminAuditLog::create(['admin_id' => $admin->id, 'action' => 'category.create', 'description' => 'Menambahkan kategori Servis AC']);
        AdminAuditLog::create(['admin_id' => $admin->id, 'action' => 'city.delete', 'description' => 'Menghapus kota Blitar']);
        AdminAuditLog::create(['admin_id' => $other->id, 'action' => 'workshop.verify', 'description' => 'Memverifikasi bengkel Sinar Jaya']);

        $this->assertSame(1, AdminAuditLog::filter(['action' => 'category'])->count());
        $this->assertSame(2, AdminAuditLog::filter(['admin_id' => $admin->id])->count());
        $this->assertSame(1, AdminAuditLog::filter(['q' => 'Sinar Jaya'])->count());
        $this->assertSame(0, AdminAuditLog::filter(['from' => now()->addDay()->toDateString()])->count());

        $this->actingAs($admin)
            ->get('/admin/audit-logs?action=city')
            ->assertStatus(200)
            ->assertSee('Menghapus kota Blitar')
            ->assertDontSee('Servis AC');
    }

    public function test_csv_export_streams_filtered_rows_with_bom(): void
    {
        $admin = $this->makeUser('admin', 'admin@example.com');
        AdminAuditLog::create(['admin_id' => $admin->id, 'action' => 'city.delete', 'description' => '=HYPERLINK("http://evil")']);

        $response = $this->actingAs($admin)->get('/admin/audit-logs/export?action=city');
        $response->assertStatus(200);

        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('city.delete', $csv);
        $this->assertStringNotContainsString(',=HYPERLINK', $csv);
    }

    public function test_badge_color_and_action_group_helpers(): void
    {
        $this->assertSame('red', AdminAuditLog::actionBadgeColor('city.delete'));
        $this->assertSame('green', AdminAuditLog::actionBadgeColor('category.create'));
        $this->assertSame('blue', AdminAuditLog::actionBadgeColor('workshop.verify'));
        $this->assertSame('gray', AdminAuditLog::actionBadgeColor('broadcast.send'));
        $this->assertSame('category', AdminAuditLog::actionGroup('category.update'));
    }
}
