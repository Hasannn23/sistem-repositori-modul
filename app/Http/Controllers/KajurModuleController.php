<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Sayembara;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KajurModuleController extends Controller
{
    /**
     * Strictly authorize Kajur with assigned department (fail-closed: SEC-01 & FLOW-01).
     */
    protected function authorizeKajur(): User
    {
        $user = Auth::user();
        if (! $user || $user->role !== 'kajur') {
            abort(403, 'Akses terbatas untuk Kepala Jurusan.');
        }

        if (! $user->department_id) {
            abort(403, 'Akun Kepala Jurusan Anda belum terhubung dengan Program Studi.');
        }

        return $user;
    }

    /**
     * Fail-closed department boundary check for a specific module (FLOW-01).
     */
    protected function authorizeKajurForModule(Module $module): User
    {
        $user = $this->authorizeKajur();

        $moduleDepartmentId = $module->course?->department_id
            ?? $module->sayembara?->department_id
            ?? $module->courseClass?->course?->department_id
            ?? $module->courseClass?->dosen?->department_id
            ?? $module->author?->department_id;

        if (! $moduleDepartmentId || $moduleDepartmentId !== $user->department_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk meninjau atau memproses modul jurusan lain.');
        }

        return $user;
    }

    /**
     * Display a listing of modules waiting for review or approved in Kajur's department.
     */
    public function index(Request $request): View
    {
        $user = $this->authorizeKajur();
        Sayembara::closeExpired();
        $departmentId = $user->department_id;
        $tab = $request->query('tab', 'waiting');
        $search = $request->query('search');

        $departmentScope = function ($q) use ($departmentId) {
            $q->whereHas('courseClass.dosen', fn ($dq) => $dq->where('department_id', $departmentId))
                ->orWhereHas('course', fn ($cq) => $cq->where('department_id', $departmentId))
                ->orWhereHas('sayembara', fn ($sq) => $sq->where('department_id', $departmentId))
                ->orWhereHas('author', fn ($aq) => $aq->where('department_id', $departmentId));
        };

        $waitingCount = Module::where('status', 'waiting_review')->where($departmentScope)->count();
        $approvedCount = Module::where('status', 'approved')->where($departmentScope)->count();

        $status = ($tab === 'approved') ? 'approved' : 'waiting_review';
        $query = Module::where('status', $status)
            ->where($departmentScope)
            ->with(['author.department', 'course.department', 'courseClass.dosen.department', 'sayembara.course']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('courseClass', fn ($cq) => $cq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('courseClass.dosen', fn ($dq) => $dq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('author', fn ($aq) => $aq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('course', fn ($cq) => $cq->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"))
                    ->orWhereHas('sayembara', fn ($sq) => $sq->where('title', 'like', "%{$search}%"));
            });
        }

        $modules = $query->latest('updated_at')->paginate(10)->withQueryString();

        return view('kajur.modules.index', compact('modules', 'tab', 'waitingCount', 'approvedCount', 'search'));
    }

    /**
     * Display the full LMS Reader reviewer view for Kajur.
     */
    public function review(Module $module): View
    {
        $this->authorizeKajurForModule($module);

        if ($module->status === 'draft') {
            abort(403, 'Modul masih berstatus draf pribadi dosen dan belum diajukan untuk ditinjau.');
        }

        $module->sayembara?->syncExpirationStatus();

        $module->load([
            'author.department',
            'meetings.items',
            'sayembara.course',
            'course.department',
            'courseClass.dosen',
        ]);

        return view('kajur.modules.review', compact('module'));
    }

    /**
     * Approve the module, lock permanently as master module, and close associated sayembara (FLOW-02).
     */
    public function approve(Module $module): RedirectResponse
    {
        $user = $this->authorizeKajurForModule($module);

        if ($module->status === 'approved' || $module->is_master) {
            return redirect()->back()->with('info', 'Modul ini sudah berstatus Master Modul Resmi.');
        }

        if ($module->status !== 'waiting_review') {
            return redirect()->back()->with('error', 'Hanya modul yang berstatus Menunggu Review yang dapat disetujui.');
        }

        if ($module->sayembara) {
            $module->sayembara->syncExpirationStatus();

            if (! $module->sayembara->canApproveMaster()) {
                $msg = $module->sayembara->hasMasterModule()
                    ? 'Sayembara untuk modul ini sudah ditutup dan pemenang Master Modul telah ditetapkan.'
                    : 'Sayembara untuk modul ini telah ditutup sehingga penetapan Master Modul tidak lagi diizinkan.';

                return redirect()->back()->with('error', $msg);
            }
        }

        $courseId = $module->course_id ?? $module->sayembara?->course_id ?? $module->courseClass?->course_id;

        if ($courseId) {
            Module::where('course_id', $courseId)
                ->where('id', '!=', $module->id)
                ->where('is_master', true)
                ->update(['is_master' => false]);
        }

        $module->status = 'approved';
        $module->is_master = true;
        $module->is_locked = true;
        $module->kajur_notes = null;
        $module->revision_note = null;
        $module->kajur_id = $user->id;
        if ($courseId && ! $module->course_id) {
            $module->course_id = $courseId;
        }
        $module->save();

        // Close associated sayembara; CourseClasses inherit the single Master Module via Course::masterModule
        if ($module->sayembara) {
            $module->sayembara->status = 'closed';
            $module->sayembara->save();
        }

        return redirect()->route('kajur.modules.index')
            ->with('success', "Modul \"{$module->title}\" resmi disetujui (ACC) sebagai Master Modul dan sayembara telah ditutup.");
    }

    /**
     * Reject the module with revision notes (FLOW-02: never allow rejecting an approved/master module).
     */
    public function reject(Request $request, Module $module): RedirectResponse
    {
        $user = $this->authorizeKajurForModule($module);

        if ($module->status === 'approved' || $module->is_master) {
            abort(403, 'Master modul yang sudah disahkan tidak dapat ditolak atau dikembalikan ke status revisi.');
        }

        if ($module->status !== 'waiting_review') {
            return redirect()->back()->with('error', 'Hanya modul yang berstatus Menunggu Review yang dapat dikembalikan untuk revisi.');
        }

        $note = $request->input('revision_note') ?? $request->input('kajur_notes');

        if (empty(trim((string) $note))) {
            throw ValidationException::withMessages([
                'revision_note' => 'Catatan revisi wajib diisi agar dosen dapat memperbaiki modul.',
                'kajur_notes'   => 'Catatan revisi wajib diisi agar dosen dapat memperbaiki modul.',
            ]);
        }

        if (mb_strlen((string) $note) > 2000) {
            throw ValidationException::withMessages([
                'revision_note' => 'Catatan revisi maksimal 2000 karakter.',
                'kajur_notes'   => 'Catatan revisi maksimal 2000 karakter.',
            ]);
        }

        $module->status = 'revision';
        $module->is_locked = false;
        $module->revision_note = trim((string) $note);
        $module->kajur_notes = trim((string) $note);
        $module->kajur_id = $user->id;
        $module->save();

        return redirect()->route('kajur.modules.index')
            ->with('success', "Modul \"{$module->title}\" berhasil dikembalikan dengan catatan revisi.");
    }
}
