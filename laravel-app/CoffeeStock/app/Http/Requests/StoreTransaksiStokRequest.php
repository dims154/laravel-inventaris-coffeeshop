<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransaksiStokRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bahan_baku_id' => 'required|exists:bahan_bakus,id',
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:500',
            'tanggal' => 'required|date',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->jenis_transaksi === 'keluar') {
                $bahanBaku = \App\Models\BahanBaku::find($this->bahan_baku_id);

                if ($bahanBaku && $this->jumlah > $bahanBaku->stok) {
                    $validator->errors()->add('jumlah', 'Jumlah keluar tidak boleh melebihi stok tersedia.');
                }
            }
        });
    }
}
