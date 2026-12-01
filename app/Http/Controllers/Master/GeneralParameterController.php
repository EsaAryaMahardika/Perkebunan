<?php

namespace App\Http\Controllers\Master;

use App\Models\Master\GeneralParameter;
use App\Models\Master\Lahan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GeneralParameterController extends BaseMasterController
{
    protected string $model = GeneralParameter::class;
    protected string $view = 'master.general-parameters';
    protected string $route = 'master.general-parameters';
    protected array $searchable = ['kode', 'deskripsi'];
    protected array $with = ['details'];

    protected function rules(?Model $record = null): array
    {
        return [
            'uuid' => ['sometimes', 'uuid'],
            'kode' => ['required', 'string', 'max:255', Rule::unique('general_parameters', 'kode')->ignore($record?->id)],
            'deskripsi' => ['required', 'string', 'max:255'],
            'details' => ['required', 'array', 'min:1'],
            'details.*.id' => $record
                ? ['nullable', 'integer', Rule::exists('general_parameter_details', 'id')->where('general_parameter_id', $record->getKey())]
                : ['prohibited'],
            'details.*.kode' => ['required', 'string', 'max:255', 'distinct'],
            'details.*.deskripsi' => ['required', 'string', 'max:255'],
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $details = $validated['details'];
        unset($validated['details']);

        DB::transaction(function () use ($validated, $details): void {
            $record = GeneralParameter::create($validated);
            $record->details()->createMany($details);
        });

        return redirect()->route("{$this->route}.index")
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $record = $this->find($id);
        $validated = $request->validate($this->rules($record));
        $details = $validated['details'];
        unset($validated['details']);

        DB::transaction(function () use ($record, $validated, $details): void {
            $record->update($validated);

            $detailIds = collect($details)
                ->pluck('id')
                ->filter()
                ->map(fn ($detailId): int => (int) $detailId)
                ->all();

            $removedDetails = $record->details();
            if ($detailIds !== []) {
                $removedDetails->whereNotIn('id', $detailIds);
            }

            foreach ($removedDetails->get() as $detail) {
                $isInUse = Lahan::withTrashed()
                    ->where(function ($query) use ($detail): void {
                        $query->where('status', $detail->getKey())
                            ->orWhere('jenis_tanah', $detail->getKey());
                    })
                    ->exists();

                if ($isInUse) {
                    throw ValidationException::withMessages([
                        'details' => "Detail \"{$detail->deskripsi}\" sedang digunakan oleh data lahan dan tidak dapat dihapus.",
                    ]);
                }

                $detail->forceDelete();
            }

            foreach ($details as $detailValues) {
                $detailId = $detailValues['id'] ?? null;
                unset($detailValues['id']);

                if ($detailId) {
                    $record->details()->findOrFail($detailId)->update($detailValues);
                } else {
                    $record->details()->create($detailValues);
                }
            }
        });

        return redirect()->route("{$this->route}.index")
            ->with('success', 'Data berhasil diperbarui.');
    }
}
