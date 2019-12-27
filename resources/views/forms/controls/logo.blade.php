<div class="form-group">
	<label class="control-label" for="{{ $id }}">{{ $label }}</label>
	@if(isset($photo))
		<br/><img src="{{ $photo }}" style="width: 50px;padding: 5px">
	@endif

 	<input type="file" name="{{ $id }}" id="{{ $id }}" class="form-control" placeholder="">
</div>