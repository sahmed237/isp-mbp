<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreInstallationRequest;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Organization;
use App\Models\Package;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        $site = Setting::getWebsiteInfo();

        $packages = Package::withoutGlobalScopes()
            ->where('status', 'active')
            ->orderByDesc('is_featured')
            ->orderBy('price')
            ->get();

        $broadbandPackages = $packages->filter(
            static fn (Package $pkg): bool => $pkg->connection_type !== 'hotspot'
        )->values();

        $hotspotPackages = $packages->filter(
            static fn (Package $pkg): bool => $pkg->connection_type === 'hotspot'
        )->values();

        $branches = Branch::withoutGlobalScopes()
            ->where('status', 'active')
            ->orderBy('name')
            ->limit(6)
            ->get();

        return view('public.home', compact(
            'site',
            'packages',
            'broadbandPackages',
            'hotspotPackages',
            'branches'
        ));
    }

    public function storeInstallationRequest(StoreInstallationRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $package = ! empty($validated['package_id'])
            ? Package::withoutGlobalScopes()->find($validated['package_id'])
            : null;

        $organizationId = $package?->organization_id
            ?? Organization::query()->where('status', 'active')->value('id')
            ?? Organization::query()->value('id');

        $branchId = $organizationId
            ? Branch::withoutGlobalScopes()
                ->where('organization_id', $organizationId)
                ->where('status', 'active')
                ->value('id')
            : null;

        $nameParts = preg_split('/\s+/', trim($validated['full_name']), 2);
        $firstName = $nameParts[0] ?? trim($validated['full_name']);
        $lastName = $nameParts[1] ?? '';

        $customer = Customer::withoutGlobalScopes()->create([
            'uuid' => (string) Str::uuid(),
            'organization_id' => $organizationId,
            'branch_id' => $branchId,
            'current_package_id' => $package?->id,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'company_name' => $validated['company_name'] ?? null,
            'customer_type' => $validated['customer_type'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'],
            'installation_address' => $validated['installation_address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'connection_type' => $validated['connection_type'],
            'status' => 'lead',
            'notes' => trim(
                '[Website Installation Request]'
                .($package ? " Preferred Plan: {$package->name}." : '')
                .(! empty($validated['notes']) ? ' Customer Notes: '.$validated['notes'] : '')
            ),
        ]);

        AuditLog::record(
            action: 'created',
            description: "New website installation request ({$customer->account_number}) submitted by {$customer->full_name} for ".strtoupper($customer->connection_type).'.',
            model: $customer,
            newValues: [
                'account_number' => $customer->account_number,
                'connection_type' => $customer->connection_type,
                'package_id' => $customer->current_package_id,
                'city' => $customer->city,
                'state' => $customer->state,
            ],
            organizationId: $organizationId
        );

        return redirect()
            ->to(route('home').'#request-installation')
            ->with('installation_success', [
                'reference' => $customer->account_number,
                'name' => $customer->full_name,
                'connection_type' => strtoupper($customer->connection_type),
                'plan' => $package?->name ?? 'Custom Broadband Consultation',
            ]);
    }
}
