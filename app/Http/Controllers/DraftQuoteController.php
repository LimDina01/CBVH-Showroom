<?php

namespace App\Http\Controllers;

use App\Models\DraftQuote;
use App\Services\BusinessCentralService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class DraftQuoteController extends Controller
{
    public function __construct(protected BusinessCentralService $bc)
    {
    }

    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = DraftQuote::with(['user', 'items'])->latest();

        if (in_array($status, ['draft', 'synced'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('draft_no', 'like', "%{$search}%")
                    ->orWhere('bc_quote_no', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_no', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $quotes = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => DraftQuote::count(),
            'draft' => DraftQuote::where('status', 'draft')->count(),
            'synced' => DraftQuote::where('status', 'synced')->count(),
        ];

        return view('quotes.index', compact('quotes', 'status', 'search', 'stats'));
    }

    public function create(): View
    {
        return view('quotes.builder', [
            'draftQuote' => null,
            'initialData' => [
                'id' => null,
                'draft_no' => null,
                'status' => 'draft',
                'bc_quote_no' => null,
                'customer_no' => '',
                'customer_name' => '',
                'customer_phone' => '',
                'is_custom_order' => false,
                'notes' => '',
                'items' => [],
            ],
        ]);
    }

    public function show(DraftQuote $draftQuote): View
    {
        $draftQuote->load(['items', 'user']);

        return view('quotes.builder', [
            'draftQuote' => $draftQuote,
            'initialData' => [
                'id' => $draftQuote->id,
                'draft_no' => $draftQuote->draft_no,
                'status' => $draftQuote->status,
                'bc_quote_no' => $draftQuote->bc_quote_no,
                'customer_no' => $draftQuote->customer_no ?? '',
                'customer_name' => $draftQuote->customer_name ?? '',
                'customer_phone' => $draftQuote->customer_phone ?? '',
                'is_custom_order' => (bool) $draftQuote->is_custom_order,
                'notes' => $draftQuote->notes ?? '',
                'items' => $draftQuote->items->map(fn ($item) => [
                    'item_no' => $item->item_no,
                    'description' => $item->description,
                    'material_specs' => $item->material_specs ?? '',
                    'remark' => $item->remark ?? '',
                    'item_category' => $item->item_category ?? '',
                    'unit_of_measure' => $item->unit_of_measure ?? 'PCS',
                    'quantity' => (float) $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'unit_cost' => (float) $item->unit_cost,
                    'last_direct_cost' => (float) $item->last_direct_cost,
                    'inventory' => (float) $item->inventory,
                    'bom_components' => $item->bom_components ?? [],
                ])->values()->all(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateQuote($request);

        $quote = DB::transaction(function () use ($validated, $request) {
            $quote = DraftQuote::create([
                'draft_no' => DraftQuote::generateDraftNo(),
                'user_id' => $request->user()->id,
                'customer_no' => $validated['customer_no'] ?? null,
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'is_custom_order' => (bool) ($validated['is_custom_order'] ?? false),
                'notes' => $validated['notes'] ?? null,
                'status' => 'draft',
            ]);

            foreach ($validated['items'] as $item) {
                $quote->items()->create($item);
            }

            return $quote->load('items');
        });

        return response()->json([
            'message' => "Draft {$quote->draft_no} saved locally (BC stays clean).",
            'quote' => $quote,
            'show_url' => route('quotes.show', $quote),
            'print_url' => route('quotes.pdf', $quote),
        ], 201);
    }

    public function update(Request $request, DraftQuote $draftQuote): JsonResponse
    {
        if ($draftQuote->status === 'synced') {
            return response()->json([
                'message' => "This quote is already synced to BC ({$draftQuote->bc_quote_no}) and locked.",
            ], 422);
        }

        $validated = $this->validateQuote($request);

        DB::transaction(function () use ($draftQuote, $validated) {
            $draftQuote->update([
                'customer_no' => $validated['customer_no'] ?? null,
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'is_custom_order' => (bool) ($validated['is_custom_order'] ?? false),
                'notes' => $validated['notes'] ?? null,
            ]);

            $draftQuote->items()->delete();
            foreach ($validated['items'] as $item) {
                $draftQuote->items()->create($item);
            }
        });

        $draftQuote->load('items');

        return response()->json([
            'message' => "Draft {$draftQuote->draft_no} updated.",
            'quote' => $draftQuote,
            'show_url' => route('quotes.show', $draftQuote),
            'print_url' => route('quotes.pdf', $draftQuote),
        ]);
    }

    public function syncToBc(DraftQuote $draftQuote): JsonResponse
    {
        try {
            $result = $this->bc->syncDraftQuoteToBc($draftQuote);

            return response()->json([
                'message' => $result['already_synced']
                    ? "Already synced to BC as {$result['bc_quote_no']}."
                    : "Synced to Business Central! Official Quote No: {$result['bc_quote_no']}",
                'result' => $result,
                'quote' => $draftQuote->fresh('items'),
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function refreshPrices(DraftQuote $draftQuote): JsonResponse
    {
        if ($draftQuote->status === 'synced') {
            return response()->json([
                'message' => "Quote {$draftQuote->bc_quote_no} is already synced and locked.",
            ], 422);
        }

        $draftQuote->load('items');
        $updated = 0;

        try {
            foreach ($draftQuote->items as $item) {
                $live = $this->bc->findItem($item->item_no);
                if (!$live) {
                    continue;
                }

                // Preserve any local Remark 1 entered on existing BOM lines
                $oldRemarks = [];
                foreach ($item->bom_components ?? [] as $oldComp) {
                    $cNo = (string) ($oldComp['no'] ?? '');
                    if ($cNo !== '' && !empty($oldComp['remark'])) {
                        $oldRemarks[$cNo] = $oldComp['remark'];
                    }
                }

                $newBom = array_map(function (array $comp) use ($oldRemarks) {
                    $cNo = (string) ($comp['no'] ?? '');
                    if ($cNo !== '' && isset($oldRemarks[$cNo])) {
                        $comp['remark'] = $oldRemarks[$cNo];
                    }
                    return $comp;
                }, $live['bom_components'] ?? []);

                $item->update([
                    'description' => $live['description'],
                    'unit_price' => $live['unit_price'],
                    'unit_cost' => $live['unit_cost'],
                    'last_direct_cost' => $live['last_direct_cost'],
                    'inventory' => $live['inventory'],
                    'bom_components' => $newBom,
                ]);
                $updated++;
            }

            $fresh = $draftQuote->fresh('items');

            return response()->json([
                'message' => "Refreshed live BC prices & BOM for {$updated} item(s).",
                'items' => $fresh->items->map(fn ($item) => [
                    'item_no' => $item->item_no,
                    'description' => $item->description,
                    'material_specs' => $item->material_specs ?? '',
                    'remark' => $item->remark ?? '',
                    'item_category' => $item->item_category ?? '',
                    'unit_of_measure' => $item->unit_of_measure ?? 'PCS',
                    'quantity' => (float) $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'unit_cost' => (float) $item->unit_cost,
                    'last_direct_cost' => (float) $item->last_direct_cost,
                    'inventory' => (float) $item->inventory,
                    'bom_components' => $item->bom_components ?? [],
                ])->values()->all(),
            ]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 502);
        }
    }

    public function print(DraftQuote $draftQuote): View
    {
        $draftQuote->load(['items', 'user']);

        return view('quotes.print', [
            'quote' => $draftQuote,
        ]);
    }

    public function pdf(Request $request, DraftQuote $draftQuote)
    {
        $draftQuote->load(['items', 'user']);

        $theme = $request->query('theme', 'modern');
        $hideItemPrice = $request->boolean('hide_price', false);
        $showBomPrice = $request->boolean('show_bom_price', false);

        $isClassic = in_array($theme, ['classic', 'luxury'], true);
        $itemPhotos = [];
        if ($isClassic) {
            foreach ($draftQuote->items as $item) {
                $path = $this->bc->getItemPicturePath($item->item_no);
                if ($path) {
                    $itemPhotos[$item->item_no] = $path;
                }
            }
        }

        $viewName = $isClassic ? 'quotes.pdf-classic' : 'quotes.pdf';
        $html = view($viewName, [
            'quote' => $draftQuote,
            'hideItemPrice' => $hideItemPrice,
            'showBomPrice' => $showBomPrice,
            'itemPhotos' => $itemPhotos,
        ])->render();

        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $projectFontDir = storage_path('fonts');
        if (is_dir($projectFontDir)) {
            $fontDirs[] = $projectFontDir;
            if (file_exists("{$projectFontDir}/KhmerOSsiemreap.ttf")) {
                $fontData['khmersiemreap'] = [
                    'R' => 'KhmerOSsiemreap.ttf',
                    'B' => 'KhmerOSsiemreap.ttf',
                    'useOTL' => 0xFF,
                ];
            }
            if (file_exists("{$projectFontDir}/KHMER_S1.VOLT.TTF")) {
                $fontData['khmers1'] = [
                    'R' => 'KHMER_S1.VOLT.TTF',
                    'B' => 'KHMER_S1.VOLT.TTF',
                    'useOTL' => 0xFF,
                ];
            }
            if (file_exists("{$projectFontDir}/KHMEROSMUOL.TTF") || file_exists("{$projectFontDir}/KhmerOSmuol.ttf") || file_exists("{$projectFontDir}/KhmerOSmuollight.ttf")) {
                $muolRegular = file_exists("{$projectFontDir}/KHMEROSMUOL.TTF")
                    ? 'KHMEROSMUOL.TTF'
                    : (file_exists("{$projectFontDir}/KhmerOSmuol.ttf") ? 'KhmerOSmuol.ttf' : 'KhmerOSmuollight.ttf');
                $fontData['khmermuol'] = [
                    'R' => $muolRegular,
                    'B' => $muolRegular,
                    'useOTL' => 0xFF,
                ];
            }
        }

        if (is_dir('C:/Windows/Fonts')) {
            $fontDirs[] = 'C:/Windows/Fonts';
            if (file_exists('C:/Windows/Fonts/times.ttf')) {
                $fontData['timesnewroman'] = [
                    'R' => 'times.ttf',
                    'B' => file_exists('C:/Windows/Fonts/timesbd.ttf') ? 'timesbd.ttf' : 'times.ttf',
                    'I' => file_exists('C:/Windows/Fonts/timesi.ttf') ? 'timesi.ttf' : 'times.ttf',
                    'BI' => file_exists('C:/Windows/Fonts/timesbi.ttf') ? 'timesbi.ttf' : 'times.ttf',
                ];
            }
            if (file_exists('C:/Windows/Fonts/segoeui.ttf')) {
                $fontData['segoeui'] = [
                    'R' => 'segoeui.ttf',
                    'B' => file_exists('C:/Windows/Fonts/segoeuib.ttf') ? 'segoeuib.ttf' : 'segoeui.ttf',
                ];
            }
        }

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'tempDir' => storage_path('app/mpdf'),
            'fontDir' => $fontDirs,
            'fontdata' => $fontData,
            'autoScriptToLang' => !$isClassic,
            'autoLangToFont' => !$isClassic,
        ]);

        $mpdf->SetTitle("Sales Quote {$draftQuote->draft_no} — CBVH");
        $mpdf->WriteHTML($html);

        $pdfContent = $mpdf->Output('', \Mpdf\Output\Destination::STRING_RETURN);

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $draftQuote->draft_no . '-' . ($isClassic ? 'classic' : 'modern') . '.pdf"',
        ]);
    }

    public function destroy(DraftQuote $draftQuote): RedirectResponse
    {
        if ($draftQuote->status === 'synced') {
            return back()->with('error', "Cannot delete synced quote {$draftQuote->bc_quote_no}.");
        }

        $draftNo = $draftQuote->draft_no;
        $draftQuote->delete();

        return redirect()->route('quotes.index')->with('success', "Draft {$draftNo} deleted.");
    }

    protected function validateQuote(Request $request): array
    {
        return $request->validate([
            'customer_no' => ['nullable', 'string', 'max:50'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'is_custom_order' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_no' => ['required', 'string', 'max:50'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.material_specs' => ['nullable', 'string', 'max:1000'],
            'items.*.remark' => ['nullable', 'string', 'max:100'],
            'items.*.item_category' => ['nullable', 'string', 'max:50'],
            'items.*.unit_of_measure' => ['nullable', 'string', 'max:20'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.unit_cost' => ['nullable', 'numeric', 'min:0'],
            'items.*.last_direct_cost' => ['nullable', 'numeric', 'min:0'],
            'items.*.inventory' => ['nullable', 'numeric'],
            'items.*.bom_components' => ['nullable', 'array'],
        ]);
    }
}
