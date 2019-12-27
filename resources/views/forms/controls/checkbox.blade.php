<div class="form-group">
	<label class="control-label" for="{{ $id }}">
		{{ $label }}
	</label>
	<input type="checkbox" name="{{ $id }}" id="{{ $id }}" value="1" {{ old($id, $defaultValue) ? "checked":""}}>
</div>