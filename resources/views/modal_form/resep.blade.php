@if (isset($id))
    <input type="hidden" name="id" value="{{ $id }}">
@endif
<div class="row">
    <div class="col-lg-12">
        <div class="form-group has-error">
            <label class="form-control-label">Nama : <span style="color: red">*</span></label>
            <input autocomplete="off" class="form-control" type="text" name="name"
                value="{{ isset($name) ? $name : '' }}" placeholder="Masukan Nama" required>
            <span class="has-error help-block"></span>
        </div>
    </div>
</div>
<div id="dynamic-resep">
    <div class="row resep" id='resep-1'>
        <div class="col-lg-4">
                <div class="form-group has-error">
                    <label class="form-control-label">Bahan : <span style="color: red">*</span></label>
                    <select class="custom-select" name="id_bahan[]">
                        <option disabled selected>-- Silahkan pilih bahan --</option>
                        @foreach ($bahan as $item)
                            <option value="{{ $item->id }}"
                                {{ isset($id_bahan) && $id_bahan == $item->id ? 'selected' : '' }}>{{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                    <span class="has-error help-block"></span>
                </div>
            </div>
        <div class="col-lg-4">
            <div class="form-group has-error">
                <label class="form-control-label">kuantitas : <span style="color: red">*</span></label>
                <input autocomplete="off" class="form-control" type="text" name="qty[]"
                    value="{{ isset($qty) ? $qty : '' }}" placeholder="Masukan Nama" required>
                <span class="has-error help-block"></span>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="form-group has-error">
                <label class="form-control-label">Satuan : <span style="color: red">*</span></label>
                <input autocomplete="off" class="form-control" type="text" name="unit[]"
                    value="{{ isset($unit) ? $unit : '' }}" placeholder="Masukan Unit" required>
                <span class="has-error help-block"></span>
            </div>
        </div>
        <div class="col-lg-1">
            <button class="btn btn-danger btn-circle hapus-bahan"  data-id="resep-1"><i class="fas fa-trash"></i></button>
        </div>
    </div>
</div>
<button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium add-resep">Add +</button>