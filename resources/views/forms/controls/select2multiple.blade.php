
	<div class="form-group">
		<label class="control-label" for="{{ $id }}">{{ $label }}</label>
		<select class="form-control select2-hidden-accessible"  multiple name="{{ $id }}[]" id="{{ $id }}" style="width: 100%;">
			@foreach($values as $key => $value)
				<option value="{{ $key }}" {{ $key == old($id, $defaultValue) ? 'selected' : '' }}>{{ $value }}</option>
			@endforeach
		</select>
	</div>

<script>
	$("#{{ $id }}").select2(
			{tags:true}
	);
</script>