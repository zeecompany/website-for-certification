<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Services\AuditService;
use App\Services\PermissionService;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function __construct(
        private readonly PermissionService $permissions,
        private readonly AuditService $audit,
    ) {
    }

    /** Certificate registry: search + status filter. */
    public function index(Request $request): View
    {
        abort_unless($this->permissions->canUser($request->user(), 'certificate.revoke'), 403);

        $query = Certificate::with(['user', 'course'])->latest('issued_at');

        if ($request->filled('q')) {
            $like = '%'.$request->query('q').'%';
            $query->where(fn ($q) => $q->where('certificate_number', 'like', $like)
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like)->orWhere('email', 'like', $like))
                ->orWhereHas('course', fn ($c) => $c->where('title', 'like', $like)));
        }

        if ($request->filled('status') && in_array($request->query('status'), ['active', 'revoked'], true)) {
            $query->where('status', $request->query('status'));
        }

        $certificates = $query->paginate(15)->withQueryString();

        return view('admin.certificates.index', compact('certificates'));
    }

    /** Revoke a certificate (mandatory reason; holder notified). */
    public function revoke(Request $request, Certificate $certificate): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'certificate.revoke'), 403);

        abort_unless($certificate->status === Certificate::STATUS_ACTIVE, 404);

        $data = $request->validate([
            'revoked_reason' => ['required', 'string', 'max:500'],
        ], [
            'revoked_reason.required' => 'A reason is required — it is shown on the public verification page.',
        ]);

        $certificate->update([
            'status' => Certificate::STATUS_REVOKED,
            'revoked_at' => now(),
            'revoked_reason' => $data['revoked_reason'],
        ]);

        $this->audit->log(
            'certificate.revoked',
            "Certificate {$certificate->certificate_number} revoked: {$data['revoked_reason']}",
            $certificate,
            ['status' => Certificate::STATUS_ACTIVE],
            ['status' => Certificate::STATUS_REVOKED, 'revoked_reason' => $data['revoked_reason']],
        );

        Notifier::push(
            $certificate->user,
            'certificate-revoked',
            'Certificate revoked',
            "Your certificate {$certificate->certificate_number} was revoked. Reason: {$data['revoked_reason']}",
            route('verify.show', $certificate->uuid),
        );

        return back()->with('success', 'Certificate revoked. The public verification page now shows its revoked state.');
    }

    /** Restore a revoked certificate. */
    public function restore(Request $request, Certificate $certificate): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'certificate.revoke'), 403);

        abort_unless($certificate->status === Certificate::STATUS_REVOKED, 404);

        $certificate->update([
            'status' => Certificate::STATUS_ACTIVE,
            'revoked_at' => null,
            'revoked_reason' => null,
        ]);

        $this->audit->log(
            'certificate.restored',
            "Certificate {$certificate->certificate_number} restored to active.",
            $certificate,
            ['status' => Certificate::STATUS_REVOKED],
            ['status' => Certificate::STATUS_ACTIVE],
        );

        Notifier::push(
            $certificate->user,
            'certificate-restored',
            'Certificate restored',
            "Your certificate {$certificate->certificate_number} has been restored and verifies as active again.",
            route('verify.show', $certificate->uuid),
        );

        return back()->with('success', 'Certificate restored.');
    }
}