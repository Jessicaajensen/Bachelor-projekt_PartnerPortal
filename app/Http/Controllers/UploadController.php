<?php

namespace App\Http\Controllers;

use App\Services\CsvReader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\RowValidator;

class UploadController extends Controller
{
    public function create()
    {
        return view('uploads.create');
    }

    /*
     * NOTE: Her er funktionen der kører, når en leverandør klikker på "Upload".
     * Den er koblet til ruten POST /upload (se routes/web.php).
     * Den tjekker at filen er en CSV på højst 5 MB, opretter en upload, der hører til
     * leverandørens eget partner-id, gemmer filen og sender leverandøren videre til
     * forhåndsvisningen (show), hvor filen bliver læst og valideret.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $user = auth()->user();
        $file = $request->file('file');

        $upload = $user->partner->uploads()->create([
            'user_id' => $user->id,
            'filename' => $file->getClientOriginalName(),
            'status' => 'uploaded',
        ]);

        $file->storeAs('uploads/' . $user->partner_id, $upload->id . '.csv');

        return redirect()->route('uploads.show', $upload->id);
    }

              public function show($id, CsvReader $reader, RowValidator $validator)
    {
        $upload = auth()->user()->partner->uploads()->findOrFail($id);

        $path = Storage::path('uploads/' . $upload->partner_id . '/' . $upload->id . '.csv');

        // Kolonnenavne og skilletegn læses altid fra den oprindelige fil
        $csv = $reader->read($path);

        // Første gang uploaden vises, gemmes rækkerne i databasen
        if ($upload->rows()->count() === 0) {
            foreach ($csv['rows'] as $index => $row) {
                $upload->rows()->create([
                    'row_number' => $index + 1,
                    'data' => $row,
                ]);
            }

            
        }

        

        // Herefter bruges rækkerne fra databasen, så rettelser kan gemmes
        $dbRows = $upload->rows()->orderBy('row_number')->get();

        $csv['rows'] = $dbRows->pluck('data')->all();
        $rowIds = $dbRows->pluck('id')->all();

        $issues = $validator->validateAll($csv['rows']);

        $status = [];

        foreach ($issues as $index => $list) {
            $levels = array_column($list, 'level');

            $status[$index] = in_array('error', $levels, true)
                ? 'fejl'
                : (in_array('warning', $levels, true) ? 'advarsler' : 'klar');
        }

        $counts = array_count_values($status) + ['fejl' => 0, 'advarsler' => 0, 'klar' => 0];

        $tab = request('fane', 'alle');

        $visible = $tab === 'alle'
            ? array_keys($status)
            : array_keys(array_filter($status, fn ($s) => $s === $tab));

        return view('uploads.show', [
            'upload' => $upload,
            'csv' => $csv,
            'rowIds' => $rowIds,
            'issues' => $issues,
            'missing' => $validator->missingColumns($csv['headers']),
            'status' => $status,
            'counts' => $counts,
            'tab' => $tab,
            'visible' => array_slice($visible, 0, 100),
        ]);
    }

        public function index()
    {
        $uploads = auth()->user()->partner->uploads()->latest()->get();

        return view('uploads.index', ['uploads' => $uploads]);
    }

            public function update($id, Request $request)
    {
        $upload = auth()->user()->partner->uploads()->findOrFail($id);

        if ($upload->sent_at) {
            abort(403, 'Filen er sendt og kan ikke ændres.');
        }
        $upload = auth()->user()->partner->uploads()->findOrFail($id);

        $editable = ['sku', 'name', 'brand', 'ean', 'recommended_price'];

        foreach ($request->input('rows', []) as $rowId => $values) {
            $row = $upload->rows()->findOrFail($rowId);
            $data = $row->data;

            foreach ($editable as $field) {
                if (array_key_exists($field, $values)) {
                    $data[$field] = trim((string) $values[$field]);
                }
            }

            $row->data = $data;
            $row->save();
        }

        return redirect()
            ->route('uploads.show', ['id' => $upload->id, 'fane' => 'fejl'])
            ->with('success', 'Rettelserne er gemt.');
    }
        public function send($id, RowValidator $validator)
    {
        $upload = auth()->user()->partner->uploads()->findOrFail($id);

        if ($upload->sent_at) {
            return redirect()->route('uploads.show', $upload->id);
        }

        $rows = $upload->rows()->orderBy('row_number')->get()->pluck('data')->all();

        $missing = count($rows) > 0 ? $validator->missingColumns(array_keys($rows[0])) : ['rows' => 'Ingen rækker'];
        $issues = $validator->validateAll($rows);
        $hasErrors = collect($issues)->flatten(1)->contains('level', 'error');

        if (count($missing) > 0 || $hasErrors) {
            return redirect()
                ->route('uploads.show', $upload->id)
                ->with('error', 'Filen kan ikke sendes, før alle fejl er rettet.');
        }

        $upload->status = 'sent';
        $upload->sent_at = now();
        $upload->save();

        return redirect()
            ->route('uploads.show', $upload->id)
            ->with('success', 'Filen er sendt til Ditur.');
    }
}