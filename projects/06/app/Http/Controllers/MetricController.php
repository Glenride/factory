<?php

namespace App\Http\Controllers;

use App\Models\Metric;
use App\Models\Workspace;
use Illuminate\Http\Request;

class MetricController extends Controller
{
    public function index(Request $request)
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));

        return view('metrics', [
            'workspace' => $workspace,
            'workspaces' => $request->user()->workspaces()->orderBy('id')->get(),
            'metrics' => $workspace->metrics()->get(),
            'plan' => $request->user()->plan(),
            'limits' => $request->user()->limits(),
        ]);
    }

    public function store(Request $request)
    {
        $workspace = $this->ownedWorkspace($request);

        if ($workspace->metrics()->count() >= $request->user()->limits()['metrics']) {
            return redirect()->route('billing.index')
                ->with('error', 'The free plan stores '.$request->user()->limits()['metrics'].' metric rows. Upgrade to Day-2 Starter for unlimited rows.');
        }

        $data = $request->validate([
            'date' => 'required|date',
            'active_users' => 'required|integer|min:0',
            'retention' => 'nullable|numeric|min:0|max:100',
            'conversion' => 'nullable|numeric|min:0|max:100',
            'churn' => 'nullable|numeric|min:0|max:100',
        ]);

        Metric::create([
            'workspace_id' => $workspace->id,
            'date' => $data['date'],
            'active_users' => $data['active_users'],
            'retention' => $data['retention'],
            'conversion' => $data['conversion'],
            'churn' => $data['churn'],
            'source' => 'manual',
        ]);

        return redirect()->route('metrics.index', ['workspace' => $workspace->id])
            ->with('status', 'Added a metric row for '.$data['date'].'.');
    }

    /**
     * Paste a CSV export from Postgres, Plausible or the app's own dashboard.
     * Valid rows are imported; invalid rows are skipped and reported.
     */
    public function import(Request $request)
    {
        $workspace = $this->ownedWorkspace($request);
        $limits = $request->user()->limits();

        $csv = trim((string) $request->input('csv', ''));

        if ($csv === '') {
            return redirect()->route('metrics.index', ['workspace' => $workspace->id])
                ->with('error', 'Nothing to import. Paste CSV with columns: date,active_users,retention,conversion,churn');
        }

        $lines = preg_split('/\r\n|\r|\n/', $csv);

        if (stripos(trim($lines[0]), 'date') === 0) {
            array_shift($lines);
        }

        $imported = 0;
        $skipped = [];

        foreach ($lines as $index => $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $columns = str_getcsv($line);
            $lineNumber = $index + 1;

            if (count($columns) < 2) {
                $skipped[] = 'line '.$lineNumber.': expected at least date and active_users';
                continue;
            }

            $date = $this->parseDate($columns[0]);

            if ($date === null) {
                $skipped[] = 'line '.$lineNumber.': unreadable date "'.$columns[0].'"';
                continue;
            }

            $activeUsers = $this->parseNumber($columns[1]);

            if ($activeUsers === null) {
                $skipped[] = 'line '.$lineNumber.': active_users must be a number, got "'.$columns[1].'"';
                continue;
            }

            $retentionRaw = trim($columns[2] ?? '');
            $conversionRaw = trim($columns[3] ?? '');
            $churnRaw = trim($columns[4] ?? '');

            $retention = $this->parseNumber($retentionRaw);
            $conversion = $this->parseNumber($conversionRaw);
            $churn = $this->parseNumber($churnRaw);

            if (($retentionRaw !== '' && $retention === null)
                || ($conversionRaw !== '' && $conversion === null)
                || ($churnRaw !== '' && $churn === null)) {
                $skipped[] = 'line '.$lineNumber.': retention, conversion and churn must be numbers';
                continue;
            }

            if ($workspace->metrics()->count() >= $limits['metrics']) {
                $skipped[] = 'plan limit of '.$limits['metrics'].' metric rows reached';
                break;
            }

            Metric::create([
                'workspace_id' => $workspace->id,
                'date' => $date,
                'active_users' => (int) $activeUsers,
                'retention' => $retention,
                'conversion' => $conversion,
                'churn' => $churn,
                'source' => 'csv',
            ]);

            $imported++;
        }

        $message = 'Imported '.$imported.' metric row(s).';

        if ($skipped) {
            $message .= ' Skipped: '.implode('; ', $skipped).'.';
        }

        return redirect()->route('metrics.index', ['workspace' => $workspace->id])
            ->with($skipped ? 'error' : 'status', $message);
    }

    public function destroy(Request $request, Metric $metric)
    {
        $workspace = $this->ownedWorkspace($request);

        abort_unless($metric->workspace_id === $workspace->id, 404, 'Metric row not found in this workspace.');

        $metric->delete();

        return redirect()->route('metrics.index', ['workspace' => $workspace->id])
            ->with('status', 'Deleted a metric row.');
    }

    private function parseDate(string $value): ?string
    {
        $value = trim($value);

        $exact = \DateTime::createFromFormat('Y-m-d', $value);

        if ($exact !== false) {
            return $exact->format('Y-m-d');
        }

        $parsed = strtotime($value);

        return $parsed === false ? null : date('Y-m-d', $parsed);
    }

    private function parseNumber(string $value): ?float
    {
        $value = trim(str_replace([',', '$', '%'], '', $value));

        if ($value === '') {
            return null;
        }

        return is_numeric($value) ? (float) $value : null;
    }

    private function ownedWorkspace(Request $request): Workspace
    {
        return Workspace::resolve($request->user(), $request->query('workspace'));
    }
}
