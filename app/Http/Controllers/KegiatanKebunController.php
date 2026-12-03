<?php

namespace App\Http\Controllers;

use App\Models\KegiatanKebun;
use App\Models\KegiatanKebunDetail;
use App\Models\Master\Aktivitas;
use App\Models\Master\Alat;
use App\Models\Master\Bahan;
use App\Models\Master\GeneralParameter;
use App\Models\Master\GeneralParameterDetail;
use App\Models\Master\Pekerja;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KegiatanKebunController extends Controller
{
    public function index(): JsonResponse
    {
        $kegiatan = KegiatanKebun::query()
            ->with($this->relations())
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15);

        $kegiatan->setCollection(
            $this->formatCollection($kegiatan->getCollection())
        );

        return response()->json($kegiatan);
    }

    public function options(): JsonResponse
    {
        return response()->json([
            'aktivitas' => Aktivitas::query()->orderBy('nama')->get(['id', 'kode', 'nama']),
            'pekerja' => Pekerja::query()->orderBy('nama')->get(['id', 'nik', 'nama']),
            'alat' => Alat::query()->orderBy('nama')->get(['id', 'kode', 'nama', 'nopol']),
            'bahan' => Bahan::query()->orderBy('nama')->get(['id', 'kode', 'nama', 'stok']),
            'satuan' => GeneralParameterDetail::query()
                ->whereHas('header', fn (Builder $query) => $query->whereNull('deleted_at'))
                ->orderBy('deskripsi')
                ->get(['id', 'kode', 'deskripsi', 'general_parameter_id']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $kegiatan = DB::transaction(function () use ($validated): KegiatanKebun {
            $kegiatan = KegiatanKebun::create([
                'nomor_kegiatan' => $validated['nomor_kegiatan'],
                'aktifitas_id' => $validated['aktifitas_id'],
                'tanggal' => $validated['tanggal'],
            ]);

            $this->syncDetails($kegiatan, $validated['pekerja']);

            return $kegiatan;
        });

        return response()->json($this->format($kegiatan), 201);
    }

    public function show(int $id): JsonResponse
    {
        $kegiatan = KegiatanKebun::query()
            ->with($this->relations())
            ->findOrFail($id);

        return response()->json($this->format($kegiatan));
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $kegiatan = KegiatanKebun::query()->findOrFail($id);
        $validated = $request->validate($this->rules($id));

        $kegiatan = DB::transaction(function () use ($kegiatan, $validated): KegiatanKebun {
            $kegiatan->update([
                'nomor_kegiatan' => $validated['nomor_kegiatan'],
                'aktifitas_id' => $validated['aktifitas_id'],
                'tanggal' => $validated['tanggal'],
            ]);

            $kegiatan->details()->delete();
            $this->syncDetails($kegiatan, $validated['pekerja']);

            return $kegiatan->fresh($this->relations());
        });

        return response()->json($this->format($kegiatan));
    }

    public function destroy(int $id): JsonResponse
    {
        $kegiatan = KegiatanKebun::query()->findOrFail($id);
        $kegiatan->delete();

        return response()->json(['message' => 'Kegiatan kebun berhasil dihapus.']);
    }

    private function rules(?int $ignoreId = null): array
    {
        $activeParameterIds = GeneralParameter::query()->pluck('id')->all();

        return [
            'nomor_kegiatan' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kegiatan_kebun', 'nomor_kegiatan')->ignore($ignoreId),
            ],
            'aktifitas_id' => [
                'required',
                'integer',
                Rule::exists('aktivitas', 'id')->whereNull('deleted_at'),
            ],
            'tanggal' => ['required', 'date'],
            'pekerja' => ['required', 'array', 'min:1'],
            'pekerja.*.pekerja_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('pekerja', 'id')->whereNull('deleted_at'),
            ],
            'pekerja.*.alat_ids' => ['sometimes', 'array'],
            'pekerja.*.alat_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('alat', 'id')->whereNull('deleted_at'),
            ],
            'pekerja.*.bahans' => ['sometimes', 'array'],
            'pekerja.*.bahans.*.bahan_id' => [
                'required',
                'integer',
                Rule::exists('bahan', 'id')->whereNull('deleted_at'),
            ],
            'pekerja.*.bahans.*.jumlah' => ['required', 'numeric', 'min:0', 'decimal:0,3'],
            'pekerja.*.bahans.*.satuan_id' => [
                'required',
                'integer',
                Rule::exists('general_parameter_details', 'id')
                    ->whereNull('deleted_at')
                    ->whereIn('general_parameter_id', $activeParameterIds),
            ],
        ];
    }

    private function syncDetails(KegiatanKebun $kegiatan, array $workers): void
    {
        foreach ($workers as $worker) {
            /** @var KegiatanKebunDetail $detail */
            $detail = $kegiatan->details()->create([
                'pekerja_id' => $worker['pekerja_id'],
            ]);

            foreach ($worker['alat_ids'] ?? [] as $alatId) {
                $detail->detailAlat()->create(['alat_id' => $alatId]);
            }

            foreach ($worker['bahans'] ?? [] as $bahan) {
                $detail->detailBahan()->create([
                    'bahan_id' => $bahan['bahan_id'],
                    'jumlah' => $bahan['jumlah'],
                    'satuan_id' => $bahan['satuan_id'],
                ]);
            }
        }
    }

    private function relations(): array
    {
        return [
            'aktivitas',
            'details.pekerja',
            'details.detailAlat.alat',
            'details.detailBahan.bahan',
            'details.detailBahan.satuan',
        ];
    }

    private function formatCollection(Collection $kegiatan): Collection
    {
        return $kegiatan->map(fn (KegiatanKebun $record): array => $this->format($record));
    }

    private function format(KegiatanKebun $kegiatan): array
    {
        $kegiatan->loadMissing($this->relations());
        $data = $kegiatan->toArray();
        unset($data['details']);

        $data['pekerja'] = $kegiatan->details->map(function (KegiatanKebunDetail $detail): array {
            return [
                'id' => $detail->id,
                'kegiatan_kebun_id' => $detail->kegiatan_kebun_id,
                'pekerja_id' => $detail->pekerja_id,
                'pekerja_nik' => $detail->pekerja?->nik,
                'pekerja_nama' => $detail->pekerja?->nama,
                'alat' => $detail->detailAlat->map(fn ($item): array => [
                    'id' => $item->alat?->id,
                    'kode' => $item->alat?->kode,
                    'nama' => $item->alat?->nama,
                    'nopol' => $item->alat?->nopol,
                ])->values()->all(),
                'bahan' => $detail->detailBahan->map(fn ($item): array => [
                    'id' => $item->bahan?->id,
                    'kode' => $item->bahan?->kode,
                    'nama' => $item->bahan?->nama,
                    'jumlah' => $item->jumlah,
                    'satuan_id' => $item->satuan?->id,
                    'satuan_kode' => $item->satuan?->kode,
                    'satuan_deskripsi' => $item->satuan?->deskripsi,
                ])->values()->all(),
            ];
        })->values()->all();

        return $data;
    }
}
