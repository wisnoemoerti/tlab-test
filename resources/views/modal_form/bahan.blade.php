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
