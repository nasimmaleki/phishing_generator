<div class="form-group">
    <label class="control-label" for="{{ $id }}">{{ $label }}</label>
    <select name="{{ $id }}" id="{{ $id }}" class="form-control">
    	@foreach($values as $key => $value)
			<option value="{{ $key }}" {{ $key === old($id, $defaultValue) ? 'selected' : '' }}>{{ $value }}</option>
		@endforeach
    </select>
</div>