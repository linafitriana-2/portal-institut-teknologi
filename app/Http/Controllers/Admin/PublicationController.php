<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PublicationRequest;
use App\Models\Publication;
use App\Models\Researcher;
use App\Support\SlugGenerator;
use App\Support\Text;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));
        $year = trim((string) $request->query('year', ''));

        if (! in_array($type, Publication::TYPES, true)) {
            $type = '';
        }

        $publications = Publication::query()
            ->with('researcher')
            ->when($q !== '', function ($query) use ($q): void {
                $like = '%'.$q.'%';
                $query->where(function ($sub) use ($like): void {
                    $sub->whereLike('title', $like)
                        ->orWhereLike('venue', $like)
                        ->orWhereLike('keywords', $like)
                        ->orWhereHas('researcher', fn ($researcher) => $researcher->whereLike('name', $like));
                });
            })
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($year !== '' && ctype_digit($year), fn ($query) => $query->where('year', (int) $year))
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.publications.index', compact('publications', 'q', 'type', 'year'));
    }

    public function create(): View
    {
        return view('admin.publications.form', [
            'publication' => new Publication([
                'type' => Publication::TYPE_JURNAL,
                'year' => (int) date('Y'),
            ]),
            'researchers' => Researcher::query()->orderBy('name')->get(),
        ]);
    }

    public function store(PublicationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = SlugGenerator::unique(Publication::class, $data['title']);
        $data['year'] = (int) $data['year'];
        $data['keywords'] = filled($data['keywords'] ?? null)
            ? implode(', ', Text::commaList($data['keywords']))
            : null;

        Publication::create($data);

        return redirect()
            ->route('admin.publications.index')
            ->with('status', 'Publikasi berhasil ditambahkan.');
    }

    public function edit(Publication $publication): View
    {
        return view('admin.publications.form', [
            'publication' => $publication,
            'researchers' => Researcher::query()->orderBy('name')->get(),
        ]);
    }

    public function update(PublicationRequest $request, Publication $publication): RedirectResponse
    {
        $data = $request->validated();

        $data['year'] = (int) $data['year'];
        $data['keywords'] = filled($data['keywords'] ?? null)
            ? implode(', ', Text::commaList($data['keywords']))
            : null;

        $publication->update($data);

        return redirect()
            ->route('admin.publications.index')
            ->with('status', 'Publikasi berhasil diperbarui.');
    }

    public function destroy(Publication $publication): RedirectResponse
    {
        $publication->delete();

        return redirect()
            ->route('admin.publications.index')
            ->with('status', 'Publikasi berhasil dihapus.');
    }
}
