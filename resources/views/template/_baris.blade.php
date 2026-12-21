@php $baris = $baris ?: ['latihan' => null, 'durasi' => '', 'jarak' => '', 'repetisi' => '']; @endphp
<tr>
    <td style="min-width: 11rem">
        <select name="item_latihan[]" class="form-select form-select-sm" aria-label="Latihan">
            @include('partials.opsi-latihan', ['dipilih' => $baris['latihan']])
        </select>
    </td>
    <td><input type="number" name="item_durasi[]" class="form-control form-control-sm" placeholder="menit" aria-label="Durasi" value="{{ $baris['durasi'] }}"></td>
    <td><input type="number" step="0.01" name="item_jarak[]" class="form-control form-control-sm" placeholder="km" aria-label="Jarak" value="{{ $baris['jarak'] }}"></td>
    <td><input type="number" name="item_repetisi[]" class="form-control form-control-sm" placeholder="kali" aria-label="Repetisi" value="{{ $baris['repetisi'] }}"></td>
    <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger hapus-baris" aria-label="Hapus baris"><i class="bi bi-x-lg"></i></button></td>
</tr>
